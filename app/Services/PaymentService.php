<?php
namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Models\Refund;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    use ApiResponseTrait;

    public function initiate(array $data): JsonResponse
    {
        $booking = \App\Models\Booking::findOrFail($data['booking_id']);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'amount' => $data['amount'],
            'currency' => $data['currency'] ?? 'BDT',
            'payment_method' => $data['payment_method'],
            'status' => 'pending',
            'payment_type' => $data['payment_type'] ?? 'full',
        ]);

        $transaction = PaymentTransaction::create([
            'payment_id' => $payment->id,
            'gateway' => $data['payment_method'],
            'status' => 'pending',
            'request_data' => $data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $gatewayData = $this->getGatewayPayload($payment, $data['payment_method']);

        return $this->success([
            'payment' => $payment,
            'gateway_data' => $gatewayData,
            'transaction' => $transaction,
        ], 'Payment initiated');
    }

    public function verify(string $transactionId, array $gatewayData): JsonResponse
    {
        $payment = Payment::where('transaction_id', $transactionId)->firstOrFail();

        $transaction = PaymentTransaction::create([
            'payment_id' => $payment->id,
            'gateway' => $payment->payment_method,
            'status' => 'completed',
            'response_data' => $gatewayData,
            'raw_response' => $gatewayData,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => $gatewayData['gateway_transaction_id'] ?? null,
            'paid_at' => now(),
        ]);

        $bookingService = new BookingService();
        $bookingService->confirmPayment($payment->booking_id);

        return $this->success($payment->fresh(), 'Payment verified');
    }

    public function refund(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $payment = Payment::findOrFail($data['payment_id']);

            if (!in_array($payment->status, ['completed', 'partially_refunded'])) {
                return $this->error('Payment cannot be refunded', 400);
            }

            $refundAmount = $data['amount'] ?? $payment->amount;
            $alreadyRefunded = Refund::where('payment_id', $payment->id)
                ->where('status', 'completed')
                ->sum('amount');
            $availableForRefund = $payment->amount - $alreadyRefunded;

            if ($refundAmount > $availableForRefund) {
                return $this->error("Refund amount ({$refundAmount}) exceeds available balance ({$availableForRefund})", 400);
            }

            $refund = Refund::create([
                'booking_id' => $payment->booking_id,
                'payment_id' => $payment->id,
                'user_id' => auth()->id(),
                'amount' => $refundAmount,
                'reason' => $data['reason'],
                'status' => 'pending',
            ]);

            $totalRefunded = $alreadyRefunded + $refundAmount;

            if ($totalRefunded >= $payment->amount) {
                $payment->update(['status' => 'refunded']);
                $payment->booking->update([
                    'status' => 'refunded',
                    'payment_status' => 'refunded',
                ]);
            } else {
                $payment->update(['status' => 'partially_refunded']);
            }

            return $this->success($refund, 'Refund initiated');
        });
    }

    public function processRefund(Refund $refund): JsonResponse
    {
        $refund->update([
            'status' => 'completed',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'gateway_refund_id' => 'REF-' . strtoupper(\Illuminate\Support\Str::random(12)),
        ]);

        return $this->success($refund->fresh(), 'Refund processed successfully');
    }

    public function rejectRefund(Refund $refund, string $reason): JsonResponse
    {
        $refund->update([
            'status' => 'rejected',
            'processed_by' => auth()->id(),
            'processed_at' => now(),
            'notes' => $reason,
        ]);

        $payment = $refund->payment;
        $remainingRefunds = Refund::where('payment_id', $payment->id)
            ->where('status', 'completed')
            ->sum('amount');

        if ($remainingRefunds >= $payment->amount) {
            $payment->update(['status' => 'refunded']);
        } elseif ($remainingRefunds > 0) {
            $payment->update(['status' => 'partially_refunded']);
        } else {
            $payment->update(['status' => 'completed']);
        }

        return $this->success($refund->fresh(), 'Refund rejected');
    }

    public function handleWebhook(array $data, string $gateway): JsonResponse
    {
        $transactionId = $data['transaction_id'] ?? $data['trxID'] ?? null;

        if (!$transactionId) {
            return $this->error('No transaction ID in webhook', 400);
        }

        $payment = Payment::where('transaction_id', $transactionId)
            ->orWhere('gateway_transaction_id', $transactionId)
            ->first();

        if (!$payment) {
            $payment = Payment::whereHas('transactions', fn ($q) => $q->where('transaction_id', $transactionId))->first();
        }

        if (!$payment) {
            return $this->error('Payment not found for webhook', 404);
        }

        $payment->update([
            'webhook_data' => $data,
            'webhook_received_at' => now(),
        ]);

        PaymentTransaction::create([
            'payment_id' => $payment->id,
            'gateway' => $gateway,
            'transaction_id' => $transactionId,
            'status' => 'webhook_received',
            'response_data' => $data,
            'raw_response' => $data,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        $webhookStatus = $data['status'] ?? $data['transactionStatus'] ?? '';

        if (in_array($webhookStatus, ['completed', 'success', 'Confirmed', 'successful'])) {
            if ($payment->status === 'pending') {
                $payment->update([
                    'status' => 'completed',
                    'gateway_transaction_id' => $payment->gateway_transaction_id ?? $transactionId,
                    'paid_at' => now(),
                ]);

                $bookingService = new BookingService();
                $bookingService->confirmPayment($payment->booking_id);
            }
        } elseif (in_array($webhookStatus, ['failed', 'cancelled', 'Failed', 'Cancel'])) {
            $payment->update([
                'status' => 'failed',
                'failure_reason' => $data['failure_reason'] ?? $data['message'] ?? 'Payment failed via webhook',
            ]);
        }

        return $this->success($payment->fresh(), 'Webhook processed');
    }

    public function getGatewaySettings(): JsonResponse
    {
        $gateways = PaymentGateway::orderBy('sort_order')->get();
        return $this->success($gateways);
    }

    public function updateGatewaySettings(array $data, int $id): JsonResponse
    {
        $gateway = PaymentGateway::findOrFail($id);

        $gateway->update([
            'is_active' => $data['is_active'] ?? $gateway->is_active,
            'is_test_mode' => $data['is_test_mode'] ?? $gateway->is_test_mode,
            'credentials' => $data['credentials'] ?? $gateway->credentials,
            'sort_order' => $data['sort_order'] ?? $gateway->sort_order,
        ]);

        return $this->success($gateway->fresh(), 'Gateway settings updated');
    }

    public function getPaymentStats(): array
    {
        return [
            'total_payments' => Payment::count(),
            'total_amount' => Payment::whereIn('status', ['completed', 'partially_refunded'])->sum('amount'),
            'completed' => Payment::where('status', 'completed')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
            'failed' => Payment::where('status', 'failed')->count(),
            'refunded' => Payment::where('status', 'refunded')->count(),
            'partial_refund' => Payment::where('status', 'partially_refunded')->count(),
            'today_amount' => Payment::whereIn('status', ['completed', 'partially_refunded'])
                ->whereDate('paid_at', today())->sum('amount'),
            'pending_refunds' => Refund::where('status', 'pending')->count(),
            'by_gateway' => Payment::select('payment_method', DB::raw('count(*) as count'), DB::raw('sum(amount) as total'))
                ->whereIn('status', ['completed', 'partially_refunded'])
                ->groupBy('payment_method')->get(),
        ];
    }

    private function getGatewayPayload(Payment $payment, string $gateway): array
    {
        $gw = PaymentGateway::where('code', $gateway)->first();

        return match ($gateway) {
            'bkash' => [
                'merchant_number' => $gw?->credentials['merchant_number'] ?? config('payment.gateways.bkash.merchant_number'),
                'amount' => $payment->amount,
                'invoice_no' => $payment->booking?->booking_number,
                'currency' => $payment->currency,
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            'nagad' => [
                'merchant_number' => $gw?->credentials['merchant_number'] ?? config('payment.gateways.nagad.merchant_number'),
                'amount' => $payment->amount,
                'invoice_no' => $payment->booking?->booking_number,
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            'rocket' => [
                'merchant_number' => $gw?->credentials['merchant_number'] ?? config('payment.gateways.rocket.merchant_number'),
                'amount' => $payment->amount,
                'invoice_no' => $payment->booking?->booking_number,
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            'sslcommerz' => [
                'store_id' => $gw?->credentials['store_id'] ?? config('payment.gateways.sslcommerz.store_id'),
                'amount' => $payment->amount,
                'transaction_id' => $payment->transaction_id,
                'currency' => $payment->currency,
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            'payoneer' => [
                'client_id' => $gw?->credentials['client_id'] ?? config('payment.gateways.payoneer.client_id'),
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => "Booking {$payment->booking?->booking_number}",
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            'paypal' => [
                'client_id' => $gw?->credentials['client_id'] ?? config('payment.gateways.paypal.client_id'),
                'amount' => $payment->amount,
                'currency' => $payment->currency,
                'description' => "Booking {$payment->booking?->booking_number}",
                'test_mode' => $gw?->is_test_mode ?? true,
            ],
            default => [
                'amount' => $payment->amount,
                'description' => "Payment for booking {$payment->booking?->booking_number}",
            ],
        };
    }
}