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
     * Oxapay payment create endpoint.
     * This repo currently uses manual submission (user enters transaction id / screenshot).
     * We still implement an initiation endpoint for compatibility with “payment api” requirement.
     
     */
    public function oxpayCreate(Request $request)
    {
        $amount = (float) $request->input('amount');
        $channelId = (int) $request->input('channel_id');
        $userId = (int) $request->input('user_id');

        if ($amount < 10 || $channelId <= 0 || $userId <= 0) {
            return response()->json(['status' => false, 'message' => 'Invalid request: minimum deposit is $10'], 422);
        }

        $paymentMethod = \App\Models\PaymentMethod::find($channelId);
        if (!$paymentMethod || $paymentMethod->channel !== 'oxapay') {
            return response()->json(['status' => false, 'message' => 'Oxapay payment method not configured'], 404);
        }

        $orderId = $request->input('order_id') ?: (string) (random_int(100000, 999999) . '_' . time());

        $url = 'https://api.oxapay.com/merchants/request';
        $data = array(
            'merchant' => env('OXPAY_MERCHANT_KEY', 'OQ5S6Q-JC0LZS-ABZHQM-H0LDW0'),
            'amount' => $amount,
            'currency' => 'TRX',
            'lifeTime' => 30,
            'feePaidByPayer' => 0,
            'underPaidCover' => 2.5,
            'callbackUrl' => route('oxapay.webhook'),
            'returnUrl' => url('/home'),
            'description' => 'Order #' . $orderId,
            'orderId' => $orderId,
            'email' => 'customer@example.com'
        );
        $options = array(
            'http' => array(
                'header' => 'Content-Type: application/json',
                'method'  => 'POST',
                'content' => json_encode($data),
            ),
        );
        $context  = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        $result = json_decode($response);

        if ($result && isset($result->result) && $result->result == 100) {
            // Idempotency / Update
            $deposit = \App\Models\Deposit::where('order_id', $orderId)->first();
            if (!$deposit) {
                $deposit = new \App\Models\Deposit();
                $deposit->user_id = $userId;
                $deposit->method_name = 'oxapay';
            }

            $deposit->address = $result->address ?? $paymentMethod->address;
            $deposit->order_id = $orderId;
            $deposit->transaction_id = $result->trackId ?? null;
            $deposit->amount = $amount;
            $deposit->final_amount = $amount;
            $deposit->date = now();
            $deposit->status = 'pending';
            $deposit->save();

            // Log to oxapay_payments table
            DB::table('oxapay_payments')->insert([
                'user_id' => $userId,
                'order_id' => $orderId,
                'transaction_id' => $result->trackId ?? null,
                'status' => 'pending',
                'amount' => $amount,
                'final_amount' => $amount,
                'raw_payload' => json_encode($result),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Payment initiated successfully',
                'data' => $result
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => $result->message ?? 'Failed to initiate Oxapay payment',
            'data' => $result
        ], 400);
    }

    /**
     * Oxapay webhook handler.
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

        // Common fields mapping (adjust after OxPay docs)
        // We intentionally used OxPay `trackId` as our Deposit->order_id.
        // OxPay webhook sample payload uses: trackId + orderId (case-sensitive)
        $orderId = $payload['order_id']
            ?? $payload['oid']
            ?? $payload['orderId']
            ?? $payload['trackId']
            ?? $payload['track_id']
            ?? null;

        $txId = $payload['transaction_id']
            ?? $payload['tid']
            ?? $payload['txId']
            ?? $payload['transactionId']
            ?? null;
        $amount = isset($payload['amount']) ? (float)$payload['amount'] : null;
        $eventStatus = $payload['status'] ?? $payload['payment_status'] ?? $payload['event'] ?? null;

        if (!$orderId) {
            return response()->json(['status' => false, 'message' => 'Missing order id'], 400);
        }

        $deposit = \App\Models\Deposit::where('order_id', $orderId)->first();
        if (!$deposit) {
            return response()->json(['status' => false, 'message' => 'Deposit not found'], 404);
        }

        // Store payload for debugging/reconciliation
        if ($deposit->provider_payload === null) {
            $deposit->provider_payload = json_encode($payload);
        }
        $deposit->provider_status = 'webhook_received';
        $deposit->save();

        // Idempotency: if already approved, do nothing
        if ($deposit->status === 'approved') {
            return response()->json(['status' => true, 'message' => 'Already processed']);
        }


        $successValues = ['paid', 'success', 'approved', 'completed'];
        $failedValues = ['failed', 'cancelled', 'canceled', 'rejected'];

        $normalized = strtolower((string) $eventStatus);

        if (in_array($normalized, $successValues, true) || $normalized === '1') {
            // Transactional approval to prevent double-credit on repeated webhooks
            DB::transaction(function () use ($deposit, $txId, $amount) {
                $depositLocked = \App\Models\Deposit::where('id', $deposit->id)->lockForUpdate()->first();
                if (!$depositLocked) {
                    return;
                }
                if ($depositLocked->status === 'approved') {
                    return;
                }

                $depositLocked->transaction_id = $txId ?: $depositLocked->transaction_id;
                if (!is_null($amount) && $amount > 0) {
                    $depositLocked->amount = $amount;
                    $depositLocked->final_amount = $amount;
                }
                $depositLocked->status = 'approved';
                $depositLocked->provider_status = 'approved';
                $depositLocked->save();

                $user = \App\Models\User::find($depositLocked->user_id);
                if ($user) {
                    $user->balance = (float)$user->balance + (float)$depositLocked->final_amount;
                    $user->save();

                    $ledger = new \App\Models\UserLedger();
                    $ledger->user_id = $user->id;
                    $ledger->reason = 'deposit';
                    $ledger->perticulation = 'Oxapay deposit approved';
                    $ledger->amount = $depositLocked->final_amount;
                    $ledger->debit = $depositLocked->final_amount;
                    $ledger->status = 'approved';
                    $ledger->step = 'first';
                    $ledger->date = now();
                    $ledger->save();
                }
            });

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
            'message' => 'Oxapay integration is deposit-only in this implementation.'
        ]);
    }
}

