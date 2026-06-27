@extends('layouts.app')
@section('content')
<div x-data="districtsData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add District
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadDistricts()" placeholder="Search districts..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadDistricts()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">District</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Division</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Country</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="d in districts" :key="d.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="d.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="d.division?.name || '-'"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="d.division?.country?.name || '-'"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="d.status == 1 || d.status === 'active' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="d.status == 1 || d.status === 'active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                    <span x-text="d.status == 1 || d.status === 'active' ? 'active' : 'inactive'"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editDistrict(d)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteDistrict(d.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!districts.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <i class="fas fa-map-signs text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No districts found</p>
                            <p class="text-sm mt-1">Get started by creating a new district</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Modal --}}
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'" class="text-blue-600"></i>
                    <span x-text="editing ? 'Edit District' : 'New District'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveDistrict" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">District Name *</label>
                    <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Division *</label>
                    <select x-model="form.division_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Select division...</option>
                        <template x-for="div in divisions" :key="div.id">
                            <option :value="div.id" x-text="div.name + (div.country ? ' (' + div.country.name + ')' : '')"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                    <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update District' : 'Create District'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function districtsData() {
    return {
        districts: [], divisions: [], showForm: false, editing: false, search: '', statusFilter: '',
        form: { name: '', division_id: '', status: 'active' },
        async init() {
            await this.loadDivisions();
            await this.loadDistricts();
        },
        async loadDistricts() {
            let url = '/districts?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.districts = d.data || [];
        },
        async loadDivisions() {
            const d = await apiFetch('/divisions-list'); this.divisions = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = { name: '', division_id: '', status: 'active' };
            this.showForm = true;
        },
        editDistrict(d) {
            this.editing = true;
            this.form = {
                id: d.id, name: d.name, division_id: d.division_id || (d.division?.id || ''), status: d.status == 1 || d.status === 'active' ? 'active' : 'inactive'
            };
            this.showForm = true;
        },
        async saveDistrict() {
            const url = this.editing ? '/districts/' + this.form.id : '/districts';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadDistricts(); }
            else alert(d.message || 'Error saving district');
        },
        async deleteDistrict(id) {
            if (!confirm('Delete this district?')) return;
            const d = await apiFetch('/districts/' + id, { method: 'DELETE' });
            if (d.success) await this.loadDistricts();
        }
    }
}
</script>
@endpush
@endsection