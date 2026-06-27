<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $companies = Company::withCount(['branches', 'buses', 'users'])
            ->paginate($request->per_page ?? 15);

        return $this->paginatedSuccess($companies);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:companies,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'tax_id' => 'nullable|string|max:50',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $company = Company::create($validated);

        return $this->success($company, 'Company created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $company = Company::with(['branches', 'users'])->withCount(['buses', 'routes', 'bookings'])->findOrFail($id);
        return $this->success($company);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $company = Company::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|unique:companies,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $company->update($validated);

        return $this->success($company->fresh(), 'Company updated');
    }

    public function destroy(int $id): JsonResponse
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return $this->success(null, 'Company deleted');
    }
}
