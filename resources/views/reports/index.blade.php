@extends('layouts.app')
@section('content')
<div x-data="reportsData()" x-init="init()">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Revenue Overview</h3>
                <span class="text-xs text-gray-400">Monthly trend</span>
            </div>
            <canvas id="revenueChart" height="220"></canvas>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Revenue Summary</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center py-3 border-b border-gray-100"><span class="text-gray-500 flex items-center gap-2"><i class="fas fa-calendar-day text-blue-500 w-4"></i> Today</span><span class="font-bold text-lg text-gray-900" x-text="formatCurrency(summary.today_revenue)"></span></div>
                <div class="flex justify-between items-center py-3 border-b border-gray-100"><span class="text-gray-500 flex items-center gap-2"><i class="fas fa-calendar-week text-green-500 w-4"></i> This Week</span><span class="font-bold text-lg text-gray-900" x-text="formatCurrency(summary.week_revenue)"></span></div>
                <div class="flex justify-between items-center py-3 border-b border-gray-100"><span class="text-gray-500 flex items-center gap-2"><i class="fas fa-calendar-alt text-purple-500 w-4"></i> This Month</span><span class="font-bold text-lg text-gray-900" x-text="formatCurrency(summary.month_revenue)"></span></div>
                <div class="flex justify-between items-center py-3"><span class="text-gray-500 flex items-center gap-2"><i class="fas fa-calendar text-orange-500 w-4"></i> This Year</span><span class="font-bold text-lg text-gray-900" x-text="formatCurrency(summary.year_revenue)"></span></div>
            </div>
        </div>
    </div>

    {{-- AI Predictions --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 mb-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2"><i class="fas fa-brain text-purple-600"></i> AI Revenue Prediction</h3>
            <span class="px-2.5 py-1 bg-purple-50 text-purple-700 rounded-full text-xs font-medium ring-1 ring-purple-600/20">AI Powered</span>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <template x-for="pred in predictions" :key="pred.month">
                <div class="border border-gray-200 rounded-xl p-4 hover:shadow-md transition bg-gradient-to-br from-gray-50 to-white">
                    <p class="text-sm text-gray-500 font-medium" x-text="pred.month_name"></p>
                    <p class="text-2xl font-bold text-gray-900 mt-1" x-text="formatCurrency(pred.predicted_revenue)"></p>
                    <div class="flex items-center gap-2 mt-2">
                        <div class="flex-1 bg-gray-100 rounded-full h-1.5">
                            <div class="bg-purple-600 h-1.5 rounded-full" :style="'width:' + (pred.confidence * 100) + '%'"></div>
                        </div>
                        <span class="text-xs text-gray-400 font-medium" x-text="(pred.confidence * 100).toFixed(0) + '%'"></span>
                    </div>
                </div>
            </template>
            <template x-if="!predictions.length">
                <div class="col-span-full text-center py-8 text-gray-400">
                    <i class="fas fa-chart-line text-3xl mb-2 block"></i>
                    <p class="text-sm">No predictions available yet</p>
                </div>
            </template>
        </div>
    </div>

    {{-- Top Routes --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900">Top Routes Performance</h3>
            <span class="text-xs text-gray-400">By revenue</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/80">
                        <th class="text-left py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Route</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Bookings</th>
                        <th class="text-right py-3.5 px-4 text-xs font-medium text-gray-500 uppercase tracking-wider">Revenue</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    <template x-for="r in topRoutes" :key="r.name">
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-3.5 px-4 font-medium text-gray-900" x-text="r.name"></td>
                            <td class="py-3.5 px-4 text-right font-semibold" x-text="r.total_bookings"></td>
                            <td class="py-3.5 px-4 text-right font-semibold text-green-600" x-text="formatCurrency(r.total_revenue)"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script>
function reportsData() {
    return {
        summary: { today_revenue: 0, week_revenue: 0, month_revenue: 0, year_revenue: 0 },
        predictions: [], topRoutes: [], chart: null,
        async init() {
            const token = localStorage.getItem('token');
            const h = { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' };
            Promise.all([
                fetch('/api/v1/dashboard/summary', { headers: h }).then(r => r.json()),
                fetch('/api/v1/dashboard/revenue-chart', { headers: h }).then(r => r.json()),
                fetch('/api/v1/dashboard/top-routes', { headers: h }).then(r => r.json()),
                fetch('/api/v1/ai/revenue-prediction', { headers: h }).then(r => r.json()),
            ]).then(([s, ch, r, ai]) => {
                const stats = s.data || s;
                this.summary = { today_revenue: stats.revenue_today || 0, week_revenue: 0, month_revenue: stats.revenue_month || 0, year_revenue: 0 };
                this.topRoutes = (r.data || r).slice(0, 10);
                this.predictions = ai.data || ai || [];
                this.renderChart(ch.data || ch);
            }).catch(() => {});
        },
        renderChart(data) {
            const canvas = document.getElementById('revenueChart');
            if (!canvas) return;
            if (this.chart) this.chart.destroy();
            this.chart = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: (data || []).map(d => d.month),
                    datasets: [{
                        label: 'Revenue',
                        data: (data || []).map(d => d.revenue),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#3b82f6',
                        pointRadius: 4,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { callback: v => '৳' + v.toLocaleString(), font: { size: 11 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                    }
                }
            });
        },
        formatCurrency(n) { return '৳' + (parseFloat(n)||0).toLocaleString('en-BD', { minimumFractionDigits: 2 }); }
    }
}
</script>
@endpush
@endsection
