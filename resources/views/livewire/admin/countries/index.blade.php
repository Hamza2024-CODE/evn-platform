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
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-bold text-[#24BDC3]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                    <span>{{ $t('منظومة تسيير الدول والوفود الإفريقية', 'Gestion des Pays & Délégations', 'Countries & Delegations Management') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    {{ $t('الدول والوفود المشاركة في مسابقة ومنتدى المهارات إفريقيا', 'Pays & Délégations Participants', 'Participating Countries & Delegations') }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl font-medium leading-relaxed">
                    {{ $t('إدارة قائمة الدول والوفود الإفريقية الرسمية، ضبط الرموز التوثيقية، وتتبع إحصائيات الأعضاء المعتمدين.', 'Gérez la liste des pays africains, définissez les codes ISO et suivez le nombre de délégués inscrits.', 'Manage official African countries, ISO codes, and track registered delegates count per nation.') }}
                </p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-3">
                <button wire:click="openCreate" class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#24BDC3] to-teal-400 hover:from-teal-400 hover:to-[#24BDC3] text-[#031424] font-black text-xs sm:text-sm shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-0.5 flex items-center gap-2.5 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة دولة / وفد جديد', 'Nouveau Pays', 'Add Country') }}</span>
                </button>

                <button wire:click="exportExcel" class="px-5 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs sm:text-sm shadow-lg transition flex items-center gap-2 cursor-pointer border border-emerald-400/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('تصدير Excel', 'Exporter Excel', 'Export CSV') }}</span>
                </button>
            </div>
        </div>

        {{-- KPI Grid --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 pt-6 border-t border-white/10">
            {{-- KPI 1 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('إجمالي الوفود والدول', 'Total Pays', 'Total Countries') }}</p>
                    <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $totalCountries }}</p>
                </div>
            </div>

            {{-- KPI 2 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('الدول المشاركة رسمياً', 'Pays Actifs', 'Active Countries') }}</p>
                    <p class="text-2xl font-black text-emerald-400 font-mono mt-0.5">{{ $activeCountries }}</p>
                </div>
            </div>

            {{-- KPI 3 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-indigo-500/20 border border-indigo-400/30 flex items-center justify-center text-indigo-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('إجمالي الأعضاء والمسجلين', 'Total Délégués', 'Total Registered') }}</p>
                    <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $totalDelegates }}</p>
                </div>
            </div>

            {{-- KPI 4 --}}
            <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                <div class="w-12 h-12 rounded-xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center text-purple-400 shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('القارة النواة', 'Continent', 'Continent') }}</p>
                    <p class="text-lg font-black text-purple-300 mt-0.5">{{ $t('إفريقيا (Africa)', 'Afrique', 'Africa') }}</p>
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
                    placeholder="{{ $t('بحث اسم الدولة، الرمز ISO (مثل DZ, TN, ZA)...', 'Rechercher par nom, code ISO...', 'Search country, ISO code...') }}"
                    class="w-full pr-10 pl-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#24BDC3] transition">
            </div>

            {{-- Status Filter & View Mode --}}
            <div class="flex items-center gap-3">
                <select wire:model.live="filterStatus"
                    class="px-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#24BDC3] cursor-pointer">
                    <option value="">{{ $t('جميع الحالات', 'Tous les Statuts', 'All Statuses') }}</option>
                    <option value="1">{{ $t('دول نشطة ومشاركة (Active)', 'Pays Actifs', 'Active') }}</option>
                    <option value="0">{{ $t('دول غير نشطة (Inactive)', 'Pays Inactifs', 'Inactive') }}</option>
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
                            <th class="px-5 py-4 text-center">{{ $t('الرمز ISO', 'Code ISO', 'ISO Code') }}</th>
                            <th class="px-5 py-4">{{ $t('اسم الدولة والوفد', 'Nom du Pays / Délégation', 'Country Name') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('القارة', 'Continent', 'Continent') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الأعضاء والمسجلين', 'Délégués Inscrits', 'Registered Members') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('حالة المشاركة', 'Statut', 'Active Status') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الإجراءات', 'Actions', 'Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($countries as $c)
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-900/60 transition group">
                                
                                {{-- ISO Code & Flag --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        @if($c->flag_emoji)
                                            <span class="text-base">{{ $c->flag_emoji }}</span>
                                        @endif
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-black font-mono bg-[#052D48] text-[#24BDC3] dark:bg-[#24BDC3]/10 dark:text-[#24BDC3] border border-[#24BDC3]/30">
                                            {{ $c->code ?: '—' }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Country Name --}}
                                <td class="px-5 py-4">
                                    <div class="space-y-0.5">
                                        <button wire:click="openDrawer({{ $c->id }})" class="font-black text-sm text-[#052D48] dark:text-white hover:text-[#24BDC3] transition text-right">
                                            {{ $c->name_ar }}
                                        </button>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">
                                            {{ $c->name_fr }} @if($c->name_en) • {{ $c->name_en }} @endif
                                        </p>
                                    </div>
                                </td>

                                {{-- Continent --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                                        {{ $c->continent ?: 'أفريقيا' }}
                                    </span>
                                </td>

                                {{-- Registered Members --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-slate-100 dark:bg-slate-800 text-[#052D48] dark:text-slate-200 font-bold text-xs">
                                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                        <span class="font-mono font-black text-sm">{{ $c->registrations_count }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $t('مشارك', 'Membres', 'Members') }}</span>
                                    </span>
                                </td>

                                {{-- Active Switch --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <button wire:click="toggleActive({{ $c->id }})"
                                        class="px-3 py-1.5 rounded-xl text-xs font-black transition flex items-center justify-center gap-1.5 mx-auto cursor-pointer {{ $c->is_active ? 'bg-emerald-600 text-white shadow-md hover:bg-emerald-700' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400 hover:bg-slate-200' }}">
                                        @if($c->is_active)
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $t('نشطة ومشاركة', 'Active', 'Active') }}</span>
                                        @else
                                            <span>{{ $t('تفعيل المشاركة', 'Activer', 'Activate') }}</span>
                                        @endif
                                    </button>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- View Details --}}
                                        <button wire:click="openDrawer({{ $c->id }})" class="p-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 transition cursor-pointer" title="{{ $t('عرض البيانات التفصيلية', 'Détails', 'Details') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>

                                        {{-- Edit --}}
                                        <button wire:click="openEdit({{ $c->id }})" class="p-2 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100 transition cursor-pointer" title="{{ $t('تعديل', 'Modifier', 'Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        {{-- Delete --}}
                                        <button wire:click="confirmDelete({{ $c->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف', 'Supprimer', 'Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-400 font-medium">
                                    <div class="max-w-xs mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد دول أو وفود مطابقة للبحث', 'Aucun pays trouvé', 'No countries found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($countries->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $countries->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODE B — GRID CARDS VIEW
    ══════════════════════════════════════ --}}
    @if($viewMode === 'grid')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($countries as $c)
                <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                    
                    {{-- Card Header --}}
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-black font-mono bg-[#052D48] text-[#24BDC3] dark:bg-[#24BDC3]/10 dark:text-[#24BDC3] border border-[#24BDC3]/30">
                                @if($c->flag_emoji) <span>{{ $c->flag_emoji }}</span> @endif
                                <span>{{ $c->code ?: 'ISO' }}</span>
                            </span>

                            @if($c->is_active)
                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-black bg-emerald-600 text-white shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    <span>{{ $t('مشاركة نشطة', 'Active', 'Active') }}</span>
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-500">
                                    {{ $t('غير نشطة', 'Inactive', 'Inactive') }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white group-hover:text-[#24BDC3] transition">
                                {{ $c->name_ar }}
                            </h3>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-1">
                                {{ $c->name_fr }}
                            </p>
                        </div>

                        {{-- Details Badges --}}
                        <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('الأعضاء المعتمدين', 'Délégués', 'Delegates') }}</span>
                                <span class="text-sm font-black text-[#24BDC3] font-mono mt-0.5 block">
                                    {{ $c->registrations_count }} {{ $t('عضو', 'Membres', 'Members') }}
                                </span>
                            </div>

                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('القارة', 'Continent', 'Continent') }}</span>
                                <span class="text-xs font-bold text-slate-800 dark:text-slate-200 mt-0.5 block">
                                    {{ $c->continent ?: 'أفريقيا' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer Actions --}}
                    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                        <button wire:click="openDrawer({{ $c->id }})" class="px-4 py-2 rounded-xl bg-[#052D48] text-white hover:bg-[#24BDC3] hover:text-[#031424] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>{{ $t('التفاصيل', 'Détails', 'Details') }}</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <button wire:click="openEdit({{ $c->id }})" class="p-2 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 hover:bg-amber-100 transition cursor-pointer" title="{{ $t('تعديل', 'Modifier', 'Edit') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                            <button wire:click="confirmDelete({{ $c->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف', 'Supprimer', 'Delete') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-[#031424] rounded-3xl p-12 text-center text-slate-400">
                    <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد دول مسجلة حالياً', 'Aucun pays enregistré', 'No countries available') }}</p>
                </div>
            @endforelse
        </div>

        @if($countries->hasPages())
            <div class="mt-6">
                {{ $countries->links() }}
            </div>
        @endif
    @endif


    {{-- ══════════════════════════════════════
         MODAL 1 — CREATE / EDIT COUNTRY MODAL
    ══════════════════════════════════════ --}}
    @if($formOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md overflow-y-auto">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative my-8">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                        </div>
                        <h3 class="text-base font-black text-[#052D48] dark:text-white">
                            {{ $isEditing ? $t('تعديل بيانات الدولة / الوفد', 'Modifier le Pays', 'Edit Country') : $t('إضافة دولة ووفد جديد', 'Nouveau Pays Officiel', 'Add New Official Country') }}
                        </h3>
                    </div>
                    <button wire:click="$set('formOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Form Fields --}}
                <div class="space-y-4 text-xs font-bold">
                    
                    {{-- Row 1: Name Arabic & French --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('اسم الدولة (بالعربية) *', 'Nom (Arabe) *', 'Arabic Name *') }}</label>
                            <input wire:model="name_ar" type="text" placeholder="مثال: الجزائر"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                            @error('name_ar') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('اسم الدولة (بالفرنسية) *', 'Nom (Français) *', 'French Name *') }}</label>
                            <input wire:model="name_fr" type="text" placeholder="Ex: Algérie"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]">
                            @error('name_fr') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Row 2: ISO Code & Flag Emoji --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الرمز ISO2 (رمز الدولة)', 'Code ISO2', 'ISO Code') }}</label>
                            <input wire:model="code" type="text" placeholder="DZ"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        </div>

                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('رمز العلم (Emoji)', 'Drapeau Emoji', 'Flag Emoji') }}</label>
                            <input wire:model="flag_emoji" type="text" placeholder="🇩🇿"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        </div>
                    </div>

                    {{-- Row 3: Continent & English Name --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('القارة', 'Continent', 'Continent') }}</label>
                            <input wire:model="continent" type="text" placeholder="أفريقيا"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        </div>

                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('اسم الدولة (بالإنجليزية)', 'Nom (Anglais)', 'English Name') }}</label>
                            <input wire:model="name_en" type="text" placeholder="Ex: Algeria"
                                class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]">
                        </div>
                    </div>

                    {{-- Row 4: Active Switch --}}
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('تحديد كدولة مشاركة ونشطة', 'Définir comme Pays Actif', 'Set as Active Country') }}</span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $t('تتيح للمرشحين والوفد التسجيل تحت اسم هذه الدولة.', 'Permet aux délégués de s\'inscrire sous ce pays.', 'Allows delegates to register under this country.') }}</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-slate-600 peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('formOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="save" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg hover:shadow-xl transition cursor-pointer">
                        {{ $isEditing ? $t('تحديث البيانات', 'Mettre à jour', 'Update Country') : $t('حفظ الدولة والوفد', 'Enregistrer', 'Save Country') }}
                    </button>
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 2 — VIEW COUNTRY DOSSIER POPUP
    ══════════════════════════════════════ --}}
    @if($drawerOpen && $selected)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative overflow-hidden">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $selected->name_ar }}
                            </h3>
                            <p class="text-xs font-mono font-bold text-[#24BDC3]">{{ $selected->name_fr }}</p>
                        </div>
                    </div>
                    <button wire:click="$set('drawerOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Content Details --}}
                <div class="space-y-4 text-xs font-bold">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('الرمز ISO2:', 'Code ISO2:', 'ISO Code:') }}</span>
                            <span class="text-sm font-black text-[#052D48] dark:text-white font-mono">{{ $selected->code ?: '—' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('القارة:', 'Continent:', 'Continent:') }}</span>
                            <span class="text-sm font-black text-purple-600 dark:text-purple-400">{{ $selected->continent ?: 'أفريقيا' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('حالة المشاركة:', 'Statut:', 'Status:') }}</span>
                            <span class="text-xs font-bold {{ $selected->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                {{ $selected->is_active ? $t('نشطة ومشاركة', 'Active', 'Active') : $t('غير نشطة', 'Inactive', 'Inactive') }}
                            </span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('الأعضاء المعتمدين:', 'Délégués:', 'Delegates:') }}</span>
                            <span class="text-xs font-bold text-[#24BDC3] font-mono text-sm">{{ $selected->registrations_count }} {{ $t('عضو', 'Membres', 'Members') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('drawerOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إغلاق', 'Fermer', 'Close') }}
                    </button>
                    <button wire:click="openEdit({{ $selected->id }})" class="px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تعديل البيانات', 'Modifier', 'Edit') }}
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
                    <h3 class="text-base font-black text-[#052D48] dark:text-white">{{ $t('تأكيد حذف الدولة', 'Confirmer la Suppression', 'Confirm Country Deletion') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ $t('هل أنت متأكد من حذف هذه الدولة والوفد من النظام؟', 'Voulez-vous supprimer ce pays ?', 'Are you sure you want to delete this country?') }}</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button wire:click="$set('deleteConfirmOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="deleteCountry" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تأكيد الحذف', 'Supprimer', 'Delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
