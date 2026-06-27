@extends('layouts.app')
@section('content')
<div x-data="balanceSheetData()" x-init="init()">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Total Assets</p>
            <p class="text-2xl font-bold text-blue-600" x-text="formatCurrency(stats.total_assets || 0)"></p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Total Liabilities & Equity</p>
            <p class="text-2xl font-bold text-red-600" x-text="formatCurrency(stats.total_liabilities || 0)"></p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800"><i class="fas fa-building-columns text-[#37a000] mr-2"></i>Assets</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <th class="text-left py-3.5 px-4">Item</th>
                        <th class="text-right py-3.5 px-4">Amount</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="(item, i) in assets" :key="i">
                            <tr class="hover:bg-gray-50/50">
                                <td class="py-3.5 px-4 font-medium text-gray-800" x-text="item.name"></td>
                                <td class="py-3.5 px-4 text-right font-semibold text-blue-600" x-text="formatCurrency(item.amount)"></td>
                            </tr>
                        </template>
                        <tr x-show="!assets.length">
                            <td colspan="2" class="py-12 text-center text-gray-400">No asset data</td>
                        </tr>
                        <tr class="bg-blue-50/50 font-bold border-t-2 border-blue-200">
                            <td class="py-3.5 px-4 text-gray-800">Total Assets</td>
                            <td class="py-3.5 px-4 text-right text-blue-700" x-text="formatCurrency(stats.total_assets || 0)"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-800"><i class="fas fa-credit-card text-[#37a000] mr-2"></i>Liabilities & Equity</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="border-b bg-gray-50 text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <th class="text-left py-3.5 px-4">Item</th>
                        <th class="text-right py-3.5 px-4">Amount</th>
                    </tr></thead>
                    <tbody class="divide-y divide-gray-50">
                        <template x-for="(item, i) in liabilities" :key="i">
                            <tr class="hover:bg-gray-50/50">
                                <td class="py-3.5 px-4 font-medium text-gray-800" x-text="item.name"></td>
                                <td class="py-3.5 px-4 text-right font-semibold text-red-600" x-text="formatCurrency(item.amount)"></td>
                            </tr>
                        </template>
                        <tr x-show="!liabilities.length">
                            <td colspan="2" class="py-12 text-center text-gray-400">No liability data</td>
                        </tr>
                        <tr class="bg-red-50/50 font-bold border-t-2 border-red-200">
                            <td class="py-3.5 px-4 text-gray-800">Total Liabilities & Equity</td>
                            <td class="py-3.5 px-4 text-right text-red-700" x-text="formatCurrency(stats.total_liabilities || 0)"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function balanceSheetData() {
    return {
        stats: { total_assets: 0, total_liabilities: 0 },
        assets: [], liabilities: [],
        async init() { await this.loadData(); },
        async loadData() {
            const d = await apiFetch('/accounting/balancesheet');
            if (d?.success) {
                this.stats = d.stats || this.stats;
                this.assets = d.assets || [];
                this.liabilities = d.liabilities || [];
            }
        }
    }
}
</script>
@endpush
@endsection
