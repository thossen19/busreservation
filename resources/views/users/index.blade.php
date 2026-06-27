@extends('layouts.app')
@section('content')
<div x-data="usersData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add User
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadUsers()" placeholder="Search users..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="userTypeFilter" @change="loadUsers()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="admin">Admin</option>
                    <option value="customer">Customer</option>
                    <option value="branch_manager">Branch Manager</option>
                    <option value="counter_operator">Counter Operator</option>
                    <option value="supervisor">Supervisor</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Roles</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Active</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="u in users" :key="u.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-gradient-to-br from-[#37a000] to-[#2d8500] rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0" x-text="u.name.charAt(0).toUpperCase()"></div>
                                    <span class="font-medium text-gray-900" x-text="u.name"></span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="u.email"></td>
                            <td class="py-3.5 px-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full bg-gray-100 text-gray-600" x-text="u.user_type || 'customer'"></span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap gap-1">
                                    <template x-for="r in (u.roles || [])" :key="r.id">
                                        <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs font-medium ring-1 ring-blue-600/10" x-text="r.name"></span>
                                    </template>
                                    <span x-show="!(u.roles || []).length" class="text-gray-400 text-xs">No roles</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="u.is_active ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-red-50 text-red-600 ring-1 ring-red-600/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="u.is_active ? 'bg-green-500' : 'bg-red-500'"></span>
                                    <span x-text="u.is_active ? 'Active' : 'Inactive'"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editUser(u)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteUser(u.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!users.length">
                        <td colspan="6" class="py-16 text-center text-gray-400">
                            <i class="fas fa-users text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No users found</p>
                            <p class="text-sm mt-1">Get started by creating a new user</p>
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
                    <span x-text="editing ? 'Edit User' : 'New User'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveUser" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Name *</label>
                        <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email *</label>
                        <input type="email" x-model="form.email" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Password <span x-text="editing ? '(leave blank to keep)' : '*'"></span></label>
                        <input type="password" x-model="form.password" :required="!editing" minlength="8" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">User Type</label>
                        <select x-model="form.user_type" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="admin">Admin</option>
                            <option value="customer">Customer</option>
                            <option value="branch_manager">Branch Manager</option>
                            <option value="counter_operator">Counter Operator</option>
                            <option value="supervisor">Supervisor</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Phone</label>
                    <input type="text" x-model="form.phone" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Roles</label>
                    <div class="grid grid-cols-2 gap-2 max-h-40 overflow-y-auto border border-gray-200 rounded-lg p-3">
                        <template x-for="r in roles" :key="r.id">
                            <label class="flex items-center gap-2 text-sm cursor-pointer hover:text-blue-600">
                                <input type="checkbox" :value="r.id" x-model="form.selectedRoles" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span x-text="r.name"></span>
                            </label>
                        </template>
                        <p x-show="!roles.length" class="text-gray-400 text-xs col-span-2">Loading roles...</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" x-model="form.is_active" class="sr-only peer">
                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                    <span class="text-sm text-gray-600" x-text="form.is_active ? 'Active' : 'Inactive'"></span>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update User' : 'Create User'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function usersData() {
    return {
        users: [], roles: [], showForm: false, editing: false, search: '', userTypeFilter: '',
        form: { name: '', email: '', password: '', phone: '', user_type: 'customer', is_active: true, selectedRoles: [] },
        async init() {
            await this.loadRoles();
            await this.loadUsers();
        },
        async loadUsers() {
            let url = '/users?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.userTypeFilter) url += '&user_type=' + this.userTypeFilter;
            const d = await apiFetch(url); this.users = d.data || [];
        },
        async loadRoles() {
            const d = await apiFetch('/roles?per_page=100'); this.roles = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = { name: '', email: '', password: '', phone: '', user_type: 'customer', is_active: true, selectedRoles: [] };
            this.showForm = true;
        },
        editUser(u) {
            this.editing = true;
            this.form = {
                id: u.id, name: u.name, email: u.email, password: '', phone: u.phone || '',
                user_type: u.user_type || 'customer', is_active: u.is_active ?? true,
                selectedRoles: (u.roles || []).map(r => r.id)
            };
            this.showForm = true;
        },
        async saveUser() {
            const payload = { ...this.form };
            if (this.editing && !payload.password) delete payload.password;
            const url = this.editing ? '/users/' + this.form.id : '/users';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(payload) });
            if (d.success) { this.showForm = false; await this.loadUsers(); }
            else alert(d.message || 'Error saving user');
        },
        async deleteUser(id) {
            if (!confirm('Delete this user?')) return;
            const d = await apiFetch('/users/' + id, { method: 'DELETE' });
            if (d.success) await this.loadUsers();
        }
    }
}
</script>
@endpush
@endsection