@extends('layouts.app')
@section('content')
<div x-data="onlinePaymentsData()" x-init="init()" x-cloak>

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
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm cursor-pointer" @click="activeTab = 'refunds'">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#ef4444">
                <i class="fas fa-undo-alt"></i>
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800" x-text="stats.pending_refunds"></p>
                <p class="text-xs text-gray-400">Pending Refunds</p>
            </div>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
        <div class="flex border-b border-gray-200">
            <button @click="activeTab = 'payments'" class="px-5 py-3 text-sm font-medium transition border-b-2"
                    :class="activeTab === 'payments' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                <i class="fas fa-credit-card mr-1.5"></i> Payments
            </button>
            <button @click="activeTab = 'refunds'" class="px-5 py-3 text-sm font-medium transition border-b-2"
                    :class="activeTab === 'refunds' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                <i class="fas fa-undo-alt mr-1.5"></i> Refunds
                <span x-show="stats.pending_refunds > 0" class="ml-1.5 px-1.5 py-0.5 text-[10px] bg-red-100 text-red-600 rounded-full" x-text="stats.pending_refunds"></span>
            </button>
            <button @click="activeTab = 'gateways'" class="px-5 py-3 text-sm font-medium transition border-b-2"
                    :class="activeTab === 'gateways' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                <i class="fas fa-cogs mr-1.5"></i> Gateways
            </button>
            <button @click="activeTab = 'transactions'" class="px-5 py-3 text-sm font-medium transition border-b-2"
                    :class="activeTab === 'transactions' ? 'border-[#37a000] text-[#37a000]' : 'border-transparent text-gray-500 hover:text-gray-700'">
                <i class="fas fa-exchange-alt mr-1.5"></i> Transactions
            </button>
        </div>

        {{-- Toolbar --}}
        <div x-show="activeTab !== 'gateways'" class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap items-center">
                <div class="relative flex-1 min-w-[180px] max-w-sm">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadData()" placeholder="Search..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                    <option value="">All Status</option>
                    <template x-if="activeTab === 'payments'">
                        <><option value="pending">Pending</option><option value="completed">Completed</option><option value="failed">Failed</option><option value="refunded">Refunded</option><option value="partially_refunded">Partial Refund</option></>
                    </template>
                    <template x-if="activeTab === 'refunds'">
                        <><option value="pending">Pending</option><option value="completed">Completed</option><option value="rejected">Rejected</option></>
                    </template>
                    <template x-if="activeTab === 'transactions'">
                        <><option value="pending">Pending</option><option value="completed">Completed</option><option value="webhook_received">Webhook</option><option value="failed">Failed</option></>
                    </template>
                </select>
                <select x-model="gatewayFilter" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" x-show="activeTab !== 'refunds'">
                    <option value="">All Gateways</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="rocket">Rocket</option>
                    <option value="sslcommerz">SSLCommerz</option>
                    <option value="payoneer">Payoneer</option>
                    <option value="paypal">PayPal</option>
                </select>
                <input type="date" x-model="dateFrom" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="From">
                <input type="date" x-model="dateTo" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" title="To">
            </div>
        </div>

        {{-- Payments Table --}}
        <div x-show="activeTab === 'payments'" class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-100 bg-gray-50/80">
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Transaction / Booking</th>
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Gateway</th>
                    <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="p in payments" :key="p.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4">
                                <span class="font-medium text-gray-900 text-xs font-mono" x-text="p.transaction_id || '—'"></span>
                                <div class="text-xs text-gray-400" x-text="p.booking?.booking_number + ' · ' + (p.booking?.contact_name || '')"></div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full capitalize"
                                      :class="{'bg-green-50 text-green-700': p.payment_method==='bkash','bg-red-50 text-red-700': p.payment_method==='nagad','bg-purple-50 text-purple-700': p.payment_method==='rocket','bg-blue-50 text-blue-700': p.payment_method==='sslcommerz','bg-cyan-50 text-cyan-700': p.payment_method==='payoneer','bg-indigo-50 text-indigo-700': p.payment_method==='paypal'}"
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
                    <tr x-show="!payments.length"><td colspan="6" class="py-16 text-center text-gray-400"><i class="fas fa-credit-card text-4xl mb-3 block text-gray-200"></i><p class="font-medium">No payments found</p></td></tr>
                </tbody>
            </table>
        </div>

        {{-- Refunds Table --}}
        <div x-show="activeTab === 'refunds'" class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-100 bg-gray-50/80">
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Booking</th>
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Reason</th>
                    <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Processed By</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="r in refunds" :key="r.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4">
                                <span class="font-medium text-gray-800 text-xs" x-text="r.booking?.booking_number || 'N/A'"></span>
                                <div class="text-xs text-gray-400" x-text="'Via: ' + (r.payment?.payment_method || 'N/A')"></div>
                            </td>
                            <td class="py-3 px-4 text-xs text-gray-600 max-w-[200px] truncate" x-text="r.reason"></td>
                            <td class="py-3 px-4 text-right font-semibold text-gray-800" x-text="formatCurrency(r.amount)"></td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium"
                                      :class="{'bg-yellow-50 text-yellow-700': r.status==='pending','bg-green-50 text-green-700': r.status==='completed','bg-red-50 text-red-700': r.status==='rejected'}">
                                    <span x-text="r.status.charAt(0).toUpperCase() + r.status.slice(1)"></span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-gray-500" x-text="r.processor?.name || '—'"></td>
                            <td class="py-3 px-4 text-center text-xs text-gray-500" x-text="r.created_at ? formatDate(r.created_at) : '—'"></td>
                            <td class="py-3 px-4 text-right">
                                <template x-if="r.status === 'pending'">
                                    <div class="flex items-center justify-end gap-1">
                                        <button @click="processRefund(r)" class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded hover:bg-green-200">Approve</button>
                                        <button @click="rejectRefund(r)" class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200">Reject</button>
                                    </div>
                                </template>
                                <span x-show="r.status !== 'pending'" class="text-xs text-gray-400">—</span>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!refunds.length"><td colspan="7" class="py-16 text-center text-gray-400"><i class="fas fa-undo-alt text-4xl mb-3 block text-gray-200"></i><p class="font-medium">No refunds found</p></td></tr>
                </tbody>
            </table>
        </div>

        {{-- Gateways Tab --}}
        <div x-show="activeTab === 'gateways'" class="p-5">
            <div class="grid gap-4 md:grid-cols-2">
                <template x-for="g in gateways" :key="g.id">
                    <div class="border border-gray-200 rounded-xl p-5 hover:shadow-sm transition">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white text-lg font-bold"
                                     :class="{'bg-pink-500': g.code==='bkash','bg-orange-500': g.code==='nagad','bg-purple-600': g.code==='rocket','bg-red-500': g.code==='sslcommerz','bg-cyan-600': g.code==='payoneer','bg-blue-600': g.code==='paypal'}">
                                    <span x-text="g.name.charAt(0)"></span>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900" x-text="g.name"></h4>
                                    <span class="text-xs text-gray-400" x-text="g.type === 'bangladeshi' ? '🇧🇩 Bangladesh' : '🌍 International'"></span>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" :checked="g.is_active" @change="toggleGateway(g)" class="sr-only peer">
                                <div class="w-9 h-5 bg-gray-200 rounded-full peer peer-checked:bg-[#37a000] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
                            </label>
                        </div>

                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Mode</span>
                                <button @click="toggleTestMode(g)" class="text-xs px-2.5 py-1 rounded-full font-medium"
                                        :class="g.is_test_mode ? 'bg-amber-100 text-amber-700' : 'bg-green-100 text-green-700'"
                                        x-text="g.is_test_mode ? 'Test Mode' : 'Live'"></button>
                            </div>
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-gray-500">Currencies</span>
                                <span class="text-gray-700 font-medium" x-text="(g.supported_currencies || []).join(', ')"></span>
                            </div>
                        </div>

                        <hr class="my-3 border-gray-100">

                        <button @click="editGateway(g)" class="w-full text-center text-sm text-blue-600 hover:text-blue-700 font-medium py-1.5 hover:bg-blue-50 rounded-lg transition">
                            <i class="fas fa-cog mr-1"></i> Configure Credentials
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- Transactions Tab --}}
        <div x-show="activeTab === 'transactions'" class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-gray-100 bg-gray-50/80">
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Gateway</th>
                    <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Transaction ID</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="t in transactions" :key="t.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3 px-4"><span class="capitalize font-medium text-gray-700" x-text="t.gateway"></span></td>
                            <td class="py-3 px-4 text-xs font-mono text-gray-600" x-text="t.transaction_id || '—'"></td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-2 py-0.5 rounded text-xs font-medium"
                                      :class="{'bg-yellow-50 text-yellow-700': t.status==='pending','bg-green-50 text-green-700': t.status==='completed','bg-blue-50 text-blue-700': t.status==='webhook_received','bg-red-50 text-red-700': t.status==='failed'}">
                                    <span x-text="t.status.replace('_',' ').replace(/\b\w/g, l=>l.toUpperCase())"></span>
                                </span>
                            </td>
                            <td class="py-3 px-4 text-center text-xs text-gray-500" x-text="t.created_at ? formatDate(t.created_at) : '—'"></td>
                            <td class="py-3 px-4 text-right">
                                <button @click="viewTransaction(t)" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg"><i class="fas fa-eye"></i></button>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!transactions.length"><td colspan="5" class="py-16 text-center text-gray-400"><i class="fas fa-exchange-alt text-4xl mb-3 block text-gray-200"></i><p class="font-medium">No transactions</p></td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Payment Detail Modal --}}
    <div x-show="showPaymentDetail" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showPaymentDetail = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-credit-card mr-2 text-blue-500"></i>Payment Detail</h3>
                <button @click="showPaymentDetail = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <template x-if="detailPayment">
                <div class="p-6 space-y-3 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div><span class="text-xs text-gray-400 block">Transaction ID</span><span class="font-mono font-medium" x-text="detailPayment.transaction_id || '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Gateway</span><span class="capitalize" x-text="detailPayment.payment_method"></span></div>
                        <div><span class="text-xs text-gray-400 block">Amount</span><span class="font-semibold text-lg" x-text="formatCurrency(detailPayment.amount)"></span></div>
                        <div><span class="text-xs text-gray-400 block">Status</span><span class="capitalize" x-text="detailPayment.status.replace('_',' ')"></span></div>
                        <div class="col-span-2"><span class="text-xs text-gray-400 block">Booking</span><span x-text="detailPayment.booking?.booking_number + ' · ' + (detailPayment.booking?.contact_name || '')"></span></div>
                        <div><span class="text-xs text-gray-400 block">Date</span><span x-text="detailPayment.created_at ? formatDate(detailPayment.created_at) : '—'"></span></div>
                        <div><span class="text-xs text-gray-400 block">Paid At</span><span x-text="detailPayment.paid_at ? formatDate(detailPayment.paid_at) : '—'"></span></div>
                        <div class="col-span-2"><span class="text-xs text-gray-400 block">Gateway TXN ID</span><span class="font-mono" x-text="detailPayment.gateway_transaction_id || '—'"></span></div>
                        <div class="col-span-2" x-show="detailPayment.failure_reason"><span class="text-xs text-gray-400 block">Failure Reason</span><span class="text-red-600" x-text="detailPayment.failure_reason"></span></div>
                    </div>
                    <div x-show="detailPayment.transactions?.length" class="pt-3 border-t border-gray-100">
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Transaction Log</p>
                        <template x-for="tx in detailPayment.transactions" :key="tx.id">
                            <div class="flex items-center justify-between py-1.5 text-xs border-b border-gray-50">
                                <span class="text-gray-500 capitalize" x-text="tx.gateway + ' · ' + tx.status.replace('_',' ')"></span>
                                <span class="text-gray-400" x-text="tx.created_at ? formatDate(tx.created_at) : ''"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Refund Form Modal --}}
    <div x-show="showRefundForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showRefundForm = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-undo-alt mr-2 text-orange-500"></i>Initiate Refund</h3>
                <button @click="showRefundForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <form @submit.prevent="submitRefund" class="p-6 space-y-4">
                <p class="text-sm text-gray-500">Payment: <strong x-text="refundPayment?.transaction_id"></strong> — <span x-text="formatCurrency(refundPayment?.amount)"></span></p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Refund Amount *</label>
                    <input type="number" x-model="refundForm.amount" step="0.01" min="0.01" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Reason *</label>
                    <textarea x-model="refundForm.reason" rows="3" required minlength="5" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500" placeholder="Explain why this refund is needed"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showRefundForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-orange-600 text-white rounded-lg text-sm font-medium hover:bg-orange-700 shadow-sm">Submit Refund</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Gateway Config Modal --}}
    <div x-show="showGatewayConfig" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showGatewayConfig = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-cog mr-2 text-gray-500"></i><span x-text="gatewayForm.name"></span> Credentials</h3>
                <button @click="showGatewayConfig = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 transition">&times;</button>
            </div>
            <form @submit.prevent="saveGateway" class="p-6 space-y-4">
                <div x-show="['bkash','nagad','rocket'].includes(gatewayForm.code)">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Merchant Number</label>
                    <input type="text" x-model="gatewayForm.credentials.merchant_number" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div x-show="['bkash','nagad','payoneer'].includes(gatewayForm.code)">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">API Key</label>
                    <input type="text" x-model="gatewayForm.credentials.api_key" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div x-show="['bkash','nagad','payoneer','paypal'].includes(gatewayForm.code)">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">API Secret / Client Secret</label>
                    <input type="password" x-model="gatewayForm.credentials.api_secret || gatewayForm.credentials.client_secret" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div x-show="gatewayForm.code === 'sslcommerz'">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Store ID</label>
                    <input type="text" x-model="gatewayForm.credentials.store_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                    <label class="block text-sm font-medium text-gray-700 mt-3 mb-1.5">Store Password</label>
                    <input type="password" x-model="gatewayForm.credentials.store_password" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div x-show="['paypal','payoneer'].includes(gatewayForm.code)">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Client ID</label>
                    <input type="text" x-model="gatewayForm.credentials.client_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                </div>
                <div class="flex items-center gap-2 pt-2">
                    <label class="text-sm font-medium text-gray-700">Test Mode</label>
                    <input type="checkbox" x-model="gatewayForm.is_test_mode" class="rounded border-gray-300 text-[#37a000] focus:ring-[#37a000] ml-2">
                    <span class="text-xs text-gray-400" x-text="gatewayForm.is_test_mode ? '(Sandbox/Test)' : '(Live Production)'"></span>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showGatewayConfig = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 shadow-sm">Save Credentials</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Reject Refund Modal --}}
    <div x-show="showRejectModal" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showRejectModal = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-100"><h3 class="text-lg font-semibold text-gray-900"><i class="fas fa-ban mr-2 text-red-500"></i>Reject Refund</h3></div>
            <form @submit.prevent="submitReject" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Reason for rejection *</label>
                    <textarea x-model="rejectReason" rows="3" required minlength="5" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm"></textarea>
                </div>
                <div class="flex justify-end gap-3"><button type="button" @click="showRejectModal = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm">Cancel</button><button type="submit" class="px-5 py-2.5 bg-red-600 text-white rounded-lg text-sm font-medium">Reject Refund</button></div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function onlinePaymentsData() {
    return {
        activeTab: 'payments', search: '', statusFilter: '', gatewayFilter: '', dateFrom: '', dateTo: '',
        payments: [], refunds: [], gateways: [], transactions: [], stats: {},
        showPaymentDetail: false, detailPayment: null,
        showRefundForm: false, refundPayment: null, refundForm: { amount: '', reason: '' },
        showGatewayConfig: false, gatewayForm: { id: null, code: '', name: '', is_test_mode: true, credentials: {} },
        showRejectModal: false, rejectRefundItem: null, rejectReason: '',

        async init() { await Promise.all([this.loadData(), this.loadGateways(), this.loadStats()]); },

        async loadStats() {
            const d = await apiFetch('/online-payments/stats');
            if (d?.success) this.stats = d.data;
        },

        async loadData() {
            if (this.activeTab === 'payments') await this.loadPayments();
            else if (this.activeTab === 'refunds') await this.loadRefunds();
            else if (this.activeTab === 'transactions') await this.loadTransactions();
        },

        async loadPayments() {
            let url = '/online-payments/payments?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.gatewayFilter) url += '&payment_method=' + this.gatewayFilter;
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            const d = await apiFetch(url); this.payments = d?.data || [];
        },

        async loadRefunds() {
            let url = '/online-payments/refunds?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            const d = await apiFetch(url); this.refunds = d?.data || [];
        },

        async loadGateways() {
            const d = await apiFetch('/online-payments/gateways');
            if (d?.success) this.gateways = d.data;
        },

        async loadTransactions() {
            let url = '/online-payments/transactions?per_page=50';
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.gatewayFilter) url += '&gateway=' + this.gatewayFilter;
            const d = await apiFetch(url); this.transactions = d?.data || [];
        },

        async viewPayment(p) {
            const d = await apiFetch('/online-payments/payments/' + p.id);
            if (d?.success) { this.detailPayment = d.data; this.showPaymentDetail = true; }
        },

        async verifyPayment(p) {
            if (!confirm('Verify payment ' + (p.transaction_id || '#') + ' as completed?')) return;
            const d = await apiFetch('/online-payments/payments/' + p.id + '/verify', { method: 'POST' });
            if (d?.success) { await this.loadPayments(); await this.loadStats(); }
            else alert(d?.message || 'Error');
        },

        async markFailed(p) {
            const reason = prompt('Failure reason:', 'Manually marked as failed');
            if (reason === null) return;
            const d = await apiFetch('/online-payments/payments/' + p.id + '/fail', {
                method: 'POST', body: JSON.stringify({ failure_reason: reason })
            });
            if (d?.success) { await this.loadPayments(); await this.loadStats(); }
            else alert(d?.message || 'Error');
        },

        openRefundForm(p) {
            this.refundPayment = p;
            this.refundForm = { amount: p.amount, reason: '' };
            this.showRefundForm = true;
        },

        async submitRefund() {
            const d = await apiFetch('/online-payments/refunds/initiate', {
                method: 'POST', body: JSON.stringify({
                    payment_id: this.refundPayment.id,
                    amount: parseFloat(this.refundForm.amount),
                    reason: this.refundForm.reason
                })
            });
            if (d?.success) { this.showRefundForm = false; await this.loadPayments(); await this.loadRefunds(); await this.loadStats(); }
            else alert(d?.message || 'Error');
        },

        async processRefund(r) {
            if (!confirm('Approve this refund of ' + formatCurrency(r.amount) + '?')) return;
            const d = await apiFetch('/online-payments/refunds/' + r.id + '/process', { method: 'POST' });
            if (d?.success) { await this.loadRefunds(); await this.loadPayments(); await this.loadStats(); }
            else alert(d?.message || 'Error');
        },

        rejectRefund(r) { this.rejectRefundItem = r; this.rejectReason = ''; this.showRejectModal = true; },

        async submitReject() {
            const d = await apiFetch('/online-payments/refunds/' + this.rejectRefundItem.id + '/reject', {
                method: 'POST', body: JSON.stringify({ reason: this.rejectReason })
            });
            if (d?.success) { this.showRejectModal = false; await this.loadRefunds(); await this.loadStats(); }
            else alert(d?.message || 'Error');
        },

        editGateway(g) {
            this.gatewayForm = {
                id: g.id, code: g.code, name: g.name,
                is_test_mode: g.is_test_mode,
                credentials: g.credentials || {}
            };
            this.showGatewayConfig = true;
        },

        async saveGateway() {
            const d = await apiFetch('/online-payments/gateways/' + this.gatewayForm.id, {
                method: 'PUT', body: JSON.stringify({
                    is_test_mode: this.gatewayForm.is_test_mode,
                    credentials: this.gatewayForm.credentials
                })
            });
            if (d?.success) { this.showGatewayConfig = false; await this.loadGateways(); }
            else alert(d?.message || 'Error');
        },

        async toggleGateway(g) {
            await apiFetch('/online-payments/gateways/' + g.id, {
                method: 'PUT', body: JSON.stringify({ is_active: !g.is_active })
            });
            await this.loadGateways();
        },

        async toggleTestMode(g) {
            await apiFetch('/online-payments/gateways/' + g.id, {
                method: 'PUT', body: JSON.stringify({ is_test_mode: !g.is_test_mode })
            });
            await this.loadGateways();
        },

        viewTransaction(t) {
            alert(JSON.stringify(t, null, 2));
        }
    };
}
</script>
@endpush
@endsection