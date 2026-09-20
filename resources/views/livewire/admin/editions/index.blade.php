@php
    $t = function($ar, $fr, $en = null) {
        $locale = app()->getLocale();
        if ($locale === 'ar') return $ar;
        if ($locale === 'en') return $en ?: $fr;
        return $fr;
    };
@endphp

<div class="space-y-6 pb-12 font-sans" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    {{-- ══════════════════════════════════════
         EXECUTIVE HERO BANNER & KPI COUNTERS
    ══════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#052D48] via-[#0A3D62] to-[#031424] p-6 sm:p-8 text-white shadow-2xl border border-white/10">
        {{-- Background Geometric Elements --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#24BDC3]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-bold text-[#24BDC3]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $t('منظومة إدارة طبعات المنتدى والمسابقات', 'Gestion des Éditions & Événements', 'Editions & Forum Events Management') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    {{ $t('طبعات مسابقة و منتدى سياسات المهارات إفريقيا', 'Éditions du Forum & Concours Africa Skills', 'Africa Skills Policy Forum & Competition Editions') }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl font-medium leading-relaxed">
                    {{ $t('إدارة وتنسيق الدورات السنوية، ضبط الفعاليات، تواريخ المحطات، وإدارة الوفود المشاركة.', 'Gérez les éditions annuelles, définissez les étapes, les dates et suivez les délégations participantes.', 'Manage annual editions, define key event dates, milestones, and track participating delegations.') }}
                </p>
            </div>

            {{-- Action Button --}}
            <div class="flex items-center gap-3">
                <button wire:click="openCreate" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#24BDC3] to-teal-400 hover:from-teal-400 hover:to-[#24BDC3] text-[#031424] font-black text-xs sm:text-sm shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-0.5 flex items-center gap-2.5 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة طبعة جديدة', 'Nouvelle Édition', 'Create New Edition') }}</span>
                </button>
            </div>
        </div>

        {{-- KPI Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10">
            {{-- KPI 1 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('إجمالي الطبعات', 'Total Éditions', 'Total Editions') }}</p>
                    <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $totalEditions }}</p>
                </div>
            </div>

            {{-- KPI 2 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('الطبعة النشطة رسمياً', 'Édition Active', 'Active Edition') }}</p>
                    <p class="text-2xl font-black text-emerald-400 font-mono mt-0.5">{{ $activeEditionsCount }}</p>
                </div>
            </div>

            {{-- KPI 3 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('الطبعات المكتملة', 'Éditions Terminées', 'Completed Editions') }}</p>
                    <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $completedCount }}</p>
                </div>
            </div>

            {{-- KPI 4 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-amber-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('قيد التحضير / مسودة', 'Brouillons / En Prépa', 'Drafts / Planning') }}</p>
                    <p class="text-2xl font-black text-amber-400 font-mono mt-0.5">{{ $draftCount }}</p>
                </div>
            </div>
        </div>
    </div>


    {{-- ══════════════════════════════════════
         TOOLBAR & MULTI-FILTERS BAR
    ══════════════════════════════════════ --}}
    <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-4 sm:p-5 shadow-xl space-y-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            
            {{-- Search Input --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 right-0 pr-3.5 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input wire:model.live.debounce.300ms="search" type="text"
                    placeholder="{{ $t('بحث باسم الطبعة، السنة (مثال: 2026، الجزائر)...', 'Rechercher par nom, année...', 'Search edition name, year...') }}"
                    class="w-full pr-10 pl-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#24BDC3] transition">
            </div>

            {{-- Status Filter --}}
            <div class="flex items-center gap-3">
                <select wire:model.live="filterStatus"
                    class="px-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#24BDC3] cursor-pointer">
                    <option value="">{{ $t('جميع الحالات', 'Tous les Statuts', 'All Statuses') }}</option>
                    <option value="ONGOING">{{ $t('جارية الآن (ONGOING)', 'En Cours', 'Ongoing') }}</option>
                    <option value="COMPLETED">{{ $t('مكتملة (COMPLETED)', 'Terminée', 'Completed') }}</option>
                    <option value="DRAFT">{{ $t('مسودة (DRAFT)', 'Brouillon', 'Draft') }}</option>
                </select>

                {{-- View Mode Switcher --}}
                <div class="flex items-center p-1 rounded-2xl bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700">
                    <button wire:click="setViewMode('table')"
                        class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-1.5 cursor-pointer {{ $viewMode === 'table' ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        <span>{{ $t('جدول', 'Tableau', 'Table') }}</span>
                    </button>

                    <button wire:click="setViewMode('grid')"
                        class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-1.5 cursor-pointer {{ $viewMode === 'grid' ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>{{ $t('بطاقات', 'Cartes', 'Cards') }}</span>
                    </button>
                </div>
            </div>

        </div>
    </div>


    {{-- ══════════════════════════════════════
         MODE A — TABLE VIEW
    ══════════════════════════════════════ --}}
    @if($viewMode === 'table')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs sm:text-sm">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/90 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-white/10">
                            <th class="px-5 py-4 text-center">{{ $t('السنة', 'Année', 'Year') }}</th>
                            <th class="px-5 py-4">{{ $t('عنوان الطبعة الرسمية', 'Titre de l\'Édition', 'Edition Title') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('حالة الفعالية', 'Statut Événement', 'Status') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الطبعة النشطة', 'Édition Active', 'Active Flag') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('عدد الوفود والدول', 'Délégations', 'Countries') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('المحطات والتواريخ', 'Étapes / Dates', 'Milestones') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الإجراءات', 'Actions', 'Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($editions as $edition)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-900/60 transition group">
                                
                                {{-- Year Badge --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-3 py-1.5 rounded-2xl text-xs font-black font-mono bg-[#052D48] text-[#24BDC3] dark:bg-[#24BDC3]/10 dark:text-[#24BDC3] border border-[#24BDC3]/30">
                                        {{ $edition->year }}
                                    </span>
                                </td>

                                {{-- Edition Title --}}
                                <td class="px-5 py-4">
                                    <div class="space-y-0.5">
                                        <button wire:click="openDrawer({{ $edition->id }})" class="font-black text-sm text-[#052D48] dark:text-white hover:text-[#24BDC3] transition text-right">
                                            {{ $edition->name_ar }}
                                        </button>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                                            {{ $edition->name_fr }}
                                        </p>
                                    </div>
                                </td>

                                {{-- Status Badge --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    @if(strtoupper($edition->status) === 'ONGOING')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                            <span>{{ $t('جارية الآن', 'En cours', 'Ongoing') }}</span>
                                        </span>
                                    @elseif(strtoupper($edition->status) === 'COMPLETED')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $t('مكتملة', 'Terminée', 'Completed') }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $t('مسودة', 'Brouillon', 'Draft') }}</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Active Switch --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <button wire:click="toggleActive({{ $edition->id }})"
                                        class="px-3 py-1.5 rounded-xl text-xs font-black transition flex items-center justify-center gap-1.5 mx-auto cursor-pointer {{ $edition->is_active ? 'bg-emerald-600 text-white shadow-md hover:bg-emerald-700' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400 hover:bg-slate-200' }}">
                                        @if($edition->is_active)
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $t('نشطة حالياً', 'Active', 'Active') }}</span>
                                        @else
                                            <span>{{ $t('تفعيل كنشطة', 'Activer', 'Activate') }}</span>
                                        @endif
                                    </button>
                                </td>

                                {{-- Countries Count --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-800 text-[#052D48] dark:text-slate-200 font-bold text-xs">
                                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                                        <span class="font-mono font-black">{{ $edition->countries_count }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $t('دولة', 'Pays', 'Countries') }}</span>
                                    </span>
                                </td>

                                {{-- Dates Count --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-slate-100 dark:bg-slate-800 text-[#052D48] dark:text-slate-200 font-bold text-xs">
                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span class="font-mono font-black">{{ $edition->dates_count }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $t('محطة', 'Dates', 'Dates') }}</span>
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- View Details --}}
                                        <button wire:click="openDrawer({{ $edition->id }})" class="p-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 transition cursor-pointer" title="{{ $t('عرض الملف الكامل', 'Détails', 'Details') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>

                                        {{-- Edit --}}
                                        <button wire:click="openEdit({{ $edition->id }})" class="p-2 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100 transition cursor-pointer" title="{{ $t('تعديل البيانات', 'Modifier', 'Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        {{-- Delete --}}
                                        <button wire:click="confirmDelete({{ $edition->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف', 'Supprimer', 'Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center text-slate-400 font-medium">
                                    <div class="max-w-xs mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد طبعات مطابقة للبحث', 'Aucune édition trouvée', 'No editions found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($editions->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $editions->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODE B — GRID CARDS VIEW
    ══════════════════════════════════════ --}}
    @if($viewMode === 'grid')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($editions as $edition)
                <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                    
                    {{-- Card Header --}}
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black font-mono bg-[#052D48] text-[#24BDC3] dark:bg-[#24BDC3]/10 dark:text-[#24BDC3] border border-[#24BDC3]/30">
                                {{ $edition->year }}
                            </span>

                            @if($edition->is_active)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-black bg-emerald-600 text-white shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $t('طبعة نشطة', 'Active', 'Active') }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500">
                                    {{ $t('غير تسييرية', 'Inactive', 'Inactive') }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white group-hover:text-[#24BDC3] transition">
                                {{ $edition->name_ar }}
                            </h3>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1">
                                {{ $edition->name_fr }}
                            </p>
                        </div>

                        {{-- Stats & Status --}}
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('حالة الطبعة', 'Statut', 'Status') }}</span>
                                <span class="text-xs font-black text-[#052D48] dark:text-white mt-0.5 block">
                                    {{ $edition->status }}
                                </span>
                            </div>
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('الوفود المشاركة', 'Délégations', 'Delegations') }}</span>
                                <span class="text-xs font-black text-[#24BDC3] font-mono mt-0.5 block">
                                    {{ $edition->countries_count }} {{ $t('دولة', 'Pays', 'Countries') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer Actions --}}
                    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                        <button wire:click="openDrawer({{ $edition->id }})" class="px-4 py-2 rounded-xl bg-[#052D48] text-white hover:bg-[#24BDC3] hover:text-[#031424] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>{{ $t('التفاصيل', 'Détails', 'Details') }}</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <button wire:click="openEdit({{ $edition->id }})" class="p-2 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-100 transition cursor-pointer" title="{{ $t('تعديل', 'Modifier', 'Edit') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button wire:click="confirmDelete({{ $edition->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف', 'Supprimer', 'Delete') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-[#031424] rounded-3xl p-12 text-center text-slate-400">
                    <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد طبعات مسجلة حالياً', 'Aucune édition enregistrée', 'No editions available') }}</p>
                </div>
            @endforelse
        </div>

        @if($editions->hasPages())
            <div class="mt-6">
                {{ $editions->links() }}
            </div>
        @endif
    @endif


    {{-- ══════════════════════════════════════
         MODAL 1 — CREATE / EDIT EDITION MODAL
    ══════════════════════════════════════ --}}
    @if($formOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md overflow-y-auto">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative my-8">
                
                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-black text-[#052D48] dark:text-white">
                            {{ $isEditing ? $t('تعديل بيانات الطبعة الرسمية', 'Modifier l\'Édition', 'Edit Edition') : $t('إضافة طبعة رسمية جديدة', 'Nouvelle Édition Officielle', 'Add New Official Edition') }}
                        </h3>
                    </div>
                    <button wire:click="$set('formOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Form Fields --}}
                <div class="space-y-4">
                    
                    {{-- Row 1: Year & Status --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('السنة (Year) *', 'Année *', 'Year *') }}</label>
                            <input wire:model="year" type="number" placeholder="2026"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono font-bold focus:ring-2 focus:ring-[#24BDC3]">
                            @error('year') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('حالة الفعالية *', 'Statut *', 'Status *') }}</label>
                            <select wire:model="status"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                                <option value="ONGOING">{{ $t('جارية الآن (ONGOING)', 'En cours', 'Ongoing') }}</option>
                                <option value="COMPLETED">{{ $t('مكتملة (COMPLETED)', 'Terminée', 'Completed') }}</option>
                                <option value="DRAFT">{{ $t('مسودة (DRAFT)', 'Brouillon', 'Draft') }}</option>
                            </select>
                        </div>
                    </div>

                    {{-- Row 2: Name Arabic --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('عنوان الطبعة (بالعربية) *', 'Titre en Arabe *', 'Arabic Title *') }}</label>
                        <input wire:model="name_ar" type="text" placeholder="مثال: منتدى ومسابقة المهارات إفريقيا - الجزائر 2026"
                            class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        @error('name_ar') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Row 3: Name French & English --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('عنوان الطبعة (بالفرنسية) *', 'Titre en Français *', 'French Title *') }}</label>
                            <input wire:model="name_fr" type="text" placeholder="Ex: Forum Africa Skills - Alger 2026"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]">
                            @error('name_fr') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('عنوان الطبعة (بالإنجليزية)', 'Titre en Anglais', 'English Title') }}</label>
                            <input wire:model="name_en" type="text" placeholder="Ex: Africa Skills Policy Forum 2026"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]">
                        </div>
                    </div>

                    {{-- Row 4: Active Switch --}}
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('تحديد كطبعة حية ونشطة حالياً', 'Définir comme Édition Active', 'Set as Active Current Edition') }}</span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $t('تفعيل هذا الخيار سيجعلها الطبعة المعتمدة رسمياً في المنصة والنماذج.', 'Rend cette édition l\'édition par défaut sur la plateforme.', 'Makes this edition the active default across the platform.') }}</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-slate-600 peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    {{-- Sub-form: Key Dates Repeater --}}
                    <div class="border-t border-slate-100 dark:border-white/10 pt-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-black text-[#052D48] dark:text-white flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $t('المحطات والتواريخ الهامة للطبعة', 'Dates et Étapes Clés', 'Key Milestone Dates') }}</span>
                            </h4>
                            <button type="button" wire:click="addDate" class="px-3 py-1.5 rounded-xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-300 font-bold text-xs hover:bg-blue-100 transition cursor-pointer flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                                <span>{{ $t('إضافة موعد', 'Ajouter une date', 'Add Date') }}</span>
                            </button>
                        </div>

                        @foreach($dates as $idx => $dt)
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-3 gap-3 items-center">
                                <div>
                                    <input type="text" wire:model="dates.{{ $idx }}.label_ar" placeholder="{{ $t('عنوان الفعالية (عربي)', 'Événement (Ar)', 'Event (Ar)') }}"
                                        class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[#052D48] dark:text-white">
                                </div>
                                <div>
                                    <input type="text" wire:model="dates.{{ $idx }}.label_fr" placeholder="{{ $t('عنوان الفعالية (لاتيني)', 'Événement (Fr)', 'Event (Fr)') }}"
                                        class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[#052D48] dark:text-white">
                                </div>
                                <div class="flex items-center gap-2">
                                    <input type="date" wire:model="dates.{{ $idx }}.event_date"
                                        class="w-full px-3 py-1.5 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-[#052D48] dark:text-white font-mono">
                                    <button type="button" wire:click="removeDate({{ $idx }})" class="text-rose-500 hover:text-rose-700 p-1 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

                {{-- Modal Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('formOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="save" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg hover:shadow-xl transition cursor-pointer">
                        {{ $isEditing ? $t('تحديث الطبعة', 'Mettre à jour', 'Update Edition') : $t('حفظ وحفظ الطبعة', 'Enregistrer', 'Save Edition') }}
                    </button>
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 2 — VIEW DETAILS DOSSIER POPUP
    ══════════════════════════════════════ --}}
    @if($drawerOpen && $selectedEdition)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative overflow-hidden">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $selectedEdition->name_ar }}
                            </h3>
                            <p class="text-xs font-mono font-bold text-[#24BDC3]">{{ $selectedEdition->name_fr }}</p>
                        </div>
                    </div>
                    <button wire:click="$set('drawerOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Content Details --}}
                <div class="space-y-4 text-xs font-bold">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('السنة الرسمية:', 'Année:', 'Year:') }}</span>
                            <span class="text-sm font-black text-[#052D48] dark:text-white font-mono">{{ $selectedEdition->year }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('حالة الفعالية:', 'Statut:', 'Status:') }}</span>
                            <span class="text-sm font-black text-emerald-600 dark:text-emerald-400">{{ $selectedEdition->status }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('النشاط التسييري:', 'Activité:', 'Active:') }}</span>
                            <span class="text-xs font-bold text-slate-700 dark:text-slate-200">
                                {{ $selectedEdition->is_active ? $t('نشطة كطبعة رسمية', 'Active', 'Active') : $t('غير نشطة', 'Inactive', 'Inactive') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('عدد الدول المشاركة:', 'Délégations:', 'Delegations:') }}</span>
                            <span class="text-xs font-bold text-[#24BDC3] font-mono">{{ $selectedEdition->countries->count() }} {{ $t('دولة', 'Pays', 'Countries') }}</span>
                        </div>
                    </div>

                    {{-- Dates List --}}
                    @if($selectedEdition->dates->isNotEmpty())
                        <div class="space-y-2">
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('جدول التواريخ والمحطات:', 'Dates des étapes:', 'Dates Schedule:') }}</span>
                            <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                @foreach($selectedEdition->dates as $dt)
                                    <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                                        <div>
                                            <p class="font-bold text-[#052D48] dark:text-white">{{ $dt->location_ar ?: $dt->location_fr }}</p>
                                        </div>
                                        <div class="font-mono font-bold text-[#24BDC3]">
                                            {{ $dt->start_at?->format('Y-m-d') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Modal Actions --}}
                <div class="flex items-center justify-end border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('drawerOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إغلاق', 'Fermer', 'Close') }}
                    </button>
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 3 — DELETE CONFIRMATION MODAL
    ══════════════════════════════════════ --}}
    @if($deleteConfirmOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl border border-rose-500/30">
                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center mx-auto">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white">{{ $t('تأكيد حذف الطبعة الرسمية', 'Confirmer la Suppression', 'Confirm Edition Deletion') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ $t('هل أنت متأكد من حذف هذه الطبعة من المنصة؟ لا يمكن التراجع عن هذا الإجراء.', 'Voulez-vous vraiment supprimer cette édition ?', 'Are you sure you want to delete this edition?') }}</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button wire:click="$set('deleteConfirmOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="deleteEdition" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تأكيد الحذف النهائي', 'Supprimer', 'Delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
