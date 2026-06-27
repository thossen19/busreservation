@extends('layouts.app')
@section('content')
<div x-data="profitLossData()" x-init="init()">

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Total Revenue</p>
            <p class="text-2xl font-bold text-green-600" x-text="formatCurrency(stats.revenue || 0)"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Total Expenses</p>
            <p class="text-2xl font-bold text-red-600" x-text="formatCurrency(stats.expenses || 0)"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Net Profit / Loss</p>
            <p class="text-2xl font-bold" :class="(stats.net || 0) >= 0 ? 'text-green-600' : 'text-red-600'" x-text="(stats.net || 0) >= 0 ? formatCurrency(stats.net) : '-' + formatCurrency(Math.abs(stats.net))"></p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4 overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-chart-line text-[#37a000] mr-2"></i>Revenue Breakdown</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="text-left py-3.5 px-4">Category</th>
                    <th class="text-right py-3.5 px-4">Amount</th>
                    <th class="text-right py-3.5 px-4">%</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="(item, i) in revenueItems" :key="i">
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3.5 px-4 font-medium text-gray-800" x-text="item.category"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-green-600" x-text="formatCurrency(item.amount)"></td>
                            <td class="py-3.5 px-4 text-right text-gray-500" x-text="item.percent + '%'"></td>
                        </tr>
                    </template>
                    <tr x-show="!revenueItems.length">
                        <td colspan="3" class="py-12 text-center text-gray-400">No revenue data</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-800"><i class="fas fa-chart-bar text-[#37a000] mr-2"></i>Expense Breakdown</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                    <th class="text-left py-3.5 px-4">Category</th>
                    <th class="text-right py-3.5 px-4">Amount</th>
                    <th class="text-right py-3.5 px-4">%</th>
                </tr></thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="(item, i) in expenseItems" :key="i">
                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3.5 px-4 font-medium text-gray-800" x-text="item.category"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-red-600" x-text="formatCurrency(item.amount)"></td>
                            <td class="py-3.5 px-4 text-right text-gray-500" x-text="item.percent + '%'"></td>
                        </tr>
                    </template>
                    <tr x-show="!expenseItems.length">
                        <td colspan="3" class="py-12 text-center text-gray-400">No expense data</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function profitLossData() {
    return {
        stats: { revenue: 0, expenses: 0, net: 0 },
        revenueItems: [], expenseItems: [],
        async init() { await this.loadData(); },
        async loadData() {
            const d = await apiFetch('/accounting/profitloss');
            if (d?.success) {
                this.stats = d.stats || this.stats;
                this.revenueItems = d.revenue_breakdown || [];
                this.expenseItems = d.expense_breakdown || [];
            }
        }
    }
}
</script>
@endpush
@endsection
