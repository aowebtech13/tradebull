<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\BinaryTrade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BinaryTradingController extends Controller
{
    public function index()
    {
        return view('app.main.trading.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'symbol' => 'required|string',
            'amount' => 'required|numeric|min:1',
            'trade_type' => 'required|in:call,put',
            'duration_minutes' => 'required|numeric|min:1',
            'entry_price' => 'required|numeric'
        ]);

        $user = Auth::user();

        if ($user->balance < $request->amount) {
            return response()->json(['success' => false, 'message' => 'Insufficient balance']);
        }

        // Deduct balance
        $user->balance -= $request->amount;
        $user->save();

        $trade = BinaryTrade::create([
            'user_id' => $user->id,
            'symbol' => $request->symbol,
            'amount' => $request->amount,
            'trade_type' => $request->trade_type,
            'duration_minutes' => $request->duration_minutes,
            'entry_price' => $request->entry_price,
            'status' => 'pending',
            'is_resolved' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Trade placed successfully',
            'trade' => [
                'id' => $trade->id,
                'user_balance' => number_format($user->balance, 2)
            ]
        ]);
    }

    public function history()
    {
        $trades = BinaryTrade::where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->take(50)
                    ->get();
        return response()->json(['success' => true, 'trades' => $trades]);
    }

    public function resolve(Request $request)
    {
        $request->validate([
            'trade_id' => 'required|exists:binary_trades,id',
            'exit_price' => 'required|numeric'
        ]);

        $trade = BinaryTrade::where('user_id', Auth::id())
                    ->where('id', $request->trade_id)
                    ->where('is_resolved', false)
                    ->first();

        if (!$trade) {
            return response()->json(['success' => false, 'message' => 'Trade not found or already resolved']);
        }

        $trade->exit_price = $request->exit_price;
        $trade->is_resolved = true;

        $user = Auth::user();
        $payout_percentage = 80; // Example 80% payout

        if ($trade->trade_type == 'call') {
            if ($trade->exit_price > $trade->entry_price) {
                // Won
                $trade->status = 'won';
                $profit = $trade->amount * ($payout_percentage / 100);
                $user->balance += ($trade->amount + $profit);
            } elseif ($trade->exit_price < $trade->entry_price) {
                // Lost
                $trade->status = 'lost';
            } else {
                // Draw
                $trade->status = 'draw';
                $user->balance += $trade->amount;
            }
        } else {
            // Put
            if ($trade->exit_price < $trade->entry_price) {
                // Won
                $trade->status = 'won';
                $profit = $trade->amount * ($payout_percentage / 100);
                $user->balance += ($trade->amount + $profit);
            } elseif ($trade->exit_price > $trade->entry_price) {
                // Lost
                $trade->status = 'lost';
            } else {
                // Draw
                $trade->status = 'draw';
                $user->balance += $trade->amount;
            }
        }

        $user->save();
        $trade->save();

        return response()->json([
            'success' => true,
            'message' => 'Trade resolved',
            'trade' => $trade,
            'new_balance' => $user->balance
        ]);
    }
}
