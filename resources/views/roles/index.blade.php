@extends('layouts.app')
@section('content')
<div x-data="rolesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Role
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadRoles()" placeholder="Search roles..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Guard</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Display Name</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Permissions</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="r in roles" :key="r.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900">
                                <span x-text="r.name"></span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-500 text-xs font-mono" x-text="r.guard_name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="r.display_name || '-'"></td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1 max-w-xs">
                                    <template x-for="p in (r.permissions || [])" :key="p.id">
                                        <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-xs font-medium ring-1 ring-indigo-600/10 whitespace-nowrap" x-text="p.name"></span>
                                    </template>
                                    <span x-show="!(r.permissions || []).length" class="text-gray-400 text-xs">No permissions</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editRole(r)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteRole(r.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!roles.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <i class="fas fa-user-tag text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No roles found</p>
                            <p class="text-sm mt-1">Get started by creating a new role</p>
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
                    <span x-text="editing ? 'Edit Role' : 'New Role'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveRole" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Role Name *</label>
                        <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Display Name</label>
                        <input type="text" x-model="form.display_name" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Permissions</label>
                    <div class="max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-3 space-y-3">
                        <template x-for="(perms, group) in groupedPermissions" :key="group">
                            <div>
                                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5" x-text="group"></h4>
                                <div class="grid grid-cols-2 gap-1.5">
                                    <template x-for="p in perms" :key="p.id">
                                        <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-blue-600">
                                            <input type="checkbox" :value="p.id" x-model="form.selectedPermissions" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                            <span x-text="p.name"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <p x-show="!allPermissions.length" class="text-gray-400 text-xs">Loading permissions...</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Role' : 'Create Role'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function rolesData() {
    return {
        roles: [], allPermissions: [], showForm: false, editing: false, search: '',
        form: { name: '', display_name: '', description: '', selectedPermissions: [] },
        get groupedPermissions() {
            const groups = {};
            (this.allPermissions || []).forEach(p => {
                const g = p.group || 'General';
                if (!groups[g]) groups[g] = [];
                groups[g].push(p);
            });
            return groups;
        },
        async init() {
            await this.loadPermissions();
            await this.loadRoles();
        },
        async loadRoles() {
            let url = '/roles?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            const d = await apiFetch(url); this.roles = d.data || [];
        },
        async loadPermissions() {
            const d = await apiFetch('/permissions?per_page=200'); this.allPermissions = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = { name: '', display_name: '', description: '', selectedPermissions: [] };
            this.showForm = true;
        },
        editRole(r) {
            this.editing = true;
            this.form = {
                id: r.id, name: r.name, display_name: r.display_name || '', description: r.description || '',
                selectedPermissions: (r.permissions || []).map(p => p.id)
            };
            this.showForm = true;
        },
        async saveRole() {
            const url = this.editing ? '/roles/' + this.form.id : '/roles';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadRoles(); }
            else alert(d.message || 'Error saving role');
        },
        async deleteRole(id) {
            if (!confirm('Delete this role?')) return;
            const d = await apiFetch('/roles/' + id, { method: 'DELETE' });
            if (d.success) await this.loadRoles();
            else alert(d.message || 'Error deleting role');
        }
    }
}
</script>
@endpush
@endsection