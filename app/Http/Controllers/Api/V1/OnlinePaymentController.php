<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\Refund;
use App\Services\PaymentService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OnlinePaymentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected PaymentService $paymentService) {}

    public function payments(Request $request): JsonResponse
    {
        $query = Payment::with([
            'booking:id,booking_number,contact_name,contact_phone',
            'user:id,name',
        ]);

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('transaction_id', 'LIKE', "%{$s}%")
                  ->orWhere('payment_method', 'LIKE', "%{$s}%")
                  ->orWhere('status', 'LIKE', "%{$s}%")
                  ->orWhereHas('booking', fn ($bq) => $bq->where('booking_number', 'LIKE', "%{$s}%")
                      ->orWhere('contact_name', 'LIKE', "%{$s}%"));
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->has('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $query->orderByDesc('id')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($payments);
    }

    public function showPayment(int $id): JsonResponse
    {
        $payment = Payment::with([
            'booking.trip.route.sourceCity',
            'booking.trip.route.destinationCity',
            'booking.passengers',
            'user:id,name,email',
            'transactions',
            'refunds' => fn ($q) => $q->with('processor:id,name'),
        ])->findOrFail($id);

        return $this->success($payment);
    }

    public function verifyPayment(Request $request, int $id): JsonResponse
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return $this->error('Payment status is not pending. Current: ' . $payment->status, 400);
        }

        $validated = $request->validate([
            'gateway_transaction_id' => 'nullable|string',
        ]);

        $payment->update([
            'status' => 'completed',
            'gateway_transaction_id' => $validated['gateway_transaction_id'] ?? 'MANUAL-' . strtoupper(\Illuminate\Support\Str::random(10)),
            'paid_at' => now(),
        ]);

        $bookingService = new \App\Services\BookingService();
        $bookingService->confirmPayment($payment->booking_id);

        return $this->success($payment->fresh(), 'Payment verified manually');
    }

    public function markFailed(Request $request, int $id): JsonResponse
    {
        $payment = Payment::findOrFail($id);

        $validated = $request->validate([
            'failure_reason' => 'nullable|string|max:1000',
        ]);

        $payment->update([
            'status' => 'failed',
            'failure_reason' => $validated['failure_reason'] ?? 'Marked as failed by admin',
        ]);

        return $this->success($payment->fresh(), 'Payment marked as failed');
    }

    public function refunds(Request $request): JsonResponse
    {
        $query = Refund::with([
            'payment:id,amount,payment_method,transaction_id',
            'booking:id,booking_number,contact_name',
            'user:id,name',
            'processor:id,name',
        ]);

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('reason', 'LIKE', "%{$s}%")
                  ->orWhere('status', 'LIKE', "%{$s}%")
                  ->orWhereHas('booking', fn ($bq) => $bq->where('booking_number', 'LIKE', "%{$s}%"));
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $refunds = $query->orderByDesc('id')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($refunds);
    }

    public function showRefund(int $id): JsonResponse
    {
        $refund = Refund::with([
            'payment:id,amount,payment_method,transaction_id,status',
            'booking.trip.route.sourceCity',
            'booking.trip.route.destinationCity',
            'user:id,name',
            'processor:id,name',
        ])->findOrFail($id);

        return $this->success($refund);
    }

    public function initiateRefund(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'nullable|numeric|min:0.01',
            'reason' => 'required|string|min:5|max:2000',
        ]);

        return $this->paymentService->refund($validated);
    }

    public function processRefund(int $id): JsonResponse
    {
        $refund = Refund::findOrFail($id);

        if ($refund->status !== 'pending') {
            return $this->error('Refund is not pending. Current: ' . $refund->status, 400);
        }

        return $this->paymentService->processRefund($refund);
    }

    public function rejectRefund(Request $request, int $id): JsonResponse
    {
        $refund = Refund::findOrFail($id);

        if ($refund->status !== 'pending') {
            return $this->error('Refund is not pending', 400);
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:5|max:2000',
        ]);

        return $this->paymentService->rejectRefund($refund, $validated['reason']);
    }

    public function webhook(Request $request, string $gateway): JsonResponse
    {
        $data = $request->all();
        return $this->paymentService->handleWebhook($data, $gateway);
    }

    public function gateways(): JsonResponse
    {
        return $this->paymentService->getGatewaySettings();
    }

    public function updateGateway(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'is_active' => 'sometimes|boolean',
            'is_test_mode' => 'sometimes|boolean',
            'credentials' => 'sometimes|array',
            'credentials.api_key' => 'nullable|string',
            'credentials.api_secret' => 'nullable|string',
            'credentials.merchant_number' => 'nullable|string',
            'credentials.store_id' => 'nullable|string',
            'credentials.store_password' => 'nullable|string',
            'credentials.client_id' => 'nullable|string',
            'credentials.client_secret' => 'nullable|string',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        return $this->paymentService->updateGatewaySettings($validated, $id);
    }

    public function stats(): JsonResponse
    {
        return $this->success($this->paymentService->getPaymentStats());
    }

    public function transactions(Request $request): JsonResponse
    {
        $query = \App\Models\PaymentTransaction::with('payment:id,amount,transaction_id,status');

        if ($request->has('gateway')) {
            $query->where('gateway', $request->gateway);
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->orderByDesc('id')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($transactions);
    }
}