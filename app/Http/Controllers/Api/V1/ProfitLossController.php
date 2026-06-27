<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Payment;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;

class ProfitLossController extends Controller
{
    use ApiResponseTrait;

    public function index(): JsonResponse
    {
        $revenue = (float) Payment::whereIn('status', ['completed', 'paid'])->sum('amount');
        $expenses = (float) Expense::sum('amount');
        $net = $revenue - $expenses;

        $revByMethod = Payment::whereIn('status', ['completed', 'paid'])
            ->selectRaw("COALESCE(NULLIF(payment_method, ''), 'Other') as category, SUM(amount) as total")
            ->groupBy('payment_method')
            ->get();

        $expByCat = Expense::selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->get();

        $revenueBreakdown = $revenue > 0
            ? $revByMethod->map(fn ($r) => [
                'category' => ucfirst(str_replace('_', ' ', $r->category)),
                'amount' => (float) $r->total,
                'percent' => round(($r->total / $revenue) * 100, 1),
              ])->values()->toArray()
            : [];

        $expenseBreakdown = $expenses > 0
            ? $expByCat->map(fn ($e) => [
                'category' => ucfirst($e->category),
                'amount' => (float) $e->total,
                'percent' => round(($e->total / $expenses) * 100, 1),
              ])->values()->toArray()
            : [];

        return $this->success(null, 'Success', 200, [
            'stats' => [
                'revenue' => $revenue,
                'expenses' => $expenses,
                'net' => $net,
            ],
            'revenue_breakdown' => $revenueBreakdown,
            'expense_breakdown' => $expenseBreakdown,
        ]);
    }
}
