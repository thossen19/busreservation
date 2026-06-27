@extends('layouts.public')
@section('title', ($siteSettings['site_name'] ?? 'BusTicket') . ' - Book Bus Tickets Online | Bangladesh\'s #1 Bus Booking Platform')
@section('content')

<div x-data="homeSearch()" x-init="init()">

    {{-- ========== HERO ========== --}}
    <section class="hero-gradient relative overflow-hidden min-h-[600px] lg:min-h-[700px] flex items-center">
        {{-- Decorative elements --}}
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-[500px] h-[500px] rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-[600px] h-[600px] rounded-full bg-brand-500/10 blur-3xl"></div>
            <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-white/30 rounded-full animate-pulse-slow"></div>
            <div class="absolute top-1/3 right-1/3 w-3 h-3 bg-brand-400/30 rounded-full animate-pulse-slow" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-1/4 right-1/4 w-1.5 h-1.5 bg-white/20 rounded-full animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-16 lg:py-24">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                {{-- Left: Text + Search --}}
                <div>
                    <div class="inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5 text-white/80 text-sm mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        #1 Bus Booking Platform in Bangladesh
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white leading-[1.1] tracking-tight">
                        Book Bus Tickets<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-300 to-brand-500">Across Bangladesh</span>
                    </h1>
                    <p class="mt-4 text-lg lg:text-xl text-primary-200 max-w-xl leading-relaxed">
                        Search, compare, and book bus tickets from 100+ operators. 
                        Safe, secure, and instant confirmation.
                    </p>

                    {{-- Search Box --}}
                    <div class="mt-8 bg-white rounded-2xl search-shadow p-5 lg:p-6">
                        <div class="grid sm:grid-cols-12 gap-1 items-end">
                            <div class="sm:col-span-5">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">From</label>
                                <div class="relative">
                                    <i class="fas fa-circle text-[10px] absolute left-3.5 top-3.5 text-blue-500"></i>
                                    <input type="text" x-model="sourceSearch" @input.debounce.300ms="searchCities('source')"
                                           class="w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 bg-gray-50 text-sm"
                                           placeholder="Departure city...">
                                    <ul x-show="sourceResults.length && sourceSearch.length > 0"
                                        class="absolute z-20 top-full left-0 right-0 bg-white border border-gray-200 rounded-xl mt-1.5 shadow-xl max-h-48 overflow-y-auto">
                                        <template x-for="c in sourceResults" :key="c.id">
                                            <li @click="selectSource(c)" class="px-4 py-2.5 hover:bg-brand-50 cursor-pointer flex items-center gap-3 text-sm">
                                                <i class="fas fa-city text-gray-300 text-xs w-4"></i>
                                                <span x-text="c.name"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                            <div class="sm:col-span-1 flex justify-center pb-1">
                                <button @click="swapCities()" class="w-10 h-10 rounded-full border-2 border-dashed border-gray-300 hover:border-brand-500 hover:bg-brand-50 transition flex items-center justify-center" title="Swap cities" style="color:{{ $primary }};">
                                    <i class="fas fa-exchange-alt text-sm"></i>
                                </button>
                            </div>
                            <div class="sm:col-span-6">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">To</label>
                                <div class="relative">
                                    <i class="fas fa-map-pin text-[10px] absolute left-3.5 top-3.5 text-red-500"></i>
                                    <input type="text" x-model="destSearch" @input.debounce.300ms="searchCities('dest')"
                                           class="w-full pl-9 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 bg-gray-50 text-sm"
                                           placeholder="Destination city...">
                                    <ul x-show="destResults.length && destSearch.length > 0"
                                        class="absolute z-20 top-full left-0 right-0 bg-white border border-gray-200 rounded-xl mt-1.5 shadow-xl max-h-48 overflow-y-auto">
                                        <template x-for="c in destResults" :key="c.id">
                                            <li @click="selectDest(c)" class="px-4 py-2.5 hover:bg-brand-50 cursor-pointer flex items-center gap-3 text-sm">
                                                <i class="fas fa-city text-gray-300 text-xs w-4"></i>
                                                <span x-text="c.name"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </div>
                            <div class="sm:col-span-12 md:col-span-12 lg:col-span-12 xl:col-span-12 mt-3">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Date</label>
                                <input type="date" x-model="travelDate"
                                       class="w-full px-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-brand-500 focus:border-brand-500 bg-gray-50 text-sm">
                            </div>
                        </div>
                        <div class="mt-4 flex items-center gap-3">
                            <button @click="searchTrips()" :disabled="!sourceId || !destId"
                                    class="w-full bg-brand-500 hover:bg-brand-600 text-white font-semibold px-8 py-3.5 rounded-xl transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-brand-500/25 hover:shadow-xl hover:shadow-brand-500/30 text-sm"
                                    :class="{'animate-pulse': searching}">
                                <i class="fas fa-search mr-2"></i>
                                <span x-text="searching ? 'Searching...' : 'Search Buses'"></span>
                            </button>
                        </div>
                        <div x-show="error" x-text="error" class="mt-3 text-red-600 text-sm bg-red-50 px-4 py-2.5 rounded-xl"></div>
                    </div>

                    {{-- Trust badges --}}
                    <div class="mt-6 flex flex-wrap items-center gap-6 text-primary-300 text-xs">
                        <span class="flex items-center gap-1.5"><i class="fas fa-shield-alt text-green-400"></i> Secure Booking</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-headset text-brand-400"></i> 24/7 Support</span>
                        <span class="flex items-center gap-1.5"><i class="fas fa-check-circle text-green-400"></i> Instant Confirmation</span>
                    </div>
                </div>

                {{-- Right: Visual --}}
                <div class="hidden lg:flex justify-center">
                    <div class="relative">
                        <div class="w-80 h-96 bg-white/5 rounded-3xl border border-white/10 backdrop-blur-sm flex items-center justify-center animate-float">
                            <div class="text-center">
                                <i class="fas fa-bus text-8xl text-white/20 mb-6"></i>
                                <div class="space-y-3">
                                    <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 text-white text-sm">
                                        <i class="fas fa-check-circle text-green-400"></i>
                                        <span>100+ Bus Operators</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 text-white text-sm">
                                        <i class="fas fa-check-circle text-green-400"></i>
                                        <span>500+ Cities Covered</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-white/10 rounded-xl px-4 py-3 text-white text-sm">
                                        <i class="fas fa-check-circle text-green-400"></i>
                                        <span>50,000+ Happy Customers</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== POPULAR ROUTES ========== --}}
    <section id="routes" class="max-w-7xl mx-auto px-4 -mt-10 relative z-10">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 lg:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Popular Routes</h2>
                    <p class="text-sm text-gray-500 mt-1">Most booked routes by our customers</p>
                </div>
                <a href="/search" class="text-brand-500 hover:text-brand-600 font-medium text-sm flex items-center gap-1">
                    View All <i class="fas fa-arrow-right text-xs"></i>
                </a>
            </div>
            <div x-data="popularRoutes()" x-init="init()">
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <template x-for="route in routes" :key="route.id">
                        <a :href="'/search?source=' + route.source_city_id + '&dest=' + route.destination_city_id"
                           class="flex items-center gap-3 p-4 border border-gray-100 rounded-xl card-hover group hover:border-brand-200">
                            <i class="fas fa-route text-lg" style="color:{{ $primary }};"></i>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-900 text-sm truncate" x-text="route.source_city?.name + ' → ' + route.destination_city?.name"></p>
                                <p class="text-xs text-gray-400 mt-0.5" x-text="(route.distance_km ? route.distance_km + ' km' : '') || 'Popular route'"></p>
                            </div>
                            <i class="fas fa-chevron-right text-gray-300 group-hover:text-brand-500 transition text-xs"></i>
                        </a>
                    </template>
                </div>
                <div x-show="!routes.length" class="text-center py-8 text-gray-400 text-sm">
                    <i class="fas fa-route text-3xl mb-2 block text-gray-200"></i>
                    Loading popular routes...
                </div>
            </div>
        </div>
    </section>

    {{-- ========== HOW IT WORKS ========== --}}
    <section id="how-it-works" class="max-w-7xl mx-auto px-4 py-20 lg:py-28">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <span class="inline-flex items-center gap-1.5 bg-brand-50 text-brand-600 text-xs font-semibold px-4 py-1.5 rounded-full mb-4 uppercase tracking-wider"><i class="fas fa-sync-alt text-[10px]"></i> Simple Process</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">How It Works</h2>
            <p class="text-gray-500 mt-3 text-lg">Book your bus ticket in three easy steps</p>
        </div>
        <div class="relative">
            {{-- Connecting line --}}
            <div class="hidden md:block absolute top-16 left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-brand-200 via-brand-400 to-brand-200 rounded-full"></div>
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <div class="relative bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 text-center shadow-sm hover:shadow-lg hover:border-brand-200 transition-all duration-300 group">
                    <div class="relative inline-flex mb-5">
                        <div class="w-20 h-20 bg-gradient-to-br from-brand-50 to-brand-100 rounded-2xl flex items-center justify-center group-hover:from-brand-500 group-hover:to-brand-600 group-hover:scale-110 group-hover:shadow-xl group-hover:shadow-brand-500/30 transition-all duration-300">
                            <i class="fas fa-search text-2xl text-brand-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <span class="absolute -top-2.5 -right-2.5 w-8 h-8 bg-brand-500 text-white rounded-xl text-xs font-bold flex items-center justify-center shadow-lg shadow-brand-500/30">1</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Search Buses</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Enter your departure city, destination, and travel date. Browse through available buses and compare fares instantly.</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-brand-500 font-medium flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            Start searching <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                    </div>
                </div>
                <div class="relative bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 text-center shadow-sm hover:shadow-lg hover:border-brand-200 transition-all duration-300 group md:mt-8">
                    <div class="relative inline-flex mb-5">
                        <div class="w-20 h-20 bg-gradient-to-br from-brand-50 to-brand-100 rounded-2xl flex items-center justify-center group-hover:from-brand-500 group-hover:to-brand-600 group-hover:scale-110 group-hover:shadow-xl group-hover:shadow-brand-500/30 transition-all duration-300">
                            <i class="fas fa-ticket-alt text-2xl text-brand-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <span class="absolute -top-2.5 -right-2.5 w-8 h-8 bg-brand-500 text-white rounded-xl text-xs font-bold flex items-center justify-center shadow-lg shadow-brand-500/30">2</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Select Seats</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Choose your preferred bus, pick your seats from the interactive layout, and enter passenger details.</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-brand-500 font-medium flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            Pick your seat <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                    </div>
                </div>
                <div class="relative bg-white rounded-2xl border border-gray-100 p-6 lg:p-8 text-center shadow-sm hover:shadow-lg hover:border-brand-200 transition-all duration-300 group">
                    <div class="relative inline-flex mb-5">
                        <div class="w-20 h-20 bg-gradient-to-br from-brand-50 to-brand-100 rounded-2xl flex items-center justify-center group-hover:from-brand-500 group-hover:to-brand-600 group-hover:scale-110 group-hover:shadow-xl group-hover:shadow-brand-500/30 transition-all duration-300">
                            <i class="fas fa-check-circle text-2xl text-brand-500 group-hover:text-white transition-colors"></i>
                        </div>
                        <span class="absolute -top-2.5 -right-2.5 w-8 h-8 bg-brand-500 text-white rounded-xl text-xs font-bold flex items-center justify-center shadow-lg shadow-brand-500/30">3</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Pay & Travel</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Pay securely via bKash, Nagad, Rocket, or card. Get instant confirmation via email and SMS.</p>
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        <span class="text-xs text-brand-500 font-medium flex items-center justify-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            Book now <i class="fas fa-arrow-right text-[10px]"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== WHY CHOOSE US ========== --}}
    <section id="features" class="bg-white py-20 lg:py-28 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="inline-block bg-primary-50 text-primary-600 text-xs font-semibold px-4 py-1.5 rounded-full mb-4 uppercase tracking-wider">Why Choose Us</span>
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">The Best Way to Book Bus Tickets</h2>
                <p class="text-gray-500 mt-3">We make bus travel simple, secure, and affordable.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 rounded-2xl border border-gray-100 card-hover bg-white hover:border-brand-200">
                    <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-green-600 mb-5">
                        <i class="fas fa-shield-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Secure Booking</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">SSL encrypted payment with bKash, Nagad, Rocket, and card options. Your data is safe with us.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-100 card-hover bg-white hover:border-brand-200">
                    <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-5">
                        <i class="fas fa-headset text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">24/7 Support</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Round-the-clock customer support team ready to help you with any queries or issues.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-100 card-hover bg-white hover:border-brand-200">
                    <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-purple-600 mb-5">
                        <i class="fas fa-mobile-alt text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Easy Access</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Book anytime, anywhere from your phone, tablet, or computer. User-friendly interface.</p>
                </div>
                <div class="p-6 rounded-2xl border border-gray-100 card-hover bg-white hover:border-brand-200">
                    <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 mb-5">
                        <i class="fas fa-tag text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Best Prices</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Competitive fares with no hidden charges. Best price guaranteed across all routes.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== OPERATORS / PARTNERS ========== --}}
    <section class="py-16 lg:py-20 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <span class="inline-block bg-brand-50 text-brand-600 text-xs font-semibold px-4 py-1.5 rounded-full mb-4 uppercase tracking-wider">Bus Operators</span>
            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-3">Trusted Bus Operators</h2>
            <p class="text-gray-500 text-sm mb-10">We partner with Bangladesh's leading bus companies</p>
            <div class="flex flex-wrap justify-center gap-8 lg:gap-12 items-center opacity-60">
                <div class="flex items-center gap-2 text-gray-400 text-lg font-bold bg-gray-50 px-6 py-4 rounded-2xl border border-gray-100">
                    <i class="fas fa-bus text-brand-500"></i> Green Line
                </div>
                <div class="flex items-center gap-2 text-gray-400 text-lg font-bold bg-gray-50 px-6 py-4 rounded-2xl border border-gray-100">
                    <i class="fas fa-bus text-brand-500"></i> Hanif
                </div>
                <div class="flex items-center gap-2 text-gray-400 text-lg font-bold bg-gray-50 px-6 py-4 rounded-2xl border border-gray-100">
                    <i class="fas fa-bus text-brand-500"></i> S.A. Travels
                </div>
                <div class="flex items-center gap-2 text-gray-400 text-lg font-bold bg-gray-50 px-6 py-4 rounded-2xl border border-gray-100">
                    <i class="fas fa-bus text-brand-500"></i> Shohagh
                </div>
                <div class="flex items-center gap-2 text-gray-400 text-lg font-bold bg-gray-50 px-6 py-4 rounded-2xl border border-gray-100">
                    <i class="fas fa-bus text-brand-500"></i> Eagle
                </div>
            </div>
        </div>
    </section>

    {{-- ========== APP DOWNLOAD CTA ========== --}}
    <section class="hero-gradient relative overflow-hidden py-16 lg:py-20">
        <div class="absolute inset-0">
            <div class="absolute top-10 right-10 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-10 left-10 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4">
            <div class="grid lg:grid-cols-2 gap-10 items-center">
                <div>
                    <span class="inline-block bg-white/10 text-white text-xs font-semibold px-4 py-1.5 rounded-full mb-4 uppercase tracking-wider">Mobile App</span>
                    <h2 class="text-3xl lg:text-4xl font-bold text-white leading-tight">Get the BusTicket App</h2>
                    <p class="text-primary-200 mt-3 text-lg">Download our app for a faster, easier booking experience. Book tickets on the go!</p>
                    <div class="flex flex-wrap gap-4 mt-8">
                        <a href="#" class="flex items-center gap-3 bg-black text-white px-6 py-3.5 rounded-xl hover:bg-gray-900 transition shadow-lg">
                            <i class="fab fa-google-play text-2xl"></i>
                            <div class="text-left">
                                <p class="text-[10px] text-gray-400">Get it on</p>
                                <p class="text-sm font-semibold">Google Play</p>
                            </div>
                        </a>
                        <a href="#" class="flex items-center gap-3 bg-black text-white px-6 py-3.5 rounded-xl hover:bg-gray-900 transition shadow-lg">
                            <i class="fab fa-apple text-2xl"></i>
                            <div class="text-left">
                                <p class="text-[10px] text-gray-400">Download on</p>
                                <p class="text-sm font-semibold">App Store</p>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="hidden lg:flex justify-center">
                    <div class="relative">
                        <div class="w-56 h-80 bg-white/5 rounded-[2rem] border border-white/10 p-3">
                            <div class="w-full h-full bg-white/10 rounded-[1.5rem] flex items-center justify-center">
                                <i class="fas fa-bus text-6xl text-white/20"></i>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 -right-4 bg-brand-500 text-white text-xs font-bold px-4 py-2 rounded-xl shadow-lg">
                            <i class="fas fa-star mr-1"></i> 4.8 ★
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== FAQ ========== --}}
    <section id="faq" class="max-w-3xl mx-auto px-4 py-20 lg:py-28">
        <div class="text-center mb-14">
            <span class="inline-block bg-brand-50 text-brand-600 text-xs font-semibold px-4 py-1.5 rounded-full mb-4 uppercase tracking-wider">FAQ</span>
            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">Frequently Asked Questions</h2>
            <p class="text-gray-500 mt-3">Everything you need to know about booking with BusTicket.</p>
        </div>
        <div class="space-y-3" x-data="{ active: null }">
            <template x-for="(faq, i) in faqs" :key="i">
                <div class="border border-gray-200 rounded-2xl overflow-hidden transition-all duration-200" :class="active === i ? 'shadow-md border-brand-200' : 'hover:border-gray-300'">
                    <button @click="active = active === i ? null : i" class="w-full flex items-center justify-between px-5 lg:px-6 py-4 text-left">
                        <span class="font-medium text-gray-900 text-sm lg:text-base pr-4" x-text="faq.q"></span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform duration-200 flex-shrink-0" :class="active === i ? 'rotate-180 text-brand-500' : ''"></i>
                    </button>
                    <div x-show="active === i" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="px-5 lg:px-6 pb-4 text-sm text-gray-500 leading-relaxed" x-text="faq.a"></div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ========== BOTTOM CTA ========== --}}
    <section class="bg-gradient-to-r from-brand-500 to-brand-600 py-14">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-2xl lg:text-3xl font-bold text-white mb-3">Ready to Travel?</h2>
            <p class="text-white/80 mb-8 text-lg">Book your bus ticket now and enjoy a comfortable journey across Bangladesh.</p>
            <a href="/search" class="inline-flex items-center gap-2 bg-white text-brand-600 font-bold px-8 py-3.5 rounded-xl hover:bg-gray-50 transition shadow-xl text-lg">
                <i class="fas fa-ticket-alt"></i> Book a Bus Now
            </a>
        </div>
    </section>
</div>

{{-- AI Chatbot Widget --}}
<div x-data="aiChatbot({{ json_encode([
    'enabled' => !empty($siteSettings['ai_chatbot_enabled']) && ($siteSettings['ai_chatbot_enabled'] === '1' || $siteSettings['ai_chatbot_enabled'] === 'true'),
    'name' => $siteSettings['ai_chatbot_name'] ?? 'BusBot',
    'themeColor' => $siteSettings['ai_chatbot_theme_color'] ?? '#37a000',
    'position' => $siteSettings['ai_chatbot_position'] ?? 'right',
    'welcomeMessage' => $siteSettings['ai_chatbot_welcome_message'] ?? 'Hello! How can I help you today?',
]) }})">
    <template x-if="enabled">
        <div>
            {{-- Chat Button --}}
            <button @click="toggle()" class="fixed z-50 w-14 h-14 rounded-full shadow-lg flex items-center justify-center text-white transition-all duration-300 hover:scale-110 hover:shadow-xl"
                    :class="open ? 'scale-0 opacity-0' : 'scale-100 opacity-100'"
                    :style="'background:' + themeColor + ';' + (position === 'left' ? 'bottom:24px;left:24px' : 'bottom:24px;right:24px')">
                <i class="fas fa-comment-dots text-xl"></i>
            </button>

            {{-- Chat Widget --}}
            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="fixed z-50 bottom-24 w-[360px] max-w-[calc(100vw-32px)] bg-white rounded-2xl shadow-2xl border border-gray-200 overflow-hidden"
                 :style="position === 'left' ? 'left:24px' : 'right:24px'">
                {{-- Header --}}
                <div class="px-4 py-3.5 flex items-center gap-3 text-white" :style="'background:' + themeColor">
                    <div class="w-9 h-9 bg-white/20 rounded-full flex items-center justify-center">
                        <i class="fas fa-robot text-white text-sm"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-semibold" x-text="name || 'Chatbot'"></p>
                        <p class="text-[10px] text-white/70">Online</p>
                    </div>
                    <button @click="toggle()" class="text-white/70 hover:text-white transition text-lg leading-none">&times;</button>
                </div>

                {{-- Messages --}}
                <div class="h-[380px] overflow-y-auto p-4 space-y-3" x-ref="chatbox">
                    <template x-for="(msg, i) in messages" :key="i">
                        <div>
                            {{-- Bot message --}}
                            <div x-show="msg.role === 'bot'" class="flex items-start gap-2.5 max-w-[85%]">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" :style="'background:' + themeColor">
                                    <i class="fas fa-robot text-white text-[10px]"></i>
                                </div>
                                <div>
                                    <div class="bg-gray-100 rounded-2xl rounded-tl-none px-3.5 py-2.5 text-sm text-gray-700 whitespace-pre-line leading-relaxed" x-html="msg.text"></div>
                                    <template x-if="msg.suggested && msg.suggested.length">
                                        <div class="flex flex-wrap gap-1.5 mt-2">
                                            <template x-for="(reply, ri) in msg.suggested" :key="ri">
                                                <button @click="sendMessage(reply)" class="text-xs px-3 py-1.5 rounded-full border transition"
                                                        :style="'border-color:' + themeColor + '33;color:' + themeColor"
                                                        x-text="reply"></button>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                            {{-- User message --}}
                            <div x-show="msg.role === 'user'" class="flex justify-end mb-1">
                                <div class="bg-blue-500 rounded-2xl rounded-tr-none px-3.5 py-2.5 text-sm text-white max-w-[80%] whitespace-pre-line leading-relaxed" x-text="msg.text"></div>
                            </div>
                            {{-- Typing indicator --}}
                            <div x-show="msg.role === 'typing'" class="flex items-start gap-2.5 max-w-[85%]">
                                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" :style="'background:' + themeColor">
                                    <i class="fas fa-robot text-white text-[10px]"></i>
                                </div>
                                <div class="bg-gray-100 rounded-2xl rounded-tl-none px-4 py-3">
                                    <div class="flex gap-1">
                                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                                        <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Input --}}
                <div class="border-t border-gray-200 px-4 py-3 flex items-center gap-2">
                    <input type="text" x-model="input" @keydown.enter="sendMessage()" placeholder="Type a message..."
                           class="flex-1 border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-[#37a000] focus:border-[#37a000] outline-none"
                           :disabled="loading">
                    <button @click="sendMessage()" :disabled="!input.trim() || loading"
                            class="w-10 h-10 rounded-xl flex items-center justify-center text-white transition disabled:opacity-50"
                            :style="'background:' + themeColor">
                        <i class="fas fa-paper-plane text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
<script>
function aiChatbot(opts = {}) {
    return {
        open: false,
        enabled: opts.enabled ?? false,
        name: opts.name || 'BusBot',
        themeColor: opts.themeColor || '#37a000',
        position: opts.position || 'right',
        welcomeMessage: opts.welcomeMessage || 'Hello! How can I help you today?',
        input: '',
        loading: false,
        messages: [],
        atBottom: true,

        toggle() {
            this.open = !this.open;
            if (this.open && this.messages.length === 0) {
                this.messages.push({ role: 'bot', text: this.welcomeMessage, suggested: this.getDefaultSuggestions() });
            }
            if (this.open) {
                this.$nextTick(() => this.scrollDown());
            }
        },

        getDefaultSuggestions() {
            return ['I want to book a ticket', 'Show me available routes', 'Check a suspicious transaction'];
        },

        async sendMessage(msg) {
            const text = msg || this.input;
            if (!text.trim() || this.loading) return;
            this.input = '';
            this.messages.push({ role: 'user', text: text.trim() });
            this.messages.push({ role: 'typing' });
            this.loading = true;
            this.scrollDown();

            const d = await apiFetch('/chatbot/message', {
                method: 'POST',
                body: JSON.stringify({ message: text.trim() }),
            });

            this.messages.pop();
            this.loading = false;

            if (d?.success && d.data) {
                this.messages.push({
                    role: 'bot',
                    text: d.data.message,
                    suggested: d.data.suggested_replies || [],
                });
            } else {
                this.messages.push({
                    role: 'bot',
                    text: 'Sorry, I had trouble processing that. Please try again.',
                    suggested: this.getDefaultSuggestions(),
                });
            }
            this.scrollDown();
        },

        scrollDown() {
            this.$nextTick(() => {
                const box = this.$refs.chatbox;
                if (box) box.scrollTop = box.scrollHeight;
            });
        },
    };
}

function homeSearch() {
    return {
        sourceSearch: '', destSearch: '', sourceId: null, destId: null,
        travelDate: new Date().toISOString().split('T')[0],
        sourceResults: [], destResults: [], searching: false, error: '',
        allCities: [],
        async init() {
            const d = await apiFetch('/cities') || { data: [] };
            this.allCities = d.data || [];
        },
        searchCities(type) {
            const search = type === 'source' ? this.sourceSearch : this.destSearch;
            if (search.length < 1) { this[type + 'Results'] = []; return; }
            const q = search.toLowerCase();
            this[type + 'Results'] = this.allCities.filter(c => c.name.toLowerCase().includes(q)).slice(0, 10);
        },
        selectSource(c) { this.sourceId = c.id; this.sourceSearch = c.name; this.sourceResults = []; },
        selectDest(c) { this.destId = c.id; this.destSearch = c.name; this.destResults = []; },
        swapCities() {
            const tmpId = this.sourceId, tmpSearch = this.sourceSearch;
            this.sourceId = this.destId; this.sourceSearch = this.destSearch;
            this.destId = tmpId; this.destSearch = tmpSearch;
        },
        async searchTrips() {
            if (!this.sourceId || !this.destId) return;
            this.error = '';
            this.searching = true;
            const date = this.travelDate || new Date().toISOString().slice(0, 10);
            const d = await apiFetch('/trips/search?source_city_id=' + this.sourceId + '&destination_city_id=' + this.destId + '&date=' + date);
            this.searching = false;
            if (d && d.data && d.data.length > 0) {
                window.location.href = '/search?source=' + this.sourceId + '&dest=' + this.destId + '&date=' + date;
            } else {
                this.error = 'No buses found for this route on the selected date. Try a different date or route.';
            }
        }
    };
}

function popularRoutes() {
    return {
        routes: [],
        async init() {
            const d = await apiFetch('/routes?per_page=6') || { data: [] };
            this.routes = d.data || [];
        }
    };
}
</script>
@endpush
@endsection
