@extends('layouts.app')
@section('content')
<div x-data="ticketsData()" x-init="init()" x-cloak>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3 mb-5">
        <template x-for="s in stats" :key="s.key">
            <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm hover:shadow-md transition cursor-pointer"
                 :class="statusFilter === s.key ? 'ring-2 ring-[#37a000] border-[#37a000]' : ''"
                 @click="statusFilter = statusFilter === s.key ? '' : s.key; loadTickets()">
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

    {{-- Toolbar --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap items-center">
                <div class="relative flex-1 min-w-[200px] max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadTickets()" placeholder="Search ticket #, passenger, booking..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <select x-model="statusFilter" @change="loadTickets()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">All Status</option>
                    <option value="reserved">Reserved</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="boarding">Boarding</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <input type="date" x-model="dateFrom" @change="loadTickets()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="From date">
                <input type="date" x-model="dateTo" @change="loadTickets()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="To date">
                <button @click="openGenerateModal()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 transition">
                    <i class="fas fa-ticket-alt"></i> Generate Tickets
                </button>
            </div>
        </div>

        {{-- Bulk actions --}}
        <div x-show="selected.length" class="px-4 py-2 bg-blue-50 border-b border-blue-100 flex items-center gap-3 text-sm">
            <span class="text-blue-700 font-medium" x-text="selected.length + ' selected'"></span>
            <span class="text-gray-300">|</span>
            <span class="text-gray-500 text-xs">Set status:</span>
            <button @click="bulkStatus('confirmed')" class="px-3 py-1 rounded bg-green-100 text-green-700 hover:bg-green-200 text-xs font-medium transition">Confirmed</button>
            <button @click="bulkStatus('boarding')" class="px-3 py-1 rounded bg-blue-100 text-blue-700 hover:bg-blue-200 text-xs font-medium transition">Boarding</button>
            <button @click="bulkStatus('completed')" class="px-3 py-1 rounded bg-gray-100 text-gray-700 hover:bg-gray-200 text-xs font-medium transition">Completed</button>
            <button @click="bulkStatus('cancelled')" class="px-3 py-1 rounded bg-red-100 text-red-700 hover:bg-red-200 text-xs font-medium transition">Cancelled</button>
            <button @click="selected = []" class="ml-auto text-gray-400 hover:text-gray-600"><i class="fas fa-times"></i></button>
        </div>
    </div>

    {{-- Tickets Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="py-3.5 px-4 w-10">
                            <input type="checkbox" @change="toggleAll($event)" class="rounded border-gray-300 text-[#37a000] focus:ring-[#37a000]">
                        </th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Ticket / Passenger</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route / Trip</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Seat / Layout</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">QR / Barcode</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">PDF</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="t in tickets" :key="t.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4">
                                <input type="checkbox" :value="t.id" x-model="selected" class="rounded border-gray-300 text-[#37a000] focus:ring-[#37a000]">
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-gray-100 flex items-center justify-center text-gray-400 text-xs font-bold flex-shrink-0">
                                        <span x-text="(t.booking?.contact_name || '?').charAt(0).toUpperCase()"></span>
                                    </div>
                                    <div>
                                        <a href="#" @click.prevent="viewTicket(t)" class="font-medium text-gray-900 hover:text-[#37a000]" x-text="t.ticket_number"></a>
                                        <div class="text-xs text-gray-400">
                                            <span x-text="t.booking?.contact_name || 'N/A'"></span>
                                            <template x-if="t.booking?.passengers?.length">
                                                <span class="text-gray-300"> · <span x-text="t.booking.passengers.length + ' passenger(s)'"></span></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-gray-700 text-xs" x-text="t.trip?.route?.name || (t.trip?.route?.source_city?.name + ' → ' + t.trip?.route?.destination_city?.name) || 'N/A'"></span>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    <span x-text="t.trip?.date ? formatDate(t.trip.date) : ''"></span>
                                    <template x-if="t.trip?.departure_time">
                                        <span x-text="' at ' + formatTime(t.trip.departure_time)"></span>
                                    </template>
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-sm" x-text="t.seat?.seat_label || (t.booking?.passengers?.filter(p => p.seat?.seat_label).map(p => p.seat.seat_label).join(', ')) || '—'"></span>
                                    <button @click="showSeatLayout(t)" class="p-1 text-indigo-500 hover:bg-indigo-50 rounded transition" title="View Seat Layout">
                                        <i class="fas fa-th text-xs"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium"
                                      :class="{
                                          'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': t.status === 'reserved',
                                          'bg-green-50 text-green-700 ring-1 ring-green-600/20': t.status === 'confirmed',
                                          'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20': t.status === 'boarding',
                                          'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20': t.status === 'completed',
                                          'bg-red-50 text-red-700 ring-1 ring-red-600/20': t.status === 'cancelled'
                                      }">
                                    <span class="w-1.5 h-1.5 rounded-full"
                                          :class="{'bg-yellow-500': t.status==='reserved','bg-green-500': t.status==='confirmed','bg-blue-500': t.status==='boarding','bg-gray-400': t.status==='completed','bg-red-500': t.status==='cancelled'}"></span>
                                    <span x-text="t.status.charAt(0).toUpperCase() + t.status.slice(1)"></span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button @click="showQR(t)" class="p-1.5 text-indigo-600 hover:bg-indigo-50 rounded-lg transition" title="View QR Code">
                                        <i class="fas fa-qrcode text-lg"></i>
                                    </button>
                                    <button @click="showBarcode(t)" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="View Barcode">
                                        <i class="fas fa-barcode text-lg"></i>
                                    </button>
                                </div>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <template x-if="t.ticket_pdf_path">
                                    <a :href="'/storage/' + t.ticket_pdf_path" target="_blank" class="text-green-600 hover:text-green-700 p-1.5 inline-block" title="Download PDF">
                                        <i class="fas fa-file-pdf text-lg"></i>
                                    </a>
                                </template>
                                <template x-if="!t.ticket_pdf_path">
                                    <button @click="generatePdf(t)" class="text-gray-400 hover:text-green-600 p-1.5 transition" title="Generate PDF">
                                        <i class="fas fa-file-pdf text-lg"></i>
                                    </button>
                                </template>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-0.5">
                                    <select @change="updateStatus(t, $event.target.value)" class="text-xs border border-gray-200 rounded px-2 py-1 bg-white focus:ring-1 focus:ring-blue-500">
                                        <option value="">Set status</option>
                                        <option value="reserved">Reserved</option>
                                        <option value="confirmed">Confirmed</option>
                                        <option value="boarding">Boarding</option>
                                        <option value="completed">Completed</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!tickets.length">
                        <td colspan="8" class="py-16 text-center text-gray-400">
                            <i class="fas fa-ticket-alt text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No tickets found</p>
                            <p class="text-sm mt-1">Generate tickets from bookings to get started</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- View Ticket Detail Modal --}}
    <div x-show="showTicketDetail" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showTicketDetail = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-ticket-alt text-[#37a000]"></i>
                    <span x-text="detailTicket?.ticket_number"></span>
                </h3>
                <button @click="showTicketDetail = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <template x-if="detailTicket">
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-gray-400 block">Passenger</span>
                            <span class="font-medium" x-text="detailTicket.booking_passenger?.name || 'N/A'"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Phone</span>
                            <span x-text="detailTicket.booking_passenger?.phone || 'N/A'"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Status</span>
                            <span class="font-medium" x-text="detailTicket.status.charAt(0).toUpperCase() + detailTicket.status.slice(1)"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Seat</span>
                            <span x-text="detailTicket.seat?.seat_label || detailTicket.seat?.seat_number || 'N/A'"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-xs text-gray-400 block">Route</span>
                            <span x-text="(detailTicket.trip?.route?.source_city?.name || '?') + ' → ' + (detailTicket.trip?.route?.destination_city?.name || '?')"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Date</span>
                            <span x-text="detailTicket.trip?.date ? formatDate(detailTicket.trip.date) : 'N/A'"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Time</span>
                            <span x-text="detailTicket.trip?.departure_time ? formatTime(detailTicket.trip.departure_time) : 'N/A'"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Issue Date</span>
                            <span x-text="detailTicket.issue_date ? formatDate(detailTicket.issue_date) : 'N/A'"></span>
                        </div>
                        <div>
                            <span class="text-xs text-gray-400 block">Booking</span>
                            <span x-text="detailTicket.booking?.booking_number || 'N/A'"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-xs text-gray-400 block">Boarding Point</span>
                            <span x-text="detailTicket.boarding_point || 'N/A'"></span>
                        </div>
                        <div class="col-span-2">
                            <span class="text-xs text-gray-400 block">Dropping Point</span>
                            <span x-text="detailTicket.dropping_point || 'N/A'"></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-3 border-t border-gray-100">
                        <button @click="showSeatLayout(detailTicket)" class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg text-sm font-medium hover:bg-indigo-100 transition flex-1 text-center">
                            <i class="fas fa-th mr-1"></i> View Seat Layout
                        </button>
                        <template x-if="detailTicket.ticket_pdf_path">
                            <a :href="'/storage/' + detailTicket.ticket_pdf_path" target="_blank"
                               class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition flex-1 text-center">
                                <i class="fas fa-file-pdf mr-1"></i> Download PDF
                            </a>
                        </template>
                        <template x-if="!detailTicket.ticket_pdf_path">
                            <button @click="generatePdf(detailTicket)" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-medium hover:bg-green-700 transition flex-1 text-center">
                                <i class="fas fa-file-pdf mr-1"></i> Generate PDF
                            </button>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- QR Code Modal --}}
    <div x-show="showQRModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showQRModal = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-qrcode text-indigo-500 mr-2"></i>QR Code</h3>
                <button @click="showQRModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm font-semibold text-gray-800 mb-3" x-text="qrTicket?.ticket_number"></p>
                <div class="inline-block p-4 bg-white border-2 border-gray-100 rounded-xl" id="qrContainer">
                    <div id="qrcode"></div>
                </div>
                <p class="text-xs text-gray-400 mt-3">Scan to verify ticket</p>
                <button @click="downloadQR()" class="mt-4 px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                    <i class="fas fa-download mr-1"></i> Download QR
                </button>
            </div>
        </div>
    </div>

    {{-- Barcode Modal --}}
    <div x-show="showBarcodeModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showBarcodeModal = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-barcode text-blue-500 mr-2"></i>Barcode</h3>
                <button @click="showBarcodeModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <div class="p-6 text-center">
                <p class="text-sm font-semibold text-gray-800 mb-3" x-text="barcodeTicket?.ticket_number"></p>
                <div class="inline-block p-4 bg-white border-2 border-gray-100 rounded-xl">
                    <svg id="barcodeSvg"></svg>
                </div>
                <p class="text-xs text-gray-400 mt-3" x-text="barcodeTicket?.ticket_number"></p>
            </div>
        </div>
    </div>

    {{-- Seat Layout Modal --}}
    <div x-show="showLayoutModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showLayoutModal = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-th text-indigo-500"></i>
                    <span x-text="layoutData?.layout?.name || 'Seat Layout'"></span>
                </h3>
                <button @click="showLayoutModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <div class="p-6">
                <template x-if="!layoutData">
                    <div class="text-center py-8 text-gray-400"><i class="fas fa-spinner fa-spin text-2xl"></i><p class="mt-2">Loading layout...</p></div>
                </template>
                <template x-if="layoutData">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                            <div class="text-sm text-gray-500">
                                <span class="font-medium" x-text="layoutData.layout.layout_type"></span>
                                · <span x-text="layoutRows.length + ' rows × ' + layoutAllCols.length + ' cols'"></span>
                                · <span x-text="layoutData.layout.total_seats + ' seats'"></span>
                            </div>
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-green-100 border border-green-300 inline-block"></span> Available</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-red-100 border border-red-300 inline-block"></span> Booked</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-indigo-500 inline-block"></span> This Ticket</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-100 border border-amber-300 inline-block"></span> VIP</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-pink-100 border border-pink-300 inline-block"></span> Female</span>
                                <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-purple-100 border border-purple-300 inline-block"></span> Disabled</span>
                            </div>
                        </div>
                        <template x-if="layoutData.layout.deck_count > 1">
                            <div class="flex gap-2 mb-4 justify-center">
                                <button @click="layoutDeck='lower'" class="px-5 py-2 text-sm rounded-xl font-semibold transition shadow-sm"
                                        :class="layoutDeck==='lower' ? 'bg-indigo-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                    <i class="fas fa-bed mr-1.5"></i> Lower Deck
                                </button>
                                <button @click="layoutDeck='upper'" class="px-5 py-2 text-sm rounded-xl font-semibold transition shadow-sm"
                                        :class="layoutDeck==='upper' ? 'bg-indigo-500 text-white shadow-md' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'">
                                    <i class="fas fa-bed mr-1.5"></i> Upper Deck
                                </button>
                            </div>
                        </template>
                        <div class="flex justify-center p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div x-show="layoutAllCols.length">
                                <div class="flex flex-col items-center mb-4">
                                    <div class="text-[10px] font-bold text-indigo-400 uppercase tracking-[0.2em] mb-1.5 bg-indigo-50/60 px-5 py-1 rounded-full">⟵ Front ⟶</div>
                                    <div class="w-14 h-14 rounded-full bg-amber-50 border-2 border-amber-200 flex items-center justify-center text-amber-500 shadow-sm">
                                        <svg viewBox="0 0 12 12" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="4" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="6" cy="6" r="1" fill="currentColor"/></svg>
                                    </div>
                                    <span class="text-[10px] font-semibold text-amber-600 mt-1 uppercase tracking-wide">Driver</span>
                                </div>
                                <div class="flex justify-center gap-0">
                                    <template x-for="col in layoutLeftCols" :key="'l'+col">
                                        <div class="flex flex-col items-center gap-2 px-1.5">
                                            <template x-for="row in layoutRows" :key="'r'+row">
                                                <template x-for="s in layoutSeatsAt(row, col)" :key="s.id">
                                                    <div class="w-[68px] flex flex-col items-center justify-center rounded-xl text-[10px] font-bold border-2 py-2 select-none"
                                                         :class="layoutSeatClasses(s)" :title="s.seat_label + ' (' + (s.seat_type||'').replace('_',' ') + ')'">
                                                        <svg viewBox="0 0 16 16" class="w-5 h-5 mx-auto" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                        <span class="mt-0.5 leading-none" x-text="s.seat_label"></span>
                                                    </div>
                                                </template>
                                            </template>
                                        </div>
                                    </template>
                                    <div class="w-10 flex flex-col items-center justify-center text-gray-300 select-none">
                                        <div class="h-full flex items-center">
                                            <span class="text-[10px] font-medium tracking-[0.3em] -rotate-90 whitespace-nowrap text-gray-300">AISLE</span>
                                        </div>
                                    </div>
                                    <template x-for="col in layoutRightCols" :key="'r'+col">
                                        <div class="flex flex-col items-center gap-2 px-1.5">
                                            <template x-for="row in layoutRows" :key="'r'+row">
                                                <template x-for="s in layoutSeatsAt(row, col)" :key="s.id">
                                                    <div class="w-[68px] flex flex-col items-center justify-center rounded-xl text-[10px] font-bold border-2 py-2 select-none"
                                                         :class="layoutSeatClasses(s)" :title="s.seat_label + ' (' + (s.seat_type||'').replace('_',' ') + ')'">
                                                        <svg viewBox="0 0 16 16" class="w-5 h-5 mx-auto" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                        <span class="mt-0.5 leading-none" x-text="s.seat_label"></span>
                                                    </div>
                                                </template>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                                <div class="text-[10px] font-bold text-gray-300 uppercase tracking-[0.2em] mt-4 text-center">⟵ Back ⟶</div>
                            </div>
                            <div x-show="!layoutAllCols.length" class="py-8 text-gray-400 text-center">
                                <i class="fas fa-chair text-3xl mb-2 block text-gray-200"></i>
                                <p class="text-sm">No seats in this layout</p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Generate Tickets Modal --}}
    <div x-show="showGenerate" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showGenerate = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-ticket-alt text-[#37a000] mr-2"></i>Generate Tickets</h3>
                <button @click="showGenerate = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <div class="p-6">
                <p class="text-sm text-gray-500 mb-4">Select a paid booking to generate one ticket for the entire booking. Only paid bookings are shown.</p>
                <div class="relative mb-4">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="bookingSearch" @input.debounce="loadBookings()" placeholder="Search booking # or contact name..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="max-h-60 overflow-y-auto border border-gray-200 rounded-lg divide-y divide-gray-100">
                    <template x-for="b in bookingOptions" :key="b.id">
                            <div class="flex items-center justify-between px-4 py-3 hover:bg-gray-50">
                                <div>
                                    <p class="text-sm font-medium text-gray-800" x-text="b.booking_number"></p>
                                    <p class="text-xs text-gray-400">
                                        <span x-text="b.contact_name"></span>
                                        <span class="mx-1">·</span>
                                        <span x-text="b.passenger_count + ' passenger(s)'"></span>
                                        <template x-if="b.booking_ticket_count > 0">
                                            <span class="text-green-600"> · Ticket issued</span>
                                        </template>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span x-show="b.booking_ticket_count > 0" class="text-xs text-green-600"><i class="fas fa-check-circle"></i> Issued</span>
                                    <button @click="generateFromBooking(b.id)" class="text-xs bg-[#37a000] text-white px-3 py-1.5 rounded-lg hover:bg-[#2d8500] transition"
                                            :disabled="b.booking_ticket_count > 0"
                                            :class="b.booking_ticket_count > 0 ? 'opacity-40 cursor-not-allowed' : ''">
                                        <i class="fas fa-ticket-alt mr-1"></i> Generate
                                    </button>
                                </div>
                            </div>
                    </template>
                    <div x-show="!bookingOptions.length" class="py-8 text-center text-gray-400 text-sm">
                        <i class="fas fa-inbox text-2xl mb-2 block text-gray-200"></i>
                        <p>No bookings available</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
function ticketsData() {
    return {
        tickets: [], stats: [], bookingOptions: [], selected: [],
        search: '', statusFilter: '', dateFrom: '', dateTo: '',
        showTicketDetail: false, detailTicket: null,
        showQRModal: false, showBarcodeModal: false, showGenerate: false,
        showLayoutModal: false, layoutData: null, layoutDeck: 'lower',
        qrTicket: null, barcodeTicket: null, bookingSearch: '',
        _qrInstance: null,

        async init() {
            await Promise.all([this.loadTickets(), this.loadStats()]);
        },

        async loadStats() {
            const d = await apiFetch('/tickets/stats');
            if (d?.success) {
                this.stats = [
                    { key: '', count: d.data.total, label: 'Total', icon: 'fas fa-ticket-alt', color: '#6b7280' },
                    { key: 'reserved', count: d.data.reserved, label: 'Reserved', icon: 'fas fa-clock', color: '#eab308' },
                    { key: 'confirmed', count: d.data.confirmed, label: 'Confirmed', icon: 'fas fa-check-circle', color: '#22c55e' },
                    { key: 'boarding', count: d.data.boarding, label: 'Boarding', icon: 'fas fa-door-open', color: '#3b82f6' },
                    { key: 'completed', count: d.data.completed, label: 'Completed', icon: 'fas fa-flag-checkered', color: '#6b7280' },
                    { key: 'cancelled', count: d.data.cancelled, label: 'Cancelled', icon: 'fas fa-times-circle', color: '#ef4444' },
                    { key: '', label: 'Today', count: d.data.today, icon: 'fas fa-calendar-day', color: '#8b5cf6' },
                    { key: '', label: 'PDFs', count: d.data.with_pdf, icon: 'fas fa-file-pdf', color: '#16a34a' },
                ];
            }
        },

        async loadTickets() {
            let url = '/tickets?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            const d = await apiFetch(url);
            this.tickets = d?.data || [];
        },

        toggleAll(e) {
            this.selected = e.target.checked ? this.tickets.map(t => t.id) : [];
        },

        async viewTicket(t) {
            const d = await apiFetch('/tickets/' + t.id);
            if (d?.success) { this.detailTicket = d.data; this.showTicketDetail = true; }
        },

        async updateStatus(t, status) {
            if (!status) return;
            const d = await apiFetch('/tickets/' + t.id + '/status', {
                method: 'PUT', body: JSON.stringify({ status })
            });
            if (d?.success) { await this.loadTickets(); await this.loadStats(); }
            else alert(d?.message || 'Error updating status');
        },

        async bulkStatus(status) {
            if (!this.selected.length) return;
            const d = await apiFetch('/tickets/bulk-status', {
                method: 'POST', body: JSON.stringify({ ids: this.selected, status })
            });
            if (d?.success) { this.selected = []; await this.loadTickets(); await this.loadStats(); }
            else alert(d?.message || 'Error updating tickets');
        },

        showQR(t) {
            this.qrTicket = t;
            this.showQRModal = true;
            this.$nextTick(() => {
                const el = document.getElementById('qrcode');
                el.innerHTML = '';
                try {
                    let data = t.qr_code;
                    if (data && typeof data === 'object') data = JSON.stringify(data);
                    if (!data) data = t.ticket_number;
                    new QRCode(el, { text: data, width: 180, height: 180, colorDark: '#1a1a2e', colorLight: '#ffffff' });
                } catch(e) { el.innerHTML = '<p class="text-gray-400 p-4">QR data unavailable</p>'; }
            });
        },

        downloadQR() {
            const canvas = document.querySelector('#qrcode canvas');
            if (!canvas) return;
            const link = document.createElement('a');
            link.download = 'QR-' + (this.qrTicket?.ticket_number || 'ticket') + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        },

        showBarcode(t) {
            this.barcodeTicket = t;
            this.showBarcodeModal = true;
            this.$nextTick(() => {
                try {
                    JsBarcode('#barcodeSvg', t.barcode || t.ticket_number, {
                        format: 'CODE128', width: 2, height: 80,
                        displayValue: true, fontSize: 14, margin: 10,
                        background: '#ffffff', lineColor: '#1a1a2e'
                    });
                } catch(e) {}
            });
        },

        async generatePdf(t) {
            const d = await apiFetch('/tickets/' + t.id + '/pdf', { method: 'POST' });
            if (d?.success) {
                t.ticket_pdf_path = d.data.pdf_path;
                await this.loadStats();
                if (t.id === this.detailTicket?.id) {
                    this.detailTicket.ticket_pdf_path = d.data.pdf_path;
                }
                window.open('/storage/' + d.data.pdf_path, '_blank');
            } else alert(d?.message || 'Error generating PDF');
        },

        async openGenerateModal() {
            this.showGenerate = true;
            this.bookingSearch = '';
            await this.loadBookings();
        },

        async loadBookings() {
            let url = '/tickets/bookings';
            if (this.bookingSearch) url += '?search=' + encodeURIComponent(this.bookingSearch);
            const d = await apiFetch(url);
            this.bookingOptions = d?.data || [];
        },

        async generateFromBooking(bookingId) {
            const d = await apiFetch('/tickets/generate-from-booking', {
                method: 'POST', body: JSON.stringify({ booking_id: bookingId })
            });
            if (d?.success) {
                await this.loadTickets();
                await this.loadStats();
                await this.loadBookings();
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message || 'Tickets generated!', type: 'success' } }));
            } else {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Error generating tickets', type: 'error' } }));
            }
        },

        async showSeatLayout(t) {
            this.showLayoutModal = true;
            this.layoutData = null;
            this.layoutDeck = 'lower';
            const d = await apiFetch('/tickets/' + t.id + '/layout');
            if (d?.success) {
                this.layoutData = d.data;
                const decks = [...new Set((d.data.seats || []).map(s => s.deck))];
                if (decks.length > 0) this.layoutDeck = decks[0];
            } else {
                this.showLayoutModal = false;
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Failed to load layout', type: 'error' } }));
            }
        },

        get layoutRows() {
            if (!this.layoutData?.seats) return [];
            const rows = new Set();
            this.layoutSeatsFiltered.forEach(s => rows.add(parseInt(s.row_number)));
            return Array.from(rows).sort((a,b) => a-b);
        },
        get layoutAllCols() {
            if (!this.layoutData?.seats) return [];
            const cols = new Set();
            this.layoutSeatsFiltered.forEach(s => cols.add(parseInt(s.column_number)));
            return Array.from(cols).sort((a,b) => a-b);
        },
        get layoutLeftCols() {
            const c = this.layoutAllCols;
            return c.slice(0, Math.ceil(c.length / 2));
        },
        get layoutRightCols() {
            const c = this.layoutAllCols;
            return c.slice(Math.ceil(c.length / 2));
        },
        get layoutSeatsFiltered() {
            if (!this.layoutData?.seats) return [];
            return this.layoutData.seats.filter(s => !this.layoutData.layout.deck_count || this.layoutData.layout.deck_count <= 1 || s.deck === this.layoutDeck);
        },
        layoutSeatsAt(row, col) {
            if (!this.layoutData?.seats) return [];
            return this.layoutSeatsFiltered.filter(s => parseInt(s.row_number) === parseInt(row) && parseInt(s.column_number) === parseInt(col));
        },
        layoutSeatClasses(s) {
            if (s.is_booked && !s.is_ticket_seat) return 'bg-red-100 border-red-300 text-red-500 cursor-not-allowed opacity-60';
            if (s.is_ticket_seat) return 'bg-indigo-500 border-indigo-600 text-white shadow-md scale-105';
            if (s.seat_type === 'vip' || s.seat_type === 'vip_reserved') return 'bg-amber-100 border-amber-300 text-amber-700';
            if (s.seat_type === 'female' || s.seat_type === 'female_reserved') return 'bg-pink-100 border-pink-300 text-pink-600';
            if (s.seat_type === 'disabled' || s.seat_type === 'disabled_reserved') return 'bg-purple-100 border-purple-300 text-purple-700';
            if (s.is_active === false || s.is_active === 0) return 'border-gray-200 bg-gray-50 text-gray-400 opacity-40';
            return 'bg-green-50 border-green-300 text-green-700';
        }
    }
}
</script>
@endpush
@endsection