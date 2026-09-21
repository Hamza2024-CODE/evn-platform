<div class="space-y-6" x-data="{ drawerOpen: @entangle('drawerOpen') }">

    {{-- ════ PAGE HEADER & TOOLBAR ════ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-[#06205C] p-6 rounded-3xl text-white shadow-xl border border-slate-700/50 relative overflow-hidden">
        <div class="absolute -end-10 -bottom-10 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="space-y-1 relative z-10">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-xl font-black text-white tracking-wide">سجلات التتبع والتحقيق في الأمان والنظام</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            تتبع حي مباشر — Active Audit Telemetry
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 font-medium">مراقبة وتسجيل كافة العمليات الحساسة، التغييرات، وتأكيدات الأمان لمنظومة المهارات والمنتدى الأفريقي</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap relative z-10">
            <button wire:click="exportCsv"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition border border-white/10 backdrop-blur-md flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>تصدير السجلات (CSV)</span>
            </button>

            <button wire:click="clearFilters"
                    class="px-3.5 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700 text-slate-300 font-bold text-xs transition border border-slate-700 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>إعادة ضبط</span>
            </button>
        </div>
    </div>

    {{-- ════ ANALYTICS METRIC CARDS ════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Logs --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">إجمالي سجلات الأمان</span>
                <span class="text-2xl font-black text-slate-900 dark:text-white font-mono">{{ number_format($totalLogs) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>

        {{-- Auth Logs --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">عمليات المصادقة وتأكيد الهوية</span>
                <span class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ number_format($authLogsCount) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-100 dark:border-emerald-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
        </div>

        {{-- System Events --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">تعديلات وإجراءات المنظومة</span>
                <span class="text-2xl font-black text-amber-600 dark:text-amber-400 font-mono">{{ number_format($systemEvents) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-100 dark:border-amber-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
        </div>

        {{-- Unique IPs --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">عناوين شبكة IP الفريدة</span>
                <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">{{ number_format($uniqueIPs) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center border border-indigo-100 dark:border-indigo-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ════ SEARCH & FILTERS TOOLBAR ════ --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 flex flex-col md:flex-row gap-3 shadow-xs">
        {{-- Search Input --}}
        <div class="relative flex-1">
            <div class="absolute inset-y-0 start-0 ps-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="search"
                   placeholder="بحث بالحدث (Event)، اسم المستخدم، البريد، أو عنوان IP..."
                   class="w-full ps-10 pe-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"/>
        </div>

        {{-- Event Type Filter --}}
        <select wire:model.live="filterEvent"
                class="px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">جميع أنواع الأحداث (All Events)</option>
            @foreach($events as $ev)
                <option value="{{ $ev }}">{{ $ev }}</option>
            @endforeach
        </select>

        {{-- Date Range Filter --}}
        <select wire:model.live="filterDate"
                class="px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">كافة الفترات الزمنية</option>
            <option value="today">سجلات اليوم (Today)</option>
            <option value="week">آخر 7 أيام (Last 7 Days)</option>
            <option value="month">آخر 30 يوم (Last 30 Days)</option>
        </select>
    </div>

    {{-- ════ MAIN AUDIT LOGS TABLE ════ --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/60 text-[11px] font-black tracking-wider uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <th class="px-5 py-4 text-start w-12">#</th>
                        <th class="px-5 py-4 text-start">الحدث والعملية (Event)</th>
                        <th class="px-5 py-4 text-start">المستخدم / الهوية</th>
                        <th class="px-5 py-4 text-start hidden md:table-cell">عنوان IP والبيانات المرجعية</th>
                        <th class="px-5 py-4 text-start">تاريخ ووقت السجل</th>
                        <th class="px-5 py-4 text-end">تفاصيل السجل</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    @forelse($logs as $log)
                        @php
                            $evName = strtoupper($log->event);
                            $badgeStyle = match(true) {
                                str_contains($evName, 'LOGIN') || str_contains($evName, 'AUTH_SUCCESS') => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                                str_contains($evName, 'LOGOUT') => 'bg-slate-100 text-slate-700 dark:bg-slate-700 dark:text-slate-300 border-slate-200 dark:border-slate-600',
                                str_contains($evName, 'UPDATE') || str_contains($evName, 'EDIT') => 'bg-blue-50 text-blue-700 dark:bg-blue-950/50 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                                str_contains($evName, 'CREATE') || str_contains($evName, 'APPROVE') => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300 border-indigo-200 dark:border-indigo-800',
                                str_contains($evName, 'EXPORT') || str_contains($evName, 'DOWNLOAD') => 'bg-purple-50 text-purple-700 dark:bg-purple-950/50 dark:text-purple-300 border-purple-200 dark:border-purple-800',
                                str_contains($evName, 'SECURITY') || str_contains($evName, 'SCAN') => 'bg-amber-50 text-amber-700 dark:bg-amber-950/50 dark:text-amber-300 border-amber-200 dark:border-amber-800',
                                str_contains($evName, 'DELETE') || str_contains($evName, 'REMOVE') => 'bg-rose-50 text-rose-700 dark:bg-rose-950/50 dark:text-rose-300 border-rose-200 dark:border-rose-800',
                                default => 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300 border-slate-200 dark:border-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition group">
                            
                            {{-- ID --}}
                            <td class="px-5 py-4 font-mono font-bold text-slate-400">
                                #{{ $log->id }}
                            </td>

                            {{-- Event Badge --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-mono font-black border {{ $badgeStyle }}">
                                    @if(str_contains($evName, 'LOGIN'))
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                                    @elseif(str_contains($evName, 'UPDATE'))
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    @elseif(str_contains($evName, 'EXPORT'))
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    @else
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                    @endif
                                    <span>{{ $log->event }}</span>
                                </span>
                            </td>

                            {{-- User Info --}}
                            <td class="px-5 py-4">
                                @if($log->user)
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-slate-900 text-amber-400 font-black flex items-center justify-center text-xs shrink-0 border border-slate-700">
                                            {{ mb_substr($log->user->name, 0, 1, 'UTF-8') }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-900 dark:text-white block text-xs leading-snug">{{ $log->user->name }}</span>
                                            <span class="text-[10px] text-slate-400 block font-mono">{{ $log->user->email }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-500 flex items-center justify-center text-xs shrink-0">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        </div>
                                        <span class="font-bold text-slate-500 dark:text-slate-400 text-xs">نظام / زائر تلقائي</span>
                                    </div>
                                @endif
                            </td>

                            {{-- IP Address & Telemetry --}}
                            <td class="px-5 py-4 hidden md:table-cell">
                                <div class="space-y-1">
                                    <span class="font-mono text-xs font-bold text-slate-700 dark:text-slate-300 block">
                                        {{ $log->ip_address ?: '127.0.0.1' }}
                                    </span>
                                    @if($log->user_agent)
                                        <span class="text-[10px] text-slate-400 font-mono block truncate max-w-xs" title="{{ $log->user_agent }}">
                                            {{ Str::limit($log->user_agent, 42) }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            {{-- Timestamp --}}
                            <td class="px-5 py-4">
                                <div class="space-y-0.5">
                                    <span class="font-bold text-slate-800 dark:text-slate-200 block text-xs">
                                        {{ $log->created_at?->diffForHumans() }}
                                    </span>
                                    <span class="text-[10px] font-mono text-slate-400 block">
                                        {{ $log->created_at?->format('Y-m-d H:i:s') }}
                                    </span>
                                </div>
                            </td>

                            {{-- Actions --}}
                            <td class="px-5 py-4 text-end">
                                <button wire:click="openDrawer({{ $log->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-bold text-xs transition border border-slate-200 dark:border-slate-600">
                                    <svg class="w-3.5 h-3.5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <span>التفاصيل</span>
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-400 font-bold space-y-3">
                                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                                <p class="text-sm">لا توجد سجلات تدقيق أمان مطابقة لخيارات البحث والفلاتر المحددة.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    {{-- ════ DETAIL SLIDE-OVER DRAWER ════ --}}
    <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden bg-slate-950/60 backdrop-blur-xs">
        <div class="absolute inset-y-0 end-0 max-w-full flex ps-10">
            <div class="w-screen max-w-lg bg-white dark:bg-slate-900 border-s border-slate-200 dark:border-slate-800 shadow-2xl flex flex-col" @click.away="drawerOpen = false">
                @if($selectedLog)
                    {{-- Drawer Header --}}
                    <div class="px-6 py-5 bg-[#06205C] text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-mono font-black text-sm">
                                #{{ $selectedLog->id }}
                            </div>
                            <div>
                                <h3 class="font-black text-base leading-snug">تفاصيل سجل الأمان {{ $selectedLog->event }}</h3>
                                <span class="text-xs text-blue-200 font-mono">{{ $selectedLog->created_at?->format('Y-m-d H:i:s') }}</span>
                            </div>
                        </div>
                        <button type="button" wire:click="closeDrawer" class="text-white/70 hover:text-white font-bold p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Drawer Body --}}
                    <div class="flex-1 overflow-y-auto p-6 space-y-5">
                        
                        {{-- Event Banner --}}
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 flex items-center justify-between">
                            <div>
                                <span class="text-[11px] text-slate-400 font-bold block">اسم الحدث المسجل</span>
                                <span class="text-base font-black text-blue-600 dark:text-blue-400 font-mono">{{ $selectedLog->event }}</span>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/60 dark:text-blue-200">
                                LOG_ID #{{ $selectedLog->id }}
                            </span>
                        </div>

                        {{-- User Information --}}
                        <div class="space-y-2">
                            <span class="text-xs font-bold text-slate-400 block">المستخدم المنفذ للعملية</span>
                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                @if($selectedLog->user)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-2xl bg-slate-900 text-amber-400 font-black flex items-center justify-center text-sm border border-slate-700">
                                            {{ mb_substr($selectedLog->user->name, 0, 1, 'UTF-8') }}
                                        </div>
                                        <div>
                                            <span class="font-black text-slate-900 dark:text-white block text-sm">{{ $selectedLog->user->name }}</span>
                                            <span class="text-xs text-slate-500 font-mono block">{{ $selectedLog->user->email }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2.5 text-slate-500">
                                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                        <span class="font-bold text-xs">تم التنفيذ بواسطة نظام أوتوماتيكي / زائر</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Telemetry details --}}
                        <div class="space-y-2">
                            <span class="text-xs font-bold text-slate-400 block">بيانات الاتصال والشبكة (Telemetry)</span>
                            <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-3 font-mono text-xs">
                                <div class="flex justify-between border-b border-slate-200 dark:border-slate-700 pb-2">
                                    <span class="text-slate-400 font-sans">عنوان IP المصدر:</span>
                                    <span class="font-bold text-slate-900 dark:text-white">{{ $selectedLog->ip_address ?: '127.0.0.1' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 font-sans block mb-1">معرف متصفح المستخدم (User Agent):</span>
                                    <span class="text-slate-600 dark:text-slate-300 break-all text-[11px] block bg-white dark:bg-slate-900 p-2.5 rounded-xl border border-slate-200 dark:border-slate-700">
                                        {{ $selectedLog->user_agent ?: 'غير متوفر' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Metadata JSON Payload --}}
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-slate-400">البيانات الإضافية (Metadata JSON Payload)</span>
                                <span class="text-[10px] font-mono text-slate-400">JSON Format</span>
                            </div>
                            <div class="p-4 rounded-2xl bg-slate-900 text-emerald-400 font-mono text-xs overflow-x-auto border border-slate-800 shadow-inner">
                                <pre class="whitespace-pre-wrap leading-relaxed">{{ json_encode($selectedLog->metadata ?: [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </div>
                        </div>

                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
