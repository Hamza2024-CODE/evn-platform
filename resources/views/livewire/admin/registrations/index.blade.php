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
                                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $reg->status === 'APPROVED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : ($reg->status === 'REJECTED' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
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

                                        @if($reg->status !== 'APPROVED')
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
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $reg->status === 'APPROVED' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300' : ($reg->status === 'REJECTED' ? 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300') }}">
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

                            <div class="flex items-center gap-2">
                                <button wire:click="openRegistrationView({{ $reg->id }})" class="px-3 py-1.5 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 font-bold text-xs hover:bg-blue-100 transition cursor-pointer">
                                    {{ $t('التفاصيل', 'Détails', 'Details') }}
                                </button>
                                <button wire:click="openEditModal({{ $reg->id }})" class="px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 font-bold text-xs hover:bg-amber-100 transition cursor-pointer">
                                    {{ $t('تعديل', 'Modifier', 'Edit') }}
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
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative overflow-hidden">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $t('ملف الاعتماد والمعلومات التفصيلية', 'Dossier d\'Accréditation Complète', 'Complete Accreditation Dossier') }}
                            </h3>
                            <p class="text-xs font-mono font-bold text-[#24BDC3]">REG-{{ $selectedReg->id }}</p>
                        </div>
                    </div>
                    <button wire:click="$set('viewModalOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl">✕</button>
                </div>

                {{-- Body Info --}}
                <div class="space-y-4 text-xs font-bold">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ $t('الاسم واللقب (عربي):', 'Nom Complèt (Arabe):', 'Full Name (Arabic):') }}</span>
                            <span class="text-sm font-black text-[#052D48] dark:text-white">{{ $selectedReg->participant?->first_name_ar }} {{ $selectedReg->participant?->last_name_ar }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ $t('الاسم واللقب (لاتيني):', 'Nom Complèt (Latin):', 'Full Name (Latin):') }}</span>
                            <span class="text-sm font-black text-[#052D48] dark:text-white">{{ $selectedReg->participant?->first_name_fr }} {{ $selectedReg->participant?->last_name_fr }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ $t('الدولة / الوفد:', 'Pays:', 'Country:') }}</span>
                            <span class="text-slate-800 dark:text-slate-200">{{ $selectedReg->country?->name_ar }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">{{ $t('الصفة والمهنة:', 'Rôle / Métier:', 'Capacity / Skill:') }}</span>
                            <span class="text-slate-800 dark:text-slate-200">{{ $selectedReg->job_title ?: ($selectedReg->skill?->name_ar ?? 'اعتماد عام') }}</span>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('viewModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50">
                        {{ $t('إغلاق', 'Fermer', 'Close') }}
                    </button>
                    @if($selectedReg->status !== 'APPROVED')
                        <button wire:click="approveRegistration({{ $selectedReg->id }})" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition">
                            {{ $t('الموافقة على الاعتماد', 'Approuver', 'Approve') }}
                        </button>
                    @endif
                </div>

            </div>
        </div>
    @endif

</div>
