<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'BusTicket') . ' - Book Bus Tickets Online')</title>
    @if($favicon)<link rel="icon" href="{{ $favicon }}">@endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '{{ $primary }}', 700: '{{ $primary }}', 800: '{{ $primary }}', 900: '{{ $primary }}' },
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c', 500: '{{ $brand }}', 600: '{{ $brand }}', 700: '{{ $brand }}' },
                    }
                }
            }
        }
    </script>
    <style>
        :root { --primary: {{ $primary }}; --brand: {{ $brand }}; --secondary: {{ $secondary }}; --header-bg: {{ $headerBg }}; --header-text: {{ $headerTextColor }}; --navbar-link: {{ $navbarLinkColor }}; --search-bg: {{ $searchBg }}; --search-text: {{ $searchTextColor }}; --btn-bg: {{ $buttonBg }}; --btn-text: {{ $buttonTextColor }}; --btn-hover: {{ $buttonHoverBg }}; --card-bg: {{ $cardBg }}; --card-border: {{ $cardBorderColor }}; --section-heading: {{ $sectionHeadingColor }}; --link: {{ $linkColor }}; --link-hover: {{ $linkHoverColor }}; --footer-bg: {{ $footerBg }}; --footer-text: {{ $footerTextColor }}; --footer-heading: {{ $footerHeadingColor }}; --footer-link: {{ $footerLinkColor }}; }
        [x-cloak] { display: none !important; }
        .hero-gradient { background: linear-gradient(135deg, {{ $primary }} 0%, {{ $primary }}88 50%, {{ $primary }}44 100%); }
        .search-shadow { box-shadow: 0 20px 60px rgba(1, 34, 68, 0.3); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,0.08); }
        .glass { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        .animate-float { animation: float 6s ease-in-out infinite; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .animate-pulse-slow { animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
        @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.7; } }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased" x-data="{ mobileMenu: false, scrolled: false, loggedIn: false }" x-init="loggedIn = !!localStorage.getItem('token')" @scroll.window="scrolled = window.scrollY > 20">

    {{-- Top bar --}}
    <div class="hidden lg:block" style="background:{{ $primary }}dd;">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-9 text-xs text-white">
            <div class="flex items-center gap-5">
                <span><i class="fas fa-phone-alt mr-1.5" style="color:{{ $brand }}"></i> {{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }}</span>
                <span><i class="fas fa-envelope mr-1.5" style="color:{{ $brand }}"></i> {{ $siteSettings['contact_email'] ?? 'support@busticket.com' }}</span>
            </div>
            <div class="flex items-center gap-4">
                <span><i class="far fa-clock mr-1.5"></i> 24/7 Support</span>
                <a x-show="!loggedIn" href="/login" style="color:inherit;" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='inherit'"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                <a x-show="loggedIn" href="/my-account" style="color:inherit;" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='inherit'"><i class="fas fa-user mr-1"></i> My Account</a>
            </div>
        </div>
    </div>

    {{-- Navbar --}}
    <nav class="border-b transition-all duration-300 sticky top-0 z-50" :class="scrolled ? 'shadow-lg' : 'border-transparent'" style="background:{{ $headerBg }};">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="/" class="flex items-center gap-2.5 group">
                    @if($logo)
                    <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 lg:h-12 object-contain">
                    @else
                    <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl flex items-center justify-center text-white shadow-md group-hover:shadow-lg transition-all group-hover:scale-105" style="background:{{ $primary }};">
                        <i class="fas fa-bus text-lg lg:text-xl"></i>
                    </div>
                    @endif
                    <span class="text-xl lg:text-2xl font-bold" style="color:{{ $headerTextColor }};">{{ $siteName }}</span>
                </a>

                <div class="hidden lg:flex items-center gap-8">
                    @if(!empty($headerMenus))
                        @foreach($headerMenus as $item)
                        <a href="{{ $item['url'] ?? '#' }}" class="hover:opacity-80 transition font-medium" style="color:{{ $navbarLinkColor }};">{{ $item['label'] ?? '' }}</a>
                            @if(!empty($item['children']))
                                @foreach($item['children'] as $child)
                                <a href="{{ $child['url'] ?? '#' }}" class="hover:opacity-80 transition font-medium text-xs" style="color:{{ $navbarLinkColor }}88;">{{ $child['label'] ?? '' }}</a>
                                @endforeach
                            @endif
                        @endforeach
                    @else
                    <a href="/" class="font-medium border-b-2 pb-1" style="color:{{ $navbarLinkColor }};border-color:{{ $brand }};">Home</a>
                    <a href="#how-it-works" class="hover:opacity-80 transition font-medium" style="color:{{ $navbarLinkColor }};">How It Works</a>
                    <a href="#routes" class="hover:opacity-80 transition font-medium" style="color:{{ $navbarLinkColor }};">Popular Routes</a>
                    <a href="#features" class="hover:opacity-80 transition font-medium" style="color:{{ $navbarLinkColor }};">Why Us</a>
                    <a href="#faq" class="hover:opacity-80 transition font-medium" style="color:{{ $navbarLinkColor }};">FAQ</a>
                    @endif
                </div>

                <div class="hidden lg:flex items-center gap-3">
                    <a href="/search" class="px-5 py-2.5 rounded-xl font-medium transition shadow-md hover:shadow-lg flex items-center gap-2" style="background:{{ $buttonBg }};color:{{ $buttonTextColor }};">
                        <i class="fas fa-ticket-alt"></i> Book Now
                    </a>
                </div>

                <button @click="mobileMenu = !mobileMenu" class="lg:hidden w-10 h-10 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="lg:hidden border-t px-4 py-5 space-y-3" @@click.outside="mobileMenu = false" style="background:{{ $headerBg }};">
            @if(!empty($headerMenus))
                @foreach($headerMenus as $item)
                <a href="{{ $item['url'] ?? '#' }}" class="block py-2.5 font-medium border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-link mr-2 w-5"></i>{{ $item['label'] ?? '' }}</a>
                    @if(!empty($item['children']))
                        @foreach($item['children'] as $child)
                        <a href="{{ $child['url'] ?? '#' }}" class="block py-2 pl-8 text-xs border-b" style="color:{{ $navbarLinkColor }}88;border-color:{{ $cardBorderColor }};"><i class="fas fa-angle-right mr-2 w-3"></i>{{ $child['label'] ?? '' }}</a>
                        @endforeach
                    @endif
                @endforeach
            @else
            <a href="/" class="block py-2.5 font-medium border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-home mr-2 w-5"></i>Home</a>
            <a href="#how-it-works" class="block py-2.5 border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-info-circle mr-2 w-5"></i>How It Works</a>
            <a href="#routes" class="block py-2.5 border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-route mr-2 w-5"></i>Popular Routes</a>
            <a href="#features" class="block py-2.5 border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-star mr-2 w-5"></i>Why Us</a>
            <a href="#faq" class="block py-2.5 border-b" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-question-circle mr-2 w-5"></i>FAQ</a>
            @endif
            <div class="pt-3 flex gap-3">
                <template x-if="!loggedIn">
                    <a href="/login" class="flex-1 text-center border py-2.5 rounded-xl font-medium hover:bg-gray-50 transition" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                </template>
                <template x-if="loggedIn">
                    <a href="/my-account" class="flex-1 text-center border py-2.5 rounded-xl font-medium hover:bg-gray-50 transition" style="color:{{ $navbarLinkColor }};border-color:{{ $cardBorderColor }};"><i class="fas fa-user-circle mr-1"></i> My Account</a>
                </template>
                <a href="/search" class="flex-1 text-center py-2.5 rounded-xl font-medium" style="background:{{ $buttonBg }};color:{{ $buttonTextColor }};"><i class="fas fa-ticket-alt mr-1"></i> Book Now</a>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer style="background:{{ $footerBg }};">
        {{-- Newsletter --}}
        <div class="border-b" style="border-color:{{ $footerBg }}88;">
            <div class="max-w-7xl mx-auto px-4 py-10 lg:py-12">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold" style="color:{{ $footerHeadingColor }};">Stay Updated</h3>
                        <p class="mt-1 text-sm" style="color:{{ $footerTextColor }}88;">Get the latest offers, discounts and travel updates.</p>
                    </div>
                    <div class="flex gap-3">
                        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-xl text-gray-900 text-sm focus:ring-2 outline-none" style="focus:ring:{{ $brand }};">
                        <button class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap text-sm" style="background:{{ $buttonBg }};color:{{ $buttonTextColor }};">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-12 lg:py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center gap-2.5 mb-5">
                        @if($logo)
                        <img src="{{ $logo }}" alt="{{ $siteName }}" class="h-10 object-contain">
                        @else
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:{{ $footerBg }}88;">
                            <i class="fas fa-bus" style="color:{{ $footerTextColor }};"></i>
                        </div>
                        @endif
                        <span class="text-xl font-bold" style="color:{{ $footerHeadingColor }};">{{ $siteName }}</span>
                    </div>
                    <p class="text-sm leading-relaxed" style="color:{{ $footerTextColor }}88;">Bangladesh's trusted platform for booking bus tickets online. Safe, secure, and convenient travel across the country.</p>
                    <div class="flex gap-3 mt-5">
                        @php $socialBg = $footerBg . '88'; @endphp
                        <a href="{{ $siteSettings['facebook_url'] ?? '#' }}" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:{{ $socialBg }};" onmouseover="this.style.background='{{ $brand }}'" onmouseout="this.style.background='{{ $socialBg }}'"><i class="fab fa-facebook-f text-sm" style="color:{{ $footerTextColor }};"></i></a>
                        <a href="{{ $siteSettings['twitter_url'] ?? '#' }}" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:{{ $socialBg }};" onmouseover="this.style.background='{{ $brand }}'" onmouseout="this.style.background='{{ $socialBg }}'"><i class="fab fa-twitter text-sm" style="color:{{ $footerTextColor }};"></i></a>
                        <a href="{{ $siteSettings['instagram_url'] ?? '#' }}" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:{{ $socialBg }};" onmouseover="this.style.background='{{ $brand }}'" onmouseout="this.style.background='{{ $socialBg }}'"><i class="fab fa-instagram text-sm" style="color:{{ $footerTextColor }};"></i></a>
                        <a href="{{ $siteSettings['youtube_url'] ?? '#' }}" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:{{ $socialBg }};" onmouseover="this.style.background='{{ $brand }}'" onmouseout="this.style.background='{{ $socialBg }}'"><i class="fab fa-youtube text-sm" style="color:{{ $footerTextColor }};"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:{{ $footerHeadingColor }};">Quick Links</h4>
                    <ul class="space-y-3 text-sm" style="color:{{ $footerLinkColor }};">
                        @if(!empty($footerMenus))
                            @foreach($footerMenus as $item)
                            <li><a href="{{ $item['url'] ?? '#' }}" class="transition flex items-center gap-2" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'"><i class="fas fa-chevron-right text-[10px]" style="color:{{ $brand }};"></i>{{ $item['label'] ?? '' }}</a></li>
                                @if(!empty($item['children']))
                                    @foreach($item['children'] as $child)
                                    <li class="ml-4"><a href="{{ $child['url'] ?? '#' }}" class="transition flex items-center gap-2 text-xs" style="color:{{ $footerLinkColor }}88;" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}88'"><i class="fas fa-angle-right text-[8px]" style="color:{{ $brand }};"></i>{{ $child['label'] ?? '' }}</a></li>
                                    @endforeach
                                @endif
                            @endforeach
                        @else
                        <li><a href="/" class="transition flex items-center gap-2" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'"><i class="fas fa-chevron-right text-[10px]" style="color:{{ $brand }};"></i>Home</a></li>
                        <li><a href="#routes" class="transition flex items-center gap-2" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'"><i class="fas fa-chevron-right text-[10px]" style="color:{{ $brand }};"></i>Popular Routes</a></li>
                        <li><a href="#how-it-works" class="transition flex items-center gap-2" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'"><i class="fas fa-chevron-right text-[10px]" style="color:{{ $brand }};"></i>How It Works</a></li>
                        <li><a href="/search" class="transition flex items-center gap-2" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'"><i class="fas fa-chevron-right text-[10px]" style="color:{{ $brand }};"></i>Search Buses</a></li>
                        @endif
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:{{ $footerHeadingColor }};">Support</h4>
                    <ul class="space-y-3 text-sm" style="color:{{ $footerLinkColor }};">
                        <li class="flex items-center gap-3"><i class="fas fa-phone w-4" style="color:{{ $brand }};"></i>{{ $siteSettings['contact_phone'] ?? '+880 1700-000000' }}</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope w-4" style="color:{{ $brand }};"></i>{{ $siteSettings['contact_email'] ?? 'support@busticket.com' }}</li>
                        <li class="flex items-center gap-3"><i class="fas fa-clock w-4" style="color:{{ $brand }};"></i>24/7 Customer Support</li>
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt w-4" style="color:{{ $brand }};"></i>{{ $siteSettings['address'] ?? 'Dhaka, Bangladesh' }}</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:{{ $footerHeadingColor }};">Payment Methods</h4>
                    <div class="flex flex-wrap gap-3 mb-5">
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:{{ $footerBg }};">bKash</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:{{ $footerBg }};">Nagad</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:{{ $footerBg }};">Rocket</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:{{ $footerBg }};">Visa</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:{{ $footerBg }};">MC</div>
                    </div>
                    <div class="flex items-center gap-2 text-xs" style="color:{{ $footerLinkColor }};">
                        <i class="fas fa-shield-alt" style="color:{{ $brand }};"></i>
                        <span>SSL Secured Payment</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t" style="border-color:{{ $footerBg }}88;">
            <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm" style="color:{{ $footerLinkColor }};">
                <p>{{ $siteSettings['footer_text'] ?? '&copy; ' . date('Y') . ' ' . $siteName . '. All rights reserved.' }}</p>
                <div class="flex items-center gap-5">
                    @if(!empty($footerMenus))
                        @foreach($footerMenus as $item)
                        <a href="{{ $item['url'] ?? '#' }}" class="transition text-xs" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'">{{ $item['label'] ?? '' }}</a>
                        @endforeach
                    @else
                    <a href="#" class="transition text-xs" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'">Privacy Policy</a>
                    <a href="#" class="transition text-xs" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'">Terms of Service</a>
                    <a href="#" class="transition text-xs" style="color:{{ $footerLinkColor }};" onmouseover="this.style.color='{{ $brand }}'" onmouseout="this.style.color='{{ $footerLinkColor }}'">Refund Policy</a>
                    @endif
                </div>
            </div>
        </div>
    </footer>

    @if(session('api_token'))
    <script>localStorage.setItem('token', '{{ session('api_token') }}'); localStorage.setItem('user', JSON.stringify({!! Auth::user() ? Auth::user()->toJson() : '{}' !!}));</script>
    @endif
    <script>
        const API = '/api/v1';
        async function apiFetch(path, options = {}) {
            const token = localStorage.getItem('token');
            const isFormData = options.body instanceof FormData;
            const headers = { 'Accept': 'application/json' };
            if (!isFormData) headers['Content-Type'] = 'application/json';
            if (token) headers['Authorization'] = 'Bearer ' + token;
            try {
                const res = await fetch(API + path, { ...options, headers: { ...headers, ...options.headers } });
                if (res.status === 401) return null;
                if (res.status === 204) return null;
                return res.json();
            } catch(e) { return null; }
        }
    </script>
    @stack('scripts')
</body>
</html>
