<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Expense;
use App\Models\Payment;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class BalanceSheetController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $totalPaid = (float) Payment::whereIn('status', ['completed', 'paid'])->sum('amount');
        $totalExpenses = (float) Expense::sum('amount');
        $cashInHand = round($totalPaid - $totalExpenses, 2);

        $receivables = (float) Booking::where('payment_status', 'partial')
            ->orWhere(function ($q) {
                $q->where('payment_status', 'pending')->where('status', '!=', 'cancelled');
            })
            ->sum('due_amount');

        $deferredRevenue = (float) Booking::where('payment_status', 'paid')
            ->where('status', 'confirmed')
            ->whereHas('trip', fn ($q) => $q->where('departure_time', '>', now()))
            ->sum('net_amount');

        $payables = (float) Expense::sum('amount');

        $netProfit = $totalPaid - $totalExpenses;

        $totalAssets = $cashInHand + $receivables;
        $totalLiabilities = $payables + $deferredRevenue;
        $totalEquity = $netProfit;

        $assets = array_filter([
            ['name' => 'Cash in Hand', 'amount' => $cashInHand],
            $receivables > 0 ? ['name' => 'Accounts Receivable', 'amount' => $receivables] : null,
        ]);

        $liabilities = array_filter([
            $payables > 0 ? ['name' => 'Accounts Payable', 'amount' => $payables] : null,
            $deferredRevenue > 0 ? ['name' => 'Deferred Revenue (Unearned)', 'amount' => $deferredRevenue] : null,
            ['name' => "Owner's Equity", 'amount' => $totalEquity],
        ]);

        return $this->success(null, 'Success', 200, [
            'stats' => [
                'total_assets' => $totalAssets,
                'total_liabilities' => $totalLiabilities,
            ],
            'assets' => array_values($assets),
            'liabilities' => array_values($liabilities),
        ]);
    }
}
