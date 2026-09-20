@props(['user' => null])

@php
    $user = $user ?? auth()->user();
    $navService = app(\App\Services\DashboardNavigationService::class);
    $items = $navService->getNavigation($user);
    $loc = app()->getLocale();

    $iconPaths = [
        'home'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>',
        'document-text'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
        'calendar'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>',
        'users'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
        'globe-alt'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m-18.432-6.753A8.959 8.959 0 003 12c0 .778.099 1.533.284 2.253"/>',
        'newspaper'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.75m-3.75 3h3.75m-3.75 3h3.75m-3.75 3h3.75M3 21h18M3 4.5h18A1.5 1.5 0 0122.5 6v12a1.5 1.5 0 01-1.5 1.5H3A1.5 1.5 0 011.5 18V6A1.5 1.5 0 013 4.5z"/>',
        'shield-check'    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>',
        'camera'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008v-.008z"/>',
        'paint-brush'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.01 1.62a15.997 15.997 0 011.62-3.388m1.768 1.768l2.58-2.58A4.498 4.498 0 0115 10.5a4.498 4.498 0 01-4.498 4.498 4.498 4.498 0 01-1.62-3.388zm-2.062-2.062l5.01-5.01a3 3 0 114.243 4.243l-5.01 5.01a3 3 0 01-4.243-4.243z"/>',
        'trophy'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75c-.621 0-1.125.504-1.125 1.125V18.75m9 0h-9M12 12A6.75 6.75 0 0018.75 5.25V3h-13.5v2.25A6.75 6.75 0 0012 12z"/>',
        'flag'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 3v1.5M3 21v-6m0 0l2.77-.923a9 9 0 015.541.442l1.378.689a9 9 0 005.54.442L21 14V4.5l-2.77.923a9 9 0 01-5.54-.442l-1.379-.689a9 9 0 00-5.54-.442L3 4.5v10.5z"/>',
        'building-office' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6h1.5m-1.5 3h1.5m-1.5 3h1.5M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
        'chart-bar'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
        'scale'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 3v18m0-18l-4 4m4-4l4 4M6 18.75h12M4.5 12h15"/>',
        'user'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>',
        'adjustments-horizontal' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-9.75 0h9.75"/>',
        'identification'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>',
    ];

    $sectionMeta = [
        1 => [
            'label' => $loc === 'fr' ? 'COMMANDEMENT & CONTRÔLE' : ($loc === 'en' ? 'COMMAND & CONTROL' : 'مراكز التحكم والقيادة التنفيذية'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>',
        ],
        2 => [
            'label' => $loc === 'fr' ? 'DÉLÉGATIONS & COMPTES' : ($loc === 'en' ? 'DELEGATIONS & ACCOUNTS' : 'إدارة المحاضرين والضيوف والوفود'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        ],
        3 => [
            'label' => $loc === 'fr' ? 'MÉDIAS & CMS' : ($loc === 'en' ? 'MEDIA & CMS' : 'الإعلام والمحتوى والـ CMS'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>',
        ],
        4 => [
            'label' => $loc === 'fr' ? 'ACCRÉDITATIONS & SÉCURITÉ' : ($loc === 'en' ? 'ACCREDITATIONS & SECURITY' : 'الاعتمادات والأمان والحوكمة'),
            'icon'  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        ],
    ];

    $sections = [];
    foreach ($items as $item) {
        $secIdx = $item['section'] ?? 1;
        $meta = $sectionMeta[$secIdx] ?? $sectionMeta[1];
        if (!isset($sections[$secIdx])) {
            $sections[$secIdx] = [
                'label' => $meta['label'],
                'icon'  => $meta['icon'],
                'items' => [],
            ];
        }
        $sections[$secIdx]['items'][] = $item;
    }
@endphp

<div
    :class="collapsed ? 'w-20' : 'w-64'"
    class="hidden lg:flex bg-white dark:bg-[#031424] border-e border-slate-200/80 dark:border-[#24BDC3]/20 flex-col shrink-0 h-[calc(100vh-64px)] sticky top-16 transition-all duration-300 ease-in-out overflow-hidden z-20 shadow-lg"
>

    {{-- Collapse / Expand Floating Toggle --}}
    <button
        @click="toggle()"
        type="button"
        class="absolute top-4 -end-3 z-50 w-6 h-6 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center shadow-md hover:scale-110 transition cursor-pointer"
        title="Toggle Sidebar"
    >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
             :class="collapsed ? (document.dir==='rtl' ? 'rotate-180' : '') : (document.dir==='rtl' ? '' : 'rotate-180')"
             class="w-3.5 h-3.5 transition-transform duration-300">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                  d="{{ $loc === 'ar' ? 'M15.75 19.5L8.25 12l7.5-7.5' : 'M8.25 4.5l7.5 7.5-7.5 7.5' }}"/>
        </svg>
    </button>

    {{-- Scrollable Navigation Container --}}
    <nav class="flex-1 overflow-y-auto overflow-x-hidden px-3 py-5 space-y-6 scrollbar-none">

        @foreach($sections as $secKey => $secData)
            @php 
                $secItems = $secData['items'] ?? []; 
                $hasActiveItem = false;
                foreach ($secItems as $itemCheck) {
                    if (request()->routeIs($itemCheck['route'] ?? '')) {
                        $hasActiveItem = true;
                        break;
                    }
                }
            @endphp
            @if(count($secItems) === 0) @continue @endif

            <div x-data="{ sectionOpen: {{ $hasActiveItem ? 'true' : 'false' }} }" class="space-y-1.5">
                
                {{-- Section Header --}}
                <div x-show="!collapsed" x-transition:enter="transition-opacity duration-200" x-transition:leave="transition-opacity duration-100">
                    <button @click="sectionOpen = !sectionOpen" type="button"
                            class="w-full flex items-center justify-between px-3 py-1.5 rounded-xl text-[10px] font-black uppercase text-slate-400 dark:text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800/60 transition group cursor-pointer select-none">
                        <span class="flex items-center min-w-0">
                            @if(!empty($secData['icon']))
                                <svg class="w-3.5 h-3.5 shrink-0 text-[#24BDC3] me-1.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $secData['icon'] !!}
                                </svg>
                            @endif
                            <span class="truncate tracking-tight">{{ $secData['label'] }}</span>
                        </span>
                        <svg class="w-3 h-3 text-slate-400 group-hover:text-slate-600 dark:group-hover:text-slate-200 transition-transform duration-200 shrink-0 ms-1"
                             :class="sectionOpen ? 'rotate-180 text-[#24BDC3]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                {{-- Section Nav Items --}}
                <div x-show="sectionOpen || collapsed" class="space-y-1">
                    @foreach($secItems as $item)
                        @php
                            try {
                                $isActive = request()->routeIs($item['route'] ?? '');
                                $href = route($item['route'] ?? 'admin.dashboard');
                            } catch (\Exception $e) {
                                $isActive = false;
                                $href = '#';
                            }
                            $iconName = $item['icon'] ?? 'home';
                            $svgPath  = $iconPaths[$iconName] ?? $iconPaths['home'];
                        @endphp

                        <a href="{{ $href }}"
                           :class="collapsed ? 'justify-center px-0' : 'px-3.5'"
                           class="relative flex items-center gap-3 py-2.5 rounded-2xl text-xs font-bold transition-all duration-200 group {{ $isActive ? 'bg-[#24BDC3]/15 text-[#24BDC3] dark:text-[#24BDC3] font-black shadow-2xs border border-[#24BDC3]/30' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white' }}"
                        >
                            {{-- Glowing Active Bar Indicator --}}
                            @if($isActive)
                                <span class="absolute {{ $loc === 'ar' ? 'end-0 rounded-s-full' : 'start-0 rounded-e-full' }} top-1/2 -translate-y-1/2 w-1 h-7 bg-[#24BDC3] shadow-[0_0_8px_#24BDC3]"></span>
                            @endif

                            {{-- SVG Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-110 {{ $isActive ? 'text-[#24BDC3]' : 'text-slate-500 dark:text-slate-400 group-hover:text-slate-900 dark:group-hover:text-white' }}" aria-hidden="true">
                                {!! $svgPath !!}
                            </svg>

                            {{-- Item Label --}}
                            <span x-show="!collapsed"
                                  x-transition:enter="transition-opacity duration-200 delay-75"
                                  x-transition:leave="transition-opacity duration-100"
                                  class="truncate leading-relaxed py-0.5">
                                {{ $item['label'] }}
                            </span>

                            {{-- Tooltip for Collapsed State --}}
                            <div x-show="collapsed"
                                 x-cloak
                                 class="absolute {{ $loc === 'ar' ? 'end-full me-3' : 'start-full ms-3' }} px-3 py-2 rounded-2xl text-[11px] font-black text-white bg-[#052D48] border border-slate-700 shadow-2xl pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-150 whitespace-nowrap z-50">
                                {{ $item['label'] }}
                            </div>
                        </a>
                    @endforeach
                </div>

                {{-- Subtle Section Divider --}}
                <div class="border-t border-slate-100 dark:border-white/10 mx-2 pt-1"></div>
            </div>
        @endforeach

    </nav>

    {{-- Bottom Profile Quick-Link --}}
    <div class="p-3 border-t border-slate-200/80 dark:border-[#24BDC3]/20 bg-slate-50/50 dark:bg-slate-900/40">
        <a href="{{ route('profile') }}"
           :class="collapsed ? 'justify-center px-0' : 'px-3'"
           class="w-full flex items-center gap-3 py-2 rounded-2xl text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-200/60 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-white transition group cursor-pointer"
        >
            <div class="w-8 h-8 rounded-xl bg-[#052D48] border border-[#24BDC3]/40 overflow-hidden shrink-0 flex items-center justify-center shadow-xs">
                @if($user?->avatar_path)
                    <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user?->name }}" class="w-full h-full object-cover">
                @else
                    <span class="text-xs font-black text-white">{{ mb_substr($user?->name ?? 'A', 0, 1) }}</span>
                @endif
            </div>

            <div x-show="!collapsed" class="flex flex-col min-w-0 text-start">
                <span class="truncate font-black text-slate-900 dark:text-slate-100 text-xs leading-tight">{{ $user?->name ?? '' }}</span>
                <span class="truncate text-[10px] text-[#24BDC3] font-bold">{{ $user?->roles->first()?->name ?? 'SUPER_ADMIN' }}</span>
            </div>
        </a>
    </div>

</div>
