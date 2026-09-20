@props(['user' => null, 'activeEvent' => null])

@php
    $user = $user ?? auth()->user();
    $locale = app()->getLocale();
    $unreadBellCount = auth()->check() ? \App\Models\UserNotification::where('user_id', auth()->id())
        ->whereIn('status', ['PENDING', 'DELIVERED'])
        ->count() : 0;
@endphp

<header x-data="{ dropdownOpen: false }"
        class="sticky top-0 z-40 w-full h-16 bg-white/95 dark:bg-[#031424]/95 backdrop-blur-md border-b border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xs transition-colors duration-200 flex items-center justify-between px-4 sm:px-6">

    {{-- START SIDE: BRAND & OFFICIAL DUAL EMBLEMS --}}
    <div class="flex items-center gap-3 sm:gap-4 min-w-0">
        {{-- Mobile Sidebar Menu Toggle Button --}}
        <button @click="mobileNavOpen = !mobileNavOpen"
                type="button"
                class="lg:hidden p-2 rounded-2xl bg-slate-100 dark:bg-slate-800/80 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer shrink-0"
                aria-label="Toggle Mobile Menu">
            <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        {{-- Official Ministry & African Union Logos --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 shrink-0">
            <img src="{{ asset('ministry-logo-trimmed.png') }}" alt="وزارة التكوين" class="h-7 sm:h-9 w-auto object-contain shrink-0 filter dark:brightness-150">
            <div class="h-6 w-px bg-slate-200 dark:bg-slate-700 hidden sm:block"></div>
            <img src="{{ asset('africa-logo-trimmed.png') }}" alt="African Union" class="h-7 sm:h-8 w-auto object-contain shrink-0 filter dark:brightness-150">
        </a>

        {{-- Platform Title Badge --}}
        <div class="hidden md:flex flex-col ms-2 shrink-0 select-none">
            <div class="flex items-center gap-1.5 whitespace-nowrap">
                <span class="text-xs font-black text-[#052D48] dark:text-white tracking-tight">Africa Skills Forum</span>
                <span class="px-2 py-0.5 rounded-full bg-[#24BDC3]/15 text-[#24BDC3] text-[9px] font-black uppercase border border-[#24BDC3]/30 shrink-0">
                    2026
                </span>
            </div>
            <span class="text-[10px] text-slate-500 dark:text-slate-400 font-bold whitespace-nowrap">
                {{ $locale === 'fr' ? 'Espace Administration Nationale' : ($locale === 'en' ? 'National Executive Portal' : 'مساحة الإدارة الوطنية والعليا') }}
            </span>
        </div>
    </div>

    {{-- END SIDE: CONTROLS, NOTIFICATIONS & USER DROPDOWN --}}
    <div class="flex items-center gap-2 sm:gap-3 shrink-0">

        {{-- Dark / Light Theme Toggle Switch --}}
        <button @click="dark = !dark; localStorage.setItem('wsap_dark_mode', dark ? 'true' : 'false')"
                type="button"
                class="p-2 rounded-2xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 text-slate-700 dark:text-slate-200 hover:scale-105 transition shadow-xs cursor-pointer flex items-center justify-center"
                title="{{ $locale === 'ar' ? 'تبديل المظهر' : 'Toggle Theme' }}">
            <template x-if="dark">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </template>
            <template x-if="!dark">
                <svg class="w-4 h-4 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </template>
        </button>

        {{-- Segmented Language Switcher Pill (عربي | FR | EN) --}}
        <div class="flex items-center p-1 rounded-2xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 text-xs font-bold shrink-0">
            @foreach(['ar' => 'عربي', 'fr' => 'FR', 'en' => 'EN'] as $lang => $langLabel)
                <a href="{{ route('lang.switch', $lang) }}" data-navigate-ignore rel="external"
                   class="px-2.5 py-1 rounded-xl transition-all duration-200 text-[11px] whitespace-nowrap {{ $locale === $lang ? 'bg-[#24BDC3] text-[#031424] font-black shadow-xs' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white' }}"
                >{{ $langLabel }}</a>
            @endforeach
        </div>

        {{-- Notifications Bell --}}
        <a href="{{ route('my.notifications') }}"
           class="relative p-2 rounded-2xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 text-slate-600 dark:text-slate-300 hover:scale-105 transition shrink-0 flex items-center justify-center cursor-pointer shadow-xs"
           aria-label="Notifications">
            <svg class="w-4.5 h-4.5 text-slate-700 dark:text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if($unreadBellCount > 0)
                <span class="absolute -top-1 -end-1 w-4.5 h-4.5 bg-rose-500 text-white rounded-full text-[9px] font-black flex items-center justify-center animate-pulse shadow-sm border-2 border-white dark:border-slate-900">
                    {{ $unreadBellCount > 9 ? '9+' : $unreadBellCount }}
                </span>
            @endif
        </a>

        {{-- User Profile Dropdown Pill --}}
        <div class="relative shrink-0">
            <button @click="dropdownOpen = !dropdownOpen"
                    type="button"
                    class="flex items-center gap-2.5 p-1 sm:ps-1 sm:pe-3 rounded-2xl bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 hover:bg-slate-200 dark:hover:bg-slate-700 transition cursor-pointer">
                {{-- User Avatar --}}
                <div class="w-8 h-8 rounded-xl bg-[#052D48] overflow-hidden border border-[#24BDC3]/40 shrink-0 shadow-xs flex items-center justify-center">
                    @if($user?->avatar_path)
                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user?->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xs font-black text-white">{{ mb_substr($user?->name ?? 'A', 0, 1) }}</span>
                    @endif
                </div>

                {{-- User Name & Role --}}
                <div class="hidden md:flex flex-col text-start">
                    <span class="text-xs font-black text-[#052D48] dark:text-white truncate max-w-[130px] leading-tight">
                        {{ $user?->name ?? 'Administrator' }}
                    </span>
                    <span class="text-[10px] font-bold text-[#24BDC3] truncate max-w-[130px]">
                        {{ $user?->roles->first()?->name ?? 'SUPER_ADMIN' }}
                    </span>
                </div>

                {{-- Dropdown Chevron --}}
                <svg class="w-3.5 h-3.5 hidden md:block text-slate-400 transition-transform duration-200 shrink-0 me-0.5"
                     :class="dropdownOpen ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </button>

            {{-- Glassmorphism Dropdown Menu --}}
            <div x-show="dropdownOpen"
                 @click.away="dropdownOpen = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute {{ $locale === 'ar' ? 'start-0' : 'end-0' }} mt-2 w-60 rounded-3xl shadow-2xl border border-slate-200 dark:border-slate-700 bg-white/95 dark:bg-[#031424]/95 backdrop-blur-xl py-2 z-50 divide-y divide-slate-100 dark:divide-slate-800"
                 x-cloak>

                {{-- Profile Info Header --}}
                <div class="px-4 py-3 space-y-0.5">
                    <p class="text-xs font-black text-[#052D48] dark:text-white truncate">
                        {{ $user?->name ?? '' }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-400 truncate font-mono">
                        {{ $user?->email ?? '' }}
                    </p>
                </div>

                {{-- Menu Links --}}
                <div class="py-1">
                    <a href="{{ route('profile') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-slate-700 dark:text-slate-200 hover:bg-[#24BDC3]/10 hover:text-[#24BDC3] transition">
                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>{{ $locale === 'fr' ? 'Mon Profil & Paramètres' : ($locale === 'en' ? 'My Profile & Account' : 'الملف الشخصي والحساب') }}</span>
                    </a>
                </div>

                {{-- Logout Action --}}
                <div class="pt-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-xs font-bold text-rose-500 hover:bg-rose-500/10 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            <span>{{ $locale === 'fr' ? 'Déconnexion' : ($locale === 'en' ? 'Sign Out' : 'تسجيل الخروج') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>
