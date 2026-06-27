@extends('layouts.app')
@section('content')
<div x-data="companiesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Company
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Tax Rate</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Branches</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Buses</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="c in companies" :key="c.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="c.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="c.email || '-'"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="c.phone || '-'"></td>
                            <td class="py-3.5 px-4 text-right font-medium" x-text="c.tax_rate + '%'"></td>
                            <td class="py-3.5 px-4 text-right" x-text="c.branches_count || 0"></td>
                            <td class="py-3.5 px-4 text-right" x-text="c.buses_count || 0"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="c.status==='active' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="c.status==='active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                    <span x-text="c.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editCompany(c)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteCompany(c.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!companies.length">
                        <td colspan="8" class="py-16 text-center text-gray-400">
                            <i class="fas fa-building text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No companies found</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas text-blue-600" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Company' : 'New Company'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveCompany" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Name *</label>
                    <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label><input type="email" x-model="form.email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label><input type="text" x-model="form.phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500"></div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                    <textarea x-model="form.address" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Tax ID</label><input type="text" x-model="form.tax_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Tax Rate (%)</label><input type="number" step="0.01" x-model="form.tax_rate" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm"></div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Company' : 'Create Company'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function companiesData() {
    return {
        companies: [], showForm: false, editing: false,
        form: { name: '', email: '', phone: '', address: '', tax_id: '', tax_rate: 0 },
        async init() { await this.loadCompanies(); },
        async loadCompanies() { const d = await apiFetch('/companies?per_page=50'); this.companies = d.data || []; },
        openForm() { this.editing = false; this.form = { name: '', email: '', phone: '', address: '', tax_id: '', tax_rate: 0 }; this.showForm = true; },
        editCompany(c) { this.editing = true; this.form = { ...c }; this.showForm = true; },
        async saveCompany() { const url = this.editing ? '/companies/' + this.form.id : '/companies'; const method = this.editing ? 'PUT' : 'POST'; const d = await apiFetch(url, { method, body: JSON.stringify(this.form) }); if (d.success) { this.showForm = false; await this.loadCompanies(); } else alert(d.message || 'Error'); },
        async deleteCompany(id) { if (!confirm('Delete?')) return; const d = await apiFetch('/companies/' + id, { method: 'DELETE' }); if (d.success) await this.loadCompanies(); }
    }
}
</script>
@endpush
@endsection
