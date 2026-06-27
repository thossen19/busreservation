@extends('layouts.public')
@section('title', $sourceCity && $destCity ? $sourceCity->name . ' to ' . $destCity->name . ' Buses - BusTicket' : 'Search Buses - BusTicket')
@section('content')

<div class="bg-gray-50 min-h-screen pb-16">

    {{-- Search Bar --}}
    <div class="bg-white shadow-md border-b sticky top-16 lg:top-20 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3 lg:py-4">
            <form action="/search" method="GET" class="flex flex-wrap items-end gap-2.5">
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">From</label>
                    <select name="source" required class="border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50 min-w-[150px]">
                        <option value="">Select city</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ ($sourceId ?? '') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center pb-1.5">
                    <button type="button" onclick="swapCities()" class="p-2 border border-gray-200 rounded-xl hover:bg-gray-50 text-brand-500 transition">
                        <i class="fas fa-exchange-alt"></i>
                    </button>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">To</label>
                    <select name="dest" required class="border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50 min-w-[150px]">
                        <option value="">Select city</option>
                        @foreach($cities as $city)
                            <option value="{{ $city->id }}" {{ ($destId ?? '') == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Date</label>
                    <input type="date" name="date" value="{{ $date ?? date('Y-m-d') }}" class="border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50">
                </div>
                <div>
                    <button type="submit" class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl text-sm font-medium transition shadow-md">
                        <i class="fas fa-search mr-1"></i> Search
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-6">
        @if($sourceCity && $destCity)
            <div class="flex items-center gap-3 mb-6">
                <div class="flex items-center gap-2.5">
                    <span class="text-lg font-bold text-gray-800">{{ $sourceCity->name }}</span>
                    <i class="fas fa-arrow-right text-brand-500 text-sm"></i>
                    <span class="text-lg font-bold text-gray-800">{{ $destCity->name }}</span>
                </div>
                <span class="w-px h-5 bg-gray-200"></span>
                <span class="text-sm text-gray-500"><i class="far fa-calendar mr-1.5"></i>{{ \Carbon\Carbon::parse($date)->format('d M, Y') }}</span>
                <span class="w-px h-5 bg-gray-200"></span>
                <span class="text-sm font-semibold text-brand-500">{{ $trips->count() }} bus(es) found</span>
            </div>

            @if($trips->isEmpty())
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-16 text-center">
                    <i class="fas fa-bus text-6xl text-gray-200 mb-5"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">No Buses Available</h3>
                    <p class="text-gray-500 mb-6 max-w-md mx-auto">No buses found for this route on the selected date. Try a different date or search for another route.</p>
                    <a href="/" class="inline-flex items-center gap-2 bg-brand-500 text-white px-6 py-3 rounded-xl hover:bg-brand-600 transition font-medium shadow-md">
                        <i class="fas fa-home"></i> Go to Home
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($trips as $trip)
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm hover:shadow-lg transition-all duration-200 card-hover overflow-hidden">
                            <div class="p-5 lg:p-6">
                                <div class="flex flex-wrap items-center gap-4 lg:gap-6">
                                    {{-- Bus Info --}}
                                    <div class="flex items-center gap-3.5 min-w-[180px] flex-1">
                                        <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-500 flex-shrink-0">
                                            <i class="fas fa-bus text-xl"></i>
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900">{{ $trip->bus->bus_number ?? 'Bus' }}</p>
                                            <p class="text-xs text-gray-400">{{ $trip->bus->busType->name ?? 'Standard' }}</p>
                                        </div>
                                    </div>

                                    {{-- Departure --}}
                                    <div class="text-center min-w-[90px]">
                                        <p class="text-xl font-bold text-gray-900 font-mono">{{ \Carbon\Carbon::parse($trip->departure_time)->format('H:i') }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $trip->date }}</p>
                                    </div>

                                    {{-- Duration --}}
                                    <div class="flex flex-col items-center px-3">
                                        <div class="w-20 h-px bg-gray-200 relative">
                                            <i class="fas fa-circle absolute -top-1.5 left-0 text-[6px] text-gray-300"></i>
                                            <i class="fas fa-circle absolute -top-1.5 right-0 text-[6px] text-brand-500"></i>
                                        </div>
                                        <span class="text-[11px] text-gray-400 mt-1">{{ \Carbon\Carbon::parse($trip->departure_time)->diffAsCarbonInterval(\Carbon\Carbon::parse($trip->arrival_time))->format('%hh %im') }}</span>
                                    </div>

                                    {{-- Arrival --}}
                                    <div class="text-center min-w-[90px]">
                                        <p class="text-xl font-bold text-gray-900 font-mono">{{ \Carbon\Carbon::parse($trip->arrival_time)->format('H:i') }}</p>
                                        <p class="text-[11px] text-gray-400">Arrival</p>
                                    </div>

                                    {{-- Seats --}}
                                    <div class="text-center min-w-[70px]">
                                        <p class="text-lg font-bold {{ $trip->available_seats > 5 ? 'text-green-600' : 'text-orange-600' }}">{{ $trip->available_seats }}</p>
                                        <p class="text-[11px] text-gray-400">Seats left</p>
                                    </div>

                                    {{-- Fare --}}
                                    <div class="text-center min-w-[100px]">
                                        <p class="text-2xl font-bold text-brand-500">৳{{ number_format($trip->fare_amount, 0) }}</p>
                                        <p class="text-[11px] text-gray-400">per seat</p>
                                    </div>

                                    {{-- Action --}}
                                    <a href="/booking/{{ $trip->id }}?source={{ $sourceId }}&dest={{ $destId }}&date={{ $date }}"
                                       class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-3 rounded-xl text-sm font-semibold transition shadow-lg shadow-brand-500/20 hover:shadow-xl hover:shadow-brand-500/30 whitespace-nowrap {{ $trip->available_seats < 1 ? 'opacity-50 pointer-events-none' : '' }}">
                                        {{ $trip->available_seats > 0 ? 'Select Seat' : 'Sold Out' }}
                                    </a>
                                </div>

                                {{-- Amenities --}}
                                @php
                                    $amenities = [];
                                    if ($trip->bus->has_ac) $amenities[] = 'AC';
                                    if ($trip->bus->has_wifi) $amenities[] = 'WiFi';
                                    if ($trip->bus->has_usb) $amenities[] = 'USB Charging';
                                    if ($trip->bus->has_restroom) $amenities[] = 'Restroom';
                                    if ($trip->bus->entertainment_system) $amenities[] = 'Entertainment';
                                @endphp
                                @if(!empty($amenities))
                                    <div class="flex flex-wrap gap-1.5 mt-4 pt-4 border-t border-gray-100">
                                        @foreach($amenities as $amenity)
                                            <span class="text-xs bg-gray-50 text-gray-600 px-2.5 py-1 rounded-lg font-medium border border-gray-100">{{ $amenity }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @else
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-16 text-center">
                <i class="fas fa-search text-6xl text-gray-200 mb-5"></i>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Search for Buses</h3>
                <p class="text-gray-500">Select departure and destination cities to find available buses.</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function swapCities() {
    const form = document.querySelector('form');
    const src = form.querySelector('[name="source"]');
    const dst = form.querySelector('[name="dest"]');
    const tmp = src.value;
    src.value = dst.value;
    dst.value = tmp;
    form.submit();
}
</script>
@endpush
@endsection
