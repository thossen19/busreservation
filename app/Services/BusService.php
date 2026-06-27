<?php
namespace App\Services;

use App\Models\Bus;
use App\Models\Seat;
use App\Models\SeatLayout;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class BusService
{
    use ApiResponseTrait;

    public function list(array $filters = []): JsonResponse
    {
        $query = Bus::with(['busType', 'busCategory', 'company', 'seatLayouts'])
            ->byCompany(auth()->user()->company_id ?? 0);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['bus_type_id'])) {
            $query->where('bus_type_id', $filters['bus_type_id']);
        }
        if (!empty($filters['search'])) {
            $query->search($filters['search'], ['bus_number', 'registration_number', 'model']);
        }

        $buses = $query->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($buses);
    }

    public function create(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $data['company_id'] = auth()->user()->company_id;

            $bus = Bus::create($data);

            if (!empty($data['layout'])) {
                $this->createSeatLayout($bus, $data['layout']);
            }

            return $this->success($bus->load(['busType', 'busCategory', 'seatLayouts', 'seats']), 'Bus created', 201);
        });
    }

    public function show(int $id): JsonResponse
    {
        $bus = Bus::with(['busType', 'busCategory', 'seatLayouts', 'seats', 'company'])->findOrFail($id);
        return $this->success($bus);
    }

    public function update(int $id, array $data): JsonResponse
    {
        $bus = Bus::findOrFail($id);
        $bus->update($data);

        if (!empty($data['layout'])) {
            $bus->seatLayouts()->delete();
            $bus->seats()->delete();
            $this->createSeatLayout($bus, $data['layout']);
        }

        return $this->success($bus->fresh()->load(['busType', 'busCategory', 'seatLayouts', 'seats']), 'Bus updated');
    }

    public function delete(int $id): JsonResponse
    {
        $bus = Bus::findOrFail($id);
        $bus->delete();
        return $this->success(null, 'Bus deleted');
    }

    private function createSeatLayout(Bus $bus, array $layoutData): void
    {
        $layout = SeatLayout::create([
            'bus_id' => $bus->id,
            'name' => $layoutData['name'] ?? 'Default Layout',
            'layout_type' => $layoutData['layout_type'] ?? '2x2',
            'total_seats' => $layoutData['total_seats'] ?? $bus->capacity,
            'rows_count' => $layoutData['rows_count'] ?? 0,
            'columns_count' => $layoutData['columns_count'] ?? 0,
            'deck_count' => $layoutData['deck_count'] ?? 1,
            'layout_config' => $layoutData['config'] ?? null,
        ]);

        if (!empty($layoutData['seats'])) {
            foreach ($layoutData['seats'] as $seatData) {
                Seat::create([
                    'bus_id' => $bus->id,
                    'seat_layout_id' => $layout->id,
                    'seat_number' => $seatData['seat_number'],
                    'seat_label' => $seatData['seat_label'],
                    'row_number' => $seatData['row_number'],
                    'column_number' => $seatData['column_number'],
                    'deck' => $seatData['deck'] ?? 'lower',
                    'seat_type' => $seatData['seat_type'] ?? 'regular',
                    'position_x' => $seatData['position_x'] ?? 0,
                    'position_y' => $seatData['position_y'] ?? 0,
                    'is_window' => $seatData['is_window'] ?? false,
                    'is_aisle' => $seatData['is_aisle'] ?? false,
                    'is_near_exit' => $seatData['is_near_exit'] ?? false,
                    'is_near_restroom' => $seatData['is_near_restroom'] ?? false,
                ]);
            }
        }
    }
}
