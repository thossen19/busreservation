<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Route;
use App\Models\TripSchedule;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TripScheduleController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = TripSchedule::with(['route.sourceCity', 'route.destinationCity', 'bus', 'company']);

        if ($request->has('search')) {
            $s = $request->search;
            $query->whereHas('route', fn ($q) => $q->where('name', 'LIKE', "%{$s}%"))
                  ->orWhereHas('bus', fn ($q) => $q->where('bus_number', 'LIKE', "%{$s}%"));
        }
        if ($request->has('route_id')) {
            $query->where('route_id', $request->route_id);
        }
        if ($request->has('bus_id')) {
            $query->where('bus_id', $request->bus_id);
        }
        if ($request->has('frequency')) {
            $query->where('frequency', $request->frequency);
        }
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $schedules = $query->orderBy('departure_time')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($schedules);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'route_id' => 'required|exists:routes,id',
            'bus_id' => 'required|exists:buses,id',
            'branch_id' => 'nullable|exists:branches,id',
            'departure_time' => 'required|date_format:H:i',
            'arrival_time' => 'required|date_format:H:i|after:departure_time',
            'frequency' => 'required|string|in:daily,weekly,one_time,custom',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'integer|min:0|max:6',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $validated['company_id'] = auth()->user()->company_id ?? 1;
        $validated['start_date'] ??= now()->format('Y-m-d');

        $schedule = TripSchedule::create($validated);
        $schedule->load(['route.sourceCity', 'route.destinationCity', 'bus']);

        return $this->success($schedule, 'Schedule created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $schedule = TripSchedule::with([
            'route.sourceCity', 'route.destinationCity', 'route.routeStops',
            'bus', 'company', 'branch',
            'trips' => fn ($q) => $q->latest('date')->limit(10),
        ])->findOrFail($id);

        return $this->success($schedule);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $schedule = TripSchedule::findOrFail($id);

        $validated = $request->validate([
            'route_id' => 'sometimes|exists:routes,id',
            'bus_id' => 'sometimes|exists:buses,id',
            'branch_id' => 'nullable|exists:branches,id',
            'departure_time' => 'sometimes|date_format:H:i',
            'arrival_time' => 'sometimes|date_format:H:i|after:departure_time',
            'frequency' => 'sometimes|string|in:daily,weekly,one_time,custom',
            'days_of_week' => 'nullable|array',
            'days_of_week.*' => 'integer|min:0|max:6',
            'start_date' => 'sometimes|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'status' => 'nullable|string|in:active,inactive',
        ]);

        $schedule->update($validated);
        $schedule->load(['route.sourceCity', 'route.destinationCity', 'bus']);

        return $this->success($schedule, 'Schedule updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $schedule = TripSchedule::findOrFail($id);

        if ($schedule->trips()->exists()) {
            return $this->error('Cannot delete schedule with existing trips. Deactivate it instead.', 409);
        }

        $schedule->delete();

        return $this->success(null, 'Schedule deleted successfully');
    }

    public function routes(): JsonResponse
    {
        $routes = Route::with(['sourceCity', 'destinationCity'])
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'source_city_id', 'destination_city_id']);

        return $this->success($routes);
    }

    public function buses(): JsonResponse
    {
        $buses = Bus::where('status', 'active')
            ->orderBy('bus_number')
            ->get(['id', 'bus_number', 'capacity']);

        return $this->success($buses);
    }
}