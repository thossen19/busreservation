@extends('layouts.app')
@section('content')
<div x-data="settingsData()">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-undo text-orange-500"></i> Cancellation Rules
            </h3>
            <p class="text-sm text-gray-500 mb-5">Refund percentage based on hours before departure.</p>
            <div class="space-y-4">
                <template x-for="(rule, i) in rules" :key="i">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-sm font-medium text-gray-700" x-text="rule.hours + '+ hours'"></span>
                            <span class="text-sm font-semibold text-gray-900" x-text="rule.refund + '% refund'"></span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2.5">
                            <div class="bg-gradient-to-r from-green-400 to-green-600 h-2.5 rounded-full transition-all" :style="'width:' + rule.refund + '%'"></div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-600"></i> System Information
            </h3>
            <div class="space-y-1 bg-gray-50 rounded-xl p-4">
                <div class="flex justify-between py-2.5 px-3 border-b border-gray-100 last:border-0"><span class="text-gray-500 text-sm">Application</span><span class="font-medium text-gray-900 text-sm">Bus Ticket System</span></div>
                <div class="flex justify-between py-2.5 px-3 border-b border-gray-100 last:border-0"><span class="text-gray-500 text-sm">Version</span><span class="font-medium text-gray-900 text-sm">1.0.0</span></div>
                <div class="flex justify-between py-2.5 px-3 border-b border-gray-100 last:border-0"><span class="text-gray-500 text-sm">Laravel</span><span class="font-medium text-gray-900 text-sm">13.x</span></div>
                <div class="flex justify-between py-2.5 px-3 border-b border-gray-100 last:border-0"><span class="text-gray-500 text-sm">PHP</span><span class="font-medium text-gray-900 text-sm">8.4</span></div>
                <div class="flex justify-between py-2.5 px-3 border-b border-gray-100 last:border-0"><span class="text-gray-500 text-sm">Database</span><span class="font-medium text-gray-900 text-sm">MySQL 8+</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-key text-purple-600"></i> API Access
            </h3>
            <p class="text-sm text-gray-500 mb-3">Your personal API token for integrations.</p>
            <div class="flex gap-2">
                <input type="text" :value="token" readonly class="flex-1 border border-gray-200 rounded-lg px-3.5 py-2.5 text-sm bg-gray-50 font-mono text-xs focus:ring-2 focus:ring-blue-500">
                <button @click="copyToken()" class="px-4 py-2.5 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 transition flex items-center gap-1.5 shadow-sm"><i class="fas fa-copy"></i> Copy</button>
            </div>
            <p class="text-xs text-gray-400 mt-2">Use in Authorization header: <code class="bg-gray-100 px-1.5 py-0.5 rounded text-xs">Bearer &lt;token&gt;</code></p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fas fa-book text-green-600"></i> API Documentation
            </h3>
            <p class="text-sm text-gray-500 mb-4">Access the full API documentation via Swagger UI.</p>
            <a href="/api/documentation" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 bg-blue-50 text-blue-700 rounded-lg text-sm font-medium hover:bg-blue-100 transition">
                <i class="fas fa-external-link-alt"></i> Open API Documentation
            </a>
            <div class="mt-5 pt-4 border-t border-gray-100">
                <p class="text-sm font-medium text-gray-700 mb-2">Quick Links:</p>
                <div class="space-y-2">
                    <a href="/api/openapi.json" target="_blank" class="block text-sm text-blue-600 hover:text-blue-800 transition"><i class="fas fa-file-code mr-1.5"></i> OpenAPI JSON Schema</a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function settingsData() {
    return {
        rules: [
            { hours: 48, refund: 90 },
            { hours: 24, refund: 75 },
            { hours: 12, refund: 50 },
            { hours: 6, refund: 25 },
            { hours: 2, refund: 10 },
        ],
        token: localStorage.getItem('token') || '',
        copyToken() {
            navigator.clipboard.writeText(this.token);
            alert('Token copied to clipboard!');
        }
    }
}
</script>
@endpush
@endsection
