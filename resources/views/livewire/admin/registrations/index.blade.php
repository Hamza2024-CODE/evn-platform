@php
    $t = function($ar, $fr, $en) {
        $locale = app()->getLocale();
        if ($locale === 'fr') return $fr;
        if ($locale === 'en') return $en;
        return $ar;
    };
@endphp

<div class="space-y-6 pb-16">

    {{-- ══════════════════════════════════════
         SECTION 1 — PAGE HEADER BANNER
    ══════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#052D48] via-[#042238] to-[#031424] p-6 sm:p-8 text-white shadow-2xl border border-white/10">
        <div class="absolute -top-24 -end-24 w-96 h-96 bg-[#24BDC3]/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -start-24 w-96 h-96 bg-[#052D48]/80 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 max-w-3xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[#24BDC3] text-xs font-black">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('مركز القيادة والاعتماد الرسمي', 'Centre d\'Accréditation Officiel', 'Official Accreditation Command Center') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">
                    {{ $t('سجل المشاركين وطلبات الاعتماد الموحدة', 'Registre Officiel des Inscriptions & Accréditations', 'Official Participants & Accreditation Registry') }}
                </h1>
                <p class="text-xs sm:text-sm text-blue-100/90 font-medium leading-relaxed">
                    {{ $t('إدارة شاملة لكافة طلبات الاعتماد، الفرز والتدقيق، طباعة البطاقات الأمنية والتصدير المباشر.', 'Gestion complète des demandes d\'accréditation, filtrage, impression des badges et export.', 'Comprehensive management of accreditation requests, filtering, badge printing, and exports.') }}
                </p>
            </div>

            {{-- Toolbar Actions --}}
            <div class="flex items-center gap-3 shrink-0 flex-wrap">
                <button wire:click="exportExcel" class="px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer border border-emerald-400/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('تصدير Excel / CSV', 'Exporter Excel', 'Export Excel') }}</span>
                </button>

                <a href="{{ route('admin.reports.ministry') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs shadow-lg transition flex items-center gap-2 border border-amber-300">
                    <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('تقرير الوزارة الرسمي (PDF)', 'Rapport Ministériel (PDF)', 'Official Ministry Report (PDF)') }}</span>
                </a>

                <a href="{{ route('admin.accreditations.print') }}" target="_blank" class="px-4 py-2.5 rounded-2xl bg-[#24BDC3] hover:bg-[#1fa9af] text-[#031424] font-black text-xs shadow-lg transition flex items-center gap-2 border border-white/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة البطاقات الجماعية', 'Impression Badges', 'Print All Badges') }}</span>
                </a>
            </div>
        </div>
    </div>


    {{-- ══════════════════════════════════════
         SECTION 2 — KPI STATS COUNTERS
    ══════════════════════════════════════ --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        
        <div class="p-4 sm:p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $t('إجمالي المسجلين', 'Total Inscrits', 'Total Registrations') }}</p>
                <p class="text-2xl font-black text-[#052D48] dark:text-white font-mono mt-1">{{ number_format($totalRegistrations) }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/30 text-[#052D48] dark:text-[#24BDC3] flex items-center justify-center font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>

        <div class="p-4 sm:p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $t('المقبولة', 'Approuvés', 'Approved') }}</p>
                <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono mt-1">{{ number_format($approvedCount) }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="p-4 sm:p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $t('قيد المراجعة', 'En Attente', 'Pending Review') }}</p>
                <p class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono mt-1">{{ number_format($pendingCount) }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

        <div class="p-4 sm:p-5 rounded-3xl bg-white dark:bg-[#031424] border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-500 dark:text-slate-400">{{ $t('المرفوضة', 'Refusés', 'Rejected') }}</p>
                <p class="text-2xl font-black text-rose-600 dark:text-rose-400 font-mono mt-1">{{ number_format($rejectedCount) }}</p>
            </div>
            <div class="w-10 h-10 rounded-2xl bg-rose-50 dark:bg-rose-900/30 text-rose-500 flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>

    </div>


    {{-- ══════════════════════════════════════
         SECTION 3 — CONTROLS & FILTER BAR
    ══════════════════════════════════════ --}}
    <div class="bg-white dark:bg-[#031424] p-5 sm:p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md space-y-4">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            {{-- Search Bar --}}
            <div class="relative flex-1">
                <div class="absolute inset-y-0 start-0 ps-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" 
                       placeholder="{{ $t('بحث بالاسم، رقم التسجيل، البريد، الهاتف، جواز السفر...', 'Rechercher par nom, code, email, pass...', 'Search by name, ID, email, phone...') }}"
                       class="w-full ps-10 pe-4 py-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#24BDC3]">
            </div>

            {{-- Display View Mode Toggle (Table vs Grid Cards) --}}
            <div class="flex items-center gap-2 bg-slate-100 dark:bg-slate-900 p-1.5 rounded-2xl border border-slate-200 dark:border-white/15 shrink-0">
                <button wire:click="setViewMode('table')" class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-1.5 cursor-pointer {{ $viewMode === 'table' ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>{{ $t('عرض جدول', 'Tableau', 'Table') }}</span>
                </button>
                <button wire:click="setViewMode('grid')" class="px-3.5 py-2 rounded-xl text-xs font-black transition flex items-center gap-1.5 cursor-pointer {{ $viewMode === 'grid' ? 'bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] shadow-md' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>{{ $t('عرض بطاقات', 'Cartes', 'Cards') }}</span>
                </button>
            </div>

        </div>

        {{-- Multi-Filters Select Dropdowns Row --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 border-t border-slate-100 dark:border-white/10">
            
            {{-- Filter by Role --}}
            <div>
                <select wire:model.live="filterRole" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white">
                    <option value="">{{ $t('كل الصفات والأدوار', 'Tous les Rôles', 'All Roles') }}</option>
                    <option value="COUNTRY_ADMIN">{{ $t('وزير / رئيس وفد رسمي', 'Ministre / Chef de Délégation', 'Minister / Head of Delegation') }}</option>
                    <option value="EXPERT">{{ $t('خبير ومحكّم تقني', 'Expert / Juge', 'Expert / Judge') }}</option>
                    <option value="COMPETITOR">{{ $t('متنافس ومشارك', 'Compétiteur', 'Competitor') }}</option>
                    <option value="MEDIA_MANAGER">{{ $t('صحفي وممثل إعلامي', 'Presse / Média', 'Press / Media') }}</option>
                    <option value="VISITOR">{{ $t('زائر مشارك', 'Visiteur', 'Visitor') }}</option>
                </select>
            </div>

            {{-- Filter by Status --}}
            <div>
                <select wire:model.live="filterStatus" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white">
                    <option value="">{{ $t('كل الحالات', 'Tous les Statuts', 'All Statuses') }}</option>
                    <option value="APPROVED">{{ $t('مقبول', 'Approuvé', 'Approved') }}</option>
                    <option value="PENDING">{{ $t('قيد الدراسة', 'En attente', 'Pending') }}</option>
                    <option value="UNDER_REVIEW">{{ $t('تحت التدقيق', 'En révision', 'Under Review') }}</option>
                    <option value="REJECTED">{{ $t('مرفوض', 'Refusé', 'Rejected') }}</option>
                </select>
            </div>

            {{-- Filter by Country --}}
            <div>
                <select wire:model.live="filterCountry" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white">
                    <option value="">{{ $t('كل الدول الأفريقية', 'Tous les Pays', 'All Countries') }}</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->id }}">{{ $c->name_ar }} ({{ $c->iso2 }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter by Skill --}}
            <div>
                <select wire:model.live="filterSkill" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white">
                    <option value="">{{ $t('كل التخصصات والمهارات', 'Toutes les Compétences', 'All Skills') }}</option>
                    @foreach($skills as $sk)
                        <option value="{{ $sk->id }}">{{ $sk->name_ar }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Filter by Edition --}}
            <div>
                <select wire:model.live="filterEdition" class="w-full p-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-white/15 text-xs font-bold text-[#052D48] dark:text-white">
                    <option value="">{{ $t('كل الدورات الرسمية', 'Toutes les Éditions', 'All Editions') }}</option>
                    @foreach($editions as $ed)
                        <option value="{{ $ed->id }}">{{ $ed->name_ar }} ({{ $ed->year }})</option>
                    @endforeach
                </select>
            </div>

        </div>

    </div>


    
    {{-- BULK ACTIONS FLOATING TOOLBAR --}}
    @if(count($selectedIds) > 0)
        <div class="p-4 rounded-2xl bg-[#052D48] text-white flex flex-wrap items-center justify-between gap-3 shadow-xl mb-4 border border-[#24BDC3]/30 animate-fade-in">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-xl bg-[#24BDC3] text-[#031424] font-black text-xs flex items-center justify-center font-mono">
                    {{ count($selectedIds) }}
                </span>
                <span class="text-xs font-bold">{{ $t('عناصر محددة', 'éléments sélectionnés', 'selected items') }}</span>
            </div>
            <div class="flex items-center gap-2">
                <button wire:click="approveSelected" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $t('قبول المحددين', 'Approuver la sélection', 'Approve Selected') }}</span>
                </button>
                <button wire:click="printSelected" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة الشارات للمحددين', 'Imprimer Badges', 'Print Selected') }}</span>
                </button>
                <button wire:click="deleteSelected" wire:confirm="{{ $t('هل أنت تأكد من رغبتك في حذف العناصر المحددة نهائياً؟', 'Voulez-vous vraiment supprimer les éléments sélectionnés ?', 'Are you sure you want to delete selected items?') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>{{ $t('حذف المحددين', 'Supprimer la sélection', 'Delete Selected') }}</span>
                </button>
            </div>
        </div>
    @endif

{{-- ══════════════════════════════════════
         SECTION 4 — DATA DISPLAY (TABLE / CARDS)
    ══════════════════════════════════════ --}}
    
    @if($viewMode === 'table')
        {{-- MODE A: TABLE VIEW --}}
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-start">
                    <thead>
                        <tr class="border-b border-slate-200 dark:border-white/10 bg-slate-50/80 dark:bg-slate-900/50 text-slate-500 dark:text-slate-400 font-extrabold uppercase text-[10px]">
                            <th class="py-3 px-3 text-center w-10">
    <input type="checkbox" wire:model.live="selectAll" class="rounded border-slate-300 dark:border-slate-700 text-[#24BDC3] focus:ring-[#24BDC3]">
</th>
<th class="py-3 px-4 text-start">{{ $t('المشارك / المسجل', 'Participant', 'Participant') }}</th>
                            <th class="py-3 px-4 text-start">{{ $t('الدولة / الوفد', 'Pays', 'Country') }}</th>
                            <th class="py-3 px-4 text-start">{{ $t('الصفة / التخصص', 'الصفة / Compétence', 'Capacity / Skill') }}</th>
                            <th class="py-3 px-4 text-start">{{ $t('الحالة', 'Statut', 'Status') }}</th>
                            <th class="py-3 px-4 text-start">{{ $t('التاريخ', 'Date', 'Date') }}</th>
                            <th class="py-3 px-4 text-end">{{ $t('الإجراءات', 'Actions', 'Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-white/5 font-semibold">
                        @forelse($registrations as $reg)
                            @php
                                $fullName = trim(($reg->participant?->first_name_ar ?? '') . ' ' . ($reg->participant?->last_name_ar ?? ''));
                                if (!$fullName) {
                                    $fullName = trim(($reg->participant?->first_name_fr ?? '') . ' ' . ($reg->participant?->last_name_fr ?? ''));
                                }
                                if (!$fullName) {
                                    $fullName = $reg->user?->name ?? 'مشارك غير معرّف';
                                }
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition">
                                <td class="py-3.5 px-3 text-center">
                                    <input type="checkbox" wire:model.live="selectedIds" value="{{ $reg->id }}" class="rounded border-slate-300 dark:border-slate-700 text-[#24BDC3] focus:ring-[#24BDC3]">
                                </td>
                                {{-- Participant Info --}}
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0">
                                            <img src="{{ $reg->photo_url ?: ($reg->user?->avatar_url ?: asset('images/au_logo.png')) }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <span class="font-black text-[#052D48] dark:text-white block leading-snug">{{ $fullName }}</span>
                                            <span class="text-[10px] font-mono text-slate-400 block mt-0.5">REG-{{ $reg->id }} · {{ $reg->participant?->email ?? $reg->user?->email }}</span>
                                        </div>
                                    </div>
                                </td>

                                {{-- Country --}}
                                <td class="py-3.5 px-4">
                                    <span class="font-extrabold text-slate-700 dark:text-slate-200">
                                        {{ $reg->country?->name_ar ?? 'الجزائر' }}
                                    </span>
                                </td>

                                {{-- Capacity / Skill --}}
                                <td class="py-3.5 px-4 text-slate-600 dark:text-slate-300">
                                    <span class="font-bold block">{{ $reg->job_title ?: ($reg->skill?->name_ar ?? 'اعتماد رسمي عام') }}</span>
                                    @if($reg->organization_name)
                                        <span class="text-[10px] text-slate-400 block">{{ $reg->organization_name }}</span>
                                    @endif
                                </td>

                                {{-- Status --}}
                                <td class="py-3.5 px-4">
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ ($reg->status?->value ?? $reg->status) === 'APPROVED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : (($reg->status?->value ?? $reg->status) === 'REJECTED' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
                                        {{ $reg->status }}
                                    </span>
                                </td>

                                {{-- Date --}}
                                <td class="py-3.5 px-4 text-slate-400 font-mono text-[11px]">
                                    {{ $reg->created_at?->format('Y-m-d') }}
                                </td>

                                {{-- Actions --}}
                                <td class="py-3.5 px-4 text-end">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <button wire:click="openRegistrationView({{ $reg->id }})" class="p-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 transition cursor-pointer" title="{{ $t('عرض التفاصيل', 'Détails', 'Details') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>
                                        
                                        <button wire:click="openEditModal({{ $reg->id }})" class="p-2 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 hover:bg-amber-100 transition cursor-pointer" title="{{ $t('تعديل البيانات', 'Modifier', 'Edit') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>

                                        <button wire:click="confirmDelete({{ $reg->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف التسجيل', 'Supprimer', 'Delete') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>

                                        @if(($reg->status?->value ?? $reg->status) !== 'APPROVED')
                                            <button wire:click="approveRegistration({{ $reg->id }})" class="p-2 rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 hover:bg-emerald-100 transition cursor-pointer" title="{{ $t('قبول الاعتماد', 'Approuver', 'Approve') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-400 font-bold">
                                    {{ $t('لا توجد نتائج مطابقة للبحث أو التصفية الحالية', 'Aucun résultat', 'No matching results found') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($registrations->hasPages())
                <div class="p-4 border-t border-slate-200 dark:border-white/10">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    @else
        {{-- MODE B: CARDS GRID VIEW --}}
        <div class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($registrations as $reg)
                    @php
                        $fullName = trim(($reg->participant?->first_name_ar ?? '') . ' ' . ($reg->participant?->last_name_ar ?? ''));
                        if (!$fullName) {
                            $fullName = trim(($reg->participant?->first_name_fr ?? '') . ' ' . ($reg->participant?->last_name_fr ?? ''));
                        }
                        if (!$fullName) {
                            $fullName = $reg->user?->name ?? 'مشارك غير معرّف';
                        }
                    @endphp
                    <div class="bg-white dark:bg-[#031424] p-6 rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30 shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between space-y-4">
                        
                        <div class="space-y-4">
                            {{-- Top Status Pill & ID --}}
                            <div class="flex items-center justify-between">
                                <span class="font-mono text-xs font-black text-[#24BDC3]">REG-{{ $reg->id }}</span>
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ ($reg->status?->value ?? $reg->status) === 'APPROVED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : (($reg->status?->value ?? $reg->status) === 'REJECTED' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
                                    {{ $reg->status }}
                                </span>
                            </div>

                            {{-- Avatar & Name --}}
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 overflow-hidden shrink-0 shadow-sm">
                                    <img src="{{ $reg->photo_url ?: ($reg->user?->avatar_url ?: asset('images/au_logo.png')) }}" alt="{{ $fullName }}" class="w-full h-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-black text-sm text-[#052D48] dark:text-white truncate">{{ $fullName }}</h3>
                                    <p class="text-xs font-extrabold text-[#24BDC3] truncate mt-0.5">{{ $reg->country?->name_ar ?? 'الجزائر' }}</p>
                                    <p class="text-[11px] font-bold text-slate-400 truncate mt-0.5">{{ $reg->job_title ?: ($reg->skill?->name_ar ?? 'اعتماد عام') }}</p>
                                </div>
                            </div>
                        </div>

                        {{-- Footer Actions --}}
                        <div class="pt-4 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs">
                            <span class="text-[10px] font-mono text-slate-400 font-bold">{{ $reg->created_at?->format('Y-m-d') }}</span>

                            <div class="flex items-center gap-1.5">
                                <button wire:click="openRegistrationView({{ $reg->id }})" class="px-2.5 py-1.5 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-bold text-xs hover:bg-blue-100 transition cursor-pointer">
                                    {{ $t('التفاصيل', 'Détails', 'Details') }}
                                </button>
                                <button wire:click="openEditModal({{ $reg->id }})" class="px-2.5 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 font-bold text-xs hover:bg-amber-100 transition cursor-pointer">
                                    {{ $t('تعديل', 'Modifier', 'Edit') }}
                                </button>
                                <button wire:click="confirmDelete({{ $reg->id }})" class="px-2.5 py-1.5 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 font-bold text-xs hover:bg-rose-100 transition cursor-pointer">
                                    {{ $t('حذف', 'Supprimer', 'Delete') }}
                                </button>
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 font-bold">
                        {{ $t('لا توجد نتائج مطابقة للبحث أو التصفية الحالية', 'Aucun résultat', 'No matching results found') }}
                    </div>
                @endforelse
            </div>

            @if($registrations->hasPages())
                <div class="p-4 bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/90 dark:border-[#24BDC3]/30">
                    {{ $registrations->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 1 — VIEW DETAILS DOSSIER POPUP
    ══════════════════════════════════════ --}}
    @if($viewModalOpen && $selectedReg)
        @php
            $photoUrl = $selectedReg->photo_url;
            
            $passportPath = $selectedReg->passport_pdf_path;
            $passportDoc = $selectedReg->documents?->firstWhere("document_type", "PASSPORT") ?? $selectedReg->documents?->firstWhere("document_type", "passport");
            $passportUrl = $passportPath ? \App\Models\Registration::resolveFileUrl($passportPath) : ($passportDoc ? \App\Models\Registration::resolveFileUrl($passportDoc->file_path) : null);

            $nationalIdPath = $selectedReg->national_id_pdf_path;
            $nationalIdDoc = $selectedReg->documents?->firstWhere("document_type", "NATIONAL_ID") ?? $selectedReg->documents?->firstWhere("document_type", "ID_CARD") ?? $selectedReg->documents?->firstWhere("document_type", "id_card");
            $nationalIdUrl = $nationalIdPath ? \App\Models\Registration::resolveFileUrl($nationalIdPath) : ($nationalIdDoc ? \App\Models\Registration::resolveFileUrl($nationalIdDoc->file_path) : null);
        @endphp

        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md overflow-y-auto">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-3xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative my-8 max-h-[90vh] overflow-y-auto">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $t('ملف الاعتماد والمعلومات التفصيلية الكاملة', "Dossier d'Accréditation Complète", 'Complete Accreditation Dossier') }}
                            </h3>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-xs font-mono font-bold text-[#24BDC3]">REG-{{ $selectedReg->id }}</span>
                                <span class="text-xs text-slate-400">•</span>
                                <span class="text-xs font-mono font-bold text-slate-500">{{ $selectedReg->registration_number }}</span>
                            </div>
                        </div>
                    </div>
                    <button wire:click="$set('viewModalOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Participant Profile Identity Card --}}
                <div class="p-5 rounded-3xl bg-gradient-to-r from-slate-50 to-blue-50/40 dark:from-slate-900/90 dark:to-[#052D48]/80 border border-slate-200/80 dark:border-[#24BDC3]/20 flex flex-col sm:flex-row items-center sm:items-start gap-5">
                    
                    {{-- Personal Photo Avatar --}}
                    <div class="relative group shrink-0">
                        <img src="{{ $photoUrl }}" alt="Photo" class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl object-cover shadow-lg border-2 border-white dark:border-[#24BDC3]">
                        <button wire:click="openDocPreview('{{ $photoUrl }}', '{{ $t("الصورة الشخصية الرسمية", "Photo Officielle", "Official Photo") }}')" class="absolute inset-0 bg-slate-950/40 rounded-2xl opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>

                    {{-- Main Info --}}
                    <div class="flex-1 space-y-2 text-center sm:text-right">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <h2 class="text-lg font-black text-[#052D48] dark:text-white">
                                {{ $selectedReg->participant?->first_name_ar }} {{ $selectedReg->participant?->last_name_ar }}
                            </h2>
                            @if($selectedReg->participant?->first_name_fr)
                                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">({{ $selectedReg->participant?->first_name_fr }} {{ $selectedReg->participant?->last_name_fr }})</span>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs">
                            <span class="px-3 py-1 rounded-xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black">
                                {{ $selectedReg->job_title ?: ($selectedReg->skill?->name_ar ?? 'اعتماد عام') }}
                            </span>
                            @if($selectedReg->country)
                                <span class="px-3 py-1 rounded-xl bg-slate-200 dark:bg-slate-800 text-slate-800 dark:text-slate-200 font-bold flex items-center gap-1.5">
                                    <span>{{ $selectedReg->country->flag_emoji ?? '' }}</span>
                                    <span>{{ $selectedReg->country->name_ar }}</span>
                                </span>
                            @endif
                        </div>

                        <div class="pt-1 flex flex-wrap items-center justify-center sm:justify-start gap-4 text-xs font-bold text-slate-600 dark:text-slate-300">
                            @if($selectedReg->participant?->phone)
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span dir="ltr">{{ $selectedReg->participant?->phone }}</span>
                                </span>
                            @endif
                            @if($selectedReg->participant?->email || $selectedReg->user?->email)
                                <span class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span>{{ $selectedReg->participant?->email ?? $selectedReg->user?->email }}</span>
                                </span>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Personal & Organization Details Grid --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-bold">
                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ $t('الجنس:', 'Genre:', 'Gender:') }}</span>
                        <span class="text-slate-800 dark:text-slate-200 font-black mt-0.5 block">
                            {{ $selectedReg->participant?->gender === 'M' ? 'ذكر (Male)' : ($selectedReg->participant?->gender === 'F' ? 'أنثى (Female)' : '—') }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ $t('تاريخ الميلاد:', 'Date de Naissance:', 'Date of Birth:') }}</span>
                        <span class="text-slate-800 dark:text-slate-200 font-mono font-black mt-0.5 block">
                            {{ $selectedReg->participant?->date_of_birth ? \Carbon\Carbon::parse($selectedReg->participant->date_of_birth)->format('Y-m-d') : '—' }}
                        </span>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <span class="text-slate-400 block text-[10px] uppercase">{{ $t('الهيئة / المؤسسة:', 'Organisation:', 'Organization:') }}</span>
                        <span class="text-slate-800 dark:text-slate-200 font-black mt-0.5 block">
                            {{ $selectedReg->organization_name ?: ($selectedReg->participant?->organization?->name_ar ?? '—') }}
                        </span>
                    </div>
                </div>

                {{-- ══════════════════════════════════════
                     OFFICIAL IDENTIFICATION DOCUMENTS SECTION
                ══════════════════════════════════════ --}}
                <div class="space-y-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <h4 class="text-xs font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                        <span>{{ $t('وثائق الهوية الرسمية (جواز السفر وبطاقة التعريف)', "Documents d'Identité Officiels", 'Official Identity Documents') }}</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        
                        {{-- 1. PASSPORT CARD & DOCUMENT --}}
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-[#052D48] dark:text-white flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                    <span>{{ $t('جواز السفر (Passport)', 'Passeport', 'Passport') }}</span>
                                </span>
                                @if($passportUrl)
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 font-bold text-[10px]">{{ $t('مرفق', 'Attaché', 'Attached') }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-slate-200 dark:bg-slate-800 text-slate-500 font-bold text-[10px]">{{ $t('غير مرفق', 'Non fourni', 'Missing') }}</span>
                                @endif
                            </div>

                            <div class="space-y-1 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">{{ $t('رقم الجواز:', 'N° Passeport:', 'Passport No:') }}</span>
                                    <span class="font-mono font-black text-[#052D48] dark:text-white">{{ $selectedReg->participant?->passport_number ?: '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">{{ $t('تاريخ الانتهاء:', 'Expiration:', 'Expiry Date:') }}</span>
                                    <span class="font-mono font-bold text-slate-700 dark:text-slate-300">{{ $selectedReg->participant?->passport_expiry ?: '—' }}</span>
                                </div>
                            </div>

                            @if($passportUrl)
                                <button wire:click="openDocPreview('{{ $passportUrl }}', '{{ $t("وثيقة جواز السفر", "Passeport", "Passport Document") }} - {{ $selectedReg->participant?->first_name_ar }}')" class="w-full py-2 px-3 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-400/30 font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>{{ $t('معاينة جواز السفر داخل التطبيق', 'Aperçu du Passeport', 'In-App Passport Preview') }}</span>
                                </button>
                            @endif
                        </div>

                        {{-- 2. NATIONAL ID CARD & DOCUMENT --}}
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-[#052D48] dark:text-white flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/></svg>
                                    <span>{{ $t('بطاقة التعريف الوطنية (National ID)', "Carte d'Identité", 'National ID Card') }}</span>
                                </span>
                                @if($nationalIdUrl)
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 font-bold text-[10px]">{{ $t('مرفق', 'Attaché', 'Attached') }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-slate-200 dark:bg-slate-800 text-slate-500 font-bold text-[10px]">{{ $t('غير مرفق', 'Non fourni', 'Missing') }}</span>
                                @endif
                            </div>

                            <div class="space-y-1 text-xs">
                                <div class="flex justify-between">
                                    <span class="text-slate-400">{{ $t('رقم بطاقة التعريف:', 'N° CNI:', 'National ID No:') }}</span>
                                    <span class="font-mono font-black text-[#052D48] dark:text-white">{{ $selectedReg->participant?->national_id ?: '—' }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">{{ $t('الحالة:', 'Statut:', 'Status:') }}</span>
                                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $nationalIdUrl ? 'موثقة' : 'قيد الاستكمال' }}</span>
                                </div>
                            </div>

                            @if($nationalIdUrl)
                                <button wire:click="openDocPreview('{{ $nationalIdUrl }}', '{{ $t("بطاقة التعريف الوطنية", "Carte d'Identité", "National ID Card") }} - {{ $selectedReg->participant?->first_name_ar }}')" class="w-full py-2 px-3 rounded-xl bg-blue-500/10 hover:bg-blue-500/20 text-blue-700 dark:text-blue-300 border border-blue-400/30 font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    <span>{{ $t('معاينة بطاقة التعريف داخل التطبيق', 'Aperçu de la CNI', 'In-App ID Card Preview') }}</span>
                                </button>
                            @endif
                        </div>

                    </div>

                    {{-- 3. OTHER ATTACHED DOCUMENTS --}}
                    @if($selectedReg->documents && $selectedReg->documents->isNotEmpty())
                        <div class="pt-2 space-y-2">
                            <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">{{ $t('الوثائق والملفات المرفقة الأخرى:', 'Autres Documents Attachés:', 'Other Attached Files:') }}</span>
                            <div class="flex flex-wrap gap-2">
                                @foreach($selectedReg->documents as $doc)
                                    @php
                                        $docUrl = \App\Models\Registration::resolveFileUrl($doc->file_path);
                                    @endphp
                                    <button wire:click="openDocPreview('{{ $docUrl }}', '{{ $doc->original_name ?: $doc->document_type }}')" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 text-xs font-bold flex items-center gap-2 border border-slate-200 dark:border-slate-700 transition cursor-pointer">
                                        <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                        <span>{{ $doc->original_name ?: $doc->document_type }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Actions Footer --}}
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    
                    <a href="/panel/accreditations/print-badge/{{ $selectedReg->id }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-[#052D48] text-white hover:bg-[#24BDC3] hover:text-[#031424] font-black text-xs shadow-md transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>{{ $t('طباعة الشارة الرسمية (Badge)', 'Imprimer Badge', 'Print Badge') }}</span>
                    </a>

                    <div class="flex items-center gap-2">
                        <button wire:click="$set('viewModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                            {{ $t('إغلاق', 'Fermer', 'Close') }}
                        </button>
                        @if(($selectedReg->status?->value ?? $selectedReg->status) !== 'APPROVED')
                            <button wire:click="approveRegistration({{ $selectedReg->id }})" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                                {{ $t('الموافقة على الاعتماد', 'Approuver', 'Approve') }}
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    @endif



    {{-- ══════════════════════════════════════
         MODAL — IN-APP DOCUMENT LIGHTBOX VIEWER
    ══════════════════════════════════════ --}}
    @if($previewDocModalOpen && $previewDocUrl)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-lg">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-4xl w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative overflow-hidden flex flex-col max-h-[90vh]">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#052D48] dark:text-white">
                                {{ $previewDocTitle ?: $t('معاينة الوثيقة والمستند', 'Aperçu du Document', 'Document Preview') }}
                            </h3>
                            <p class="text-[11px] font-mono text-[#24BDC3] font-bold">{{ $t('معاينة تفاعلية داخل المنظومة بدون خروج', "Aperçu interactif dans l'application", 'Interactive In-App Preview') }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ $previewDocUrl }}" download target="_blank" class="px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 text-slate-700 dark:text-slate-300 font-bold text-xs flex items-center gap-1.5 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>{{ $t('تحميل الوثيقة', 'Télécharger', 'Download') }}</span>
                        </a>
                        <button wire:click="closeDocPreview" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer p-1">✕</button>
                    </div>
                </div>

                {{-- Content Body --}}
                <div class="flex-1 overflow-auto rounded-2xl bg-slate-100 dark:bg-slate-900/90 border border-slate-200 dark:border-slate-800 p-2 flex items-center justify-center min-h-[400px]">
                    @if($previewDocType === 'pdf')
                        <iframe src="{{ $previewDocUrl }}" class="w-full h-[65vh] rounded-xl border-0 bg-white"></iframe>
                    @else
                        <div class="max-h-[65vh] overflow-auto p-2 flex items-center justify-center w-full">
                            <img src="{{ $previewDocUrl }}" alt="Document" class="max-h-[60vh] max-w-full rounded-xl object-contain shadow-2xl border border-white/20">
                        </div>
                    @endif
                </div>

            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════
         MODAL 2 — EDIT REGISTRATION DETAILS
    ══════════════════════════════════════ --}}
    @if($editModalOpen)
        <div class="fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md overflow-y-auto">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative my-8 max-h-[90vh] overflow-y-auto">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $t('تعديل بيانات التسجيل والاعتماد', "Modifier le Dossier d'Inscrit", 'Edit Registration Dossier') }}
                            </h3>
                            <p class="text-xs text-[#24BDC3] font-bold font-mono mt-0.5">ID: REG-{{ $editRegistrationId }}</p>
                        </div>
                    </div>
                    <button wire:click="$set('editModalOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Form Fields --}}
                <div class="space-y-4">
                    
                    {{-- Names in Arabic --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('الاسم (بالعربية)', 'Prénom (Arabe)', 'First Name (Arabic)') }}</label>
                            <input type="text" wire:model="editFirstNameAr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('اللقب (بالعربية)', 'Nom (Arabe)', 'Last Name (Arabic)') }}</label>
                            <input type="text" wire:model="editLastNameAr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                    </div>

                    {{-- Names in French / English --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('الاسم (باللاتينية / French)', 'Prénom (Latin)', 'First Name (Latin)') }}</label>
                            <input type="text" wire:model="editFirstNameFr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('اللقب (باللاتينية / French)', 'Nom (Latin)', 'Last Name (Latin)') }}</label>
                            <input type="text" wire:model="editLastNameFr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                    </div>

                    {{-- Email & Phone --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('البريد الإلكتروني', 'Email', 'Email Address') }}</label>
                            <input type="email" wire:model="editEmail" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('رقم الهاتف', 'Téléphone', 'Phone Number') }}</label>
                            <input type="text" wire:model="editPhone" dir="ltr" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                    </div>

                    {{-- Job Title / Capacity & Organization --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('الصفة / الوظيفة', 'Fonction / Qualité', 'Capacity / Job Title') }}</label>
                            <input type="text" wire:model="editCapacityTitle" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('الهيئة / المؤسسة', 'Organisme / Institution', 'Organization / Entity') }}</label>
                            <input type="text" wire:model="editOrganizationName" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                        </div>
                    </div>

                    {{-- Country & Skill --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('الدولة / الوفد', 'Pays / Délégation', 'Country / Delegation') }}</label>
                            <select wire:model="editCountryId" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                                <option value="">{{ $t('-- اختر الدولة --', '-- Choisir le pays --', '-- Select Country --') }}</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c->id }}">{{ $c->name_ar }} ({{ $c->iso2 }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('التخصص / المهارة', 'Compétence / Discipline', 'Skill / Category') }}</label>
                            <select wire:model="editSkillId" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                                <option value="">{{ $t('-- اعتماد عام (بدون تخصص) --', '-- Accréditation Générale --', '-- General Accreditation --') }}</option>
                                @foreach($skills as $sk)
                                    <option value="{{ $sk->id }}">{{ $sk->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('حالة الاعتماد', 'Statut de Validation', 'Accreditation Status') }}</label>
                        <select wire:model="editStatus" class="w-full px-4 py-2.5 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-[#24BDC3] focus:outline-none">
                            @foreach($statuses as $st)
                                <option value="{{ $st->value }}">{{ $st->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Files: Photo & Document --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100 dark:border-white/10">
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('تحديث الصورة الشخصية الرسمية', 'Changer Photo Officielle', 'Update Official Photo') }}</label>
                            <input type="file" wire:model="newPhotoFile" accept="image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#052D48] file:text-white hover:file:bg-[#24BDC3] hover:file:text-[#031424]">
                            @if($newPhotoFile)
                                <p class="text-[10px] text-emerald-500 font-bold mt-1">✓ {{ $t('تم اختيار صورة جديدة', 'Nouvelle photo sélectionnée', 'New photo selected') }}</p>
                            @endif
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('تحديث وثيقة الهوية (PDF/صورة)', "Changer Pièce d'Identité", 'Update ID Document') }}</label>
                            <input type="file" wire:model="newDocumentFile" accept=".pdf,image/*" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#052D48] file:text-white hover:file:bg-[#24BDC3] hover:file:text-[#031424]">
                            @if($newDocumentFile)
                                <p class="text-[10px] text-emerald-500 font-bold mt-1">✓ {{ $t('تم اختيار مستند جديد', 'Nouveau document sélectionné', 'New document selected') }}</p>
                            @endif
                        </div>
                    </div>

                </div>

                {{-- Footer Buttons --}}
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('editModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveRegistrationEdit" wire:loading.attr="disabled" class="px-6 py-2.5 rounded-xl bg-[#24BDC3] hover:bg-[#1fa9af] text-[#031424] font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer">
                        <svg wire:loading class="w-4 h-4 animate-spin text-[#031424]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>{{ $t('حفظ التعديلات', 'Enregistrer les modifications', 'Save Changes') }}</span>
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════
         MODAL 3 — DELETE REGISTRATION CONFIRM
    ══════════════════════════════════════ --}}
    @if($deleteConfirmOpen)
        <div class="fixed inset-0 z-[80] flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-6 shadow-2xl border border-rose-500/30 relative">
                
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-100 dark:bg-rose-900/40 text-rose-600 dark:text-rose-400 flex items-center justify-center font-black shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-rose-600 dark:text-rose-400">
                            {{ $t('تأكيد حذف التسجيل نهائياً', 'Confirmer la Suppression', 'Confirm Registration Deletion') }}
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-bold">
                            {{ $t('هل أنت تأكد من رغبتك في حذف هذا التسجيل والملفات المرفقة به نهائياً؟ لا يمكن التراجع عن هذا الإجراء.', 'Voulez-vous vraiment supprimer définitivement cet inscrit et ses documents ?', 'Are you sure you want to permanently delete this registration and attached documents?') }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('deleteConfirmOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 dark:hover:bg-slate-800 transition cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="deleteRegistration" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('نعم، حذف نهائياً', 'Oui, Supprimer', 'Yes, Delete Permanently') }}
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- ══════════════════════════════════════
         MODAL 4 — REJECT REGISTRATION
    ══════════════════════════════════════ --}}
    @if($rejectModalOpen)
        <div class="fixed inset-0 z-[80] flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-amber-500/30 relative">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-sm font-black text-amber-600 dark:text-amber-400">
                        {{ $t('رفض طلب الاعتماد', 'Refuser la Demande', 'Reject Accreditation Request') }}
                    </h3>
                    <button wire:click="$set('rejectModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-bold text-lg cursor-pointer">✕</button>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 dark:text-slate-300 mb-1">{{ $t('سبب الرفض (اختياري)', 'Motif du refus', 'Rejection Reason') }}</label>
                    <textarea wire:model="rejectionReason" rows="3" class="w-full p-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs font-bold text-[#052D48] dark:text-white focus:ring-2 focus:ring-amber-500 focus:outline-none" placeholder="{{ $t('اكتب سبب الرفض هنا...', 'Saisissez le motif...', 'Write reason here...') }}"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('rejectModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="rejectRegistration" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('تأكيد الرفض', 'Confirmer le Refus', 'Confirm Rejection') }}
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>
