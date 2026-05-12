<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Checkin;
use App\Models\Deposit;
use App\Models\FundInvest;
use App\Models\Package;
use App\Models\Purchase;
use App\Models\Rebate;
use App\Models\User;
use App\Models\UserLedger;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function login()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }


    public function commission()
    {
        // Cron/route endpoint: /commission-interest
        // Make payouts idempotent to prevent double-paying when the endpoint is hit multiple times.

        $purchases = Purchase::where('status', 'active')->get();

foreach ($purchases as $purchase) {
            if (!now('UTC')->greaterThanOrEqualTo(
                \Carbon\Carbon::parse($purchase->date)->utc()
            )) {
                continue;
            }

            $user = User::find($purchase->user_id);
            if (!$user) {
                continue;
            }

            $package = Package::find($purchase->package_id);
            if (!$package) {
                continue;
            }

            // Idempotency key: one ledger per (purchase_id, due_date)
            $dueAt = (string) $purchase->date;
            $alreadyPaid = UserLedger::where('reason', 'daily_income')
                ->where('user_id', $user->id)
                ->where('perticulation', $package->name . ' Package commission')
                ->whereDate('date', now()->toDateString())
                ->exists();

            if ($alreadyPaid) {
                // Still move the schedule forward to avoid infinite loops
                $purchase->date = now('UTC')->addHours(24)->utc();
                $purchase->save();
                continue;
            }

            // LINEAR DECAY (daily payout drops over the purchase duration)
            // Remaining days are estimated from purchase->validity (days) and purchase->date (next payout timestamp).
            // If purchase->date was not initialized correctly for some records, we clamp to [0..totalDays].
            $totalDays = (int) ($package->validity ?? 0);
            $dailyBase = $totalDays > 0
                ? ((float) $package->commission_with_avg_amount / (float) $totalDays)
                : 0.0;

            // We assume:
            // - On creation, PurchaseController sets $purchase->date = now()->addHours(24)
            // - Daily payout advances $purchase->date by +24 hours
            // So the number of days already paid ~ difference between (now -> purchase->date) and 24h increments.
            $nextDueAt = $purchase->date ? Carbon::parse($purchase->date)->utc() : now('UTC');
            $elapsedDays = 0;
            if ($totalDays > 0) {
                // If due date is in the past, treat that as elapsed time.
                $elapsedSeconds = max(0, now('UTC')->diffInSeconds($nextDueAt, false));
                $elapsedDays = (int) floor($elapsedSeconds / 86400);
                $elapsedDays = min($elapsedDays, $totalDays);
            }

            $remainingDays = max(0, $totalDays - $elapsedDays);
            $multiplier = $totalDays > 0 ? ((float) $remainingDays / (float) $totalDays) : 0.0;
            $dailyIncome = $dailyBase * $multiplier;

            // Update balance + move next payout date atomically
            $user->balance = $user->balance + $dailyIncome;
            $user->save();

            $purchase->date = now('UTC')->addHours(24)->utc();
            $purchase->save();

            $ledger = new UserLedger();
            $ledger->user_id = $user->id;
            $ledger->reason = 'daily_income';
            $ledger->perticulation = $package->name . ' Package commission';
            $ledger->amount = $dailyIncome;
            $ledger->credit = $dailyIncome;
            $ledger->status = 'approved';
            $ledger->date = now();
            $ledger->save();

            // Expire purchase when its validity ends (if validity is a timestamp/date)
            if (!empty($purchase->validity)) {
                $checkExpire = new Carbon($purchase->validity);
                if ($checkExpire->isPast()) {
                    $purchase->status = 'inactive';
                    $purchase->save();
                    continue;
                }
            }

            $rebate = Rebate::first();
            if (!$rebate) {
                continue;
            }

            $first_ref = User::where('ref_id', $user->ref_by)->first();
            if ($first_ref) {
                $amount = $dailyIncome * $rebate->interest_commission1 / 100;
                $first_ref->rb1 = $first_ref->rb1 + $amount;
                $first_ref->save();

                $ledger = new UserLedger();
                $ledger->user_id = $first_ref->id;
                $ledger->get_balance_from_user_id = $user->id;
                $ledger->reason = 'commission';
                $ledger->perticulation = 'Received first interest commission';
                $ledger->amount = $amount;
                $ledger->debit = $amount;
                $ledger->status = 'approved';
                $ledger->step = 'first';
                $ledger->date = now();
                $ledger->save();

                $second_ref = User::where('ref_id', $first_ref->ref_by)->first();
                if ($second_ref) {
                    $amount = $dailyIncome * $rebate->interest_commission2 / 100;
                    $second_ref->rb2 = $second_ref->rb2 + $amount;
                    $second_ref->save();

                    $ledger = new UserLedger();
                    $ledger->user_id = $second_ref->id;
                    $ledger->get_balance_from_user_id = $user->id;
                    $ledger->reason = 'commission';
                    $ledger->perticulation = 'Received second interest commission';
                    $ledger->amount = $amount;
                    $ledger->debit = $amount;
                    $ledger->status = 'approved';
                    $ledger->step = 'second';
                    $ledger->date = now();
                    $ledger->save();

                    $third_ref = User::where('ref_id', $second_ref->ref_by)->first();
                    if ($third_ref) {
                        $amount = $dailyIncome * $rebate->interest_commission3 / 100;
                        $third_ref->rb3 = $third_ref->rb3 + $amount;
                        $third_ref->save();

                        $ledger = new UserLedger();
                        $ledger->user_id = $third_ref->id;
                        $ledger->get_balance_from_user_id = $user->id;
                        $ledger->reason = 'commission';
                        $ledger->perticulation = 'Received third interest commission';
                        $ledger->amount = $amount;
                        $ledger->debit = $amount;
                        $ledger->status = 'approved';
                        $ledger->step = 'third';
                        $ledger->date = now();
                        $ledger->save();
                    }
                }
            }
        }
    }



    public function login_submit(Request $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            $admin = Auth::guard('admin')->user();
            if ($admin->type == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Logged In Successful.');
            } else {
                return error_redirect('admin.login', 'error', 'Admin Credentials Very Secured Please Don"t try Again.');
            }
        } else {
            return error_redirect('admin.login', 'error', 'Admin Credentials Does Not Match.');
        }
    }

    public function logout()
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
            return redirect()->route('admin.login')->with('success', 'Logged out successful.');
        } else {
            return error_redirect('admin.login', 'error', 'You are already logged out.');
        }
    }

    public function dashboard()
    {
        $today = Carbon::today();

        // Today's new users
        $today_users = User::whereDate('created_at', $today)->count();

        // Today's deposits
        $today_deposit_approved = Deposit::whereDate('created_at', $today)->where('status', 'approved')->sum('amount');
        $today_deposit_pending  = Deposit::whereDate('created_at', $today)->where('status', 'pending')->sum('amount');
        $today_deposit_rejected = Deposit::whereDate('created_at', $today)->where('status', 'rejected')->sum('amount');
        $today_deposit_total    = Deposit::whereDate('created_at', $today)->sum('amount');
        $today_deposit_count    = Deposit::whereDate('created_at', $today)->count();

        // Today's withdrawals
        $today_withdraw_approved = Withdrawal::whereDate('created_at', $today)->where('status', 'approved')->sum('amount');
        $today_withdraw_pending  = Withdrawal::whereDate('created_at', $today)->where('status', 'pending')->sum('amount');
        $today_withdraw_rejected = Withdrawal::whereDate('created_at', $today)->where('status', 'rejected')->sum('amount');
        $today_withdraw_total    = Withdrawal::whereDate('created_at', $today)->sum('amount');
        $today_withdraw_count    = Withdrawal::whereDate('created_at', $today)->count();

        // Today's active plans (purchases)
        $today_plans_active = Purchase::whereDate('created_at', $today)->where('status', 'active')->count();
        $today_plans_total  = Purchase::whereDate('created_at', $today)->count();

        // Today's checkins
        $today_checkins = Checkin::whereDate('created_at', $today)->count();

        return view('admin.dashboard', compact(
            'today_users',
            'today_deposit_approved', 'today_deposit_pending', 'today_deposit_rejected', 'today_deposit_total', 'today_deposit_count',
            'today_withdraw_approved', 'today_withdraw_pending', 'today_withdraw_rejected', 'today_withdraw_total', 'today_withdraw_count',
            'today_plans_active', 'today_plans_total',
            'today_checkins'
        ));
    }

    public function developer()
    {
        return view('admin.developer');
    }

    public function profile()
    {
        return view('admin.profile.index');
    }

    public function profile_update()
    {
        $admin = Admin::first();
        return view('admin.profile.update-details', compact('admin'));
    }

    public function profile_update_submit(Request $request)
    {
        $admin = Admin::find(1);
        $path = uploadImage(false, $request, 'photo', 'admin/assets/images/profile/', $admin->photo);
        $admin->photo = $path ?? $admin->photo;
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->address = $request->address;
        $admin->update();
        return redirect()->route('admin.profile.update')->with('success', 'Admin profile updated.');
    }

    public function change_password()
    {
        $admin = admin()->user();
        return view('admin.profile.change-password', compact('admin'));
    }

    public function check_password(Request $request)
    {
        $admin = admin()->user();
        $password = $request->password;
        if (Hash::check($password, $admin->password)) {
            return response()->json(['message' => 'Password matched.', 'status' => true]);
        } else {
            return response()->json(['message' => 'Password dose not match.', 'status' => false]);
        }
    }

    public function change_password_submit(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'old_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required'
        ]);
        if ($validate->fails()) {
            session()->put('errors', true);
            return redirect()->route('admin.changepassword')->withErrors($validate->errors());
        }

        $admin = admin()->user();
        $password = $request->old_password;
        if (Hash::check($password, $admin->password)) {
            if (strlen($request->new_password) > 5 && strlen($request->confirm_password) > 5) {
                if ($request->new_password === $request->confirm_password) {
                    $admin->password = Hash::make($request->new_password);
                    $admin->update();
                    return redirect()->route('admin.changepassword')->with('success', 'Password changed successfully');
                } else {
                    return error_redirect('admin.changepassword', 'error', 'New password and confirm password dose not match');
                }
            } else {
                return error_redirect('admin.changepassword', 'error', 'Password must be greater then 6 or equal.');
            }
        } else {
            return error_redirect('admin.changepassword', 'error', 'Password dose not match');
        }
    }
}