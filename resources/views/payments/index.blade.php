@extends('layouts.app')
@section('content')
<div x-data="paymentsData()" x-init="init()" x-cloak>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#22c55e">
                <i class="fas fa-credit-card"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800" x-text="stats.total_payments"></p>
                <p class="text-xs text-gray-400">Total Payments</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#3b82f6">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.total_amount || 0)"></p>
                <p class="text-xs text-gray-400">Total Revenue</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#8b5cf6">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.today_amount || 0)"></p>
                <p class="text-xs text-gray-400">Today's Collections</p>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#ef4444">
                <i class="fas fa-clock"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800" x-text="stats.pending"></p>
                <p class="text-xs text-gray-400">Pending Payments</p>
            </div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap items-center">
                <div class="relative flex-1 min-w-[180px] max-w-sm">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadPayments()" placeholder="Search transaction, booking, customer..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadPayments()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="failed">Failed</option>
                    <option value="refunded">Refunded</option>
                    <option value="partially_refunded">Partial Refund</option>
                </select>
                <select x-model="gatewayFilter" @change="loadPayments()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">All Methods</option>
                    <option value="cash">Cash</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                    <option value="sslcommerz">SSLCommerz</option>
                    <option value="stripe">Stripe</option>
                    <option value="paypal">PayPal</option>
                </select>
                <input type="date" x-model="dateFrom" @change="loadPayments()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="From">
                <input type="date" x-model="dateTo" @change="loadPayments()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="To">
                <button @click="openRecordPayment()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 transition shadow-sm ml-auto">
                    <i class="fas fa-plus"></i> Record Payment
                </button>
            </div>
        </div>
    </div>

    {{-- Payments Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction / Booking</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="p in payments" :key="p.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4">
                                <span class="font-medium text-gray-900 text-xs font-mono" x-text="p.transaction_id || '—'"></span>
                                <div class="text-xs text-gray-400" x-text="p.booking?.booking_number || '—'"></div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-gray-800 font-medium" x-text="p.booking?.contact_name || '—'"></span>
                                <div class="text-xs text-gray-400" x-text="p.booking?.contact_phone || ''"></div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full capitalize"
                                      :class="{'bg-green-50 text-green-700': p.payment_method==='bkash','bg-red-50 text-red-700': p.payment_method==='nagad','bg-purple-50 text-purple-700': p.payment_method==='rocket','bg-blue-50 text-blue-700': p.payment_method==='sslcommerz','bg-cyan-50 text-cyan-700': p.payment_method==='payoneer','bg-indigo-50 text-indigo-700': p.payment_method==='paypal','bg-gray-100 text-gray-700': p.payment_method==='cash'}"
                                      x-text="p.payment_method"></span>
                            </td>
                            <td class="py-3 px-4 text-right font-semibold text-gray-800" x-text="formatCurrency(p.amount)"></td>
                            <td class="py-3 px-4 text-center">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium"
                                      :class="{'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-200': p.status==='pending','bg-green-50 text-green-700 ring-1 ring-green-200': p.status==='completed','bg-red-50 text-red-700 ring-1 ring-red-200': p.status==='failed','bg-gray-50 text-gray-600 ring-1 ring-gray-200': p.status==='refunded','bg-orange-50 text-orange-700 ring-1 ring-orange-200': p.status==='partially_refunded'}">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-yellow-500': p.status==='pending','bg-green-500': p.status==='completed','bg-red-500': p.status==='failed','bg-gray-400': p.status==='refunded','bg-orange-500': p.status==='partially_refunded'}"></span>
                                    <span x-text="p.status.replace('_',' ').replace(/\b\w/g, l=>l.toUpperCase())"></span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-xs text-gray-500" x-text="p.created_at ? formatDate(p.created_at) : '—'"></td>
                            <td class="py-3 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="viewPayment(p)" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="View"><i class="fas fa-eye"></i></button>
                                    <a :href="'/bookings?search=' + (p.booking?.booking_number || '')" class="p-1.5 text-purple-600 hover:bg-purple-50 rounded-lg" title="View Booking"><i class="fas fa-external-link-alt"></i></a>
                                    <template x-if="p.status === 'pending'">
                                        <button @click="verifyPayment(p)" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Verify"><i class="fas fa-check-circle"></i></button>
                                    </template>
                                    <template x-if="p.status === 'completed' || p.status === 'partially_refunded'">
                                        <button @click="openRefundForm(p)" class="p-1.5 text-orange-600 hover:bg-orange-50 rounded-lg" title="Refund"><i class="fas fa-undo-alt"></i></button>
                                    </template>
                                    <template x-if="p.status === 'pending'">
                                        <button @click="markFailed(p)" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg" title="Mark Failed"><i class="fas fa-times-circle"></i></button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!payments.length">
                        <td colspan="7" class="py-16 text-center text-gray-400">
                            <i class="fas fa-credit-card text-4xl mb-3 block text-gray-200"></i>
                            <p class="font-medium">No payments found</p>
                            <p class="text-sm mt-1">Record a payment from a booking to get started</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Record Payment Modal --}}
    <div x-show="showRecordModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showRecordModal = false">
        <div x-show="showRecordModal" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-credit-card text-[#37a000]"></i> Record Payment</h3>
                <button @click="showRecordModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <form @submit.prevent="submitRecordPayment" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Search Booking *</label>
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                        <input type="text" x-model="bookingSearch" @input.debounce="searchBookings()" placeholder="Booking # or customer name..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div x-show="bookingResults.length" class="mt-2 border border-gray-200 rounded-lg max-h-40 overflow-y-auto">
                        <template x-for="b in bookingResults" :key="b.id">
                            <div class="px-3 py-2 hover:bg-gray-50 cursor-pointer flex items-center justify-between text-sm"
                                 @click="selectBooking(b)"
                                 :class="recordForm.booking_id === b.id ? 'bg-blue-50' : ''">
                                <div>
                                    <span class="font-mono font-medium text-gray-800" x-text="b.booking_number"></span>
                                    <span class="text-gray-500 ml-2" x-text="b.contact_name"></span>
                                </div>
                                <span class="text-xs text-gray-400" x-text="'Amount: ' + formatCurrency(b.net_amount)"></span>
                            </div>
                        </template>
                    </div>
                    <template x-if="recordForm.booking_id">
                        <div class="mt-2 bg-green-50 border border-green-200 rounded-lg px-3 py-2 text-sm flex items-center justify-between">
                            <span class="text-green-800" x-text="'Selected: ' + (recordBooking?.booking_number || '') + ' — ' + (recordBooking?.contact_name || '')"></span>
                            <button type="button" @click="recordForm.booking_id = null; recordBooking = null" class="text-red-500 hover:text-red-700"><i class="fas fa-times"></i></button>
                        </div>
                    </template>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Payment Method *</label>
                        <select x-model="recordForm.method" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select</option>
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
                        <input type="number" step="0.01" min="0" x-model="recordForm.amount" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showRecordModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#37a000] text-white rounded-lg text-sm font-medium hover:bg-[#2d8500] transition shadow-sm" :disabled="submitting">
                        <i class="fas fa-check mr-1"></i>
                        <span x-text="submitting ? 'Processing...' : 'Confirm Payment'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- View Payment Modal --}}
    <div x-show="showViewModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showViewModal = false">
        <div x-show="showViewModal" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-info-circle text-blue-600"></i> Payment Details</h3>
                <button @click="showViewModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <template x-if="viewPaymentData">
                <div class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4 text-sm bg-gray-50 rounded-xl p-4">
                        <div><span class="text-xs text-gray-400 block">Transaction ID</span><span class="font-mono font-medium" x-text="viewPaymentData.transaction_id || '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Status</span><span class="font-medium capitalize" x-text="viewPaymentData.status.replace('_',' ')"></span></div>
                        <div><span class="text-xs text-gray-400 block">Booking</span><span class="font-medium" x-text="viewPaymentData.booking?.booking_number || '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Customer</span><span class="font-medium" x-text="viewPaymentData.booking?.contact_name || '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Amount</span><span class="font-semibold text-lg" x-text="formatCurrency(viewPaymentData.amount)"></span></div>
                        <div><span class="text-xs text-gray-400 block">Method</span><span class="font-medium capitalize" x-text="viewPaymentData.payment_method"></span></div>
                        <div><span class="text-xs text-gray-400 block">Date</span><span x-text="viewPaymentData.created_at ? formatDate(viewPaymentData.created_at) : '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Paid At</span><span x-text="viewPaymentData.paid_at ? formatDate(viewPaymentData.paid_at) : '—'"></span></div>
                        <div class="col-span-2"><span class="text-xs text-gray-400 block">Processed By</span><span x-text="viewPaymentData.user?.name || '—'"></span></div>
                        <div class="col-span-2" x-show="viewPaymentData.gateway_transaction_id">
                            <span class="text-xs text-gray-400 block">Gateway Transaction ID</span>
                            <span class="font-mono text-xs" x-text="viewPaymentData.gateway_transaction_id"></span>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button @click="showViewModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Close</button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Refund Modal --}}
    <div x-show="showRefundModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showRefundModal = false">
        <div x-show="showRefundModal" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-undo-alt text-orange-600"></i> Refund Payment</h3>
                <button @click="showRefundModal = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <form @submit.prevent="submitRefund" class="p-6 space-y-4">
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-3 text-sm">
                    <p class="text-orange-700">Refunding payment for booking <strong x-text="refundPayment?.booking?.booking_number"></strong></p>
                    <p class="text-orange-600 text-xs mt-1">Amount: <span x-text="formatCurrency(refundPayment?.amount)"></span></p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Refund Amount *</label>
                    <input type="number" step="0.01" min="0" :max="refundPayment?.amount" x-model="refundForm.amount" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-orange-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Reason *</label>
                    <textarea x-model="refundForm.reason" required rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-orange-500"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showRefundModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg text-sm font-medium hover:bg-orange-700 transition shadow-sm" :disabled="submitting">
                        <span x-text="submitting ? 'Processing...' : 'Issue Refund'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function paymentsData() {
    return {
        payments: [], stats: { total_payments: 0, total_amount: 0, today_amount: 0, pending: 0 },
        search: '', statusFilter: '', gatewayFilter: '', dateFrom: '', dateTo: '',
        showRecordModal: false, showViewModal: false, showRefundModal: false,
        submitting: false,
        recordForm: { booking_id: null, method: 'cash', amount: 0 },
        recordBooking: null, bookingSearch: '', bookingResults: [],
        viewPaymentData: null, refundPayment: null,
        refundForm: { amount: 0, reason: '' },

        async init() {
            await Promise.all([this.loadPayments(), this.loadStats()]);
        },

        async loadStats() {
            const d = await apiFetch('/online-payments/stats');
            if (d?.success) this.stats = d.data;
        },

        async loadPayments() {
            let url = '/online-payments/payments?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.gatewayFilter) url += '&payment_method=' + this.gatewayFilter;
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            const d = await apiFetch(url);
            this.payments = d?.data || [];
        },

        async searchBookings() {
            if (!this.bookingSearch.trim()) { this.bookingResults = []; return; }
            const d = await apiFetch('/bookings?per_page=10&search=' + encodeURIComponent(this.bookingSearch));
            this.bookingResults = d?.data || [];
        },

        selectBooking(b) {
            this.recordForm.booking_id = b.id;
            this.recordBooking = b;
            this.recordForm.amount = parseFloat(b.net_amount) || 0;
            this.bookingResults = [];
            this.bookingSearch = b.booking_number + ' — ' + b.contact_name;
        },

        openRecordPayment() {
            this.recordForm = { booking_id: null, method: 'cash', amount: 0 };
            this.recordBooking = null;
            this.bookingSearch = '';
            this.bookingResults = [];
            this.submitting = false;
            this.showRecordModal = true;
        },

        async submitRecordPayment() {
            if (!this.recordForm.booking_id || !this.recordForm.method || !this.recordForm.amount) return;
            this.submitting = true;
            const init = await apiFetch('/payments/initiate', { method: 'POST', body: JSON.stringify({
                booking_id: this.recordForm.booking_id,
                amount: this.recordForm.amount,
                payment_method: this.recordForm.method,
            })});
            if (!init?.success) {
                this.submitting = false;
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: init?.message || 'Failed to initiate payment', type: 'error' } }));
                return;
            }
            const verify = await apiFetch('/payments/verify', { method: 'POST', body: JSON.stringify({
                payment_id: init.data.payment.id,
                gateway_transaction_id: 'MANUAL-' + Date.now(),
                status: 'completed',
            })});
            this.submitting = false;
            if (verify?.success) {
                this.showRecordModal = false;
                await this.loadPayments();
                await this.loadStats();
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: 'Payment recorded successfully', type: 'success' } }));
            } else {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: verify?.message || 'Payment verification failed', type: 'error' } }));
            }
        },

        async viewPayment(p) {
            const d = await apiFetch('/online-payments/payments/' + p.id);
            if (d?.success) { this.viewPaymentData = d.data; this.showViewModal = true; }
        },

        async verifyPayment(p) {
            if (!confirm('Verify this payment as completed?')) return;
            const d = await apiFetch('/online-payments/payments/' + p.id + '/verify', { method: 'POST' });
            if (d?.success) { await this.loadPayments(); await this.loadStats(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Error', type: 'error' } }));
        },

        async markFailed(p) {
            if (!confirm('Mark this payment as failed?')) return;
            const d = await apiFetch('/online-payments/payments/' + p.id + '/fail', { method: 'POST' });
            if (d?.success) { await this.loadPayments(); await this.loadStats(); this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Error', type: 'error' } }));
        },

        openRefundForm(p) {
            this.refundPayment = p;
            this.refundForm = { amount: parseFloat(p.amount) || 0, reason: '' };
            this.submitting = false;
            this.showRefundModal = true;
        },

        async submitRefund() {
            if (!this.refundForm.amount || !this.refundForm.reason) return;
            this.submitting = true;
            const d = await apiFetch('/payments/refund', { method: 'POST', body: JSON.stringify({
                payment_id: this.refundPayment.id,
                amount: this.refundForm.amount,
                reason: this.refundForm.reason,
            })});
            this.submitting = false;
            if (d?.success) {
                this.showRefundModal = false;
                await this.loadPayments();
                await this.loadStats();
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } }));
            } else {
                this.$root.dispatchEvent(new CustomEvent('toast', { detail: { message: d?.message || 'Refund failed', type: 'error' } }));
            }
        },

        formatCurrency(n) { return '৳' + (parseFloat(n)||0).toFixed(2); },
        formatDate(d) {
            if (!d) return '—';
            const dt = new Date(d);
            return dt.toLocaleDateString('en-BD', { day: '2-digit', month: 'short', year: 'numeric' });
        }
    }
}
</script>
@endpush
@endsection
