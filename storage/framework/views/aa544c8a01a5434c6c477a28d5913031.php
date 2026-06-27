<?php $__env->startSection('content'); ?>
<div x-data="schedulesData()" x-init="init()" x-cloak>

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Schedule
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadSchedules()" placeholder="Search route or bus..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="frequencyFilter" @change="loadSchedules()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Frequencies</option>
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="one_time">One Time</option>
                    <option value="custom">Custom</option>
                </select>
                <select x-model="statusFilter" @change="loadSchedules()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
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
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Bus</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Departure</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Arrival</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Frequency</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Days / Range</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="s in schedules" :key="s.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-gray-900" x-text="s.route?.name || '-'"></span>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    <span x-text="s.route?.source_city?.name || '?'"></span>
                                    <i class="fas fa-arrow-right mx-1 text-[10px]"></i>
                                    <span x-text="s.route?.destination_city?.name || '?'"></span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-gray-700" x-text="s.bus?.bus_number || '-'"></span>
                                <div class="text-xs text-gray-400" x-text="s.bus?.capacity ? s.bus.capacity + ' seats' : ''"></div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono text-sm font-medium text-gray-800" x-text="s.departure_time ? s.departure_time.substring(0, 5) : '-'"></span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-mono text-sm text-gray-600" x-text="s.arrival_time ? s.arrival_time.substring(0, 5) : '-'"></span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full"
                                      :class="{'bg-blue-50 text-blue-700': s.frequency === 'daily', 'bg-purple-50 text-purple-700': s.frequency === 'weekly', 'bg-amber-50 text-amber-700': s.frequency === 'one_time', 'bg-gray-100 text-gray-600': s.frequency === 'custom'}"
                                      x-text="s.frequency"></span>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-gray-600">
                                <template x-if="s.frequency === 'weekly' && s.days_of_week">
                                    <div class="flex gap-1">
                                        <template x-for="(d, i) in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="i">
                                            <span class="w-6 h-6 flex items-center justify-center rounded text-xs font-medium"
                                                  :class="(s.days_of_week || []).includes(i) ? 'bg-blue-100 text-blue-700' : 'text-gray-300'"
                                                  x-text="d.charAt(0)"></span>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="s.frequency === 'daily'">
                                    <span>Every day</span>
                                </template>
                                <template x-if="s.frequency === 'one_time'">
                                    <span x-text="s.start_date || '-'"></span>
                                </template>
                                <template x-if="s.frequency === 'custom'">
                                    <span x-text="(s.start_date || '?') + ' - ' + (s.end_date || '∞')"></span>
                                </template>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="s.status === 'active' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="s.status === 'active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                    <span x-text="s.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editSchedule(s)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteSchedule(s.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!schedules.length">
                        <td colspan="8" class="py-16 text-center text-gray-400">
                            <i class="fas fa-clock text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No schedules found</p>
                            <p class="text-sm mt-1">Get started by creating a new trip schedule</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Schedule' : 'New Schedule'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveSchedule" class="p-6 space-y-4">
                
                <div>
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-route text-gray-400"></i> Route & Bus Assignment</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Route *</label>
                            <select x-model="form.route_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select route...</option>
                                <template x-for="r in routeOptions" :key="r.id">
                                    <option :value="r.id" x-text="r.name + ' (' + (r.source_city?.name || '?') + ' → ' + (r.destination_city?.name || '?') + ')'"></option>
                                </template>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Bus *</label>
                            <select x-model="form.bus_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select bus...</option>
                                <template x-for="b in busOptions" :key="b.id">
                                    <option :value="b.id" x-text="b.bus_number + ' (' + b.capacity + ' seats)'"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-clock text-gray-400"></i> Timing</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Departure Time *</label>
                            <input type="time" x-model="form.departure_time" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Arrival Time *</label>
                            <input type="time" x-model="form.arrival_time" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-redo text-gray-400"></i> Frequency & Recurrence</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Frequency *</label>
                            <select x-model="form.frequency" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="daily">Daily</option>
                                <option value="weekly">Weekly</option>
                                <option value="one_time">One Time</option>
                                <option value="custom">Custom</option>
                            </select>
                        </div>
                    </div>

                    
                    <div x-show="form.frequency === 'weekly'" class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Days of Week</label>
                        <div class="flex gap-2">
                            <template x-for="(d, i) in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="i">
                                <label class="flex flex-col items-center gap-1 cursor-pointer">
                                    <input type="checkbox" :value="i" x-model="form.days_of_week" class="sr-only peer">
                                    <div class="w-9 h-9 flex items-center justify-center rounded-lg text-xs font-medium border-2 transition-all peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600 border-gray-300 text-gray-500 hover:border-blue-300"
                                         :class="form.days_of_week.includes(i) ? 'bg-blue-600 text-white border-blue-600' : ''"
                                         x-text="d"></div>
                                </label>
                            </template>
                        </div>
                        <p x-show="!form.days_of_week.length" class="text-xs text-amber-500 mt-1">Select at least one day</p>
                    </div>
                </div>

                
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-calendar-alt text-gray-400"></i> Date Range</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">Start Date *</label>
                            <input type="date" x-model="form.start_date" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1.5">End Date <span class="text-gray-400 font-normal">(leave blank for ongoing)</span></label>
                            <input type="date" x-model="form.end_date" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                
                <div class="pt-2">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2 flex items-center gap-1.5"><i class="fas fa-toggle-on text-gray-400"></i> Status</h4>
                    <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Schedule' : 'Create Schedule'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function schedulesData() {
    return {
        schedules: [], routeOptions: [], busOptions: [], showForm: false, editing: false,
        search: '', frequencyFilter: '', statusFilter: '',
        form: {
            route_id: '', bus_id: '', departure_time: '', arrival_time: '',
            frequency: 'daily', days_of_week: [], start_date: '', end_date: '', status: 'active'
        },
        async init() {
            await Promise.all([this.loadRoutes(), this.loadBuses()]);
            await this.loadSchedules();
        },
        async loadSchedules() {
            let url = '/trip-schedules?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.frequencyFilter) url += '&frequency=' + this.frequencyFilter;
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.schedules = d.data || [];
        },
        async loadRoutes() {
            const d = await apiFetch('/schedule-routes'); this.routeOptions = d.data || [];
        },
        async loadBuses() {
            const d = await apiFetch('/schedule-buses'); this.busOptions = d.data || [];
        },
        openForm() {
            this.editing = false;
            this.form = {
                route_id: '', bus_id: '', departure_time: '', arrival_time: '',
                frequency: 'daily', days_of_week: [], start_date: '', end_date: '', status: 'active'
            };
            this.showForm = true;
        },
        editSchedule(s) {
            this.editing = true;
            this.form = {
                id: s.id,
                route_id: s.route_id || (s.route?.id || ''),
                bus_id: s.bus_id || (s.bus?.id || ''),
                departure_time: s.departure_time || '',
                arrival_time: s.arrival_time || '',
                frequency: s.frequency || 'daily',
                days_of_week: s.days_of_week || [],
                start_date: s.start_date || '',
                end_date: s.end_date || '',
                status: s.status || 'active'
            };
            this.showForm = true;
        },
        async saveSchedule() {
            const url = this.editing ? '/trip-schedules/' + this.form.id : '/trip-schedules';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d.success) { this.showForm = false; await this.loadSchedules(); }
            else alert(d.message || 'Error saving schedule');
        },
        async deleteSchedule(id) {
            if (!confirm('Delete this schedule? This cannot be undone.')) return;
            const d = await apiFetch('/trip-schedules/' + id, { method: 'DELETE' });
            if (d.success) await this.loadSchedules();
            else alert(d.message || 'Error deleting schedule');
        }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lupu\Desktop\laravel\busticketreserve\resources\views/schedule/index.blade.php ENDPATH**/ ?>