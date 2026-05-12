<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\User;
use App\Models\UserLedger;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OnepayController extends Controller
{
    /**
     * OxPay payment create endpoint.
     * This repo currently uses manual submission (user enters transaction id / screenshot).
     * We still implement an initiation endpoint for compatibility with “payment api” requirement.
     */
    public function oxpayCreate(Request $request)
    {
        $amount = (float) $request->input('amount');
        $channelId = (int) $request->input('channel_id');
        $userId = (int) $request->input('user_id');

        if ($amount <= 0 || $channelId <= 0 || $userId <= 0) {
            return response()->json(['status' => false, 'message' => 'Invalid request'], 422);
        }

        $paymentMethod = \App\Models\PaymentMethod::find($channelId);
        if (!$paymentMethod || $paymentMethod->channel !== 'oxapay') {
            return response()->json(['status' => false, 'message' => 'OxaPay payment method not configured'], 404);
        }

        $orderId = $request->input('order_id') ?: (string) (random_int(100000, 999999) . '_' . time());

        // Idempotency
        $existing = \App\Models\Deposit::where('order_id', $orderId)->where('user_id', $userId)->first();
        if ($existing) {
            return response()->json(['status' => true, 'data' => [
                'order_id' => $existing->order_id,
                'status' => $existing->status,
                'deposit_id' => $existing->id,
            ]]);
        }

        $deposit = new \App\Models\Deposit();
        $deposit->user_id = $userId;
        $deposit->method_name = 'oxapay';
        $deposit->address = $paymentMethod->address;
        $deposit->order_id = $orderId;
        $deposit->transaction_id = $request->input('transaction_id');
        $deposit->amount = $amount;
        $deposit->final_amount = $amount;
        $deposit->date = now();
        $deposit->status = 'pending';
        $deposit->save();

        return response()->json(['status' => true, 'data' => [
            'order_id' => $deposit->order_id,
            'deposit_id' => $deposit->id,
            'receiver' => $paymentMethod->receiver,
            'address' => $paymentMethod->address,
            'amount' => $deposit->final_amount,
        ]]);
    }

    /**
     * OxPay webhook handler.
     * Since this project flow is manual submission, webhook support is implemented safely:
     * - verifies signature if provided
     * - updates Deposit status to approved/rejected
     */
    public function oxpayWebhook(Request $request)
    {
        $payload = $request->all();

        // Optional signature verification (HMAC SHA256)
        // Expected header: X-OxPay-Signature
        $signatureHeader = $request->header('X-OxPay-Signature');
        // OxPay secret expected in .env: OXPAY_WEBHOOK_SECRET
        // Your current webhook signature example uses the literal secret: VAYCT7-1S0FQY-1CUKMP-STK2BQ
        $webhookSecret = env('OXPAY_WEBHOOK_SECRET');

        if (!empty($webhookSecret) && !empty($signatureHeader)) {
            $rawBody = $request->getContent();
            $expected = hash_hmac('sha256', $rawBody, $webhookSecret);
            if (!hash_equals($expected, $signatureHeader)) {
                return response()->json(['status' => false, 'message' => 'Invalid signature'], 401);
            }
        }

        // Common fields mapping (you can adjust after OxPay docs)
        $orderId = $payload['order_id'] ?? $payload['oid'] ?? null;
        $txId = $payload['transaction_id'] ?? $payload['tid'] ?? null;
        $amount = isset($payload['amount']) ? (float)$payload['amount'] : null;
        $eventStatus = $payload['status'] ?? $payload['payment_status'] ?? null;

        if (!$orderId) {
            return response()->json(['status' => false, 'message' => 'Missing order id'], 400);
        }

        $deposit = \App\Models\Deposit::where('order_id', $orderId)->first();
        if (!$deposit) {
            return response()->json(['status' => false, 'message' => 'Deposit not found'], 404);
        }

        // Idempotency: if already approved, do nothing
        if ($deposit->status === 'approved') {
            return response()->json(['status' => true, 'message' => 'Already processed']);
        }

        $successValues = ['paid', 'success', 'approved', 'completed'];
        $failedValues = ['failed', 'cancelled', 'canceled', 'rejected'];

        $normalized = strtolower((string) $eventStatus);

        if (in_array($normalized, $successValues, true) || $normalized === '1') {
            $deposit->transaction_id = $txId ?: $deposit->transaction_id;
            if (!is_null($amount) && $amount > 0) {
                $deposit->amount = $amount;
                $deposit->final_amount = $amount;
            }
            $deposit->status = 'approved';
            $deposit->save();

            // credit user balance
            $user = \App\Models\User::find($deposit->user_id);
            if ($user) {
                $user->balance = (float)$user->balance + (float)$deposit->final_amount;
                $user->save();

                $ledger = new \App\Models\UserLedger();
                $ledger->user_id = $user->id;
                $ledger->reason = 'deposit';
                $ledger->perticulation = 'OxPay deposit approved';
                $ledger->amount = $deposit->final_amount;
                $ledger->debit = $deposit->final_amount;
                $ledger->status = 'approved';
                $ledger->step = 'first';
                $ledger->date = now();
                $ledger->save();
            }

            return response()->json(['status' => true, 'message' => 'Deposit approved']);
        }

        if (in_array($normalized, $failedValues, true) || $normalized === '0') {
            $deposit->status = 'rejected';
            $deposit->save();
            return response()->json(['status' => true, 'message' => 'Deposit rejected']);
        }

        return response()->json(['status' => true, 'message' => 'Ignored unknown status']);
    }

    // Keep legacy withdraw method name referenced by ManageWithdrawController.
    // Deposit-only request: return a safe response.
    public function onepayWithdraw($withdrawId)
    {
        return response()->json([
            'code' => 400,
            'message' => 'OxPay integration is deposit-only in this implementation.'
        ]);
    }
}

