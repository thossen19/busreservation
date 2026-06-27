<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use App\Services\TicketService;
use App\Traits\ApiResponseTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private BookingService $bookingService,
        private TicketService $ticketService
    ) {}

    public function index(Request $request): JsonResponse
    {
        return $this->bookingService->list($request->all());
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'booking_type' => 'nullable|string|in:online,counter,agent',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'required|string|max:20',
            'special_requests' => 'nullable|string',
            'boarding_point' => 'nullable|string',
            'dropping_point' => 'nullable|string',
            'session_id' => 'nullable|string',
            'seats' => 'required|array|min:1',
            'seats.*.seat_id' => 'required|exists:seats,id',
            'seats.*.price' => 'required|numeric|min:0',
            'passengers' => 'required|array|min:1',
            'passengers.*.name' => 'required|string|max:255',
            'passengers.*.email' => 'nullable|email',
            'passengers.*.phone' => 'nullable|string|max:20',
            'passengers.*.age' => 'nullable|integer|min:0|max:150',
            'passengers.*.gender' => 'nullable|string|in:male,female,other',
            'passengers.*.id_type' => 'nullable|string|in:nid,passport,driving_license',
            'passengers.*.id_number' => 'nullable|string',
        ]);

        return $this->bookingService->create($validated);
    }

    public function show(int $id): JsonResponse
    {
        return $this->bookingService->show($id);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'contact_name' => 'sometimes|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'sometimes|string|max:20',
            'status' => 'sometimes|string|in:pending,confirmed,cancelled,completed',
            'payment_status' => 'sometimes|string|in:unpaid,paid,refunded',
            'special_requests' => 'nullable|string',
        ]);

        return $this->bookingService->update($validated, $id);
    }

    public function cancel(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'reason' => 'nullable|string',
        ]);

        return $this->bookingService->cancel($validated['booking_id'], $validated['reason'] ?? null);
    }

    public function generateTickets(int $id): JsonResponse
    {
        $booking = Booking::with('passengers')->findOrFail($id);
        $count = $this->ticketService->issueTicketsForBooking($booking);

        if ($count === 0) {
            return $this->error('Tickets already exist for all passengers', 409);
        }

        return $this->success(null, "$count ticket(s) generated for booking {$booking->booking_number}");
    }

    public function printPdf(int $id)
    {
        $booking = Booking::with([
            'company', 'trip.route.sourceCity', 'trip.route.destinationCity',
            'trip.bus', 'passengers', 'tickets', 'payments',
            'bookingSeats.seat',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('bookings.print', compact('booking'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("booking-{$booking->booking_number}.pdf");
    }
}
