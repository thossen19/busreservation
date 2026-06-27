@extends('layouts.app')
@section('content')
<div x-data="driversData()" x-init="init()">

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">License</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Expiry</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Experience</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Blood Group</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="d in drivers" :key="d.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900 flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 text-white text-xs font-medium flex items-center justify-center">
                                    <span x-text="(d.user?.name || '?').charAt(0).toUpperCase()"></span>
                                </div>
                                <span x-text="d.user?.name || '-'"></span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-xs text-gray-600" x-text="d.license_number"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="d.license_expiry_date || '-'"></td>
                            <td class="py-3.5 px-4 text-right font-medium" x-text="d.experience_years + ' yrs'"></td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium ring-1 ring-red-600/10" x-text="d.blood_group || '-'"></span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="{'bg-green-50 text-green-700 ring-1 ring-green-600/20': d.status==='active', 'bg-red-50 text-red-700 ring-1 ring-red-600/20': d.status==='suspended'}" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-green-500': d.status==='active', 'bg-red-500': d.status==='suspended'}"></span>
                                    <span x-text="d.status"></span>
                                </span>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!drivers.length">
                        <td colspan="6" class="py-16 text-center text-gray-400">
                            <i class="fas fa-users text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No drivers found</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function driversData() {
    return {
        drivers: [],
        async init() { const d = await apiFetch('/drivers?per_page=50') || {data:[]}; this.drivers = d.data || []; }
    }
}
</script>
@endpush
@endsection
