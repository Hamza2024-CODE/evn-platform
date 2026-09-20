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
        {{-- Background Geometric Blurs --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#24BDC3]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-indigo-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-bold text-[#24BDC3]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>{{ $t('مركز تسيير المستخدمين والحسابات الرسمية', 'Gestion des Utilisateurs & Accès', 'Users & Access Control Center') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    {{ $t('إدارة حسابات مستخدمي المنظومة والصلاحيات', 'Gestion des Comptes & Rôles', 'System Users & Role Management') }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl font-medium leading-relaxed">
                    {{ $t('إنشاء وتعديل الحسابات الإدارية، ضبط أدوار مسؤولي الوفود والأعضاء، وإدارة بوابات التسجيل المباشرة.', 'Gérez les comptes administratifs, modifiez les rôles et contrôlez l\'accès aux portails.', 'Manage administrative accounts, assign roles, and control registration portal access.') }}
                </p>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap items-center gap-3">
                
                {{-- Create User Button --}}
                <button wire:click="openCreateModal" class="px-5 py-3 rounded-2xl bg-gradient-to-r from-[#24BDC3] to-teal-400 hover:from-teal-400 hover:to-[#24BDC3] text-[#031424] font-black text-xs sm:text-sm shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    <span>{{ $t('إضافة حساب جديد', 'Nouveau Compte', 'Create Account') }}</span>
                </button>

                {{-- Export Excel Button --}}
                <button wire:click="exportExcel" class="px-4 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer border border-emerald-400/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('تصدير Excel', 'Exporter', 'Export CSV') }}</span>
                </button>

                {{-- Purge Non-Admin Accounts --}}
                <button wire:click="confirmPurgeAll" class="px-4 py-3 rounded-2xl bg-rose-600/90 hover:bg-rose-600 text-white font-black text-xs shadow-lg transition flex items-center gap-2 cursor-pointer border border-rose-400/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    <span>{{ $t('حذف الجميع والإبقاء على الأدمن', 'Purger les comptes', 'Purge Non-Admins') }}</span>
                </button>
            </div>
        </div>

        {{-- Gateway Banner & KPI Grid --}}
        <div class="mt-8 pt-6 border-t border-white/10 space-y-4">
            
            {{-- Registration Gateway Switch --}}
            <div class="p-4 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-3 h-3 rounded-full {{ $officialRegistrationOpen ? 'bg-emerald-400 animate-ping' : 'bg-rose-500' }}"></div>
                    <div>
                        <span class="text-xs font-black text-white block">{{ $t('بوابات التسجيل المباشرة في المنصة', 'Portail d\'Inscription Direct', 'Direct Registration Gateway') }}</span>
                        <span class="text-[11px] text-slate-300 block">{{ $officialRegistrationOpen ? $t('مفتوحة حالياً لاستقبال الترشيحات والاعتمادات', 'Portails d\'inscription ouverts', 'Registration portals currently open') : $t('مغلقة وموقوفة حالياً من الإدارة', 'Portails actuellement fermés', 'Registration portals currently closed') }}</span>
                    </div>
                </div>

                <button wire:click="toggleOfficialRegistration" class="px-4 py-2 rounded-xl text-xs font-black transition shadow-md flex items-center gap-2 cursor-pointer {{ $officialRegistrationOpen ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-emerald-500 hover:bg-emerald-600 text-[#031424]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    <span>{{ $officialRegistrationOpen ? $t('إغلاق التسجيل المباشر', 'Fermer les Inscriptions', 'Close Gateway') : $t('فتح التسجيل المباشر', 'Ouvrir les Inscriptions', 'Open Gateway') }}</span>
                </button>
            </div>

            {{-- KPI Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- KPI 1 --}}
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-blue-500/20 border border-blue-400/30 flex items-center justify-center text-blue-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('إجمالي الحسابات', 'Total Comptes', 'Total Accounts') }}</p>
                        <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $totalUsers }}</p>
                    </div>
                </div>

                {{-- KPI 2 --}}
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 border border-emerald-400/30 flex items-center justify-center text-emerald-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('الحسابات النشطة', 'Comptes Actifs', 'Active Users') }}</p>
                        <p class="text-2xl font-black text-emerald-400 font-mono mt-0.5">{{ $activeUsers }}</p>
                    </div>
                </div>

                {{-- KPI 3 --}}
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/20 border border-purple-400/30 flex items-center justify-center text-purple-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('مسؤولو النظام Super Admin', 'Super Admins', 'Super Admins') }}</p>
                        <p class="text-2xl font-black text-white font-mono mt-0.5">{{ $superAdminCount }}</p>
                    </div>
                </div>

                {{-- KPI 4 --}}
                <div class="bg-white/5 backdrop-blur-md rounded-2xl p-4 border border-white/10 flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/20 border border-amber-400/30 flex items-center justify-center text-amber-400 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">{{ $t('مدراء الوفود والدول', 'Chefs de Délégation', 'Country Admins') }}</p>
                        <p class="text-2xl font-black text-amber-400 font-mono mt-0.5">{{ $countryAdminCount }}</p>
                    </div>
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
                    placeholder="{{ $t('بحث بالاسم أو البريد الإلكتروني...', 'Rechercher par nom ou email...', 'Search name or email...') }}"
                    class="w-full pr-10 pl-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#24BDC3] transition">
            </div>

            {{-- Filters Grid --}}
            <div class="flex flex-wrap items-center gap-3">
                
                {{-- Role Filter --}}
                <select wire:model.live="filterRole"
                    class="px-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#24BDC3] cursor-pointer">
                    <option value="">{{ $t('جميع الصلاحيات والأدوار', 'Tous les Rôles', 'All Roles') }}</option>
                    @foreach($allRoles as $r)
                        <option value="{{ $r }}">{{ $r }}</option>
                    @endforeach
                </select>

                {{-- Status Filter --}}
                <select wire:model.live="filterStatus"
                    class="px-4 py-2.5 text-xs sm:text-sm rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:outline-none focus:ring-2 focus:ring-[#24BDC3] cursor-pointer">
                    <option value="">{{ $t('جميع الحالات', 'Tous les Statuts', 'All Statuses') }}</option>
                    <option value="1">{{ $t('حسابات نشطة (Active)', 'Comptes Actifs', 'Active') }}</option>
                    <option value="0">{{ $t('حسابات معطلة (Disabled)', 'Comptes Désactivés', 'Disabled') }}</option>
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
                            <th class="px-5 py-4">{{ $t('المستخدم والحساب', 'Utilisateur & Email', 'User & Email') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الدور والصلاحية', 'Rôle & Permission', 'Role') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('حالة الحساب', 'Statut Compte', 'Account Status') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('مسح QR', 'Scan QR', 'QR Scanner') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('تاريخ الإنشاء', 'Date Création', 'Created At') }}</th>
                            <th class="px-5 py-4 text-center">{{ $t('الإجراءات', 'Actions', 'Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($users as $u)
                            @php
                                $roleName = $u->roles->first()?->name ?? 'VISITOR';
                            @endphp
                            <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-900/60 transition group">
                                
                                {{-- User Identity --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        {{-- Avatar --}}
                                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black text-sm shrink-0 shadow-md">
                                            {{ mb_substr($u->name, 0, 1) }}
                                        </div>

                                        <div>
                                            <button wire:click="openDrawer({{ $u->id }})" class="font-black text-sm text-[#052D48] dark:text-white hover:text-[#24BDC3] transition text-right">
                                                {{ $u->name }}
                                            </button>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono font-medium">
                                                {{ $u->email }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                {{-- Role Badge --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    @if($roleName === 'SUPER_ADMIN')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-purple-100 text-purple-800 dark:bg-purple-950/70 dark:text-purple-300 border border-purple-300 dark:border-purple-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                            <span>SUPER_ADMIN</span>
                                        </span>
                                    @elseif($roleName === 'COUNTRY_ADMIN')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 00-2-2h-1c-1 0-2-1-2-2V4.321"/></svg>
                                            <span>COUNTRY_ADMIN</span>
                                        </span>
                                    @elseif(in_array($roleName, ['EXPERT', 'SPEAKER', 'JUDGE']))
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-black bg-emerald-50 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                                            <span>{{ $roleName }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300">
                                            <span>{{ $roleName }}</span>
                                        </span>
                                    @endif
                                </td>

                                {{-- Active Switch --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <button wire:click="toggleActive({{ $u->id }})"
                                        class="px-3 py-1.5 rounded-xl text-xs font-black transition flex items-center justify-center gap-1.5 mx-auto cursor-pointer {{ $u->is_active ? 'bg-emerald-600 text-white shadow-md hover:bg-emerald-700' : 'bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300 hover:bg-rose-200' }}">
                                        @if($u->is_active)
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $t('حساب نشط', 'Actif', 'Active') }}</span>
                                        @else
                                            <span>{{ $t('معطل', 'Désactivé', 'Disabled') }}</span>
                                        @endif
                                    </button>
                                </td>

                                {{-- QR Scanner Switch --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <button wire:click="toggleScanQrPermission({{ $u->id }})"
                                        class="px-3 py-1 rounded-xl text-[11px] font-bold transition flex items-center justify-center gap-1 mx-auto cursor-pointer {{ $u->can_scan_qr ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950 dark:text-indigo-300 border border-indigo-200' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                                        <span>{{ $u->can_scan_qr ? $t('مسموح', 'Autorisé', 'Allowed') : $t('محظور', 'Bloqué', 'Blocked') }}</span>
                                    </button>
                                </td>

                                {{-- Created At --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap font-mono text-xs text-slate-500 dark:text-slate-400">
                                    {{ $u->created_at?->format('Y-m-d H:i') ?? '—' }}
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        {{-- View Dossier --}}
                                        <button wire:click="openDrawer({{ $u->id }})" class="p-2 rounded-xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 transition cursor-pointer" title="{{ $t('عرض البيانات التفصيلية', 'Détails', 'Details') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </button>

                                        {{-- Change Role --}}
                                        <button wire:click="openRoleModal({{ $u->id }})" class="p-2 rounded-xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 hover:bg-purple-100 transition cursor-pointer" title="{{ $t('تغيير الصلاحية والدور', 'Changer le rôle', 'Change Role') }}">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        </button>

                                        {{-- Delete --}}
                                        @if(!$u->hasRole('SUPER_ADMIN') || $superAdminCount > 1)
                                            <button wire:click="confirmDelete({{ $u->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف الحساب', 'Supprimer', 'Delete') }}">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-12 text-center text-slate-400 font-medium">
                                    <div class="max-w-xs mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        </div>
                                        <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد حسابات مستخدمين مطابقة', 'Aucun utilisateur trouvé', 'No users found') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 dark:border-slate-800">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODE B — GRID CARDS VIEW
    ══════════════════════════════════════ --}}
    @if($viewMode === 'grid')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($users as $u)
                @php
                    $roleName = $u->roles->first()?->name ?? 'VISITOR';
                @endphp
                <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 flex flex-col justify-between group">
                    
                    {{-- Card Header --}}
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black bg-[#052D48] text-[#24BDC3] dark:bg-[#24BDC3]/10 dark:text-[#24BDC3] border border-[#24BDC3]/30">
                                {{ $roleName }}
                            </span>

                            <button wire:click="toggleActive({{ $u->id }})" class="cursor-pointer">
                                @if($u->is_active)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-black bg-emerald-600 text-white shadow-sm">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $t('نشط', 'Actif', 'Active') }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 dark:bg-rose-950 dark:text-rose-300">
                                        {{ $t('معطل', 'Désactivé', 'Disabled') }}
                                    </span>
                                @endif
                            </button>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black text-base shrink-0 shadow-md">
                                {{ mb_substr($u->name, 0, 1) }}
                            </div>
                            <div class="overflow-hidden">
                                <h3 class="text-base font-black text-[#052D48] dark:text-white group-hover:text-[#24BDC3] transition truncate">
                                    {{ $u->name }}
                                </h3>
                                <p class="text-xs font-mono font-medium text-slate-500 dark:text-slate-400 truncate">
                                    {{ $u->email }}
                                </p>
                            </div>
                        </div>

                        {{-- Details Badges --}}
                        <div class="grid grid-cols-2 gap-3 pt-2 text-xs">
                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('مسح QR', 'Scan QR', 'QR Scan') }}</span>
                                <span class="text-xs font-black text-[#052D48] dark:text-white mt-0.5 block">
                                    {{ $u->can_scan_qr ? $t('مسموح', 'Autorisé', 'Allowed') : $t('محظور', 'Bloqué', 'Blocked') }}
                                </span>
                            </div>

                            <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/5">
                                <span class="text-[10px] text-slate-400 block font-bold uppercase">{{ $t('تاريخ الإنشاء', 'Date', 'Created') }}</span>
                                <span class="text-xs font-mono font-bold text-[#24BDC3] mt-0.5 block">
                                    {{ $u->created_at?->format('Y-m-d') ?? '—' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Card Footer --}}
                    <div class="px-6 py-4 bg-slate-50 dark:bg-slate-900/60 border-t border-slate-100 dark:border-white/10 flex items-center justify-between">
                        <button wire:click="openDrawer({{ $u->id }})" class="px-4 py-2 rounded-xl bg-[#052D48] text-white hover:bg-[#24BDC3] hover:text-[#031424] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <span>{{ $t('التفاصيل', 'Détails', 'Details') }}</span>
                        </button>

                        <div class="flex items-center gap-2">
                            <button wire:click="openRoleModal({{ $u->id }})" class="p-2 rounded-xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 hover:bg-purple-100 transition cursor-pointer" title="{{ $t('تغيير الصلاحية', 'Rôle', 'Change Role') }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </button>

                            @if(!$u->hasRole('SUPER_ADMIN') || $superAdminCount > 1)
                                <button wire:click="confirmDelete({{ $u->id }})" class="p-2 rounded-xl bg-rose-50 dark:bg-rose-900/30 text-rose-600 hover:bg-rose-100 transition cursor-pointer" title="{{ $t('حذف الحساب', 'Supprimer', 'Delete') }}">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            @endif
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-white dark:bg-[#031424] rounded-3xl p-12 text-center text-slate-400">
                    <p class="text-sm font-bold text-slate-600 dark:text-slate-300">{{ $t('لا توجد حسابات مسجلة حالياً', 'Aucun compte enregistré', 'No accounts available') }}</p>
                </div>
            @endforelse
        </div>

        @if($users->hasPages())
            <div class="mt-6">
                {{ $users->links() }}
            </div>
        @endif
    @endif


    {{-- ══════════════════════════════════════
         MODAL 1 — CREATE USER MODAL
    ══════════════════════════════════════ --}}
    @if($createModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </div>
                        <h3 class="text-base font-black text-[#052D48] dark:text-white">
                            {{ $t('إنشاء حساب مستخدم جديد', 'Créer un Nouveau Compte', 'Create New User Account') }}
                        </h3>
                    </div>
                    <button wire:click="$set('createModalOpen', false)" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- Form Fields --}}
                <div class="space-y-4 text-xs font-bold">
                    
                    {{-- Name --}}
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الاسم الكامل واللقب *', 'Nom Complet *', 'Full Name *') }}</label>
                        <input wire:model="create_name" type="text" placeholder="مثال: أحمد عبد الله"
                            class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        @error('create_name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('البريد الإلكتروني *', 'Email *', 'Email *') }}</label>
                        <input wire:model="create_email" type="email" placeholder="user@worldskills.dz"
                            class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        @error('create_email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    {{-- Role Selector --}}
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الصلاحية والدور الرسمي *', 'Rôle *', 'Role *') }}</label>
                        <select wire:model="create_role"
                            class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                            @foreach($allRoles as $r)
                                <option value="{{ $r }}">{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Auto Password Generator --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="text-slate-700 dark:text-slate-300">{{ $t('كلمة السر الأولية *', 'Mot de passe *', 'Initial Password *') }}</label>
                            <button type="button" wire:click="generateNewPassword" class="text-[11px] text-[#24BDC3] hover:underline font-bold">
                                ↺ {{ $t('توليد كلمة سر عشوائية', 'Générer nouveau', 'Generate random') }}
                            </button>
                        </div>
                        <input wire:model="create_password" type="text"
                            class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        @error('create_password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                    </div>

                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="$set('createModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveUser" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg hover:shadow-xl transition cursor-pointer">
                        {{ $t('إنشاء وتفعيل الحساب', 'Créer le Compte', 'Create Account') }}
                    </button>
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 2 — VIEW USER DOSSIER MODAL
    ══════════════════════════════════════ --}}
    @if($viewModalOpen && $selectedUser)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative">
                
                {{-- Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black text-sm">
                            {{ mb_substr($selectedUser->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052D48] dark:text-white">
                                {{ $selectedUser->name }}
                            </h3>
                            <p class="text-xs font-mono font-bold text-[#24BDC3]">{{ $selectedUser->email }}</p>
                        </div>
                    </div>
                    <button wire:click="closeDrawer" class="text-slate-400 hover:text-rose-500 transition font-black text-xl cursor-pointer">✕</button>
                </div>

                {{-- User Info Grid --}}
                <div class="space-y-4 text-xs font-bold">
                    <div class="grid grid-cols-2 gap-4 p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-100 dark:border-white/10">
                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('الصلاحية والدور:', 'Rôle:', 'Role:') }}</span>
                            <span class="text-sm font-black text-[#052D48] dark:text-white">{{ $selectedUser->roles->first()?->name ?? 'VISITOR' }}</span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('حالة النشاط:', 'Statut:', 'Status:') }}</span>
                            <span class="text-sm font-black {{ $selectedUser->is_active ? 'text-emerald-500' : 'text-rose-500' }}">
                                {{ $selectedUser->is_active ? $t('حساب نشط', 'Actif', 'Active') : $t('حساب معطل', 'Désactivé', 'Disabled') }}
                            </span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('مسح كود QR:', 'Scan QR:', 'QR Scanner:') }}</span>
                            <span class="text-xs font-bold text-slate-800 dark:text-slate-200">
                                {{ $selectedUser->can_scan_qr ? $t('مسموح له بمسح الشارات', 'Autorisé', 'Allowed') : $t('غير مسموح له', 'Non autorisé', 'Not Allowed') }}
                            </span>
                        </div>

                        <div>
                            <span class="text-slate-400 block text-[10px] uppercase">{{ $t('تاريخ الإنشاء:', 'Date Création:', 'Created Date:') }}</span>
                            <span class="text-xs font-mono font-bold text-slate-800 dark:text-slate-200">{{ $selectedUser->created_at?->format('Y-m-d H:i') ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end border-t border-slate-100 dark:border-white/10 pt-4">
                    <button wire:click="closeDrawer" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs hover:bg-slate-50 cursor-pointer">
                        {{ $t('إغلاق', 'Fermer', 'Close') }}
                    </button>
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 3 — CHANGE ROLE MODAL
    ══════════════════════════════════════ --}}
    @if($roleModalOpen && $selectedUser)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-purple-500/30">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-base font-black text-[#052D48] dark:text-white">{{ $t('تغيير وتعيين الصلاحية والدور', 'Modifier le Rôle', 'Change Role') }}</h3>
                    <button wire:click="$set('roleModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs">
                    <p class="font-bold text-slate-600 dark:text-slate-300">
                        {{ $t('اختر الدور الجديد للمستخدم:', 'Choisir le nouveau rôle:', 'Select new role for user:') }}
                        <span class="font-black text-[#24BDC3]">{{ $selectedUser->name }}</span>
                    </p>

                    <select wire:model="newRole" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                        @foreach($allRoles as $r)
                            <option value="{{ $r }}">{{ $r }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-2 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('roleModalOpen', false)" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveRole" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('حفظ الدور الجديد', 'Enregistrer', 'Save Role') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 4 — DELETE CONFIRMATION MODAL
    ══════════════════════════════════════ --}}
    @if($deleteConfirmOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl border border-rose-500/30">
                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center mx-auto">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white">{{ $t('تأكيد حذف الحساب', 'Confirmer la Suppression', 'Confirm Deletion') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ $t('هل أنت متأكد من حذف هذا الحساب نهائياً؟', 'Voulez-vous supprimer ce compte ?', 'Are you sure you want to delete this user?') }}</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button wire:click="$set('deleteConfirmOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="deleteUser" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تأكيد الحذف', 'Supprimer', 'Delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 5 — PURGE ALL NON-ADMIN USERS MODAL
    ══════════════════════════════════════ --}}
    @if($purgeConfirmOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 text-center space-y-4 shadow-2xl border border-rose-500/40">
                <div class="w-14 h-14 rounded-2xl bg-rose-600/10 text-rose-600 flex items-center justify-center mx-auto">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-rose-600 dark:text-rose-400">{{ $t('حذف وتصفية جميع الحسابات وإبقاء الأدمن فقط', 'Purger les comptes non-admin', 'Purge All Non-Admin Accounts') }}</h3>
                    <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 font-bold leading-relaxed">
                        {{ $t('تحذير: سيتم حذف جميع حسابات المستخدمين والمشاركين والأعضاء وإبقاء حسابات مسؤولي النظام Super Admin فقط.', 'Attention: Tous les comptes utilisateurs non-admin seront supprimés définitivement.', 'Warning: All user accounts except Super Admin will be permanently deleted.') }}
                    </p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button wire:click="$set('purgeConfirmOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء التصفية', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="purgeAllNonAdminUsers" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('تأكيد الحذف الشامل والتنظيف', 'Confirmer la Purge', 'Confirm Purge') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
