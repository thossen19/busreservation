<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\SeatLayout;
use App\Models\Ticket;
use App\Services\TicketService;
use App\Traits\ApiResponseTrait;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    use ApiResponseTrait;

    public function __construct(protected TicketService $ticketService) {}

    public function index(Request $request): JsonResponse
    {
        $query = Ticket::with([
            'booking:id,booking_number,contact_name,trip_id',
            'booking.trip:id,date,departure_time',
            'booking.passengers.seat:id,seat_label,seat_number',
            'booking.passengers:id,name,phone,booking_id,seat_id',
            'bookingPassenger:id,name,phone',
            'seat:id,seat_label,seat_number',
            'trip:id,route_id',
            'trip.route:id,name',
            'trip.route.sourceCity:id,name',
            'trip.route.destinationCity:id,name',
        ])->whereNull('booking_passenger_id');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('ticket_number', 'LIKE', "%{$s}%")
                  ->orWhereHas('booking', fn ($bq) => $bq->where('booking_number', 'LIKE', "%{$s}%")
                      ->orWhere('contact_name', 'LIKE', "%{$s}%"))
                  ->orWhereHas('booking.passengers', fn ($pq) => $pq->where('name', 'LIKE', "%{$s}%"));
            });
        }

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('booking_id')) {
            $query->where('booking_id', $request->booking_id);
        }

        if ($request->has('trip_id')) {
            $query->where('trip_id', $request->trip_id);
        }

        if ($request->has('date_from')) {
            $query->whereDate('issue_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('issue_date', '<=', $request->date_to);
        }

        $tickets = $query->orderByDesc('id')->paginate($request->per_page ?? 50);

        return $this->paginatedSuccess($tickets);
    }

    public function show(int $id): JsonResponse
    {
        $ticket = Ticket::with([
            'booking.company', 'booking.trip.route.sourceCity',
            'booking.trip.route.destinationCity', 'booking.trip.bus',
            'bookingPassenger', 'seat', 'issuedBy:id,name',
        ])->findOrFail($id);

        return $this->success($ticket);
    }

    public function layout(int $id): JsonResponse
    {
        $ticket = Ticket::with([
            'seat.seatLayout:id,name,layout_type,rows_count,columns_count,deck_count,total_seats,layout_config',
            'booking.trip.bus',
        ])->findOrFail($id);

        $layout = $ticket->seat?->seatLayout;
        if (!$layout && $ticket->booking?->trip?->bus) {
            $layout = $ticket->booking->trip->bus->seatLayouts()->first(['id', 'name', 'layout_type', 'rows_count', 'columns_count', 'deck_count', 'total_seats', 'layout_config']);
        }

        if (!$layout) {
            return $this->error('No seat layout found for this ticket', 404);
        }

        $bookedSeatIds = collect();
        if ($ticket->booking) {
            $bookedSeatIds = $ticket->booking->bookingSeats()->pluck('seat_id');
        }

        $seats = $layout->seats()
            ->select('id', 'seat_layout_id', 'seat_number', 'seat_label', 'row_number', 'column_number', 'deck', 'seat_type', 'position_x', 'position_y', 'is_window', 'is_aisle', 'is_near_exit', 'is_near_restroom', 'is_active')
            ->orderBy('deck')
            ->orderBy('row_number')
            ->orderBy('column_number')
            ->get();

        $seatData = $seats->map(fn ($s) => [
            'id' => $s->id,
            'seat_label' => $s->seat_label,
            'seat_number' => $s->seat_number,
            'seat_type' => $s->seat_type,
            'deck' => $s->deck,
            'row_number' => $s->row_number,
            'column_number' => $s->column_number,
            'position_x' => $s->position_x,
            'position_y' => $s->position_y,
            'is_window' => $s->is_window,
            'is_aisle' => $s->is_aisle,
            'is_near_exit' => $s->is_near_exit,
            'is_near_restroom' => $s->is_near_restroom,
            'is_active' => $s->is_active,
            'is_ticket_seat' => $ticket->seat_id ? $s->id === $ticket->seat_id : $bookedSeatIds->contains($s->id),
            'is_booked' => $bookedSeatIds->contains($s->id),
        ]);

        return $this->success([
            'layout' => $layout,
            'seats' => $seatData,
            'ticket_seat_id' => $ticket->seat_id,
        ]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $ticket = Ticket::findOrFail($id);

        $validated = $request->validate([
            'status' => 'sometimes|string|in:reserved,confirmed,cancelled,boarding,completed',
            'boarding_point' => 'sometimes|string|max:255',
            'dropping_point' => 'sometimes|string|max:255',
        ]);

        if (isset($validated['status'])) {
            $ticket = $this->ticketService->updateStatus($ticket, $validated['status']);
            unset($validated['status']);
        }

        if (!empty($validated)) {
            $ticket->update($validated);
        }

        $ticket->load([
            'booking:id,booking_number,contact_name',
            'bookingPassenger:id,name,phone',
            'seat:id,seat_label',
        ]);

        return $this->success($ticket, 'Ticket updated successfully');
    }

    public function generateFromBooking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
        ]);

        $booking = Booking::with('passengers')->findOrFail($validated['booking_id']);

        $count = $this->ticketService->issueTicketsForBooking($booking);

        if ($count === 0) {
            return $this->error('Tickets already exist for all passengers in this booking', 409);
        }

        $tickets = Ticket::where('booking_id', $booking->id)
            ->with(['booking.passengers.seat:id,seat_label', 'bookingPassenger:id,name', 'seat:id,seat_label'])
            ->get();

        return $this->success($tickets, "{$count} ticket(s) generated successfully");
    }

    public function generatePdf(int $id): JsonResponse
    {
        $ticket = Ticket::with([
            'booking.company', 'booking.trip.route.sourceCity',
            'booking.trip.route.destinationCity', 'booking.trip.bus:id,bus_number',
            'bookingPassenger', 'seat',
        ])->findOrFail($id);

        if ($ticket->ticket_pdf_path && Storage::disk('public')->exists($ticket->ticket_pdf_path)) {
            return $this->success([
                'ticket_id' => $ticket->id,
                'pdf_url' => Storage::disk('public')->url($ticket->ticket_pdf_path),
                'pdf_path' => $ticket->ticket_pdf_path,
            ], 'PDF already exists');
        }

        $filepath = $this->ticketService->generateTicketPdf($ticket);

        $ticket->update(['ticket_pdf_path' => $filepath]);

        return $this->success([
            'ticket_id' => $ticket->id,
            'pdf_url' => Storage::disk('public')->url($filepath),
            'pdf_path' => $filepath,
        ], 'PDF generated successfully');
    }

    public function downloadPdf(int $id)
    {
        $ticket = Ticket::findOrFail($id);

        if (!$ticket->ticket_pdf_path || !Storage::disk('public')->exists($ticket->ticket_pdf_path)) {
            $filepath = $this->ticketService->generateTicketPdf($ticket);
            $ticket->update(['ticket_pdf_path' => $filepath]);
        }

        return Storage::disk('public')->download($ticket->ticket_pdf_path, "Ticket-{$ticket->ticket_number}.pdf");
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:reserved,confirmed,cancelled,boarding,completed',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket = $this->ticketService->updateStatus($ticket, $validated['status']);

        return $this->success($ticket, "Ticket status changed to {$validated['status']}");
    }

    public function bulkStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer|exists:tickets,id',
            'status' => 'required|string|in:reserved,confirmed,cancelled,boarding,completed',
        ]);

        $count = 0;
        foreach ($validated['ids'] as $id) {
            $ticket = Ticket::find($id);
            if ($ticket) {
                $this->ticketService->updateStatus($ticket, $validated['status']);
                $count++;
            }
        }

        return $this->success(null, "{$count} ticket(s) updated to {$validated['status']}");
    }

    public function stats(): JsonResponse
    {
        return $this->success([
            'total' => Ticket::count(),
            'reserved' => Ticket::where('status', 'reserved')->count(),
            'confirmed' => Ticket::where('status', 'confirmed')->count(),
            'cancelled' => Ticket::where('status', 'cancelled')->count(),
            'boarding' => Ticket::where('status', 'boarding')->count(),
            'completed' => Ticket::where('status', 'completed')->count(),
            'today' => Ticket::whereDate('issue_date', today())->count(),
            'with_pdf' => Ticket::whereNotNull('ticket_pdf_path')->count(),
        ]);
    }

    public function bookings(Request $request): JsonResponse
    {
        $query = Booking::with([
            'trip.route.sourceCity', 'trip.route.destinationCity',
        ])->withCount([
            'tickets as booking_ticket_count' => fn ($q) => $q->whereNull('booking_passenger_id')->whereIn('status', ['confirmed', 'boarding', 'completed']),
        ])->where('payment_status', 'paid');

        if ($request->has('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('booking_number', 'LIKE', "%{$s}%")
                  ->orWhere('contact_name', 'LIKE', "%{$s}%");
            });
        }

        $bookings = $query->orderByDesc('id')->limit(50)->get();

        return $this->success($bookings);
    }
}