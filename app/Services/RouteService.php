<?php
namespace App\Services;

use App\Models\Route;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class RouteService
{
    use ApiResponseTrait;

    public function list(array $filters = []): JsonResponse
    {
        $query = Route::with(['sourceCity', 'destinationCity', 'routeStops']);

        if (!empty($filters['search'])) {
            $query->search($filters['search'], ['name', 'description']);
        }
        if (!empty($filters['source_city_id'])) {
            $query->where('source_city_id', $filters['source_city_id']);
        }
        if (!empty($filters['destination_city_id'])) {
            $query->where('destination_city_id', $filters['destination_city_id']);
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $routes = $query->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($routes);
    }

    public function create(array $data): JsonResponse
    {
        $data['company_id'] = auth()->user()->company_id;
        $data['slug'] = Str::slug($data['name']);

        $route = Route::create($data);

        if (!empty($data['stops'])) {
            foreach ($data['stops'] as $order => $stop) {
                $route->routeStops()->create([
                    'city_term_id' => $stop['city_term_id'] ?? null,
                    'stop_order' => $order + 1,
                    'name' => $stop['name'],
                    'distance_from_start' => $stop['distance_from_start'] ?? 0,
                    'estimated_arrival_minutes' => $stop['estimated_arrival_minutes'] ?? 0,
                    'waiting_time_minutes' => $stop['waiting_time_minutes'] ?? 0,
                    'is_main_stop' => $stop['is_main_stop'] ?? false,
                ]);
            }
        }

        return $this->success($route->load('routeStops'), 'Route created', 201);
    }

    public function show(int $id): JsonResponse
    {
        $route = Route::with(['sourceCity', 'destinationCity', 'routeStops.cityTerm'])->findOrFail($id);
        return $this->success($route);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $route = Route::findOrFail($id);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        $route->update($data);

        if (isset($data['stops'])) {
            $route->routeStops()->delete();
            foreach ($data['stops'] as $order => $stop) {
                $route->routeStops()->create([
                    'city_term_id' => $stop['city_term_id'] ?? null,
                    'stop_order' => $order + 1,
                    'name' => $stop['name'],
                    'distance_from_start' => $stop['distance_from_start'] ?? 0,
                    'estimated_arrival_minutes' => $stop['estimated_arrival_minutes'] ?? 0,
                    'waiting_time_minutes' => $stop['waiting_time_minutes'] ?? 0,
                    'is_main_stop' => $stop['is_main_stop'] ?? false,
                ]);
            }
        }

        return $this->success($route->load('routeStops'), 'Route updated');
    }

    public function delete(int $id): JsonResponse
    {
        $route = Route::findOrFail($id);
        $route->delete();
        return $this->success(null, 'Route deleted');
    }
}
