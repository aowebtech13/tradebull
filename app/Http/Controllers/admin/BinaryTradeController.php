<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\BinaryTrade;
use App\Models\Setting;
use Illuminate\Http\Request;

class BinaryTradeController extends Controller
{
    // ── Live open trades page ───────────────────────────────────────
    public function live()
    {
        $trades = BinaryTrade::with('user')
            ->where('result', 'open')
            ->orderByDesc('id')
            ->get();

        return view('admin.pages.binary_trade.live', compact('trades'));
    }

    // ── Live JSON endpoint (auto-refresh) ──────────────────────────
    public function liveJson()
    {
        $trades = BinaryTrade::with('user')
            ->where('result', 'open')
            ->orderByDesc('id')
            ->get()
            ->map(function ($trade) {
                $left = $trade->closes_at
                    ? max(0, $trade->closes_at->timestamp - now()->timestamp)
                    : 0;

                return [
                    'id'             => $trade->id,
                    'user'           => $trade->user?->name ?? 'Deleted User',
                    'email'          => $trade->user?->email ?? '-',
                    'symbol'         => $trade->symbol,
                    'direction'      => $trade->direction,
                    'amount'         => price($trade->amount),
                    'open_price'     => $trade->open_price ?? '-',
                    'left_seconds'   => $left,
                    'opened_at'      => $trade->opened_at?->format('d-m-Y H:i:s') ?? '-',
                    'closes_at'      => $trade->closes_at?->format('d-m-Y H:i:s') ?? '-',
                    'closes_at_past' => $trade->closes_at?->isPast() ?? false,
                ];
            });

        return response()->json(['success' => true, 'count' => $trades->count(), 'trades' => $trades]);
    }

    // ── Trade history page ─────────────────────────────────────────
    public function history()
    {
        $trades = BinaryTrade::with('user')
            ->whereIn('result', ['win', 'loss', 'draw'])
            ->orderByDesc('id')
            ->paginate(30);

        return view('admin.pages.binary_trade.history', compact('trades'));
    }

    // ── Force-resolve a trade (admin override) ─────────────────────
    public function forceResolve(Request $request)
    {
        $trade = BinaryTrade::where('id', $request->trade_id)
            ->where('result', 'open')
            ->first();

        if (!$trade) {
            return response()->json(['success' => false, 'message' => 'Trade not found or already resolved.']);
        }

        $result = $request->result; // 'win' | 'loss' | 'draw'

        $user   = $trade->user;
        $profit = 0;

        if ($result === 'win') {
            $profit = round($trade->amount * ((setting('trade_profit') ?: 80) / 100), 2);
            if ($user) {
                $user->balance += $trade->amount + $profit;
                $user->save();
            }
        } elseif ($result === 'draw') {
            if ($user) {
                $user->balance += $trade->amount;
                $user->save();
            }
        }

        $trade->update([
            'result'     => $result,
            'profit'     => $profit,
            'close_price'=> null,
            'closed_at'  => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Trade resolved as ' . strtoupper($result)]);
    }

    // ── Binary Trade Settings page ─────────────────────────────────
    public function settings()
    {
        $setting = Setting::first();
        return view('admin.pages.binary_trade.settings', compact('setting'));
    }

    // ── Save Binary Trade Settings ─────────────────────────────────
    public function settingsUpdate(Request $request)
    {
        $request->validate([
            'trade_profit'     => 'required|numeric|min:1|max:200',
            'trade_min_amount' => 'required|numeric|min:1',
            'trade_max_amount' => 'required|numeric|min:1',
            'trade_timers'     => 'required|array|min:1',
            'trade_timers.*'   => 'integer|min:10',
            'trade_assets'     => 'nullable|string',
        ]);

        $setting = Setting::findOrFail(1);
        $setting->trade_profit     = $request->trade_profit;
        $setting->trade_min_amount = $request->trade_min_amount;
        $setting->trade_max_amount = $request->trade_max_amount;
        $setting->trade_timers     = implode(',', $request->trade_timers);
        $setting->trade_assets     = $request->trade_assets;
        $setting->save();

        return redirect()->route('admin.binary-trade.settings')
                         ->with('success', 'Binary Trade settings saved successfully.');
    }
}
