@extends('layouts.app')
@section('content')
<div x-data="journalData()" x-init="init()">

    <div class="flex items-center justify-between mb-4">
        <div class="flex-1"></div>
        <button @click="openForm()" class="bg-[#37a000] text-white px-4 py-2 rounded-lg hover:bg-[#2d8500] text-sm font-medium flex items-center gap-2 shadow-sm hover:shadow-md transition">
            <i class="fas fa-plus"></i> New Entry
        </button>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <div class="flex gap-3 flex-wrap">
                <div class="relative flex-1 max-w-md">
                    <i class="fas fa-search absolute left-3 top-2.5 text-gray-400 text-sm"></i>
                    <input type="text" x-model="search" @input.debounce="loadEntries()" placeholder="Search entries..." class="w-full border border-gray-200 rounded-lg pl-9 pr-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                </div>
                <input type="date" x-model="dateFrom" @change="loadEntries()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                <input type="date" x-model="dateTo" @change="loadEntries()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                <select x-model="statusFilter" @change="loadEntries()" class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="draft">Draft</option>
                    <option value="posted">Posted</option>
                </select>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Entry #</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Total Debit</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Total Credit</th>
                        <th class="text-center py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="item in items" :key="item.id">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-mono text-xs font-semibold text-gray-700" x-text="item.entry_number"></td>
                            <td class="py-3.5 px-4 text-gray-600" x-text="formatDate(item.entry_date)"></td>
                            <td class="py-3.5 px-4"><span class="text-xs px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 capitalize" x-text="item.journal_type || 'general'"></span></td>
                            <td class="py-3.5 px-4 text-gray-800 max-w-xs truncate" x-text="item.description || '—'"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-red-600" x-text="item.debit > 0 ? formatCurrency(item.debit) : '—'"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-green-600" x-text="item.credit > 0 ? formatCurrency(item.credit) : '—'"></td>
                            <td class="py-3.5 px-4 text-center">
                                <span :class="item.status === 'posted' ? 'bg-green-50 text-green-700 ring-1 ring-green-600/20' : 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20'" class="px-3 py-1 rounded-full text-xs font-medium inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full" :class="item.status === 'posted' ? 'bg-green-500' : 'bg-amber-400'"></span>
                                    <span x-text="item.status"></span>
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button @click="editEntry(item)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit"><i class="fas fa-edit"></i></button>
                                    <button @click="deleteEntry(item.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Delete"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!items.length">
                        <td colspan="8" class="py-16 text-center text-gray-400">
                            <i class="fas fa-book-open text-4xl mb-3 block text-gray-300"></i>
                            <p class="font-medium">No journal entries found</p>
                            <p class="text-sm mt-1">Get started by creating a new entry</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Form Modal (full-width for line items grid) --}}
    <div x-show="showForm" x-transition.opacity.duration.200ms class="fixed inset-0 bg-black/50 z-50 flex items-start justify-center pt-6 pb-6 overflow-y-auto" @click.self="showForm = false">
        <div x-show="showForm" x-transition.duration.200ms class="bg-white rounded-xl shadow-2xl w-full max-w-5xl mx-4">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white rounded-t-xl z-10">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-book-open text-[#37a000]"></i>
                    <span x-text="editing ? 'Edit Journal Entry' : 'New Journal Entry'"></span>
                    <span x-show="editing" class="text-xs font-mono text-gray-400 ml-2" x-text="'(' + form.entry_number + ')'"></span>
                </h3>
                <button @click="showForm = false" class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-400 hover:text-gray-600 transition">&times;</button>
            </div>

            <form @submit.prevent="saveEntry" class="p-6 space-y-5">
                {{-- Header fields --}}
                <div class="grid grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Date *</label>
                        <input type="date" x-model="form.entry_date" required class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Journal Type</label>
                        <select x-model="form.journal_type" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="general">General Journal</option>
                            <option value="cash_receipts">Cash Receipts</option>
                            <option value="cash_payments">Cash Payments</option>
                            <option value="sales">Sales Journal</option>
                            <option value="purchases">Purchases Journal</option>
                            <option value="contra">Contra Entry</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Source Ref.</label>
                        <input type="text" x-model="form.source_reference" placeholder="e.g. INV-001" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select x-model="form.status" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500">
                            <option value="draft">Draft</option>
                            <option value="posted">Posted</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Description / Narrative</label>
                    <textarea x-model="form.description" rows="2" class="w-full border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Describe the journal entry..."></textarea>
                </div>

                {{-- Line items table --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-semibold text-gray-700 flex items-center gap-1.5">
                            <i class="fas fa-list-ol text-gray-400 text-xs"></i> Line Items
                            <span x-show="form.items.length" class="text-xs text-gray-400 font-normal" x-text="'(' + form.items.length + ' lines)'"></span>
                        </h4>
                        <button type="button" @click="addLine()" class="text-blue-600 hover:text-blue-800 text-xs font-medium flex items-center gap-1">
                            <i class="fas fa-plus-circle"></i> Add Line
                        </button>
                    </div>
                    <div class="overflow-x-auto border border-gray-200 rounded-lg">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200">
                                    <th class="text-left py-2.5 px-3 text-xs font-medium text-gray-500 w-8">#</th>
                                    <th class="text-left py-2.5 px-3 text-xs font-medium text-gray-500 w-1/3">Account</th>
                                    <th class="text-left py-2.5 px-3 text-xs font-medium text-gray-500">Debit</th>
                                    <th class="text-left py-2.5 px-3 text-xs font-medium text-gray-500">Credit</th>
                                    <th class="text-left py-2.5 px-3 text-xs font-medium text-gray-500">Memo</th>
                                    <th class="text-center py-2.5 px-3 text-xs font-medium text-gray-500 w-10"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="(line, i) in form.items" :key="i">
                                    <tr class="hover:bg-gray-50/50">
                                        <td class="py-2 px-3 text-xs text-gray-400 align-top pt-3" x-text="i + 1"></td>
                                        <td class="py-2 px-3">
                                            <select x-model="line.account_id" required class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-blue-500 bg-white">
                                                <option value="">Select account...</option>
                                                <template x-for="acc in accounts" :key="acc.id">
                                                    <option :value="acc.id" x-text="acc.code + ' — ' + acc.name" :data-type="acc.type"></option>
                                                </template>
                                            </select>
                                        </td>
                                        <td class="py-2 px-3">
                                            <div class="relative">
                                                <span class="absolute left-2.5 top-2 text-gray-400 text-xs">৳</span>
                                                <input type="number" step="0.01" min="0" x-model="line.debit" @input="line.credit = 0; recalcTotals()" class="w-full border border-gray-200 rounded-lg pl-7 pr-2.5 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                                            </div>
                                        </td>
                                        <td class="py-2 px-3">
                                            <div class="relative">
                                                <span class="absolute left-2.5 top-2 text-gray-400 text-xs">৳</span>
                                                <input type="number" step="0.01" min="0" x-model="line.credit" @input="line.debit = 0; recalcTotals()" class="w-full border border-gray-200 rounded-lg pl-7 pr-2.5 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                                            </div>
                                        </td>
                                        <td class="py-2 px-3">
                                            <input type="text" x-model="line.memo" placeholder="Memo..." class="w-full border border-gray-200 rounded-lg px-2.5 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                                        </td>
                                        <td class="py-2 px-3 text-center">
                                            <button type="button" @click="removeLine(i)" x-show="form.items.length > 1" class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition" title="Remove line">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                                <tr x-show="!form.items.length">
                                    <td colspan="6" class="py-8 text-center text-gray-400 text-sm">
                                        <i class="fas fa-plus-circle mr-1"></i> Click "Add Line" to add journal entry lines
                                    </td>
                                </tr>
                                {{-- Totals row --}}
                                <tr class="bg-gray-50/80 font-semibold border-t-2 border-gray-200">
                                    <td colspan="2" class="py-2.5 px-3 text-sm text-gray-700 text-right">Totals</td>
                                    <td class="py-2.5 px-3 text-sm text-red-600" x-text="formatCurrency(totalDebit)"></td>
                                    <td class="py-2.5 px-3 text-sm text-green-600" x-text="formatCurrency(totalCredit)"></td>
                                    <td colspan="2" class="py-2.5 px-3">
                                        <span x-show="isBalanced" class="text-xs text-green-600 font-medium flex items-center gap-1">
                                            <i class="fas fa-check-circle"></i> Balanced
                                        </span>
                                        <span x-show="!isBalanced && form.items.length > 0" class="text-xs text-red-600 font-medium flex items-center gap-1">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            <span x-text="'Difference: ' + formatCurrency(Math.abs(totalDebit - totalCredit))"></span>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex justify-end gap-3 pt-2 border-t border-gray-100">
                    <button type="button" @click="showForm = false" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-medium hover:bg-gray-50 transition">Cancel</button>
                    <button type="submit" :disabled="form.items.length === 0 || !isBalanced" class="px-5 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition shadow-sm disabled:opacity-40 disabled:cursor-not-allowed" x-text="editing ? 'Update Entry' : 'Save Entry'"></button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function journalData() {
    const emptyForm = () => ({
        entry_date: new Date().toISOString().split('T')[0],
        journal_type: 'general',
        source_reference: '',
        description: '',
        status: 'draft',
        items: [{ account_id: '', debit: 0, credit: 0, memo: '' }]
    });

    return {
        items: [], accounts: [], showForm: false, editing: false,
        search: '', dateFrom: '', dateTo: '', statusFilter: '',
        form: emptyForm(),
        totalDebit: 0, totalCredit: 0, isBalanced: true,

        emptyForm,

        async init() {
            await this.loadAccounts();
            await this.loadEntries();
        },

        async loadAccounts() {
            const d = await apiFetch('/accounting/accounts');
            this.accounts = d.data || [];
        },

        async loadEntries() {
            let url = '/accounting/journal?per_page=100';
            if (this.search) url += '&search=' + encodeURIComponent(this.search);
            if (this.dateFrom) url += '&date_from=' + this.dateFrom;
            if (this.dateTo) url += '&date_to=' + this.dateTo;
            if (this.statusFilter) url += '&status=' + this.statusFilter;
            const d = await apiFetch(url); this.items = d.data || [];
        },

        openForm() {
            this.editing = false;
            this.form = this.emptyForm();
            this.recalcTotals();
            this.showForm = true;
        },

        editEntry(item) {
            this.editing = true;
            this.form = {
                id: item.id,
                entry_number: item.entry_number,
                entry_date: item.entry_date,
                journal_type: item.journal_type || 'general',
                source_reference: item.source_reference || '',
                description: item.description || '',
                status: item.status || 'draft',
                items: (item.items || []).map(l => ({
                    id: l.id,
                    account_id: l.account_id || (l.account?.id || ''),
                    debit: l.debit || 0,
                    credit: l.credit || 0,
                    memo: l.memo || ''
                }))
            };
            if (!this.form.items.length) {
                this.form.items = [{ account_id: '', debit: 0, credit: 0, memo: '' }];
            }
            this.recalcTotals();
            this.showForm = true;
        },

        addLine() {
            this.form.items.push({ account_id: '', debit: 0, credit: 0, memo: '' });
        },

        removeLine(i) {
            if (this.form.items.length > 1) {
                this.form.items.splice(i, 1);
                this.recalcTotals();
            }
        },

        recalcTotals() {
            this.totalDebit = this.form.items.reduce((s, l) => s + (parseFloat(l.debit) || 0), 0);
            this.totalCredit = this.form.items.reduce((s, l) => s + (parseFloat(l.credit) || 0), 0);
            this.isBalanced = Math.abs(this.totalDebit - this.totalCredit) < 0.001;
        },

        async saveEntry() {
            if (!this.isBalanced) { alert('Journal entry must be balanced'); return; }
            if (!this.form.items.length) { alert('At least one line item is required'); return; }

            const payload = {
                entry_date: this.form.entry_date,
                journal_type: this.form.journal_type,
                source_reference: this.form.source_reference,
                description: this.form.description,
                status: this.form.status,
                items: this.form.items.map(l => ({
                    account_id: l.account_id,
                    debit: parseFloat(l.debit) || 0,
                    credit: parseFloat(l.credit) || 0,
                    memo: l.memo || ''
                }))
            };

            const url = this.editing ? '/accounting/journal/' + this.form.id : '/accounting/journal';
            const method = this.editing ? 'PUT' : 'POST';
            const d = await apiFetch(url, { method, body: JSON.stringify(payload) });

            if (d.success) {
                this.showForm = false;
                await this.loadEntries();
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } }));
            } else {
                alert(d.message || 'Error saving journal entry');
            }
        },

        async deleteEntry(id) {
            if (!confirm('Delete this journal entry?')) return;
            const d = await apiFetch('/accounting/journal/' + id, { method: 'DELETE' });
            if (d.success) {
                await this.loadEntries();
                window.dispatchEvent(new CustomEvent('toast', { detail: { message: d.message, type: 'success' } }));
            }
        }
    }
}
</script>
@endpush
@endsection
