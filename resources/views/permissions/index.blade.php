@extends('layouts.app')
@section('content')
<div x-data="permissionsData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Permission
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadPermissions()" placeholder="Search permissions..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="groupFilter" @change="loadPermissions()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Groups</option>
                    <template x-for="g in groups" :key="g">
                        <option :value="g" x-text="g"></option>
                    </template>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Permission</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Group</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Guard</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="p in permissions" :key="p.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900">
                                <span class="font-mono text-xs" x-text="p.name"></span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-medium" x-text="p.group || '-'"></span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-500 text-xs font-mono" x-text="p.guard_name"></td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editPermission(p)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deletePermission(p.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!permissions.length">
                        <td colspan="4" class="py-16 text-center text-gray-400">
                            <i class="fas fa-key text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No permissions found</p>
                            <p class="text-sm mt-1">Get started by creating a new permission</p>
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
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Permission' : 'New Permission'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="savePermission" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Permission Name *</label>
                    <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <p class="text-xs text-gray-400 mt-1">Convention: <code class="text-blue-500">view-users</code>, <code class="text-blue-500">create-bookings</code></p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Group</label>
                        <input type="text" x-model="form.group" placeholder="e.g. User Management" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Guard</label>
                        <select x-model="form.guard_name" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="web">web</option>
                            <option value="api">api</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Permission' : 'Create Permission'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function permissionsData() {
    return {
        permissions: [], groups: [], showForm: false, editing: false, search: '', groupFilter: '',
        form: { name: '', group: '', guard_name: 'web' },
        async init() {
            await this.loadGroups();
            await this.loadPermissions();
        },
        async loadPermissions() {
            let url = '/permissions?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.groupFilter) url += '&group=' + this.groupFilter;
            const d = await apiFetch(url); this.permissions = d.data || [];
        },
        async loadGroups() {
            const d = await apiFetch('/permission-groups'); this.groups = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = { name: '', group: '', guard_name: 'web' };
            this.showForm = true;
        },
        editPermission(p) {
            this.editing = true;
            this.form = { id: p.id, name: p.name, group: p.group || '', guard_name: p.guard_name || 'web' };
            this.showForm = true;
        },
        async savePermission() {
            const url = this.editing ? '/permissions/' + this.form.id : '/permissions';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadPermissions(); await this.loadGroups(); }
            else alert(d.message || 'Error saving permission');
        },
        async deletePermission(id) {
            if (!confirm('Delete this permission?')) return;
            const d = await apiFetch('/permissions/' + id, { method: 'DELETE' });
            if (d.success) await this.loadPermissions();
            else alert(d.message || 'Error deleting permission');
        }
    }
}
</script>
@endpush
@endsection