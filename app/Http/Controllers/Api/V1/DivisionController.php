<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Division;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DivisionController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = Division::with('country');

        if ($request->has('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        if ($request->has('country_id')) {
            $query->where('country_id', $request->country_id);
        }
        if ($request->has('status')) {
            $status = $request->status;
            if (in_array($status, ['active', 'inactive'])) {
                $status = $status === 'active' ? 1 : 0;
            }
            $query->where('status', $status);
        }

        $divisions = $query->orderBy('name')->paginate($request->per_page ?? 100);

        return $this->paginatedSuccess($divisions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['status'] = isset($validated['status']) ? ($validated['status'] === 'active' ? 1 : 0) : 1;
        $division = Division::create($validated);
        $division->load('country');

        return $this->success($division, 'Division created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $division = Division::with('country')->findOrFail($id);
        return $this->success($division);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $division = Division::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'country_id' => 'sometimes|exists:countries,id',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }
        if (isset($validated['status'])) {
            $validated['status'] = $validated['status'] === 'active' ? 1 : 0;
        }

        $division->update($validated);
        $division->load('country');

        return $this->success($division, 'Division updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $division = Division::findOrFail($id);
        $division->delete();

        return $this->success(null, 'Division deleted successfully');
    }

    public function countries(): JsonResponse
    {
        $countries = Country::orderBy('name')->get();
        return $this->success($countries);
    }
}