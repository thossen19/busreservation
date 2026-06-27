<?php
namespace App\Services;

use App\Models\Trip;
use App\Models\TripSchedule;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class TripService
{
    use ApiResponseTrait;

    public function search(array $filters): JsonResponse
    {
        $query = Trip::with([
            'route.sourceCity', 'route.destinationCity',
            'bus.busType', 'bus.busCategory',
            'tripPrices',
        ])->available();

        if (!empty($filters['source_city_id'])) {
            $query->whereHas('route', function ($q) use ($filters) {
                $q->where('source_city_id', $filters['source_city_id']);
            });
        }

        if (!empty($filters['destination_city_id'])) {
            $query->whereHas('route', function ($q) use ($filters) {
                $q->where('destination_city_id', $filters['destination_city_id']);
            });
        }

        if (!empty($filters['date'])) {
            $query->where('date', $filters['date']);
        }

        if (!empty($filters['bus_type_id'])) {
            $query->whereHas('bus', function ($q) use ($filters) {
                $q->where('bus_type_id', $filters['bus_type_id']);
            });
        }

        $trips = $query->orderBy('departure_time')->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($trips);
    }

    public function list(array $filters = []): JsonResponse
    {
        $query = Trip::with(['route.sourceCity', 'route.destinationCity', 'bus', 'tripPrices']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['date'])) {
            $query->where('date', $filters['date']);
        }
        if (!empty($filters['route_id'])) {
            $query->where('route_id', $filters['route_id']);
        }
        if (!empty($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
        }

        $trips = $query->orderBy('date')->orderBy('departure_time')->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($trips);
    }

    public function create(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $data['company_id'] = auth()->user()->company_id;
            $bus = \App\Models\Bus::findOrFail($data['bus_id']);
            $data['total_seats'] = $bus->capacity;
            $data['available_seats'] = $bus->capacity;

            $trip = Trip::create($data);

            if (!empty($data['prices'])) {
                foreach ($data['prices'] as $price) {
                    $trip->tripPrices()->create($price);
                }
            }

            return $this->success($trip->load(['route', 'bus', 'tripPrices']), 'Trip created', 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $trip = Trip::with([
            'route.sourceCity', 'route.destinationCity', 'route.routeStops',
            'bus.busType', 'bus.seats',
            'tripPrices',
            'bookingSeats' => function ($q) {
                $q->whereIn('status', ['reserved', 'confirmed']);
            },
        ])->findOrFail($id);

        return $this->success($trip);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $trip = Trip::findOrFail($id);

        if (isset($data['bus_id'])) {
            $bus = \App\Models\Bus::findOrFail($data['bus_id']);
            $data['total_seats'] = $bus->capacity;
            $data['available_seats'] = $bus->capacity;
        }

        $trip->update($data);

        return $this->success($trip->load(['route', 'bus', 'tripPrices']), 'Trip updated');
    }

    public function delete(int $id): JsonResponse
    {
        $trip = Trip::findOrFail($id);
        $trip->delete();

        return $this->success(null, 'Trip deleted');
    }

    public function generateFromSchedule(TripSchedule $schedule, string $date): ?Trip
    {
        $bus = $schedule->bus;

        $trip = Trip::create([
            'trip_schedule_id' => $schedule->id,
            'route_id' => $schedule->route_id,
            'bus_id' => $schedule->bus_id,
            'company_id' => $schedule->company_id,
            'date' => $date,
            'departure_time' => $schedule->departure_time,
            'arrival_time' => $schedule->arrival_time,
            'status' => 'scheduled',
            'available_seats' => $bus->capacity,
            'total_seats' => $bus->capacity,
            'fare_amount' => 0,
        ]);

        return $trip;
    }
}
