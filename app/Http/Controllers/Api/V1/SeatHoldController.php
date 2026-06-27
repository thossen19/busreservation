<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\BookingSeat;
use App\Models\SeatHold;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeatHoldController extends Controller
{
    use ApiResponseTrait;

    public function hold(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'required|exists:seats,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $trip = \App\Models\Trip::lockForUpdate()->findOrFail($validated['trip_id']);

            $seatIds = $validated['seat_ids'];

            $alreadyBooked = BookingSeat::where('trip_id', $trip->id)
                ->whereIn('seat_id', $seatIds)
                ->whereIn('status', ['reserved', 'confirmed'])
                ->pluck('seat_id')
                ->toArray();

            $alreadyHeld = SeatHold::where('trip_id', $trip->id)
                ->whereIn('seat_id', $seatIds)
                ->where('status', 'active')
                ->where('expires_at', '>', now())
                ->pluck('seat_id')
                ->toArray();

            $taken = array_unique(array_merge($alreadyBooked, $alreadyHeld));

            if (!empty($taken)) {
                $takenSeats = \App\Models\Seat::whereIn('id', $taken)->pluck('seat_number')->toArray();
                return $this->error(
                    'Seats already taken: ' . implode(', ', $takenSeats),
                    409
                );
            }

            $holds = [];
            $expiresAt = now()->addMinutes(10);

            $sessionId = $request->session_id ?? ($request->header('X-Session-Id') ?? uniqid('session_', true));

            foreach ($seatIds as $seatId) {
                $holds[] = SeatHold::create([
                    'trip_id' => $trip->id,
                    'seat_id' => $seatId,
                    'user_id' => auth()->id(),
                    'session_id' => $sessionId,
                    'expires_at' => $expiresAt,
                    'status' => 'active',
                ]);
            }

            return $this->success([
                'holds' => $holds,
                'expires_at' => $expiresAt,
                'expires_in_seconds' => $expiresAt->diffInSeconds(now()),
                'session_id' => $sessionId,
            ], 'Seats held temporarily', 201);
        });
    }

    public function release(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'required|exists:seats,id',
        ]);

        $query = SeatHold::where('trip_id', $validated['trip_id'])
            ->whereIn('seat_id', $validated['seat_ids'])
            ->where('status', 'active');

        if (auth()->check()) {
            $query->where('user_id', auth()->id());
        } elseif ($request->session_id) {
            $query->where('session_id', $request->session_id);
        }

        $count = $query->update(['status' => 'released']);

        return $this->success(['released_count' => $count], 'Seats released');
    }

    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'seat_ids' => 'required|array|min:1',
            'seat_ids.*' => 'required|exists:seats,id',
        ]);

        $booked = BookingSeat::where('trip_id', $validated['trip_id'])
            ->whereIn('seat_id', $validated['seat_ids'])
            ->whereIn('status', ['reserved', 'confirmed'])
            ->pluck('seat_id')
            ->toArray();

        $held = SeatHold::where('trip_id', $validated['trip_id'])
            ->whereIn('seat_id', $validated['seat_ids'])
            ->where('status', 'active')
            ->where('expires_at', '>', now())
            ->pluck('seat_id')
            ->toArray();

        return $this->success([
            'booked' => $booked,
            'held' => $held,
            'available' => array_values(array_diff($validated['seat_ids'], $booked, $held)),
        ]);
    }
}
