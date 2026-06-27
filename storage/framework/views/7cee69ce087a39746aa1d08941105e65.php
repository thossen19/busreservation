<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', ($siteSettings['site_name'] ?? 'BusTicket') . ' - Book Bus Tickets Online'); ?></title>
    <?php if($favicon): ?><link rel="icon" href="<?php echo e($favicon); ?>"><?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa', 500: '#3b82f6', 600: '<?php echo e($primary); ?>', 700: '<?php echo e($primary); ?>', 800: '<?php echo e($primary); ?>', 900: '<?php echo e($primary); ?>' },
                        brand: { 50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c', 500: '<?php echo e($brand); ?>', 600: '<?php echo e($brand); ?>', 700: '<?php echo e($brand); ?>' },
                    }
                }
            }
        }
    </script>
    <style>
        :root { --primary: <?php echo e($primary); ?>; --brand: <?php echo e($brand); ?>; --secondary: <?php echo e($secondary); ?>; --header-bg: <?php echo e($headerBg); ?>; --header-text: <?php echo e($headerTextColor); ?>; --navbar-link: <?php echo e($navbarLinkColor); ?>; --search-bg: <?php echo e($searchBg); ?>; --search-text: <?php echo e($searchTextColor); ?>; --btn-bg: <?php echo e($buttonBg); ?>; --btn-text: <?php echo e($buttonTextColor); ?>; --btn-hover: <?php echo e($buttonHoverBg); ?>; --card-bg: <?php echo e($cardBg); ?>; --card-border: <?php echo e($cardBorderColor); ?>; --section-heading: <?php echo e($sectionHeadingColor); ?>; --link: <?php echo e($linkColor); ?>; --link-hover: <?php echo e($linkHoverColor); ?>; --footer-bg: <?php echo e($footerBg); ?>; --footer-text: <?php echo e($footerTextColor); ?>; --footer-heading: <?php echo e($footerHeadingColor); ?>; --footer-link: <?php echo e($footerLinkColor); ?>; }
        [x-cloak] { display: none !important; }
        .hero-gradient { background: linear-gradient(135deg, <?php echo e($primary); ?> 0%, <?php echo e($primary); ?>88 50%, <?php echo e($primary); ?>44 100%); }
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
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-50 font-sans antialiased" x-data="{ mobileMenu: false, scrolled: false, loggedIn: false }" x-init="loggedIn = !!localStorage.getItem('token')" @scroll.window="scrolled = window.scrollY > 20">

    
    <div class="hidden lg:block" style="background:<?php echo e($primary); ?>dd;">
        <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-9 text-xs text-white">
            <div class="flex items-center gap-5">
                <span><i class="fas fa-phone-alt mr-1.5" style="color:<?php echo e($brand); ?>"></i> <?php echo e($siteSettings['contact_phone'] ?? '+880 1700-000000'); ?></span>
                <span><i class="fas fa-envelope mr-1.5" style="color:<?php echo e($brand); ?>"></i> <?php echo e($siteSettings['contact_email'] ?? 'support@busticket.com'); ?></span>
            </div>
            <div class="flex items-center gap-4">
                <span><i class="far fa-clock mr-1.5"></i> 24/7 Support</span>
                <a x-show="!loggedIn" href="/login" style="color:inherit;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='inherit'"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                <a x-show="loggedIn" href="/my-account" style="color:inherit;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='inherit'"><i class="fas fa-user mr-1"></i> My Account</a>
            </div>
        </div>
    </div>

    
    <nav class="border-b transition-all duration-300 sticky top-0 z-50" :class="scrolled ? 'shadow-lg' : 'border-transparent'" style="background:<?php echo e($headerBg); ?>;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="/" class="flex items-center gap-2.5 group">
                    <?php if($logo): ?>
                    <img src="<?php echo e($logo); ?>" alt="<?php echo e($siteName); ?>" class="h-10 lg:h-12 object-contain">
                    <?php else: ?>
                    <div class="w-10 h-10 lg:w-12 lg:h-12 rounded-xl flex items-center justify-center text-white shadow-md group-hover:shadow-lg transition-all group-hover:scale-105" style="background:<?php echo e($primary); ?>;">
                        <i class="fas fa-bus text-lg lg:text-xl"></i>
                    </div>
                    <?php endif; ?>
                    <span class="text-xl lg:text-2xl font-bold" style="color:<?php echo e($headerTextColor); ?>;"><?php echo e($siteName); ?></span>
                </a>

                <div class="hidden lg:flex items-center gap-8">
                    <?php if(!empty($headerMenus)): ?>
                        <?php $__currentLoopData = $headerMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['url'] ?? '#'); ?>" class="hover:opacity-80 transition font-medium" style="color:<?php echo e($navbarLinkColor); ?>;"><?php echo e($item['label'] ?? ''); ?></a>
                            <?php if(!empty($item['children'])): ?>
                                <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e($child['url'] ?? '#'); ?>" class="hover:opacity-80 transition font-medium text-xs" style="color:<?php echo e($navbarLinkColor); ?>88;"><?php echo e($child['label'] ?? ''); ?></a>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <a href="/" class="font-medium border-b-2 pb-1" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($brand); ?>;">Home</a>
                    <a href="#how-it-works" class="hover:opacity-80 transition font-medium" style="color:<?php echo e($navbarLinkColor); ?>;">How It Works</a>
                    <a href="#routes" class="hover:opacity-80 transition font-medium" style="color:<?php echo e($navbarLinkColor); ?>;">Popular Routes</a>
                    <a href="#features" class="hover:opacity-80 transition font-medium" style="color:<?php echo e($navbarLinkColor); ?>;">Why Us</a>
                    <a href="#faq" class="hover:opacity-80 transition font-medium" style="color:<?php echo e($navbarLinkColor); ?>;">FAQ</a>
                    <?php endif; ?>
                </div>

                <div class="hidden lg:flex items-center gap-3">
                    <a href="/search" class="px-5 py-2.5 rounded-xl font-medium transition shadow-md hover:shadow-lg flex items-center gap-2" style="background:<?php echo e($buttonBg); ?>;color:<?php echo e($buttonTextColor); ?>;">
                        <i class="fas fa-ticket-alt"></i> Book Now
                    </a>
                </div>

                <button @click="mobileMenu = !mobileMenu" class="lg:hidden w-10 h-10 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-600">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        
        <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="lg:hidden border-t px-4 py-5 space-y-3" @click.outside="mobileMenu = false" style="background:<?php echo e($headerBg); ?>;">
            <?php if(!empty($headerMenus)): ?>
                <?php $__currentLoopData = $headerMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($item['url'] ?? '#'); ?>" class="block py-2.5 font-medium border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-link mr-2 w-5"></i><?php echo e($item['label'] ?? ''); ?></a>
                    <?php if(!empty($item['children'])): ?>
                        <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($child['url'] ?? '#'); ?>" class="block py-2 pl-8 text-xs border-b" style="color:<?php echo e($navbarLinkColor); ?>88;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-angle-right mr-2 w-3"></i><?php echo e($child['label'] ?? ''); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php else: ?>
            <a href="/" class="block py-2.5 font-medium border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-home mr-2 w-5"></i>Home</a>
            <a href="#how-it-works" class="block py-2.5 border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-info-circle mr-2 w-5"></i>How It Works</a>
            <a href="#routes" class="block py-2.5 border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-route mr-2 w-5"></i>Popular Routes</a>
            <a href="#features" class="block py-2.5 border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-star mr-2 w-5"></i>Why Us</a>
            <a href="#faq" class="block py-2.5 border-b" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-question-circle mr-2 w-5"></i>FAQ</a>
            <?php endif; ?>
            <div class="pt-3 flex gap-3">
                <template x-if="!loggedIn">
                    <a href="/login" class="flex-1 text-center border py-2.5 rounded-xl font-medium hover:bg-gray-50 transition" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                </template>
                <template x-if="loggedIn">
                    <a href="/my-account" class="flex-1 text-center border py-2.5 rounded-xl font-medium hover:bg-gray-50 transition" style="color:<?php echo e($navbarLinkColor); ?>;border-color:<?php echo e($cardBorderColor); ?>;"><i class="fas fa-user-circle mr-1"></i> My Account</a>
                </template>
                <a href="/search" class="flex-1 text-center py-2.5 rounded-xl font-medium" style="background:<?php echo e($buttonBg); ?>;color:<?php echo e($buttonTextColor); ?>;"><i class="fas fa-ticket-alt mr-1"></i> Book Now</a>
            </div>
        </div>
    </nav>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer style="background:<?php echo e($footerBg); ?>;">
        
        <div class="border-b" style="border-color:<?php echo e($footerBg); ?>88;">
            <div class="max-w-7xl mx-auto px-4 py-10 lg:py-12">
                <div class="grid lg:grid-cols-2 gap-8 items-center">
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold" style="color:<?php echo e($footerHeadingColor); ?>;">Stay Updated</h3>
                        <p class="mt-1 text-sm" style="color:<?php echo e($footerTextColor); ?>88;">Get the latest offers, discounts and travel updates.</p>
                    </div>
                    <div class="flex gap-3">
                        <input type="email" placeholder="Enter your email" class="flex-1 px-4 py-3 rounded-xl text-gray-900 text-sm focus:ring-2 outline-none" style="focus:ring:<?php echo e($brand); ?>;">
                        <button class="px-6 py-3 rounded-xl font-medium transition whitespace-nowrap text-sm" style="background:<?php echo e($buttonBg); ?>;color:<?php echo e($buttonTextColor); ?>;">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 py-12 lg:py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div>
                    <div class="flex items-center gap-2.5 mb-5">
                        <?php if($logo): ?>
                        <img src="<?php echo e($logo); ?>" alt="<?php echo e($siteName); ?>" class="h-10 object-contain">
                        <?php else: ?>
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:<?php echo e($footerBg); ?>88;">
                            <i class="fas fa-bus" style="color:<?php echo e($footerTextColor); ?>;"></i>
                        </div>
                        <?php endif; ?>
                        <span class="text-xl font-bold" style="color:<?php echo e($footerHeadingColor); ?>;"><?php echo e($siteName); ?></span>
                    </div>
                    <p class="text-sm leading-relaxed" style="color:<?php echo e($footerTextColor); ?>88;">Bangladesh's trusted platform for booking bus tickets online. Safe, secure, and convenient travel across the country.</p>
                    <div class="flex gap-3 mt-5">
                        <?php $socialBg = $footerBg . '88'; ?>
                        <a href="<?php echo e($siteSettings['facebook_url'] ?? '#'); ?>" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:<?php echo e($socialBg); ?>;" onmouseover="this.style.background='<?php echo e($brand); ?>'" onmouseout="this.style.background='<?php echo e($socialBg); ?>'"><i class="fab fa-facebook-f text-sm" style="color:<?php echo e($footerTextColor); ?>;"></i></a>
                        <a href="<?php echo e($siteSettings['twitter_url'] ?? '#'); ?>" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:<?php echo e($socialBg); ?>;" onmouseover="this.style.background='<?php echo e($brand); ?>'" onmouseout="this.style.background='<?php echo e($socialBg); ?>'"><i class="fab fa-twitter text-sm" style="color:<?php echo e($footerTextColor); ?>;"></i></a>
                        <a href="<?php echo e($siteSettings['instagram_url'] ?? '#'); ?>" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:<?php echo e($socialBg); ?>;" onmouseover="this.style.background='<?php echo e($brand); ?>'" onmouseout="this.style.background='<?php echo e($socialBg); ?>'"><i class="fab fa-instagram text-sm" style="color:<?php echo e($footerTextColor); ?>;"></i></a>
                        <a href="<?php echo e($siteSettings['youtube_url'] ?? '#'); ?>" class="w-9 h-9 rounded-lg flex items-center justify-center transition" style="background:<?php echo e($socialBg); ?>;" onmouseover="this.style.background='<?php echo e($brand); ?>'" onmouseout="this.style.background='<?php echo e($socialBg); ?>'"><i class="fab fa-youtube text-sm" style="color:<?php echo e($footerTextColor); ?>;"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:<?php echo e($footerHeadingColor); ?>;">Quick Links</h4>
                    <ul class="space-y-3 text-sm" style="color:<?php echo e($footerLinkColor); ?>;">
                        <?php if(!empty($footerMenus)): ?>
                            <?php $__currentLoopData = $footerMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($item['url'] ?? '#'); ?>" class="transition flex items-center gap-2" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><i class="fas fa-chevron-right text-[10px]" style="color:<?php echo e($brand); ?>;"></i><?php echo e($item['label'] ?? ''); ?></a></li>
                                <?php if(!empty($item['children'])): ?>
                                    <?php $__currentLoopData = $item['children']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $child): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="ml-4"><a href="<?php echo e($child['url'] ?? '#'); ?>" class="transition flex items-center gap-2 text-xs" style="color:<?php echo e($footerLinkColor); ?>88;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>88'"><i class="fas fa-angle-right text-[8px]" style="color:<?php echo e($brand); ?>;"></i><?php echo e($child['label'] ?? ''); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                        <li><a href="/" class="transition flex items-center gap-2" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><i class="fas fa-chevron-right text-[10px]" style="color:<?php echo e($brand); ?>;"></i>Home</a></li>
                        <li><a href="#routes" class="transition flex items-center gap-2" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><i class="fas fa-chevron-right text-[10px]" style="color:<?php echo e($brand); ?>;"></i>Popular Routes</a></li>
                        <li><a href="#how-it-works" class="transition flex items-center gap-2" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><i class="fas fa-chevron-right text-[10px]" style="color:<?php echo e($brand); ?>;"></i>How It Works</a></li>
                        <li><a href="/search" class="transition flex items-center gap-2" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><i class="fas fa-chevron-right text-[10px]" style="color:<?php echo e($brand); ?>;"></i>Search Buses</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:<?php echo e($footerHeadingColor); ?>;">Support</h4>
                    <ul class="space-y-3 text-sm" style="color:<?php echo e($footerLinkColor); ?>;">
                        <li class="flex items-center gap-3"><i class="fas fa-phone w-4" style="color:<?php echo e($brand); ?>;"></i><?php echo e($siteSettings['contact_phone'] ?? '+880 1700-000000'); ?></li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope w-4" style="color:<?php echo e($brand); ?>;"></i><?php echo e($siteSettings['contact_email'] ?? 'support@busticket.com'); ?></li>
                        <li class="flex items-center gap-3"><i class="fas fa-clock w-4" style="color:<?php echo e($brand); ?>;"></i>24/7 Customer Support</li>
                        <li class="flex items-center gap-3"><i class="fas fa-map-marker-alt w-4" style="color:<?php echo e($brand); ?>;"></i><?php echo e($siteSettings['address'] ?? 'Dhaka, Bangladesh'); ?></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-5 uppercase tracking-wider text-sm" style="color:<?php echo e($footerHeadingColor); ?>;">Payment Methods</h4>
                    <div class="flex flex-wrap gap-3 mb-5">
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:<?php echo e($footerBg); ?>;">bKash</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:<?php echo e($footerBg); ?>;">Nagad</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:<?php echo e($footerBg); ?>;">Rocket</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:<?php echo e($footerBg); ?>;">Visa</div>
                        <div class="w-14 h-9 bg-white rounded-lg flex items-center justify-center text-sm font-bold" style="color:<?php echo e($footerBg); ?>;">MC</div>
                    </div>
                    <div class="flex items-center gap-2 text-xs" style="color:<?php echo e($footerLinkColor); ?>;">
                        <i class="fas fa-shield-alt" style="color:<?php echo e($brand); ?>;"></i>
                        <span>SSL Secured Payment</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t" style="border-color:<?php echo e($footerBg); ?>88;">
            <div class="max-w-7xl mx-auto px-4 py-6 flex flex-col md:flex-row items-center justify-between gap-3 text-sm" style="color:<?php echo e($footerLinkColor); ?>;">
                <p><?php echo e($siteSettings['footer_text'] ?? '&copy; ' . date('Y') . ' ' . $siteName . '. All rights reserved.'); ?></p>
                <div class="flex items-center gap-5">
                    <?php if(!empty($footerMenus)): ?>
                        <?php $__currentLoopData = $footerMenus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['url'] ?? '#'); ?>" class="transition text-xs" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'"><?php echo e($item['label'] ?? ''); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <a href="#" class="transition text-xs" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'">Privacy Policy</a>
                    <a href="#" class="transition text-xs" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'">Terms of Service</a>
                    <a href="#" class="transition text-xs" style="color:<?php echo e($footerLinkColor); ?>;" onmouseover="this.style.color='<?php echo e($brand); ?>'" onmouseout="this.style.color='<?php echo e($footerLinkColor); ?>'">Refund Policy</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <?php if(session('api_token')): ?>
    <script>localStorage.setItem('token', '<?php echo e(session('api_token')); ?>'); localStorage.setItem('user', JSON.stringify(<?php echo Auth::user() ? Auth::user()->toJson() : '{}'; ?>));</script>
    <?php endif; ?>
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
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\Lupu\Desktop\laravel\busticketreserve\resources\views/layouts/public.blade.php ENDPATH**/ ?>