@extends('layouts.public')
@section('title', 'Booking Confirmed - BusTicket')
@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm p-8 lg:p-12 text-center">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 shadow-lg shadow-green-100">
                <i class="fas fa-check text-3xl text-green-600"></i>
            </div>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">Booking Confirmed!</h2>
            <p class="text-gray-500 mb-6">Your booking has been placed successfully.</p>

            <div class="bg-gray-50 rounded-2xl p-6 text-left space-y-3.5 mb-8 border border-gray-100">
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Booking Number</span>
                    <span class="font-bold text-gray-900 text-sm">#{{ $booking->booking_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Route</span>
                    <span class="font-medium text-gray-900 text-sm">
                        {{ $booking->trip->route->sourceCity->name ?? '' }} → {{ $booking->trip->route->destinationCity->name ?? '' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Date & Time</span>
                    <span class="font-medium text-gray-900 text-sm">
                        {{ \Carbon\Carbon::parse($booking->trip->date)->format('d M, Y') }} | {{ \Carbon\Carbon::parse($booking->trip->departure_time)->format('H:i') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Seats</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $booking->bookingSeats->pluck('seat.seat_number')->implode(', ') }}</span>
                </div>
                <div class="flex justify-between border-t border-gray-200 pt-3.5">
                    <span class="font-bold text-gray-900">Total Paid</span>
                    <span class="font-bold text-brand-500 text-lg">৳{{ number_format($booking->paid_amount, 0) }}</span>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="/booking/{{ $booking->id }}/print" target="_blank" class="px-6 py-3 rounded-xl font-semibold transition shadow-lg hover:shadow-xl" style="background:{{ $buttonBg }};color:{{ $buttonTextColor }};">
                    <i class="fas fa-print mr-1.5"></i> Print Ticket
                </a>
                <a href="/search" class="px-6 py-3 rounded-xl font-medium transition" style="border:1px solid {{ $cardBorderColor }};color:{{ $sectionHeadingColor }};" onmouseover="this.style.background='{{ $cardBg }}88'" onmouseout="this.style.background='transparent'">
                    <i class="fas fa-search mr-1.5"></i> Book Another Trip
                </a>
                <a href="/login" class="px-6 py-3 rounded-xl font-medium transition" style="border:1px solid {{ $cardBorderColor }};color:{{ $sectionHeadingColor }};" onmouseover="this.style.background='{{ $cardBg }}88'" onmouseout="this.style.background='transparent'">
                    <i class="fas fa-user mr-1.5"></i> Login to Manage
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
