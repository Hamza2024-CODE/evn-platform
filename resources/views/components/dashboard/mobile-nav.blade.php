@props(['items' => []])

@php
    $loc  = app()->getLocale();
    $user = auth()->user();

    $iconPaths = [
        'adjustments-horizontal' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0m-9.75 0h9.75"/>',
        'chart-pie'                => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>',
        'clipboard-document-check' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        'calendar'                 => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>',
        'user-group'               => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.72m12 0v-.003c0-1.113-.285-2.16-.786-3.07M6 18.72v-.003c0-1.113.285-2.16.786-3.07m0 0A5.993 5.993 0 0112 14.25c1.644 0 3.125.658 4.214 1.725m-8.428 0A5.993 5.993 0 006 18.72m12 0a3.375 3.375 0 00-3.375-3.375h-5.25A3.375 3.375 0 006 18.72m12 0a3.375 3.375 0 003.375-3.375h-5.25"/>',
        'globe-alt'                => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m-18.432-6.753A8.959 8.959 0 003 12c0 .778.099 1.533.284 2.253"/>',
        'layout'                   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.75 6A2.25 2.25 0 016 3.75h12A2.25 2.25 0 0120.25 6v12A2.25 2.25 0 0118 20.25H6A2.25 2.25 0 013.75 18V6zM3.75 9.75h16.5M9.75 9.75v10.5"/>',
        'tv'                       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 20.25h12m-6-3v3m-6.75-3h13.5A2.25 2.25 0 0021 15V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v9a2.25 2.25 0 002.25 2.25z"/>',
        'newspaper'                => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.75m-3.75 3h3.75m-3.75 3h3.75m-3.75 3h3.75M3 21h18M3 4.5h18A1.5 1.5 0 0122.5 6v12a1.5 1.5 0 01-1.5 1.5H3A1.5 1.5 0 011.5 18V6A1.5 1.5 0 013 4.5z"/>',
        'photo'                    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>',
        'film'                     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 01-1.125-1.125M3.375 19.5h1.5C5.496 19.5 6 18.996 6 18.375V5.625C6 5.004 5.496 4.5 4.875 4.5H3.375m17.25 15h-1.5c-.621 0-1.125-.504-1.125-1.125V5.625c0-.621.504-1.125 1.125-1.125h1.5m0 15a1.125 1.125 0 001.125-1.125V5.625A1.125 1.125 0 0020.625 4.5M3.375 4.5h17.25M6 9h12M6 15h12"/>',
        'paint-brush'              => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.01 1.62a15.997 15.997 0 011.62-3.388m1.768 1.768l2.58-2.58A4.498 4.498 0 0115 10.5a4.498 4.498 0 01-4.498 4.498 4.498 4.498 0 01-1.62-3.388zm-2.062-2.062l5.01-5.01a3 3 0 114.243 4.243l-5.01 5.01a3 3 0 01-4.243-4.243z"/>',
        'identification'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/>',
        'qr-code'                  => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.75 4.5h4.5a.75.75 0 01.75.75v4.5a.75.75 0 01-.75.75h-4.5a.75.75 0 01-.75-.75v-4.5a.75.75 0 01.75-.75zm0 10.5h4.5a.75.75 0 01.75.75v4.5a.75.75 0 01-.75.75h-4.5a.75.75 0 01-.75-.75v-4.5a.75.75 0 01.75-.75zm10.5-10.5h4.5a.75.75 0 01.75.75v4.5a.75.75 0 01-.75.75h-4.5a.75.75 0 01-.75-.75v-4.5a.75.75 0 01.75-.75zm0 10.5h1.5v1.5h-1.5v-1.5zm3 0h1.5v1.5h-1.5v-1.5zm-3 3h1.5v1.5h-1.5v-1.5zm3 0h1.5v1.5h-1.5v-1.5z"/>',
        'trophy'                   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75c-.621 0-1.125.504-1.125 1.125V18.75m9 0h-9M12 12A6.75 6.75 0 0018.75 5.25V3h-13.5v2.25A6.75 6.75 0 0012 12z"/>',
        'sparkles'                 => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z"/>',
        'scale'                    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 3v18m0-18l-4 4m4-4l4 4M6 18.75h12M4.5 12h15"/>',
        'shield-check'             => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z"/>',
        'building-office'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6h1.5m-1.5 3h1.5m-1.5 3h1.5M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>',
        'truck'                    => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8.25 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM18.75 18.75a1.5 1.5 0 100-3 1.5 1.5 0 000 3zM2.25 6.75h12.75c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125H3.375A1.125 1.125 0 012.25 16.125V6.75zM16.125 9h3.296a1.125 1.125 0 01.996.602l1.625 2.707a1.125 1.125 0 01.158.566v3.25c0 .621-.504 1.125-1.125 1.125h-1.05"/>',
        'cake'                     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 3v2.25m5.25 0v.75M6.75 5.25v.75M3 10.5h18v7.5A2.25 2.25 0 0118.75 20.25H5.25A2.25 2.25 0 013 18v-7.5zm0 0v-1.5a1.5 1.5 0 011.5-1.5h15a1.5 1.5 0 011.5 1.5v1.5"/>',
        'user'                     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>',
        'home'                     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>',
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

{{-- MOBILE DRAWER SLIDE-OVER CONTAINER --}}
<div x-show="mobileNavOpen" 
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-50 lg:hidden flex" x-cloak>

    <!-- Overlay backdrop -->
    <div @click="mobileNavOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

    <!-- Drawer Content Container -->
    <div class="relative w-80 max-w-[85vw] bg-white dark:bg-[#031424] h-full shadow-2xl p-6 flex flex-col space-y-6 z-10 overflow-y-auto border-e border-slate-200 dark:border-slate-800 text-slate-900 dark:text-white">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <a href="{{ route('home') }}" class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800/80 p-1.5 px-3 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-xs overflow-hidden shrink-0">
                <img src="{{ asset('ministry-logo-trimmed.png') }}" alt="وزارة التكوين" class="h-6 sm:h-7 w-auto object-contain shrink-0">
                <div class="h-4 sm:h-5 w-px bg-slate-300 dark:bg-slate-600 shrink-0"></div>
                <img src="{{ asset('africa-logo-trimmed.png') }}" alt="African Union" class="h-6 sm:h-7 w-auto object-contain shrink-0">
            </a>
            <button @click="mobileNavOpen = false" type="button" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 dark:hover:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="space-y-6 flex-1 overflow-y-auto">
            @foreach($sections as $secKey => $secGroup)
                @php
                    $mItems = $secGroup['items'] ?? [];
                @endphp
                @if(count($mItems) === 0) @continue @endif

                <div x-data="{ sectionOpen: true }" class="space-y-2">
                    <div class="flex items-center justify-between px-2 text-[11px] font-black text-slate-400 dark:text-slate-400 uppercase tracking-wider">
                        <span class="flex items-center gap-1.5">
                            @if(!empty($secGroup['icon']))
                                <svg class="w-4 h-4 shrink-0 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $secGroup['icon'] !!}
                                </svg>
                            @endif
                            <span class="truncate">{{ $secGroup['label'] }}</span>
                        </span>
                    </div>

                    <div x-show="sectionOpen" class="space-y-1">
                        @foreach($secGroup['items'] as $item)
                            @php
                                try {
                                    $isActive = request()->routeIs($item['route'] ?? '');
                                    $href = route($item['route'] ?? 'admin.dashboard');
                                } catch (\Exception $e) {
                                    $isActive = false;
                                    $href = '#';
                                }
                                $iconName = $item['icon'] ?? 'chart-pie';
                                $svgPath  = $iconPaths[$iconName] ?? $iconPaths['chart-pie'];
                            @endphp

                            <a href="{{ $href }}" 
                               @click="mobileNavOpen = false"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-2xl text-xs font-bold transition {{ $isActive ? 'bg-[#24BDC3]/15 text-[#24BDC3] font-black border border-[#24BDC3]/30 shadow-2xs' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     class="w-5 h-5 shrink-0 {{ $isActive ? 'text-[#24BDC3]' : 'text-slate-500 dark:text-slate-400' }}" aria-hidden="true">
                                    {!! $svgPath !!}
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Sticky Bottom Action Bar with Profile & Logout --}}
        <div class="pt-4 border-t border-slate-200 dark:border-slate-800 space-y-3 shrink-0">
            <a href="{{ route('profile') }}" 
               @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3 py-2 rounded-2xl text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <div class="w-9 h-9 rounded-xl bg-[#052D48] text-white flex items-center justify-center font-black text-xs shrink-0 border border-[#24BDC3]/40 shadow-xs">
                    {{ mb_substr(auth()->user()?->name ?? 'A', 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate font-black text-slate-900 dark:text-slate-100 text-xs">{{ auth()->user()?->name ?? 'User' }}</p>
                    <p class="truncate text-[10px] text-[#24BDC3] font-bold">{{ auth()->user()?->email }}</p>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-2xl bg-rose-50 dark:bg-rose-950/60 text-rose-600 dark:text-rose-300 border border-rose-200 dark:border-rose-800 font-black text-xs hover:bg-rose-100 dark:hover:bg-rose-900 transition flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>{{ polyTrans('تسجيل الخروج', 'Déconnexion', 'Sign Out') }}</span>
                </button>
            </form>
        </div>
    </div>
</div>
