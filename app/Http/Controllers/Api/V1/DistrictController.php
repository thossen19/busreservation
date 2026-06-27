<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Division;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DistrictController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = District::with('division');

        if ($request->has('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        if ($request->has('division_id')) {
            $query->where('division_id', $request->division_id);
        }
        if ($request->has('status')) {
            $status = $request->status;
            if (in_array($status, ['active', 'inactive'])) {
                $status = $status === 'active' ? 1 : 0;
            }
            $query->where('status', $status);
        }

        $districts = $query->orderBy('name')->paginate($request->per_page ?? 100);

        return $this->paginatedSuccess($districts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = isset($validated['status']) ? ($validated['status'] === 'active' ? 1 : 0) : 1;
        $district = District::create($validated);
        $district->load('division');

        return $this->success($district, 'District created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $district = District::with('division')->findOrFail($id);
        return $this->success($district);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $district = District::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'division_id' => 'sometimes|exists:divisions,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active' ? 1 : 0;
        }

        $district->update($validated);
        $district->load('division');

        return $this->success($district, 'District updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $district = District::findOrFail($id);
        $district->delete();

        return $this->success(null, 'District deleted successfully');
    }

    public function divisions(): JsonResponse
    {
        $divisions = Division::with('country')->orderBy('name')->get();
        return $this->success($divisions);
    }
}