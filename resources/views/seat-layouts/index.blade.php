@extends('layouts.app')
@section('content')
<div x-data="seatLayoutsData()" x-init="init()" x-cloak>

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> New Layout
        </button>
    </div>

    {{-- Layouts Table --}}
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm" x-show="!activeLayout">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadLayouts()" placeholder="Search layouts..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <select x-model="layoutTypeFilter" @change="loadLayouts()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Types</option>
                    <option value="2x2">2×2</option>
                    <option value="2x1">2×1</option>
                    <option value="3x2">3×2</option>
                    <option value="sleeper">Sleeper</option>
                    <option value="double_decker">Double Decker</option>
                </select>
                <select x-model="activeFilter" @change="loadLayouts()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Rows × Cols</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Decks</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Seats</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Active</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="l in layouts" :key="l.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-gray-900" x-text="l.name"></span>
                                <div class="text-xs text-gray-400 mt-0.5" x-text="l.description || '—'"></div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full"
                                      :class="{'bg-blue-50 text-blue-700': l.layout_type === '2x2', 'bg-purple-50 text-purple-700': l.layout_type === '2x1', 'bg-teal-50 text-teal-700': l.layout_type === '3x2', 'bg-amber-50 text-amber-700': l.layout_type === 'sleeper', 'bg-indigo-50 text-indigo-700': l.layout_type === 'double_decker'}"
                                      x-text="l.layout_type === 'double_decker' ? 'Double Decker' : l.layout_type"></span>
                            </td>
                            <td class="py-3.5 px-4 text-center text-gray-700" x-text="l.rows_count + ' × ' + l.columns_count"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-xs" x-text="l.deck_count > 1 ? '2 Decks' : 'Single'"></span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-semibold text-gray-800" x-text="l.total_seats"></span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="w-2 h-2 inline-block rounded-full" :class="l.is_active ? 'bg-green-500' : 'bg-gray-300'"></span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="openBuilder(l)" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition" title="Open Builder"><i class="fas fa-cube"></i></button>
                                    <button @click="editLayout(l)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteLayout(l.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!layouts.length">
                        <td colspan="7" class="py-16 text-center text-gray-400">
                            <i class="fas fa-couch text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No seat layouts yet</p>
                            <p class="text-sm mt-1">Create your first layout to start building bus seat arrangements</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- === SEAT BUILDER === --}}
    <div x-show="activeLayout" x-transition.duration.300ms>
        {{-- Builder Header --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
            <div class="px-5 py-4 flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-4">
                    <button @click="activeLayout = null; loadLayouts()" class="p-2 hover:bg-gray-100 rounded-lg text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-arrow-left"></i>
                    </button>
                    <div>
                        <h3 class="font-semibold text-gray-900 text-lg" x-text="activeLayout.name"></h3>
                        <p class="text-xs text-gray-400">
                            <span x-text="activeLayout.layout_type === 'double_decker' ? 'Double Decker' : activeLayout.layout_type"></span>
                            · <span x-text="activeLayout.rows_count + ' rows × ' + activeLayout.columns_count + ' cols'"></span>
                            · <span x-text="activeLayout.total_seats + ' seats'"></span>
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <select x-model="selectedDeck" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white" x-show="activeLayout.deck_count > 1">
                        <option value="lower">Lower Deck</option>
                        <option value="upper">Upper Deck</option>
                    </select>
                    <button @click="openGenerateModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition flex items-center gap-2">
                        <i class="fas fa-magic"></i> Auto-Generate
                    </button>
                    <button @click="saveSeats()" class="px-4 py-2 bg-[#37a000] text-white rounded-lg text-sm font-medium hover:bg-[#2d8500] transition flex items-center gap-2">
                        <i class="fas fa-save"></i> Save
                    </button>
                </div>
            </div>
        </div>

        <div class="flex gap-4 flex-col lg:flex-row">
            {{-- Toolbox Panel --}}
            <div class="w-full lg:w-48 bg-white rounded-xl border border-gray-200 shadow-sm shrink-0">
                <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
                    <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fas fa-tools"></i> Elements
                    </h4>
                    <span class="text-[10px] text-gray-400" x-text="canvasElements.length + ' placed'"></span>
                </div>
                <div class="p-3 space-y-3">
                    {{-- Seats group --}}
                    <div>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5 px-1">Seats</p>
                        <template x-for="tool in toolboxSeats" :key="tool.seat_type || tool.element_type">
                            <div draggable="true"
                                 @dragstart="onToolDragStart($event, tool)"
                                 class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium cursor-grab active:cursor-grabbing hover:bg-gray-50 border border-transparent hover:border-gray-200 transition select-none mb-1"
                                 :class="tool.color">
                                <template x-if="tool.icon.startsWith('svg_')">
                                    <span x-html="tool.icon === 'svg_half_wheel' ? halfWheelSvg : tool.icon === 'svg_moto_engine' ? motoEngineSvg : ''" class="w-4 text-center inline-flex items-center justify-center shrink-0"></span>
                                </template>
                                <template x-if="!tool.icon.startsWith('svg_')">
                                    <i :class="tool.icon" class="w-4 text-center text-sm shrink-0"></i>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium truncate" x-text="tool.label"></div>
                                    <div class="text-[9px] text-gray-400 opacity-0 group-hover:opacity-100 transition" x-text="tool.hint || ''"></div>
                                </div>
                                <i class="fas fa-grip-lines text-gray-300 text-xs shrink-0"></i>
                            </div>
                        </template>
                    </div>
                    {{-- Bus parts group --}}
                    <div>
                        <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider mb-1.5 px-1">Bus Parts</p>
                        <template x-for="tool in toolboxParts" :key="tool.element_type">
                            <div draggable="true"
                                 @dragstart="onToolDragStart($event, tool)"
                                 class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-medium cursor-grab active:cursor-grabbing hover:bg-gray-50 border border-transparent hover:border-gray-200 transition select-none mb-1"
                                 :class="tool.color">
                                <template x-if="tool.icon.startsWith('svg_')">
                                    <span x-html="tool.icon === 'svg_half_wheel' ? halfWheelSvg : tool.icon === 'svg_moto_engine' ? motoEngineSvg : ''" class="w-4 text-center inline-flex items-center justify-center shrink-0"></span>
                                </template>
                                <template x-if="!tool.icon.startsWith('svg_')">
                                    <i :class="tool.icon" class="w-4 text-center text-sm shrink-0"></i>
                                </template>
                                <div class="flex-1 min-w-0">
                                    <div class="font-medium truncate" x-text="tool.label"></div>
                                </div>
                                <i class="fas fa-grip-lines text-gray-300 text-xs shrink-0"></i>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Builder Canvas --}}
            <div class="flex-1 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden flex flex-col">
                {{-- Canvas toolbar --}}
                <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <div class="flex items-center gap-2.5 text-xs text-gray-400">
                        <i class="fas fa-arrows-alt"></i>
                        <span>Drag from toolbox or reposition elements</span>
                    </div>
                    <div class="flex items-center gap-2">
                        {{-- Zoom controls --}}
                        <div class="flex items-center gap-1 bg-gray-100 rounded-lg px-2 py-1">
                            <button @click="canvasZoom = Math.max(0.5, canvasZoom - 0.1)" class="w-6 h-6 flex items-center justify-center rounded hover:bg-white text-gray-500 hover:text-gray-700 transition text-xs" title="Zoom out"><i class="fas fa-minus"></i></button>
                            <span class="text-xs font-medium text-gray-600 w-10 text-center" x-text="Math.round(canvasZoom * 100) + '%'"></span>
                            <button @click="canvasZoom = Math.min(2, canvasZoom + 0.1)" class="w-6 h-6 flex items-center justify-center rounded hover:bg-white text-gray-500 hover:text-gray-700 transition text-xs" title="Zoom in"><i class="fas fa-plus"></i></button>
                            <button @click="canvasZoom = 1" class="w-6 h-6 flex items-center justify-center rounded hover:bg-white text-gray-500 hover:text-gray-700 transition text-xs ml-1" title="Reset zoom"><i class="fas fa-expand"></i></button>
                        </div>
                        {{-- Canvas size controls --}}
                        <div class="flex items-center gap-1.5 text-xs text-gray-500 border-l border-gray-200 pl-3">
                            <i class="fas fa-arrows-alt text-gray-400"></i>
                            <label class="flex items-center gap-1">
                                <span class="text-[10px] text-gray-400">W</span>
                                <input type="number" x-model.number="canvasSize.width" min="300" max="2000" step="50" class="w-14 border border-gray-200 rounded px-1.5 py-1 text-xs text-center">
                            </label>
                            <span class="text-gray-300">×</span>
                            <label class="flex items-center gap-1">
                                <span class="text-[10px] text-gray-400">H</span>
                                <input type="number" x-model.number="canvasSize.height" min="300" max="2000" step="50" class="w-14 border border-gray-200 rounded px-1.5 py-1 text-xs text-center">
                            </label>
                        </div>
                        {{-- Legend --}}
                        <div class="hidden sm:flex items-center gap-2.5 text-[10px] text-gray-400 border-l border-gray-200 pl-3">
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-blue-500 mr-1 align-middle"></span> Regular</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-amber-500 mr-1 align-middle"></span> VIP</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-green-500 mr-1 align-middle"></span> Female</span>
                            <span><span class="inline-block w-2.5 h-2.5 rounded bg-purple-500 mr-1 align-middle"></span> Disabled</span>
                        </div>
                    </div>
                </div>

                {{-- Deck Label --}}
                <div x-show="activeLayout.deck_count > 1" class="text-center py-2 bg-gray-50/50 border-b border-gray-100">
                    <span class="inline-block px-4 py-0.5 bg-white rounded-full text-xs font-semibold text-gray-500" x-text="selectedDeck === 'lower' ? '▼ Lower Deck' : '▲ Upper Deck'"></span>
                </div>

                {{-- Canvas area with bus frame --}}
                <div class="flex-1 overflow-auto p-6 bg-gray-50/50" style="max-height:calc(100vh - 350px)">
                    <div class="flex justify-center" :style="{ transform: 'scale(' + canvasZoom + ')', transformOrigin: 'top center' }">
                        <div class="relative"
                             @dragover.prevent="onCanvasDragOver"
                             @drop.prevent="onCanvasDrop($event)"
                             @dragleave="onCanvasDragLeave"
                             tabindex="0"
                             @keydown.escape="selectedElement = null">
                            {{-- Bus body outline --}}
                            <div class="relative bg-white rounded-3xl border-2 border-gray-300 shadow-inner overflow-hidden"
                                 :style="{ minWidth: canvasSize.width + 'px', minHeight: canvasSize.height + 'px' }">
                                {{-- Grid lines inside bus --}}
                                <svg class="absolute inset-0 w-full h-full pointer-events-none" style="z-index:0">
                                    <defs>
                                        <pattern id="grid-bus" width="40" height="40" patternUnits="userSpaceOnUse">
                                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#f3f4f6" stroke-width="0.5"/>
                                        </pattern>
                                    </defs>
                                    <rect width="100%" height="100%" fill="url(#grid-bus)"/>
                                </svg>

                                {{-- Front indicator --}}
                                <div class="absolute top-0 left-0 right-0 z-10 flex justify-center">
                                    <div class="bg-amber-50 border-x border-b border-amber-200 rounded-b-xl px-6 py-1">
                                        <span class="text-[9px] font-bold text-amber-600 uppercase tracking-[0.3em]">⟵ Front ⟶</span>
                                    </div>
                                </div>

                                {{-- Back indicator --}}
                                <div class="absolute bottom-0 left-0 right-0 z-10 flex justify-center pointer-events-none">
                                    <span class="text-[9px] font-bold text-gray-300 uppercase tracking-[0.3em]">⟵ Back ⟶</span>
                                </div>

                                {{-- Driver position hint on empty --}}
                                <div x-show="!canvasElements.length" class="absolute inset-0 z-10 flex items-center justify-center pointer-events-none">
                                    <div class="text-center text-gray-300">
                                        <i class="fas fa-bus text-5xl mb-3 block opacity-30"></i>
                                        <p class="text-sm font-medium">Drag elements from the toolbox</p>
                                        <p class="text-xs mt-1">Drop seats and bus parts onto this bus</p>
                                    </div>
                                </div>

                                {{-- Drop indicator --}}
                                <div x-show="isDragOver" class="absolute inset-0 z-20 bg-indigo-50/30 border-2 border-indigo-300 border-dashed rounded-3xl pointer-events-none flex items-center justify-center">
                                    <span class="bg-white text-indigo-600 text-sm font-semibold px-4 py-2 rounded-lg shadow-md"><i class="fas fa-plus-circle mr-1.5"></i> Drop element here</span>
                                </div>

                                {{-- Canvas Elements --}}
                                <div class="relative z-10 p-4" id="seatGrid" @click.self="selectedElement = null"
                                     :style="{ minWidth: (canvasSize.width - 8) + 'px', minHeight: (canvasSize.height - 8) + 'px' }">
                                    <template x-for="(el, idx) in canvasElements" :key="el._uid">
                                        <div draggable="true"
                                             @dragstart="onElDragStart($event, idx)"
                                             @dragover.prevent="onElDragOver($event, idx)"
                                             @drop.prevent="onElDrop($event, idx)"
                                             @dragend="onElDragEnd"
                                             @click.stop="selectElement(el)"
                                             class="absolute rounded-xl border-2 flex flex-col items-center justify-center text-xs font-bold shadow-sm hover:shadow-md transition-all select-none cursor-grab active:cursor-grabbing"
                                             :class="elementClasses(el)"
                                             :style="{ left: el.position_x + 'px', top: el.position_y + 'px', width: el._w + 'px', height: el._h + 'px' }"
                                             :title="el.element_type === 'seat' ? el.seat_label + ' (' + (el.seat_type || 'regular').replace('_',' ') + ')' : el.label">
                                             {{-- Seat elements --}}
                                             <template x-if="el.element_type === 'seat'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full relative">
                                                     <svg viewBox="0 0 16 16" class="w-5 h-5 mx-auto" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                     <span class="mt-0.5 leading-none" x-text="el.seat_label"></span>
                                                 </div>
                                             </template>
                                             {{-- Driver Seat --}}
                                             <template x-if="el.element_type === 'driver_seat'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full relative">
                                                     <div class="absolute -top-2 -right-2 w-5 h-5 bg-amber-400 rounded-full flex items-center justify-center text-white shadow-sm" x-html="halfWheelSvg.replace('w-4 h-4', 'w-3 h-3')"></div>
                                                     <svg viewBox="0 0 16 16" class="w-5 h-5 mx-auto" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5" width="12" height="8" rx="1.5" fill="currentColor"/><rect x="4" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/><rect x="9.5" y="13" width="2.5" height="3" rx="0.5" fill="currentColor"/></svg>
                                                     <span class="mt-0.5 leading-none" x-text="el.seat_label || 'Driver'"></span>
                                                 </div>
                                             </template>
                                             {{-- Driver icon --}}
                                             <template x-if="el.element_type === 'driver'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full">
                                                     <span x-html="halfWheelSvg.replace('w-4 h-4', 'w-6 h-6')" class="inline-flex items-center justify-center"></span>
                                                     <span class="text-[9px] mt-0.5 leading-none">Driver</span>
                                                 </div>
                                             </template>
                                             {{-- Engine icon --}}
                                             <template x-if="el.element_type === 'engine'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full">
                                                     <span x-html="motoEngineSvg.replace('w-4 h-4', 'w-6 h-6')" class="inline-flex items-center justify-center"></span>
                                                     <span class="text-[9px] mt-0.5 leading-none">Engine</span>
                                                 </div>
                                             </template>
                                             {{-- Door icon --}}
                                             <template x-if="el.element_type === 'door'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full">
                                                     <i class="fas fa-door-open text-lg"></i>
                                                     <span class="text-[9px] mt-0.5 leading-none">Door</span>
                                                 </div>
                                             </template>
                                             {{-- Stairs icon --}}
                                             <template x-if="el.element_type === 'stairs'">
                                                 <div class="flex flex-col items-center justify-center w-full h-full">
                                                     <i class="fas fa-arrow-up-wide-short text-lg"></i>
                                                     <span class="text-[9px] mt-0.5 leading-none">Stairs</span>
                                                 </div>
                                             </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Element Inspector Panel --}}
            <div class="w-full lg:w-80 bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h4 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                        <i class="fas fa-cog text-gray-400"></i> Inspector
                    </h4>
                    <template x-if="selectedElement">
                        <button @click="selectedElement = null" class="text-xs text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times"></i></button>
                    </template>
                </div>
                <div class="p-5">
                    <template x-if="!selectedElement">
                        <div class="text-center py-8 text-gray-400 text-sm">
                            <i class="fas fa-mouse-pointer text-3xl mb-3 block text-gray-200"></i>
                            <p>Click an element on the canvas to edit its properties</p>
                            <p class="text-xs mt-2 text-gray-300">Tip: Press <kbd class="bg-gray-100 px-1 rounded text-[10px]">Del</kbd> to delete</p>
                        </div>
                    </template>
                    <template x-if="selectedElement">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center text-white text-xs font-bold shadow-sm" :class="selectedElement.element_type === 'seat' ? getSeatColor(selectedElement.seat_type) : 'bg-gray-500'">
                                    <template x-if="selectedElement.element_type === 'driver_seat'">
                                        <span x-html="halfWheelSvg.replace('w-4 h-4', 'w-5 h-5')" class="inline-flex items-center justify-center"></span>
                                    </template>
                                    <template x-if="selectedElement.element_type === 'engine'">
                                        <span x-html="motoEngineSvg.replace('w-4 h-4', 'w-5 h-5')" class="inline-flex items-center justify-center"></span>
                                    </template>
                                    <template x-if="selectedElement.element_type !== 'driver_seat' && selectedElement.element_type !== 'engine'">
                                        <i :class="selectedElement.element_type === 'seat' ? 'fas fa-chair' : selectedElement.element_type === 'driver' ? 'fas fa-steering-wheel' : selectedElement.element_type === 'door' ? 'fas fa-door-open' : 'fas fa-arrow-up-wide-short'" class="text-sm"></i>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800 capitalize" x-text="selectedElement.element_type === 'driver_seat' ? 'Driver Seat' : selectedElement.element_type === 'seat' ? (selectedElement.seat_type || 'regular').replace('_',' ') + ' Seat' : selectedElement.element_type"></p>
                                    <p class="text-xs text-gray-400" x-text="'Label: ' + (selectedElement.seat_label || selectedElement.label || '—') + ' · #' + (selectedElement.seat_number || '—')"></p>
                                </div>
                            </div>

                            <template x-if="selectedElement.element_type === 'seat'">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1.5">Seat Type</label>
                                    <select x-model="selectedElement.seat_type" @change="markDirty()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                                        <option value="regular">Regular</option>
                                        <option value="vip">VIP</option>
                                        <option value="female_reserved">Female Reserved</option>
                                        <option value="disabled_reserved">Disabled Reserved</option>
                                    </select>
                                </div>
                            </template>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Label</label>
                                <input type="text" x-model="selectedElement.seat_label" @input="markDirty()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-500 mb-1.5">Number</label>
                                <input type="text" x-model="selectedElement.seat_number" @input="markDirty()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                            </div>

                            <template x-if="selectedElement.element_type === 'seat'">
                                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-gray-100">
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" x-model="selectedElement.is_window" @change="markDirty()" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span>Window</span>
                                    </label>
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" x-model="selectedElement.is_aisle" @change="markDirty()" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span>Aisle</span>
                                    </label>
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" x-model="selectedElement.is_near_exit" @change="markDirty()" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span>Near Exit</span>
                                    </label>
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" x-model="selectedElement.is_near_restroom" @change="markDirty()" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span>Near Restroom</span>
                                    </label>
                                </div>
                            </template>

                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-gray-100">
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Position X</label>
                                    <input type="number" x-model.number="selectedElement.position_x" @input="markDirty()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-500 mb-1">Position Y</label>
                                    <input type="number" x-model.number="selectedElement.position_y" @input="markDirty()" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                                </div>
                            </div>

                            <template x-if="selectedElement.element_type === 'seat'">
                                <div class="pt-2">
                                    <label class="flex items-center gap-2 text-sm">
                                        <input type="checkbox" x-model="selectedElement.is_active" @change="markDirty()" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span>Active / Available</span>
                                    </label>
                                </div>
                            </template>

                            <div class="flex gap-2 pt-2 border-t border-gray-100">
                                <button @click="duplicateElement()" class="flex-1 px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 rounded-lg transition flex items-center justify-center gap-1.5 border border-gray-200">
                                    <i class="fas fa-copy"></i> Duplicate
                                </button>
                                <button @click="deleteElement()" class="flex-1 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition flex items-center justify-center gap-1.5 border border-red-200">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    {{-- Create/Edit Layout Modal --}}
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showForm = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas" :class="editing ? 'fa-edit' : 'fa-plus-circle'"></i>
                    <span x-text="editing ? 'Edit Layout' : 'New Layout'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveLayout" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Layout Name *</label>
                    <input type="text" x-model="form.name" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500" placeholder="e.g. Standard AC Layout">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500" placeholder="Optional description"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Layout Type *</label>
                    <select x-model="form.layout_type" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                        <option value="2x2">2×2 (Standard) — 4 seats per row</option>
                        <option value="2x1">2×1 (Premium) — 3 seats per row</option>
                        <option value="3x2">3×2 (Standard) — 5 seats per row</option>
                        <option value="sleeper">Sleeper — Berth style</option>
                        <option value="double_decker">Double Decker — Two decks</option>
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Rows *</label>
                        <input type="number" x-model.number="form.rows_count" min="1" max="50" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Columns *</label>
                        <input type="number" x-model.number="form.columns_count" min="1" max="10" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Decks</label>
                        <select x-model.number="form.deck_count" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                            <option value="1">1 (Single)</option>
                            <option value="2">2 (Double)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Total Seats *</label>
                    <input type="number" x-model.number="form.total_seats" min="1" max="200" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Layout' : 'Create Layout'"></button>
                </div>
            </form>
        </div>
    </div>

    {{-- Auto-Generate Modal --}}
    <div x-show="showGenerate" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" @click.self="showGenerate = false">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-magic text-blue-500"></i> Auto-Generate Seats</h3>
                <button @click="showGenerate = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="generateSeats" class="p-6 space-y-4">
                <p class="text-sm text-gray-500">This will <strong>replace all existing seats</strong> in this layout. Configure the generation rules below.</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Layout Type</label>
                        <select x-model="genForm.layout_type" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="2x2">2×2</option>
                            <option value="2x1">2×1</option>
                            <option value="3x2">3×2</option>
                            <option value="sleeper">Sleeper</option>
                            <option value="double_decker">Double Decker</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Decks</label>
                        <select x-model.number="genForm.deck_count" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="1">Single Deck</option>
                            <option value="2">Double Deck</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Rows</label>
                        <input type="number" x-model.number="genForm.rows_count" min="1" max="50" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Columns</label>
                        <input type="number" x-model.number="genForm.columns_count" min="1" max="10" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Start Number</label>
                        <input type="number" x-model.number="genForm.start_number" min="1" max="100" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">Seat Prefix</label>
                        <input type="text" x-model="genForm.seat_prefix" maxlength="5" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm" placeholder="e.g. A, B">
                    </div>
                </div>
                <div class="text-xs text-gray-400 bg-gray-50 rounded-lg p-3">
                    <p class="font-medium text-gray-500 mb-1">Preview:</p>
                    <p x-text="'Will generate ' + (genForm.rows_count * genForm.columns_count * genForm.deck_count) + ' seats in a ' + genForm.rows_count + '×' + genForm.columns_count + ' grid' + (genForm.deck_count > 1 ? ' across ' + genForm.deck_count + ' decks' : '')"></p>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="showGenerate = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm">
                        <i class="fas fa-magic mr-1"></i> Generate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function seatLayoutsData() {
    let _uid = 1000;
    return {
        layouts: [], seats: [], activeLayout: null, selectedElement: null,
        search: '', layoutTypeFilter: '', activeFilter: '',
        selectedDeck: 'lower', dirty: false, dragIdx: null,
        showForm: false, editing: false, showGenerate: false,
        isDragOver: false, canvasZoom: 1,
        form: { name: '', description: '', layout_type: '2x2', total_seats: 40, rows_count: 10, columns_count: 4, deck_count: 1 },
        genForm: { layout_type: '2x2', rows_count: 10, columns_count: 4, deck_count: 1, start_number: 1, seat_prefix: '' },
        layoutConfig: { busElements: [] },
        canvasSize: { width: 500, height: 400 },

        halfWheelSvg: '<svg viewBox="0 0 20 20" class="w-4 h-4 inline-block" xmlns="http://www.w3.org/2000/svg"><path d="M3 10 A7 7 0 0 1 17 10" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="10" cy="10" r="1.5" fill="none" stroke="currentColor" stroke-width="1"/><line x1="10" y1="4.5" x2="10" y2="8.5" stroke="currentColor" stroke-width="0.8"/><line x1="6.5" y1="6" x2="9" y2="8.5" stroke="currentColor" stroke-width="0.8"/><line x1="13.5" y1="6" x2="11" y2="8.5" stroke="currentColor" stroke-width="0.8"/></svg>',
        motoEngineSvg: '<svg viewBox="0 0 22 16" class="w-4 h-4 inline-block" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="5.5" width="18" height="9" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="7.5" cy="4" r="2.5" fill="none" stroke="currentColor" stroke-width="1.3"/><circle cx="14.5" cy="4" r="2.5" fill="none" stroke="currentColor" stroke-width="1.3"/><circle cx="7.5" cy="4" r="0.9" fill="currentColor"/><circle cx="14.5" cy="4" r="0.9" fill="currentColor"/></svg>',

        toolboxSeats: [
            { type: 'seat', seat_type: 'regular', label: 'Regular Seat', icon: 'fas fa-chair', color: 'text-blue-700 bg-blue-50', hint: 'Standard passenger seat' },
            { type: 'seat', seat_type: 'vip', label: 'VIP Seat', icon: 'fas fa-crown', color: 'text-amber-700 bg-amber-50', hint: 'Premium VIP seat' },
            { type: 'seat', seat_type: 'female_reserved', label: 'Female Seat', icon: 'fas fa-person-dress', color: 'text-green-700 bg-green-50', hint: 'Reserved for women' },
            { type: 'seat', seat_type: 'disabled_reserved', label: 'Disabled Seat', icon: 'fas fa-wheelchair', color: 'text-purple-700 bg-purple-50', hint: 'Accessible seating' },
            { type: 'bus_element', element_type: 'driver_seat', label: 'Driver Seat', icon: 'svg_half_wheel', color: 'text-amber-700 bg-amber-50', _w: 62, _h: 70, hint: 'Driver cabin seat' },
        ],
        toolboxParts: [
            { type: 'bus_element', element_type: 'engine', label: 'Engine', icon: 'svg_moto_engine', color: 'text-gray-700 bg-gray-100', _w: 80, _h: 80 },
            { type: 'bus_element', element_type: 'door', label: 'Door', icon: 'fas fa-door-open', color: 'text-blue-700 bg-blue-50', _w: 60, _h: 80 },
            { type: 'bus_element', element_type: 'stairs', label: 'Stairs', icon: 'fas fa-arrow-up-wide-short', color: 'text-indigo-700 bg-indigo-50', _w: 60, _h: 80 },
        ],

        async init() { await this.loadLayouts(); },

        get canvasElements() {
            const seats = this.seats.filter(s => s.deck === this.selectedDeck).map(s => {
                let px = parseInt(s.position_x) || (parseInt(s.column_number) - 1) * 72;
                let py = parseInt(s.position_y) || (parseInt(s.row_number) - 1) * 78;
                return { ...s, element_type: s.element_type || 'seat', _uid: 'seat_' + (s.id || s._tempId), _w: 62, _h: 70, position_x: px, position_y: py };
            });
            const els = (this.layoutConfig.busElements || []).filter(e => (e.deck || 'lower') === this.selectedDeck).map(e => ({
                ...e,
                _uid: 'el_' + e._id,
                _w: e._w || 80,
                _h: e._h || 70,
                seat_number: e.seat_number || e.label || e.element_type,
                seat_label: e.seat_label || e.label || e.element_type,
            }));
            return [...seats, ...els];
        },

        getSeatColor(type) {
            return {
                regular: 'bg-blue-500', vip: 'bg-amber-500',
                female_reserved: 'bg-green-500', disabled_reserved: 'bg-purple-500'
            }[type] || 'bg-gray-400';
        },

        elementClasses(el) {
            if (this.selectedElement?._uid === el._uid) return 'ring-2 ring-blue-400 ring-offset-2 z-20 shadow-lg';
            if (el.element_type === 'driver_seat') return 'border-amber-300 bg-amber-50 text-amber-700 shadow-sm ring-1 ring-amber-200';
            if (el.element_type === 'driver') return 'border-amber-300 bg-amber-50 text-amber-700';
            if (el.element_type === 'engine') return 'border-gray-300 bg-gray-100 text-gray-600';
            if (el.element_type === 'door') return 'border-blue-300 bg-blue-50 text-blue-700';
            if (el.element_type === 'stairs') return 'border-indigo-300 bg-indigo-50 text-indigo-700';
            if (el.is_active === false || el.is_active === 0) return 'opacity-40 border-gray-200 bg-gray-50 text-gray-500';
            const colors = {
                regular: 'border-blue-200 bg-blue-50 text-blue-700',
                vip: 'border-amber-200 bg-amber-50 text-amber-700',
                female_reserved: 'border-green-200 bg-green-50 text-green-700',
                disabled_reserved: 'border-purple-200 bg-purple-50 text-purple-700'
            };
            return colors[el.seat_type] || 'border-gray-200 bg-gray-50 text-gray-500';
        },

        async loadLayouts() {
            let url = '/seat-layouts?per_page=50';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.layoutTypeFilter) url += '&layout_type=' + this.layoutTypeFilter;
            if (this.activeFilter !== '') url += '&is_active=' + this.activeFilter;
            const d = await apiFetch(url);
            this.layouts = d?.data || [];
        },

        openForm() {
            this.editing = false;
            this.form = { name: '', description: '', layout_type: '2x2', total_seats: 40, rows_count: 10, columns_count: 4, deck_count: 1 };
            this.showForm = true;
        },

        editLayout(l) {
            this.editing = true;
            this.form = {
                id: l.id, name: l.name, description: l.description || '',
                layout_type: l.layout_type, total_seats: l.total_seats,
                rows_count: l.rows_count, columns_count: l.columns_count, deck_count: l.deck_count
            };
            this.showForm = true;
        },

        async saveLayout() {
            const url = this.editing ? '/seat-layouts/' + this.form.id : '/seat-layouts';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(this.form) });
            if (d?.success) { this.showForm = false; await this.loadLayouts(); }
            else alert(d?.message || 'Error saving layout');
        },

        async deleteLayout(id) {
            if (!confirm('Delete this layout permanently?')) return;
            const d = await apiFetch('/seat-layouts/' + id, { method: 'DELETE' });
            if (d?.success) await this.loadLayouts();
            else alert(d?.message || 'Error deleting layout');
        },

        async openBuilder(l) {
            const d = await apiFetch('/seat-layouts/' + l.id);
            if (d?.success) {
                this.activeLayout = d.data;
                this.seats = d.data.seats || [];
                this.layoutConfig = d.data.layout_config || { busElements: [] };
                this.selectedElement = null;
                this.dirty = false;
                this.selectedDeck = this.activeLayout.deck_count > 1 ? 'lower' : 'lower';
            }
        },

        selectElement(el) { this.selectedElement = el; },

        markDirty() { this.dirty = true; },

        deleteElement() {
            if (!this.selectedElement) return;
            const uid = this.selectedElement._uid;
            if (uid && uid.startsWith('el_')) {
                const id = parseInt(uid.replace('el_', ''));
                this.layoutConfig.busElements = (this.layoutConfig.busElements || []).filter(e => e._id !== id);
            } else if (uid && uid.startsWith('seat_')) {
                this.seats = this.seats.filter(s => (s.id ? 'seat_' + s.id : 'seat_' + s._tempId) !== uid);
            }
            this.selectedElement = null;
            this.markDirty();
            this.$nextTick(() => document.querySelector('[tabindex]')?.focus());
        },

        duplicateElement() {
            if (!this.selectedElement) return;
            const el = this.selectedElement;
            const uid = el._uid;
            const offset = 30;
            if (uid && uid.startsWith('el_')) {
                const existing = this.layoutConfig.busElements || [];
                const maxId = existing.reduce((m, e) => Math.max(m, e._id || 0), 0);
                const dup = { ...el, _id: maxId + 1, position_x: el.position_x + offset, position_y: el.position_y + offset };
                delete dup._uid;
                this.layoutConfig.busElements = [...existing, dup];
            } else if (uid && uid.startsWith('seat_')) {
                const newSeat = { ...el };
                delete newSeat._uid; delete newSeat._w; delete newSeat._h; delete newSeat.id; delete newSeat.element_type;
                const existing = this.seats.filter(s => s.deck === this.selectedDeck);
                const maxNum = existing.reduce((m, s) => Math.max(m, parseInt(s.seat_number) || 0), 0);
                newSeat._tempId = 'new_' + Date.now();
                newSeat.seat_label = String(maxNum + 1);
                newSeat.seat_number = String(maxNum + 1);
                newSeat.position_x = el.position_x + offset;
                newSeat.position_y = el.position_y + offset;
                this.seats.push(newSeat);
            }
            this.markDirty();
        },

        async saveSeats() {
            const payload = {
                seats: this.seats.map(s => ({
                    id: s.id, seat_number: s.seat_number, seat_label: s.seat_label,
                    seat_type: s.seat_type, row_number: s.row_number, column_number: s.column_number,
                    position_x: s.position_x, position_y: s.position_y,
                    deck: s.deck || 'lower',
                    is_window: s.is_window, is_aisle: s.is_aisle,
                    is_near_exit: s.is_near_exit, is_near_restroom: s.is_near_restroom, is_active: s.is_active
                }))
            };
            const d = await apiFetch('/seat-layouts/' + this.activeLayout.id + '/seats', {
                method: 'PUT', body: JSON.stringify(payload)
            });
            let ok = d?.success;
            if (this.layoutConfig.busElements?.length) {
                const d2 = await apiFetch('/seat-layouts/' + this.activeLayout.id, {
                    method: 'PUT', body: JSON.stringify({ layout_config: this.layoutConfig })
                });
                ok = d2?.success;
            }
            if (ok) { this.dirty = false; alert('Layout saved!'); }
            else alert(d?.message || 'Error saving layout');
        },

        openGenerateModal() {
            this.genForm = {
                layout_type: this.activeLayout.layout_type,
                rows_count: this.activeLayout.rows_count,
                columns_count: this.activeLayout.columns_count,
                deck_count: this.activeLayout.deck_count,
                start_number: 1, seat_prefix: ''
            };
            this.showGenerate = true;
        },

        async generateSeats() {
            const d = await apiFetch('/seat-layouts/' + this.activeLayout.id + '/generate-seats', {
                method: 'POST', body: JSON.stringify(this.genForm)
            });
            if (d?.success) {
                this.activeLayout = d.data;
                this.seats = d.data.seats || [];
                this.layoutConfig = d.data.layout_config || { busElements: [] };
                this.selectedElement = null;
                this.showGenerate = false;
                this.dirty = false;
            } else {
                alert(d?.message || 'Error generating seats');
            }
        },

        onToolDragStart(e, tool) {
            e.dataTransfer.setData('application/json', JSON.stringify(tool));
            e.dataTransfer.effectAllowed = 'copy';
        },

        onCanvasDragOver() { this.isDragOver = true; },
        onCanvasDragLeave() { this.isDragOver = false; },

        onCanvasDrop(e) {
            this.isDragOver = false;
            const data = e.dataTransfer.getData('application/json');
            if (!data) return;
            const tool = JSON.parse(data);
            const rect = e.currentTarget.getBoundingClientRect();
            const x = Math.round((e.clientX - rect.left - 31) / 20) * 20;
            const y = Math.round((e.clientY - rect.top - 35) / 20) * 20;
            if (tool.type === 'seat') {
                const existing = this.seats.filter(s => s.deck === this.selectedDeck);
                const maxNum = existing.reduce((m, s) => Math.max(m, parseInt(s.seat_number) || 0), 0);
                this.seats.push({
                    _tempId: 'new_' + Date.now(),
                    element_type: 'seat',
                    seat_type: tool.seat_type,
                    seat_label: String(maxNum + 1),
                    seat_number: String(maxNum + 1),
                    row_number: 1, column_number: 1,
                    deck: this.selectedDeck,
                    position_x: x, position_y: y,
                    is_window: false, is_aisle: false,
                    is_near_exit: false, is_near_restroom: false,
                    is_active: true,
                });
            } else if (tool.type === 'bus_element') {
                const existing = this.layoutConfig.busElements || [];
                const maxId = existing.reduce((m, e) => Math.max(m, e._id || 0), 0);
                const isDriverSeat = tool.element_type === 'driver_seat';
                this.layoutConfig.busElements = [...existing, {
                    _id: maxId + 1,
                    element_type: tool.element_type,
                    seat_type: isDriverSeat ? 'vip' : null,
                    label: tool.label,
                    seat_label: isDriverSeat ? 'Driver' : tool.label,
                    seat_number: tool.label,
                    deck: this.selectedDeck,
                    position_x: x, position_y: y,
                    _w: tool._w || 80, _h: tool._h || 80,
                }];
            }
            this.markDirty();
        },

        onElDragStart(e, idx) { this.dragIdx = idx; e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData('text/plain', String(idx)); },
        onElDragOver(e, idx) { e.preventDefault(); if (this.dragIdx === idx) return; },
        onElDrop(e, idx) {
            e.preventDefault();
            if (this.dragIdx === null || this.dragIdx === idx) return;
            const all = this.canvasElements;
            const items = this.seats.filter(s => s.deck === this.selectedDeck);
            const els = this.layoutConfig.busElements || [];
            const moved = all[this.dragIdx];
            const target = all[idx];
            if (!moved || !target) { this.dragIdx = null; return; }
            const swapX = moved.position_x;
            const swapY = moved.position_y;
            if (moved._uid?.startsWith('el_') && target._uid?.startsWith('el_')) {
                const movedEl = els.find(e => e._id === parseInt(moved._uid.replace('el_', '')));
                const targetEl = els.find(e => e._id === parseInt(target._uid.replace('el_', '')));
                if (movedEl && targetEl) {
                    movedEl.position_x = target.position_x;
                    movedEl.position_y = target.position_y;
                    targetEl.position_x = swapX;
                    targetEl.position_y = swapY;
                }
            } else if (moved._uid?.startsWith('seat_') && target._uid?.startsWith('seat_')) {
                const movedSeat = items.find(s => (s.id ? 'seat_' + s.id : 'seat_' + s._tempId) === moved._uid);
                const targetSeat = items.find(s => (s.id ? 'seat_' + s.id : 'seat_' + s._tempId) === target._uid);
                if (movedSeat && targetSeat) {
                    movedSeat.position_x = target.position_x;
                    movedSeat.position_y = target.position_y;
                    targetSeat.position_x = swapX;
                    targetSeat.position_y = swapY;
                }
            } else if (moved._uid?.startsWith('el_') && target._uid?.startsWith('seat_')) {
                const movedEl = els.find(e => e._id === parseInt(moved._uid.replace('el_', '')));
                const targetSeat = items.find(s => (s.id ? 'seat_' + s.id : 'seat_' + s._tempId) === target._uid);
                if (movedEl && targetSeat) {
                    movedEl.position_x = target.position_x;
                    movedEl.position_y = target.position_y;
                    targetSeat.position_x = swapX;
                    targetSeat.position_y = swapY;
                }
            } else if (moved._uid?.startsWith('seat_') && target._uid?.startsWith('el_')) {
                const movedSeat = items.find(s => (s.id ? 'seat_' + s.id : 'seat_' + s._tempId) === moved._uid);
                const targetEl = els.find(e => e._id === parseInt(target._uid.replace('el_', '')));
                if (movedSeat && targetEl) {
                    movedSeat.position_x = target.position_x;
                    movedSeat.position_y = target.position_y;
                    targetEl.position_x = swapX;
                    targetEl.position_y = swapY;
                }
            }
            this.seats = [...this.seats];
            this.layoutConfig = { ...this.layoutConfig, busElements: [...els] };
            this.dragIdx = null;
            this.markDirty();
        },
        onElDragEnd() { this.dragIdx = null; }
    }
}
</script>
@endpush
@endsection