<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\City;
use App\Models\Trip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function search(Request $request)
    {
        $sourceId = $request->input('source');
        $destId = $request->input('dest');
        $date = $request->input('date', now()->toDateString());

        $sourceCity = $sourceId ? City::find($sourceId) : null;
        $destCity = $destId ? City::find($destId) : null;
        $cities = City::where('status', 'active')->orderBy('name')->get();

        $trips = collect();
        if ($sourceId && $destId) {
            $trips = Trip::with([
                'route.sourceCity', 'route.destinationCity',
                'bus.busType', 'bus.busCategory',
            ])->available()
                ->whereHas('route', fn($q) => $q->where('source_city_id', $sourceId))
                ->whereHas('route', fn($q) => $q->where('destination_city_id', $destId))
                ->where('date', $date)
                ->orderBy('departure_time')
                ->get();
        }

        return view('public.search', compact('trips', 'sourceCity', 'destCity', 'date', 'cities', 'sourceId', 'destId'));
    }

    public function checkout(int $id)
    {
        $trip = Trip::with([
            'route.sourceCity', 'route.destinationCity',
            'bus.busType', 'bus.busCategory', 'bus.seats',
            'bookingSeats' => fn($q) => $q->whereIn('status', ['reserved', 'confirmed']),
        ])->findOrFail($id);

        return view('public.checkout', compact('trip'));
    }

    public function confirmation(int $id)
    {
        $booking = Booking::with(['trip.route.sourceCity', 'trip.route.destinationCity', 'passengers', 'bookingSeats.seat'])->findOrFail($id);
        return view('public.confirmation', compact('booking'));
    }

    public function printBooking(int $id)
    {
        $booking = Booking::with([
            'company', 'trip.route.sourceCity', 'trip.route.destinationCity',
            'trip.bus', 'passengers', 'passengers.seat', 'tickets', 'payments',
            'bookingSeats.seat',
        ])->findOrFail($id);

        $pdf = Pdf::loadView('bookings.print', compact('booking'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->stream("booking-{$booking->booking_number}.pdf");
    }
}
