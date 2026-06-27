@extends('layouts.app')
@section('content')
<div x-data="agentsData()" x-init="init()">

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Agency</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Commission</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Earned</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="a in agents" :key="a.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="a.agency_name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="a.agency_phone || '-'"></td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-700 rounded-full text-xs font-medium" x-text="a.commission_type === 'percentage' ? a.commission_value + '%' : '৳' + parseFloat(a.commission_value).toFixed(2)"></span>
                            </td>
                            <td class="py-3.5 px-4 text-right font-medium text-green-600" x-text="'৳' + (parseFloat(a.total_earned) || 0).toLocaleString()"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="{'bg-green-50 text-green-700 ring-1 ring-green-600/20': a.status==='active', 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': a.status==='pending', 'bg-red-50 text-red-700 ring-1 ring-red-600/20': a.status==='suspended'}" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-green-500': a.status==='active', 'bg-yellow-500': a.status==='pending', 'bg-red-500': a.status==='suspended'}"></span>
                                    <span x-text="a.status"></span>
                                </span>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!agents.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <i class="fas fa-user-tie text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No agents found</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function agentsData() {
    return {
        agents: [],
        async init() { const d = await apiFetch('/agents?per_page=50') || {data:[]}; this.agents = d.data || []; }
    }
}
</script>
@endpush
@endsection
