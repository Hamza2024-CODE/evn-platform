<div class="space-y-6" x-data="{ formOpen: @entangle('formOpen'), drawerOpen: @entangle('drawerOpen'), pdfModalOpen: @entangle('pdfModalOpen'), deleteConfirmOpen: @entangle('deleteConfirmOpen') }">

    {{-- ════ PAGE HEADER & STATS ════ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-[#06205C] p-6 rounded-3xl text-white shadow-xl border border-slate-700/50 relative overflow-hidden">
        <div class="absolute -end-10 -bottom-10 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="space-y-1 relative z-10">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-white tracking-wide">إدارة التخصصات والمهن الرسمية</h1>
                    <p class="text-xs text-slate-300 font-medium">لوحة تحكم إدارة وتأهيل التخصصات الـ 64، ضبط الصور، دفاتر الشروط (PDF) وإظهار المهن للزوار</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap relative z-10">
            <button wire:click="exportExcel"
                    class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition border border-white/10 backdrop-blur-md flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>تصدير Excel</span>
            </button>

            <button wire:click="toggleAllShowOnHome(true)"
                    title="إظهار كافة التخصصات المعتمدة على الصفحة الرئيسية للزوار"
                    class="px-3.5 py-2.5 rounded-xl bg-emerald-500/20 hover:bg-emerald-500/30 text-emerald-200 font-bold text-xs transition border border-emerald-500/30 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <span>إظهار الكل بالرئيسية</span>
            </button>

            <button wire:click="openCreate"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-black text-xs transition shadow-lg shadow-blue-600/30 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>إضافة تخصص جديد</span>
            </button>
        </div>
    </div>

    {{-- ════ ANALYTICS METRIC CARDS ════ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Skills --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">إجمالي التخصصات</span>
                <span class="text-2xl font-black text-slate-900 dark:text-white font-mono">{{ $totalSkills }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 flex items-center justify-center border border-blue-100 dark:border-blue-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>

        {{-- Active Skills --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">التخصصات النشطة بالمنصة</span>
                <span class="text-2xl font-black text-emerald-600 dark:text-emerald-400 font-mono">{{ $activeSkills }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center border border-emerald-100 dark:border-emerald-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        {{-- Visible on Homepage --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">معروضة بالرئيسية للزوار</span>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">{{ $homeSkills }}</span>
                    <span class="text-[11px] font-bold text-slate-400">من {{ $totalSkills }}</span>
                </div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center border border-indigo-100 dark:border-indigo-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
        </div>

        {{-- Categories Count --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-700 shadow-sm flex items-center justify-between">
            <div class="space-y-1">
                <span class="text-xs font-bold text-slate-500 dark:text-slate-400 block">القطاعات والفئات المهنية</span>
                <span class="text-2xl font-black text-purple-600 dark:text-purple-400 font-mono">{{ count($categories) }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-purple-50 dark:bg-purple-900/30 text-purple-600 dark:text-purple-400 flex items-center justify-center border border-purple-100 dark:border-purple-800">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- ════ FILTERS & SEARCH TOOLBAR ════ --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200 dark:border-slate-700 p-4 flex flex-col md:flex-row gap-3 shadow-xs">
        {{-- Search Input --}}
        <div class="relative flex-1">
            <div class="absolute inset-y-0 start-0 ps-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                </svg>
            </div>
            <input wire:model.live.debounce.300ms="search" type="search"
                   placeholder="بحث باسم التخصص بالعربية، الفرنسية، الكود (مثل SKILL-39)..."
                   class="w-full ps-10 pe-4 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 transition"/>
        </div>

        {{-- Category Filter --}}
        <select wire:model.live="filterCategory"
                class="px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">جميع القطاعات والفئات (All Categories)</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name_ar ?? $cat->name_fr }}</option>
            @endforeach
        </select>

        {{-- Active Status Filter --}}
        <select wire:model.live="filterStatus"
                class="px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">حالة المنصة (الكل)</option>
            <option value="1">نشط ومعتمد بالمنصة</option>
            <option value="0">معطل بالمنصة</option>
        </select>

        {{-- Show On Home Filter --}}
        <select wire:model.live="filterShowHome"
                class="px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">العرض بالرئيسية (الكل)</option>
            <option value="1">معروض على الصفحة الرئيسية</option>
            <option value="0">مخفي من الصفحة الرئيسية</option>
        </select>
    </div>

    {{-- ════ MAIN SKILLS TABLE ════ --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-start text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 dark:bg-slate-900/60 text-[11px] font-black tracking-wider uppercase text-slate-500 dark:text-slate-400 border-b border-slate-200 dark:border-slate-700">
                        <th class="px-5 py-4 text-start w-10">#</th>
                        <th class="px-5 py-4 text-start">التخصص المهني والصورة التوصيفية</th>
                        <th class="px-5 py-4 text-start hidden md:table-cell">الاسم بالفرنسية / English</th>
                        <th class="px-5 py-4 text-start hidden lg:table-cell">القطاع / الفئة</th>
                        <th class="px-5 py-4 text-center">التوصيف الفني (PDF)</th>
                        <th class="px-5 py-4 text-center">حالة المنصة</th>
                        <th class="px-5 py-4 text-center">العرض بالرئيسية للزوار</th>
                        <th class="px-5 py-4 text-end">الإجراءات والعمليات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/60">
                    @forelse($skills as $skill)
                        @php
                            $pdfUrl   = $skill->getPdfUrl();
                            $imgUrl   = $skill->getSkillImageUrl();
                        @endphp
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/40 transition group">
                            
                            {{-- ID / Sort --}}
                            <td class="px-5 py-4 font-mono font-bold text-slate-400">
                                {{ $skill->sort_order ?: $skill->id }}
                            </td>

                            {{-- Skill Image & AR Name & Code --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    {{-- Image Thumbnail with Fallback Icon --}}
                                    <div class="w-14 h-12 rounded-xl bg-slate-900 overflow-hidden shrink-0 border border-slate-200 dark:border-slate-700 relative shadow-sm group-hover:scale-105 transition-transform duration-300">
                                        <img src="{{ $imgUrl }}"
                                             alt="{{ $skill->name_ar }}"
                                             class="w-full h-full object-cover"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="w-full h-full bg-gradient-to-tr from-slate-900 to-slate-800 hidden items-center justify-center text-amber-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <div>
                                        <button wire:click="openDrawer({{ $skill->id }})"
                                                class="text-sm font-black text-slate-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition text-start block leading-snug">
                                            {{ $skill->name_ar }}
                                        </button>
                                        <div class="flex items-center gap-2 mt-1">
                                            @if($skill->code)
                                                <span class="px-2 py-0.5 rounded-md font-mono text-[10px] font-black bg-blue-50 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                                                    {{ $skill->code }}
                                                </span>
                                            @endif
                                            <span class="text-[10px] font-medium text-slate-400">العمر: {{ $skill->min_age ?? 16 }}-{{ $skill->max_age ?? 25 }} سنة</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- FR / EN Name --}}
                            <td class="px-5 py-4 hidden md:table-cell">
                                <div class="space-y-0.5">
                                    <div class="font-bold text-slate-700 dark:text-slate-200">{{ $skill->name_fr ?: '—' }}</div>
                                    @if($skill->name_en)
                                        <div class="text-[11px] text-slate-400 font-medium">{{ $skill->name_en }}</div>
                                    @endif
                                </div>
                            </td>

                            {{-- Category Badge --}}
                            <td class="px-5 py-4 hidden lg:table-cell">
                                @if($skill->category)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[11px] font-bold bg-purple-50 text-purple-700 dark:bg-purple-950/50 dark:text-purple-300 border border-purple-200 dark:border-purple-800">
                                        <svg class="w-3.5 h-3.5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 11h.01M7 15h.01M13 7h.01M13 11h.01M13 15h.01M19 7h.01M19 11h.01M19 15h.01"/>
                                        </svg>
                                        <span>{{ $skill->category->name_ar ?? $skill->category->name_fr }}</span>
                                    </span>
                                @else
                                    <span class="text-slate-400 font-medium">—</span>
                                @endif
                            </td>

                            {{-- PDF Technical Spec --}}
                            <td class="px-5 py-4 text-center">
                                @if($pdfUrl)
                                    <button wire:click="openPdfModal({{ $skill->id }})"
                                            title="معاينة وقراءة ملف التوصيف الفني PDF"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800 text-xs font-bold transition shadow-2xs">
                                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V7.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 1H7a2 2 0 00-2 2v16a2 2 0 002 2z"/>
                                        </svg>
                                        <span>عرض PDF</span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800 text-[11px] font-bold">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        <span>غير مرفق</span>
                                    </span>
                                @endif
                            </td>

                            {{-- Platform Active Toggle --}}
                            <td class="px-5 py-4 text-center">
                                <button wire:click="toggleActive({{ $skill->id }})"
                                        title="تغيير حالة الاعتماد والتنشيط بالمنصة"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition {{ $skill->is_active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-600 hover:bg-slate-200' }}">
                                    <svg class="w-3.5 h-3.5 {{ $skill->is_active ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $skill->is_active ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}"/>
                                    </svg>
                                    <span>{{ $skill->is_active ? 'نشط ومعتمد' : 'معطل' }}</span>
                                </button>
                            </td>

                            {{-- Homepage Visibility Toggle --}}
                            <td class="px-5 py-4 text-center">
                                <button wire:click="toggleShowOnHome({{ $skill->id }})"
                                        title="{{ $skill->show_on_home ? 'انقر لإخفاء التخصص من الصفحة الرئيسية للزوار' : 'انقر لإظهار التخصص في الصفحة الرئيسية للزوار' }}"
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold transition {{ $skill->show_on_home ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/50 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-800 hover:bg-indigo-100' : 'bg-slate-100 text-slate-500 dark:bg-slate-700 dark:text-slate-400 border border-slate-200 dark:border-slate-600 hover:bg-slate-200' }}">
                                    @if($skill->show_on_home)
                                        <svg class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        <span>معروض بالرئيسية</span>
                                    @else
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858-5.908a8.962 8.962 0 013.682-.763c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m-3.321-3.321a3 3 0 00-4.243-4.243M3 3l18 18"/>
                                        </svg>
                                        <span>مخفي</span>
                                    @endif
                                </button>
                            </td>

                            {{-- Actions Column (Explicit, High Contrast Vector SVG Icons) --}}
                            <td class="px-5 py-4 text-end">
                                <div class="flex items-center justify-end gap-1.5">
                                    {{-- Drawer Details Button --}}
                                    <button wire:click="openDrawer({{ $skill->id }})"
                                            title="عرض التفاصيل في لوحة جانبية"
                                            class="p-2 rounded-xl text-slate-600 hover:text-indigo-600 bg-slate-100 hover:bg-indigo-50 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>

                                    {{-- Edit Button --}}
                                    <button wire:click="openEdit({{ $skill->id }})"
                                            title="تعديل بيانات التخصص، الصور ورفع الـ PDF"
                                            class="p-2 rounded-xl text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 dark:bg-blue-950/50 dark:text-blue-400 dark:hover:bg-blue-900/60 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    {{-- Delete Button --}}
                                    <button wire:click="confirmDelete({{ $skill->id }})"
                                            title="حذف التخصص"
                                            class="p-2 rounded-xl text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 dark:bg-rose-950/50 dark:text-rose-400 dark:hover:bg-rose-900/60 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-400 font-bold space-y-3">
                                <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 dark:bg-slate-700/50 flex items-center justify-center text-slate-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <p class="text-sm">لا توجد تخصصات مطابقة لخيارات الفلترة والبحث المحددة.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($skills->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/30">
                {{ $skills->links() }}
            </div>
        @endif
    </div>

    {{-- ════ CREATE / EDIT FORM MODAL ════ --}}
    <div x-show="formOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700 space-y-5 max-h-[92vh] overflow-y-auto" @click.away="formOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-50 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 flex items-center justify-center font-black">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 dark:text-white">
                            {{ $isEditing ? 'تعديل تخصص مهني، وصوره ومستنداته' : 'إضافة تخصص جديد للمنافسة' }}
                        </h3>
                        <p class="text-xs text-slate-500">إدخال تسميات التخصص باللغات الرسمية، ربط الصورة والمستند PDF</p>
                    </div>
                </div>
                <button type="button" @click="formOpen = false" class="p-2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form wire:submit="save" class="space-y-4">
                
                {{-- Names AR / FR / EN --}}
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">اسم التخصص المهني بالعربية *</label>
                        <input wire:model="name_ar" type="text" placeholder="مثال: تطوير تقنيات الويب" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500">
                        @error('name_ar') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">الاسم بالفرنسية (Nom en français) *</label>
                            <input wire:model="name_fr" type="text" placeholder="Technologies Web" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500">
                            @error('name_fr') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">الاسم بالإنكليزية (English Name)</label>
                            <input wire:model="name_en" type="text" placeholder="Web Technologies" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Code & Category --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">كود التخصص المعياري (Code)</label>
                        <input wire:model="code" type="text" placeholder="SKILL-39" class="w-full px-3.5 py-2.5 text-xs font-mono font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">القطاع / الفئة المهنية</label>
                        <select wire:model="category_id" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-blue-500">
                            <option value="">اختيار الفئة</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name_ar }} ({{ $cat->name_fr }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Image Upload Section --}}
                <div class="p-4 rounded-2xl bg-purple-50/60 dark:bg-purple-950/30 border border-purple-200 dark:border-purple-800/60 space-y-3">
                    <label class="text-xs font-black text-purple-900 dark:text-purple-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>رفع صورة التخصص / أو رابط مباشر:</span>
                    </label>
                    <input type="file" wire:model="image_file" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-purple-600 file:text-white hover:file:bg-purple-700 cursor-pointer">
                    <input wire:model="image_path" type="text" placeholder="أو أدخل رابط صورة مباشر (URL)..." class="w-full px-3.5 py-2 text-xs font-mono rounded-xl border border-purple-200 dark:border-purple-700 bg-white dark:bg-slate-900 dark:text-white">
                </div>

                {{-- Age Limits --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">الحد الأدنى للأعمار (سنوات)</label>
                        <input wire:model="min_age" type="number" placeholder="16" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white">
                    </div>
                    <div>
                        <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">الحد الأقصى للأعمار (سنوات)</label>
                        <input wire:model="max_age" type="number" placeholder="25" class="w-full px-3.5 py-2.5 text-xs font-bold rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white">
                    </div>
                </div>

                {{-- PDF Upload Section --}}
                <div class="p-4 rounded-2xl bg-blue-50/60 dark:bg-blue-950/30 border border-blue-200 dark:border-blue-800/60 space-y-2">
                    <label class="text-xs font-black text-blue-900 dark:text-blue-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                        </svg>
                        <span>رفع / استبدال ملف التوصيف الفني PDF للتخصص:</span>
                    </label>
                    <input type="file" wire:model="pdf_file" accept=".pdf" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-600 file:text-white hover:file:bg-blue-700 cursor-pointer">
                    @error('pdf_file') <span class="text-xs text-rose-500 font-bold block">{{ $message }}</span> @enderror
                </div>

                {{-- Description AR --}}
                <div>
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-300 mb-1 block">الوصف والتفاصيل بالعربية</label>
                    <textarea wire:model="description_ar" rows="3" class="w-full px-3.5 py-2.5 text-xs font-medium rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 dark:text-white"></textarea>
                </div>

                {{-- Toggles --}}
                <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_active" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                        <div>
                            <span class="text-xs font-bold text-slate-900 dark:text-white block">تفعيل واعتماد التخصص بالمنصة</span>
                            <span class="text-[11px] text-slate-500 block">يسمح بالتسجيل واختيار التخصص ضمن البعثات والمنافسات</span>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 cursor-pointer border-t border-slate-200 dark:border-slate-700 pt-3">
                        <input type="checkbox" wire:model="show_on_home" class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                        <div>
                            <span class="text-xs font-bold text-slate-900 dark:text-white block">إظهار التخصص في الصفحة الرئيسية للزوار</span>
                            <span class="text-[11px] text-slate-500 block">يعرض بطاقة التخصص مباشرة بالصفحة الرئيسية لزوار البوابة</span>
                        </div>
                    </label>
                </div>

                <div class="flex gap-3 pt-3">
                    <button type="submit" class="flex-1 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs transition shadow-md">
                        {{ $isEditing ? 'حفظ التعديلات والملفات' : 'إضافة التخصص والملفات' }}
                    </button>
                    <button type="button" @click="formOpen = false" class="px-5 py-3 rounded-xl border border-slate-200 dark:border-slate-700 font-black text-xs text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        إلغاء
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- ════ IN-PLATFORM PDF PREVIEW MODAL ════ --}}
    <div x-show="pdfModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 rounded-3xl w-full max-w-5xl h-[92vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200 dark:border-slate-700">
            <div class="px-6 py-4 bg-[#06205C] text-white flex items-center justify-between border-b border-blue-900 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-400 text-slate-950 flex items-center justify-center font-black shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V7.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 1H7a2 2 0 00-2 2v16a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-white leading-tight">{{ $pdfModalTitle ?? 'معاينة ملف التوصيف الفني PDF' }}</h3>
                        <span class="text-[10px] text-amber-300 font-mono font-bold block">مستند التوصيف الفني والمعايير المعتمد — WorldSkills</span>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    @if($pdfModalUrl)
                        <a href="{{ $pdfModalUrl }}" download class="px-3.5 py-1.5 rounded-xl bg-amber-400 hover:bg-amber-500 text-slate-950 font-black text-xs transition shadow-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                            <span>تحميل نسخة PDF</span>
                        </a>
                    @endif
                    <button wire:click="closePdfModal" class="p-2 text-white/70 hover:text-white font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex-1 bg-slate-100 dark:bg-slate-950 p-2 overflow-hidden">
                @if($pdfModalUrl)
                    <iframe src="{{ $pdfModalUrl }}#toolbar=1&navpanes=0" class="w-full h-full rounded-2xl border border-slate-300 dark:border-slate-800 shadow-inner"></iframe>
                @else
                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 font-bold space-y-3">
                        <svg class="w-16 h-16 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p>لا يوجد ملف PDF مخصص لهذا التخصص حالياً.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ════ DETAIL SLIDE-OVER DRAWER ════ --}}
    <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 overflow-hidden bg-slate-950/60 backdrop-blur-xs">
        <div class="absolute inset-y-0 end-0 max-w-full flex ps-10">
            <div class="w-screen max-w-md bg-white dark:bg-slate-900 border-s border-slate-200 dark:border-slate-800 shadow-2xl flex flex-col" @click.away="drawerOpen = false">
                @if($selectedSkill)
                    <div class="px-6 py-5 bg-[#06205C] text-white flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-mono font-black text-sm">
                                {{ $selectedSkill->code ?: 'SK' }}
                            </div>
                            <div>
                                <h3 class="font-black text-base leading-snug">{{ $selectedSkill->name_ar }}</h3>
                                <span class="text-xs text-blue-200">{{ $selectedSkill->name_fr }}</span>
                            </div>
                        </div>
                        <button type="button" @click="drawerOpen = false" class="text-white/70 hover:text-white font-bold p-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto p-6 space-y-5">
                        {{-- Image Banner --}}
                        <div class="h-44 rounded-2xl overflow-hidden bg-slate-900 border border-slate-200 dark:border-slate-700 relative">
                            <img src="{{ $selectedSkill->getSkillImageUrl() }}" class="w-full h-full object-cover">
                            <div class="absolute bottom-3 start-3 px-3 py-1 rounded-lg bg-black/60 backdrop-blur-sm text-white font-mono text-xs font-bold">
                                {{ $selectedSkill->code ?: 'SKILL-' . $selectedSkill->id }}
                            </div>
                        </div>

                        {{-- Category Badge --}}
                        <div class="space-y-1">
                            <span class="text-xs text-slate-400 font-bold block">القطاع / الفئة</span>
                            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">
                                {{ $selectedSkill->category?->name_ar ?: 'غير محدد' }}
                            </div>
                        </div>

                        {{-- Age requirements --}}
                        <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                            <div>
                                <span class="text-[11px] text-slate-400 block font-bold">الحد الأدنى للسن</span>
                                <span class="text-sm font-black text-slate-900 dark:text-white">{{ $selectedSkill->min_age ?? 16 }} سنة</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block font-bold">الحد الأقصى للسن</span>
                                <span class="text-sm font-black text-slate-900 dark:text-white">{{ $selectedSkill->max_age ?? 25 }} سنة</span>
                            </div>
                        </div>

                        {{-- Descriptions --}}
                        <div class="space-y-2">
                            <span class="text-xs font-bold text-slate-400 block">التفاصيل والوصف</span>
                            <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300 font-medium">
                                {{ $selectedSkill->description_ar ?: 'لا يوجد وصف متاح حالياً.' }}
                            </p>
                        </div>

                        {{-- Toggles summary --}}
                        <div class="space-y-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-500">حالة الاعتماد بالمنصة:</span>
                                <span class="font-black {{ $selectedSkill->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                    {{ $selectedSkill->is_active ? 'نشط ومعتمد' : 'معطل' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-500">العرض في الرئيسية للزوار:</span>
                                <span class="font-black {{ $selectedSkill->show_on_home ? 'text-indigo-600' : 'text-slate-400' }}">
                                    {{ $selectedSkill->show_on_home ? 'معروض' : 'مخفي' }}
                                </span>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="pt-4 space-y-2">
                            @if($selectedSkill->getPdfUrl())
                                <button wire:click="openPdfModal({{ $selectedSkill->id }})"
                                        class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs transition shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V7.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 1H7a2 2 0 00-2 2v16a2 2 0 002 2z"/>
                                    </svg>
                                    <span>معاينة ملف التوصيف الفني (PDF)</span>
                                </button>
                            @endif

                            <button wire:click="openEdit({{ $selectedSkill->id }})"
                                    class="w-full py-3 rounded-xl border border-slate-200 dark:border-slate-700 font-bold text-xs text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                                تعديل بيانات التخصص
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ════ DELETE CONFIRMATION MODAL ════ --}}
    <div x-show="deleteConfirmOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-700 text-center space-y-4">
            <div class="w-14 h-14 mx-auto rounded-full bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 flex items-center justify-center border border-rose-100 dark:border-rose-800">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-black text-slate-900 dark:text-white">تأكيد حذف التخصص</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">هل أنت تأكد من رغبتك في حذف هذا التخصص؟ لا يمكن التراجع عن هذه العملية.</p>
            </div>
            <div class="flex gap-3 pt-2">
                <button wire:click="deleteSkill" class="flex-1 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs transition">
                    نعم، حذف التخصص
                </button>
                <button type="button" @click="deleteConfirmOpen = false" class="flex-1 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 font-bold text-xs text-slate-600 dark:text-slate-300">
                    إلغاء
                </button>
            </div>
        </div>
    </div>

</div>
