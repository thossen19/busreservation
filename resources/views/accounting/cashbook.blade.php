@extends('layouts.app')
@section('content')
<div x-data="cashbookData()" x-init="init()">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#22c55e"><i class="fas fa-hand-holding-usd"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.opening || 0)"></p><p class="text-xs text-gray-400">Opening Balance</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#3b82f6"><i class="fas fa-arrow-up"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.total_in || 0)"></p><p class="text-xs text-gray-400">Total Inflow</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#ef4444"><i class="fas fa-arrow-down"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.total_out || 0)"></p><p class="text-xs text-gray-400">Total Outflow</p></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <h3 class="font-semibold text-gray-800 flex items-center gap-2 text-sm"><i class="fas fa-cash-register text-[#37a000]"></i>Cash Book</h3>
                <div class="ml-auto flex gap-2">
                    <input type="date" x-model="dateFrom" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <input type="date" x-model="dateTo" @change="loadData()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Inflow</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Outflow</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="item in items" :key="item.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-gray-600" x-text="item.date"></td>
                            <td class="py-3.5 px-4 font-medium text-gray-800" x-text="item.description"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-green-600" x-text="item.inflow ? formatCurrency(item.inflow) : '—'"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-red-600" x-text="item.outflow ? formatCurrency(item.outflow) : '—'"></td>
                            <td class="py-3.5 px-4 text-right font-bold text-gray-800" x-text="formatCurrency(item.balance)"></td>
                        </tr>
                    </template>
                    <tr x-show="!items.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <i class="fas fa-cash-register text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No cash book entries found</p>
                            <p class="text-sm mt-1">Entries from payments and expenses will appear here</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function cashbookData() {
    return {
        items: [], stats: { opening: 0, total_in: 0, total_out: 0 },
        dateFrom: '', dateTo: '',
        async init() { await this.loadData(); },
        async loadData() {
            let url = '/accounting/cashbook?per_page=200';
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
