<?php $__env->startSection('content'); ?>
<div x-data="tripsData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Trip
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Date</label>
                    <input type="date" x-model="dateFilter" @change="loadTrips()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Status</label>
                    <select x-model="statusFilter" @change="loadTrips()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">All</option>
                        <option value="scheduled">Scheduled</option>
                        <option value="departed">Departed</option>
                        <option value="arrived">Arrived</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Route</label>
                    <select x-model="routeFilter" @change="loadTrips()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="">All Routes</option>
                        <template x-for="r in routes" :key="r.id"><option :value="r.id" x-text="r.name"></option></template>
                    </select>
                </div>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Bus</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Fare</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Seats</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="trip in trips" :key="trip.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-gray-900 font-medium" x-text="trip.route?.source_city?.name + ' → ' + trip.route?.destination_city?.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="trip.bus?.bus_number"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="trip.date"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="formatTime(trip.departure_time) + ' - ' + formatTime(trip.arrival_time)"></td>
                            <td class="py-3.5 px-4 text-right font-medium" x-text="formatCurrency(trip.fare_amount)"></td>
                            <td class="py-3.5 px-4 text-center"><span :class="trip.available_seats > 0 ? 'text-green-600' : 'text-red-600'" class="font-medium" x-text="trip.available_seats + '/' + trip.total_seats"></span></td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5" :class="{'bg-blue-50 text-blue-700 ring-1 ring-blue-600/20': trip.status==='scheduled', 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': trip.status==='departed', 'bg-green-50 text-green-700 ring-1 ring-green-600/20': trip.status==='completed', 'bg-red-50 text-red-700 ring-1 ring-red-600/20': trip.status==='cancelled', 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20': trip.status==='arrived'}">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-blue-500': trip.status==='scheduled', 'bg-yellow-500': trip.status==='departed', 'bg-green-500': trip.status==='completed', 'bg-red-500': trip.status==='cancelled'}"></span>
                                    <span x-text="trip.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="viewTrip(trip)" class="p-2 text-gray-600 hover:bg-gray-50 rounded-lg transition" title="View"><i class="fas fa-eye"></i></button>
                                    <button @click="editTrip(trip)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteTrip(trip.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!trips.length">
                        <td colspan="8" class="py-16 text-center text-gray-400">
                            <i class="fas fa-calendar-alt text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No trips found</p>
                            <p class="text-sm mt-1">Create a new trip to get started</p>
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
                    <span x-text="editing ? 'Edit Trip' : 'New Trip'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveTrip" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Route *</label>
                    <select x-model="form.route_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Route</option>
                        <template x-for="r in routes" :key="r.id"><option :value="r.id" x-text="r.name"></option></template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Bus *</label>
                    <select x-model="form.bus_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Bus</option>
                        <template x-for="b in allBuses" :key="b.id"><option :value="b.id" x-text="b.bus_number + ' (' + b.capacity + ' seats)'"></option></template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Date *</label>
                    <input type="date" x-model="form.date" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Departure *</label>
                        <input type="time" x-model="form.departure_time" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Arrival *</label>
                        <input type="time" x-model="form.arrival_time" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Fare Amount *</label>
                    <input type="number" step="0.01" x-model="form.fare_amount" required min="0" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div x-show="editing">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                    <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="scheduled">Scheduled</option>
                        <option value="departed">Departed</option>
                        <option value="arrived">Arrived</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Trip' : 'Create Trip'"></button>
                </div>
            </form>
        </div>
    </div>

    
    <div x-show="showView" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showView = false">
        <div x-show="showView" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-info-circle text-blue-600"></i> Trip Details</h3>
                <button @click="showView = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <div class="p-6" x-show="selectedTrip">
                <div class="grid grid-cols-2 gap-6 text-sm bg-gray-50 rounded-xl p-5">
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Route</span><span class="font-medium text-gray-900" x-text="selectedTrip.route?.source_city?.name + ' → ' + selectedTrip.route?.destination_city?.name"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Bus</span><span class="font-medium text-gray-900" x-text="selectedTrip.bus?.bus_number"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Date</span><span class="font-medium text-gray-900" x-text="selectedTrip.date"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Time</span><span class="font-medium text-gray-900" x-text="formatTime(selectedTrip.departure_time) + ' - ' + formatTime(selectedTrip.arrival_time)"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Fare</span><span class="font-medium text-gray-900" x-text="formatCurrency(selectedTrip.fare_amount)"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Seats</span><span class="font-medium" :class="selectedTrip.available_seats > 0 ? 'text-green-600' : 'text-red-600'" x-text="selectedTrip.available_seats + '/' + selectedTrip.total_seats + ' available'"></span></div>
                    <div><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Status</span><span class="font-medium capitalize" x-text="selectedTrip.status"></span></div>
                    <div x-show="selectedTrip.notes"><span class="text-gray-500 block text-xs uppercase tracking-wider mb-1">Notes</span><span class="font-medium text-gray-900" x-text="selectedTrip.notes"></span></div>
                </div>
                <div class="flex justify-end gap-2 mt-6">
                    <button @click="editTrip(selectedTrip); showView = false;" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm"><i class="fas fa-edit mr-1"></i> Edit</button>
                    <button @click="showView = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function tripsData() {
    return {
        trips: [], routes: [], allBuses: [], showForm: false, editing: false, showView: false, selectedTrip: null,
        dateFilter: new Date().toISOString().split('T')[0], statusFilter: '', routeFilter: '',
        form: { route_id: '', bus_id: '', date: new Date().toISOString().split('T')[0], departure_time: '08:00', arrival_time: '14:00', fare_amount: '', status: 'scheduled' },
        async init() {
            await Promise.all([this.loadRoutes(), this.loadBuses()]);
            await this.loadTrips();
        },
        async loadTrips() {
            let url = '/trips?per_page=50';
            if (this.dateFilter) url += '&date=' + this.dateFilter;
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            if (this.routeFilter) url += '&route_id=' + this.routeFilter;
            const d = await apiFetch(url); this.trips = d.data || [];
        },
        async loadRoutes() { const d = await apiFetch('/routes?per_page=100'); this.routes = d.data || []; },
        async loadBuses() { const d = await apiFetch('/buses?per_page=100'); this.allBuses = d.data || []; },
        openForm() {
            this.editing = false;
            this.form = { route_id: '', bus_id: '', date: new Date().toISOString().split('T')[0], departure_time: '08:00', arrival_time: '14:00', fare_amount: '', status: 'scheduled' };
            this.showForm = true;
        },
        editTrip(trip) {
            this.editing = true;
            this.form = {
                id: trip.id,
                route_id: trip.route_id,
                bus_id: trip.bus_id,
                date: trip.date ? trip.date.substring(0, 10) : '',
                departure_time: trip.departure_time ? trip.departure_time.substring(0, 5) : '',
                arrival_time: trip.arrival_time ? trip.arrival_time.substring(0, 5) : '',
                fare_amount: trip.fare_amount,
                status: trip.status || 'scheduled',
            };
            this.showForm = true;
        },
        async saveTrip() {
            const url = this.editing ? '/trips/' + this.form.id : '/trips';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d?.success) { this.showForm = false; await this.loadTrips(); }
            else if (d?.errors) alert(Object.values(d.errors).flat().join('\n'));
            else alert(d?.message || 'Error saving trip');
        },
        async deleteTrip(id) {
            if (!confirm('Delete this trip? This action cannot be undone.')) return;
            const d = await apiFetch('/trips/' + id, { method: 'DELETE' });
            if (d.success) await this.loadTrips();
            else alert(d.message || 'Error deleting trip');
        },
        viewTrip(trip) { this.selectedTrip = trip; this.showView = true; },
        formatTime(t) { return t ? t.substring(0,5) : ''; },
        formatCurrency(n) { return '৳' + (parseFloat(n)||0).toFixed(2); }
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Lupu\Desktop\laravel\busticketreserve\resources\views/trips/index.blade.php ENDPATH**/ ?>