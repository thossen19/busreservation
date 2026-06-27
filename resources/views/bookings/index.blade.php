@extends('layouts.app')
@section('content')
<div x-data="bookingsData()" x-init="init()">

    {{-- Tab Navigation --}}
    <div class="flex gap-1 mb-5 bg-white rounded-xl border border-gray-200 p-1 shadow-sm">
        <button @click="activeTab='book'; resetBookingFlow()" class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-all" :class="activeTab==='book' ? 'bg-[#37a000] text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50'">
            <i class="fas fa-search mr-1.5"></i>Book a Trip
        </button>
        <button @click="activeTab='list'" class="flex-1 py-2.5 px-4 rounded-lg text-sm font-medium transition-all" :class="activeTab==='list' ? 'bg-[#37a000] text-white shadow-sm' : 'text-gray-500 hover:bg-gray-50'">
            <i class="fas fa-list mr-1.5"></i>All Bookings
        </button>
    </div>

    {{-- ========== TAB: BOOK A TRIP ========== --}}
    <div x-show="activeTab === 'book'" x-cloak>

        {{-- Trip Search --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
            <div class="p-5">
                <h3 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-search text-[#37a000]"></i> Search Available Trips
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
                        <select x-model="searchForm.source_city_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                            <option value="">Select source city</option>
                            <template x-for="c in cities" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
                        <select x-model="searchForm.destination_city_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                            <option value="">Select destination city</option>
                            <template x-for="c in cities" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Date</label>
                        <input type="date" x-model="searchForm.date" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                    </div>
                    <div class="flex items-end">
                        <button @click="searchTrips()" :disabled="searching" class="w-full bg-[#37a000] text-white px-4 py-2.5 rounded-lg text-sm font-medium hover:bg-[#2d8500] transition shadow-sm flex items-center justify-center gap-2">
                            <i class="fas" :class="searching ? 'fa-spinner fa-spin' : 'fa-search'"></i>
                            <span x-text="searching ? 'Searching...' : 'Search Trips'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Search Results / Multi-step Booking Flow --}}
        <template x-if="!selectedTrip">
            {{-- Step 1: Trip Results --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-gray-800">
                        <span x-show="searchResults.length" x-text="searchResults.length + ' trip(s) found'"></span>
                        <span x-show="!searchResults.length && searched">No trips found</span>
                        <span x-show="!searched" class="text-gray-400 font-normal">Select source, destination and date to search</span>
                    </h3>
                    <div x-show="searchResults.length" class="text-xs text-gray-400">
                        <i class="fas fa-info-circle mr-1"></i>Click a trip to select seats
                    </div>
                </div>
                <div x-show="searchResults.length" class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead><tr class="border-b border-gray-100 bg-gray-50/80">
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500">Route</th>
                            <th class="text-left py-3 px-4 text-xs font-medium text-gray-500">Bus</th>
                            <th class="text-center py-3 px-4 text-xs font-medium text-gray-500">Departure</th>
                            <th class="text-center py-3 px-4 text-xs font-medium text-gray-500">Arrival</th>
                            <th class="text-right py-3 px-4 text-xs font-medium text-gray-500">Fare</th>
                            <th class="text-center py-3 px-4 text-xs font-medium text-gray-500">Seats</th>
                            <th class="text-right py-3 px-4 text-xs font-medium text-gray-500"></th>
                        </tr></thead>
                        <tbody class="divide-y divide-gray-50">
                            <template x-for="t in searchResults" :key="t.id">
                                <tr class="hover:bg-gray-50/50 transition cursor-pointer" @click="selectTrip(t)">
                                    <td class="py-3 px-4">
                                        <span class="font-medium text-gray-800" x-text="t.route?.source_city?.name + ' → ' + t.route?.destination_city?.name"></span>
                                    </td>
                                    <td class="py-3 px-4 text-gray-600" x-text="t.bus?.bus_number || t.bus?.registration_number || '—'"></td>
                                    <td class="py-3 px-4 text-center font-mono text-sm" x-text="formatTime(t.departure_time)"></td>
                                    <td class="py-3 px-4 text-center font-mono text-sm" x-text="formatTime(t.arrival_time)"></td>
                                    <td class="py-3 px-4 text-right font-semibold text-gray-800" x-text="formatCurrency(t.fare_amount)"></td>
                                    <td class="py-3 px-4 text-center">
                                        <span class="inline-flex items-center gap-1 text-xs font-medium" :class="t.available_seats > 5 ? 'text-green-600' : 'text-orange-600'">
                                            <i class="fas fa-chair" :class="t.available_seats > 5 ? 'text-green-400' : 'text-orange-400'"></i>
                                            <span x-text="t.available_seats"></span>
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <button @click.stop="selectTrip(t)" class="px-3 py-1.5 bg-[#37a000] text-white rounded-lg text-xs font-medium hover:bg-[#2d8500] transition shadow-sm">
                                            Select Seats
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div x-show="searched && !searchResults.length" class="py-12 text-center text-gray-400">
                    <i class="fas fa-bus text-4xl mb-3 block text-gray-200"></i>
                    <p class="font-medium">No trips found for this route and date</p>
                    <p class="text-sm mt-1">Try different cities or a different date</p>
                </div>
            </div>
        </template>

        {{-- Step 2: Seat Selection (visible when trip selected) --}}
        <template x-if="selectedTrip && !showBookingForm">
            <div>
                {{-- Trip Info Bar --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4 p-4 flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        <div class="w-10 h-10 bg-[#37a000]/10 rounded-lg flex items-center justify-center text-[#37a000]"><i class="fas fa-bus"></i></div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm" x-text="selectedTrip.route?.source_city?.name + ' → ' + selectedTrip.route?.destination_city?.name"></p>
                            <p class="text-xs text-gray-400" x-text="selectedTrip.date + ' | ' + formatTime(selectedTrip.departure_time) + ' - ' + formatTime(selectedTrip.arrival_time) + ' | ' + (selectedTrip.bus?.bus_number || '')"></p>
                        </div>
                    </div>
                    <div class="text-right text-sm">
                        <span class="text-gray-500">Fare:</span>
                        <span class="font-bold text-gray-800 ml-1" x-text="formatCurrency(selectedTrip.fare_amount)"></span>
                    </div>
                    <button @click="selectedTrip = null; selectedSeats = []; releaseHold()" class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-medium text-gray-500 hover:bg-gray-50 transition">Change Trip</button>
                </div>

                {{-- Seat Hold Timer --}}
                <div x-show="seatHold.active" class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4 flex items-center gap-3 shadow-sm">
                    <i class="fas fa-clock text-amber-600"></i>
                    <span class="text-sm text-amber-700 font-medium">Seats held for</span>
                    <span class="text-lg font-bold font-mono text-amber-800" x-text="holdTimerDisplay"></span>
                    <span class="text-xs text-amber-500">— Complete booking before timer expires</span>
                    <button @click="releaseHold()" class="ml-auto px-3 py-1 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition">Release Seats</button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    {{-- Seat Grid --}}
                    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-semibold text-gray-800 flex items-center gap-2">
                                <i class="fas fa-couch text-[#37a000]"></i> Select Seats
                            </h3>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="flex items-center gap-1"><span class="w-3.5 h-3.5 rounded bg-green-100 border border-green-300 inline-block"></span> Available</span>
                                <span class="flex items-center gap-1"><span class="w-3.5 h-3.5 rounded bg-red-100 border border-red-300 inline-block"></span> Booked</span>
                                <span class="flex items-center gap-1"><span class="w-3.5 h-3.5 rounded bg-blue-500 inline-block"></span> Selected</span>
                                <span class="flex items-center gap-1"><span class="w-3.5 h-3.5 rounded bg-yellow-100 border border-yellow-300 inline-block"></span> Held</span>
                            </div>
                        </div>

                        {{-- Bus Frame --}}
                        <div class="flex justify-center">
                            <div class="inline-block border-2 border-gray-300 rounded-2xl p-4 bg-gray-50/50" style="min-width:320px">
                                {{-- Driver --}}
                                <div class="flex items-center gap-2 mb-4 px-2">
                                    <div class="w-12 h-12 rounded-full bg-gray-200 border-2 border-gray-300 flex items-center justify-center text-gray-500"><i class="fas fa-steering-wheel text-sm"></i></div>
                                    <span class="text-xs text-gray-400 font-medium">DRIVER</span>
                                    <div class="ml-auto text-[10px] text-gray-400 font-mono border border-gray-200 px-2 py-0.5 rounded">FRONT</div>
                                </div>

                                {{-- Deck Toggle (for double decker) --}}
                                <template x-if="totalDecks > 1">
                                    <div class="flex gap-1 mb-3">
                                        <button @click="activeDeck=1" class="px-3 py-1 text-xs rounded-lg font-medium transition" :class="activeDeck===1 ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">Lower Deck</button>
                                        <button @click="activeDeck=2" class="px-3 py-1 text-xs rounded-lg font-medium transition" :class="activeDeck===2 ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">Upper Deck</button>
                                    </div>
                                </template>

                                {{-- Seats Grid --}}
                                <div class="space-y-1.5">
                                    <template x-for="row in seatRows" :key="row">
                                        <div class="flex items-center justify-center gap-1">
                                            <template x-for="col in seatCols" :key="col">
                                                <template x-for="s in getSeatsForPosition(row, col, activeDeck)" :key="s.id">
                                                    <button @click="toggleSeat(s)"
                                                            :disabled="isSeatBooked(s) || isSeatHeld(s)"
                                                            class="w-[52px] h-[42px] rounded-lg text-[10px] font-bold transition-all duration-150 flex items-center justify-center border-2"
                                                            :class="seatBtnClass(s)"
                                                            :title="s.seat_number + (s.seat_type ? ' ('+s.seat_type+')' : '')">
                                                        <span x-text="s.seat_number"></span>
                                                    </button>
                                                </template>
                                                {{-- Aisle gap after column 1 --}}
                                                <div x-show="col === 1" class="w-5"></div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Selection Summary --}}
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
                        <h3 class="text-sm font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fas fa-shopping-cart text-[#37a000]"></i> Selection
                        </h3>
                        <div x-show="!selectedSeats.length" class="text-center py-8 text-gray-400">
                            <i class="fas fa-hand-pointer text-3xl mb-2 block text-gray-200"></i>
                            <p class="text-sm">Click on available seats<br>to select them</p>
                        </div>
                        <template x-if="selectedSeats.length">
                            <div>
                                <div class="space-y-1.5 mb-4">
                                    <template x-for="s in selectedSeats" :key="s.id">
                                        <div class="flex items-center gap-2 bg-blue-50 rounded-lg px-3 py-2 text-sm">
                                            <i class="fas fa-chair text-blue-500 text-xs"></i>
                                            <span class="font-mono font-bold text-blue-700" x-text="s.seat_number"></span>
                                            <span class="text-blue-400 text-xs uppercase" x-show="s.seat_type" x-text="s.seat_type"></span>
                                            <button @click="toggleSeat(s)" class="ml-auto text-red-400 hover:text-red-600"><i class="fas fa-times"></i></button>
                                        </div>
                                    </template>
                                </div>
                                <div class="border-t border-gray-100 pt-3 space-y-2 text-sm">
                                    <div class="flex justify-between"><span class="text-gray-500">Seats</span><span class="font-medium" x-text="selectedSeats.length"></span></div>
                                    <div class="flex justify-between"><span class="text-gray-500">Fare per seat</span><span class="font-medium" x-text="formatCurrency(selectedTrip.fare_amount)"></span></div>
                                    <div class="flex justify-between text-base font-bold"><span>Total</span><span class="text-[#37a000]" x-text="formatCurrency(selectedSeats.length * parseFloat(selectedTrip.fare_amount || 0))"></span></div>
                                </div>
                                <button @click="proceedToBooking()" :disabled="!selectedSeats.length" class="w-full mt-4 bg-[#37a000] text-white py-2.5 rounded-lg text-sm font-medium hover:bg-[#2d8500] transition shadow-sm">
                                    Continue <i class="fas fa-arrow-right ml-1"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>

        {{-- Step 3: Booking Form --}}
        <template x-if="selectedTrip && showBookingForm">
            <div>
                {{-- Trip Info Bar --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4 p-4 flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center text-blue-600"><i class="fas fa-bus"></i></div>
                        <div>
                            <p class="font-semibold text-gray-800 text-sm" x-text="selectedTrip.route?.source_city?.name + ' → ' + selectedTrip.route?.destination_city?.name"></p>
                            <p class="text-xs text-gray-400" x-text="selectedTrip.date + ' | ' + formatTime(selectedTrip.departure_time) + ' - ' + formatTime(selectedTrip.arrival_time)"></p>
                        </div>
                    </div>
                    <div class="flex gap-3 text-sm">
                        <span class="text-gray-500">Seats:</span>
                        <span class="font-medium text-blue-700" x-text="selectedSeats.map(s=>s.seat_number).join(', ')"></span>
                    </div>
                    <div class="ml-auto text-right">
                        <button @click="showBookingForm = false" class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-medium text-gray-500 hover:bg-gray-50 transition">Back to Seats</button>
                    </div>
                </div>

                {{-- Seat Hold Timer --}}
                <div x-show="seatHold.active" class="bg-amber-50 border border-amber-200 rounded-xl p-3 mb-4 flex items-center gap-3">
                    <i class="fas fa-clock text-amber-600"></i>
                    <span class="text-sm text-amber-700 font-medium">Seats held for</span>
                    <span class="text-lg font-bold font-mono text-amber-800" x-text="holdTimerDisplay"></span>
                </div>

                <form @submit.prevent="confirmBooking" class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 space-y-5">
                    {{-- Booking Type --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Booking Type</label>
                        <div class="flex gap-3">
                            <label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border-2 cursor-pointer transition text-sm font-medium"
                                   :class="bookingForm.booking_type==='online' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 hover:border-gray-300 text-gray-600'">
                                <input type="radio" value="online" x-model="bookingForm.booking_type" class="sr-only">
                                <i class="fas fa-globe"></i> Online
                            </label>
                            <label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border-2 cursor-pointer transition text-sm font-medium"
                                   :class="bookingForm.booking_type==='counter' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 hover:border-gray-300 text-gray-600'">
                                <input type="radio" value="counter" x-model="bookingForm.booking_type" class="sr-only">
                                <i class="fas fa-store"></i> Counter
                            </label>
                            <label class="flex items-center gap-2 px-4 py-2.5 rounded-lg border-2 cursor-pointer transition text-sm font-medium"
                                   :class="bookingForm.booking_type==='agent' ? 'border-blue-500 bg-blue-50 text-blue-700' : 'border-gray-200 hover:border-gray-300 text-gray-600'">
                                <input type="radio" value="agent" x-model="bookingForm.booking_type" class="sr-only">
                                <i class="fas fa-user-tie"></i> Agent
                            </label>
                        </div>
                    </div>

                    {{-- Contact Info --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Name *</label>
                            <input type="text" x-model="bookingForm.contact_name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone *</label>
                            <input type="text" x-model="bookingForm.contact_phone" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input type="email" x-model="bookingForm.contact_email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    {{-- Passengers (one per selected seat) --}}
                    <div>
                        <h4 class="text-sm font-semibold text-gray-800 mb-3 flex items-center gap-2">
                            <i class="fas fa-users text-blue-600"></i> Passenger Details
                            <span class="text-xs text-gray-400 font-normal">(one per selected seat)</span>
                        </h4>
                        <div class="space-y-2">
                            <template x-for="(p, i) in bookingForm.passengers" :key="i">
                                <div class="flex flex-wrap items-center gap-2 bg-gray-50 rounded-lg p-3">
                                    <span class="text-xs font-mono font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded min-w-[40px] text-center" x-text="p.seat_number"></span>
                                    <input type="text" x-model="p.name" placeholder="Full name *" required class="flex-1 min-w-[120px] border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                    <input type="text" x-model="p.phone" placeholder="Phone" class="w-[130px] border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                    <select x-model="p.gender" class="w-[100px] border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                        <option value="">Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <input type="number" x-model="p.age" placeholder="Age" min="0" max="150" class="w-[70px] border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <button type="button" @click="showBookingForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Back</button>
                        <button type="submit" :disabled="submitting" class="px-6 py-2.5 bg-[#37a000] text-white rounded-lg text-sm font-medium hover:bg-[#2d8500] transition shadow-sm flex items-center gap-2">
                            <i class="fas" :class="submitting ? 'fa-spinner fa-spin' : 'fa-check'"></i>
                            <span x-text="submitting ? 'Creating Booking...' : 'Confirm Booking'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </template>
    </div>

    {{-- ========== TAB: ALL BOOKINGS ========== --}}
    <div x-show="activeTab === 'list'" x-cloak>
        {{-- Filters --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
            <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                <div class="flex gap-3 flex-wrap items-center">
                    <div class="relative flex-1 min-w-[140px] max-w-[180px]">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="text" x-model="filters.booking_number" @input.debounce="loadBookings()" placeholder="Booking #" class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <div class="relative flex-1 min-w-[140px] max-w-[180px]">
                        <i class="fas fa-user absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="text" x-model="filters.name" @input.debounce="loadBookings()" placeholder="Name" class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <div class="relative flex-1 min-w-[140px] max-w-[180px]">
                        <i class="fas fa-phone absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="text" x-model="filters.mobile" @input.debounce="loadBookings()" placeholder="Mobile" class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                    </div>
                    <select x-model="filters.status" @change="loadBookings()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="completed">Completed</option>
                    </select>
                    <select x-model="filters.booking_type" @change="loadBookings()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                        <option value="">All Types</option>
                        <option value="online">Online</option>
                        <option value="counter">Counter</option>
                        <option value="agent">Agent</option>
                    </select>
                    <input type="date" x-model="filters.date" @change="loadBookings()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                    <button @click="activeTab='book'; resetBookingFlow()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 transition ml-auto shadow-sm">
                        <i class="fas fa-plus"></i> New Booking
                    </button>
                </div>
            </div>
        </div>

        {{-- Bookings Table --}}
        <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100 bg-gray-50/80">
                            <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Booking #</th>
                            <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                            <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Trip</th>
                            <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                            <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="b in bookings" :key="b.id">
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 px-4 font-mono text-xs font-medium text-gray-900" x-text="b.booking_number"></td>
                                <td class="py-3.5 px-4">
                                    <span class="text-gray-800 font-medium" x-text="b.contact_name"></span>
                                    <div class="text-xs text-gray-400" x-text="b.contact_phone"></div>
                                </td>
                                <td class="py-3.5 px-4 text-gray-600 text-xs" x-text="(b.trip?.route?.source_city?.name || '') + ' → ' + (b.trip?.route?.destination_city?.name || '')"></td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full capitalize" :class="{'bg-blue-50 text-blue-700': b.booking_type==='online','bg-purple-50 text-purple-700': b.booking_type==='counter','bg-orange-50 text-orange-700': b.booking_type==='agent'}" x-text="b.booking_type || 'online'"></span>
                                </td>
                                <td class="py-3.5 px-4 text-right font-medium" x-text="formatCurrency(b.net_amount)"></td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5" :class="{'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': b.status==='pending', 'bg-green-50 text-green-700 ring-1 ring-green-600/20': b.status==='confirmed', 'bg-red-50 text-red-700 ring-1 ring-red-600/20': b.status==='cancelled', 'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20': b.status==='completed'}">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-yellow-500': b.status==='pending', 'bg-green-500': b.status==='confirmed', 'bg-red-500': b.status==='cancelled', 'bg-blue-500': b.status==='completed'}"></span>
                                        <span x-text="b.status"></span>
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span :class="b.payment_status==='paid' ? 'text-green-600 bg-green-50 px-2 py-0.5 rounded-full text-xs font-medium' : 'text-red-600 bg-red-50 px-2 py-0.5 rounded-full text-xs font-medium'" x-text="b.payment_status"></span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="flex items-center justify-end gap-1">
                                        <button @click="viewBooking(b)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="View"><i class="fas fa-eye"></i></button>
                                        <button @click="openEditModal(b)" class="p-2 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button @click="generateTickets(b)" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Generate Ticket"><i class="fas fa-ticket-alt"></i></button>
                                        <a :href="'/print/booking/' + b.id" target="_blank" class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg transition" title="Print"><i class="fas fa-print"></i></a>
                                        <button @click="openPayModal(b)" x-show="b.payment_status !== 'paid' && b.status !== 'cancelled'" class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Pay"><i class="fas fa-credit-card"></i></button>
                                        <button @click="cancelBooking(b.id)" x-show="b.status==='pending'||b.status==='confirmed'" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Cancel"><i class="fas fa-times"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="!bookings.length">
                            <td colspan="8" class="py-16 text-center text-gray-400">
                                <i class="fas fa-ticket-alt text-4xl mb-3 block text-gray-300"></i>
                                <p class="font-medium">No bookings found</p>
                                <p class="text-sm mt-1">Create a new booking to get started</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ========== MODALS ========== --}}

    {{-- View Booking Modal --}}
    <div x-show="showView" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showView = false">
        <div x-show="showView" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-info-circle text-blue-600"></i> Booking Details</h3>
                <button @click="showView = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <div class="p-6" x-show="selectedBooking">
                <div class="grid grid-cols-2 gap-5 bg-gray-50 rounded-xl p-5 text-sm mb-6">
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Booking #</span><span class="font-medium font-mono text-gray-900" x-text="selectedBooking.booking_number"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Type</span><span class="font-medium capitalize" x-text="selectedBooking.booking_type || 'online'"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Status</span><span class="font-medium text-gray-900 capitalize" x-text="selectedBooking.status"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Payment</span><span class="font-medium capitalize" x-text="selectedBooking.payment_status"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Customer</span><span class="font-medium text-gray-900" x-text="selectedBooking.contact_name"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Phone</span><span class="font-medium text-gray-900" x-text="selectedBooking.contact_phone"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Amount</span><span class="font-medium text-gray-900" x-text="formatCurrency(selectedBooking.net_amount)"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Date</span><span class="font-medium text-gray-900" x-text="selectedBooking.booking_date"></span></div>
                </div>
                <h4 class="font-semibold text-sm text-gray-900 mb-3 flex items-center gap-2"><i class="fas fa-users text-blue-600"></i> Passengers</h4>
                <table class="w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                    <thead><tr class="bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider"><th class="text-left py-2.5 px-3">Seat</th><th class="text-left py-2.5 px-3">Name</th><th class="text-left py-2.5 px-3">Phone</th><th class="text-left py-2.5 px-3">Gender</th><th class="text-left py-2.5 px-3">Age</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-for="p in (selectedBooking.passengers || [])" :key="p.id">
                            <tr class="hover:bg-gray-50">
                                <td class="py-2.5 px-3 font-mono text-xs font-bold text-blue-600" x-text="p.seat?.seat_number || '-'"></td>
                                <td class="py-2.5 px-3" x-text="p.name"></td>
                                <td class="py-2.5 px-3" x-text="p.phone || '-'"></td>
                                <td class="py-2.5 px-3 capitalize" x-text="p.gender || '-'"></td>
                                <td class="py-2.5 px-3" x-text="p.age || '-'"></td>
                            </tr>
                        </template>
                        <tr x-show="!(selectedBooking.passengers || []).length"><td colspan="5" class="py-6 text-center text-gray-400 text-xs">No passengers</td></tr>
                    </tbody>
                </table>
                <div class="flex justify-end mt-6">
                    <button @click="showView = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Modal --}}
    <div x-show="showPayModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showPayModal = false">
        <div x-show="showPayModal" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-credit-card text-emerald-600"></i> Record Payment</h3>
                <button @click="showPayModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <form @submit.prevent="submitPayment" class="p-6 space-y-4">
                <template x-if="payBooking">
                    <div class="bg-gray-50 rounded-lg p-4 text-sm space-y-2">
                        <div class="flex justify-between"><span class="text-gray-500">Booking</span><span class="font-medium font-mono" x-text="payBooking.booking_number"></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Customer</span><span class="font-medium" x-text="payBooking.contact_name"></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Amount Due</span><span class="font-medium text-emerald-700" x-text="formatCurrency(payBooking.net_amount)"></span></div>
                        <div class="flex justify-between"><span class="text-gray-500">Status</span><span class="font-medium capitalize" x-text="payBooking.payment_status"></span></div>
                    </div>
                </template>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Method *</label>
                    <select x-model="payForm.method" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500">
                        <option value="">Select method</option>
                        <option value="cash">Cash</option>
                        <option value="bkash">bKash</option>
                        <option value="nagad">Nagad</option>
                        <option value="rocket">Rocket</option>
                        <option value="sslcommerz">SSLCommerz</option>
                        <option value="stripe">Stripe</option>
                        <option value="paypal">PayPal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Amount *</label>
                    <input type="number" step="0.01" min="0" x-model="payForm.amount" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showPayModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition shadow-sm" :disabled="paying">
                        <i class="fas fa-credit-card mr-1"></i>
                        <span x-text="paying ? 'Processing...' : 'Confirm Payment'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div x-show="showEditModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showEditModal = false">
        <div x-show="showEditModal" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-edit text-amber-600"></i> Edit Booking</h3>
                <button @click="showEditModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveEdit" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Name *</label>
                    <input type="text" x-model="editForm.contact_name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone *</label>
                        <input type="text" x-model="editForm.contact_phone" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" x-model="editForm.contact_email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select x-model="editForm.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment</label>
                        <select x-model="editForm.payment_status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="unpaid">Unpaid</option>
                            <option value="paid">Paid</option>
                            <option value="refunded">Refunded</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showEditModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-amber-600 text-white rounded-lg text-sm font-medium hover:bg-amber-700 transition shadow-sm">Update Booking</button>
                </div>
            </form>
        </div>
    </div>

    {{-- New Booking Quick Modal (fallback from "New Booking" button) --}}
    <div x-show="showQuickForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showQuickForm = false">
        <div x-show="showQuickForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-plus-circle text-blue-600"></i> Quick Booking</h3>
                <button @click="showQuickForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="submitQuickBooking" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Trip *</label>
                    <select x-model="quickForm.trip_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Trip</option>
                        <template x-for="t in availableTrips" :key="t.id">
                            <option :value="t.id" x-text="(t.route?.source_city?.name || '') + ' → ' + (t.route?.destination_city?.name || '') + ' (' + t.date + ' ' + formatTime(t.departure_time) + ')'"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Contact Name *</label>
                    <input type="text" x-model="quickForm.contact_name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone *</label>
                        <input type="text" x-model="quickForm.contact_phone" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" x-model="quickForm.contact_email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Passenger Names</label>
                    <input type="text" x-model="quickForm.passenger_names" placeholder="Comma-separated names" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-400 mt-1">Separate multiple names with commas. Each passenger gets the first available seat.</p>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showQuickForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm">Create Booking</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function bookingsData() {
    return {
        // Tab
        activeTab: 'book',

        // ====== Search ======
        cities: [],
        searchForm: { source_city_id: '', destination_city_id: '', date: '' },
        searching: false,
        searched: false,
        searchResults: [],

        // ====== Seat Selection ======
        selectedTrip: null,
        selectedSeats: [],
        allSeats: [],
        takenSeatIds: new Set(),
        heldSeatIds: new Set(),
        activeDeck: 1,
        seatHold: { active: false, expires_at: null, timer: 0, session_id: '' },
        holdTimerInterval: null,

        // ====== Booking Form ======
        showBookingForm: false,
        bookingForm: {
            contact_name: '', contact_phone: '', contact_email: '',
            booking_type: 'online',
            passengers: []
        },
        submitting: false,

        // ====== Bookings List ======
        bookings: [],
        filters: { booking_number: '', name: '', mobile: '', status: '', booking_type: '', date: '' },

        // ====== Modals ======
        showView: false, selectedBooking: null,
        showPayModal: false, payBooking: null, paying: false,
        payForm: { method: '', amount: 0 },
        showEditModal: false, editForm: { id: null, contact_name: '', contact_phone: '', contact_email: '', status: 'pending', payment_status: 'unpaid' },
        showQuickForm: false,
        quickForm: { trip_id: '', contact_name: '', contact_phone: '', contact_email: '', passenger_names: '' },
        availableTrips: [],

        async init() {
            await Promise.all([this.loadCities(), this.loadBookings(), this.loadTrips()]);
            this.searchForm.date = new Date().toISOString().split('T')[0];
        },

        // ====== Cities ======
        async loadCities() {
            const d = await apiFetch('/cities');
            this.cities = d?.data || [];
        },
        async loadTrips() {
            const d = await apiFetch('/trips?per_page=50');
            this.availableTrips = d?.data || [];
        },

        // ====== Trip Search ======
        async searchTrips() {
            if (!this.searchForm.source_city_id || !this.searchForm.destination_city_id) {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Please select source and destination', type: 'warning' } }));
                return;
            }
            this.searching = true;
            this.searched = true;
            let url = '/trips/search?source_city_id=' + this.searchForm.source_city_id + '&destination_city_id=' + this.searchForm.destination_city_id;
            if (this.searchForm.date) url += '&date=' + this.searchForm.date;
            const d = await apiFetch(url);
            this.searchResults = d?.data || [];
            this.searching = false;
            if (!this.searchResults.length) {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'No trips found', type: 'info' } }));
            }
        },

        // ====== Trip / Seat Selection ======
        async selectTrip(trip) {
            this.selectedTrip = null;
            this.selectedSeats = [];
            this.showBookingForm = false;
            this.releaseHold();

            const d = await apiFetch('/trips/' + trip.id);
            if (!d?.success || !d.data) return;
            this.selectedTrip = d.data;
            this.allSeats = d.data.bus?.seats || [];
            this.activeDeck = 1;

            const taken = new Set();
            if (d.data.booking_seats) {
                d.data.booking_seats.forEach(bs => taken.add(bs.seat_id));
            }
            this.takenSeatIds = taken;
            this.heldSeatIds = new Set();

            // Also check held seats
            if (this.allSeats.length) {
                const check = await apiFetch('/seats/check', { method: 'POST', body: JSON.stringify({
                    trip_id: trip.id,
                    seat_ids: this.allSeats.map(s => s.id)
                })});
                if (check?.success && check.data.held) {
                    check.data.held.forEach(id => this.heldSeatIds.add(id));
                }
            }
        },

        getSeatsForPosition(row, col, deck) {
            return this.allSeats.filter(s =>
                parseInt(s.row_number) === parseInt(row) &&
                parseInt(s.column_number) === parseInt(col) &&
                (parseInt(s.deck || 1) === parseInt(deck))
            );
        },

        get seatRows() {
            if (!this.allSeats.length) return [];
            const rows = new Set();
            this.allSeats.filter(s => parseInt(s.deck || 1) === this.activeDeck).forEach(s => rows.add(parseInt(s.row_number)));
            return Array.from(rows).sort((a,b) => a-b);
        },

        get seatCols() {
            if (!this.allSeats.length) return [];
            const cols = new Set();
            this.allSeats.filter(s => parseInt(s.deck || 1) === this.activeDeck).forEach(s => cols.add(parseInt(s.column_number)));
            return Array.from(cols).sort((a,b) => a-b);
        },

        get totalDecks() {
            if (!this.allSeats.length) return 1;
            return new Set(this.allSeats.map(s => parseInt(s.deck || 1))).size;
        },

        isSeatBooked(s) { return this.takenSeatIds.has(s.id); },
        isSeatHeld(s) { return this.heldSeatIds.has(s.id) && !this.selectedSeats.find(ss => ss.id === s.id); },
        isSeatSelected(s) { return this.selectedSeats.find(ss => ss.id === s.id); },

        seatBtnClass(s) {
            if (this.isSeatBooked(s)) return 'bg-red-100 border-red-300 text-red-500 cursor-not-allowed opacity-60';
            if (this.isSeatSelected(s)) return 'bg-blue-500 border-blue-600 text-white shadow-md scale-105';
            if (this.isSeatHeld(s)) return 'bg-yellow-100 border-yellow-300 text-yellow-600 cursor-not-allowed opacity-60';
            if (s.seat_type === 'vip') return 'bg-amber-100 border-amber-300 text-amber-700 hover:bg-amber-200';
            if (s.seat_type === 'female' || s.seat_type === 'female_reserved') return 'bg-pink-100 border-pink-300 text-pink-600 hover:bg-pink-200';
            return 'bg-green-50 border-green-300 text-green-700 hover:bg-green-100';
        },

        toggleSeat(s) {
            if (this.isSeatBooked(s) || this.isSeatHeld(s)) return;
            const idx = this.selectedSeats.findIndex(ss => ss.id === s.id);
            if (idx !== -1) {
                this.selectedSeats.splice(idx, 1);
            } else {
                this.selectedSeats.push(s);
            }
        },

        // ====== Seat Hold ======
        async holdSeats() {
            if (!this.selectedSeats.length) return;
            this.releaseHold();
            const d = await apiFetch('/seats/hold', { method: 'POST', body: JSON.stringify({
                trip_id: this.selectedTrip.id,
                seat_ids: this.selectedSeats.map(s => s.id)
            })});
            if (!d?.success) {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: this.formatApiError(d) || 'Failed to hold seats', type: 'error' } }));
                return false;
            }
            this.seatHold.active = true;
            this.seatHold.expires_at = d.data.expires_at;
            this.seatHold.session_id = d.data.session_id;
            this.seatHold.timer = d.data.expires_in_seconds;
            this.startHoldTimer();
            return true;
        },

        startHoldTimer() {
            if (this.holdTimerInterval) clearInterval(this.holdTimerInterval);
            this.holdTimerInterval = setInterval(() => {
                if (this.seatHold.timer > 0) {
                    this.seatHold.timer--;
                } else {
                    clearInterval(this.holdTimerInterval);
                    this.holdTimerInterval = null;
                    this.seatHold.active = false;
                    this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Seat hold expired. Please select seats again.', type: 'warning' } }));
                }
            }, 1000);
        },

        get holdTimerDisplay() {
            if (!this.seatHold.active) return '';
            const m = Math.floor(this.seatHold.timer / 60);
            const s = this.seatHold.timer % 60;
            return String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
        },

        async releaseHold() {
            if (this.holdTimerInterval) { clearInterval(this.holdTimerInterval); this.holdTimerInterval = null; }
            if (this.seatHold.active && this.selectedTrip && this.selectedSeats.length) {
                await apiFetch('/seats/release', { method: 'POST', body: JSON.stringify({
                    trip_id: this.selectedTrip.id,
                    seat_ids: this.selectedSeats.map(s => s.id),
                    session_id: this.seatHold.session_id
                })});
            }
            this.seatHold = { active: false, expires_at: null, timer: 0, session_id: '' };
        },

        // ====== Booking Flow ======
        async proceedToBooking() {
            if (!this.selectedSeats.length) return;
            this.bookingForm.passengers = this.selectedSeats.map(s => ({
                seat_id: s.id,
                seat_number: s.seat_number,
                name: '',
                phone: '',
                gender: '',
                age: ''
            }));
            const held = await this.holdSeats();
            if (held) {
                this.showBookingForm = true;
            }
        },

        async confirmBooking() {
            if (!this.bookingForm.contact_name || !this.bookingForm.contact_phone) {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Please fill contact name and phone', type: 'warning' } }));
                return;
            }
            const emptyPassenger = this.bookingForm.passengers.find(p => !p.name);
            if (emptyPassenger) {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Please fill all passenger names', type: 'warning' } }));
                return;
            }
            this.submitting = true;
            const seatPrice = parseFloat(this.selectedTrip.fare_amount) || 0;
            const d = await apiFetch('/bookings', { method: 'POST', body: JSON.stringify({
                trip_id: this.selectedTrip.id,
                booking_type: this.bookingForm.booking_type,
                contact_name: this.bookingForm.contact_name,
                contact_phone: this.bookingForm.contact_phone,
                contact_email: this.bookingForm.contact_email || null,
                session_id: this.seatHold.session_id || null,
                seats: this.selectedSeats.map(s => ({ seat_id: s.id, price: seatPrice })),
                passengers: this.bookingForm.passengers.map(p => ({
                    name: p.name,
                    phone: p.phone || null,
                    gender: p.gender || null,
                    age: p.age ? parseInt(p.age) : null
                }))
            })});
            this.submitting = false;
            if (d?.success) {
                if (this.holdTimerInterval) { clearInterval(this.holdTimerInterval); this.holdTimerInterval = null; }
                this.seatHold.active = false;
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Booking created successfully!', type: 'success' } }));
                this.resetBookingFlow();
                await this.loadBookings();
                this.activeTab = 'list';
            } else {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: this.formatApiError(d) || 'Error creating booking', type: 'error' } }));
            }
        },

        resetBookingFlow() {
            this.selectedTrip = null;
            this.selectedSeats = [];
            this.allSeats = [];
            this.takenSeatIds = new Set();
            this.heldSeatIds = new Set();
            this.showBookingForm = false;
            this.searchResults = [];
            this.searched = false;
            this.searchForm = { source_city_id: '', destination_city_id: '', date: new Date().toISOString().split('T')[0] };
            this.bookingForm = { contact_name: '', contact_phone: '', contact_email: '', booking_type: 'online', passengers: [] };
            if (this.holdTimerInterval) { clearInterval(this.holdTimerInterval); this.holdTimerInterval = null; }
            this.seatHold = { active: false, expires_at: null, timer: 0, session_id: '' };
        },

        // ====== Bookings List ======
        async loadBookings() {
            let url = '/bookings?per_page=50';
            const f = this.filters;
            if (f.booking_number) url += '&booking_number=' + encodeURIComponent(f.booking_number);
            if (f.name) url += '&name=' + encodeURIComponent(f.name);
            if (f.mobile) url += '&mobile=' + encodeURIComponent(f.mobile);
            if (f.status) url += '&status=' + f.status;
            if (f.booking_type) url += '&booking_type=' + f.booking_type;
            if (f.date) url += '&date=' + f.date;
            const d = await apiFetch(url);
            this.bookings = d?.data || [];
        },

        viewBooking(b) { this.selectedBooking = b; this.showView = true; },

        openEditModal(b) {
            this.editForm = {
                id: b.id,
                contact_name: b.contact_name,
                contact_phone: b.contact_phone,
                contact_email: b.contact_email || '',
                status: b.status,
                payment_status: b.payment_status
            };
            this.showEditModal = true;
        },

        async saveEdit() {
            const d = await apiFetch('/bookings/' + this.editForm.id, { method: 'PUT', body: JSON.stringify({
                contact_name: this.editForm.contact_name,
                contact_phone: this.editForm.contact_phone,
                contact_email: this.editForm.contact_email || null,
                status: this.editForm.status,
                payment_status: this.editForm.payment_status,
            })});
            if (d?.success) { this.showEditModal = false; await this.loadBookings(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Error', type: 'error' } }));
        },

        async generateTickets(b) {
            if (!confirm('Generate tickets for all passengers in booking ' + b.booking_number + '?')) return;
            const d = await apiFetch('/bookings/' + b.id + '/generate-tickets', { method: 'POST' });
            if (d?.success) { await this.loadBookings(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Error', type: 'error' } }));
        },

        async cancelBooking(id) {
            if (!confirm('Cancel this booking?')) return;
            const d = await apiFetch('/bookings/cancel', { method: 'POST', body: JSON.stringify({ booking_id: id }) });
            if (d?.success) { await this.loadBookings(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
        },

        openPayModal(b) {
            this.payBooking = b;
            this.payForm = { method: 'cash', amount: parseFloat(b.net_amount) || 0 };
            this.paying = false;
            this.showPayModal = true;
        },

        async submitPayment() {
            if (!this.payForm.method || !this.payForm.amount || this.payForm.amount <= 0) return;
            this.paying = true;
            const init = await apiFetch('/payments/initiate', { method: 'POST', body: JSON.stringify({
                booking_id: this.payBooking.id, amount: this.payForm.amount, payment_method: this.payForm.method,
            })});
            if (!init?.success) { this.paying = false; this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: init?.message || 'Payment initiation failed', type: 'error' } })); return; }
            const payment = init.data.payment;
            const verify = await apiFetch('/payments/verify', { method: 'POST', body: JSON.stringify({
                payment_id: payment.id, gateway_transaction_id: 'MANUAL-' + Date.now(), status: 'completed',
            })});
            this.paying = false;
            if (verify?.success) { this.showPayModal = false; await this.loadBookings(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Payment recorded successfully', type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: verify?.message || 'Payment verification failed', type: 'error' } }));
        },

        async submitQuickBooking() {
            if (!this.quickForm.trip_id || !this.quickForm.contact_name || !this.quickForm.contact_phone) return;
            if (!this.quickForm.passenger_names.trim()) { this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Enter at least one passenger name', type: 'warning' } })); return; }
            const names = this.quickForm.passenger_names.split(',').map(n => n.trim()).filter(Boolean);
            if (!names.length) return;
            const trip = this.availableTrips.find(t => t.id === parseInt(this.quickForm.trip_id));
            const seatPrice = parseFloat(trip?.fare_amount || 0);
            const d = await apiFetch('/bookings', { method: 'POST', body: JSON.stringify({
                trip_id: parseInt(this.quickForm.trip_id),
                booking_type: 'online',
                contact_name: this.quickForm.contact_name,
                contact_phone: this.quickForm.contact_phone,
                contact_email: this.quickForm.contact_email || null,
                seats: names.map(() => ({ seat_id: 1, price: seatPrice })),
                passengers: names.map(n => ({ name: n })),
            })});
            if (d?.success) { this.showQuickForm = false; this.quickForm = { trip_id: '', contact_name: '', contact_phone: '', contact_email: '', passenger_names: '' }; await this.loadBookings(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: this.formatApiError(d) || 'Error', type: 'error' } }));
        },

        formatApiError(d) {
            if (!d) return 'Network error';
            if (d.errors) { const msgs = Object.values(d.errors).flat(); return msgs.length ? msgs[0] : d.message; }
            return d.message || 'Unknown error';
        },
        formatTime(t) { return t ? t.substring(0,5) : ''; },
        formatCurrency(n) { return '৳' + (parseFloat(n)||0).toFixed(2); }
    }
}
</script>
@endpush
@endsection
