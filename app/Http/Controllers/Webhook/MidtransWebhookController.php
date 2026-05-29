<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Mail\PaymentSuccessMail;
use App\Models\Tenant\Payment;
use App\Models\Tenant as MainTenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        /**
         * Untuk test URL dari Midtrans dashboard / curl kosong.
         */
        if (empty($payload)) {
            return response('OK', 200);
        }

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;

        /**
         * Kalau payload dummy dari dashboard Midtrans.
         */
        if (! $orderId || ! $statusCode || ! $grossAmount || ! $signatureKey) {
            return response('OK', 200);
        }

        if (! $this->isValidSignature(
            $orderId,
            $statusCode,
            $grossAmount,
            $signatureKey
        )) {
            Log::warning('Invalid Midtrans signature', $payload);

            return response()->json([
                'message' => 'Invalid signature',
            ], 403);
        }

        MainTenant::query()
            ->where('status', 'active')
            ->chunk(50, function ($tenants) use (
                $orderId,
                $transactionStatus,
                $fraudStatus,
                $paymentType,
                $payload
            ) {
                foreach ($tenants as $tenant) {
                    config([
                        'database.connections.tenant.database' => $tenant->database_name,
                    ]);

                    DB::purge('tenant');
                    DB::reconnect('tenant');

                    $payment = Payment::query()
                        ->where('external_id', $orderId)
                        ->first();

                    if (! $payment) {
                        continue;
                    }

                    $this->updatePaymentStatus(
                        payment: $payment,
                        transactionStatus: $transactionStatus,
                        fraudStatus: $fraudStatus,
                        paymentType: $paymentType,
                        payload: $payload
                    );

                    return false;
                }
            });

        return response()->json([
            'message' => 'Webhook processed',
        ]);
    }

    private function isValidSignature(?string $orderId, ?string $statusCode, ?string $grossAmount, ?string $signatureKey): bool
    {
        $serverKey = config('services.midtrans.server_key');

        $signature = hash(
            'sha512',
            $orderId . $statusCode . $grossAmount . $serverKey
        );

        return hash_equals($signature, $signatureKey);
    }

    private function updatePaymentStatus(Payment $payment, ?string $transactionStatus, ?string $fraudStatus, ?string $paymentType, array $payload): void
    {
        if (
            $transactionStatus === 'settlement' ||
            ($transactionStatus === 'capture' && $fraudStatus === 'accept')
        ) {
            $payment->update([
                'status' => 'paid',
                'payment_method' => $paymentType,
                'paid_at' => now(),
                'notes' => json_encode($payload),
            ]);

            $payment->bill()->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $user = User::find($payment->bill->user_id);

            if ($user?->email) {
                Mail::to($user->email)->send(
                    new PaymentSuccessMail($user, $payment->fresh(['bill']))
                );
            }

            return;
        }

        if ($transactionStatus === 'pending') {
            $payment->update([
                'status' => 'pending',
                'payment_method' => $paymentType,
                'notes' => json_encode($payload),
            ]);

            return;
        }

        if (in_array($transactionStatus, [
            'deny',
            'cancel',
            'expire',
            'failure',
        ])) {
            $payment->update([
                'status' => $transactionStatus === 'expire'
                    ? 'expired'
                    : 'failed',
                'payment_method' => $paymentType,
                'notes' => json_encode($payload),
            ]);
        }
    }
}
