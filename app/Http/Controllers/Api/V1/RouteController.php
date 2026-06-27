<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\RouteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function __construct(private RouteService $routeService) {}

    public function index(Request $request): JsonResponse
    {
        return $this->routeService->list($request->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'source_city_id' => 'required|exists:cities,id',
            'destination_city_id' => 'required|exists:cities,id',
            'distance_km' => 'nullable|numeric|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive',
            'stops' => 'nullable|array',
            'stops.*.name' => 'required|string',
            'stops.*.city_term_id' => 'nullable|exists:city_terms,id',
            'stops.*.distance_from_start' => 'nullable|numeric',
            'stops.*.estimated_arrival_minutes' => 'nullable|integer',
            'stops.*.waiting_time_minutes' => 'nullable|integer',
            'stops.*.is_main_stop' => 'nullable|boolean',
        ]);

        return $this->routeService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->routeService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'source_city_id' => 'sometimes|exists:cities,id',
            'destination_city_id' => 'sometimes|exists:cities,id',
            'distance_km' => 'nullable|numeric|min:0',
            'estimated_duration_minutes' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive',
            'stops' => 'nullable|array',
        ]);

        return $this->routeService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->routeService->delete($id);
    }
}
