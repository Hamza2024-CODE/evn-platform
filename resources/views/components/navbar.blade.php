<!-- Floating WorldSkills Style Glassmorphism Top Navigation Header -->
<header x-data="{ 
            scrolled: false, 
            mobileMenuOpen: false,
            init() {
                window.addEventListener('scroll', () => {
                    this.scrolled = window.scrollY > 20;
                });
            }
        }" 
        class="sticky top-0 z-40 transition-all duration-300 py-2 sm:py-3 px-3 sm:px-6 print:hidden">

    <!-- Floating Glassmorphism Navbar Outer Pill Container -->
    <div class="max-w-7xl mx-auto rounded-full bg-white/90 dark:bg-[#031424]/90 backdrop-blur-xl border border-slate-200/80 dark:border-white/15 shadow-xl shadow-slate-900/10 px-3 sm:px-6 py-2 sm:py-2.5 flex items-center justify-between gap-2 sm:gap-4 transition-all duration-300"
         :class="scrolled ? 'shadow-2xl bg-white/98 dark:bg-[#031424]/98 py-2 border-slate-300/80 dark:border-white/20' : ''">

        <!-- Logo & Official Branding Header Area (RTL Right) -->
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group focus:outline-none">
                <!-- Dual Brand Logos Container matching WorldSkills & Algeria Ministry Artwork -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Algeria Ministry Logo Coat of Arms -->
                    <div class="h-9 sm:h-11 w-auto flex items-center justify-center p-0.5 bg-white dark:bg-white/10 rounded-xl border border-slate-100 dark:border-white/10 shadow-xs">
                        <img src="{{ asset('images/republic_logo.png') }}" 
                             alt="الجمهورية الجزائرية الديمقراطية الشعبية - وزارة التكوين والتعليم المهنيين" 
                             class="h-8 sm:h-9 w-auto object-contain"
                             onerror="this.onerror=null; this.src='{{ asset('ministry-logo-trimmed.png') }}';">
                    </div>

                    <!-- Divider Line -->
                    <div class="h-6 w-px bg-slate-200 dark:bg-white/20 hidden sm:block"></div>

                    <!-- African Union / WorldSkills Africa Forum Emblem -->
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/au_logo.png') }}" 
                             alt="African Union / Africa Skills Policy Forum Logo" 
                             class="h-8 sm:h-10 w-auto object-contain"
                             onerror="this.onerror=null; this.src='{{ asset('africa-logo-trimmed.png') }}';">
                        <div class="hidden lg:flex flex-col text-start whitespace-nowrap">
                            <span class="text-xs font-black text-[#052D48] dark:text-white leading-none tracking-tight">
                                {{ polyTrans("منتدى السياسات 2026", "Forum des Politiques", "Policy Forum 2026") }}
                            </span>
                            <span class="text-[10px] font-bold text-[#24BDC3] leading-tight">
                                Africa Skills Forum
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- Desktop Navigation Links (Center) -->
        <nav class="hidden xl:flex items-center gap-1.5 2xl:gap-3 shrink">
            <!-- Active Home Link styled as a solid rounded dark pill -->
            <a href="{{ route('home') }}" 
               class="px-4 py-1.5 rounded-full text-xs transition-all duration-200 whitespace-nowrap {{ request()->routeIs('home') ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#02101b] font-black shadow-xs' : 'text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 font-bold' }}">
                <span>{{ __('messages.home') }}</span>
            </a>

            <a href="{{ route('guide') }}" 
               class="px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap {{ request()->routeIs('guide') ? 'bg-slate-100 dark:bg-white/10 text-[#24BDC3]' : '' }}">
                <span>{{ polyTrans("عن المنتدى", "À propos", "About") }}</span>
            </a>

            <a href="{{ route('skills') }}" 
               class="px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap {{ request()->routeIs('skills') ? 'bg-slate-100 dark:bg-white/10 text-[#24BDC3]' : '' }}">
                <span>{{ polyTrans("التخصصات والمهن", "Métiers & Compétences", "Skills & Trades") }}</span>
            </a>

            <!-- Media & Broadcast Dropdown Menu -->
            <div class="relative shrink-0" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false" 
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap cursor-pointer">
                    <span>{{ polyTrans("الإعلام والمحتوى", "Médias & Contenu", "Media & Content") }}</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 dark:text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-[#24BDC3]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <div x-show="open" 
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                     x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                     class="absolute top-full right-0 mt-2 w-56 rounded-2xl bg-white dark:bg-[#052D48] shadow-2xl border border-slate-100 dark:border-[#24BDC3]/30 py-2 z-50 text-start"
                     x-cloak>
                    <a href="{{ route('news') }}" class="block px-4 py-2.5 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] hover:text-[#24BDC3] transition">
                        {{ __('messages.news') }}
                    </a>
                    <a href="{{ route('events') }}" class="block px-4 py-2.5 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] hover:text-[#24BDC3] transition">
                        {{ polyTrans("اللقاءات والجلسات والندوات", "Sessions & Conférences", "Sessions & Encounters") }}
                    </a>
                    <a href="{{ route('gallery') }}" class="block px-4 py-2.5 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] hover:text-[#24BDC3] transition">
                        {{ polyTrans("معرض الصور والتغطيات", "Galerie Photos", "Photo Gallery") }}
                    </a>
                    <a href="{{ route('videos') }}" class="block px-4 py-2.5 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] hover:text-[#24BDC3] transition">
                        {{ polyTrans("مركز الفيديو والتسجيلات", "Vidéos & Replays", "Videos & Highlights") }}
                    </a>
                    <a href="{{ route('live-tv') }}" target="_blank" class="block px-4 py-2.5 text-xs font-black text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 border-t border-slate-100 dark:border-[#094064] mt-1 pt-2 flex items-center justify-between">
                        <span>{{ polyTrans("شاشة البث المباشر (Live TV)", "Direct TV (Écrans)", "Live TV Broadcast") }}</span>
                        <span class="w-2 h-2 rounded-full bg-rose-600 animate-ping"></span>
                    </a>
                </div>
            </div>

            @if(platform()->get('show_partners_section', true))
                <a href="{{ route('partners') }}" 
                   class="px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap {{ request()->routeIs('partners') ? 'bg-slate-100 dark:bg-white/10 text-[#24BDC3]' : '' }}">
                    <span>{{ __('messages.partners') }}</span>
                </a>
            @endif

            <a href="{{ route('faq') }}" 
               class="px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap {{ request()->routeIs('faq') ? 'bg-slate-100 dark:bg-white/10 text-[#24BDC3]' : '' }}">
                <span>{{ __('messages.faq') }}</span>
            </a>

            <a href="{{ route('contact') }}" 
               class="px-3 py-1.5 rounded-full text-xs font-bold text-[#052D48] dark:text-slate-200 hover:text-[#24BDC3] dark:hover:text-[#24BDC3] hover:bg-slate-100 dark:hover:bg-white/10 transition whitespace-nowrap {{ request()->routeIs('contact') ? 'bg-slate-100 dark:bg-white/10 text-[#24BDC3]' : '' }}">
                <span>{{ __('messages.contact') }}</span>
            </a>
        </nav>

        <!-- Utility Controls & User Actions Area (Left Side in RTL) -->
        <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
            
            <!-- Global Search Button -->
            <a href="{{ route('search') }}" 
               class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 flex items-center justify-center text-slate-700 dark:text-[#24BDC3] border border-slate-200/60 dark:border-white/10 transition shrink-0 shadow-xs" 
               title="البحث العالمي">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </a>

            <!-- Dark / Light Theme Mode Toggle Switch Button -->
            <button @click="$store.theme.toggle()" 
                    type="button" 
                    class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 flex items-center justify-center text-slate-700 dark:text-[#24BDC3] border border-slate-200/60 dark:border-white/10 transition shrink-0 shadow-xs cursor-pointer"
                    :title="$store.theme.isDark ? 'Switch to Light Mode' : 'Switch to Dark Mode'"
                    aria-label="Toggle Theme Mode">
                <svg x-show="$store.theme.isDark" class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg x-show="!$store.theme.isDark" class="w-4 h-4 text-[#052D48]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>

            <!-- Multi-lingual Language Switcher Component (AR / FR / EN / PT) -->
            <div class="shrink-0">
                <x-language-switcher />
            </div>

            <!-- Authenticated Dashboard vs Guest Buttons -->
            @auth
                @php
                    $user = auth()->user();
                    $dashboardRoute = match (true) {
                        $user->hasRole(\App\Enums\RoleEnum::SUPER_ADMIN->value) => route('admin.dashboard'),
                        $user->hasRole(\App\Enums\RoleEnum::MEDIA_MANAGER->value) => route('admin.media.dashboard'),
                        $user->hasRole(\App\Enums\RoleEnum::COUNTRY_ADMIN->value) => route('country.dashboard'),
                        $user->hasRole(\App\Enums\RoleEnum::AFRICAN_UNION_OBSERVER->value) => route('au.dashboard'),
                        default => route('home'),
                    };
                @endphp
                @if($dashboardRoute !== route('home'))
                    <a href="{{ $dashboardRoute }}" class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 font-extrabold text-xs transition whitespace-nowrap shadow-xs">
                        {{ __('messages.dashboard') }}
                    </a>
                @endif
            @else
                <!-- Login Pill Button matching WorldSkills artwork -->
                <a href="{{ route('login') }}" 
                   data-navigate-ignore 
                   class="hidden md:inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-1.5 sm:py-2 rounded-full border border-slate-300 dark:border-white/20 bg-white dark:bg-[#052D48] hover:bg-slate-50 dark:hover:bg-[#083b5e] text-[#052D48] dark:text-white font-extrabold text-xs transition whitespace-nowrap shadow-xs">
                    <svg class="w-3.5 h-3.5 text-[#052D48] dark:text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span>{{ __('messages.login') }}</span>
                </a>

                <!-- Official Registration Dropdown Button matching WorldSkills Teal Pill artwork -->
                <div class="relative shrink-0 hidden md:block" x-data="{ regOpen: false }">
                    <button @click="regOpen = !regOpen" 
                            @click.outside="regOpen = false" 
                            type="button" 
                            class="px-4 sm:px-5 py-2 sm:py-2 rounded-full bg-[#24BDC3] hover:bg-[#1fa3a8] text-white font-black text-xs shadow-md shadow-[#24BDC3]/20 transition-all flex items-center gap-1.5 whitespace-nowrap cursor-pointer">
                        <span>{{ polyTrans("التسجيل والاعتماد الرسمي", "Inscription & Accréditation", "Registration & Accreditation") }}</span>
                        <svg class="w-3.5 h-3.5 text-white/80 transition-transform duration-200" :class="regOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="regOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                         x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                         class="absolute top-full right-0 mt-2 w-80 rounded-2xl bg-white dark:bg-[#052D48] shadow-2xl border border-slate-100 dark:border-[#24BDC3]/30 py-2 z-50 text-start"
                         x-cloak>
                        <a href="{{ route('registration') }}" data-navigate-ignore class="block px-4 py-3 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] hover:text-[#24BDC3] border-b border-slate-100 dark:border-white/10 transition">
                            <div class="font-extrabold text-slate-900 dark:text-white flex items-center gap-2 justify-start">
                                <svg class="w-4 h-4 text-[#24BDC3] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>{{ polyTrans("1. تسجيل المشاركين والخبراء والمحاضرين", "1. Inscription Participants & Experts", "1. Participants & Experts Registration") }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-400 font-medium mt-1">
                                {{ polyTrans("طلب الاعتماد الفردي والمشاركة في جلسات وفعاليات المنتدى", "Demande d'accréditation individuelle et participation", "Individual accreditation request & session participation") }}
                            </div>
                        </a>
                        <a href="{{ route('official.registration') }}" data-navigate-ignore class="block px-4 py-3 text-xs font-bold text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-[#083b5e] transition">
                            <div class="font-extrabold text-[#052D48] dark:text-[#24BDC3] flex items-center gap-2 justify-start">
                                <svg class="w-4 h-4 text-[#052D48] dark:text-[#24BDC3] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5 5 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5 5 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>
                                </svg>
                                <span>{{ polyTrans("2. اعتماد الوفود الرسمية والهيئات (رئيس الوفد)", "2. Accréditation Délégations Officielles", "2. Official Delegations Accreditation") }}</span>
                            </div>
                            <div class="text-[10px] text-slate-400 dark:text-slate-400 font-medium mt-1">
                                {{ polyTrans("منظومة تسجيل وتسيير الوفود الوطنية للدول الأعضاء", "Portail d'inscription des délégations nationales", "National delegation portal for member states") }}
                            </div>
                        </a>
                    </div>
                </div>
            @endauth

            <!-- Mobile Drawer Menu Trigger Button -->
            <button @click="mobileMenuOpen = !mobileMenuOpen" 
                    type="button" 
                    class="xl:hidden w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-100 dark:bg-white/10 flex items-center justify-center text-[#052D48] dark:text-white hover:bg-slate-200 transition shrink-0 cursor-pointer"
                    aria-label="Open Navigation Menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

    </div>

    <!-- Responsive Mobile Drawer Navigation Menu -->
    <template x-teleport="body">
        <div x-show="mobileMenuOpen" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex justify-end xl:hidden">
            
            <div @click.outside="mobileMenuOpen = false" 
                 class="w-full max-w-xs sm:max-w-sm bg-white dark:bg-[#031424] h-full shadow-2xl p-5 flex flex-col justify-between overflow-y-auto">
                
                <div>
                    <!-- Drawer Header -->
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4 mb-4">
                        <div class="flex items-center gap-2">
                            <img src="{{ asset('images/au_logo.png') }}" class="h-8 w-auto object-contain" alt="Logo">
                            <span class="text-xs font-black text-[#052D48] dark:text-white">Africa Skills Forum</span>
                        </div>
                        <button @click="mobileMenuOpen = false" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-white/10 flex items-center justify-center text-slate-500 dark:text-slate-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Mobile Navigation Links -->
                    <nav class="space-y-1">
                        <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('home') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>{{ __('messages.home') }}</span>
                        </a>

                        <a href="{{ route('guide') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('guide') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span>{{ polyTrans("عن المنتدى", "À propos", "About") }}</span>
                        </a>

                        <a href="{{ route('skills') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('skills') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>{{ polyTrans("دليل التخصصات والمهن", "Guide des Métiers", "Skills Guide") }}</span>
                        </a>

                        <a href="{{ route('events') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('events') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ polyTrans("اللقاءات والجلسات والندوات", "Sessions & Conférences", "Sessions & Encounters") }}</span>
                        </a>

                        <a href="{{ route('news') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('news') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            <span>{{ __('messages.news') }}</span>
                        </a>

                        <a href="{{ route('gallery') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('gallery') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ polyTrans("معرض الصور والتغطيات", "Galerie Photos", "Photo Gallery") }}</span>
                        </a>

                        <a href="{{ route('videos') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('videos') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span>{{ polyTrans("مركز الفيديو والتسجيلات", "Vidéos & Replays", "Videos & Highlights") }}</span>
                        </a>

                        @if(platform()->get('show_partners_section', true))
                            <a href="{{ route('partners') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('partners') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                                <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>{{ __('messages.partners') }}</span>
                            </a>
                        @endif

                        <a href="{{ route('faq') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('faq') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ __('messages.faq') }}</span>
                        </a>

                        <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-black {{ request()->routeIs('contact') ? 'bg-[#052D48] text-white shadow-md' : 'text-[#052D48] dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5' }} transition">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ __('messages.contact') }}</span>
                        </a>

                        <a href="{{ route('live-tv') }}" target="_blank" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-black text-rose-600 bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900 transition mt-2">
                            <div class="flex items-center gap-3">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <span>{{ polyTrans("شاشة البث المباشر (Live TV)", "Direct TV (Écrans)", "Live TV Broadcast") }}</span>
                            </div>
                            <span class="w-2 h-2 rounded-full bg-rose-600 animate-ping"></span>
                        </a>
                    </nav>
                </div>

                <!-- Bottom Quick Action Buttons -->
                <div class="pt-5 border-t border-slate-100 dark:border-white/10 space-y-2 mt-4">
                    @guest
                        <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="w-full py-2.5 rounded-full border-2 border-[#052D48] dark:border-white text-center font-black text-xs text-[#052D48] dark:text-white hover:bg-slate-50 dark:hover:bg-white/10 transition flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                            <span>{{ __('messages.login') }}</span>
                        </a>
                        <a href="{{ route('official.registration') }}" @click="mobileMenuOpen = false" class="w-full py-2.5 rounded-full bg-[#24BDC3] hover:bg-[#1fa3a8] text-white text-center font-black text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>{{ __('messages.register') }}</span>
                        </a>
                    @endguest
                </div>

            </div>
        </div>
    </template>
</header>
