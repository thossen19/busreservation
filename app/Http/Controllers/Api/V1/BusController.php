<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BusCategory;
use App\Models\BusType;
use App\Services\BusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function __construct(private BusService $busService) {}

    public function types(): JsonResponse
    {
        return response()->json(['data' => BusType::all()]);
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => BusCategory::all()]);
    }

    public function index(Request $request): JsonResponse
    {
        return $this->busService->list($request->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bus_type_id' => 'required|exists:bus_types,id',
            'bus_category_id' => 'required|exists:bus_categories,id',
            'bus_number' => 'required|string|max:50|unique:buses',
            'registration_number' => 'nullable|string|max:50',
            'chassis_number' => 'nullable|string|max:100',
            'engine_number' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:100',
            'manufacturer' => 'nullable|string|max:100',
            'manufacture_year' => 'nullable|integer|min:2000|max:' . date('Y'),
            'model' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'floor_count' => 'nullable|integer|in:1,2',
            'has_restroom' => 'nullable|boolean',
            'has_wifi' => 'nullable|boolean',
            'has_usb' => 'nullable|boolean',
            'has_ac' => 'nullable|boolean',
            'entertainment_system' => 'nullable|boolean',
            'image' => 'nullable|string',
            'layout' => 'nullable|array',
            'layout.name' => 'nullable|string',
            'layout.layout_type' => 'nullable|string|in:2x2,2x1,1x2,3x2,sleeper,double_decker',
            'layout.total_seats' => 'nullable|integer',
            'layout.rows_count' => 'nullable|integer',
            'layout.columns_count' => 'nullable|integer',
            'layout.deck_count' => 'nullable|integer|in:1,2',
            'layout.seats' => 'nullable|array',
        ]);

        return $this->busService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->busService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'bus_type_id' => 'sometimes|exists:bus_types,id',
            'bus_category_id' => 'sometimes|exists:bus_categories,id',
            'bus_number' => 'sometimes|string|max:50|unique:buses,bus_number,' . $id,
            'registration_number' => 'nullable|string|max:50',
            'capacity' => 'sometimes|integer|min:1|max:100',
            'status' => 'nullable|string|in:active,inactive,maintenance',
            'layout' => 'nullable|array',
        ]);

        return $this->busService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->busService->delete($id);
    }
}
