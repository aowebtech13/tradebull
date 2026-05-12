<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\BonusLedger;
use App\Models\Checkin;
use App\Models\Commission;
use App\Models\Deposit;
use App\Models\Fund;
use App\Models\Improvment;
use App\Models\Mining;
use App\Models\Notice;
use App\Models\Package;
use App\Models\PaymentMethod;
use App\Models\Purchase;
use App\Models\Task;
use App\Models\TaskRequest;
use App\Models\User;
use App\Models\UserLedger;
use App\Models\VipSlider;
use App\Models\AppSlider;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('app.main.index');
    }
     public function single_deposit__pay($amount, $channel)
    {
        // Enforce OxPay for all users; ignore the passed $channel.
        // Resolve OxPay payment method configuration safely.
        // Some deployments use `channel`, others may store `type`/`name`/`slug`.
        $oxapay = PaymentMethod::where('channel', 'oxapay')->first();
        if (!$oxapay) {
            $oxapay = PaymentMethod::where('type', 'oxapay')->first();
        }
        if (!$oxapay) {
            $oxapay = PaymentMethod::where('name', 'oxapay')->first();
        }
        if (!$oxapay) {
            $oxapay = PaymentMethod::where('slug', 'oxapay')->first();
        }

        if (!$oxapay) {
            \Log::error('OxaPay payment method not configured: no PaymentMethod row for oxapay', [
                'user_id' => user()->id,
            ]);
            return redirect()->route('user.deposit')->with('error', 'OxaPay not configured (missing payment method record)');
        }


        $amount = (float) $amount;
        if ($amount <= 0) {
            return redirect()->route('user.deposit')->with('error', 'Invalid amount');
        }

        // Prevent repeated initiation: if user already has a pending oxapay deposit for this amount, show it instead.
        $existing = Deposit::where('user_id', user()->id)
            ->where('method_name', 'oxapay')
            ->where('amount', $amount)
            ->whereIn('status', ['pending'])
            ->orderByDesc('id')
            ->first();

        if ($existing) {
        $payload = json_decode($existing->provider_payload ?? 'null', true);
            $payLink = $payload['payLink'] ?? ($payload['payLink'] ?? null);
            return view('app.main.deposit.wallet', ['amount' => $existing->amount, 'oxapay' => $oxapay, 'payLink' => $payLink]);

        }



        // --- OxPay initiation -> redirect to payLink ---
        $merchantApiKey = env('OXPAY_MERCHANT_API_KEY');
        if (empty($merchantApiKey)) {
            return redirect()->route('user.deposit')->with('error', 'OxaPay API key not configured (OXPAY_MERCHANT_API_KEY)');
        }

        // IMPORTANT: webhook must be able to find this deposit by `order_id`.
        // We'll set our deposit order_id = OxPay trackId so webhook can lookup safely.
        $trackId = (string) random_int(10000000, 99999999);

        // Create deposit BEFORE redirecting to OxPay.
        $deposit = new Deposit();
        $deposit->user_id = user()->id;
        $deposit->method_name = 'oxapay';
        $deposit->address = $oxapay->address;
        $deposit->order_id = $trackId;
        // Some deposits table schemas require method_number not-null.
        // Use a safe placeholder value.
        // transaction_id might be NOT NULL in some DB schemas.
        // Use a safe placeholder until OxPay sends the real value via webhook.
        $deposit->transaction_id = (string) random_int(10000000, 99999999);

        if (\Illuminate\Support\Facades\Schema::hasColumn('deposits', 'method_number')) {
            $deposit->method_number = '01000000000';
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('deposits', 'number')) {
            $deposit->number = '01000000000';
        }


        // Some deployments of this project may not have `final_amount` on `deposits`.
        // Fallback to `amount` only.
        $deposit->amount = $amount;
        $deposit->date = now();
        $deposit->status = 'pending';
        $deposit->provider_status = 'created';
        $deposit->provider_payload = null;

        if (\Illuminate\Support\Facades\Schema::hasColumn('deposits', 'final_amount')) {
            $deposit->final_amount = $amount;
        }

        $deposit->save();


        $payload = [
            'merchant_api_key' => $merchantApiKey,
            'amount' => $amount,
            'trackId' => $trackId,
        ];

        $ch = curl_init('https://api.oxapay.com/v1/payment/invoice');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'merchant_api_key: ' . $merchantApiKey,
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
        ]);

        $raw = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        $data = is_string($raw) ? json_decode($raw, true) : null;

        // OxPay response may contain redirect URL under different keys.
        // Observed format:
        // {"data":{"payment_url":"https://...","track_id":"..."}, ...}
        $payLink = null;
        if (is_array($data)) {
            $payLink = $data['payLink'] ?? null;
            $payLink = $payLink ?? ($data['payment_url'] ?? null);
            $payLink = $payLink ?? ($data['data']['payment_url'] ?? null);
            $payLink = $payLink ?? ($data['data']['payLink'] ?? null);
        }

        if ($curlErr || $httpCode < 200 || $httpCode >= 300 || !is_array($data) || empty($payLink)) {
            // Mark deposit as rejected so it doesn't stay pending forever.
            $deposit->provider_status = 'invoice_create_failed';
            $deposit->provider_payload = $data ? json_encode($data) : null;
            $deposit->save();

            \Log::error('OxPay invoice creation failed', [
                'user_id' => user()->id,
                'amount' => $amount,
                'channel' => 'oxapay',
                'trackId' => $trackId,
                'httpCode' => $httpCode,
                'curlErr' => $curlErr,
                'raw_response' => is_string($raw) ? $raw : null,
                'decoded_response' => $data,
            ]);

            return redirect()->route('user.deposit')->with('error', 'OxPay deposit error: ' . ($curlErr ?: 'Invalid response') . ' (http:' . $httpCode . ')');
        }

        $deposit->provider_payload = json_encode($data);
        $deposit->provider_status = 'invoice_created';
        $deposit->save();

        return redirect()->away($payLink);
    }



     public function apiPayment(Request $request)
    {
        $model = new Deposit();
        $model->user_id = \auth()->id();
        $model->method_name = $request->channel;
        $model->address = $request->address;
        $model->order_id = rand(0,999999);
        $model->transaction_id = $request->transaction;
        $model->amount = $request->amount;
        $model->date = date('d-m-Y H:i:s');
        $model->status = 'pending';
        $model->save();

        return redirect('deposit')->with('success', 'Successful');
    }
 public function payment_Confirm(Request $request){
        $channel = PaymentMethod::where('id', $request->channel_id)->first();

        $model = new Deposit();
        $model->user_id = user()->id;
        $model->method_name = $channel->channel;
        $model->order_id = $request->ref;
        $model->transaction_id = $request->transaction_id;
        $model->address = $request->address;
        $model->amount = $request->amount;
        $model->final_amount = $request->amount;
        $model->date = now();
        $model->status = 'pending';

        // Handle screenshot upload
        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $filename = 'deposit_' . user()->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/deposits/screenshots'), $filename);
            $model->screenshot = 'upload/deposits/screenshots/' . $filename;
        }

        $model->save();

        return redirect()->route('user.deposit')->with('success', 'Deposit submitted successfully. Pending review.');
    }

    public function return_pay_number($method){
        $method = DB::table('payment_methods')->where('type', $method)->inRandomOrder()->first();
        return response()->json(['status'=> true, 'data'=> $method]);
    }

    public function rechargeApi(Request $request)
    {
        if (Deposit::where('order_id', $request->oid)->first()){
            return response()->json(['status', false, 'message'=> 'Submitted successfully']);
        }
        if ($request->has('amount') && $request->has('channel') && $request->has('transaction_id') && $request->has('number') && $request->has('uid')){
            $model = new Deposit();
            $model->user_id = $request->uid;
            $model->channel = $request->channel;
            $model->number = $request->number;
            $model->order_id = $request->oid;
            $model->transaction_id = $request->transaction_id;
            $model->amount = $request->amount;
            $model->date = date('d-m-Y H:i:s');
            $model->status = 'pending';
            $model->save();
            return response()->json(['status', true, 'message'=> 'Submitted successfully']);
        }
    }

    public function apply_task_commission($task_id){
        $task = Task::where('id', $task_id)->first();
        $apply = TaskRequest::where('task_id', $task_id)->where('user_id', auth()->id())->first();
        if ($apply){
            return redirect('task')->with('success', 'Already you have received the reward');
        }

        if ($task){
            $referUser = User::where('ref_by', auth()->user()->ref_id)->where('investor', 1)->get();
            if ($referUser->count() >= $task->team_size){
                $model = new TaskRequest();
                $model->task_id = $task->id;
                $model->user_id = auth()->id();
                $model->team_invest = $task->invest;
                $model->team_size = $task->team_size;
                $model->save();

                $ledger = new UserLedger();
                $ledger->user_id = auth()->id();
                $ledger->reason = 'rebate';
                $ledger->perticulation = 'Team Investor Reward received successful';
                $ledger->amount = $task->bonus;
                $ledger->debit = $task->bonus;
                $ledger->status = 'approved';
                $ledger->date = now();
                $ledger->save();

                $auth = auth()->user();
                $auth->balance = $auth->balance + $task->bonus;
                $auth->save();

                return redirect('task')->with('success', 'Request sent successful.');
            }else{
                return redirect('task')->with('error', 'Please improve your team.');
            }
        }
        return back();
    }


    public function vip()
    {
        return view('app.main.vip');
    }

  



    public function vip_details($id)
    {
        $package = Package::where('id', $id)->first();
        return view('app.main.vip_details', compact('package'));
    }

    public function message()
    {
        return view('app.main.message');
    }

    public function purchase_history()
    {
        return view('app.main.purchase_history');
    }



    public function trade_history()
    {

        $s = \App\Models\Setting::first();
        $timers = array_map('intval', explode(',', $s->trade_timers ?? '30,60,300,1800'));
        sort($timers);
        $tradeSettings = [
            'trade_profit'     => (float) ($s->trade_profit ?? 80),
            'trade_min_amount' => (float) ($s->trade_min_amount ?? 100),
            'trade_max_amount' => (float) ($s->trade_max_amount ?? 100000),
            'trade_timers'     => $timers,
            'trade_assets'     => $s->trade_assets ?? "BTCUSDT:BTC/USDT\nETHUSDT:ETH/USDT\nSOLUSDT:SOL/USDT\nBNBUSDT:BNB/USDT\nXRPUSDT:XRP/USDT\nDOGEUSDT:DOGE/USDT",
        ];
        return view('app.main.trading.index', compact('tradeSettings'));
    }


    public function trade_log()
    {
        return view('app.main.trading.log');
    }

    public function trade_settings()
    {
        $s = \App\Models\Setting::first();
        $timers = array_map('intval', explode(',', $s->trade_timers ?? '30,60,300,1800'));
        sort($timers);
        return response()->json([
            'trade_profit'     => (float) ($s->trade_profit ?? 80),
            'trade_min_amount' => (float) ($s->trade_min_amount ?? 100),
            'trade_max_amount' => (float) ($s->trade_max_amount ?? 100000),
            'trade_timers'     => $timers,
            'trade_assets'     => $s->trade_assets ?? "BTCUSDT:BTC/USDT\nETHUSDT:ETH/USDT\nSOLUSDT:SOL/USDT\nBNBUSDT:BNB/USDT\nXRPUSDT:XRP/USDT\nDOGEUSDT:DOGE/USDT",
        ]);
    }

    public function trade_history_list(Request $request)
    {
        $limit = $request->input('limit', 5);

        $pending_trades = \App\Models\BinaryTrade::where('user_id', auth()->id())
            ->where('result', 'open')
            ->orderByDesc('id')
            ->get();

        $settled_trades_query = \App\Models\BinaryTrade::where('user_id', auth()->id())
            ->where('result', '!=', 'open')
            ->orderByDesc('id');

        if ($limit !== 'all') {
            $settled_trades_query->limit((int)$limit);
        }
        $settled_trades = $settled_trades_query->get();

        $trades = $pending_trades->merge($settled_trades)
            ->sortByDesc('id')
            ->values()
            ->map(function ($trade) {
                if ($trade->result === 'open') {
                    $status = 'pending';
                } elseif ($trade->result === 'win') {
                    $status = 'won';
                } elseif ($trade->result === 'loss') {
                    $status = 'lost';
                } else {
                    $status = 'draw';
                }

                $left_seconds = 0;
                if ($status === 'pending') {
                    $left_seconds = max(0, $trade->closes_at->timestamp - now()->timestamp);
                }

                return [
                    'id'               => $trade->id,
                    'symbol'           => $trade->symbol,
                    'trade_type'       => $trade->direction === 'up' ? 'call' : 'put',
                    'amount'           => $trade->amount,
                    'entry_price'      => $trade->open_price,
                    'close_price'      => $trade->close_price,
                    'status'           => $status,
                    'duration_minutes' => $trade->duration / 60,
                    'left_seconds'     => $left_seconds,
                    'created_at'       => $trade->created_at,
                ];
            });

        return response()->json(['success' => true, 'trades' => $trades]);
    }

    public function trade_store(Request $request)
    {
        $s = \App\Models\Setting::first();
        $min = (float)($s->trade_min_amount ?? 10);
        $max = (float)($s->trade_max_amount ?? 1000000);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'amount'           => "required|numeric|min:{$min}|max:{$max}",
            'trade_type'       => 'required|in:call,put',
            'duration_minutes' => 'required|numeric|min:0.5',
            'symbol'           => 'nullable|string|max:20',
            'entry_price'      => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        $user = User::find(auth()->id());

        if ($user->balance < $request->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient balance.']);
        }

        // Deduct balance
        $user->balance -= $request->amount;
        $user->save();

        // Create trade
        $trade = \App\Models\BinaryTrade::create([
            'user_id'    => $user->id,
            'amount'     => $request->amount,
            'direction'  => $request->trade_type === 'call' ? 'up' : 'down',
            'open_price' => $request->entry_price,
            'symbol'     => $request->symbol ?? 'BTC/USDT',
            'duration'   => $request->duration_minutes * 60,
            'result'     => 'open',
            'opened_at'  => now(),
            'closes_at'  => now()->addSeconds($request->duration_minutes * 60),
        ]);

        return response()->json([
            'success' => true, 
            'trade'   => [
                'id'           => $trade->id,
                'user_balance' => $user->balance
            ],
            'message' => 'Trade placed successfully.'
        ]);
    }

    public function trade_resolve(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'trade_id'   => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        $trade = \App\Models\BinaryTrade::where('id', $request->trade_id)
            ->where('user_id', auth()->id())
            ->where('result', 'open')
            ->first();

        if (!$trade) {
            return response()->json(['success' => false, 'message' => 'Trade not found or already resolved.']);
        }

        $closes_at = $trade->closes_at;
        
        if (now()->lessThan($closes_at)) {
            return response()->json(['success' => false, 'message' => 'Trade has not expired yet.']);
        }

        // ═══════════════════════════════════════════════════════════════════
        // HISTORICAL PRICE — Binance API → MEXC Fallback
        // ═══════════════════════════════════════════════════════════════════
        $fetched_exit_price = null;
        $rawSym  = strtoupper(str_replace(['/', '-', '_', ' '], '', $trade->symbol ?: 'BTCUSDT'));
        $closeMs = $closes_at->timestamp * 1000;
        $startMs = $closeMs - 60000;

        // Shared HTTP helper
        $fetchUrl = function(string $url): ?string {
            try {
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL            => $url,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 7,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
                ]);
                $r = curl_exec($ch); curl_close($ch);
                return $r ?: null;
            } catch (\Exception $e) { return null; }
        };

        // ── Source 1: Binance Spot aggTrades (Exact second accuracy) ────────
        if (is_null($fetched_exit_price)) {
            // Fetch the last trade that happened at or before the close time
            $body = json_decode($fetchUrl("https://api.binance.com/api/v3/aggTrades?symbol={$rawSym}&endTime={$closeMs}&limit=1"), true);
            if (is_array($body) && !empty($body) && isset($body[0]) && is_array($body[0])) {
                $lastTrade = end($body);
                if (isset($lastTrade['p']) && (float)$lastTrade['p'] > 0)
                    $fetched_exit_price = (float) $lastTrade['p'];
            }
        }

        // ── Source 2: MEXC fallback (Using klines as they don't have a simple historical tick API)
        if (is_null($fetched_exit_price)) {
            $body = json_decode($fetchUrl("https://api.mexc.com/api/v3/klines?symbol={$rawSym}&interval=1m&startTime={$startMs}&endTime={$closeMs}&limit=2"), true);
            if (is_array($body) && !empty($body) && isset($body[0]) && is_array($body[0])) {
                $last = end($body);
                if (isset($last[4]) && (float)$last[4] > 0)
                    $fetched_exit_price = (float) $last[4];
            }
        }

        // All sources exhausted — draw returns stake (never wrong price)



        $user       = User::find(auth()->id());
        $open_price = (float) $trade->open_price;
        $direction  = $trade->direction;
        $result     = 'draw';
        $profit     = 0;

        if (!is_null($fetched_exit_price) && $fetched_exit_price > 0) {
            // Reliable historical price obtained — determine win/loss
            if ($direction === 'up') {
                if ($fetched_exit_price > $open_price)     $result = 'win';
                elseif ($fetched_exit_price < $open_price) $result = 'loss';
            } elseif ($direction === 'down') {
                if ($fetched_exit_price < $open_price)     $result = 'win';
                elseif ($fetched_exit_price > $open_price) $result = 'loss';
            }
        }
        // If both Binance API calls failed: result stays 'draw'
        // (stake is returned — NEVER use current live price as that is a different moment)

        $exit_price = $fetched_exit_price ?? $open_price;
        $s = \App\Models\Setting::first();
        $profitP = (float)($s->trade_profit ?? 80) / 100;

        if ($result === 'win') {
            $profit = round($trade->amount * $profitP, 2);
            $user->balance += ($trade->amount + $profit);
            $user->save();
        } elseif ($result === 'draw') {
            $user->balance += $trade->amount; // refund stake
            $user->save();
        }
        // loss: amount already deducted on placement — nothing to add back

        $trade->update([
            'result'      => $result,
            'profit'      => $profit,
            'close_price' => $exit_price,
            'closed_at'   => $closes_at, // actual expiry time, not "now"
        ]);

        $status = match ($result) {
            'win'  => 'won',
            'loss' => 'lost',
            default => 'draw',
        };

        return response()->json([
            'success'     => true,
            'trade'       => ['status' => $status],
            'new_balance' => $user->balance,
            'message'     => 'Trade resolved.',
        ]);
    }

    public function history()
    {
        return view('app.main.history');
    }

    public function history_all()
    {
        return view('app.main.history_all');
    }

    public function ordered()
    {
        return view('app.main.ordered');
    }


    public function exchange()
    {
        return view('app.main.exchange');
    }

    public function checkin()
    {
        $user = \auth()->user();
        if ($user->checkin > 5){
            $checkin = new Checkin();
            $checkin->user_id = $user->id;
            $checkin->date = date('Y-m-d');
            $checkin->amount = $user->checkin;
            $checkin->save();

            $userUpdate = User::where('id', $user->id)->first();
            $userUpdate->balance = $user->balance + $user->checkin;
            $userUpdate->checkin = 0;
            $userUpdate->save();

            $ledger = new UserLedger();
            $ledger->user_id = $user->id;
            $ledger->reason = 'checkin';
            $ledger->perticulation = 'checkin commission received';
            $ledger->amount = $user->checkin;
            $ledger->debit = $user->checkin;
            $ledger->status = 'approved';
            $ledger->step = 'third';
            $ledger->date = date('d-m-Y H:i');
            $ledger->save();
 return redirect()->back()->with('error', 'Check-in balance received.');
            
        }else{
            return redirect()->back()->with('error', 'Please Wait.');
        }
    }

    public function vip_commission()
    {
        return view('app.main.vip_commission');
    }

    public function task()
    {
        $user = Auth::user();
        //First Level Users
        $first_level_users = User::where('ref_by', $user->ref_id)->get();
        $first_level_users_ids = [];
        foreach ($first_level_users as $user) {
            array_push($first_level_users_ids, $user->id);
        }

        //Second Level Users
        $second_level_users_ids = [];
        foreach ($first_level_users as $element) {
            $users = User::where('ref_by', $element->ref_id)->get();
            foreach ($users as $user) {
                array_push($second_level_users_ids, $user->id);
            }
        }
        $second_level_users = User::whereIn('id', $second_level_users_ids)->get();

        //Third Level Users
        $third_level_users_ids = [];
        foreach ($second_level_users as $element) {
            $users = User::where('ref_by', $element->ref_id)->get();
            foreach ($users as $user) {
                array_push($third_level_users_ids, $user->id);
            }
        }
        $third_level_users = User::whereIn('id', $third_level_users_ids)->get();
        $team_size = $first_level_users->count() + $second_level_users->count() + $third_level_users->count();

        //Get level wise user ids
        $first_ids = $first_level_users->pluck('id'); //first
        $second_ids = $second_level_users->pluck('id'); //Second
        $third_ids = $third_level_users->pluck('id'); //Third

        $lv1Recharge = Deposit::whereIn('user_id', $first_ids)->where('status', 'approved')->sum('amount');
        $lv2Recharge = Deposit::whereIn('user_id', $second_ids)->where('status', 'approved')->sum('amount');
        $lv3Recharge = Deposit::whereIn('user_id', $third_ids)->where('status', 'approved')->sum('amount');
        $lvTotalDeposit = $lv1Recharge + $lv2Recharge + $lv3Recharge;

        $lv1Withdraw = Withdrawal::whereIn('user_id', $first_ids)->where('status', 'approved')->sum('amount');
        $lv2Withdraw = Withdrawal::whereIn('user_id', $second_ids)->where('status', 'approved')->sum('amount');
        $lv3Withdraw = Withdrawal::whereIn('user_id', $third_ids)->where('status', 'approved')->sum('amount');
        $lvTotalWithdraw = $lv1Withdraw + $lv2Withdraw + $lv3Withdraw;

        $activeMembers1 = Deposit::whereIn('user_id', $first_ids)->where('status', 'approved')->groupBy('user_id')->count();
        $activeMembers2 = Deposit::whereIn('user_id', $second_ids)->where('status', 'approved')->groupBy('user_id')->count();
        $activeMembers3 = Deposit::whereIn('user_id', $third_ids)->where('status', 'approved')->groupBy('user_id')->count();


        $Lv1active = 0;
        $Lv2active = 0;
        $Lv3active = 0;

        foreach ($first_level_users as $uuss) {
            $purchase = Purchase::where('user_id', $uuss->id)->first();
            if ($purchase) {
                $Lv1active = $Lv1active + 1;
            }
        }
        foreach ($second_level_users as $uuss) {
            $purchase = Purchase::where('user_id', $uuss->id)->first();
            if ($purchase) {
                $Lv2active = $Lv2active + 1;
            }
        }
        foreach ($third_level_users as $uuss) {
            $purchase = Purchase::where('user_id', $uuss->id)->first();
            if ($purchase) {
                $Lv3active = $Lv3active + 1;
            }
        }

        $teamTotalActiveMembers = $Lv1active + $Lv2active + $Lv3active;


        return view('app.main.task', compact('team_size', 'teamTotalActiveMembers', 'lv1Recharge', 'lv2Recharge', 'lv3Recharge', 'lv1Withdraw', 'lv2Withdraw', 'lv3Withdraw', 'first_level_users', 'second_level_users', 'third_level_users'));
    }

    public function task_history()
    {
        return view('app.main.task_history');
    }

    public function reword_history()
    {
        return view('app.main.reword_history');
    }

    public function recharge_history()
    {
        return view('app.main.deposit_history');
    }

    public function commission()
    {
        return view('app.main.commission');
    }

    public function amount_history()
    {
        return view('app.main.amount_history');
    }

    public function package_details($id)
    {
        $package = Package::find($id);
        return view('app.main.package_details', compact('package'));
    }

    public function profile()
    {
        return view('app.main.profile');
    }

    public function team()
    {
        return view('app.main.team.index');
    }


    public function setting()
    {
        return view('app.main.mine.setting');
    }

    public function recharge()
    {
        return view('app.main.deposit.index');
    }

    public function recharge_amount($amount)
    {
        return view('app.main.deposit.recharge_confirm', compact('amount'));
    }


    public function update_profile(Request $request)
    {
        $user = User::find(Auth::id());
        $path = uploadImage(false, $request, 'photo', 'upload/profile/', 200, 200, $user->photo);
        $user->photo = $path ?? $user->photo;

        $user->update();
        return redirect()->route('my.profile')->with('success', 'Successful');
    }

    public function personal_details()
    {
        return view('app.main.update_personal_details');
    }

    public function card()
    {
        $methods = PaymentMethod::where('status', 'active')->where('id', '!=', 4)->get();

        return view('app.main.gateway_setup', compact('methods'));
    }

    public function setupGateway(Request $request)
    {
        if ($request->name == '' || $request->gateway_method == '' || $request->gateway_number == ''){
            return redirect()->back()->with('success', 'Please enter all information');
        }
        User::where('id', Auth::id())->update([
            'name' => $request->name,
            'gateway_method' => $request->gateway_method,
            'gateway_number' => $request->gateway_number,
        ]);
        return redirect()->route('user.withdraw')->with('success', 'Your bank information updated');
    }

    public function invite()
    {
        return view('app.main.invite');
    }

    public function level()
    {
        return view('app.main.level');
    }


    public function service()
    {
        return view('app.main.service');
    }

    public function app_download()
    {
        $slider = AppSlider::where('status', 'active')->first();
        return view('app.main.app_download', compact('slider'));
    }


    public function appreview()
    {
        return view('app.main.appreview');
    }

    public function rule()
    {
        return view('app.main.rule');
    }

    public function partner()
    {
        return view('app.main.partner');
    }

    public function climRecord()
    {
        return view('app.main.climRecord');
    }

    public function add_bank_create()
    {
        return view('app.main.add_bank_create');
    }

    public function setting_change_password(Request $request)
    {
        //Check current password
        $user = User::find(Auth::id());
        if (Hash::check($request->old_password, $user->password)) {
            if ($request->new_password == $request->confirm_password) {
                $user->password = Hash::make($request->new_password);
                $user->update();
                return redirect()->route('login_password')->with('success', 'Password changed');
            } else {
                return redirect()->route('login_password')->with('success', 'Password not match.');
            }
        } else {
            return redirect()->route('login_password')->with('success', 'Password not match');
        }
    }

    public function confirm_submit(Request $request)
    {
        $data = $request->all();
        $model = new Deposit();
        $model->user_id = $data['ui'];
        $model->method_name = $data['pm'];
        $model->method_number = '01000000000';
        $model->order_id = $data['oid'];
        $model->transaction_id = $data['tid'];
        $model->number = $data['aca'];
        $model->amount = $data['amount'];
        $model->final_amount = $data['amount'];
        $model->usdt = $data['amount'] / setting('rate');
        $model->date = Carbon::now();
        $model->status = 'pending';
        $model->save();
        return response()->json(['status' => true, 'data' => $data]);
    }

    public function download_apk()
    {
        $file = public_path('bpip.apk');
        return response()->file($file, [
            'Content-Type' => 'application/vnd.android.package-archive',
            'Content-Disposition' => 'attachment; filename="bpip.apk"',
        ]);
    }

}






