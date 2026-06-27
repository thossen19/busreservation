@extends('layouts.app')
@section('content')
<div x-data="busesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Bus
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadBuses()" placeholder="Search bus number..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="statusFilter" @change="loadBuses()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Bus #</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Capacity</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Layout</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="bus in buses" :key="bus.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="bus.bus_number"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="bus.bus_type?.name"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="bus.bus_category?.name"></td>
                            <td class="py-3.5 px-4 text-right font-medium" x-text="bus.capacity"></td>
                            <td class="py-3.5 px-4">
                                <span x-show="bus.seat_layouts?.length" class="text-xs text-gray-600">
                                    <span class="font-medium" x-text="bus.seat_layouts[0]?.layout_type"></span>
                                    <span class="text-gray-400">·</span>
                                    <span x-text="bus.seat_layouts[0]?.total_seats + ' seats'"></span>
                                </span>
                                <span x-show="!bus.seat_layouts?.length" class="text-xs text-gray-400">—</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="{'bg-green-50 text-green-700 ring-1 ring-green-600/20': bus.status==='active', 'bg-gray-50 text-gray-600 ring-1 ring-gray-300/20': bus.status==='inactive', 'bg-yellow-50 text-yellow-700 ring-1 ring-yellow-600/20': bus.status==='maintenance'}" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="{'bg-green-500': bus.status==='active', 'bg-gray-400': bus.status==='inactive', 'bg-yellow-500': bus.status==='maintenance'}"></span>
                                    <span x-text="bus.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editBus(bus)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteBus(bus.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!buses.length">
                        <td colspan="7" class="py-16 text-center text-gray-400">
                            <i class="fas fa-bus text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No buses found</p>
                            <p class="text-sm mt-1">Get started by adding a new bus</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Modal --}}
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-3xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas text-blue-600" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Bus' : 'New Bus'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveBus" class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Bus Number *</label>
                        <input type="text" x-model="form.bus_number" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Registration</label>
                        <input type="text" x-model="form.registration_number" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Bus Type *</label>
                        <select x-model="form.bus_type_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select</option>
                            <template x-for="t in busTypes" :key="t.id"><option :value="t.id" x-text="t.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Category *</label>
                        <select x-model="form.bus_category_id" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="">Select</option>
                            <template x-for="c in busCategories" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Capacity *</label>
                        <input type="number" x-model="form.capacity" required min="1" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Manufacturer</label>
                        <input type="text" x-model="form.manufacturer" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Model</label>
                        <input type="text" x-model="form.model" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Year</label><input type="number" x-model="form.manufacture_year" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Color</label><input type="text" x-model="form.color" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 pt-2">
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="form.has_ac" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> AC</label>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="form.has_wifi" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> WiFi</label>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="form.has_usb" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> USB</label>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="form.has_restroom" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> Restroom</label>
                    <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer"><input type="checkbox" x-model="form.entertainment_system" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"> Entertainment</label>
                </div>

                {{-- Seat Layout Section --}}
                <div class="border-t border-gray-100 pt-4 mt-2">
                    <div class="flex items-center justify-between mb-3">
                        <button type="button" @click="showLayoutSection = !showLayoutSection" class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-blue-600 transition">
                            <i class="fas" :class="showLayoutSection ? 'fa-chevron-down' : 'fa-chevron-right'"></i>
                            <i class="fas fa-couch text-blue-500"></i> Seat Layout
                        </button>
                        <div class="flex items-center gap-2" x-show="showLayoutSection">
                            <span class="text-xs text-gray-400" x-text="layoutSeats.length ? layoutSeats.length + ' seats' : 'No layout'"></span>
                            <button type="button" @click="openLayoutGenerate()" class="px-3 py-1.5 bg-blue-50 text-blue-700 rounded-lg text-xs font-medium hover:bg-blue-100 transition flex items-center gap-1">
                                <i class="fas fa-magic"></i> Auto-Generate
                            </button>
                            <button type="button" @click="clearLayout()" x-show="layoutSeats.length" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition" title="Clear layout">
                                <i class="fas fa-trash-alt text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div x-show="showLayoutSection" x-collapse>
                        {{-- Select existing layout dropdown --}}
                        <div class="mb-3 flex items-center gap-3">
                            <div class="flex-1">
                                <select x-model="selectedLayoutId" @change="onLayoutSelect()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                                    <option value="">-- Select existing layout --</option>
                                    <template x-for="l in layouts" :key="l.id">
                                        <option :value="l.id" x-text="l.name + ' (' + l.layout_type + ' · ' + l.total_seats + ' seats)'"></option>
                                    </template>
                                </select>
                            </div>
                            <button type="button" @click="selectedLayoutId=''; onLayoutSelect()" x-show="selectedLayoutId" class="text-xs text-gray-400 hover:text-red-500 transition">Clear</button>
                        </div>
                        {{-- Legend --}}
                        <div class="flex flex-wrap items-center gap-3 text-[10px] text-gray-400 mb-3">
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-green-400 mr-1 align-middle"></span> Regular</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-amber-400 mr-1 align-middle"></span> VIP</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-pink-400 mr-1 align-middle"></span> Female</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-purple-400 mr-1 align-middle"></span> Disabled</span>
                            <span><span class="inline-block w-px h-3 bg-gray-200 mx-1"></span></span>
                            <span x-text="layoutGen.rows_count + ' rows × ' + layoutGen.columns_count + ' cols'"></span>
                            <span x-show="layoutGen.deck_count > 1">· <span x-text="layoutGen.deck_count + ' decks'"></span></span>
                        </div>

                        {{-- Seat Grid --}}
                        <div class="bg-gray-50 rounded-xl border border-gray-200 p-4 overflow-auto max-h-[400px]">
                            <div class="flex justify-center min-w-[300px]">
                                <div x-show="layoutSeats.length" class="inline-block">
                                    {{-- Driver --}}
                                    <div class="flex justify-center mb-3">
                                        <div class="w-12 h-12 rounded-full bg-amber-50 border-2 border-amber-200 flex items-center justify-center text-amber-500 shadow-sm">
                                            <i class="fas fa-steering-wheel text-sm"></i>
                                        </div>
                                    </div>
                                    {{-- Deck toggle --}}
                                    <div x-show="layoutGen.deck_count > 1" class="flex gap-2 justify-center mb-3">
                                        <button type="button" @click="layoutDeck='lower'" class="px-3 py-1 text-xs rounded-lg font-medium" :class="layoutDeck==='lower' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border border-gray-200'">Lower</button>
                                        <button type="button" @click="layoutDeck='upper'" class="px-3 py-1 text-xs rounded-lg font-medium" :class="layoutDeck==='upper' ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 border border-gray-200'">Upper</button>
                                    </div>
                                    {{-- Seats grid --}}
                                    <div class="flex justify-center gap-0">
                                        <template x-for="col in leftCols" :key="'l'+col">
                                            <div class="flex flex-col items-center gap-1.5 px-1.5">
                                                <template x-for="row in seatRows" :key="'r'+row">
                                                    <template x-for="s in getSeatsAt(row, col, layoutDeck)" :key="s._key">
                                                        <div class="w-12 h-12 flex flex-col items-center justify-center rounded-lg text-[9px] font-bold border-2 shadow-sm"
                                                             :class="seatColor(s.seat_type)">
                                                            <svg viewBox="0 0 16 16" class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                            <span class="leading-none mt-0.5" x-text="s.seat_label || s.seat_number"></span>
                                                        </div>
                                                    </template>
                                                </template>
                                            </div>
                                        </template>
                                        <div class="w-6 flex flex-col items-center justify-center text-gray-300">
                                            <span class="text-[8px] font-medium tracking-[0.2em] -rotate-90 whitespace-nowrap">AISLE</span>
                                        </div>
                                        <template x-for="col in rightCols" :key="'r'+col">
                                            <div class="flex flex-col items-center gap-1.5 px-1.5">
                                                <template x-for="row in seatRows" :key="'r'+row">
                                                    <template x-for="s in getSeatsAt(row, col, layoutDeck)" :key="s._key">
                                                        <div class="w-12 h-12 flex flex-col items-center justify-center rounded-lg text-[9px] font-bold border-2 shadow-sm"
                                                             :class="seatColor(s.seat_type)">
                                                            <svg viewBox="0 0 16 16" class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                            <span class="leading-none mt-0.5" x-text="s.seat_label || s.seat_number"></span>
                                                        </div>
                                                    </template>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                    <div class="text-[8px] font-bold text-gray-300 uppercase tracking-[0.2em] mt-3 text-center">⟵ Back ⟶</div>
                                </div>
                                <div x-show="!layoutSeats.length" class="py-10 text-center text-gray-400">
                                    <i class="fas fa-couch text-3xl mb-2 block text-gray-200"></i>
                                    <p class="text-xs">No seats in layout</p>
                                    <p class="text-[10px] mt-1">Click "Auto-Generate" to create seats</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Bus' : 'Create Bus'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Auto-Generate Layout Modal --}}
    <div x-show="showLayoutGenerate" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-[60] flex items-center justify-center" @click.self="showLayoutGenerate = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-magic text-blue-500"></i> Generate Seats</h3>
                <button @click="showLayoutGenerate = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="generateLayoutSeats" class="p-6 space-y-3.5">
                <p class="text-xs text-gray-500">This will replace all seats in the layout.</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Layout Type</label>
                        <select x-model="layoutGen.layout_type" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="2x2">2×2</option>
                            <option value="2x1">2×1</option>
                            <option value="3x2">3×2</option>
                            <option value="sleeper">Sleeper</option>
                            <option value="double_decker">Double Decker</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Decks</label>
                        <select x-model.number="layoutGen.deck_count" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="1">Single</option>
                            <option value="2">Double</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Rows</label>
                        <input type="number" x-model.number="layoutGen.rows_count" min="1" max="50" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Columns</label>
                        <input type="number" x-model.number="layoutGen.columns_count" min="1" max="10" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Start Number</label>
                        <input type="number" x-model.number="layoutGen.start_number" min="1" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Prefix</label>
                        <input type="text" x-model="layoutGen.seat_prefix" maxlength="5" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm" placeholder="e.g. A">
                    </div>
                </div>
                <div class="text-xs text-gray-400 bg-gray-50 rounded-lg p-3">
                    <span x-text="'Will generate ' + (layoutGen.rows_count * layoutGen.columns_count * layoutGen.deck_count) + ' seats'"></span>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showLayoutGenerate = false" class="px-5 py-2 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm"><i class="fas fa-magic mr-1"></i> Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function busesData() {
    const chairSvg = '<svg viewBox="0 0 16 16" class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>';
    return {
        buses: [], busTypes: [], busCategories: [], layouts: [], showForm: false, editing: false, search: '', statusFilter: '',
        form: { bus_number:'', registration_number:'', bus_type_id:'', bus_category_id:'', capacity:40, manufacturer:'', model:'', manufacture_year:'', color:'', status:'active', has_ac:true, has_wifi:false, has_usb:false, has_restroom:false, entertainment_system:false },
        // Layout state
        showLayoutSection: false, showLayoutGenerate: false,
        layoutSeats: [],
        layoutGen: { layout_type:'2x2', rows_count:10, columns_count:4, deck_count:1, start_number:1, seat_prefix:'' },
        layoutDeck: 'lower',
        selectedLayoutId: '',

        async init() {
            await Promise.all([this.loadBusTypes(), this.loadBusCategories(), this.loadLayoutsList()]);
            await this.loadBuses();
        },
        async loadBuses() {
            let url = '/buses?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.buses = d.data || [];
        },
        async loadBusTypes() { const d = await apiFetch('/bus-types'); this.busTypes = d?.data || []; },
        async loadBusCategories() { const d = await apiFetch('/bus-categories'); this.busCategories = d?.data || []; },
        async loadLayoutsList() { const d = await apiFetch('/seat-layouts?per_page=100'); this.layouts = d?.data || []; },
        openForm() {
            this.editing = false;
            const empty = { bus_number:'', registration_number:'', bus_type_id:'', bus_category_id:'', capacity:40, manufacturer:'', model:'', manufacture_year:'', color:'', status:'active', has_ac:true, has_wifi:false, has_usb:false, has_restroom:false, entertainment_system:false };
            this.form = empty;
            this.layoutSeats = [];
            this.layoutGen = { layout_type:'2x2', rows_count:10, columns_count:4, deck_count:1, start_number:1, seat_prefix:'' };
            this.selectedLayoutId = '';
            this.showLayoutSection = false;
            this.showForm = true;
        },
        async editBus(bus) {
            this.editing = true;
            this.form = { ...bus, bus_type_id: bus.bus_type_id || (bus.bus_type?.id || ''), bus_category_id: bus.bus_category_id || (bus.bus_category?.id || '') };
            this.showForm = true;
            // Load layout data
            this.layoutSeats = [];
            this.selectedLayoutId = '';
            if (bus.seat_layouts?.length) {
                const d = await apiFetch('/seat-layouts/' + bus.seat_layouts[0].id);
                if (d?.success) {
                    this.layoutSeats = d.data.seats || [];
                    this.layoutGen = {
                        layout_type: d.data.layout_type || '2x2',
                        rows_count: d.data.rows_count || 10,
                        columns_count: d.data.columns_count || 4,
                        deck_count: d.data.deck_count || 1,
                        start_number: 1, seat_prefix: ''
                    };
                }
            }
            this.showLayoutSection = this.layoutSeats.length > 0;
        },
        async saveBus() {
            const payload = { ...this.form };
            if (this.layoutSeats.length) {
                const gen = this.layoutGen;
                payload.layout = {
                    name: 'Layout for ' + (this.form.bus_number || 'Bus'),
                    layout_type: gen.layout_type,
                    total_seats: this.layoutSeats.length,
                    rows_count: gen.rows_count,
                    columns_count: gen.columns_count,
                    deck_count: gen.deck_count,
                    seats: this.layoutSeats.map(s => ({
                        seat_number: s.seat_number,
                        seat_label: s.seat_label || s.seat_number,
                        row_number: parseInt(s.row_number) || 1,
                        column_number: parseInt(s.column_number) || 1,
                        deck: s.deck || 'lower',
                        seat_type: s.seat_type || 'regular',
                        position_x: parseInt(s.position_x) || 0,
                        position_y: parseInt(s.position_y) || 0,
                        is_window: !!s.is_window,
                        is_aisle: !!s.is_aisle,
                        is_near_exit: !!s.is_near_exit,
                        is_near_restroom: !!s.is_near_restroom,
                    }))
                };
            }
            const url = this.editing ? '/buses/' + this.form.id : '/buses';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(payload) });
            if (d.success) { this.showForm = false; await this.loadBuses(); }
            else alert(d.message || 'Error');
        },
        async deleteBus(id) { if (!confirm('Delete this bus?')) return; const d = await apiFetch('/buses/' + id, { method: 'DELETE' }); if (d.success) await this.loadBuses(); },

        async onLayoutSelect() {
            if (!this.selectedLayoutId) { this.layoutSeats = []; return; }
            const d = await apiFetch('/seat-layouts/' + this.selectedLayoutId);
            if (d?.success) {
                this.layoutSeats = (d.data.seats || []).map((s, i) => ({ ...s, _key: s._key || (s.deck || 'lower') + '_' + s.row_number + '_' + s.column_number + '_' + i }));
                this.layoutGen = {
                    layout_type: d.data.layout_type || '2x2',
                    rows_count: d.data.rows_count || 10,
                    columns_count: d.data.columns_count || 4,
                    deck_count: d.data.deck_count || 1,
                    start_number: 1, seat_prefix: ''
                };
            }
        },
        // Layout methods
        openLayoutGenerate() {
            if (!this.layoutSeats.length) {
                this.layoutGen = { layout_type:'2x2', rows_count:10, columns_count:4, deck_count:1, start_number:1, seat_prefix:'' };
            }
            this.showLayoutGenerate = true;
        },
        clearLayout() {
            if (confirm('Clear all seats from this layout?')) {
                this.layoutSeats = [];
            }
        },
        generateLayoutSeats() {
            const gen = this.layoutGen;
            const rows = gen.rows_count;
            const cols = gen.columns_count;
            const decks = gen.deck_count;
            const startNum = gen.start_number;
            const prefix = gen.seat_prefix;
            const seats = [];
            let num = startNum;
            const types = ['regular', 'regular', 'vip', 'regular', 'female_reserved', 'regular', 'disabled_reserved', 'regular'];
            const decksList = decks > 1 ? ['lower', 'upper'] : ['lower'];
            decksList.forEach(deck => {
                for (let r = 1; r <= rows; r++) {
                    for (let c = 1; c <= cols; c++) {
                        const label = prefix ? prefix + num : String.fromCharCode(64 + r) + num;
                        seats.push({
                            _key: deck + '_' + r + '_' + c,
                            seat_number: String(num),
                            seat_label: label,
                            row_number: r,
                            column_number: c,
                            deck: deck,
                            seat_type: types[(r + c) % types.length],
                            is_window: c === 1 || c === cols,
                            is_aisle: false,
                            is_near_exit: r <= 1 || r >= rows,
                            is_near_restroom: r >= rows - 1,
                            is_active: true,
                            position_x: (c - 1) * 60,
                            position_y: (r - 1) * 70 + (deck === 'upper' ? 400 : 0),
                        });
                        num++;
                    }
                }
            });
            this.layoutSeats = seats;
            this.showLayoutGenerate = false;
        },

        get seatRows() {
            if (!this.layoutSeats.length) return [];
            const s = new Set();
            this.layoutSeats.filter(s2 => (s2.deck || 'lower') === this.layoutDeck).forEach(s2 => s.add(parseInt(s2.row_number)));
            return Array.from(s).sort((a, b) => a - b);
        },
        get allCols() {
            if (!this.layoutSeats.length) return [];
            const s = new Set();
            this.layoutSeats.filter(s2 => (s2.deck || 'lower') === this.layoutDeck).forEach(s2 => s.add(parseInt(s2.column_number)));
            return Array.from(s).sort((a, b) => a - b);
        },
        get leftCols() {
            const c = this.allCols;
            return c.slice(0, Math.ceil(c.length / 2));
        },
        get rightCols() {
            const c = this.allCols;
            return c.slice(Math.ceil(c.length / 2));
        },
        getSeatsAt(row, col, deck) {
            return this.layoutSeats.filter(s =>
                parseInt(s.row_number) === parseInt(row) &&
                parseInt(s.column_number) === parseInt(col) &&
                (s.deck || 'lower') === (deck || 'lower')
            );
        },
        seatColor(type) {
            const m = {
                regular: 'bg-green-50 border-green-300 text-green-700',
                vip: 'bg-amber-50 border-amber-300 text-amber-700',
                female_reserved: 'bg-pink-50 border-pink-300 text-pink-600',
                disabled_reserved: 'bg-purple-50 border-purple-300 text-purple-700'
            };
            return m[type] || 'bg-gray-50 border-gray-300 text-gray-500';
        }
    }
}
</script>
@endpush
@endsection