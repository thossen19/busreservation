@extends('layouts.app')
@section('content')
<div x-data="branchesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Branch
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadBranches()" placeholder="Search branches..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadBranches()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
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
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Branch</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Manager</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="b in branches" :key="b.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="b.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="b.company?.name || '-'"></td>
                            <td class="py-3.5 px-4">
                                <div class="text-gray-600" x-text="[b.city, b.state].filter(Boolean).join(', ') || (b.address || '-')"></div>
                                <div x-show="b.latitude && b.longitude" class="text-xs text-gray-400 mt-0.5" x-text="b.latitude + ', ' + b.longitude"></div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div x-show="b.email" class="text-gray-600 text-xs flex items-center gap-1"><i class="fas fa-envelope text-gray-400 w-3.5"></i><span x-text="b.email"></span></div>
                                <div x-show="b.phone" class="text-gray-600 text-xs flex items-center gap-1 mt-0.5"><i class="fas fa-phone text-gray-400 w-3.5"></i><span x-text="b.phone"></span></div>
                                <span x-show="!b.email && !b.phone" class="text-gray-400 text-xs">No contact</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span x-show="b.manager" class="text-gray-600 text-xs flex items-center gap-1.5">
                                    <i class="fas fa-user-circle text-gray-400"></i>
                                    <span x-text="b.manager?.name" class="font-medium text-gray-700"></span>
                                </span>
                                <span x-show="!b.manager" class="text-gray-400 text-xs">Not assigned</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="b.status === 'active' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="b.status === 'active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                    <span x-text="b.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editBranch(b)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteBranch(b.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!branches.length">
                        <td colspan="7" class="py-16 text-center text-gray-400">
                            <i class="fas fa-code-branch text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No branches found</p>
                            <p class="text-sm mt-1">Get started by creating a new branch</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Modal --}}
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Branch' : 'New Branch'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveBranch" class="p-6 space-y-4">
                {{-- Branch Creation --}}
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Branch Name *</label>
                        <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Company *</label>
                        <select x-model="form.company_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select company...</option>
                            <template x-for="c in companies" :key="c.id">
                                <option :value="c.id" x-text="c.name"></option>
                            </template>
                        </select>
                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-address-card text-gray-400"></i> Contact Information</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                            <input type="email" x-model="form.email" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                            <input type="text" x-model="form.phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Branch Location --}}
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-map-marker-alt text-gray-400"></i> Location</h4>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Address</label>
                        <textarea x-model="form.address" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">City</label>
                            <input type="text" x-model="form.city" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">State</label>
                            <input type="text" x-model="form.state" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Country</label>
                            <input type="text" x-model="form.country" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-4 mt-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Postal Code</label>
                            <input type="text" x-model="form.postal_code" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Latitude</label>
                            <input type="number" step="any" x-model="form.latitude" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Longitude</label>
                            <input type="number" step="any" x-model="form.longitude" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Branch Manager Assignment --}}
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-user-tie text-gray-400"></i> Branch Manager</h4>
                    <select x-model="form.manager_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Not assigned</option>
                        <template x-for="m in managers" :key="m.id">
                            <option :value="m.id" x-text="m.name + ' (' + m.email + ')'"></option>
                        </template>
                    </select>
                </div>

                {{-- Status --}}
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-toggle-on text-gray-400"></i> Status</h4>
                    <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Branch' : 'Create Branch'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function branchesData() {
    return {
        branches: [], companies: [], managers: [], showForm: false, editing: false, search: '', statusFilter: '',
        form: {
            name: '', company_id: '', email: '', phone: '', address: '', city: '', state: '', country: '',
            postal_code: '', latitude: '', longitude: '', manager_id: '', status: 'active'
        },
        async init() {
            await Promise.all([this.loadCompanies(), this.loadManagers()]);
            await this.loadBranches();
        },
        async loadBranches() {
            let url = '/branches?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.branches = d.data || [];
        },
        async loadCompanies() {
            const d = await apiFetch('/companies?per_page=100'); this.companies = d.data || [];
        },
        async loadManagers() {
            const d = await apiFetch('/branch-managers'); this.managers = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = {
                name: '', company_id: '', email: '', phone: '', address: '', city: '', state: '', country: '',
                postal_code: '', latitude: '', longitude: '', manager_id: '', status: 'active'
            };
            this.showForm = true;
        },
        editBranch(b) {
            this.editing = true;
            this.form = {
                id: b.id, name: b.name, company_id: b.company_id || (b.company?.id || ''),
                email: b.email || '', phone: b.phone || '', address: b.address || '',
                city: b.city || '', state: b.state || '', country: b.country || '',
                postal_code: b.postal_code || '', latitude: b.latitude || '', longitude: b.longitude || '',
                manager_id: b.manager_id || (b.manager?.id || ''), status: b.status || 'active'
            };
            this.showForm = true;
        },
        async saveBranch() {
            const url = this.editing ? '/branches/' + this.form.id : '/branches';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadBranches(); }
            else alert(d.message || 'Error saving branch');
        },
        async deleteBranch(id) {
            if (!confirm('Delete this branch?')) return;
            const d = await apiFetch('/branches/' + id, { method: 'DELETE' });
            if (d.success) await this.loadBranches();
        }
    }
}
</script>
@endpush
@endsection