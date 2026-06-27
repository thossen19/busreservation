@extends('layouts.app')
@section('content')
<div x-data="revenueData()" x-init="init()">

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#22c55e"><i class="fas fa-money-bill-trend-up"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.total || 0)"></p><p class="text-xs text-gray-400">Total Revenue</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#3b82f6"><i class="fas fa-calendar-day"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.today || 0)"></p><p class="text-xs text-gray-400">Today</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#8b5cf6"><i class="fas fa-calendar-week"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.this_month || 0)"></p><p class="text-xs text-gray-400">This Month</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#f59e0b"><i class="fas fa-arrow-up"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="stats.count + ' transactions'"></p><p class="text-xs text-gray-400">Transactions</p></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadRevenue()" placeholder="Search by booking, route, method..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <input type="date" x-model="dateFrom" @change="loadRevenue()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                <input type="date" x-model="dateTo" @change="loadRevenue()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Method</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="item in items" :key="item.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-gray-600" x-text="item.date"></td>
                            <td class="py-3.5 px-4 font-medium text-gray-800 max-w-sm truncate" x-text="item.description"></td>
                            <td class="py-3.5 px-4"><span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-700" x-text="item.category"></span></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-green-600" x-text="formatCurrency(item.amount)"></td>
                            <td class="py-3.5 px-4 text-center"><span class="text-xs px-2 py-0.5 rounded-full" :class="item.status === 'completed' ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-700'" x-text="item.status"></span></td>
                        </tr>
                    </template>
                    <tr x-show="!items.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <i class="fas fa-money-bill-trend-up text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No revenue data yet</p>
                            <p class="text-sm mt-1">Revenue from paid bookings will appear here</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function revenueData() {
    return {
        items: [], stats: { total: 0, today: 0, this_month: 0, count: 0 },
        search: '', dateFrom: '', dateTo: '',

        async init() { await this.loadRevenue(); },

        async loadRevenue() {
            let url = '/accounting/revenue?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            const d = await apiFetch(url);
            if (d?.success) { this.items = d.data || []; this.stats = d.stats || this.stats; }
        }
    }
}
</script>
@endpush
@endsection
