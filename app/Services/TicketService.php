<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketService
{
    public function generateTicketNumber(): string
    {
        $prefix = 'TKT';
        $date = now()->format('ymd');
        $seq = str_pad(Ticket::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);
        $rand = strtoupper(Str::random(4));
        return "{$prefix}-{$date}-{$seq}{$rand}";
    }

    public function generateQrData(Ticket $ticket): string
    {
        $passengerName = $ticket->bookingPassenger?->name
            ?? $ticket->booking?->contact_name
            ?? 'N/A';

        return json_encode([
            'ticket' => $ticket->ticket_number,
            'uuid' => $ticket->uuid,
            'passenger' => $passengerName,
            'trip' => $ticket->trip_id,
            'seat' => $ticket->seat?->seat_label ?? ($ticket->booking?->passengers->count() . ' passenger(s)') ?? 'N/A',
            'date' => $ticket->issue_date->format('Y-m-d H:i'),
            'status' => $ticket->status,
            'company' => $ticket->booking?->company?->name ?? 'BusTicket',
        ]);
    }

    public function generateBarcodeData(Ticket $ticket): string
    {
        return $ticket->ticket_number;
    }

    public function generateTicketPdf(Ticket $ticket): string
    {
        $ticket->loadMissing([
            'booking.company', 'booking.trip.route.sourceCity',
            'booking.trip.route.destinationCity', 'booking.trip.bus',
            'booking.passengers.seat', 'bookingPassenger', 'seat',
            'booking.bookingSeats.seat',
            'seat.seatLayout',
        ]);

        $pdf = Pdf::loadView('tickets.pdf', ['ticket' => $ticket]);
        $pdf->setPaper('A4', 'portrait');

        $filename = 'tickets/' . $ticket->ticket_number . '.pdf';
        $path = storage_path('app/public/' . $filename);

        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $pdf->save($path);

        return $filename;
    }

    public function issueTicketsForBooking(Booking $booking, bool $perPassenger = false): int
    {
        if ($perPassenger) {
            $count = 0;
            foreach ($booking->passengers as $passenger) {
                $existing = Ticket::where('booking_passenger_id', $passenger->id)->first();
                if ($existing) continue;

                $ticket = Ticket::create([
                    'ticket_number' => $this->generateTicketNumber(),
                    'booking_id' => $booking->id,
                    'booking_passenger_id' => $passenger->id,
                    'trip_id' => $booking->trip_id,
                    'seat_id' => $passenger->seat_id,
                    'status' => $booking->status === 'cancelled' ? 'cancelled' : 'confirmed',
                    'issue_date' => now(),
                    'boarding_point' => $booking->trip?->route?->sourceCity?->name,
                    'dropping_point' => $booking->trip?->route?->destinationCity?->name,
                    'issued_by' => auth()->id(),
                ]);

                $this->finalizeTicket($ticket);
                $count++;
            }
            return $count;
        }

        $existing = Ticket::where('booking_id', $booking->id)->whereNull('booking_passenger_id')->first();
        if ($existing) return 0;

        $ticket = Ticket::create([
            'ticket_number' => $this->generateTicketNumber(),
            'booking_id' => $booking->id,
            'booking_passenger_id' => null,
            'trip_id' => $booking->trip_id,
            'seat_id' => null,
            'status' => $booking->status === 'cancelled' ? 'cancelled' : 'confirmed',
            'issue_date' => now(),
            'boarding_point' => $booking->trip?->route?->sourceCity?->name,
            'dropping_point' => $booking->trip?->route?->destinationCity?->name,
            'issued_by' => auth()->id(),
        ]);

        $this->finalizeTicket($ticket);

        return 1;
    }

    private function finalizeTicket(Ticket $ticket): void
    {
        $qrData = $this->generateQrData($ticket);
        $ticket->update([
            'qr_code' => $qrData,
            'barcode' => $this->generateBarcodeData($ticket),
        ]);
    }

    public function updateStatus(Ticket $ticket, string $newStatus): Ticket
    {
        $allowed = ['reserved', 'confirmed', 'cancelled', 'boarding', 'completed'];

        if (!in_array($newStatus, $allowed)) {
            throw new \InvalidArgumentException("Invalid status: {$newStatus}");
        }

        $ticket->update(['status' => $newStatus]);

        if ($newStatus === 'boarding') {
            $ticket->update(['boarding_at' => now(), 'check_in_time' => now()]);
        }

        if ($newStatus === 'completed') {
            $ticket->update(['completed_at' => now()]);
        }

        return $ticket->fresh();
    }
}