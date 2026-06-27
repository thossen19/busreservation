@extends('layouts.public')
@section('title', 'My Account - BusTicket')
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="customerDashboard()" x-init="init()" x-cloak>

    <div class="flex flex-col lg:flex-row gap-6">

        {{-- Sidebar --}}
        <div class="lg:w-72 flex-shrink-0">
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden sticky top-24">
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-5 py-6 text-center">
                    <div class="w-16 h-16 rounded-full bg-white/20 mx-auto flex items-center justify-center text-white text-2xl font-bold mb-3">
                        <span x-text="(user.name || 'U').charAt(0).toUpperCase()"></span>
                    </div>
                    <h2 class="text-white font-bold text-lg truncate" x-text="user.name"></h2>
                    <p class="text-primary-200 text-sm truncate" x-text="user.email"></p>
                    <p class="text-primary-300 text-xs mt-1" x-text="'Member since ' + memberSince"></p>
                </div>
                <div class="p-3">
                    <nav class="space-y-1">
                        <template x-for="t in tabs" :key="t.key">
                            <button @click="activeTab = t.key"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all text-left"
                                    :class="activeTab === t.key ? 'bg-brand-50 text-brand-600 shadow-sm' : 'text-gray-600 hover:bg-gray-50'">
                                <i :class="t.icon" class="w-5 text-center"></i>
                                <span x-text="t.label"></span>
                            </button>
                        </template>
                    </nav>
                </div>
                <div class="border-t border-gray-100 p-3">
                    <a href="/logout" @click.prevent="logout()" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-red-500 hover:bg-red-50 transition w-full">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i>
                        <span>Sign Out</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0">

            {{-- ==================== MY TICKETS TAB ==================== --}}
            <div x-show="activeTab === 'tickets'">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
                    <div class="p-5 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-ticket-alt text-brand-500 mr-2"></i>My Tickets</h2>
                            <div class="flex gap-2">
                                <div class="relative">
                                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                                    <input type="text" x-model="ticketSearch" @input.debounce.300ms="loadTickets()" placeholder="Search tickets..." class="pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 w-full sm:w-48">
                                </div>
                                <select x-model="ticketStatusFilter" @change="loadTickets()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                    <option value="">All Status</option>
                                    <option value="booked">Booked</option>
                                    <option value="used">Used</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-50">
                        <template x-for="t in tickets" :key="t.id">
                            <div class="p-5 hover:bg-gray-50/50 transition">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2.5 mb-1">
                                            <span class="font-semibold text-gray-900 text-sm" x-text="t.ticket_number"></span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                  :class="statusClass(t.status)">
                                                <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="statusDot(t.status)"></span>
                                                <span x-text="t.status"></span>
                                            </span>
                                        </div>
                                        <p class="text-sm text-gray-600" x-text="(t.booking?.trip?.route?.source_city?.name || '') + ' → ' + (t.booking?.trip?.route?.destination_city?.name || '')"></p>
                                        <p class="text-xs text-gray-400 mt-0.5">
                                            <span x-text="t.booking?.trip?.date"></span>
                                            <span x-text="' | ' + (t.booking?.trip?.departure_time || '')"></span>
                                            <span x-text="' | Seat: ' + (t.seat?.seat_label || t.seat?.seat_number || '')"></span>
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <span class="text-sm font-bold text-gray-900" x-text="'৳' + (t.price || 0)"></span>
                                        <a :href="'/api/v1/tickets/' + t.id + '/download-pdf'" target="_blank"
                                           class="px-3 py-1.5 text-xs font-medium text-brand-600 bg-brand-50 rounded-lg hover:bg-brand-100 transition">
                                            <i class="fas fa-download mr-1"></i>PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </template>
                        <div x-show="!tickets.length && !loading" class="p-12 text-center text-gray-400">
                            <i class="fas fa-ticket-alt text-4xl mb-3 block text-gray-200"></i>
                            <p class="font-medium">No tickets found</p>
                            <p class="text-sm mt-1">Book a trip to see your tickets here.</p>
                            <a href="/search" class="inline-flex items-center gap-1 mt-3 text-brand-500 hover:text-brand-600 font-medium text-sm">
                                <i class="fas fa-search"></i> Search Buses
                            </a>
                        </div>
                        <div x-show="loading" class="p-12 text-center text-gray-400">
                            <i class="fas fa-spinner fa-spin text-xl"></i>
                        </div>
                    </div>
                    <div class="p-4 border-t border-gray-100 flex items-center justify-between text-sm text-gray-500">
                        <span x-text="'Showing ' + tickets.length + ' tickets'"></span>
                    </div>
                </div>
            </div>

            {{-- ==================== MY BOOKINGS TAB ==================== --}}
            <div x-show="activeTab === 'bookings'">
                <div class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-calendar-check text-brand-500 mr-2"></i>My Bookings</h2>
                        <div class="flex gap-2">
                            <div class="relative">
                                <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                                <input type="text" x-model="bookingSearch" @input.debounce.300ms="loadBookings()" placeholder="Search bookings..." class="pl-9 pr-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-brand-500 w-full sm:w-48">
                            </div>
                            <select x-model="bookingStatusFilter" @change="loadBookings()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500">
                                <option value="">All</option>
                                <option value="pending">Pending</option>
                                <option value="confirmed">Confirmed</option>
                                <option value="cancelled">Cancelled</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                    </div>
                    <template x-for="b in bookings" :key="b.id">
                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden card-hover">
                            <div class="p-5">
                                <div class="flex flex-col sm:flex-row sm:items-start gap-4">
                                    <div class="w-14 h-14 bg-brand-50 rounded-2xl flex items-center justify-center text-brand-500 flex-shrink-0">
                                        <i class="fas fa-bus text-xl"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2.5 mb-1">
                                            <span class="font-bold text-gray-900" x-text="b.booking_number"></span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                  :class="statusClass(b.status)">
                                                <span class="w-1.5 h-1.5 rounded-full mr-1.5" :class="statusDot(b.status)"></span>
                                                <span x-text="b.status"></span>
                                            </span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                                                  :class="b.payment_status === 'paid' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700'">
                                                <span x-text="b.payment_status"></span>
                                            </span>
                                        </div>
                                        <div class="flex items-center gap-3 text-sm text-gray-600 mt-2">
                                            <span><i class="fas fa-map-marker-alt text-red-400 mr-1"></i><span x-text="b.trip?.route?.source_city?.name"></span></span>
                                            <i class="fas fa-arrow-right text-gray-300 text-xs"></i>
                                            <span><i class="fas fa-map-marker-alt text-green-400 mr-1"></i><span x-text="b.trip?.route?.destination_city?.name"></span></span>
                                        </div>
                                        <div class="flex flex-wrap gap-4 mt-2 text-xs text-gray-400">
                                            <span><i class="far fa-calendar mr-1"></i><span x-text="b.trip?.date"></span></span>
                                            <span><i class="far fa-clock mr-1"></i><span x-text="b.trip?.departure_time"></span></span>
                                            <span><i class="fas fa-user mr-1"></i><span x-text="b.passenger_count + ' passenger(s)'"></span></span>
                                        </div>
                                    </div>
                                    <div class="text-right flex-shrink-0">
                                        <p class="text-lg font-bold text-gray-900" x-text="'৳' + (b.net_amount || 0)"></p>
                                        <p class="text-xs text-gray-400">Total</p>
                                        <div class="mt-2 flex gap-1.5">
                                            <a :href="'/print/booking/' + b.id" target="_blank"
                                               class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                                <i class="fas fa-print mr-1"></i>
                                            </a>
                                            <button @click="openPayModal(b)" x-show="b.payment_status !== 'paid' && b.status !== 'cancelled' && b.status !== 'refunded'"
                                                    class="px-3 py-1.5 text-xs font-medium text-white bg-brand-500 rounded-lg hover:bg-brand-600 transition flex items-center gap-1">
                                                <i class="fas fa-credit-card"></i> Pay
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-50/50 px-5 py-3 border-t border-gray-100 flex items-center gap-4 text-xs text-gray-500">
                                <span><i class="fas fa-user mr-1"></i>Contact: <span x-text="b.contact_name"></span></span>
                                <span><i class="fas fa-phone mr-1"></i><span x-text="b.contact_phone"></span></span>
                            </div>
                        </div>
                    </template>
                    <div x-show="!bookings.length && !loading" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center text-gray-400">
                        <i class="fas fa-calendar-check text-4xl mb-3 block text-gray-200"></i>
                        <p class="font-medium">No bookings found</p>
                        <a href="/search" class="inline-flex items-center gap-1 mt-3 text-brand-500 hover:text-brand-600 font-medium text-sm">
                            <i class="fas fa-search"></i> Book a Trip
                        </a>
                    </div>
                    <div x-show="loading" class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center text-gray-400">
                        <i class="fas fa-spinner fa-spin text-xl"></i>
                    </div>
                </div>
            </div>

            {{-- ==================== PROFILE TAB ==================== --}}
            <div x-show="activeTab === 'profile'">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
                    <div class="p-5 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-user-circle text-brand-500 mr-2"></i>My Profile</h2>
                    </div>
                    <div class="p-5">
                        <div class="grid sm:grid-cols-2 gap-5 max-w-2xl">
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Name</label>
                                <input type="text" x-model="profileForm.name" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Email</label>
                                <input type="email" x-model="profileForm.email" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Phone</label>
                                <input type="text" x-model="profileForm.phone" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                        </div>
                        <div class="mt-6">
                            <button @click="updateProfile()" :disabled="saving"
                                    class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-medium transition disabled:opacity-50 text-sm">
                                <i class="fas fa-spinner fa-spin mr-1" x-show="saving"></i>
                                <i class="fas fa-save mr-1" x-show="!saving"></i>
                                <span x-text="saving ? 'Saving...' : 'Save Changes'"></span>
                            </button>
                            <span x-show="profileMessage" x-text="profileMessage" class="ml-3 text-sm" :class="profileError ? 'text-red-500' : 'text-green-500'"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== SAVED PASSENGERS TAB ==================== --}}
            <div x-show="activeTab === 'passengers'">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-users text-brand-500 mr-2"></i>Saved Passengers</h2>
                        <button @click="openPassengerModal()" class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-xl font-medium text-sm transition flex items-center gap-1.5">
                            <i class="fas fa-plus"></i> Add Passenger
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50/50">
                                <tr>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Phone</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Gender/Age</th>
                                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <template x-for="p in passengers" :key="p.id">
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="px-4 py-3">
                                            <p class="font-medium text-gray-900" x-text="p.name"></p>
                                            <p class="text-xs text-gray-400" x-text="p.email"></p>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600" x-text="p.phone || '—'"></td>
                                        <td class="px-4 py-3 text-gray-600">
                                            <span x-text="p.gender ? p.gender.charAt(0).toUpperCase() + p.gender.slice(1) : '—'"></span>
                                            <span x-text="p.age ? ', ' + p.age : ''"></span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-gray-600" x-text="p.id_type || '—'"></span>
                                            <span class="text-xs text-gray-400 block" x-text="p.id_number || ''"></span>
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <button @click="openPassengerModal(p)" class="text-gray-400 hover:text-brand-500 transition mr-2" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button @click="deletePassenger(p)" class="text-gray-400 hover:text-red-500 transition" title="Delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <div x-show="!passengers.length && !loading" class="p-12 text-center text-gray-400">
                        <i class="fas fa-users text-4xl mb-3 block text-gray-200"></i>
                        <p class="font-medium">No saved passengers</p>
                        <p class="text-sm mt-1">Add frequent travelers for faster bookings.</p>
                    </div>
                </div>

                {{-- Passenger Modal --}}
                <div x-show="showPassengerModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40" @@keydown.escape.window="showPassengerModal = false">
                    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto" @@click.outside="showPassengerModal = false">
                        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-lg font-bold text-gray-900" x-text="passengerForm.id ? 'Edit Passenger' : 'Add Passenger'"></h3>
                            <button @click="showPassengerModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="p-5 space-y-4">
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Name *</label>
                                    <input type="text" x-model="passengerForm.name" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Phone</label>
                                    <input type="text" x-model="passengerForm.phone" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Email</label>
                                    <input type="email" x-model="passengerForm.email" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Gender</label>
                                    <select x-model="passengerForm.gender" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Age</label>
                                    <input type="number" x-model="passengerForm.age" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">ID Type</label>
                                    <select x-model="passengerForm.id_type" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                        <option value="">Select</option>
                                        <option value="nid">NID</option>
                                        <option value="passport">Passport</option>
                                        <option value="driving_license">Driving License</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">ID Number</label>
                                    <input type="text" x-model="passengerForm.id_number" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Address</label>
                                    <textarea x-model="passengerForm.address" rows="2" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Emergency Contact Name</label>
                                    <input type="text" x-model="passengerForm.emergency_contact_name" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-500 mb-1">Emergency Contact Phone</label>
                                    <input type="text" x-model="passengerForm.emergency_contact_phone" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                </div>
                            </div>
                        </div>
                        <div class="p-5 border-t border-gray-100 flex justify-end gap-3">
                            <button @click="showPassengerModal = false" class="px-5 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">Cancel</button>
                            <button @click="savePassenger()" :disabled="saving"
                                    class="bg-brand-500 hover:bg-brand-600 text-white px-5 py-2.5 rounded-xl text-sm font-medium transition disabled:opacity-50">
                                <i class="fas fa-spinner fa-spin mr-1" x-show="saving"></i>
                                <span x-text="saving ? 'Saving...' : 'Save'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== PAYMENT MODAL ==================== --}}
            <div x-show="showPayModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40" @@keydown.escape.window="showPayModal = false">
                <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto" @@click.outside="showPayModal = false">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-lg font-bold text-gray-900"><i class="fas fa-credit-card text-brand-500 mr-2"></i>Pay for Booking</h3>
                        <button @click="showPayModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <template x-if="payBooking">
                        <div class="p-5 space-y-5">
                            {{-- Booking Info --}}
                            <div class="bg-gray-50 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-sm font-semibold text-gray-900" x-text="payBooking.booking_number"></span>
                                    <span class="text-xs text-gray-500" x-text="payBooking.trip?.date"></span>
                                </div>
                                <p class="text-sm text-gray-600">
                                    <span x-text="payBooking.trip?.route?.source_city?.name"></span>
                                    <i class="fas fa-arrow-right text-gray-300 mx-1 text-xs"></i>
                                    <span x-text="payBooking.trip?.route?.destination_city?.name"></span>
                                </p>
                                <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-200">
                                    <span class="text-sm text-gray-500">Total Due</span>
                                    <span class="text-xl font-bold text-gray-900" x-text="'৳' + (payBooking.due_amount || payBooking.net_amount || 0)"></span>
                                </div>
                            </div>

                            {{-- Step 1: Payment Method Selection --}}
                            <template x-if="!payInitiated">
                                <div class="space-y-4">
                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Payment Method</label>
                                        <div class="grid grid-cols-2 gap-3">
                                            <template x-for="gw in gateways" :key="gw.code">
                                                <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer transition"
                                                       :class="selectedGateway === gw.code ? 'border-brand-500 bg-brand-50 ring-2 ring-brand-500/20' : 'border-gray-200 hover:border-gray-300'">
                                                    <input type="radio" :value="gw.code" x-model="selectedGateway" class="sr-only">
                                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-sm font-bold text-white flex-shrink-0"
                                                         :style="{ background: gwColor(gw.code) }">
                                                        <span x-text="gw.code.charAt(0).toUpperCase() + gw.code.slice(1,3)"></span>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900" x-text="gwLabel(gw.code)"></p>
                                                        <p class="text-xs text-gray-400" x-text="gw.code === 'cash' ? 'Pay at counter' : 'Send money online'"></p>
                                                    </div>
                                                </label>
                                            </template>
                                        </div>
                                    </div>
                                    <button @click="initiatePayment()" :disabled="!selectedGateway || paying"
                                            class="w-full bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-xl font-medium transition disabled:opacity-50 flex items-center justify-center gap-2">
                                        <i class="fas fa-spinner fa-spin" x-show="paying"></i>
                                        <i class="fas fa-arrow-right" x-show="!paying"></i>
                                        <span x-text="paying ? 'Processing...' : 'Proceed to Pay'"></span>
                                    </button>
                                </div>
                            </template>

                            {{-- Step 2: Payment Instructions --}}
                            <template x-if="payInitiated && !payVerified">
                                <div class="space-y-4">
                                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                                        <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                                        <p class="font-semibold text-green-800 text-sm">Payment Initiated</p>
                                        <p class="text-xs text-green-600 mt-1">Follow the instructions below to complete payment.</p>
                                    </div>

                                    <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-gray-500">Amount</span>
                                            <span class="font-bold text-gray-900" x-text="'৳' + (payBooking.due_amount || payBooking.net_amount || 0)"></span>
                                        </div>
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-gray-500">Method</span>
                                            <span class="font-medium text-gray-900" x-text="gwLabel(selectedGateway)"></span>
                                        </div>
                                        <template x-if="gatewayData">
                                            <div>
                                                <div class="border-t border-gray-200 my-3"></div>
                                                <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Send Payment To</p>
                                                <div class="bg-white rounded-lg p-3 space-y-2 text-sm">
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-gray-500">Merchant</span>
                                                        <span class="font-medium text-gray-900" x-text="gatewayData.merchant_number || gatewayData.store_id || 'N/A'"></span>
                                                    </div>
                                                    <div class="flex items-center justify-between">
                                                        <span class="text-gray-500">Amount</span>
                                                        <span class="font-bold text-brand-600" x-text="'৳' + (gatewayData.amount || 0)"></span>
                                                    </div>
                                                    <template x-if="gatewayData.invoice_no">
                                                        <div class="flex items-center justify-between">
                                                            <span class="text-gray-500">Reference</span>
                                                            <span class="font-medium text-gray-900" x-text="gatewayData.invoice_no"></span>
                                                        </div>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <p class="text-xs text-gray-400 text-center">After sending payment, enter the transaction ID below to verify.</p>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-500 mb-1.5">Transaction ID</label>
                                        <input type="text" x-model="transactionId" placeholder="Enter transaction/reference ID..."
                                               class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 text-sm">
                                    </div>

                                    <div class="flex gap-3">
                                        <button @click="cancelPayment()" class="flex-1 py-2.5 border border-gray-200 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                                            Cancel
                                        </button>
                                        <button @click="verifyPayment()" :disabled="!transactionId || verifying"
                                                class="flex-1 bg-brand-500 hover:bg-brand-600 text-white py-2.5 rounded-xl text-sm font-medium transition disabled:opacity-50 flex items-center justify-center gap-2">
                                            <i class="fas fa-spinner fa-spin" x-show="verifying"></i>
                                            <span x-text="verifying ? 'Verifying...' : 'Verify Payment'"></span>
                                        </button>
                                    </div>
                                    <p x-show="payError" x-text="payError" class="text-red-500 text-sm text-center"></p>
                                    <p x-show="paySuccess" x-text="paySuccess" class="text-green-500 text-sm text-center"></p>
                                </div>
                            </template>

                            {{-- Step 3: Payment Success --}}
                            <template x-if="payVerified">
                                <div class="text-center py-6 space-y-3">
                                    <div class="w-16 h-16 bg-green-50 rounded-full flex items-center justify-center mx-auto">
                                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900">Payment Successful!</h4>
                                    <p class="text-sm text-gray-500">Your booking <span class="font-semibold text-gray-700" x-text="payBooking.booking_number"></span> has been paid.</p>
                                    <button @click="showPayModal = false; loadBookings()" class="mt-3 bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-medium transition text-sm">
                                        Done
                                    </button>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            {{-- ==================== SETTINGS TAB ==================== --}}
            <div x-show="activeTab === 'settings'">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm">
                    <div class="p-5 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900"><i class="fas fa-cog text-brand-500 mr-2"></i>Account Settings</h2>
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-gray-900 mb-4 text-sm"><i class="fas fa-lock text-gray-400 mr-2"></i>Change Password</h3>
                        <div class="grid sm:grid-cols-2 gap-4 max-w-lg">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Current Password</label>
                                <input type="password" x-model="passwordForm.current_password" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">New Password</label>
                                <input type="password" x-model="passwordForm.new_password" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Confirm New Password</label>
                                <input type="password" x-model="passwordForm.new_password_confirmation" class="w-full px-3.5 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 text-sm">
                            </div>
                        </div>
                        <div class="mt-5">
                            <button @click="changePassword()" :disabled="savingPassword"
                                    class="bg-brand-500 hover:bg-brand-600 text-white px-6 py-2.5 rounded-xl font-medium transition disabled:opacity-50 text-sm">
                                <i class="fas fa-spinner fa-spin mr-1" x-show="savingPassword"></i>
                                <i class="fas fa-key mr-1" x-show="!savingPassword"></i>
                                <span x-text="savingPassword ? 'Updating...' : 'Update Password'"></span>
                            </button>
                            <span x-show="passwordMessage" x-text="passwordMessage" class="ml-3 text-sm" :class="passwordError ? 'text-red-500' : 'text-green-500'"></span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
function customerDashboard() {
    return {
        activeTab: 'tickets',
        user: { name: '', email: '', phone: '' },
        memberSince: '',
        loading: false, saving: false, savingPassword: false,

        tabs: [
            { key: 'tickets', label: 'My Tickets', icon: 'fas fa-ticket-alt' },
            { key: 'bookings', label: 'My Bookings', icon: 'fas fa-calendar-check' },
            { key: 'profile', label: 'Profile', icon: 'fas fa-user-circle' },
            { key: 'passengers', label: 'Saved Passengers', icon: 'fas fa-users' },
            { key: 'settings', label: 'Settings', icon: 'fas fa-cog' },
        ],

        // Tickets
        tickets: [],
        ticketSearch: '',
        ticketStatusFilter: '',

        // Bookings
        bookings: [],
        bookingSearch: '',
        bookingStatusFilter: '',

        // Profile
        profileForm: { name: '', email: '', phone: '' },
        profileMessage: '',
        profileError: false,

        // Passengers
        passengers: [],
        showPassengerModal: false,
        passengerForm: {
            id: null, name: '', phone: '', email: '', age: '', gender: '',
            id_type: '', id_number: '', address: '',
            emergency_contact_name: '', emergency_contact_phone: ''
        },

        // Payment
        showPayModal: false,
        payBooking: null,
        gateways: [],
        selectedGateway: '',
        paying: false,
        payInitiated: false,
        gatewayData: null,
        transactionId: '',
        verifying: false,
        payVerified: false,
        payError: '',
        paySuccess: '',

        // Password
        passwordForm: { current_password: '', new_password: '', new_password_confirmation: '' },
        passwordMessage: '',
        passwordError: false,

        async init() {
            const token = localStorage.getItem('token');
            if (!token) {
                window.location.href = '/login';
                return;
            }
            await this.loadProfile();
            await this.loadTickets();
            this.loadBookings();
            this.loadPassengers();
            this.loadGateways();
        },

        async loadProfile() {
            const d = await apiFetch('/profile');
            if (d?.data) {
                this.user = d.data;
                this.profileForm = { name: d.data.name, email: d.data.email, phone: d.data.phone || '' };
                this.memberSince = d.data.created_at ? new Date(d.data.created_at).toLocaleDateString('en-US', { month: 'long', year: 'numeric' }) : '';
            }
        },

        async loadTickets() {
            this.loading = true;
            let url = '/tickets?per_page=50';
            if (this.ticketSearch) url += '&search=' + encodeURIComponent(this.ticketSearch);
            if (this.ticketStatusFilter) url += '&status=' + this.ticketStatusFilter;
            const d = await apiFetch(url);
            this.tickets = d?.data?.data || d?.data || [];
            this.loading = false;
        },

        async loadBookings() {
            this.loading = true;
            let url = '/bookings?per_page=20&user_id=' + this.user.id;
            if (this.bookingSearch) url += '&search=' + encodeURIComponent(this.bookingSearch);
            if (this.bookingStatusFilter) url += '&status=' + this.bookingStatusFilter;
            const d = await apiFetch(url);
            this.bookings = d?.data?.data || d?.data || [];
            this.loading = false;
        },

        async loadPassengers() {
            const d = await apiFetch('/saved-passengers?user_id=' + this.user.id + '&per_page=100');
            this.passengers = d?.data?.data || d?.data || [];
        },

        async updateProfile() {
            this.saving = true;
            this.profileMessage = '';
            this.profileError = false;
            const d = await apiFetch('/profile', {
                method: 'PUT',
                body: JSON.stringify(this.profileForm)
            });
            this.saving = false;
            if (d?.success) {
                this.profileMessage = 'Profile updated successfully';
                this.user = { ...this.user, ...this.profileForm };
            } else {
                this.profileMessage = d?.message || 'Failed to update profile';
                this.profileError = true;
            }
            setTimeout(() => this.profileMessage = '', 3000);
        },

        openPassengerModal(p) {
            if (p) {
                this.passengerForm = {
                    id: p.id, name: p.name, phone: p.phone || '', email: p.email || '',
                    age: p.age || '', gender: p.gender || '', id_type: p.id_type || '',
                    id_number: p.id_number || '', address: p.address || '',
                    emergency_contact_name: p.emergency_contact_name || '',
                    emergency_contact_phone: p.emergency_contact_phone || ''
                };
            } else {
                this.passengerForm = { id: null, name: '', phone: '', email: '', age: '', gender: '', id_type: '', id_number: '', address: '', emergency_contact_name: '', emergency_contact_phone: '' };
            }
            this.showPassengerModal = true;
        },

        async savePassenger() {
            if (!this.passengerForm.name) return;
            this.saving = true;
            const body = {
                user_id: this.user.id,
                name: this.passengerForm.name,
                phone: this.passengerForm.phone,
                email: this.passengerForm.email,
                age: this.passengerForm.age || null,
                gender: this.passengerForm.gender,
                id_type: this.passengerForm.id_type,
                id_number: this.passengerForm.id_number,
                address: this.passengerForm.address,
                emergency_contact_name: this.passengerForm.emergency_contact_name,
                emergency_contact_phone: this.passengerForm.emergency_contact_phone,
            };
            let d;
            if (this.passengerForm.id) {
                d = await apiFetch('/saved-passengers/' + this.passengerForm.id, { method: 'PUT', body: JSON.stringify(body) });
            } else {
                d = await apiFetch('/saved-passengers', { method: 'POST', body: JSON.stringify(body) });
            }
            this.saving = false;
            if (d?.success) {
                this.showPassengerModal = false;
                await this.loadPassengers();
            }
        },

        async deletePassenger(p) {
            if (!confirm('Delete ' + p.name + '?')) return;
            await apiFetch('/saved-passengers/' + p.id, { method: 'DELETE' });
            await this.loadPassengers();
        },

        async changePassword() {
            if (this.passwordForm.new_password !== this.passwordForm.new_password_confirmation) {
                this.passwordMessage = 'Passwords do not match';
                this.passwordError = true;
                return;
            }
            this.savingPassword = true;
            this.passwordMessage = '';
            this.passwordError = false;
            const d = await apiFetch('/auth/change-password', {
                method: 'POST',
                body: JSON.stringify(this.passwordForm)
            });
            this.savingPassword = false;
            if (d?.success) {
                this.passwordMessage = 'Password changed successfully';
                this.passwordForm = { current_password: '', new_password: '', new_password_confirmation: '' };
            } else {
                this.passwordMessage = d?.message || 'Failed to change password';
                this.passwordError = true;
            }
            setTimeout(() => this.passwordMessage = '', 3000);
        },

        logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/logout';
        },

        async loadGateways() {
            const d = await apiFetch('/online-payments/gateways');
            this.gateways = d?.data || [];
        },

        openPayModal(b) {
            this.payBooking = b;
            this.selectedGateway = '';
            this.payInitiated = false;
            this.gatewayData = null;
            this.transactionId = '';
            this.payVerified = false;
            this.payError = '';
            this.paySuccess = '';
            this.showPayModal = true;
        },

        async initiatePayment() {
            if (!this.selectedGateway) return;
            this.paying = true;
            this.payError = '';
            const amount = this.payBooking.due_amount || this.payBooking.net_amount || 0;
            const d = await apiFetch('/payments/initiate', {
                method: 'POST',
                body: JSON.stringify({
                    booking_id: this.payBooking.id,
                    amount: amount,
                    payment_method: this.selectedGateway,
                    currency: 'BDT',
                    payment_type: 'full',
                })
            });
            this.paying = false;
            if (d?.success) {
                this.gatewayData = d.data.gateway_data;
                this.payInitiated = true;
            } else {
                this.payError = d?.message || 'Failed to initiate payment';
            }
        },

        async verifyPayment() {
            if (!this.transactionId) return;
            this.verifying = true;
            this.payError = '';
            this.paySuccess = '';
            const d = await apiFetch('/payments/verify', {
                method: 'POST',
                body: JSON.stringify({
                    transaction_id: this.transactionId,
                    gateway_transaction_id: this.transactionId,
                    status: 'completed',
                })
            });
            this.verifying = false;
            if (d?.success) {
                this.paySuccess = 'Payment verified successfully!';
                this.payVerified = true;
            } else {
                this.payError = d?.message || 'Verification failed. Please check your transaction ID.';
            }
        },

        cancelPayment() {
            this.showPayModal = false;
            this.payBooking = null;
            this.payInitiated = false;
        },

        gwColor(code) {
            const colors = { bkash: '#E2136E', nagad: '#F15A29', rocket: '#ED1C24', sslcommerz: '#E31E24', paypal: '#003087', stripe: '#635BFF', cash: '#37a000' };
            return colors[code] || '#6366f1';
        },

        gwLabel(code) {
            const labels = { bkash: 'bKash', nagad: 'Nagad', rocket: 'Rocket', sslcommerz: 'SSLCommerz', paypal: 'PayPal', stripe: 'Stripe', cash: 'Cash' };
            return labels[code] || code;
        },

        statusClass(s) {
            const map = { booked: 'bg-blue-50 text-blue-700', used: 'bg-green-50 text-green-700', cancelled: 'bg-red-50 text-red-700', completed: 'bg-green-50 text-green-700', confirmed: 'bg-blue-50 text-blue-700', pending: 'bg-yellow-50 text-yellow-700' };
            return map[s] || 'bg-gray-50 text-gray-600';
        },
        statusDot(s) {
            const map = { booked: 'bg-blue-500', used: 'bg-green-500', cancelled: 'bg-red-500', completed: 'bg-green-500', confirmed: 'bg-blue-500', pending: 'bg-yellow-500' };
            return map[s] || 'bg-gray-500';
        }
    };
}
</script>
@endpush
@endsection
