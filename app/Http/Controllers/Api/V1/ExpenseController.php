<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Expense::with('bus', 'branch');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('description', 'LIKE', "%{$s}%")
                  ->orWhere('category', 'LIKE', "%{$s}%");
            });
        }
        if ($request->has('date_from')) {
            $query->where('expense_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('expense_date', '<=', $request->date_to);
        }
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $items = $query->orderBy('expense_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($request->per_page ?? 100);

        $stats = [
            'total' => (float) Expense::sum('amount'),
            'today' => (float) Expense::whereDate('expense_date', today())->sum('amount'),
            'this_month' => (float) Expense::whereMonth('expense_date', now()->month)
                ->whereYear('expense_date', now()->year)->sum('amount'),
            'count' => Expense::count(),
        ];

        return $this->paginatedSuccess($items, 'Success', 200, ['stats' => $stats]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'required|date',
            'bus_id' => 'nullable|exists:buses,id',
            'receipt_image' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $validated['company_id'] = $user->company_id;
        $validated['branch_id'] = $user->branch_id;

        $expense = Expense::create($validated);
        $expense->load('bus', 'branch');

        return $this->success($expense, 'Expense created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $expense = Expense::with('bus', 'branch')->findOrFail($id);
        return $this->success($expense);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $expense = Expense::findOrFail($id);

        $validated = $request->validate([
            'category' => 'sometimes|string|max:100',
            'amount' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string|max:1000',
            'expense_date' => 'sometimes|date',
            'bus_id' => 'nullable|exists:buses,id',
            'receipt_image' => 'nullable|string|max:255',
        ]);

        $expense->update($validated);
        $expense->load('bus', 'branch');

        return $this->success($expense, 'Expense updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();

        return $this->success(null, 'Expense deleted successfully');
    }

    public function categories(): JsonResponse
    {
        return $this->success([
            'fuel', 'maintenance', 'salary', 'utility', 'office',
            'tire', 'insurance', 'tax', 'toll', 'other',
        ]);
    }
}
