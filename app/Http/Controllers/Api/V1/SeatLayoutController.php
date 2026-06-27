<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Seat;
use App\Models\SeatLayout;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SeatLayoutController extends Controller
{
    use ApiResponseTrait;

    public function index(Request $request): JsonResponse
    {
        $query = SeatLayout::with('bus:id,bus_number');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where('name', 'LIKE', "%{$s}%");
        }
        if ($request->has('layout_type')) {
            $query->where('layout_type', $request->layout_type);
        }
        if ($request->has('bus_id')) {
            $query->where('bus_id', $request->bus_id);
        }
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $layouts = $query->orderBy('name')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($layouts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'bus_id' => 'nullable|exists:buses,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'layout_type' => 'required|string|in:2x2,2x1,3x2,sleeper,double_decker',
            'total_seats' => 'required|integer|min:1|max:200',
            'rows_count' => 'required|integer|min:1|max:50',
            'columns_count' => 'required|integer|min:1|max:10',
            'deck_count' => 'nullable|integer|min:1|max:2',
            'layout_config' => 'nullable|array',
        ]);

        $validated['deck_count'] ??= 1;

        $layout = SeatLayout::create($validated);
        $layout->load('bus:id,bus_number');

        return $this->success($layout, 'Layout created successfully');
    }

    public function show(int $id): JsonResponse
    {
        $layout = SeatLayout::with([
            'bus:id,bus_number',
            'seats' => fn ($q) => $q->orderBy('row_number')->orderBy('column_number'),
        ])->findOrFail($id);

        return $this->success($layout);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $layout = SeatLayout::findOrFail($id);

        $validated = $request->validate([
            'bus_id' => 'nullable|exists:buses,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'layout_type' => 'sometimes|string|in:2x2,2x1,3x2,sleeper,double_decker',
            'total_seats' => 'sometimes|integer|min:1|max:200',
            'rows_count' => 'sometimes|integer|min:1|max:50',
            'columns_count' => 'sometimes|integer|min:1|max:10',
            'deck_count' => 'nullable|integer|min:1|max:2',
            'is_active' => 'sometimes|boolean',
            'layout_config' => 'nullable|array',
        ]);

        $layout->update($validated);
        $layout->load('bus:id,bus_number');

        return $this->success($layout, 'Layout updated successfully');
    }

    public function destroy(int $id): JsonResponse
    {
        $layout = SeatLayout::findOrFail($id);

        if ($layout->bus_id) {
            return $this->error('Cannot delete layout that is assigned to a bus. Deactivate it instead.', 409);
        }

        $layout->seats()->delete();
        $layout->delete();

        return $this->success(null, 'Layout deleted successfully');
    }

    public function generateSeats(Request $request, int $id): JsonResponse
    {
        $layout = SeatLayout::findOrFail($id);

        $validated = $request->validate([
            'layout_type' => 'nullable|string|in:2x2,2x1,3x2,sleeper,double_decker',
            'rows_count' => 'nullable|integer|min:1|max:50',
            'columns_count' => 'nullable|integer|min:1|max:10',
            'deck_count' => 'nullable|integer|min:1|max:2',
            'start_number' => 'nullable|integer|min:1|max:100',
            'seat_prefix' => 'nullable|string|max:5',
        ]);

        $layoutType = $validated['layout_type'] ?? $layout->layout_type;
        $rows = $validated['rows_count'] ?? $layout->rows_count;
        $cols = $validated['columns_count'] ?? $layout->columns_count;
        $decks = $validated['deck_count'] ?? $layout->deck_count;
        $startNum = $validated['start_number'] ?? 1;
        $prefix = $validated['seat_prefix'] ?? '';

        if ($rows <= 0 || $cols <= 0) {
            return $this->error('Rows and columns must be positive', 422);
        }

        $layout->seats()->delete();

        $spacing = 60;
        $rowSpacing = 70;
        $aisleWidth = 80;
        $walkwayGap = 50;
        $rows = min($rows, 13);
        $midRow = (int)ceil($rows / 2);

        if ($layoutType === '3x2') {
            $cols = min($cols, 5);
            $midCol = 2;
        } elseif ($layoutType === '2x2') {
            $cols = min($cols, 4);
            $midCol = 2;
        } else {
            $cols = min($cols, 4);
            $midCol = (int)ceil($cols / 2);
        }

        $seats = [];
        $seatNumber = $startNum;
        $decksList = $decks > 1 ? ['lower', 'upper'] : ['lower'];
        $colorCycle = ['regular', 'vip', 'female_reserved', 'disabled_reserved'];

        foreach ($decksList as $deckIdx => $deck) {
            for ($row = 1; $row <= $rows; $row++) {
                for ($col = 1; $col <= $cols; $col++) {
                    if ($col <= $midCol) {
                        $xPos = ($col - 1) * $spacing;
                    } else {
                        $leftWidth = $midCol * $spacing;
                        $rightIdx = $col - $midCol - 1;
                        $xPos = $leftWidth + $aisleWidth + $rightIdx * $spacing;
                    }

                    if ($row <= $midRow) {
                        $yPos = ($row - 1) * $rowSpacing;
                    } else {
                        $frontHeight = $midRow * $rowSpacing;
                        $backIdx = $row - $midRow - 1;
                        $yPos = $frontHeight + $walkwayGap + $backIdx * $rowSpacing;
                    }

                    $yPos += $deckIdx * ($rows * $rowSpacing + $walkwayGap + 40);
                    $yPos += 60;

                    $isWindow = $col === 1 || $col === $cols;
                    if ($layoutType === 'double_decker') $isWindow = $col <= 1 || $col >= $cols;
                    if ($layoutType === 'sleeper') $isWindow = true;

                    $isAisle = false;
                    if ($layoutType === '2x2') {
                        $isAisle = ($row % 2 === 0 && $col === $cols) || ($row % 2 === 1 && $col === 1);
                    }
                    if ($layoutType === '2x1') $isAisle = false;

                    $label = $prefix ? $prefix . $seatNumber : strtoupper(chr(64 + $row)) . $seatNumber;

                    $seats[] = [
                        'bus_id' => $layout->bus_id,
                        'seat_layout_id' => $layout->id,
                        'seat_number' => $deck === 'lower' ? (string) $seatNumber : 'U' . $seatNumber,
                        'seat_label' => $deck === 'lower' ? $label : $label . ' (Upper)',
                        'row_number' => $row,
                        'column_number' => $col,
                        'deck' => $deck,
                        'seat_type' => $colorCycle[($row + $col) % 4],
                        'position_x' => $xPos,
                        'position_y' => $yPos,
                        'is_window' => $isWindow,
                        'is_aisle' => $isAisle,
                        'is_near_exit' => $row <= 1 || $row >= $rows,
                        'is_near_restroom' => $row >= $rows - 1,
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $seatNumber++;
                }
            }
        }

        Seat::insert($seats);

        $gridW = $midCol * $spacing + $aisleWidth + ($cols - $midCol) * $spacing;
        $gridH = $midRow * $rowSpacing + $walkwayGap + ($rows - $midRow) * $rowSpacing;

        $busElements = [];
        foreach ($decksList as $deckIdx => $deck) {
            $yOffset = $deckIdx * ($rows * $rowSpacing + $walkwayGap + 40);

            $busElements[] = [
                '_id' => ($deckIdx * 10) + 1,
                'element_type' => 'driver',
                'label' => 'Driver',
                'seat_label' => 'Driver',
                'seat_number' => 'Driver',
                'deck' => $deck,
                'position_x' => round(($gridW - 80) / 2),
                'position_y' => round($yOffset - 20),
                '_w' => 80, '_h' => 70,
            ];

            $busElements[] = [
                '_id' => ($deckIdx * 10) + 2,
                'element_type' => 'engine',
                'label' => 'Engine',
                'seat_label' => 'Engine',
                'seat_number' => 'Engine',
                'deck' => $deck,
                'position_x' => round($gridW + 10),
                'position_y' => round($gridH - 70 + $yOffset),
                '_w' => 80, '_h' => 80,
            ];

            $busElements[] = [
                '_id' => ($deckIdx * 10) + 3,
                'element_type' => 'door',
                'label' => 'Door',
                'seat_label' => 'Door',
                'seat_number' => 'Door',
                'deck' => $deck,
                'position_x' => round($gridW + 10),
                'position_y' => round($gridH / 2 + $yOffset),
                '_w' => 60, '_h' => 80,
            ];
        }

        $config = $layout->layout_config ?? [];
        $config['busElements'] = $busElements;

        $layout->update([
            'layout_type' => $layoutType,
            'rows_count' => $rows,
            'columns_count' => $cols,
            'deck_count' => $decks,
            'total_seats' => count($seats),
            'layout_config' => $config,
        ]);

        $layout->load('seats');

        return $this->success($layout, count($seats) . ' seats generated successfully');
    }

    public function updateSeats(Request $request, int $id): JsonResponse
    {
        $layout = SeatLayout::findOrFail($id);

        $validated = $request->validate([
            'seats' => 'required|array',
            'seats.*.id' => 'sometimes|integer|exists:seats,id',
            'seats.*.seat_number' => 'sometimes|string|max:10',
            'seats.*.seat_label' => 'sometimes|string|max:50',
            'seats.*.seat_type' => 'sometimes|string|in:regular,vip,female_reserved,disabled_reserved',
            'seats.*.row_number' => 'sometimes|integer',
            'seats.*.column_number' => 'sometimes|integer',
            'seats.*.position_x' => 'sometimes|integer',
            'seats.*.position_y' => 'sometimes|integer',
            'seats.*.is_window' => 'sometimes|boolean',
            'seats.*.is_aisle' => 'sometimes|boolean',
            'seats.*.is_active' => 'sometimes|boolean',
        ]);

        foreach ($validated['seats'] as $seatData) {
            if (isset($seatData['id'])) {
                $seat = Seat::where('seat_layout_id', $layout->id)
                    ->where('id', $seatData['id'])
                    ->first();
                if ($seat) {
                    $seat->update($seatData);
                }
            }
        }

        $layout->load('seats');

        return $this->success($layout, 'Seats updated successfully');
    }

    public function buses(): JsonResponse
    {
        $buses = Bus::orderBy('bus_number')
            ->get(['id', 'bus_number', 'capacity']);

        return $this->success($buses);
    }

    public function layoutTypes(): JsonResponse
    {
        return $this->success([
            ['value' => '2x2', 'label' => '2×2 (Standard)', 'columns' => 4, 'description' => '4 seats per row - 2 left, aisle, 2 right'],
            ['value' => '2x1', 'label' => '2×1 (Premium)', 'columns' => 3, 'description' => '3 seats per row - 2 left, aisle, 1 right'],
            ['value' => 'sleeper', 'label' => 'Sleeper', 'columns' => 2, 'description' => '2 berths per row - reclining/sleeper seats'],
            ['value' => 'double_decker', 'label' => 'Double Decker', 'columns' => 4, 'description' => 'Two decks with 4 seats per row each'],
        ]);
    }
}