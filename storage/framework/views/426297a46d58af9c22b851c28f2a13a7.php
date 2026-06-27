<?php $__env->startSection('content'); ?>
<div x-data="routesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Route
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadRoutes()" placeholder="Search routes..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadRoutes()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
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
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">From</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">To</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Distance</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Duration</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="route in routes" :key="route.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="route.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="route.source_city?.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="route.destination_city?.name"></td>
                            <td class="py-3.5 px-4 text-right text-gray-600" x-text="route.distance_km ? route.distance_km + ' km' : '-'"></td>
                            <td class="py-3.5 px-4 text-right text-gray-600" x-text="route.estimated_duration_minutes ? route.estimated_duration_minutes + ' min' : '-'"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="route.status === 'active' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20'" class="px-3 py-1 rounded-full text-xs font-medium">
                                    <span class="inline-block w-1.5 h-1.5 rounded-full mr-1.5" :class="route.status === 'active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                    <span x-text="route.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editRoute(route)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteRoute(route.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!routes.length">
                        <td colspan="7" class="py-16 text-center text-gray-400">
                            <i class="fas fa-road text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No routes found</p>
                            <p class="text-sm mt-1">Get started by creating a new route</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'" class="text-blue-600"></i>
                    <span x-text="editing ? 'Edit Route' : 'New Route'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveRoute" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Name *</label>
                    <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Source City *</label>
                        <select x-model="form.source_city_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select...</option>
                            <template x-for="city in cities" :key="city.id"><option :value="city.id" x-text="city.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Destination City *</label>
                        <select x-model="form.destination_city_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select...</option>
                            <template x-for="city in cities" :key="city.id"><option :value="city.id" x-text="city.name"></option></template>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Distance (km)</label>
                        <input type="number" step="0.01" x-model="form.distance_km" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Duration (min)</label>
                        <input type="number" x-model="form.estimated_duration_minutes" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500"></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Route' : 'Create Route'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function routesData() {
    return {
        routes: [], cities: [], showForm: false, editing: false, search: '', statusFilter: '',
        form: { name: '', source_city_id: '', destination_city_id: '', distance_km: '', estimated_duration_minutes: '', description: '', status: 'active' },
        async init() {
            await this.loadCities();
            await this.loadRoutes();
        },
        async loadRoutes() {
            let url = '/routes?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.routes = d.data || [];
        },
        async loadCities() {
            const d = await apiFetch('/cities?per_page=100'); this.cities = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = { name: '', source_city_id: '', destination_city_id: '', distance_km: '', estimated_duration_minutes: '', description: '', status: 'active' };
            this.showForm = true;
        },
        editRoute(route) {
            this.editing = true;
            this.form = { ...route, source_city_id: route.source_city_id || (route.source_city?.id || ''), destination_city_id: route.destination_city_id || (route.destination_city?.id || '') };
            this.showForm = true;
        },
        async saveRoute() {
            const url = this.editing ? '/routes/' + this.form.id : '/routes';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadRoutes(); }
            else alert(d.message || 'Error saving route');
        },
        async deleteRoute(id) {
            if (!confirm('Delete this route?')) return;
            const d = await apiFetch('/routes/' + id, { method: 'DELETE' });
            if (d.success) await this.loadRoutes();
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lupu\Desktop\laravel\busticketreserve\resources\views/routes/index.blade.php ENDPATH**/ ?>