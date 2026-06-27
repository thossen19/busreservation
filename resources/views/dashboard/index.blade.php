@extends('layouts.app')

@section('content')
<div x-data="dashboardData()" x-init="init()">
    {{-- Stat Cards (bus365 style: floating icon, gradient, footer) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        {{-- Total Bookings --}}
        <div class="card statistic-box bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="card-header border-0 bg-transparent px-6 py-5 flex items-center gap-4">
                <div class="card-icon w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-md flex-shrink-0 flex items-center justify-center">
                    <i class="fas fa-ticket-alt text-white text-2xl"></i>
                </div>
                <div class="flex-1 text-right">
                    <p class="card-category text-sm text-gray-400 font-medium tracking-wide mb-0">Total Bookings</p>
                    <h3 class="card-title text-3xl font-bold text-gray-800 mt-1" x-text="stats.total_bookings || 0"></h3>
                </div>
            </div>
            <div class="card-footer px-6 py-3 bg-gray-50/50 border-t border-gray-100 flex items-center text-xs text-emerald-600 font-medium">
                <i class="fas fa-arrow-up mr-1.5"></i> <span>12% vs last month</span>
            </div>
        </div>

        {{-- Active Buses --}}
        <div class="card statistic-box bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="card-header border-0 bg-transparent px-6 py-5 flex items-center gap-4">
                <div class="card-icon w-16 h-16 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-xl shadow-md flex-shrink-0 flex items-center justify-center">
                    <i class="fas fa-bus text-white text-2xl"></i>
                </div>
                <div class="flex-1 text-right">
                    <p class="card-category text-sm text-gray-400 font-medium tracking-wide mb-0">Active Buses</p>
                    <h3 class="card-title text-3xl font-bold text-gray-800 mt-1" x-text="stats.available_buses || 0"></h3>
                </div>
            </div>
            <div class="card-footer px-6 py-3 bg-gray-50/50 border-t border-gray-100 flex items-center text-xs text-gray-500 font-medium">
                <i class="fas fa-server mr-1.5"></i> <span x-text="'Total: ' + (stats.total_buses || 0) + ' buses'"></span>
            </div>
        </div>

        {{-- Revenue Today --}}
        <div class="card statistic-box bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="card-header border-0 bg-transparent px-6 py-5 flex items-center gap-4">
                <div class="card-icon w-16 h-16 bg-gradient-to-br from-violet-500 to-violet-600 rounded-xl shadow-md flex-shrink-0 flex items-center justify-center">
                    <i class="fas fa-money-bill-wave text-white text-2xl"></i>
                </div>
                <div class="flex-1 text-right">
                    <p class="card-category text-sm text-gray-400 font-medium tracking-wide mb-0">Revenue Today</p>
                    <h3 class="card-title text-3xl font-bold text-gray-800 mt-1" x-text="formatCurrency(stats.revenue_today || 0)"></h3>
                </div>
            </div>
            <div class="card-footer px-6 py-3 bg-gray-50/50 border-t border-gray-100 flex items-center text-xs text-emerald-600 font-medium">
                <i class="fas fa-arrow-up mr-1.5"></i> <span>8% vs yesterday</span>
            </div>
        </div>

        {{-- Occupancy Rate --}}
        <div class="card statistic-box bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="card-header border-0 bg-transparent px-6 py-5 flex items-center gap-4">
                <div class="card-icon w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-md flex-shrink-0 flex items-center justify-center">
                    <i class="fas fa-percentage text-white text-2xl"></i>
                </div>
                <div class="flex-1 text-right">
                    <p class="card-category text-sm text-gray-400 font-medium tracking-wide mb-0">Occupancy Rate</p>
                    <h3 class="card-title text-3xl font-bold text-gray-800 mt-1" x-text="(stats.occupancy_rate || 0) + '%'"></h3>
                </div>
            </div>
            <div class="card-footer px-6 py-3 bg-gray-50/50 border-t border-gray-100">
                <div class="w-full bg-gray-200 rounded-full h-1.5 overflow-hidden">
                    <div class="bg-orange-500 h-1.5 rounded-full transition-all duration-500" :style="'width:' + (stats.occupancy_rate || 0) + '%'"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts & Quick Stats --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">Revenue Overview</h3>
                    <p class="text-sm text-gray-400">Monthly revenue trend</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                    <span class="text-xs text-gray-400">Revenue</span>
                </div>
            </div>
            <div class="p-6">
                <canvas id="revenueChart" height="280"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <h3 class="text-base font-semibold text-gray-800">Quick Stats</h3>
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">Today</span>
            </div>
            <div class="p-5 space-y-2">
                <div class="flex items-center justify-between py-2.5 px-3.5 bg-gray-50/80 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2.5">
                        <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-calendar-day text-blue-600 text-xs"></i></span>
                        Today Bookings
                    </span>
                    <span class="font-bold text-gray-800 text-lg" x-text="stats.today_bookings || 0"></span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3.5 bg-gray-50/80 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2.5">
                        <span class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center"><i class="fas fa-route text-emerald-600 text-xs"></i></span>
                        Active Trips
                    </span>
                    <span class="font-bold text-gray-800 text-lg" x-text="stats.active_trips || 0"></span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3.5 bg-gray-50/80 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2.5">
                        <span class="w-8 h-8 bg-violet-100 rounded-lg flex items-center justify-center"><i class="fas fa-chart-line text-violet-600 text-xs"></i></span>
                        Monthly Revenue
                    </span>
                    <span class="font-bold text-gray-800 text-lg" x-text="formatCurrency(stats.revenue_month || 0)"></span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3.5 bg-gray-50/80 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2.5">
                        <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center"><i class="fas fa-users text-amber-600 text-xs"></i></span>
                        Total Users
                    </span>
                    <span class="font-bold text-gray-800 text-lg" x-text="stats.total_users || 0"></span>
                </div>
                <div class="flex items-center justify-between py-2.5 px-3.5 bg-gray-50/80 rounded-lg hover:bg-gray-100 transition">
                    <span class="text-sm text-gray-600 flex items-center gap-2.5">
                        <span class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center"><i class="fas fa-user text-rose-600 text-xs"></i></span>
                        Customers
                    </span>
                    <span class="font-bold text-gray-800 text-lg" x-text="stats.total_customers || 0"></span>
                </div>
            </div>
            <div class="px-6 py-3.5 border-t border-gray-100 bg-gray-50/30">
                <a href="/reports" class="text-sm text-[#37a000] hover:text-[#2d8500] font-medium flex items-center gap-1.5 transition">
                    View Full Reports <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Top Routes --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-800">Top Routes</h3>
                <p class="text-sm text-gray-400">Best performing routes by booking volume</p>
            </div>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">Last 30 days</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/50">
                        <th class="text-left py-3.5 px-6 text-xs font-semibold text-gray-500 uppercase tracking-wider">#</th>
                        <th class="text-left py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="text-right py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Bookings</th>
                        <th class="text-right py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Revenue</th>
                        <th class="text-right py-3.5 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider pr-6">Share</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="(route, i) in topRoutes" :key="route.name">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-6">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold"
                                      :class="i === 0 ? 'bg-amber-100 text-amber-700' : i === 1 ? 'bg-gray-100 text-gray-600' : i === 2 ? 'bg-orange-100 text-orange-700' : 'bg-gray-50 text-gray-400'"
                                      x-text="i + 1"></span>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-gray-800" x-text="route.name"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-gray-800" x-text="route.total_bookings"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-gray-800" x-text="formatCurrency(route.total_revenue)"></td>
                            <td class="py-3.5 px-4 text-right pr-6">
                                <div class="flex items-center justify-end gap-2.5">
                                    <span class="w-10 text-right text-sm text-gray-500 font-medium" x-text="route.share ? route.share + '%' : '-'"></span>
                                    <div class="w-20 bg-gray-100 rounded-full h-2 overflow-hidden">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all" :style="'width:' + (route.share || 0) + '%'"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="!topRoutes.length">
                        <td colspan="5" class="py-16 text-center text-gray-400">
                            <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-route text-2xl text-gray-300"></i>
                            </div>
                            <p class="font-medium text-gray-500">No route data yet</p>
                            <p class="text-sm mt-1">Start adding routes and bookings to see performance</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function dashboardData() {
    return {
        stats: {},
        topRoutes: [],
        chart: null,
        async init() {
            const h = { 'Authorization': 'Bearer ' + localStorage.getItem('token'), 'Accept': 'application/json' };
            Promise.all([
                fetch('/api/v1/dashboard/summary', { headers: h }).then(r => r.json()),
                fetch('/api/v1/dashboard/top-routes', { headers: h }).then(r => r.json()),
                fetch('/api/v1/dashboard/revenue-chart', { headers: h }).then(r => r.json()),
            ]).then(([s, r, ch]) => {
                this.stats = s.data || s;
                this.topRoutes = (r.data || r).slice(0, 10);
                this.$nextTick(() => this.renderChart(ch.data || ch));
            }).catch(() => {});
        },
        renderChart(data) {
            const canvas = document.getElementById('revenueChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (this.chart) this.chart.destroy();
            this.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: (data || []).map(d => d.month),
                    datasets: [{
                        label: 'Revenue',
                        data: (data || []).map(d => d.revenue),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37,99,235,0.06)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2.5,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: '#2563eb',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { intersect: false, mode: 'index' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#fff',
                            titleColor: '#111827',
                            bodyColor: '#111827',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 4,
                            cornerRadius: 8,
                            callbacks: {
                                label: ctx => 'Revenue: ৳' + ctx.parsed.y.toLocaleString()
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f3f4f6', drawBorder: false },
                            ticks: { callback: v => '৳' + v.toLocaleString(), font: { size: 11 }, color: '#9ca3af' }
                        },
                        x: {
                            grid: { display: false, drawBorder: false },
                            ticks: { font: { size: 11 }, color: '#9ca3af' }
                        }
                    }
                }
            });
        },
        formatCurrency(n) { return '৳' + (parseFloat(n) || 0).toLocaleString('en-BD', { minimumFractionDigits: 2 }); }
    }
}
</script>
@endpush
@endsection
