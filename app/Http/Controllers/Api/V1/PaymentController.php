<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private PaymentService $paymentService) {}

    public function initiate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'currency' => 'nullable|string|max:3',
            'payment_method' => 'required|string|in:bkash,nagad,rocket,sslcommerz,stripe,paypal,cash',
            'payment_type' => 'nullable|string|in:full,partial,advance',
        ]);

        return $this->paymentService->initiate($validated);
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transaction_id' => 'nullable|string',
            'payment_id' => 'nullable|integer|exists:payments,id',
            'gateway_transaction_id' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        if ($request->has('payment_id') && !$request->has('transaction_id')) {
            $payment = \App\Models\Payment::findOrFail($request->payment_id);
            if (!$payment->transaction_id) {
                $payment->update(['transaction_id' => 'TXN-' . strtoupper(\Illuminate\Support\Str::random(12))]);
            }
            $validated['transaction_id'] = $payment->transaction_id;
        }

        return $this->paymentService->verify(
            $validated['transaction_id'] ?? '',
            $request->except('transaction_id')
        );
    }

    public function refund(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'amount' => 'nullable|numeric|min:0',
            'reason' => 'required|string',
        ]);

        return $this->paymentService->refund($validated);
    }
}
