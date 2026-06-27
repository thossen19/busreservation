<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\TripService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function __construct(private TripService $tripService) {}

    public function index(Request $request): JsonResponse
    {
        return $this->tripService->list($request->all());
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'source_city_id' => 'required_without:destination_city_id|exists:cities,id',
            'destination_city_id' => 'required_without:source_city_id|exists:cities,id',
            'date' => 'nullable|date_format:Y-m-d',
            'bus_type_id' => 'nullable|exists:bus_types,id',
            'per_page' => 'nullable|integer|min:1|max:100',
        ]);

        return $this->tripService->search($validated);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_schedule_id' => 'nullable|exists:trip_schedules,id',
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'date' => 'required|date_format:Y-m-d',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i',
            'fare_amount' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'prices' => 'nullable|array',
            'prices.*.seat_type' => 'required|string|in:regular,vip,female,disabled',
            'prices.*.price' => 'required|numeric|min:0',
        ]);

        return $this->tripService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->tripService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'route_id' => 'sometimes|exists:routes,id',
            'bus_id' => 'sometimes|exists:buses,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'date' => 'sometimes|date_format:Y-m-d',
            'departure_time' => 'sometimes|date_format:H:i',
            'arrival_time' => 'sometimes|date_format:H:i',
            'status' => 'sometimes|string|in:scheduled,departed,arrived,cancelled,completed',
            'fare_amount' => 'sometimes|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        return $this->tripService->update($id, $validated);
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->tripService->delete($id);
    }
}
