@extends('layouts.public')
@section('title', 'Book Seat - ' . $trip->route->sourceCity->name . ' to ' . $trip->route->destinationCity->name . ' - BusTicket')
@section('content')
@php
$chairSvg = '<svg viewBox="0 0 16 16" class="w-5 h-5 mx-auto" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>';
$wheelSvg = '<svg viewBox="0 0 12 12" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="4" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="6" r="1" fill="currentColor"/></svg>';
@endphp

<div x-data="checkoutData()" x-init='init(@json($trip), @json(auth()->user() ? ['name' => auth()->user()->name, 'phone' => auth()->user()->phone, 'email' => auth()->user()->email] : null), "{{ $siteSettings['currency_symbol'] ?? '৳' }}")' class="bg-gray-50 min-h-screen pb-16">

    {{-- Trip Info Bar --}}
    <div class="bg-white shadow-md border-b sticky top-16 lg:top-20 z-30">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-brand-50 rounded-xl flex items-center justify-center text-brand-500"><i class="fas fa-bus"></i></div>
                <div>
                    <p class="font-bold text-gray-900 text-sm">{{ $trip->route->sourceCity->name }} <i class="fas fa-arrow-right text-brand-400 text-xs mx-1"></i> {{ $trip->route->destinationCity->name }}</p>
                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($trip->date)->format('d M, Y') }} | {{ substr($trip->departure_time, 0, 5) }} - {{ substr($trip->arrival_time, 0, 5) }} | {{ $trip->bus->bus_number ?? '' }}</p>
                </div>
            </div>
            <div class="ml-auto flex items-center gap-4 text-sm">
                <span class="text-gray-500">Fare: <strong class="text-brand-500 text-lg">{{ $siteSettings['currency_symbol'] ?? '৳' }}{{ number_format($trip->fare_amount, 0) }}</strong></span>
                <a href="/search?source={{ $trip->route->source_city_id }}&dest={{ $trip->route->destination_city_id }}&date={{ $trip->date }}" class="text-brand-500 hover:text-brand-600 text-xs font-medium underline underline-offset-2">Change Trip</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 mt-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Vertical Seat Layout --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-8">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center gap-2.5">
                            <i class="fas fa-couch text-brand-500"></i> Select Your Seats
                        </h2>
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-green-100 border border-green-300 inline-block"></span> Available</span>
                            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-red-100 border border-red-300 inline-block"></span> Booked</span>
                            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-brand-500 inline-block"></span> Selected</span>
                            <span class="flex items-center gap-1.5"><span class="w-3.5 h-3.5 rounded bg-amber-100 border border-amber-300 inline-block"></span> VIP</span>
                        </div>
                    </div>

                    {{-- Deck Toggle --}}
                    <template x-if="totalDecks > 1">
                        <div class="flex gap-2 mb-5 justify-center">
                            <button @click="activeDeck='lower'" class="px-5 py-2 text-sm rounded-xl font-semibold transition shadow-sm"
                                    :class="activeDeck==='lower' ? 'bg-brand-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                <i class="fas fa-bed mr-1.5"></i> Lower Deck
                            </button>
                            <button @click="activeDeck='upper'" class="px-5 py-2 text-sm rounded-xl font-semibold transition shadow-sm"
                                    :class="activeDeck==='upper' ? 'bg-brand-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                <i class="fas fa-bed mr-1.5"></i> Upper Deck
                            </button>
                        </div>
                    </template>

                    {{-- Bus Frame with Vertical Seats --}}
                    <div class="flex justify-center">
                        <div class="bus-frame" x-show="allCols.length">
                            {{-- Driver + Front --}}
                            <div class="flex flex-col items-center mb-4">
                                <div class="bus-front-label text-[10px] font-bold text-brand-400 uppercase tracking-[0.2em] mb-1.5 bg-brand-50/60 px-5 py-1 rounded-full">⟵ Front ⟶</div>
                                <div class="driver-icon w-14 h-14 rounded-full bg-amber-50 border-2 border-amber-200 flex items-center justify-center text-amber-500 shadow-sm">
                                    {!! $wheelSvg !!}
                                </div>
                                <span class="text-[10px] font-semibold text-amber-600 mt-1 uppercase tracking-wide">Driver</span>
                            </div>

                            {{-- Seat columns --}}
                            <div class="flex justify-center gap-0">
                                {{-- Left columns --}}
                                <template x-for="col in leftCols" :key="'l'+col">
                                    <div class="flex flex-col items-center gap-2 px-1.5">
                                        <template x-for="row in seatRows" :key="'r'+row">
                                            <template x-for="s in getSeatsForPosition(row, col, activeDeck)" :key="s.id">
                                                <button @click="toggleSeat(s)" :disabled="isBooked(s)"
                                                        class="seat-vertical w-[68px] flex flex-col items-center justify-center rounded-xl text-[10px] font-bold transition-all duration-150 border-2 py-2"
                                                        :class="seatClass(s)" :title="s.seat_number + (s.seat_type ? ' ('+s.seat_type+')' : '')">
                                                    {!! $chairSvg !!}
                                                    <span class="mt-0.5 leading-none" x-text="s.seat_number"></span>
                                                </button>
                                            </template>
                                        </template>
                                    </div>
                                </template>

                                {{-- Aisle gap --}}
                                <div class="w-10 flex flex-col items-center justify-center text-gray-300 select-none">
                                    <div class="h-full flex items-center">
                                        <span class="text-[10px] font-medium tracking-[0.3em] -rotate-90 whitespace-nowrap text-gray-300">AISLE</span>
                                    </div>
                                </div>

                                {{-- Right columns --}}
                                <template x-for="col in rightCols" :key="'r'+col">
                                    <div class="flex flex-col items-center gap-2 px-1.5">
                                        <template x-for="row in seatRows" :key="'r'+row">
                                            <template x-for="s in getSeatsForPosition(row, col, activeDeck)" :key="s.id">
                                                <button @click="toggleSeat(s)" :disabled="isBooked(s)"
                                                        class="seat-vertical w-[68px] flex flex-col items-center justify-center rounded-xl text-[10px] font-bold transition-all duration-150 border-2 py-2"
                                                        :class="seatClass(s)" :title="s.seat_number + (s.seat_type ? ' ('+s.seat_type+')' : '')">
                                                    {!! $chairSvg !!}
                                                    <span class="mt-0.5 leading-none" x-text="s.seat_number"></span>
                                                </button>
                                            </template>
                                        </template>
                                    </div>
                                </template>
                            </div>

                            {{-- Back label --}}
                            <div class="text-[10px] font-bold text-gray-300 uppercase tracking-[0.2em] mt-4 text-center">⟵ Back ⟶</div>
                        </div>

                        <div x-show="!allCols.length" class="py-16 text-gray-400 text-center">
                            <i class="fas fa-chair text-4xl mb-3 block text-gray-200"></i>
                            <p>No seats available for this trip</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Booking Sidebar --}}
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 lg:p-7 sticky top-28">
                    <h2 class="text-xl font-bold text-gray-900 mb-5 flex items-center gap-2.5">
                        <i class="fas fa-shopping-cart text-brand-500"></i> Booking
                    </h2>

                    <div x-show="!selectedSeats.length" class="text-center py-8 text-gray-400">
                        <i class="fas fa-hand-pointer text-4xl mb-3 block text-gray-200"></i>
                        <p class="text-sm">Click on available seats<br>to select them</p>
                    </div>

                    <div x-show="selectedSeats.length">
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Selected Seats</p>
                        <div class="flex flex-wrap gap-1.5 mb-4">
                            <template x-for="s in selectedSeats" :key="s.id">
                                <span class="inline-flex items-center gap-1.5 bg-brand-50 text-brand-700 px-3 py-1.5 rounded-lg text-xs font-bold font-mono border border-brand-200">
                                    <span x-text="s.seat_number"></span>
                                    <button @click="toggleSeat(s)" class="text-brand-400 hover:text-red-500 transition">&times;</button>
                                </span>
                            </template>
                        </div>

                        <div class="border-t border-gray-100 pt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between"><span class="text-gray-500">Number of Seats</span><span class="font-bold text-gray-800" x-text="selectedSeats.length"></span></div>
                            <div class="flex justify-between"><span class="text-gray-500">Fare per Seat</span><span class="font-medium" x-text="'৳ ' + farePerSeat"></span></div>
                            <div class="flex justify-between border-t border-gray-100 pt-3 text-lg"><span class="font-bold text-gray-900">Total</span><span class="font-bold text-brand-500" x-text="'৳ ' + totalFare"></span></div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <form @submit.prevent="submitBooking" x-show="selectedSeats.length" class="mt-6 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name *</label>
                            <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50" placeholder="Your full name">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Phone Number *</label>
                            <input type="text" x-model="form.phone" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50" placeholder="01XXXXXXXXX">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Address</label>
                            <input type="email" x-model="form.email" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50" placeholder="email@example.com">
                        </div>

                        <template x-for="(p, i) in form.passengers" :key="i">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">
                                    Passenger <span x-text="i+1"></span> <span class="text-brand-500 font-mono text-[10px]" x-text="'(' + (selectedSeats[i]?.seat_number || '') + ')'"></span>
                                </label>
                                <input type="text" x-model="p.name" required placeholder="Passenger full name" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 bg-gray-50">
                            </div>
                        </template>

                        <button type="submit" :disabled="submitting"
                                class="w-full bg-brand-500 hover:bg-brand-600 text-white py-3.5 rounded-xl font-bold text-sm transition-all shadow-lg shadow-brand-500/25 hover:shadow-xl hover:shadow-brand-500/30 disabled:opacity-50 disabled:cursor-not-allowed mt-2">
                            <i class="fas" :class="submitting ? 'fa-spinner fa-spin' : 'fa-check-circle'"></i>
                            <span x-text="submitting ? 'Processing...' : 'Confirm Booking'"></span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<style>
.seat-vertical { line-height: 1.1; }
.seat-vertical svg { display: block; margin: 0 auto; }
</style>
<script>
function checkoutData() {
    return {
        trip: null, allSeats: [], takenSeatIds: new Set(),
        selectedSeats: [], activeDeck: 'lower',
        form: { name: '', phone: '', email: '', passengers: [] },
        submitting: false,

        currencySymbol: '৳',

        init(trip, user, currency) {
            this.trip = trip;
            if (currency) this.currencySymbol = currency;
            this.allSeats = trip?.bus?.seats || [];
            if (trip?.booking_seats) {
                this.takenSeatIds = new Set(trip.booking_seats.map(bs => bs.seat_id));
            }
            const decks = [...new Set(this.allSeats.map(s => s.deck || 'lower'))];
            if (decks.length) this.activeDeck = decks[0];
            if (user) {
                this.form.name = user.name || '';
                this.form.phone = user.phone || '';
                this.form.email = user.email || '';
            }
        },

        get seatRows() {
            if (!this.allSeats.length) return [];
            const rows = new Set();
            this.allSeats.filter(s => (s.deck || 'lower') === this.activeDeck).forEach(s => rows.add(parseInt(s.row_number)));
            return Array.from(rows).sort((a,b) => a-b);
        },
        get allCols() {
            if (!this.allSeats.length) return [];
            const cols = new Set();
            this.allSeats.filter(s => (s.deck || 'lower') === this.activeDeck).forEach(s => cols.add(parseInt(s.column_number)));
            return Array.from(cols).sort((a,b) => a-b);
        },
        get leftCols() {
            const c = this.allCols;
            return c.slice(0, Math.ceil(c.length / 2));
        },
        get rightCols() {
            const c = this.allCols;
            return c.slice(Math.ceil(c.length / 2));
        },
        get totalDecks() {
            if (!this.allSeats.length) return 1;
            return new Set(this.allSeats.map(s => s.deck || 'lower')).size;
        },
        get farePerSeat() { return this.currencySymbol + ' ' + (parseFloat(this.trip?.fare_amount) || 0).toLocaleString('en-BD', { minimumFractionDigits: 0 }); },
        get totalFare() { return this.currencySymbol + ' ' + (this.selectedSeats.length * (parseFloat(this.trip?.fare_amount) || 0)).toLocaleString('en-BD', { minimumFractionDigits: 0 }); },

        getSeatsForPosition(row, col, deck) {
            return this.allSeats.filter(s =>
                parseInt(s.row_number) === parseInt(row) &&
                parseInt(s.column_number) === parseInt(col) &&
                (s.deck || 'lower') === deck
            );
        },
        isBooked(s) { return this.takenSeatIds.has(s.id); },
        isSelected(s) { return this.selectedSeats.find(ss => ss.id === s.id); },
        seatClass(s) {
            if (this.isBooked(s)) return 'bg-red-100 border-red-300 text-red-500 cursor-not-allowed opacity-60';
            if (this.isSelected(s)) return 'bg-brand-500 border-brand-600 text-white shadow-md scale-105';
            if (s.seat_type === 'vip') return 'bg-amber-100 border-amber-300 text-amber-700 hover:bg-amber-200 cursor-pointer';
            if (s.seat_type === 'female' || s.seat_type === 'female_reserved') return 'bg-pink-100 border-pink-300 text-pink-600 hover:bg-pink-200 cursor-pointer';
            if (s.seat_type === 'disabled' || s.seat_type === 'disabled_reserved') return 'bg-purple-100 border-purple-300 text-purple-700 hover:bg-purple-200 cursor-pointer';
            return 'bg-green-50 border-green-300 text-green-700 hover:bg-green-100 cursor-pointer';
        },
        toggleSeat(s) {
            if (this.isBooked(s)) return;
            const idx = this.selectedSeats.findIndex(ss => ss.id === s.id);
            if (idx !== -1) { this.selectedSeats.splice(idx, 1); this.form.passengers.splice(idx, 1); }
            else { this.selectedSeats.push(s); this.form.passengers.push({ name: '' }); }
        },

        async submitBooking() {
            if (!this.form.name || !this.form.phone) { alert('Please enter your name and phone number'); return; }
            if (this.form.passengers.find(p => !p.name)) { alert('Please enter all passenger names'); return; }
            this.submitting = true;
            const seatPrice = parseFloat(this.trip.fare_amount) || 0;
            const d = await apiFetch('/bookings', { method: 'POST', body: JSON.stringify({
                trip_id: this.trip.id, booking_type: 'online',
                contact_name: this.form.name, contact_phone: this.form.phone, contact_email: this.form.email || null,
                seats: this.selectedSeats.map(s => ({ seat_id: s.id, price: seatPrice })),
                passengers: this.form.passengers.map((p, i) => ({ name: p.name, seat_id: this.selectedSeats[i]?.id || null }))
            })});
            this.submitting = false;
            if (d?.success) { window.location.href = '/booking/' + d.data.id + '/confirmation'; }
            else { alert(d?.errors ? Object.values(d.errors).flat()[0] : (d?.message || 'Booking failed')); }
        }
    }
}
</script>
@endpush
@endsection
