@extends('layouts.app')
@section('content')
<div x-data="customerPortal()" x-init="init()" x-cloak>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <template x-for="s in stats" :key="s.key">
            <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" :style="{ background: s.color }">
                    <i :class="s.icon"></i>
                </div>
                <div>
                    <p class="text-lg font-bold text-gray-800" x-text="s.count"></p>
                    <p class="text-xs text-gray-400" x-text="s.label"></p>
                </div>
            </div>
        </template>
    </div>

    <div class="flex gap-4">
        {{-- Left: Customer List --}}
        <div class="w-80 flex-shrink-0">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden sticky top-20">
                <div class="p-3 border-b border-gray-100 bg-gray-50/50">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="text" x-model="search" @input.debounce.300ms="loadCustomers()" placeholder="Search customers..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-[#37a000]">
                    </div>
                </div>
                <div class="divide-y divide-gray-50 max-h-[calc(100vh-220px)] overflow-y-auto">
                    <template x-for="c in customers" :key="c.id">
                        <div @click="selectCustomer(c)" class="px-3.5 py-3 cursor-pointer transition flex items-center gap-3"
                             :class="selectedCustomer?.id === c.id ? 'bg-[#37a000]/5 border-l-2 border-[#37a000]' : 'hover:bg-gray-50 border-l-2 border-transparent'">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-xs font-bold flex-shrink-0" :style="{ background: avatarColor(c.name) }">
                                <span x-text="c.name.charAt(0).toUpperCase()"></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-gray-900 truncate" x-text="c.name"></p>
                                <p class="text-xs text-gray-400 truncate" x-text="c.email || c.phone || 'No contact'"></p>
                            </div>
                            <span class="w-2 h-2 rounded-full flex-shrink-0" :class="c.is_active ? 'bg-green-500' : 'bg-red-400'"></span>
                        </div>
                    </template>
                    <div x-show="!customers.length && !loading" class="py-12 text-center text-gray-400">
                        <i class="fas fa-users text-3xl mb-2 block text-gray-200"></i>
                        <p class="text-sm font-medium">No customers found</p>
                    </div>
                    <div x-show="loading" class="py-12 text-center text-gray-400">
                        <i class="fas fa-spinner fa-spin text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Customer Details + Tabs --}}
        <div class="flex-1 min-w-0">
            <template x-if="!selectedCustomer">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-16 text-center">
                    <i class="fas fa-id-card text-5xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Customer Portal</h3>
                    <p class="text-gray-500">Select a customer from the list to manage their profile, tickets, and refunds.</p>
                </div>
            </template>

            <template x-if="selectedCustomer">
                <div>
                    {{-- Customer Header --}}
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 mb-4">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 rounded-full flex items-center justify-center text-white text-xl font-bold flex-shrink-0" :style="{ background: avatarColor(selectedCustomer.name) }">
                                <span x-text="selectedCustomer.name.charAt(0).toUpperCase()"></span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2.5">
                                    <h2 class="text-xl font-bold text-gray-900" x-text="selectedCustomer.name"></h2>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-medium"
                                          :class="selectedCustomer.is_active ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-red-50 text-red-700 ring-1 ring-red-600/20'">
                                        <span class="w-1.5 h-1.5 rounded-full" :class="selectedCustomer.is_active ? 'bg-green-500' : 'bg-red-500'"></span>
                                        <span x-text="selectedCustomer.is_active ? 'Active' : 'Inactive'"></span>
                                    </span>
                                </div>
                                <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-sm text-gray-500">
                                    <span x-show="selectedCustomer.email"><i class="far fa-envelope mr-1.5 text-gray-400"></i><span x-text="selectedCustomer.email"></span></span>
                                    <span x-show="selectedCustomer.phone"><i class="fas fa-phone mr-1.5 text-gray-400"></i><span x-text="selectedCustomer.phone"></span></span>
                                    <span x-show="selectedCustomer.user_type"><i class="fas fa-tag mr-1.5 text-gray-400"></i><span x-text="selectedCustomer.user_type?.replace('_',' ')"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabs --}}
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                        <div class="border-b border-gray-100 bg-gray-50/50 px-4">
                            <nav class="flex gap-1 overflow-x-auto -mb-px" role="tablist">
                                <button @click="activeTab='profile'" class="px-4 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap transition flex items-center gap-2"
                                        :class="activeTab==='profile' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                                    <i class="fas fa-user"></i> Profile
                                </button>
                                <button @click="activeTab='tickets'" class="px-4 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap transition flex items-center gap-2"
                                        :class="activeTab==='tickets' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                                    <i class="fas fa-ticket-alt"></i> Ticket History
                                </button>
                                <button @click="activeTab='downloads'" class="px-4 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap transition flex items-center gap-2"
                                        :class="activeTab==='downloads' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                                    <i class="fas fa-download"></i> Downloads
                                </button>
                                <button @click="activeTab='refunds'" class="px-4 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap transition flex items-center gap-2"
                                        :class="activeTab==='refunds' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                                    <i class="fas fa-undo"></i> Refunds
                                </button>
                                <button @click="activeTab='passengers'" class="px-4 py-3.5 text-sm font-medium border-b-2 whitespace-nowrap transition flex items-center gap-2"
                                        :class="activeTab==='passengers' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                                    <i class="fas fa-users"></i> Saved Passengers
                                </button>
                            </nav>
                        </div>

                        <div class="p-5">
                            {{-- Tab: Profile Management --}}
                            <template x-if="activeTab === 'profile'">
                                <div>
                                    <div class="flex items-center justify-between mb-5">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2.5">
                                            <i class="fas fa-user-edit text-[#37a000]"></i> Profile Management
                                        </h3>
                                        <button @click="toggleEditProfile" class="px-4 py-2 text-sm font-medium rounded-lg transition flex items-center gap-2"
                                                :class="editingProfile ? 'bg-gray-100 text-gray-600 hover:bg-gray-200' : 'bg-[#37a000] text-white hover:bg-[#2d8500]'">
                                            <i class="fas" :class="editingProfile ? 'fa-times' : 'fa-pen'"></i>
                                            <span x-text="editingProfile ? 'Cancel' : 'Edit Profile'"></span>
                                        </button>
                                    </div>

                                    <form @submit.prevent="saveProfile" class="space-y-4 max-w-2xl">
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name</label>
                                                <input type="text" x-model="profileForm.name" :disabled="!editingProfile" required
                                                       class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"
                                                       :class="editingProfile ? 'bg-white' : 'bg-gray-50 text-gray-500'">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                                                <input type="email" x-model="profileForm.email" :disabled="!editingProfile"
                                                       class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"
                                                       :class="editingProfile ? 'bg-white' : 'bg-gray-50 text-gray-500'">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Phone</label>
                                                <input type="text" x-model="profileForm.phone" :disabled="!editingProfile"
                                                       class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"
                                                       :class="editingProfile ? 'bg-white' : 'bg-gray-50 text-gray-500'">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Status</label>
                                                <select x-model="profileForm.is_active" :disabled="!editingProfile"
                                                        class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]"
                                                        :class="editingProfile ? 'bg-white' : 'bg-gray-50 text-gray-500'">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div x-show="editingProfile">
                                            <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">New Password <span class="text-gray-400 font-normal">(leave blank to keep current)</span></label>
                                                <input type="password" x-model="profileForm.password" placeholder="Enter new password..."
                                                       class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                            </div>
                                            <button type="submit" :disabled="saving"
                                                    class="mt-4 bg-[#37a000] hover:bg-[#2d8500] text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition disabled:opacity-50">
                                                <i class="fas" :class="saving ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                                                <span x-text="saving ? 'Saving...' : 'Save Changes'"></span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </template>

                            {{-- Tab: Ticket History --}}
                            <template x-if="activeTab === 'tickets'">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2.5">
                                            <i class="fas fa-ticket-alt text-[#37a000]"></i> Ticket History
                                        </h3>
                                        <div class="flex items-center gap-2">
                                            <input type="text" x-model="ticketSearch" @input.debounce.300ms="loadCustomerTickets()" placeholder="Search tickets..." class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-[#37a000]">
                                            <select x-model="ticketStatusFilter" @change="loadCustomerTickets()" class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs bg-white">
                                                <option value="">All Status</option>
                                                <option value="reserved">Reserved</option>
                                                <option value="confirmed">Confirmed</option>
                                                <option value="boarding">Boarding</option>
                                                <option value="completed">Completed</option>
                                                <option value="cancelled">Cancelled</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-gray-100 bg-gray-50/80">
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Seat</th>
                                                    <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                <template x-for="t in customerTickets" :key="t.id">
                                                    <tr class="hover:bg-gray-50/50 transition">
                                                        <td class="py-3 px-4">
                                                            <span class="font-medium text-gray-900" x-text="t.ticket_number"></span>
                                                            <div class="text-xs text-gray-400" x-text="t.booking_passenger?.name || ''"></div>
                                                        </td>
                                                        <td class="py-3 px-4 text-xs text-gray-600">
                                                            <span x-text="t.trip?.route?.sourceCity?.name || ''"></span>
                                                            <span class="text-gray-300 mx-1">→</span>
                                                            <span x-text="t.trip?.route?.destinationCity?.name || ''"></span>
                                                        </td>
                                                        <td class="py-3 px-4 text-xs text-gray-600" x-text="t.trip?.date || ''"></td>
                                                        <td class="py-3 px-4 text-xs font-mono font-medium" x-text="t.seat?.seat_label || '-'"></td>
                                                        <td class="py-3 px-4 text-center">
                                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                                                                  :class="{
                                                                      'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': t.status==='reserved',
                                                                      'bg-green-50 text-green-700 ring-1 ring-green-600/20': t.status==='confirmed',
                                                                      'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20': t.status==='boarding',
                                                                      'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20': t.status==='completed',
                                                                      'bg-red-50 text-red-700 ring-1 ring-red-600/20': t.status==='cancelled'
                                                                  }">
                                                                <span class="w-1.5 h-1.5 rounded-full"
                                                                      :class="{'bg-yellow-500': t.status==='reserved','bg-green-500': t.status==='confirmed','bg-blue-500': t.status==='boarding','bg-gray-400': t.status==='completed','bg-red-500': t.status==='cancelled'}"></span>
                                                                <span x-text="t.status.charAt(0).toUpperCase() + t.status.slice(1)"></span>
                                                            </span>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!customerTickets.length">
                                                    <td colspan="5" class="py-10 text-center text-gray-400">
                                                        <i class="fas fa-ticket-alt text-3xl mb-2 block text-gray-200"></i>
                                                        <p class="text-sm">No tickets found</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>

                            {{-- Tab: Download Tickets --}}
                            <template x-if="activeTab === 'downloads'">
                                <div>
                                    <div class="flex items-center justify-between mb-5">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2.5">
                                            <i class="fas fa-download text-[#37a000]"></i> Download Tickets
                                        </h3>
                                        <input type="text" x-model="downloadSearch" @input.debounce.300ms="loadDownloads()" placeholder="Search tickets..." class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs focus:ring-2 focus:ring-[#37a000]">
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-gray-100 bg-gray-50/80">
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Passenger</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Seat</th>
                                                    <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">PDF</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                <template x-for="t in downloadTickets" :key="t.id">
                                                    <tr class="hover:bg-gray-50/50 transition">
                                                        <td class="py-3 px-4">
                                                            <span class="font-medium text-gray-900" x-text="t.ticket_number"></span>
                                                        </td>
                                                        <td class="py-3 px-4 text-sm text-gray-600" x-text="t.booking_passenger?.name || 'N/A'"></td>
                                                        <td class="py-3 px-4 text-xs text-gray-600">
                                                            <span x-text="t.trip?.route?.sourceCity?.name || ''"></span>
                                                            <span class="text-gray-300 mx-1">→</span>
                                                            <span x-text="t.trip?.route?.destinationCity?.name || ''"></span>
                                                        </td>
                                                        <td class="py-3 px-4 text-xs font-mono font-medium" x-text="t.seat?.seat_label || '-'"></td>
                                                        <td class="py-3 px-4 text-center">
                                                            <template x-if="t.ticket_pdf_path">
                                                                <a :href="'/storage/' + t.ticket_pdf_path" target="_blank"
                                                                   class="inline-flex items-center gap-1.5 bg-green-50 text-green-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-100 transition ring-1 ring-green-600/20">
                                                                    <i class="fas fa-file-pdf"></i> Download
                                                                </a>
                                                            </template>
                                                            <template x-if="!t.ticket_pdf_path">
                                                                <button @click="genPdf(t)" class="inline-flex items-center gap-1.5 bg-gray-50 text-gray-500 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-100 transition">
                                                                    <i class="fas fa-file-pdf"></i> Generate
                                                                </button>
                                                            </template>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!downloadTickets.length">
                                                    <td colspan="5" class="py-10 text-center text-gray-400">
                                                        <i class="fas fa-file-pdf text-3xl mb-2 block text-gray-200"></i>
                                                        <p class="text-sm">No tickets available for download</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </template>

                            {{-- Tab: Request Refund --}}
                            <template x-if="activeTab === 'refunds'">
                                <div>
                                    <div class="flex items-center justify-between mb-5">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2.5">
                                            <i class="fas fa-undo text-[#37a000]"></i> Refunds
                                        </h3>
                                        <button @click="openRefundModal" class="bg-[#37a000] hover:bg-[#2d8500] text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                            <i class="fas fa-plus"></i> Request Refund
                                        </button>
                                    </div>

                                    {{-- Refunds List --}}
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-gray-100 bg-gray-50/80">
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Refund #</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Reason</th>
                                                    <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                    <th class="text-right py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                <template x-for="r in refunds" :key="r.id">
                                                    <tr class="hover:bg-gray-50/50 transition">
                                                        <td class="py-3 px-4 font-medium text-gray-900" x-text="'#' + r.id"></td>
                                                        <td class="py-3 px-4 text-xs text-gray-600">
                                                            <span x-text="r.payment?.transaction_id || '-'"></span>
                                                            <div class="text-[10px] text-gray-400" x-text="r.payment?.payment_method || ''"></div>
                                                        </td>
                                                        <td class="py-3 px-4 font-bold text-gray-900" x-text="'৳ ' + (r.amount ? Number(r.amount).toLocaleString() : '0')"></td>
                                                        <td class="py-3 px-4 text-xs text-gray-600 max-w-[200px] truncate" x-text="r.reason || '-'"></td>
                                                        <td class="py-3 px-4 text-center">
                                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium"
                                                                  :class="{
                                                                      'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': r.status==='pending',
                                                                      'bg-green-50 text-green-700 ring-1 ring-green-600/20': r.status==='completed',
                                                                      'bg-red-50 text-red-700 ring-1 ring-red-600/20': r.status==='rejected'
                                                                  }">
                                                                <span class="w-1.5 h-1.5 rounded-full"
                                                                      :class="{'bg-yellow-500': r.status==='pending','bg-green-500': r.status==='completed','bg-red-500': r.status==='rejected'}"></span>
                                                                <span x-text="r.status.charAt(0).toUpperCase() + r.status.slice(1)"></span>
                                                            </span>
                                                        </td>
                                                        <td class="py-3 px-4 text-right text-xs text-gray-500" x-text="r.created_at ? formatDate(r.created_at) : '-'"></td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!refunds.length">
                                                    <td colspan="6" class="py-10 text-center text-gray-400">
                                                        <i class="fas fa-undo text-3xl mb-2 block text-gray-200"></i>
                                                        <p class="text-sm">No refunds found</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Refund Modal --}}
                                    <div x-show="showRefundModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showRefundModal = false">
                                        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
                                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-undo text-[#37a000] mr-2"></i>Request Refund</h3>
                                                <button @click="showRefundModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
                                            </div>
                                            <form @submit.prevent="submitRefund" class="p-6 space-y-4">
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Booking / Payment</label>
                                                    <select x-model="refundForm.payment_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                        <option value="">Select a payment...</option>
                                                        <template x-for="p in customerPayments" :key="p.id">
                                                            <option :value="p.id" x-text="'Booking #' + (p.booking?.booking_number || '?') + ' — ৳' + Number(p.amount).toLocaleString() + ' (' + (p.payment_method || '') + ')'"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Refund Amount</label>
                                                    <input type="number" x-model="refundForm.amount" required min="1" step="0.01" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white" placeholder="0.00">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Reason</label>
                                                    <textarea x-model="refundForm.reason" required rows="3" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white" placeholder="Explain why this refund is being requested..."></textarea>
                                                </div>
                                                <button type="submit" :disabled="savingRefund"
                                                        class="w-full bg-[#37a000] hover:bg-[#2d8500] text-white py-2.5 rounded-lg text-sm font-semibold transition disabled:opacity-50">
                                                    <i class="fas" :class="savingRefund ? 'fa-spinner fa-spin' : 'fa-paper-plane'"></i>
                                                    <span x-text="savingRefund ? 'Submitting...' : 'Submit Refund Request'"></span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            {{-- Tab: Saved Passengers --}}
                            <template x-if="activeTab === 'passengers'">
                                <div>
                                    <div class="flex items-center justify-between mb-5">
                                        <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2.5">
                                            <i class="fas fa-users text-[#37a000]"></i> Saved Passengers
                                        </h3>
                                        <button @click="openPassengerModal()" class="bg-[#37a000] hover:bg-[#2d8500] text-white px-4 py-2 rounded-lg text-sm font-medium transition flex items-center gap-2">
                                            <i class="fas fa-plus"></i> Add Passenger
                                        </button>
                                    </div>
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-sm">
                                            <thead>
                                                <tr class="border-b border-gray-100 bg-gray-50/80">
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                                    <th class="text-left py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                    <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Age/Gender</th>
                                                    <th class="text-center py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                                    <th class="text-right py-3 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                <template x-for="p in savedPassengers" :key="p.id">
                                                    <tr class="hover:bg-gray-50/50 transition">
                                                        <td class="py-3 px-4 font-medium text-gray-900" x-text="p.name"></td>
                                                        <td class="py-3 px-4 text-sm text-gray-600" x-text="p.phone || '-'"></td>
                                                        <td class="py-3 px-4 text-sm text-gray-600" x-text="p.email || '-'"></td>
                                                        <td class="py-3 px-4 text-center text-sm text-gray-600">
                                                            <template x-if="p.age || p.gender">
                                                                <span><span x-text="p.age || '—'"></span> / <span x-text="p.gender || '—'"></span></span>
                                                            </template>
                                                            <template x-if="!p.age && !p.gender">
                                                                <span class="text-gray-300">—</span>
                                                            </template>
                                                        </td>
                                                        <td class="py-3 px-4 text-center">
                                                            <span class="w-2 h-2 rounded-full inline-block" :class="p.is_active ? 'bg-green-500' : 'bg-red-400'"></span>
                                                        </td>
                                                        <td class="py-3 px-4 text-right">
                                                            <button @click="openPassengerModal(p)" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded-lg transition" title="Edit"><i class="fas fa-pen text-xs"></i></button>
                                                            <button @click="deletePassenger(p)" class="text-red-600 hover:bg-red-50 p-1.5 rounded-lg transition" title="Delete"><i class="fas fa-trash text-xs"></i></button>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <tr x-show="!savedPassengers.length">
                                                    <td colspan="6" class="py-10 text-center text-gray-400">
                                                        <i class="fas fa-users text-3xl mb-2 block text-gray-200"></i>
                                                        <p class="text-sm">No saved passengers</p>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- Passenger Modal --}}
                                    <div x-show="showPassengerModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showPassengerModal = false">
                                        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
                                            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                                                <h3 class="text-lg font-semibold text-gray-900">
                                                    <i class="fas fa-user text-[#37a000] mr-2"></i>
                                                    <span x-text="passengerForm.id ? 'Edit Passenger' : 'Add Passenger'"></span>
                                                </h3>
                                                <button @click="showPassengerModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
                                            </div>
                                            <form @submit.prevent="savePassenger" class="p-6 space-y-4">
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div class="col-span-2">
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Full Name *</label>
                                                        <input type="text" x-model="passengerForm.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Phone</label>
                                                        <input type="text" x-model="passengerForm.phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email</label>
                                                        <input type="email" x-model="passengerForm.email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Age</label>
                                                        <input type="number" x-model="passengerForm.age" min="0" max="150" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Gender</label>
                                                        <select x-model="passengerForm.gender" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                            <option value="">Select...</option>
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">ID Type</label>
                                                        <select x-model="passengerForm.id_type" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                            <option value="">Select...</option>
                                                            <option value="nid">NID</option>
                                                            <option value="passport">Passport</option>
                                                            <option value="driving_license">Driving License</option>
                                                            <option value="birth_certificate">Birth Certificate</option>
                                                        </select>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">ID Number</label>
                                                        <input type="text" x-model="passengerForm.id_number" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Address</label>
                                                        <textarea x-model="passengerForm.address" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white"></textarea>
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Emergency Contact</label>
                                                        <input type="text" x-model="passengerForm.emergency_contact_name" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white" placeholder="Name">
                                                    </div>
                                                    <div>
                                                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">&nbsp;</label>
                                                        <input type="text" x-model="passengerForm.emergency_contact_phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white" placeholder="Phone">
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label class="flex items-center gap-2.5 cursor-pointer">
                                                            <input type="checkbox" x-model="passengerForm.is_active" class="rounded border-gray-300 text-[#37a000] focus:ring-[#37a000]">
                                                            <span class="text-sm text-gray-700 font-medium">Active</span>
                                                        </label>
                                                    </div>
                                                </div>
                                                <button type="submit" :disabled="savingPassenger"
                                                        class="w-full bg-[#37a000] hover:bg-[#2d8500] text-white py-2.5 rounded-lg text-sm font-semibold transition disabled:opacity-50">
                                                    <i class="fas" :class="savingPassenger ? 'fa-spinner fa-spin' : 'fa-save'"></i>
                                                    <span x-text="savingPassenger ? 'Saving...' : 'Save Passenger'"></span>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</div>

@push('scripts')
<script>
function customerPortal() {
    return {
        customers: [], selectedCustomer: null, stats: [],
        search: '', loading: false,
        activeTab: 'profile',

        // Profile
        editingProfile: false, saving: false,
        profileForm: { name: '', email: '', phone: '', is_active: 1, password: '' },

        // Tickets
        ticketSearch: '', ticketStatusFilter: '', customerTickets: [],

        // Downloads
        downloadSearch: '', downloadTickets: [],

        // Refunds
        refunds: [], customerPayments: [], showRefundModal: false, savingRefund: false,
        refundForm: { payment_id: '', amount: '', reason: '' },

        // Saved Passengers
        savedPassengers: [], showPassengerModal: false, savingPassenger: false,
        passengerForm: {
            id: null, name: '', phone: '', email: '', age: '', gender: '',
            id_type: '', id_number: '', address: '',
            emergency_contact_name: '', emergency_contact_phone: '', is_active: true
        },

        async init() {
            await Promise.all([this.loadStats(), this.loadCustomers()]);
        },

        async loadStats() {
            try {
                const d = await apiFetch('/users?user_type=customer&per_page=1');
                if (d?.success) {
                    this.stats = [
                        { key: 'total', count: d.meta?.total || 0, label: 'Total Customers', icon: 'fas fa-users', color: '#6b7280' },
                    ];
                }
            } catch(e) {}
        },

        async loadCustomers() {
            this.loading = true;
            try {
                let url = '/users?user_type=customer&per_page=100';
                if (this.search) url += '&search=' + encodeURIComponent(this.search);
                const d = await apiFetch(url);
                if (d?.success) this.customers = d.data || [];
                else this.customers = [];
            } catch(e) { this.customers = []; }
            this.loading = false;
        },

        selectCustomer(c) {
            this.selectedCustomer = c;
            this.activeTab = 'profile';
            this.editingProfile = false;
            this.profileForm = {
                name: c.name, email: c.email || '', phone: c.phone || '',
                is_active: c.is_active ? 1 : 0, password: ''
            };
            this.loadCustomerTickets();
            this.loadDownloads();
            this.loadRefunds();
            this.loadSavedPassengers();
        },

        avatarColor(name) {
            const colors = ['#37a000', '#2563eb', '#dc2626', '#d97706', '#7c3aed', '#db2777', '#0891b2', '#65a30d'];
            let hash = 0;
            for (let i = 0; i < (name||'').length; i++) hash = name.charCodeAt(i) + ((hash << 5) - hash);
            return colors[Math.abs(hash) % colors.length];
        },

        toggleEditProfile() {
            this.editingProfile = !this.editingProfile;
            if (!this.editingProfile && this.selectedCustomer) {
                this.profileForm = {
                    name: this.selectedCustomer.name, email: this.selectedCustomer.email || '',
                    phone: this.selectedCustomer.phone || '',
                    is_active: this.selectedCustomer.is_active ? 1 : 0, password: ''
                };
            }
        },

        async saveProfile() {
            if (!this.selectedCustomer) return;
            this.saving = true;
            try {
                const data = { name: this.profileForm.name, email: this.profileForm.email, phone: this.profileForm.phone, is_active: this.profileForm.is_active };
                if (this.profileForm.password) data.password = this.profileForm.password;
                const d = await apiFetch('/users/' + this.selectedCustomer.id, { method: 'PUT', body: JSON.stringify(data) });
                if (d?.success) {
                    Object.assign(this.selectedCustomer, d.data);
                    this.profileForm.password = '';
                    this.editingProfile = false;
                } else {
                    alert(d?.errors ? Object.values(d.errors).flat()[0] : (d?.message || 'Error saving profile'));
                }
            } catch(e) { alert('Error saving profile'); }
            this.saving = false;
        },

        async loadCustomerTickets() {
            if (!this.selectedCustomer) return;
            try {
                let url = '/tickets?per_page=50&user_id=' + this.selectedCustomer.id;
                if (this.ticketSearch) url += '&search=' + encodeURIComponent(this.ticketSearch);
                if (this.ticketStatusFilter) url += '&status=' + this.ticketStatusFilter;
                const d = await apiFetch(url);
                this.customerTickets = d?.data || [];
            } catch(e) { this.customerTickets = []; }
        },

        async loadDownloads() {
            if (!this.selectedCustomer) return;
            try {
                let url = '/tickets?per_page=50&user_id=' + this.selectedCustomer.id;
                if (this.downloadSearch) url += '&search=' + encodeURIComponent(this.downloadSearch);
                const d = await apiFetch(url);
                this.downloadTickets = d?.data || [];
            } catch(e) { this.downloadTickets = []; }
        },

        async genPdf(t) {
            const d = await apiFetch('/tickets/' + t.id + '/pdf', { method: 'POST' });
            if (d?.success) {
                t.ticket_pdf_path = d.data.pdf_path;
            } else alert(d?.message || 'Error generating PDF');
        },

        async loadRefunds() {
            if (!this.selectedCustomer) return;
            try {
                const d = await apiFetch('/online-payments/refunds?per_page=50');
                const allRefunds = d?.data || [];
                this.refunds = allRefunds.filter(r => r.user_id === this.selectedCustomer.id);

                const pd = await apiFetch('/online-payments/payments?per_page=100');
                const allPayments = pd?.data || [];
                this.customerPayments = allPayments.filter(p => p.user_id === this.selectedCustomer.id && (p.status === 'completed' || p.status === 'partially_refunded'));
            } catch(e) { this.refunds = []; this.customerPayments = []; }
        },

        openRefundModal() {
            this.refundForm = { payment_id: '', amount: '', reason: '' };
            this.showRefundModal = true;
        },

        async submitRefund() {
            this.savingRefund = true;
            try {
                const d = await apiFetch('/payments/refund', { method: 'POST', body: JSON.stringify({
                    payment_id: this.refundForm.payment_id,
                    amount: this.refundForm.amount,
                    reason: this.refundForm.reason
                })});
                if (d?.success) {
                    this.showRefundModal = false;
                    await this.loadRefunds();
                } else {
                    alert(d?.errors ? Object.values(d.errors).flat()[0] : (d?.message || 'Error submitting refund'));
                }
            } catch(e) { alert('Error submitting refund'); }
            this.savingRefund = false;
        },

        async loadSavedPassengers() {
            if (!this.selectedCustomer) return;
            try {
                const d = await apiFetch('/saved-passengers?user_id=' + this.selectedCustomer.id);
                this.savedPassengers = d?.data || [];
            } catch(e) { this.savedPassengers = []; }
        },

        openPassengerModal(p) {
            if (p) {
                this.passengerForm = {
                    id: p.id, name: p.name, phone: p.phone || '', email: p.email || '',
                    age: p.age || '', gender: p.gender || '', id_type: p.id_type || '',
                    id_number: p.id_number || '', address: p.address || '',
                    emergency_contact_name: p.emergency_contact_name || '',
                    emergency_contact_phone: p.emergency_contact_phone || '',
                    is_active: p.is_active !== false
                };
            } else {
                this.passengerForm = {
                    id: null, name: '', phone: '', email: '', age: '', gender: '',
                    id_type: '', id_number: '', address: '',
                    emergency_contact_name: '', emergency_contact_phone: '', is_active: true
                };
            }
            this.showPassengerModal = true;
        },

        async savePassenger() {
            this.savingPassenger = true;
            try {
                const data = { user_id: this.selectedCustomer.id, ...this.passengerForm, id: undefined };
                const isEdit = !!this.passengerForm.id;
                const url = isEdit ? '/saved-passengers/' + this.passengerForm.id : '/saved-passengers';
                const method = isEdit ? 'PUT' : 'POST';
                const d = await apiFetch(url, { method, body: JSON.stringify(data) });
                if (d?.success) {
                    this.showPassengerModal = false;
                    await this.loadSavedPassengers();
                } else {
                    alert(d?.errors ? Object.values(d.errors).flat()[0] : (d?.message || 'Error saving passenger'));
                }
            } catch(e) { alert('Error saving passenger'); }
            this.savingPassenger = false;
        },

        async deletePassenger(p) {
            if (!confirm('Delete ' + p.name + '?')) return;
            try {
                const d = await apiFetch('/saved-passengers/' + p.id, { method: 'DELETE' });
                if (d?.success) await this.loadSavedPassengers();
                else alert(d?.message || 'Error deleting passenger');
            } catch(e) { alert('Error deleting passenger'); }
        },

        formatDate(dateStr) {
            if (!dateStr) return '';
            const d = new Date(dateStr);
            return d.toLocaleDateString('en-US', { day: 'numeric', month: 'short', year: 'numeric' });
        }
    }
}
</script>
@endpush
@endsection
