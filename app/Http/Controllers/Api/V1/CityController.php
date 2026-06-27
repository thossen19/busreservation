<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\CityTerm;
use App\Models\District;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CityController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = City::with('district.division.country');

        if ($request->has('search')) {
            $query->where('name', 'LIKE', "%{$request->search}%");
        }
        if ($request->has('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $cities = $query->orderBy('name')->paginate($request->per_page ?? 100);

        return $this->paginatedSuccess($cities);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'district_id' => 'required|exists:districts,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $city = City::create($validated);
        $city->load('district.division.country');

        return $this->success($city, 'City created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $city = City::with(['district.division.country', 'cityTerms'])->findOrFail($id);
        return $this->success($city);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $city = City::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'district_id' => 'sometimes|exists:districts,id',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        if (isset($validated['name'])) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $city->update($validated);
        $city->load('district.division.country');

        return $this->success($city, 'City updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $city = City::findOrFail($id);
        $city->delete();

        return $this->success(null, 'City deleted successfully');
    }

    public function terms(int $cityId): JsonResponse
    {
        $terms = CityTerm::where('city_id', $cityId)->where('status', true)->get();
        return $this->success($terms);
    }

    public function districts(): JsonResponse
    {
        $districts = District::with('division')->orderBy('name')->get();
        return $this->success($districts);
    }
}
