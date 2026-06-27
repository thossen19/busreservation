<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JournalEntryController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = JournalEntry::with('items.account');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('entry_number', 'LIKE', "%{$s}%")
                  ->orWhere('description', 'LIKE', "%{$s}%");
            });
        }
        if ($request->has('date_from')) {
            $query->where('entry_date', '>=', $request->date_from);
        }
        if ($request->has('date_to')) {
            $query->where('entry_date', '<=', $request->date_to);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $entries = $query->orderBy('entry_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($request->per_page ?? 100);

        return $this->paginatedSuccess($entries);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'journal_type' => 'nullable|string|max:50',
            'source_reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|string|in:draft,posted',
            'items' => 'required|array|min:1',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.debit' => 'required|numeric|min:0',
            'items.*.credit' => 'required|numeric|min:0',
            'items.*.memo' => 'nullable|string|max:500',
        ]);

        $totalDebit = collect($validated['items'])->sum('debit');
        $totalCredit = collect($validated['items'])->sum('credit');

        if (abs($totalDebit - $totalCredit) > 0.001) {
            return $this->error('Journal entry must be balanced. Total debit (' . number_format($totalDebit, 2) . ') does not equal total credit (' . number_format($totalCredit, 2) . ').', 422);
        }

        $user = Auth::user();

        $entry = DB::transaction(function () use ($validated, $totalDebit, $totalCredit, $user) {
            $entry = JournalEntry::create([
                'entry_number' => $this->generateEntryNumber(),
                'journal_type' => $validated['journal_type'] ?? 'general',
                'source_reference' => $validated['source_reference'] ?? null,
                'entry_date' => $validated['entry_date'],
                'description' => $validated['description'] ?? null,
                'debit' => $totalDebit,
                'credit' => $totalCredit,
                'status' => $validated['status'] ?? 'draft',
                'company_id' => $user->company_id,
                'branch_id' => $user->branch_id,
                'created_by' => $user->id,
            ]);

            foreach ($validated['items'] as $item) {
                $entry->items()->create([
                    'account_id' => $item['account_id'],
                    'debit' => $item['debit'],
                    'credit' => $item['credit'],
                    'memo' => $item['memo'] ?? null,
                ]);
            }

            return $entry->load('items.account');
        });

        return $this->success($entry, 'Journal entry created successfully', 201);
    }

    public function show(int $id): JsonResponse
    {
        $entry = JournalEntry::with('items.account')->findOrFail($id);
        return $this->success($entry);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $entry = JournalEntry::findOrFail($id);

        $validated = $request->validate([
            'entry_date' => 'sometimes|date',
            'journal_type' => 'nullable|string|max:50',
            'source_reference' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|string|in:draft,posted',
            'items' => 'sometimes|array|min:1',
            'items.*.account_id' => 'required|exists:accounts,id',
            'items.*.debit' => 'required|numeric|min:0',
            'items.*.credit' => 'required|numeric|min:0',
            'items.*.memo' => 'nullable|string|max:500',
        ]);

        if (isset($validated['items'])) {
            $totalDebit = collect($validated['items'])->sum('debit');
            $totalCredit = collect($validated['items'])->sum('credit');

            if (abs($totalDebit - $totalCredit) > 0.001) {
                return $this->error('Journal entry must be balanced. Total debit (' . number_format($totalDebit, 2) . ') does not equal total credit (' . number_format($totalCredit, 2) . ').', 422);
            }
        }

        DB::transaction(function () use ($entry, $validated) {
            $updateData = collect($validated)->except('items')->toArray();

            if (isset($validated['items'])) {
                $totalDebit = collect($validated['items'])->sum('debit');
                $totalCredit = collect($validated['items'])->sum('credit');
                $updateData['debit'] = $totalDebit;
                $updateData['credit'] = $totalCredit;

                $entry->items()->delete();
                foreach ($validated['items'] as $item) {
                    $entry->items()->create([
                        'account_id' => $item['account_id'],
                        'debit' => $item['debit'],
                        'credit' => $item['credit'],
                        'memo' => $item['memo'] ?? null,
                    ]);
                }
            }

            $entry->update($updateData);
            $entry->load('items.account');
        });

        return $this->success($entry->fresh('items.account'), 'Journal entry updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $entry = JournalEntry::findOrFail($id);
        $entry->delete();

        return $this->success(null, 'Journal entry deleted successfully');
    }

    public function accounts(Request $request): JsonResponse
    {
        $query = Account::where('status', 'active')->orderBy('code');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('code', 'LIKE', "%{$s}%")
                  ->orWhere('name', 'LIKE', "%{$s}%");
            });
        }

        return $this->success($query->get());
    }

    private function generateEntryNumber(): string
    {
        $prefix = 'JE-' . date('Ymd') . '-';
        $last = JournalEntry::where('entry_number', 'LIKE', "{$prefix}%")
            ->orderBy('id', 'desc')
            ->value('entry_number');

        if ($last) {
            $seq = (int) substr($last, strlen($prefix)) + 1;
        } else {
            $seq = 1;
        }

        return $prefix . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }
}
