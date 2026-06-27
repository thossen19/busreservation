@extends('layouts.app')
@section('content')
<div x-data="menuManager()" x-init="init()">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Menu Manager</h2>
            <p class="text-sm text-gray-500 mt-0.5">Create and organize header &amp; footer menus</p>
        </div>
        <button @click="openForm()" class="px-4 py-2.5 bg-[#37a000] text-white rounded-lg text-sm font-semibold hover:bg-[#2d8500] transition shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Menu
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Menu List --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                        <i class="fas fa-list text-[#37a000]"></i> Menu Items
                    </h3>
                    <div class="flex gap-2">
                        <select x-model="filterLocation" @change="filterMenus()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white">
                            <option value="all">All Locations</option>
                            <option value="header">Header</option>
                            <option value="footer">Footer</option>
                            <option value="both">Both</option>
                        </select>
                    </div>
                </div>

                <div x-show="!filteredMenus.length" class="text-center py-12 text-gray-400">
                    <i class="fas fa-bars text-4xl mb-3 block text-gray-200"></i>
                    <p class="text-sm">No menu items found. Click "Add Menu" to create one.</p>
                </div>

                <div x-show="filteredMenus.length" class="space-y-2" @sortupdate="handleSort">
                    <template x-for="(menu, idx) in filteredMenus" :key="menu.id">
                        <div class="flex items-center gap-3 bg-gray-50 rounded-lg px-4 py-3 border border-gray-100 hover:border-gray-200 transition group">
                            <div class="cursor-grab text-gray-300 hover:text-gray-500" @mousedown="dragStart">
                                <i class="fas fa-grip-lines"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-semibold text-gray-800 truncate" x-text="menu.label"></span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full font-medium uppercase tracking-wide"
                                          :class="{'bg-blue-50 text-blue-600': menu.location === 'header', 'bg-green-50 text-green-600': menu.location === 'footer', 'bg-purple-50 text-purple-600': menu.location === 'both'}">
                                        <span x-text="menu.location"></span>
                                    </span>
                                    <span x-show="menu.is_active" class="text-[10px] bg-green-100 text-green-600 px-1.5 py-0.5 rounded-full font-medium">Active</span>
                                    <span x-show="!menu.is_active" class="text-[10px] bg-gray-100 text-gray-400 px-1.5 py-0.5 rounded-full font-medium">Inactive</span>
                                    <span x-show="menu.target === '_blank'" class="text-gray-300"><i class="fas fa-external-link-alt text-[10px]"></i></span>
                                </div>
                                <div class="text-xs text-gray-400 truncate mt-0.5" x-text="menu.url || '/'"></div>
                                <template x-if="menu.children && menu.children.length">
                                    <div class="mt-2 pl-4 border-l-2 border-gray-200 space-y-1">
                                        <template x-for="child in menu.children" :key="child.id">
                                            <div class="flex items-center gap-2 py-1.5">
                                                <span class="text-xs font-medium text-gray-600" x-text="child.label"></span>
                                                <span class="text-[10px] text-gray-400 truncate" x-text="child.url || '/'"></span>
                                                <span x-show="child.target === '_blank'" class="text-gray-300"><i class="fas fa-external-link-alt text-[9px]"></i></span>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition">
                                <button @click="toggleActive(menu)" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:text-amber-500 hover:bg-amber-50 transition" :title="menu.is_active ? 'Deactivate' : 'Activate'">
                                    <i class="fas" :class="menu.is_active ? 'fa-eye-slash' : 'fa-eye'"></i>
                                </button>
                                <button @click="openForm(menu)" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:text-blue-500 hover:bg-blue-50 transition" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button @click="deleteMenu(menu)" class="w-7 h-7 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 transition" title="Delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- Form Panel --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 sticky top-24">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                        <i :class="editing ? 'fas fa-pen text-blue-500' : 'fas fa-plus text-[#37a000]'"></i>
                        <span x-text="editing ? 'Edit Menu' : 'Add Menu'"></span>
                    </h3>
                    <button x-show="editing" @click="cancelForm()" class="text-xs text-gray-400 hover:text-gray-600 transition">
                        <i class="fas fa-times mr-1"></i> Cancel
                    </button>
                </div>

                <form @submit.prevent="saveMenu" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Label *</label>
                        <input type="text" x-model="form.label" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="e.g. Home">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">URL</label>
                        <input type="text" x-model="form.url" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="e.g. /search or https://">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Parent Menu</label>
                        <select x-model="form.parent_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                            <option value="">None (top level)</option>
                            <template x-for="m in topLevelMenus" :key="m.id">
                                <option :value="m.id" x-text="m.label" :disabled="m.id === editing"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Location</label>
                        <select x-model="form.location" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                            <option value="header">Header</option>
                            <option value="footer">Footer</option>
                            <option value="both">Both</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Order</label>
                            <input type="number" x-model="form.order" min="0" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Target</label>
                            <select x-model="form.target" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] bg-white">
                                <option value="_self">Same tab</option>
                                <option value="_blank">New tab</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1.5">Icon (FontAwesome class)</label>
                        <div class="flex items-center gap-2">
                            <input type="text" x-model="form.icon" class="flex-1 border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000]" placeholder="e.g. fa-home">
                            <span x-show="form.icon" class="w-9 h-9 rounded-lg border border-gray-200 flex items-center justify-center text-gray-600">
                                <i :class="'fas ' + form.icon"></i>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="checkbox" x-model="form.is_active" id="isActive" class="rounded border-gray-300 text-[#37a000] focus:ring-[#37a000]">
                        <label for="isActive" class="text-sm text-gray-600">Active</label>
                    </div>

                    <button type="submit" :disabled="saving"
                            class="w-full py-2.5 rounded-lg text-sm font-semibold transition shadow-sm flex items-center justify-center gap-2 disabled:opacity-50"
                            :class="editing ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-[#37a000] text-white hover:bg-[#2d8500]'">
                        <i class="fas" :class="saving ? 'fa-spinner fa-spin' : (editing ? 'fa-save' : 'fa-plus-circle')"></i>
                        <span x-text="saving ? 'Saving...' : (editing ? 'Update Menu' : 'Add Menu')"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast.show" x-transition.opacity.duration.300ms
         class="fixed bottom-6 right-6 px-5 py-3 rounded-xl shadow-xl text-white text-sm font-medium z-50 flex items-center gap-2.5"
         :class="toast.type === 'success' ? 'bg-green-600' : 'bg-red-600'">
        <i :class="toast.type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
        <span x-text="toast.message"></span>
        <button @click="toast.show = false" class="ml-3 opacity-70 hover:opacity-100">&times;</button>
    </div>
</div>

@push('scripts')
<style>
.dragging { opacity: 0.5; }
.drag-over { border-color: #37a000; background: #f0fdf4; }
</style>
<script>
function menuManager() {
    return {
        menus: [],
        filteredMenus: [],
        filterLocation: 'all',
        editing: null,
        saving: false,
        toast: { show: false, message: '', type: 'success' },
        form: { label: '', url: '', parent_id: '', location: 'header', order: 0, target: '_self', icon: '', is_active: true },

        get topLevelMenus() {
            return this.menus.filter(m => !m.parent_id);
        },

        async init() {
            await this.loadMenus();
        },

        async loadMenus() {
            const d = await apiFetch('/menus');
            if (d?.success) {
                this.menus = d.data;
                this.filterMenus();
            }
        },

        filterMenus() {
            if (this.filterLocation === 'all') {
                this.filteredMenus = this.menus.filter(m => !m.parent_id);
            } else {
                this.filteredMenus = this.menus.filter(m => m.location === this.filterLocation && !m.parent_id);
            }
        },

        openForm(menu) {
            if (menu) {
                this.editing = menu.id;
                this.form = {
                    label: menu.label || '',
                    url: menu.url || '',
                    parent_id: menu.parent_id || '',
                    location: menu.location || 'header',
                    order: menu.order || 0,
                    target: menu.target || '_self',
                    icon: menu.icon || '',
                    is_active: menu.is_active ?? true,
                };
            } else {
                this.editing = null;
                const maxOrder = this.menus.filter(m => !m.parent_id).length;
                this.form = { label: '', url: '', parent_id: '', location: 'header', order: maxOrder, target: '_self', icon: '', is_active: true };
            }
        },

        cancelForm() {
            this.editing = null;
            this.form = { label: '', url: '', parent_id: '', location: 'header', order: 0, target: '_self', icon: '', is_active: true };
        },

        async saveMenu() {
            this.saving = true;
            const payload = {
                label: this.form.label,
                url: this.form.url || null,
                parent_id: this.form.parent_id || null,
                location: this.form.location,
                order: parseInt(this.form.order) || 0,
                target: this.form.target,
                icon: this.form.icon || null,
                is_active: this.form.is_active ?? true,
            };

            let d;
            if (this.editing) {
                d = await apiFetch('/menus/' + this.editing, { method: 'PUT', body: JSON.stringify(payload) });
            } else {
                d = await apiFetch('/menus', { method: 'POST', body: JSON.stringify(payload) });
            }

            this.saving = false;
            if (d?.success) {
                this.showToast(d.message || 'Menu saved successfully', 'success');
                this.cancelForm();
                await this.loadMenus();
            } else {
                const msg = d?.errors ? Object.values(d.errors).flat()[0] : (d?.message || 'Error saving menu');
                this.showToast(msg, 'error');
            }
        },

        async toggleActive(menu) {
            const d = await apiFetch('/menus/' + menu.id, {
                method: 'PUT',
                body: JSON.stringify({ is_active: !menu.is_active }),
            });
            if (d?.success) {
                menu.is_active = !menu.is_active;
                this.showToast(menu.is_active ? 'Menu activated' : 'Menu deactivated', 'success');
            }
        },

        async deleteMenu(menu) {
            if (!confirm('Delete "' + menu.label + '"?' + (menu.children?.length ? ' Its children will also be deleted.' : ''))) return;
            const d = await apiFetch('/menus/' + menu.id, { method: 'DELETE' });
            if (d?.success) {
                this.showToast('Menu deleted', 'success');
                await this.loadMenus();
            } else {
                this.showToast(d?.message || 'Delete failed', 'error');
            }
        },

        dragStart(e) {
            // Simple drag visual - sort with order buttons instead
        },

        showToast(message, type) {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 4000);
        }
    }
}
</script>
@endpush
@endsection
