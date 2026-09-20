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
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                </div>
                <div class="space-y-1">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white flex items-center gap-3">
                        <span>{{ $t('مركز إدارة الاعتمادات والشارات الرقمية', 'Centre d\'Accréditation & Badges', 'Accreditation & Badges Command Center') }}</span>
                    </h1>
                    <p class="text-xs sm:text-sm font-medium text-slate-300 max-w-2xl">
                        {{ $t('إدارة وطباعة بطاقات الاعتماد المشفرة بالـ QR لجميع الأدوار الرسمية: متنافسون، رؤساء وفود، حكام خبراء، إعلام، VIP، محاضرون، ومنظمون.', 'Gestion et impression des badges PVC sécurisés par QR Code pour toutes les catégories officielles.', 'Manage & print QR-verified PVC badges for all official forum roles & delegations.') }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('admin.accreditations.batch-print', array_filter(['role' => $filterRole, 'country_id' => $filterCountry])) }}" target="_blank" class="px-6 py-3 rounded-2xl bg-[#24BDC3] text-[#031424] hover:bg-[#1faab0] font-black text-xs transition shadow-lg flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة الشارات المفلترة (PDF)', 'Impression Sélection (PDF)', 'Print Filtered Badges (PDF)') }}</span>
                </a>
                <button wire:click="openCreateModal" class="px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-black text-xs transition border border-white/20 flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>{{ $t('إصدار شارة جديدة', 'Émettre un Badge', 'Issue New Badge') }}</span>
                </button>
            </div>
        </div>

        {{-- METRIC COUNTER CARDS --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-8 pt-6 border-t border-slate-700/50">
            <div class="bg-white/5 rounded-2xl p-4 border border-white/10">
                <span class="text-[11px] font-bold text-slate-400 block">{{ $t('إجمالي الأعضاء المعتمدين', 'Total Accrédités', 'Total Accredited Members') }}</span>
                <span class="text-2xl font-black text-white font-mono mt-1 block">{{ number_format($totalCount) }}</span>
            </div>
            <div class="bg-white/5 rounded-2xl p-4 border border-white/10">
                <span class="text-[11px] font-bold text-slate-400 block">{{ $t('شارات مفعلة ومطبوعة', 'Badges Actifs', 'Active Printed Badges') }}</span>
                <span class="text-2xl font-black text-emerald-400 font-mono mt-1 block">{{ number_format($issuedBadgesCount) }}</span>
            </div>
            <div class="bg-white/5 rounded-2xl p-4 border border-white/10">
                <span class="text-[11px] font-bold text-slate-400 block">{{ $t('قيد المراجعة الفنية', 'En Attente Verification', 'Pending Verification') }}</span>
                <span class="text-2xl font-black text-amber-400 font-mono mt-1 block">{{ number_format($pendingCount) }}</span>
            </div>
            <div class="bg-white/5 rounded-2xl p-4 border border-white/10">
                <span class="text-[11px] font-bold text-slate-400 block">{{ $t('الدول المشاركة', 'Pays Participants', 'Participating Countries') }}</span>
                <span class="text-2xl font-black text-[#24BDC3] font-mono mt-1 block">{{ number_format($countriesCount) }}</span>
            </div>
        </div>
    </div>

    {{-- SEARCH & FILTER COMMAND BAR --}}
    <div class="bg-white dark:bg-[#031424] rounded-3xl p-5 border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
            
            {{-- Search Bar --}}
            <div class="md:col-span-6 relative">
                <div class="absolute inset-y-0 start-0 ps-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="{{ $t('بحث باسم المسجل أو البريد أو رقم الاعتماد أو الدولة...', 'Rechercher par nom, email, QR code...', 'Search name, email, code or country...') }}" class="w-full ps-11 pe-4 py-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-900 dark:text-white placeholder-slate-400 focus:outline-none focus:border-[#24BDC3] transition">
            </div>

            {{-- Role Filter --}}
            <div class="md:col-span-3">
                <select wire:model.live="filterRole" class="w-full py-3.5 px-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-900 dark:text-white focus:outline-none focus:border-[#24BDC3] transition">
                    <option value="ALL">جميع الأدوار الرسمية (All Roles)</option>
                    <option value="COMPETITOR">COMPETITOR / مشارك متنافس</option>
                    <option value="DELEGATION HEAD">DELEGATION HEAD / رئيس وفد</option>
                    <option value="EXPERT JUDGE">EXPERT JUDGE / خبير محكم</option>
                    <option value="MEDIA">MEDIA / إعلام وصحافة</option>
                    <option value="VIP">VIP / مسؤول تنفيذي ورئاسي</option>
                    <option value="SPEAKER">SPEAKER / محاضر ومتحدث</option>
                    <option value="ORGANIZER">ORGANIZER / منظم ورئيس لجنة</option>
                </select>
            </div>

            {{-- Country Filter --}}
            <div class="md:col-span-3">
                <select wire:model.live="filterCountry" class="w-full py-3.5 px-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-xs font-bold text-slate-900 dark:text-white focus:outline-none focus:border-[#24BDC3] transition">
                    <option value="">جميع الوفود والدول (All Delegations)</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->id }}">{{ $c->name_ar }} ({{ $c->name_fr }})</option>
                    @endforeach
                </select>
            </div>

        </div>
    </div>

    {{-- BATCH SELECTION ACTIONS BAR --}}
    @if(count($selectedUsers) > 0)
        <div class="bg-[#24BDC3]/15 border border-[#24BDC3]/40 rounded-2xl p-4 flex flex-col sm:flex-row items-center justify-between gap-4 animate-in fade-in duration-200">
            <div class="flex items-center gap-3">
                <span class="w-3 h-3 rounded-full bg-[#24BDC3] animate-pulse"></span>
                <span class="text-xs font-black text-slate-900 dark:text-white">
                    {{ $t('تم تحديد ', 'Sélectionné: ', 'Selected: ') }}
                    <strong class="text-[#24BDC3] text-sm">{{ count($selectedUsers) }}</strong>
                    {{ $t('عضواً محددين لطباعة الشارات الجماعية', 'membres sélectionnés pour l\'impression', 'members selected for batch printing') }}
                </span>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('admin.accreditations.batch-print', ['ids' => implode(',', $selectedUsers)]) }}" target="_blank" class="px-5 py-2.5 rounded-xl bg-[#24BDC3] text-[#031424] hover:bg-[#1faab0] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    <span>{{ $t('طباعة الشارات المحددة', 'Imprimer la sélection', 'Print Selected Badges') }}</span>
                </a>
            </div>
        </div>
    @endif

    {{-- ACCREDITED MEMBERS CONTAINER (DESKTOP TABLE & MOBILE CARDS) --}}
    <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden">
        
        {{-- DESKTOP TABLE VIEW (MD & LARGER) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-xs text-start">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/80 text-[11px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-800">
                        <th class="px-4 py-4 text-center w-12 whitespace-nowrap">
                            <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700">
                        </th>
                        <th class="px-5 py-4 text-start whitespace-nowrap">{{ $t('عضو الاعتماد والاسم', 'Membre & Nom', 'Accredited Member & Name') }}</th>
                        <th class="px-5 py-4 text-start whitespace-nowrap">{{ $t('رمز الاعتماد / التسجيل', 'Code Accréditation', 'Accreditation Code') }}</th>
                        <th class="px-5 py-4 text-start whitespace-nowrap">{{ $t('الصفة / الدور المعتمد', 'Rôle Officiel', 'Official Role Badge') }}</th>
                        <th class="px-5 py-4 text-start whitespace-nowrap">{{ $t('الوفد / التخصص أو المؤسسة', 'Délégation & Discipline', 'Delegation & Discipline') }}</th>
                        <th class="px-5 py-4 text-start whitespace-nowrap">{{ $t('الحالة الأمنية', 'Statut Sécurité', 'Security Status') }}</th>
                        <th class="px-5 py-4 text-end whitespace-nowrap">{{ $t('الإجراءات والطباعة', 'Actions & Impression', 'Actions & Printing') }}</th>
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
                            <td class="px-4 py-4 text-center whitespace-nowrap">
                                <input type="checkbox" wire:model.live="selectedUsers" value="{{ $u->id }}" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700">
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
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
                            <td class="px-5 py-4 font-mono font-bold text-[#24BDC3] whitespace-nowrap">{{ $regNumber }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-[11px] font-black border font-mono {{ $badgeStyle }}">
                                    {{ $roleTitle }}
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="block font-bold text-slate-800 dark:text-slate-200">{{ $countryName }}</span>
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 block">{{ $skillOrOrg }}</span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30">
                                    <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    <span>{{ $t('مفعل وموثق', 'Vérifié', 'Verified') }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-4 text-end whitespace-nowrap">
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

        {{-- MOBILE & TABLET CARD RESPONSIVE VIEW (MD:HIDDEN) --}}
        <div class="block md:hidden p-4 space-y-4">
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

                <div class="bg-slate-50 dark:bg-slate-900/90 rounded-2xl p-4 border border-slate-200 dark:border-slate-800 space-y-4 shadow-sm relative">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" wire:model.live="selectedUsers" value="{{ $u->id }}" class="w-4 h-4 rounded border-slate-300 dark:border-slate-700 mt-1">
                            <div class="w-12 h-12 rounded-2xl bg-[#052D48] border border-[#24BDC3]/30 overflow-hidden shrink-0 flex items-center justify-center shadow-md">
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="Photo" class="w-full h-full object-cover">
                                @else
                                    <span class="text-sm font-black text-white">{{ mb_substr($nameAr, 0, 1) }}</span>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-black text-slate-900 dark:text-white text-sm leading-tight">
                                    {{ $nameAr }}
                                </h3>
                                <p class="text-[11px] text-slate-400 font-mono">
                                    {{ $nameLatin }}
                                </p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 border border-emerald-500/30 shrink-0">
                            <svg class="w-3 h-3 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span>موثق</span>
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/60 dark:border-slate-800/60 text-xs">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block">رمز الاعتماد / التسجيل</span>
                            <span class="font-mono font-bold text-[#24BDC3] block">{{ $regNumber }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold block">الصفة والاعتماد</span>
                            <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-black border font-mono mt-0.5 {{ $badgeStyle }}">
                                {{ $roleTitle }}
                            </span>
                        </div>
                        <div class="col-span-2 pt-1">
                            <span class="text-[10px] text-slate-400 font-bold block">الوفد / التخصص</span>
                            <span class="font-bold text-slate-800 dark:text-slate-200 text-xs">{{ $countryName }} — {{ $skillOrOrg }}</span>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-200/60 dark:border-slate-800/60">
                        <a href="{{ route('accreditation.badge', ['identifier' => $identifier]) }}" target="_blank" class="w-full py-2.5 rounded-xl bg-[#052D48] hover:bg-[#031424] text-white font-black text-xs transition flex items-center justify-center gap-2 border border-[#24BDC3]/30 shadow-md">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            <span>{{ $t('طباعة الشارة (Badge)', 'Imprimer Badge', 'Print Badge') }}</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-slate-400 font-bold text-xs bg-slate-50 dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800">
                    {{ $t('لا يوجد مستخدمين معتمدين يطابقون خيارات البحث حالياً.', 'Aucun membre accrédité trouvé.', 'No accredited members matching selected filters.') }}
                </div>
            @endforelse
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
                            {{ $t('الصفة / العنوان الوظيفي للشارة', 'Titre du rôle sur le badge', 'Role Title on Badge') }} <span class="text-rose-500">*</span>
                        </label>
                        <select wire:model="role_title" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white outline-none">
                            <option value="COMPETITOR">COMPETITOR / مشارك متنافس</option>
                            <option value="DELEGATION HEAD">DELEGATION HEAD / رئيس وفد رسمي</option>
                            <option value="EXPERT JUDGE">EXPERT JUDGE / خبير محكم دولي</option>
                            <option value="MEDIA">MEDIA / وفد صحافة وإعلام</option>
                            <option value="VIP">VIP / مسؤول تنفيذي ورئاسي</option>
                            <option value="SPEAKER">SPEAKER / محاضر ومتحدث رئيسي</option>
                            <option value="ORGANIZER">ORGANIZER / منظم رئيسي</option>
                        </select>
                        @error('role_title') <span class="text-rose-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pb-2 pt-4">
                    <button wire:click="$set('formOpen', false)" class="px-5 py-2.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 font-bold text-xs hover:bg-slate-200 transition cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveBadge" class="px-6 py-2.5 rounded-xl bg-[#24BDC3] text-[#031424] font-black text-xs hover:bg-[#1faab0] transition shadow-md cursor-pointer">
                        {{ $t('حفظ وإصدار الشارة', 'Enregistrer et Émettre', 'Save & Issue Badge') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
