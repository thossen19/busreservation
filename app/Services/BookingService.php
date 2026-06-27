<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\BookingSeat;
use App\Models\SeatHold;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class BookingService
{
    use ApiResponseTrait;

    public function create(array $data): JsonResponse
    {
        return DB::transaction(function () use ($data) {
            $trip = \App\Models\Trip::lockForUpdate()->findOrFail($data['trip_id']);

            if ($trip->available_seats < count($data['seats'])) {
                return $this->error('Not enough seats available', 400);
            }

            $totalFare = 0;
            foreach ($data['seats'] as $seatData) {
                $totalFare += $seatData['price'] ?? $trip->fare_amount;
            }

            $discountAmount = $data['discount_amount'] ?? 0;
            $taxAmount = $data['tax_amount'] ?? 0;
            $netAmount = $totalFare - $discountAmount + $taxAmount;

            $booking = Booking::create([
                'user_id' => auth()->id(),
                'company_id' => $trip->company_id,
                'branch_id' => $data['branch_id'] ?? null,
                'agent_id' => $data['agent_id'] ?? null,
                'trip_id' => $trip->id,
                'booking_type' => $data['booking_type'] ?? 'online',
                'status' => 'pending',
                'passenger_count' => count($data['passengers']),
                'total_fare' => $totalFare,
                'discount_amount' => $discountAmount,
                'tax_amount' => $taxAmount,
                'net_amount' => $netAmount,
                'paid_amount' => 0,
                'due_amount' => $netAmount,
                'payment_status' => 'unpaid',
                'booking_date' => now()->toDateString(),
                'contact_name' => $data['contact_name'],
                'contact_email' => $data['contact_email'] ?? null,
                'contact_phone' => $data['contact_phone'],
                'special_requests' => $data['special_requests'] ?? null,
            ]);

            foreach ($data['seats'] as $index => $seatData) {
                BookingSeat::create([
                    'booking_id' => $booking->id,
                    'trip_id' => $trip->id,
                    'seat_id' => $seatData['seat_id'],
                    'price' => $seatData['price'] ?? $trip->fare_amount,
                    'status' => 'reserved',
                    'held_until' => now()->addMinutes(15),
                ]);
            }

            foreach ($data['passengers'] as $index => $passengerData) {
                $seatId = $data['seats'][$index]['seat_id'] ?? null;

                $passenger = BookingPassenger::create([
                    'booking_id' => $booking->id,
                    'seat_id' => $seatId,
                    'name' => $passengerData['name'],
                    'email' => $passengerData['email'] ?? null,
                    'phone' => $passengerData['phone'] ?? null,
                    'age' => $passengerData['age'] ?? null,
                    'gender' => $passengerData['gender'] ?? null,
                    'id_type' => $passengerData['id_type'] ?? null,
                    'id_number' => $passengerData['id_number'] ?? null,
                    'address' => $passengerData['address'] ?? null,
                    'emergency_contact_name' => $passengerData['emergency_contact_name'] ?? null,
                    'emergency_contact_phone' => $passengerData['emergency_contact_phone'] ?? null,
                ]);

            }

            $trip->decrement('available_seats', count($data['seats']));

            SeatHold::where('trip_id', $trip->id)
                ->whereIn('seat_id', collect($data['seats'])->pluck('seat_id'))
                ->where('status', 'active')
                ->update(['status' => 'converted']);

            return $this->success(
                $booking->load(['passengers', 'bookingSeats.seat', 'tickets', 'trip']),
                'Booking created',
                201
            );
        });
    }

    public function list(array $filters = []): JsonResponse
    {
        $query = Booking::with(['trip.route.sourceCity', 'trip.route.destinationCity', 'passengers', 'tickets']);

        $user = auth()->user();
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        } elseif ($user && $user->user_type !== 'super_admin') {
            $query->where('company_id', $user->company_id);
        }

        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('booking_number', 'LIKE', "%{$s}%")
                  ->orWhere('contact_name', 'LIKE', "%{$s}%")
                  ->orWhere('contact_phone', 'LIKE', "%{$s}%");
            });
        }
        if (!empty($filters['booking_number'])) {
            $query->where('booking_number', 'LIKE', '%' . $filters['booking_number'] . '%');
        }
        if (!empty($filters['name'])) {
            $query->where('contact_name', 'LIKE', '%' . $filters['name'] . '%');
        }
        if (!empty($filters['mobile'])) {
            $query->where('contact_phone', 'LIKE', '%' . $filters['mobile'] . '%');
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['date'])) {
            $query->where('booking_date', $filters['date']);
        }
        if (!empty($filters['trip_id'])) {
            $query->where('trip_id', $filters['trip_id']);
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate($filters['per_page'] ?? 15);

        return $this->paginatedSuccess($bookings);
    }

    public function show(int $id): JsonResponse
    {
        $booking = Booking::with([
            'user', 'trip.route.sourceCity', 'trip.route.destinationCity',
            'trip.bus', 'passengers', 'bookingSeats.seat', 'tickets', 'payments',
        ])->findOrFail($id);

        return $this->success($booking);
    }

    public function update(array $data, int $id): JsonResponse
    {
        $booking = Booking::findOrFail($id);

        $fillable = array_intersect_key($data, array_flip([
            'contact_name', 'contact_email', 'contact_phone',
            'status', 'payment_status', 'special_requests',
        ]));

        if (!empty($fillable)) {
            $booking->update($fillable);
        }

        return $this->success($booking->fresh(), 'Booking updated');
    }

    public function cancel(int $id, string $reason = null): JsonResponse
    {
        return DB::transaction(function () use ($id, $reason) {
            $booking = Booking::with('trip')->findOrFail($id);

            if (in_array($booking->status, ['cancelled', 'completed', 'refunded'])) {
                return $this->error('Booking cannot be cancelled', 400);
            }

            $booking->update([
                'status' => 'cancelled',
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            $booking->bookingSeats()->update(['status' => 'cancelled']);
            $booking->tickets()->update(['status' => 'cancelled']);

            $booking->trip->increment('available_seats', $booking->passenger_count);

            return $this->success($booking->fresh(), 'Booking cancelled');
        });
    }

    public function confirmPayment(int $bookingId): JsonResponse
    {
        $booking = Booking::findOrFail($bookingId);

        $booking->update([
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => $booking->net_amount,
            'due_amount' => 0,
        ]);

        $booking->bookingSeats()->update(['status' => 'confirmed']);

        return $this->success($booking->fresh(), 'Payment confirmed');
    }
}
