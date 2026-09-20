@php
    $t = function($ar, $fr, $en) {
        $locale = app()->getLocale();
        if ($locale === 'fr') return $fr;
        if ($locale === 'en') return $en;
        return $ar;
    };

    $svgPaths = [
        'users'         => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>',
        'document'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
        'globe'         => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9s2.015-9 4.5-9m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m-18.432 0A8.959 8.959 0 013 12c0-.778.099-1.533.284-2.253"/>',
        'academic'      => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4.26 10.147L12 14.634l7.74-4.487l-7.74-4.486l-7.74 4.486zm0 0v4.687l7.74 4.486l7.74-4.486v-4.687"/>',
        'briefcase'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20.25 14.15v4.25c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 013.75 18.4v-4.25m16.5 0a2.25 2.25 0 00-2.25-2.25H6a2.25 2.25 0 00-2.25 2.25m16.5 0v-4.25a2.25 2.25 0 00-2.25-2.25H6a2.25 2.25 0 00-2.25 2.25v4.25"/>',
        'shield'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>',
        'newspaper'     => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5"/>',
        'trophy'        => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75c-.621 0-1.125.504-1.125 1.125V18.75m9-13.5h1.5a2.25 2.25 0 012.25 2.25v.75a4.5 4.5 0 01-4.5 4.5h-.75m-9-7.5H4.5A2.25 2.25 0 002.25 7.5v.75a4.5 4.5 0 004.5 4.5h.75m0-7.5v9.75m9-9.75v9.75"/>',
        'home'          => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>',
        'chart'         => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>',
        'pie'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z"/>',
        'arrow-right'   => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>',
    ];
@endphp

<!-- Chart.js Library Inclusion -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8 pb-16">

    {{-- ══════════════════════════════════════
         SECTION 1 — EXECUTIVE HERO BANNER
    ══════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#052D48] via-[#042238] to-[#031424] p-6 sm:p-10 text-white shadow-2xl border border-white/10">
        
        {{-- Ambient Teal Light Glow Overlay --}}
        <div class="absolute -top-24 -end-24 w-96 h-96 bg-[#24BDC3]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -start-24 w-96 h-96 bg-[#052D48]/80 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">

            {{-- Brand & Welcome Header --}}
            <div class="space-y-4 max-w-4xl">
                
                {{-- Dual Official Brand Logo Pill Container --}}
                <div class="inline-flex items-center gap-3 bg-white/95 backdrop-blur-md p-2 px-4 rounded-2xl shadow-lg border border-white/40 shrink-0">
                    <img src="{{ asset('images/republic_logo.png') }}" alt="وزارة التكوين والتعليم المهنيين" class="h-8 sm:h-9 w-auto object-contain shrink-0">
                    <div class="h-6 w-px bg-slate-300 shrink-0"></div>
                    <img src="{{ asset('images/au_logo.png') }}" alt="African Union" class="h-8 sm:h-9 w-auto object-contain shrink-0">
                </div>

                {{-- Forum Title & Personal User Welcome --}}
                <div class="space-y-1.5 pt-1">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight leading-tight">
                        {{ $t('منتدى السياسات الأفريقية للمهارات 2026', 'Forum des Politiques Africaines des Compétences 2026', 'Africa Skills Policy Forum 2026') }}
                    </h1>
                    
                    <p class="text-base sm:text-lg font-bold text-[#24BDC3] flex items-center gap-2 pt-0.5">
                        <span>👋 {{ $t('مرحباً بك،', 'Bienvenue,', 'Welcome,') }} {{ auth()->user()->name ?? 'مدير النظام' }}</span>
                    </p>

                    <p class="text-xs sm:text-sm font-medium text-blue-100/90 leading-relaxed pt-1">
                        {{ $t(
                            'لوحة التحكم التنفيذية والإحصائية الرسمية لمتابعة الوفود، طلبات الاعتماد، والتحليلات البيانية القارية.',
                            'Tableau de bord exécutif et analytique pour le suivi des délégations, accréditations et statistiques.',
                            'Executive & Analytical Dashboard for monitoring delegations, accreditation requests, and continental metrics.'
                        ) }}
                    </p>
                </div>

            </div>

            {{-- Quick Stats Pill --}}
            <div class="shrink-0 bg-white/10 backdrop-blur-md text-white rounded-3xl p-5 border border-white/15 min-w-[220px] space-y-2 shadow-xl text-center">
                <span class="text-[10px] font-black text-[#24BDC3] uppercase tracking-widest block">
                    {{ $t('الحدث القاري 2026', 'ÉVÉNEMENT CONTINENTAL', 'CONTINENTAL SUMMIT') }}
                </span>
                <p class="text-lg font-black text-white leading-tight">
                    16 – 18 NOV 2026
                </p>
                <p class="text-[11px] font-bold text-slate-300">
                    📍 Oran, Algeria
                </p>
            </div>

        </div>
    </div>


    {{-- ══════════════════════════════════════
         SECTION 2 — KPI METRIC CARDS
    ══════════════════════════════════════ --}}
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        {{-- Card 1: Total Users --}}
        <div class="p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between group">
            <div class="space-y-1">
                <p class="text-xs font-extrabold text-slate-500 dark:text-slate-400">
                    {{ $t('إجمالي المستخدمين', 'Total Utilisateurs', 'Total Users') }}
                </p>
                <p class="text-2xl sm:text-3xl font-black text-[#052D48] dark:text-white font-mono">
                    {{ number_format($totalUsers) }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-[#052D48] dark:text-[#24BDC3] group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['users'] !!}</svg>
            </div>
        </div>

        {{-- Card 2: Total Registrations --}}
        <div class="p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between group">
            <div class="space-y-1">
                <p class="text-xs font-extrabold text-slate-500 dark:text-slate-400">
                    {{ $t('طلبات الاعتماد', 'Demandes d\'Accréditation', 'Accreditation Requests') }}
                </p>
                <p class="text-2xl sm:text-3xl font-black text-amber-600 dark:text-amber-400 font-mono">
                    {{ number_format($totalRegistrations > 0 ? $totalRegistrations : ($statusStats['approved'] + $statusStats['pending'])) }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-500 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['document'] !!}</svg>
            </div>
        </div>

        {{-- Card 3: Countries --}}
        <div class="p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between group">
            <div class="space-y-1">
                <p class="text-xs font-extrabold text-slate-500 dark:text-slate-400">
                    {{ $t('الدول الأفريقية المشاركة', 'Pays Africains', 'African Countries') }}
                </p>
                <p class="text-2xl sm:text-3xl font-black text-[#24BDC3] font-mono">
                    {{ number_format($totalCountries > 0 ? $totalCountries : 54) }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-[#24BDC3] group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['globe'] !!}</svg>
            </div>
        </div>

        {{-- Card 4: Approved Registrations --}}
        <div class="p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:shadow-xl transition-all duration-300 flex items-center justify-between group">
            <div class="space-y-1">
                <p class="text-xs font-extrabold text-slate-500 dark:text-slate-400">
                    {{ $t('الاعتمادات المقبولة', 'Accréditations Approuvées', 'Approved Accreditations') }}
                </p>
                <p class="text-2xl sm:text-3xl font-black text-emerald-600 dark:text-emerald-400 font-mono">
                    {{ number_format($approvedRegistrations) }}
                </p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-500 group-hover:scale-110 transition-transform">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['shield'] !!}</svg>
            </div>
        </div>

    </div>


    {{-- ══════════════════════════════════════
         SECTION 3 — DATA VISUALIZATION CHARTS
    ══════════════════════════════════════ --}}
    <div class="space-y-4">
        
        <div class="flex items-center justify-between border-b border-slate-200 dark:border-white/10 pb-3">
            <div class="flex items-center gap-2.5">
                <div class="p-2 rounded-xl bg-[#052D48] text-[#24BDC3]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['chart'] !!}</svg>
                </div>
                <div>
                    <h2 class="text-lg font-black text-[#052D48] dark:text-white">
                        {{ $t('التحليلات والإحصائيات التفاعلية القارية', 'Analyses & Statistiques Interactives', 'Interactive Data Analytics & Charts') }}
                    </h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-semibold">
                        {{ $t('رسوم بيانية توضيحية ونسب توزيع الوفود والمشاركين حسب الجنس والدول والمهارات', 'Graphiques et répartition des délégations', 'Graphical breakdown of delegates by gender, country, and status') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            
            {{-- Chart 1: Gender Distribution (Pie/Donut Chart) --}}
            <div class="lg:col-span-5 bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['pie'] !!}</svg>
                        <span>{{ $t('توزيع المعتمدين والمشاركين حسب الجنس', 'Répartition par Sexe (Genre)', 'Gender Ratio Distribution') }}</span>
                    </h3>
                    <span class="text-[10px] font-bold text-slate-400 font-mono">100%</span>
                </div>
                
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="genderChart"></canvas>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-4 pt-4 border-t border-slate-100 dark:border-white/10 text-center">
                    <div class="p-2.5 rounded-2xl bg-blue-50 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800/40">
                        <span class="text-xs font-bold text-blue-700 dark:text-blue-300 block">♂ {{ $t('ذكور', 'Hommes', 'Male') }}</span>
                        <span class="text-lg font-black text-[#052D48] dark:text-white font-mono">{{ number_format($genderStats['male']) }}</span>
                    </div>
                    <div class="p-2.5 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-100 dark:border-emerald-800/40">
                        <span class="text-xs font-bold text-emerald-700 dark:text-emerald-300 block">♀ {{ $t('إناث', 'Femmes', 'Female') }}</span>
                        <span class="text-lg font-black text-[#052D48] dark:text-white font-mono">{{ number_format($genderStats['female']) }}</span>
                    </div>
                </div>
            </div>

            {{-- Chart 2: Country Distribution (Vertical Bar Chart) --}}
            <div class="lg:col-span-7 bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex flex-col justify-between">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['chart'] !!}</svg>
                        <span>{{ $t('أعلى الدول الإفريقية مشاركة بالوفود', 'Répartition par Pays Africains', 'Delegates by African Country') }}</span>
                    </h3>
                    <span class="text-[10px] text-[#24BDC3] font-extrabold uppercase">{{ $t('أعمدة بيانية', 'Histogramme', 'Bar Chart') }}</span>
                </div>

                <div class="relative h-72">
                    <canvas id="countryChart"></canvas>
                </div>
            </div>

            {{-- Chart 3: Accreditation Status Breakdown (Donut Chart) --}}
            <div class="lg:col-span-6 bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['shield'] !!}</svg>
                        <span>{{ $t('حالة طلبات الاعتماد والتسجيل', 'Statut des Accréditations', 'Accreditation Requests Status') }}</span>
                    </h3>
                </div>
                <div class="relative h-64">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            {{-- Chart 4: TVET Skills Breakdown (Horizontal Bar Chart) --}}
            <div class="lg:col-span-6 bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['academic'] !!}</svg>
                        <span>{{ $t('التوزيع حسب التخصصات والمهارات', 'Répartition par Compétences', 'TVET Skills Distribution') }}</span>
                    </h3>
                </div>
                <div class="relative h-64">
                    <canvas id="skillChart"></canvas>
                </div>
            </div>

        </div>
    </div>


    {{-- ══════════════════════════════════════
         SECTION 4 — NAVIGATION TABS SYSTEM
    ══════════════════════════════════════ --}}
    <div class="space-y-6 pt-4">
        
        {{-- Navigation Tabs Pill Bar --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none border-b border-slate-200 dark:border-white/10">
            @foreach([
                ['overview',                    'globe',     $t('نظرة عامة والعمليات',      'Vue d\'Ensemble',      'Overview & Operations')],
                ['accreditations_delegations',  'document',  $t('الاعتمادات والوفود',       'Accréditations',       'Accreditations')],
                ['users_access',                'users',     $t('المستخدمون والأدوار',     'Utilisateurs & Rôles', 'Users & Access')],
                ['cms_media',                   'newspaper', $t('المحتوى والإعلام',          'Contenu & Médias',     'Content & Media')],
                ['security_governance',         'shield',    $t('الأمان والرقابة',         'Sécurité & Audit',     'Security & Audit')],
            ] as [$tabKey, $icon, $tabLabel])
                <button wire:click="setTab('{{ $tabKey }}')"
                        class="px-5 py-3 rounded-2xl text-xs font-black transition-all duration-300 flex items-center gap-2 shrink-0 cursor-pointer {{ $activeTab === $tabKey ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] shadow-lg scale-[1.02]' : 'bg-white dark:bg-[#031424] text-slate-600 dark:text-slate-300 border border-slate-200/80 dark:border-white/10 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths[$icon] !!}</svg>
                    <span>{{ $tabLabel }}</span>
                </button>
            @endforeach
        </div>

        {{-- Tab Content Displays --}}
        <div class="space-y-6">

            {{-- ── TAB 1: OVERVIEW ── --}}
            @if($activeTab === 'overview')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                    
                    {{-- Left: Recent Accreditations Table --}}
                    <div class="lg:col-span-8 bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                            <h3 class="text-sm font-black text-[#052D48] dark:text-white">
                                {{ $t('أحدث طلبات التسجيل والاعتماد الرسمي', 'Dernières Inscriptions', 'Recent Accreditation Requests') }}
                            </h3>
                            <a href="{{ route('admin.accreditations') }}" class="text-xs font-bold text-[#24BDC3] hover:underline">
                                {{ $t('عرض الكل', 'Voir Tout', 'View All') }} →
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-xs text-start">
                                <thead>
                                    <tr class="border-b border-slate-100 dark:border-white/10 text-slate-400 font-extrabold uppercase text-[10px]">
                                        <th class="py-2.5 px-3 text-start">{{ $t('رمز الطلب', 'ID', 'Code') }}</th>
                                        <th class="py-2.5 px-3 text-start">{{ $t('التخصص / الصفة', 'Spécialité / Rôle', 'Skill / Position') }}</th>
                                        <th class="py-2.5 px-3 text-start">{{ $t('الحالة', 'Statut', 'Status') }}</th>
                                        <th class="py-2.5 px-3 text-end">{{ $t('التاريخ', 'Date', 'Date') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 dark:divide-white/5 font-semibold">
                                    @forelse($recentRegistrations as $reg)
                                        <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition">
                                            <td class="py-3 px-3 font-mono font-bold text-[#052D48] dark:text-[#24BDC3]">
                                                REG-{{ $reg->id }}
                                            </td>
                                            <td class="py-3 px-3 text-slate-700 dark:text-slate-200">
                                                {{ $reg->job_title ?? ($reg->skill?->getLocalized('name') ?? 'اعتماد رسمي عام') }}
                                            </td>
                                            <td class="py-3 px-3">
                                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $reg->status === 'APPROVED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                                    {{ $reg->status }}
                                                </span>
                                            </td>
                                            <td class="py-3 px-3 text-end text-slate-400 font-mono">
                                                {{ $reg->created_at?->format('Y-m-d') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-8 text-center text-slate-400 font-bold">
                                                {{ $t('لا توجد طلبات تسجيل حديثة', 'Aucune inscription', 'No recent registrations') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Right: Quick Action Links --}}
                    <div class="lg:col-span-4 bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md p-6 space-y-4">
                        <h3 class="text-sm font-black text-[#052D48] dark:text-white border-b border-slate-100 dark:border-white/10 pb-3">
                            {{ $t('روابط الوصول السريع', 'Accès Rapides', 'Quick Shortcuts') }}
                        </h3>

                        <div class="space-y-3">
                            <a href="{{ route('official.registration') }}" class="flex items-center justify-between p-4 rounded-2xl bg-blue-50/80 dark:bg-blue-900/20 border border-blue-100 dark:border-blue-800/40 hover:bg-blue-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-xl bg-blue-600 text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['users'] !!}</svg></div>
                                    <span class="text-xs font-bold text-[#052D48] dark:text-white">{{ $t('دعوات الوفود الرسمية', 'Délégations', 'Official Delegations') }}</span>
                                </div>
                                <span class="text-xs text-[#24BDC3] group-hover:translate-x-1 transition-transform">→</span>
                            </a>

                            <a href="{{ route('admin.accreditations') }}" class="flex items-center justify-between p-4 rounded-2xl bg-amber-50/80 dark:bg-amber-900/20 border border-amber-100 dark:border-amber-800/40 hover:bg-amber-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-xl bg-amber-500 text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['document'] !!}</svg></div>
                                    <span class="text-xs font-bold text-[#052D48] dark:text-white">{{ $t('مركز الاعتمادات', 'Centre Accréditation', 'Accreditation Center') }}</span>
                                </div>
                                <span class="text-xs text-[#24BDC3] group-hover:translate-x-1 transition-transform">→</span>
                            </a>

                            <a href="{{ route('skills') }}" class="flex items-center justify-between p-4 rounded-2xl bg-purple-50/80 dark:bg-purple-900/20 border border-purple-100 dark:border-purple-800/40 hover:bg-purple-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-xl bg-purple-600 text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['trophy'] !!}</svg></div>
                                    <span class="text-xs font-bold text-[#052D48] dark:text-white">{{ $t('التخصصات القارية', 'Compétences', 'Continental Skills') }}</span>
                                </div>
                                <span class="text-xs text-[#24BDC3] group-hover:translate-x-1 transition-transform">→</span>
                            </a>

                            <a href="{{ route('admin.media.dashboard') }}" class="flex items-center justify-between p-4 rounded-2xl bg-teal-50/80 dark:bg-teal-900/20 border border-teal-100 dark:border-teal-800/40 hover:bg-teal-100 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-xl bg-[#24BDC3] text-white"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['newspaper'] !!}</svg></div>
                                    <span class="text-xs font-bold text-[#052D48] dark:text-white">{{ $t('المركز الإعلامي', 'Centre Médias', 'Media Center') }}</span>
                                </div>
                                <span class="text-xs text-[#24BDC3] group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    </div>

                </div>
            @endif

            {{-- ── TAB 2: ACCREDITATIONS & DELEGATIONS ── --}}
            @if($activeTab === 'accreditations_delegations')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.accreditations') }}" class="p-6 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:border-[#24BDC3] transition space-y-2">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-[#24BDC3]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['document'] !!}</svg></div>
                        <h4 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إدارة كافة طلبات الاعتماد', 'Toutes les Accréditations', 'All Accreditations') }}</h4>
                        <p class="text-xs text-slate-400 font-semibold">{{ $t('الموافقة، المراجعة وطباعة الباقات', 'Gestion & Validation', 'Review & Approvals') }}</p>
                    </a>
                </div>
            @endif

            {{-- ── TAB 3: USERS & ROLES ── --}}
            @if($activeTab === 'users_access')
                <div class="bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                        <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إدارة حسابات المستخدمين وصلاحيات الأدوار', 'Gestion des Utilisateurs', 'User Accounts & Access Control') }}</h3>
                        <a href="{{ route('admin.users') }}" class="px-4 py-2 rounded-xl bg-[#052D48] text-white text-xs font-black hover:bg-[#24BDC3] transition">
                            {{ $t('إدارة المستخدمين', 'Gérer Users', 'Manage Users') }} →
                        </a>
                    </div>
                </div>
            @endif

            {{-- ── TAB 4: CMS & MEDIA ── --}}
            @if($activeTab === 'cms_media')
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <a href="{{ route('admin.cms.news') }}" class="p-6 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:border-[#24BDC3] transition space-y-2">
                        <div class="w-10 h-10 rounded-2xl bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center text-[#24BDC3]"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths['newspaper'] !!}</svg></div>
                        <h4 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('مركز الأخبار والمحتوى', 'Gestion Actualités', 'News & CMS Manager') }}</h4>
                        <p class="text-xs text-slate-400 font-semibold">{{ $t('محرر المقالات والتغطيات الإخبارية', 'Édition des Articles', 'Edit Articles & Press') }}</p>
                    </a>
                </div>
            @endif

            {{-- ── TAB 5: SECURITY & AUDIT ── --}}
            @if($activeTab === 'security_governance')
                <div class="bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                        <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('سجلات العمليات والأمان الوطني', 'Journaux d\'Audit & Sécurité', 'Audit Logs & Security') }}</h3>
                        <a href="{{ route('admin.audit') }}" class="text-xs font-black text-[#24BDC3] hover:underline">{{ $t('مركز الأمان الكلي', 'Centre Sécurité', 'Full Security Center') }} →</a>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>

<!-- Interactive Chart.js Initialization Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initDashboardCharts();
    });

    document.addEventListener('livewire:navigated', function() {
        initDashboardCharts();
    });

    function initDashboardCharts() {
        if (typeof Chart === 'undefined') return;

        // 1. Gender Ratio Donut Chart
        const ctxGender = document.getElementById('genderChart');
        if (ctxGender && !ctxGender.chartInstance) {
            ctxGender.chartInstance = new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: ['{{ $t("ذكور", "Hommes", "Male") }}', '{{ $t("إناث", "Femmes", "Female") }}'],
                    datasets: [{
                        data: [{{ $genderStats['male'] }}, {{ $genderStats['female'] }}],
                        backgroundColor: ['#052D48', '#24BDC3'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { weight: 'bold', size: 12 } } }
                    }
                }
            });
        }

        // 2. Country Distribution Bar Chart
        const ctxCountry = document.getElementById('countryChart');
        if (ctxCountry && !ctxCountry.chartInstance) {
            const countryLabels = [
                @foreach($countryStats as $c)
                    "{{ $c['name_ar'] ?? $c->name_ar }}",
                @endforeach
            ];
            const countryValues = [
                @foreach($countryStats as $c)
                    {{ $c['total'] ?? $c->total }},
                @endforeach
            ];

            ctxCountry.chartInstance = new Chart(ctxCountry, {
                type: 'bar',
                data: {
                    labels: countryLabels,
                    datasets: [{
                        label: '{{ $t("عدد المعتمدين والمشاركين", "Nombre de Délégués", "Delegates Count") }}',
                        data: countryValues,
                        backgroundColor: '#24BDC3',
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        }

        // 3. Accreditation Status Donut Chart
        const ctxStatus = document.getElementById('statusChart');
        if (ctxStatus && !ctxStatus.chartInstance) {
            ctxStatus.chartInstance = new Chart(ctxStatus, {
                type: 'doughnut',
                data: {
                    labels: ['{{ $t("مقبول", "Approuvé", "Approved") }}', '{{ $t("قيد الدراسة", "En attente", "Pending") }}', '{{ $t("تحت التدقيق", "En révision", "Under Review") }}', '{{ $t("مرفوض", "Refusé", "Rejected") }}'],
                    datasets: [{
                        data: [
                            {{ $statusStats['approved'] }},
                            {{ $statusStats['pending'] }},
                            {{ $statusStats['under_review'] }},
                            {{ $statusStats['rejected'] }}
                        ],
                        backgroundColor: ['#10B981', '#F59E0B', '#3B82F6', '#EF4444'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { font: { weight: 'bold', size: 11 } } }
                    }
                }
            });
        }

        // 4. TVET Skills Horizontal Bar Chart
        const ctxSkill = document.getElementById('skillChart');
        if (ctxSkill && !ctxSkill.chartInstance) {
            const skillLabels = [
                @foreach($skillStats as $s)
                    "{{ $s['name_ar'] ?? $s->name_ar }}",
                @endforeach
            ];
            const skillValues = [
                @foreach($skillStats as $s)
                    {{ $s['total'] ?? $s->total }},
                @endforeach
            ];

            ctxSkill.chartInstance = new Chart(ctxSkill, {
                type: 'bar',
                data: {
                    labels: skillLabels,
                    datasets: [{
                        label: '{{ $t("المسجلون بالمهنة", "Inscrits par métier", "Enrolled") }}',
                        data: skillValues,
                        backgroundColor: '#052D48',
                        borderRadius: 8,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { beginAtZero: true }
                    }
                }
            });
        }
    }
</script>
