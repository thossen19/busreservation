@extends('layouts.app')
@section('content')
<div x-data="expensesData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> Add Expense
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#ef4444"><i class="fas fa-money-bill-wave"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.total || 0)"></p><p class="text-xs text-gray-400">Total Expenses</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#3b82f6"><i class="fas fa-calendar-day"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.today || 0)"></p><p class="text-xs text-gray-400">Today</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#8b5cf6"><i class="fas fa-calendar-week"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="formatCurrency(stats.this_month || 0)"></p><p class="text-xs text-gray-400">This Month</p></div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3 shadow-sm">
            <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white text-sm" style="background:#f59e0b"><i class="fas fa-list"></i></div>
            <div><p class="text-lg font-bold text-gray-800" x-text="stats.count + ' items'"></p><p class="text-xs text-gray-400">Total Items</p></div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadExpenses()" placeholder="Search expenses..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <input type="date" x-model="dateFrom" @change="loadExpenses()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                <input type="date" x-model="dateTo" @change="loadExpenses()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                <select x-model="categoryFilter" @change="loadExpenses()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Categories</option>
                    <template x-for="c in categories" :key="c">
                        <option :value="c" x-text="c.charAt(0).toUpperCase() + c.slice(1)"></option>
                    </template>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Bus</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="item in items" :key="item.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 text-gray-600" x-text="formatDate(item.expense_date)"></td>
                            <td class="py-3.5 px-4 font-medium text-gray-800 max-w-xs truncate" x-text="item.description || '—'"></td>
                            <td class="py-3.5 px-4"><span class="text-xs px-2 py-0.5 rounded-full bg-red-50 text-red-700" x-text="item.category"></span></td>
                            <td class="py-3.5 px-4 text-gray-500 text-xs" x-text="item.bus?.registration_number || item.bus?.name || '—'"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-red-600" x-text="formatCurrency(item.amount)"></td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editExpense(item)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteExpense(item.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!items.length">
                        <td colspan="6" class="py-16 text-center text-gray-400">
                            <i class="fas fa-money-bill-wave text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No expenses found</p>
                            <p class="text-sm mt-1">Get started by recording a new expense</p>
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
                    <span x-text="editing ? 'Edit Expense' : 'New Expense'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>
            <form @submit.prevent="saveExpense" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Date *</label>
                    <input type="date" x-model="form.expense_date" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Category *</label>
                    <select x-model="form.category" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Select category...</option>
                        <template x-for="c in categories" :key="c">
                            <option :value="c" x-text="c.charAt(0).toUpperCase() + c.slice(1)"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Amount (BDT) *</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400 text-sm">৳</span>
                        <input type="number" step="0.01" min="0" x-model="form.amount" required class="w-full border border-gray-200 rounded-lg pl-8 pr-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea x-model="form.description" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Describe the expense..."></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Bus (optional)</label>
                    <select x-model="form.bus_id" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                        <option value="">Not assigned to a bus</option>
                        <template x-for="b in buses" :key="b.id">
                            <option :value="b.id" x-text="(b.registration_number || b.name) + ' (' + (b.bus_type?.name || b.bus_type || '') + ')'"></option>
                        </template>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm" x-text="editing ? 'Update Expense' : 'Save Expense'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function expensesData() {
    return {
        items: [], buses: [], categories: [], stats: { total: 0, today: 0, this_month: 0, count: 0 },
        showForm: false, editing: false, search: '', dateFrom: '', dateTo: '', categoryFilter: '',
        form: { expense_date: '', category: '', amount: '', description: '', bus_id: '' },

        async init() {
            await Promise.all([this.loadCategories(), this.loadBuses()]);
            await this.loadExpenses();
        },

        async loadCategories() {
            const d = await apiFetch('/accounting/expense-categories');
            this.categories = d.data || [];
        },

        async loadBuses() {
            const d = await apiFetch('/buses?per_page=200');
            this.buses = d.data || [];
        },

        async loadExpenses() {
            let url = '/accounting/expenses?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            if (this.categoryFilter) url += '&category=' + this.categoryFilter;
            const d = await apiFetch(url);
            if (d?.success) { this.items = d.data || []; this.stats = d.stats || this.stats; }
        },

        openForm() {
            this.editing = false;
            this.form = { expense_date: new Date().toISOString().split('T')[0], category: '', amount: '', description: '', bus_id: '' };
            this.showForm = true;
        },

        editExpense(item) {
            this.editing = true;
            this.form = {
                id: item.id,
                expense_date: item.expense_date,
                category: item.category,
                amount: item.amount || '',
                description: item.description || '',
                bus_id: item.bus_id || (item.bus?.id || '')
            };
            this.showForm = true;
        },

        async saveExpense() {
            const url = this.editing ? '/accounting/expenses/' + this.form.id : '/accounting/expenses';
            const method = this.editing ? 'PUT' : 'POST';
            const payload = {
                expense_date: this.form.expense_date,
                category: this.form.category,
                amount: parseFloat(this.form.amount) || 0,
                description: this.form.description,
                bus_id: this.form.bus_id || null
            };
            const d = await apiFetch(url, { method, body: JSON.stringify(payload) });
            if (d.success) { this.showForm = false; await this.loadExpenses(); window.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
            else alert(d.message || 'Error saving expense');
        },

        async deleteExpense(id) {
            if (!confirm('Delete this expense?')) return;
            const d = await apiFetch('/accounting/expenses/' + id, { method: 'DELETE' });
            if (d.success) { await this.loadExpenses(); window.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } })); }
        }
    }
}
</script>
@endpush
@endsection
