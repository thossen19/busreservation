<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Payment;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashBookController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $dateFrom = $request->date_from;
        $dateTo = $request->date_to;
        $perPage = (int) ($request->per_page ?? 100);
        $page = (int) ($request->page ?? 1);

        $totalIn = (float) Payment::whereIn('status', ['completed', 'paid'])
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->sum('amount');

        $totalOut = (float) Expense::when($dateFrom, fn ($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->sum('amount');

        $payments = Payment::whereIn('status', ['completed', 'paid'])
            ->whereNotNull('created_at')
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->get(['id', 'created_at as entry_date', 'amount', 'booking_id'])
            ->map(fn ($p) => [
                'type' => 'inflow',
                'date' => $p->entry_date instanceof \Carbon\Carbon ? $p->entry_date->format('Y-m-d') : $p->entry_date,
                'description' => 'Payment — Booking #' . ($p->booking_id ?? '#' . $p->id),
                'inflow' => (float) $p->amount,
                'outflow' => 0,
                'sort_date' => (string) ($p->entry_date instanceof \Carbon\Carbon ? $p->entry_date->format('Y-m-d H:i:s') : $p->entry_date) . '-' . $p->id,
            ]);

        $expenses = Expense::when($dateFrom, fn ($q) => $q->whereDate('expense_date', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('expense_date', '<=', $dateTo))
            ->get(['id', 'expense_date as entry_date', 'amount', 'description'])
            ->map(fn ($e) => [
                'type' => 'outflow',
                'date' => $e->entry_date instanceof \Carbon\Carbon ? $e->entry_date->format('Y-m-d') : $e->entry_date,
                'description' => 'Expense — ' . ($e->description ?? 'Unnamed'),
                'inflow' => 0,
                'outflow' => (float) $e->amount,
                'sort_date' => (string) ($e->entry_date instanceof \Carbon\Carbon ? $e->entry_date->format('Y-m-d') : $e->entry_date) . '-' . $e->id,
            ]);

        $all = $payments->concat($expenses)->sortBy('sort_date')->values();

        $total = $all->count();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        $opening = 0;
        for ($i = 0; $i < $offset; $i++) {
            if (isset($all[$i])) {
                $opening += $all[$i]['inflow'] - $all[$i]['outflow'];
            }
        }

        $pageItems = $all->slice($offset, $perPage)->values();
        $running = $opening;
        $result = collect();
        foreach ($pageItems as $row) {
            $running += $row['inflow'] - $row['outflow'];
            $result->push([
                'id' => $row['type'] . '-' . $row['date'] . '-' . uniqid(),
                'type' => $row['type'],
                'date' => $row['date'],
                'description' => $row['description'],
                'inflow' => $row['inflow'],
                'outflow' => $row['outflow'],
                'balance' => round($running, 2),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Success',
            'data' => $result,
            'stats' => [
                'opening' => round($opening, 2),
                'total_in' => $totalIn,
                'total_out' => $totalOut,
            ],
            'meta' => [
                'current_page' => $page,
                'last_page' => $lastPage,
                'per_page' => $perPage,
                'total' => $total,
                'from' => $offset + 1,
                'to' => min($offset + $perPage, $total),
            ],
        ]);
    }
}
