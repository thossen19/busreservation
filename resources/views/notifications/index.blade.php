@extends('layouts.app')
@section('content')
<div x-data="notificationsData()" x-init="init()">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Notifications</h2>
            <p class="text-sm text-gray-500 mt-0.5">System notifications & alerts</p>
        </div>
        <div class="flex items-center gap-3">
            <button @click="markAllRead()" :disabled="unreadCount === 0"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#37a000] rounded-lg hover:bg-[#2d8500] transition disabled:opacity-40 flex items-center gap-1.5">
                <i class="fas fa-check-double"></i> Mark All Read
            </button>
            <button @click="refresh()"
                    class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition flex items-center gap-1.5">
                <i class="fas fa-sync-alt" :class="{'fa-spin': loading}"></i> Refresh
            </button>
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="flex items-center gap-2 mb-4">
        <button @click="filter = 'all'" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition"
                :class="filter === 'all' ? 'bg-[#37a000] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">All</button>
        <button @click="filter = 'unread'" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition"
                :class="filter === 'unread' ? 'bg-[#37a000] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">Unread</button>
        <button @click="filter = 'read'" class="px-4 py-1.5 text-xs font-semibold rounded-lg transition"
                :class="filter === 'read' ? 'bg-[#37a000] text-white' : 'bg-white text-gray-600 border border-gray-200 hover:bg-gray-50'">Read</button>
        <span class="text-xs text-gray-400 ml-auto" x-text="`${total} notifications`"></span>
    </div>

    {{-- List --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <template x-if="notifications.length === 0 && !loading">
            <div class="text-center py-16 text-gray-400">
                <i class="fas fa-bell text-5xl mb-4 block"></i>
                <p class="text-sm font-medium">No notifications yet</p>
            </div>
        </template>
        <template x-for="n in notifications" :key="n.id">
            <div class="flex items-start gap-4 px-5 py-4 border-b border-gray-50 hover:bg-gray-50/50 transition"
                 :class="{'bg-blue-50/30': !n.is_read}">
                <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 text-sm"
                     :class="{
                         'bg-blue-100 text-blue-600': n.color === 'blue',
                         'bg-green-100 text-green-600': n.color === 'green',
                         'bg-amber-100 text-amber-600': n.color === 'amber',
                         'bg-red-100 text-red-600': n.color === 'red',
                         'bg-purple-100 text-purple-600': n.color === 'purple',
                         'bg-orange-100 text-orange-600': n.color === 'orange',
                         'bg-teal-100 text-teal-600': n.color === 'teal',
                         'bg-indigo-100 text-indigo-600': n.color === 'indigo',
                         'bg-gray-100 text-gray-600': !n.color
                     }">
                    <i :class="'fas ' + (n.icon || 'fa-bell') + ' text-sm'"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-semibold text-gray-800" x-text="n.title"></p>
                            <p class="text-xs text-gray-500 mt-0.5" x-text="n.message"></p>
                        </div>
                        <template x-if="!n.is_read">
                            <span class="w-2 h-2 bg-blue-500 rounded-full flex-shrink-0 mt-2"></span>
                        </template>
                    </div>
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-[10px] text-gray-400" x-text="timeAgo(n.created_at)"></span>
                        <template x-if="n.link">
                            <a :href="n.link" class="text-[10px] text-[#37a000] hover:underline font-medium">View details</a>
                        </template>
                        <template x-if="!n.is_read">
                            <button @click="markRead(n.id)" class="text-[10px] text-gray-400 hover:text-gray-600">Mark read</button>
                        </template>
                        <button @click="remove(n.id)" class="text-[10px] text-red-400 hover:text-red-600 ml-auto">Delete</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    {{-- Pagination --}}
    <div x-show="lastPage > 1" class="flex items-center justify-between mt-4">
        <button @click="loadPage(currentPage - 1)" :disabled="currentPage === 1"
                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition disabled:opacity-40">
            <i class="fas fa-chevron-left mr-1"></i> Previous
        </button>
        <span class="text-xs text-gray-500" x-text="`Page ${currentPage} of ${lastPage}`"></span>
        <button @click="loadPage(currentPage + 1)" :disabled="currentPage === lastPage"
                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition disabled:opacity-40">
            Next <i class="fas fa-chevron-right ml-1"></i>
        </button>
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
@endsection

@push('scripts')
<script>
function notificationsData() {
    return {
        notifications: [],
        total: 0,
        unreadCount: 0,
        currentPage: 1,
        lastPage: 1,
        filter: 'all',
        loading: false,
        toast: { show: false, message: '', type: 'success' },

        async init() {
            await this.loadPage(1);
        },

        async loadPage(page) {
            this.loading = true;
            const params = new URLSearchParams({ page, per_page: 15 });
            if (this.filter === 'unread') params.set('is_read', 'false');
            if (this.filter === 'read') params.set('is_read', 'true');
            const d = await apiFetch('/notifications?' + params.toString());
            if (d?.success) {
                this.notifications = d.data;
                this.total = d.meta.total;
                this.currentPage = d.meta.current_page;
                this.lastPage = d.meta.last_page;
            }
            this.loading = false;
        },

        async refresh() {
            await this.loadPage(1);
        },

        async markRead(id) {
            const d = await apiFetch('/notifications/' + id + '/read', { method: 'POST' });
            if (d?.success) {
                const n = this.notifications.find(x => x.id === id);
                if (n) n.is_read = true;
                this.unreadCount = Math.max(0, this.unreadCount - 1);
            }
        },

        async markAllRead() {
            const d = await apiFetch('/notifications/read-all', { method: 'POST' });
            if (d?.success) {
                this.notifications.forEach(n => n.is_read = true);
                this.unreadCount = 0;
                this.showToast('All marked as read', 'success');
            }
        },

        async remove(id) {
            if (!confirm('Delete this notification?')) return;
            const d = await apiFetch('/notifications/' + id, { method: 'DELETE' });
            if (d?.success) {
                const n = this.notifications.find(x => x.id === id);
                if (n && !n.is_read) this.unreadCount = Math.max(0, this.unreadCount - 1);
                this.notifications = this.notifications.filter(x => x.id !== id);
                this.total--;
                this.showToast('Notification deleted', 'success');
            }
        },

        timeAgo(date) {
            const diff = Date.now() - new Date(date).getTime();
            const mins = Math.floor(diff / 60000);
            if (mins < 1) return 'Just now';
            if (mins < 60) return mins + ' min ago';
            const hrs = Math.floor(mins / 60);
            if (hrs < 24) return hrs + 'h ago';
            const days = Math.floor(hrs / 24);
            return days + 'd ago';
        },

        showToast(message, type) {
            this.toast = { show: true, message, type };
            setTimeout(() => { this.toast.show = false; }, 4000);
        }
    }
}
</script>
@endpush
