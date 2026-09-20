@php
    $loc = app()->getLocale();
    $t = function($ar, $fr, $en) use ($loc) {
        return match($loc) {
            'fr' => $fr,
            'en' => $en,
            default => $ar,
        };
    };
@endphp

<div class="space-y-8 pb-12" x-data="{ selected: @entangle('selectedUsers') }">

    {{-- EXECUTIVE HERO HEADER --}}
    <div class="relative rounded-3xl bg-gradient-to-br from-[#052D48] via-[#031424] to-[#020B14] border border-slate-700/60 p-6 sm:p-8 shadow-2xl overflow-hidden text-white">
        {{-- Background Glow Accent --}}
        <div class="absolute -top-24 -end-24 w-72 h-72 bg-[#24BDC3]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#24BDC3]/20 border border-[#24BDC3]/40 text-[#24BDC3] flex items-center justify-center shrink-0 shadow-lg">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                </div>
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                            {{ $t('مركز طباعة وإصدار بطاقات الاعتماد والشارات الرسمية', 'Centre d\'Accréditation & Badges PVC', 'Accreditation & PVC Badges Command Center') }}
                        </h1>
                        <span class="px-3 py-1 rounded-full bg-[#24BDC3]/20 border border-[#24BDC3]/40 text-[#24BDC3] text-[10px] font-mono font-black uppercase">
                            LIVE PVC ENGINE
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 font-medium max-w-3xl leading-relaxed">
                        {{ $t('إدارة وطباعة بطاقات الاعتماد المشفرة بالـ QR لجميع الأدوار الرسمية: متنافسون، رؤساء وفود، حكام خبراء، إعلام، VIP، محاضرون، ومنظمون.', 'Gestion et impression des badges PVC sécurisés par QR Code pour toutes les catégories officielles.', 'Manage & print QR-verified PVC badges for all official forum roles & delegations.') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <button wire:click="openCreate()" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-black text-xs transition shadow-md flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ $t('إصدار شارة اعتماد جديدة', 'Émettre un Badge Custom', 'Issue Custom Badge') }}</span>
                </button>

                <a href="{{ route('admin.accreditations.batch-print', array_filter(['role' => $filterRole, 'country_id' => $filterCountry])) }}" target="_blank" class="px-6 py-3 rounded-2xl bg-[#24BDC3] text-[#031424] hover:bg-[#1faab0] font-black text-xs transition shadow-lg flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة جميع الشارات (Batch PVC Print)', 'Impression Groupée (All)', 'Batch Print All Badges') }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- SUCCESS NOTIFICATION --}}
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 dark:text-emerald-300 font-bold text-xs flex items-center justify-between shadow-md">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- 4 EXECUTIVE METRIC COUNTER CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        {{-- Total Accredited --}}
        <div class="bg-white dark:bg-[#031424] p-5 rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    {{ $t('إجمالي المسجلين المعتمدين', 'Inscriptions Accréditées', 'Total Accredited Members') }}
                </span>
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-500 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#052D48] dark:text-white">{{ number_format($totalBadges) }}</span>
                <span class="text-[10px] font-bold text-emerald-500">MEMBER</span>
            </div>
        </div>

        {{-- Active Badges --}}
        <div class="bg-white dark:bg-[#031424] p-5 rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    {{ $t('الشارات النشطة المصدرة', 'Badges Actifs Émis', 'Active Issued Badges') }}
                </span>
                <div class="w-10 h-10 rounded-xl bg-[#24BDC3]/10 text-[#24BDC3] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#052D48] dark:text-white">{{ number_format($activeBadges) }}</span>
                <span class="text-[10px] font-bold text-[#24BDC3]">ACTIVE</span>
            </div>
        </div>

        {{-- Covered Nations --}}
        <div class="bg-white dark:bg-[#031424] p-5 rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    {{ $t('الوفود والدول المشاركة', 'Délégations & Pays', 'Delegations & Nations') }}
                </span>
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-500 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7.5a2.5 2.5 0 00-2.5-2.5H15M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-[#052D48] dark:text-white">{{ number_format($totalCountries) }}</span>
                <span class="text-[10px] font-bold text-amber-500">NATIONS</span>
            </div>
        </div>

        {{-- Print Readiness --}}
        <div class="bg-white dark:bg-[#031424] p-5 rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl space-y-2">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400">
                    {{ $t('جاهزية الطباعة الفورية', 'Statut d\'Impression', 'Print Readiness') }}
                </span>
                <div class="w-10 h-10 rounded-xl bg-sky-500/10 text-sky-500 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl font-black text-sky-500">100%</span>
                <span class="text-[10px] font-bold text-sky-400">READY (A4 PVC)</span>
            </div>
        </div>
    </div>

    {{-- SEARCH & FILTER TOOLBAR --}}
    <div class="bg-white dark:bg-[#031424] p-5 rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">
        {{-- Search Input --}}
        <div class="flex-1 relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ $t('بحث باسم المسجل أو البريد أو رقم الاعتماد أو الدولة...', 'Rechercher par nom, email, code...', 'Search by name, email, registration code...') }}" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 ps-10 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
            <svg class="w-4 h-4 text-slate-400 absolute start-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </div>

        {{-- Dropdown Filters --}}
        <div class="flex flex-wrap items-center gap-3">
            {{-- Delegation Filter --}}
            <div class="min-w-[160px]">
                <select wire:model.live="filterCountry" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none">
                    <option value="">{{ $t('جميع الوفود والدول', 'Toutes les délégations', 'All Delegations / Nations') }}</option>
                    @foreach($countries as $cnt)
                        <option value="{{ $cnt->id }}">{{ $cnt->name_ar }} ({{ $cnt->code }})</option>
                    @endforeach
                </select>
            </div>

            {{-- Role Filter --}}
            <div class="min-w-[180px]">
                <select wire:model.live="filterRole" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none">
                    <option value="">{{ $t('جميع الأدوار الرسمية (All Roles)', 'Tous les rôles', 'All Official Roles') }}</option>
                    <option value="COMPETITOR">COMPETITOR / مشارك متنافس</option>
                    <option value="DELEGATION HEAD">DELEGATION HEAD / رئيس وفد</option>
                    <option value="EXPERT JUDGE">EXPERT JUDGE / حكم خبير</option>
                    <option value="MEDIA">MEDIA / صحفي إعلامي</option>
                    <option value="VIP">VIP / ضيف شرف</option>
                    <option value="SPEAKER">SPEAKER / محاضر متحدث</option>
                    <option value="ORGANIZER">ORGANIZER / منظم</option>
                    <option value="VOLUNTEER">VOLUNTEER / متطوع</option>
                </select>
            </div>

            @if($search || $filterRole || $filterCountry)
                <button wire:click="resetFilters" class="px-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-rose-500 font-bold text-xs transition cursor-pointer">
                    {{ $t('إعادة ضبط', 'Réinitialiser', 'Reset') }}
                </button>
            @endif
        </div>
    </div>

    {{-- BATCH ACTION FLOATING BAR --}}
    @if(count($selectedUsers) > 0)
        <div class="bg-gradient-to-r from-[#052D48] to-[#031424] text-white p-4 rounded-3xl border border-[#24BDC3]/40 shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-4 animate-in fade-in duration-200">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-[#24BDC3] text-[#031424] flex items-center justify-center font-black text-sm shadow-md">
                    {{ count($selectedUsers) }}
                </span>
                <span class="text-xs font-bold text-slate-200">
                    {{ $t('عضواً محددين لطباعة الشارات الجماعية', 'membres sélectionnés pour l\'impression', 'members selected for batch printing') }}
                </span>
            </div>
            <div class="flex items-center gap-3">
                <button wire:click="$set('selectedUsers', [])" class="text-xs text-slate-300 hover:text-white font-bold cursor-pointer">
                    {{ $t('إلغاء التحديد', 'Désélectionner', 'Deselect All') }}
                </button>
                <a href="{{ route('admin.accreditations.batch-print', ['ids' => implode(',', $selectedUsers)]) }}" target="_blank"
                   class="px-5 py-2.5 rounded-2xl bg-[#24BDC3] hover:bg-[#1faab0] text-[#031424] font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة الشارات المحددة (Print Selected PVC Badges)', 'Imprimer les sélectionnés', 'Print Selected PVC Badges') }}</span>
                </a>
            </div>
        </div>
    @endif

    {{-- USERS & BADGES TABLE --}}
    <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-start">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/80 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
                        <th class="px-4 py-4 text-center w-12">
                            <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700">
                        </th>
                        <th class="px-5 py-4 text-start">{{ $t('عضو الاعتماد والاسم', 'Membre & Nom', 'Accredited Member & Name') }}</th>
                        <th class="px-5 py-4 text-start">{{ $t('رمز الاعتماد / التسجيل', 'Code Accréditation', 'Accreditation Code') }}</th>
                        <th class="px-5 py-4 text-start">{{ $t('الصفة / الدور المعتمد', 'Rôle Officiel', 'Official Role Badge') }}</th>
                        <th class="px-5 py-4 text-start">{{ $t('الوفد / التخصص أو المؤسسة', 'Délégation & Discipline', 'Delegation & Discipline') }}</th>
                        <th class="px-5 py-4 text-start">{{ $t('الحالة الأمنية', 'Statut Sécurité', 'Security Status') }}</th>
                        <th class="px-5 py-4 text-end">{{ $t('الإجراءات والطباعة', 'Actions & Impression', 'Actions & Printing') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800/80">
                    @forelse($users as $u)
                        @php
                            $badge = $u->badges->first();
                            $reg   = $u->participant?->registrations()?->latest()->first();
                            $roleTitle = $badge?->role_title ?? ($u->roles->first()?->name ?? 'COMPETITOR');
                            
                            $badgeStyle = match(strtoupper($roleTitle)) {
                                'COMPETITOR'      => 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border-emerald-500/30',
                                'DELEGATION HEAD' => 'bg-amber-500/15 text-amber-600 dark:text-amber-400 border-amber-500/30',
                                'EXPERT JUDGE'    => 'bg-sky-500/15 text-sky-600 dark:text-sky-400 border-sky-500/30',
                                'MEDIA'           => 'bg-purple-500/15 text-purple-600 dark:text-purple-400 border-purple-500/30',
                                'VIP'             => 'bg-rose-500/15 text-rose-600 dark:text-rose-400 border-rose-500/30',
                                'SPEAKER'         => 'bg-indigo-500/15 text-indigo-600 dark:text-indigo-400 border-indigo-500/30',
                                'ORGANIZER', 'SUPER_ADMIN' => 'bg-[#24BDC3]/15 text-[#24BDC3] border-[#24BDC3]/30',
                                default           => 'bg-slate-500/15 text-slate-600 dark:text-slate-300 border-slate-500/30',
                            };

                            $identifier  = $badge?->access_token ?? ($reg?->uuid ?? $u->uuid);
                            $nameAr      = $u->participant?->first_name_ar ? ($u->participant->first_name_ar . ' ' . $u->participant->last_name_ar) : $u->name;
                            $nameLatin   = $u->participant?->first_name_fr ? ($u->participant->first_name_fr . ' ' . $u->participant->last_name_fr) : $u->email;
                            $regNumber   = $reg?->registration_number ?? ($badge?->badge_uuid ? substr($badge->badge_uuid, 0, 18) : ('USR-' . str_pad($u->id, 5, '0', STR_PAD_LEFT)));
                            $countryName = $reg?->country?->name_ar ?? $u->country?->name_ar ?? 'الجزائر';
                            $skillOrOrg  = $reg?->skill?->name_ar ?? $u->organization?->name_ar ?? 'المنصة الوطنية';
                            $photoUrl    = $u->avatar_path ? asset('storage/' . $u->avatar_path) : null;
                        @endphp
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/40 transition">
                            <td class="px-4 py-4 text-center">
                                <input type="checkbox" wire:model.live="selectedUsers" value="{{ $u->id }}" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700">
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-[#052D48] border border-[#24BDC3]/30 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($photoUrl)
                                            <img src="{{ $photoUrl }}" alt="Photo" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs font-black text-white">{{ mb_substr($nameAr, 0, 1) }}</span>
                                        @endif
                                    </div>
                                    <div class="space-y-0.5">
                                        <span class="font-black text-[#052D48] dark:text-white block text-xs">
                                            {{ $nameAr }}
                                        </span>
                                        <span class="text-[10px] text-slate-400 font-mono block">
                                            {{ $nameLatin }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-mono font-bold text-[#24BDC3]">{{ $regNumber }}</td>
                            <td class="px-5 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black border font-mono {{ $badgeStyle }}">
                                    {{ $roleTitle }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="block font-bold text-slate-800 dark:text-slate-200">{{ $countryName }}</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block">{{ $skillOrOrg }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>{{ $t('مفعل وموثق', 'Vérifié', 'Verified') }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-4 text-end">
                                <a href="{{ route('accreditation.badge', ['identifier' => $identifier]) }}" target="_blank" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-white font-black text-xs transition inline-flex items-center gap-1.5 border border-slate-200 dark:border-slate-700 shadow-xs cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    <span>{{ $t('طباعة الشارة (Badge)', 'Imprimer Badge', 'Print Badge') }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400 font-bold">
                                {{ $t('لا يوجد مستخدمين معتمدين يطابقون خيارات البحث حالياً.', 'Aucun membre accrédité trouvé.', 'No accredited members matching selected filters.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">{{ $users->links() }}</div>
        @endif
    </div>

    {{-- MODAL FORM: CUSTOM BADGE ISSUANCE --}}
    @if($formOpen)
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-[#031424] rounded-3xl border border-[#24BDC3]/30 shadow-2xl w-full max-w-md p-6 space-y-6 animate-in fade-in zoom-in duration-200">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                    <h2 class="font-black text-slate-900 dark:text-white text-base flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>{{ $t('إصدار شارة اعتماد جديدة', 'Émettre un Badge Custom', 'Issue Custom Accreditation Badge') }}</span>
                    </h2>
                    <button wire:click="$set('formOpen', false)" class="w-8 h-8 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-400 hover:text-slate-600 dark:hover:text-white flex items-center justify-center font-bold cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-4 text-xs font-bold">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('اختر المستخدم / العضو المعتمد', 'Sélectionner l\'utilisateur', 'Select Member / User') }} <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model="user_id_badge" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white outline-none">
                            <option value="0">-- {{ $t('اختر مسجلاً / عضواً من النظام', 'Choisir un membre', 'Choose a system user') }} --</option>
                            @foreach($allUsers as $usr)
                                <option value="{{ $usr->id }}">{{ $usr->name }} — ({{ $usr->roles->first()?->name ?? 'مستخدم' }}) — {{ $usr->email }}</option>
                            @endforeach
                        </select>
                        @error('user_id_badge') <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('الدور المعتمد للشارة', 'Rôle Officiel du Badge', 'Badge Official Role') }} <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model="role_title" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-black text-slate-900 dark:text-white outline-none">
                            <option value="COMPETITOR">COMPETITOR / مشارك متنافس</option>
                            <option value="DELEGATION HEAD">DELEGATION HEAD / رئيس وفد</option>
                            <option value="EXPERT JUDGE">EXPERT JUDGE / حكم خبير</option>
                            <option value="MEDIA">MEDIA / صحفي إعلامي</option>
                            <option value="VIP">VIP / ضيف شرف</option>
                            <option value="SPEAKER">SPEAKER / محاضر متحدث</option>
                            <option value="ORGANIZER">ORGANIZER / منظم</option>
                            <option value="VOLUNTEER">VOLUNTEER / متطوع</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('تاريخ الانتهاء (اختياري)', 'Date d\'expiration (optionnel)', 'Expiration Date (Optional)') }}
                        </label>
                        <input wire:model="valid_until" type="date" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white outline-none">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <button wire:click="$set('formOpen', false)" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="issue()" class="px-5 py-2.5 rounded-xl bg-[#24BDC3] text-[#031424] font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('إصدار الشارة الآن', 'Émettre le Badge', 'Issue Badge Now') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
