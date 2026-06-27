<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} - {{ $siteSettings['site_name'] ?? 'BusTicket' }}</title>
    @if(!empty($siteSettings['site_favicon']))<link rel="icon" href="{{ $siteSettings['site_favicon'] }}">@endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
        .content-scroll::-webkit-scrollbar { width: 6px; }
        .content-scroll::-webkit-scrollbar-track { background: transparent; }
        .content-scroll::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
        .content-scroll::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
    </style>
</head>
<body class="bg-[#f0f2f5] min-h-screen font-sans antialiased"
      x-data="appLayout()"
      x-init="init()"
      :class="{'sidebar-collapse': !sidebarOpen}"
      x-cloak>

    {{-- Toast Notifications --}}
    <div class="fixed top-20 right-5 z-[100] space-y-2.5">
        <template x-for="(toast, i) in toasts" :key="i">
            <div x-show="toast.show" x-transition.duration.300ms
                 class="px-5 py-3.5 rounded-lg shadow-lg text-white text-sm flex items-center gap-3 min-w-[320px]"
                 :class="{'bg-emerald-600': toast.type==='success', 'bg-red-500': toast.type==='error', 'bg-blue-500': toast.type==='info', 'bg-amber-500': toast.type==='warning'}">
                <i class="fas text-lg" :class="{'fa-check-circle': toast.type==='success', 'fa-exclamation-circle': toast.type==='error', 'fa-info-circle': toast.type==='info', 'fa-exclamation-triangle': toast.type==='warning'}"></i>
                <span x-text="toast.message" class="flex-1"></span>
                <button @click="removeToast(i)" class="text-white/60 hover:text-white text-xl leading-none">&times;</button>
            </div>
        </template>
    </div>

    {{-- Overlay for mobile --}}
    <div x-show="sidebarOpen" @@click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-20 lg:hidden"></div>

    {{-- === WRAPPER (flex) === --}}
    <div class="wrapper flex min-h-screen">

        {{-- ========== SIDEBAR ========== --}}
        <aside class="sidebar fixed lg:static inset-y-0 left-0 z-30 min-w-[250px] max-w-[250px] bg-white min-h-screen border-r border-gray-200 shadow-sm flex flex-col transition-all duration-300"
               :class="sidebarOpen ? 'left-0' : '-left-[250px]'">

            {{-- Sidebar Header --}}
            @php $logo = $siteSettings['site_logo'] ?? null; $siteName = $siteSettings['site_name'] ?? 'BusTicket'; @endphp
            <div class="sidebar-header flex-shrink-0 h-[85px] flex items-center px-[17px] border-b border-gray-100">
                <a href="/dashboard" class="sidebar-brand flex items-center gap-0 text-[28px] leading-none">
                    @if($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 object-contain">
                    @else
                    <div class="w-10 h-10 bg-[#37a000] rounded-lg flex items-center justify-center text-white text-lg">
                        <i class="fas fa-bus"></i>
                    </div>
                    @endif
                    <span class="sidebar-brand_text text-[#37a000] font-bold ml-2">{{ $siteName }}</span>
                </a>
            </div>

            {{-- Profile Element --}}
            <div class="profile-element px-4 py-4 border-b border-gray-100 flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-[#37a000] to-[#2d8500] rounded-full flex items-center justify-center text-white text-sm font-bold shadow-sm flex-shrink-0">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="profile-text leading-tight min-w-0">
                    <h6 class="text-sm font-semibold text-gray-800 truncate">{{ Auth::user()->name ?? 'User' }}</h6>
                    <span class="text-xs text-gray-400 truncate block">{{ Auth::user()->email ?? '' }}</span>
                </div>
            </div>

            {{-- Sidebar Search --}}
            <div class="sidebar-form px-4 pt-4 pb-2">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-300 text-xs"></i>
                    <input type="text" placeholder="Search menu..." class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-3 py-2 text-xs text-gray-600 placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-[#37a000]/30 focus:border-[#37a000] transition">
                </div>
            </div>

            {{-- Sidebar Navigation --}}
            <div class="sidebar-body flex-1 overflow-y-auto px-3 py-3 sidebar-scroll">
                <div class="sidebar-nav">
                    <ul class="space-y-0.5">
                        {{-- Main Menu Label --}}
                        <li class="nav-label px-3 py-2 text-[11px] font-semibold text-gray-400 uppercase tracking-[1px]">Main Menu</li>

                        <li><x-sidebar-link icon="chart-pie" href="/dashboard" page="dashboard">Dashboard</x-sidebar-link></li>
                        <li><x-sidebar-link icon="bell" href="/notifications" page="notifications">Notifications</x-sidebar-link></li>
                        @can('view-routes')
                        <li><x-sidebar-link icon="road" href="/routes" page="routes">Routes</x-sidebar-link></li>
                        @endcan
                        @can('view-buses')
                        <li><x-sidebar-link icon="bus" href="/buses" page="buses">Buses</x-sidebar-link></li>
                        @endcan
                        @can('view-trips')
                            <li><x-sidebar-link icon="calendar-alt" href="/trips" page="trips">Trips</x-sidebar-link></li>
                        @endcan
                        @can('view-bookings')
                            <li><x-sidebar-link icon="ticket-alt" href="/bookings" page="bookings">Bookings</x-sidebar-link></li>
                        @endcan

                        @canany(['view-routes','view-companies','view-branches','view-agents','view-drivers','view-tickets','view-payments'])
                        {{-- Management Label --}}
                        <li class="nav-label px-3 py-2 mt-5 text-[11px] font-semibold text-gray-400 uppercase tracking-[1px]">Management</li>
                        @endcanany

                        @can('view-routes')
                        <li><x-sidebar-link icon="city" href="/cities" page="cities">Cities</x-sidebar-link></li>
                        <li><x-sidebar-link icon="map-signs" href="/districts" page="districts">Districts</x-sidebar-link></li>
                        <li><x-sidebar-link icon="map" href="/divisions" page="divisions">Divisions</x-sidebar-link></li>
                        @endcan
                        @can('view-companies')
                            <li><x-sidebar-link icon="building" href="/companies" page="companies">Companies</x-sidebar-link></li>
                        @endcan
                        @can('view-branches')
                            <li><x-sidebar-link icon="code-branch" href="/branches" page="branches">Branches</x-sidebar-link></li>
                        @endcan
                        @can('view-agents')
                            <li><x-sidebar-link icon="user-tie" href="/agents" page="agents">Agents</x-sidebar-link></li>
                        @endcan
                        @can('view-drivers')
                            <li><x-sidebar-link icon="users" href="/drivers" page="drivers">Drivers</x-sidebar-link></li>
                        @endcan
                        @can('view-trips')
                            <li><x-sidebar-link icon="clock" href="/schedule" page="schedule">Schedule</x-sidebar-link></li>
                        @endcan
                        @can('view-buses')
                            <li><x-sidebar-link icon="couch" href="/seat-layouts" page="seat-layouts">Seat Layouts</x-sidebar-link></li>
                        @endcan
                        @can('view-tickets')
                            <li><x-sidebar-link icon="ticket-alt" href="/tickets" page="tickets">Ticketing System</x-sidebar-link></li>
                        @endcan
                        @can('view-payments')
                            <li><x-sidebar-link icon="credit-card" href="/online-payments" page="online-payments">Online Payment</x-sidebar-link></li>
                            <li><x-sidebar-link icon="money-bill-wave" href="/payments" page="payments">Payments</x-sidebar-link></li>
                        @endcan
                        @can('view-users')
                            <li><x-sidebar-link icon="id-card" href="/customers" page="customers">Customer Portal</x-sidebar-link></li>
                        @endcan

                        @can('view-reports')
                        {{-- Accounting Submenu --}}
                        <li x-data="{ open: false }" x-init="open = ['accounting-revenue','accounting-expenses','accounting-journal','accounting-cashbook','accounting-profitloss','accounting-balancesheet'].includes('{{ $page ?? '' }}')">
                            <a @click="open = !open" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group cursor-pointer border-l-2 border-transparent text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                                <i class="fas fa-calculator w-5 text-center group-hover:scale-110 transition text-base"></i>
                                <span class="text-sm flex-1">Accounting</span>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                            </a>
                            <ul x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="ml-4 mt-0.5 space-y-0.5 border-l-2 border-gray-100 pl-2">
                                <li><x-sidebar-link icon="money-bill-trend-up" href="/accounting/revenue" page="accounting-revenue">Revenue Tracking</x-sidebar-link></li>
                                <li><x-sidebar-link icon="money-bill-wave" href="/accounting/expenses" page="accounting-expenses">Expense Tracking</x-sidebar-link></li>
                                <li><x-sidebar-link icon="book-open" href="/accounting/journal" page="accounting-journal">Journal Entries</x-sidebar-link></li>
                                <li><x-sidebar-link icon="cash-register" href="/accounting/cashbook" page="accounting-cashbook">Cash Book</x-sidebar-link></li>
                                <li><x-sidebar-link icon="chart-line" href="/accounting/profitloss" page="accounting-profitloss">Profit & Loss</x-sidebar-link></li>
                                <li><x-sidebar-link icon="scale-balanced" href="/accounting/balancesheet" page="accounting-balancesheet">Balance Sheet</x-sidebar-link></li>
                            </ul>
                        </li>
                        @endcan

                        @can('view-users')
                        {{-- Auth & User Submenu --}}
                        <li x-data="{ open: false }" x-init="open = ['users','roles','permissions'].includes('{{ $page ?? '' }}')">
                            <a @click="open = !open" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group cursor-pointer border-l-2 border-transparent text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                                <i class="fas fa-shield-alt w-5 text-center group-hover:scale-110 transition text-base"></i>
                                <span class="text-sm flex-1">Auth & User</span>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                            </a>
                            <ul x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="ml-4 mt-0.5 space-y-0.5 border-l-2 border-gray-100 pl-2">
                                <li><x-sidebar-link icon="users" href="/users" page="users">Users</x-sidebar-link></li>
                                <li><x-sidebar-link icon="user-tag" href="/roles" page="roles">Roles</x-sidebar-link></li>
                                <li><x-sidebar-link icon="key" href="/permissions" page="permissions">Permissions</x-sidebar-link></li>
                            </ul>
                        </li>
                        @endcan

                        @can('view-reports')
                        {{-- Analytics Label --}}
                        <li class="nav-label px-3 py-2 mt-5 text-[11px] font-semibold text-gray-400 uppercase tracking-[1px]">Analytics</li>

                        <li><x-sidebar-link icon="chart-bar" href="/reports" page="reports">Reports</x-sidebar-link></li>
                        @endcan
                        @can('view-settings')
                        {{-- Settings Submenu --}}
                         <li x-data="{ open: false }" x-init="open = ['settings','settings-preferences','settings-menus','settings-ai-chatbot'].includes('{{ $page ?? '' }}')" class="settings-submenu">
                            <a @click="open = !open" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group cursor-pointer border-l-2 border-transparent text-gray-600 hover:bg-gray-100 hover:text-gray-900">
                                <i class="fas fa-cog w-5 text-center group-hover:scale-110 transition text-base"></i>
                                <span class="text-sm flex-1">Settings</span>
                                <i class="fas fa-chevron-down text-xs transition-transform duration-200" :class="{'rotate-180': open}"></i>
                            </a>
                            <ul x-show="open" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" class="ml-4 mt-0.5 space-y-0.5 border-l-2 border-gray-100 pl-2">
                                <li><x-sidebar-link icon="cog" href="/settings" page="settings">Settings</x-sidebar-link></li>
                                <li><x-sidebar-link icon="sliders-h" href="/settings/preferences" page="settings-preferences">Preferences</x-sidebar-link></li>
                                <li><x-sidebar-link icon="bars" href="/settings/menus" page="settings-menus">Menu Manager</x-sidebar-link></li>
                                <li><x-sidebar-link icon="robot" href="/settings/ai-chatbot" page="settings-ai-chatbot">AI Chatbot</x-sidebar-link></li>
                            </ul>
                        </li>
                        @endcan

                        {{-- Divider --}}
                        <li class="px-3 my-4"><hr class="border-gray-200"></li>

                        <li>
                            <a href="/logout" @@click.prevent="logout()"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-gray-500 hover:bg-red-50 hover:text-red-500 transition group border-l-2 border-transparent hover:border-red-500">
                                <i class="fas fa-sign-out-alt w-5 text-center group-hover:scale-110 transition text-base"></i>
                                <span class="text-sm font-medium">Sign Out</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        {{-- ========== CONTENT WRAPPER ========== --}}
        <div class="content-wrapper w-full overflow-x-hidden flex flex-col min-h-screen transition-all duration-300"
             :class="sidebarOpen ? 'lg:ml-0' : 'lg:ml-0'">

            {{-- Top Navbar --}}
            <header class="navbar-custom-menu sticky top-0 z-20 h-[65px] bg-white border-b border-gray-200 flex items-center justify-between px-4 lg:px-6 shadow-[0_1px_3px_rgba(0,0,0,0.04)] flex-shrink-0">
                <div class="flex items-center gap-4">
                    <button @@click="sidebarOpen = !sidebarOpen" class="sidebar-toggle-icon p-2 rounded-lg hover:bg-gray-100 text-gray-500 transition" :class="{'toggled': !sidebarOpen}">
                        <i class="fas fa-bars text-lg"></i>
                    </button>
                    <div class="search hidden md:flex items-center bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 text-sm text-gray-400 min-w-[220px]">
                        <i class="fas fa-search text-xs mr-2"></i>
                        <span>Search...</span>
                        <span class="ml-auto text-[10px] text-gray-300 border border-gray-200 rounded px-1.5">Ctrl+K</span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    {{-- Clock --}}
                    <div class="hidden sm:flex items-center text-sm text-gray-500 mr-2 font-mono" x-text="clock"></div>

                    {{-- Notifications --}}
                    <div class="relative" x-data="notifDropdown()" x-init="init()">
                        <button @@click="toggle()" class="p-2 rounded-lg hover:bg-gray-100 text-gray-500 relative transition">
                            <i class="fas fa-bell text-lg"></i>
                            <template x-if="unreadCount > 0">
                                <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center px-1 ring-2 ring-white"
                                      x-text="unreadCount > 99 ? '99+' : unreadCount"></span>
                            </template>
                        </button>
                        <div x-show="open" @@click.outside="open = false"
                             class="absolute right-0 mt-2 w-[340px] bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden"
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="px-5 py-3.5 border-b border-gray-100 flex items-center justify-between">
                                <span class="text-sm font-semibold text-gray-800">Notifications</span>
                                <span class="text-[10px] text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full" x-text="unreadCount + ' new'"></span>
                            </div>
                            <div class="max-h-[320px] overflow-y-auto">
                                <template x-for="n in items" :key="n.id">
                                    <a :href="n.link || '#'"
                                       class="flex items-start gap-3 px-5 py-3 hover:bg-gray-50 transition border-b border-gray-50"
                                       :class="{'bg-blue-50/30': !n.is_read}">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-xs"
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
                                            <i :class="'fas ' + (n.icon || 'fa-bell')"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-700 truncate" x-text="n.title"></p>
                                            <p class="text-xs text-gray-400 mt-0.5 truncate" x-text="timeAgo(n.created_at)"></p>
                                        </div>
                                        <template x-if="!n.is_read">
                                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full flex-shrink-0 mt-1.5"></span>
                                        </template>
                                    </a>
                                </template>
                                <template x-if="items.length === 0">
                                    <div class="text-center py-10 text-gray-400">
                                        <i class="fas fa-bell-slash text-2xl mb-2 block"></i>
                                        <p class="text-xs">No notifications</p>
                                    </div>
                                </template>
                            </div>
                            <div class="px-5 py-2.5 border-t border-gray-100 flex items-center justify-between">
                                <button @@click="markAllRead" class="text-[10px] text-gray-400 hover:text-gray-600 font-medium" x-show="unreadCount > 0">
                                    <i class="fas fa-check-double mr-1"></i> Mark all read
                                </button>
                                <a href="/notifications" class="text-xs text-[#37a000] font-medium hover:underline">
                                    View all <i class="fas fa-arrow-right ml-1 text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- User Menu --}}
                    <div class="relative" x-data="{ userOpen: false }">
                        <button @@click="userOpen = !userOpen" class="flex items-center gap-2.5 pl-3 border-l border-gray-200 py-1 hover:bg-gray-50 rounded-lg pr-2 transition">
                            <div class="w-9 h-9 bg-gradient-to-br from-[#37a000] to-[#2d8500] rounded-full flex items-center justify-center text-white text-sm font-bold shadow-sm">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
                            <div class="hidden sm:block leading-tight text-left">
                                <p class="text-sm font-medium text-gray-700">{{ Auth::user()->name ?? 'User' }}</p>
                                <p class="text-xs text-gray-400">{{ Auth::user()->email ?? '' }}</p>
                            </div>
                            <i class="fas fa-chevron-down text-gray-300 text-xs ml-1"></i>
                        </button>
                        <div x-show="userOpen" @@click.outside="userOpen = false"
                             class="absolute right-0 mt-2 w-[200px] bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden"
                             x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-50 transition"><i class="fas fa-user-circle w-4 text-gray-400"></i> Profile</a>
                            <a href="#" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-600 hover:bg-gray-50 transition"><i class="fas fa-cog w-4 text-gray-400"></i> Settings</a>
                            <hr class="border-gray-100">
                            <a href="/logout" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-500 hover:bg-red-50 transition"><i class="fas fa-sign-out-alt w-4"></i> Sign Out</a>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content Header --}}
            <div class="content-header px-6 pt-6 pb-0">
                <div class="page-header flex items-center mb-5">
                    <div class="header-icon w-[54px] h-[54px] bg-white rounded-lg flex items-center justify-center shadow-sm border border-gray-100 mr-4 text-[#37a000] text-2xl flex-shrink-0">
                        <i class="fas fa-{{ $icon ?? 'tachometer-alt' }}"></i>
                    </div>
                    <div class="header-title">
                        <h1 class="text-[22px] font-semibold text-gray-800 leading-tight">{{ $title ?? 'Dashboard' }}</h1>
                        <small class="text-[13px] text-gray-400 font-semibold">{{ $subtitle ?? 'Overview & statistics' }}</small>
                    </div>
                    @if(isset($breadcrumbs))
                    <ul class="breadcrumbs hidden lg:flex items-center list-none ml-5 pl-5 border-l border-gray-300 mb-0">
                        @foreach($breadcrumbs as $crumb)
                            <li class="inline-block">
                                @if($crumb['url'] ?? false)
                                    <a href="{{ $crumb['url'] }}" class="text-sm font-semibold text-gray-500 hover:text-[#37a000]">{{ $crumb['label'] }}</a>
                                @else
                                    <span class="text-sm font-semibold text-[#37a000]">{{ $crumb['label'] }}</span>
                                @endif
                            </li>
                            @if(!$loop->last)<li class="inline-block px-1.5 text-xs text-gray-300">/</li>@endif
                        @endforeach
                    </ul>
                    @endif
                    <div class="ml-auto">
                        {{ $header_actions ?? '' }}
                    </div>
                </div>
            </div>

            {{-- Main Content --}}
            <main class="main-content flex-1 px-6 pb-6">
                <div class="body-content p-0">
                    @yield('content')
                </div>
            </main>

            {{-- Footer --}}
            <footer class="footer-content mt-auto px-6 py-4 bg-white border-t border-gray-200 flex items-center justify-between text-sm text-gray-500 flex-shrink-0">
                <div class="flex items-center gap-4">
                    <span class="font-semibold">{!! $siteSettings['footer_text'] ?? '&copy; ' . date('Y') . ' <a href=\'/\' class=\'text-[#37a000] hover:underline\'>' . $siteName . '</a>' !!}</span>
                    <span class="text-gray-300 hidden sm:inline">|</span>
                    <span class="hidden sm:inline">{{ $siteName }} - Bus Ticket Reservation System</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-gray-400">v1.0.0</span>
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    <span class="text-emerald-600 text-xs font-medium">Online</span>
                </div>
            </footer>
        </div>
    </div>

    @if(session('api_token'))
    <script>localStorage.setItem('token', '{{ session('api_token') }}'); localStorage.setItem('user', JSON.stringify({!! Auth::user()->toJson() !!}));</script>
    @endif
    <script>
        const API = '/api/v1';

        function appLayout() {
            return {
                sidebarOpen: window.innerWidth >= 1024,
                toasts: [],
                clock: '',
                pageTitle: '{{ $title ?? 'Dashboard' }}',
                init() {
                    this.updateClock();
                    setInterval(() => this.updateClock(), 1000);
                },
                updateClock() {
                    const now = new Date();
                    this.clock = now.toLocaleTimeString('en-US', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' });
                },
                toast(message, type = 'success') {
                    this.toasts.push({ message, type, show: true });
                    setTimeout(() => { if (this.toasts.length > 0) { this.toasts[0].show = false; } }, 3500);
                    setTimeout(() => { this.removeToast(0); }, 3800);
                },
                removeToast(i) { if (this.toasts[i]) this.toasts.splice(i, 1); },

                logout() {
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    window.location.href = '/logout';
                }
            }
        }

        async function apiFetch(path, options = {}) {
            const token = localStorage.getItem('token');
            const isFormData = options.body instanceof FormData;
            const headers = { 'Accept': 'application/json' };
            if (!isFormData) headers['Content-Type'] = 'application/json';
            if (token) headers['Authorization'] = 'Bearer ' + token;
            try {
                const res = await fetch(API + path, { ...options, headers: { ...headers, ...options.headers } });
                if (res.status === 401) { localStorage.removeItem('token'); window.location.href = '/login'; return null; }
                return res.json();
            } catch(e) { return null; }
        }

        function formatCurrency(n) { return '৳' + (parseFloat(n) || 0).toLocaleString('en-BD', { minimumFractionDigits: 2 }); }
        function formatDate(d) { return d ? new Date(d).toLocaleDateString('en-BD') : ''; }
        function formatTime(t) { return t ? t.substring(0, 5) : ''; }

        function notifDropdown() {
            return {
                open: false,
                items: [],
                unreadCount: 0,
                pollTimer: null,

                async init() {
                    await this.fetchRecent();
                    await this.fetchUnreadCount();
                    this.pollTimer = setInterval(() => {
                        this.fetchUnreadCount();
                    }, 30000);
                    document.addEventListener('visibilitychange', () => {
                        if (!document.hidden) this.fetchUnreadCount();
                    });
                },

                toggle() {
                    this.open = !this.open;
                    if (this.open) this.fetchRecent();
                },

                async fetchRecent() {
                    const d = await apiFetch('/notifications/recent');
                    if (d?.success) this.items = d.data;
                },

                async fetchUnreadCount() {
                    const d = await apiFetch('/notifications/unread-count');
                    if (d?.success) this.unreadCount = d.data.count;
                },

                async markAllRead() {
                    const d = await apiFetch('/notifications/read-all', { method: 'POST' });
                    if (d?.success) {
                        this.items.forEach(n => n.is_read = true);
                        this.unreadCount = 0;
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
                }
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
