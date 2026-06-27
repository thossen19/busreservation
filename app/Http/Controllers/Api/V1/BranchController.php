<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BranchController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Branch::with(['company', 'manager']);

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('city', 'LIKE', "%{$s}%")
                  ->orWhere('email', 'LIKE', "%{$s}%");
            });
        }
        if ($request->has('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $branches = $query->orderBy('name')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($branches);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $branch = Branch::create($validated);
        $branch->load(['company', 'manager']);

        return $this->success($branch, 'Branch created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $branch = Branch::with(['company', 'manager', 'users'])->findOrFail($id);
        return $this->success($branch);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $branch = Branch::findOrFail($id);

        $validated = $request->validate([
            'company_id' => 'sometimes|exists:companies,id',
            'name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'manager_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $branch->update($validated);
        $branch->load(['company', 'manager']);

        return $this->success($branch, 'Branch updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $branch = Branch::findOrFail($id);
        $branch->delete();

        return $this->success(null, 'Branch deleted successfully');
    }

    public function managers(): JsonResponse
    {
        $managers = User::where('user_type', 'branch_manager')
            ->orWhereHas('roles', fn ($q) => $q->where('name', 'Branch Manager'))
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return $this->success($managers);
    }
}