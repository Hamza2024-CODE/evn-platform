<div class="min-h-screen bg-slate-100 dark:bg-slate-950 font-sans print:bg-white print:text-black py-6 px-4 sm:px-6 lg:px-8 print:py-0 print:px-0" dir="rtl">

    {{-- A4 Print Stylesheet --}}
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm 6mm 10mm 6mm;
            }
            html, body {
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            nav, header, footer, .no-print, .print\\:hidden {
                display: none !important;
                visibility: hidden !important;
            }
            .page-break {
                page-break-before: always;
            }
            .avoid-break {
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            table {
                page-break-inside: auto;
                border-collapse: collapse !important;
            }
            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
        }
    </style>

    <div class="max-w-[1600px] mx-auto space-y-6">

        {{-- ══════════════════════════════════════════
             SCREEN TOOLBAR: FILTERS & PRINT ACTIONS (Hidden in print)
        ══════════════════════════════════════════ --}}
        <div class="no-print print:hidden bg-white dark:bg-[#031424] rounded-3xl p-5 shadow-lg border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4 border-b border-slate-100 dark:border-slate-800 pb-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-black text-[#052D48] dark:text-white">
                            التقرير الإحصائي والرسمي لوزارة التكوين والتعليم المهنيين
                        </h1>
                        <p class="text-xs text-slate-500 dark:text-slate-400 font-bold">
                            تصدير وطباعة قائمة المسجلين، الصفات والوظائف الحقيقية، بيانات الجوازات والوفود الرسمية (A4 PDF)
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('admin.registrations') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-900 font-bold text-xs flex items-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>العودة لإدارة التسجيلات</span>
                    </a>

                    <button type="button" onclick="window.print()" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs shadow-lg transition flex items-center gap-2 border border-amber-400 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>طباعة التقرير / حفظ PDF الآن</span>
                    </button>
                </div>
            </div>

            {{-- Livewire Quick Filter Bar --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">تصفية حسب الدولة</label>
                    <select wire:model.live="filterCountry" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 font-bold text-xs">
                        <option value="">-- جميع الدول المشاركة --</option>
                        @foreach($countries as $c)
                            <option value="{{ $c->id }}">{{ $c->name_ar }} ({{ $c->name_fr }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">تصفية حسب الصفة / الفئة</label>
                    <select wire:model.live="filterRole" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 font-bold text-xs">
                        <option value="ALL">-- جميع الفئات والصفات --</option>
                        <option value="VIP">المراقبون والوزراء (VIP Observers)</option>
                        <option value="DELEGATION_HEAD">رؤساء الوفود (Delegation Heads)</option>
                        <option value="EXPERT">الخبراء والمحكمون (Experts & Judges)</option>
                        <option value="COMPETITOR">المتنافسون (Competitors)</option>
                        <option value="SPEAKER">المتحدثون والمحاضرون (Speakers)</option>
                        <option value="MEDIA">الوفد الإعلامي (Press & Media)</option>
                        <option value="ORGANIZER">المنظمون (Organizers)</option>
                        <option value="GUEST">ضيوف معتمدون (Guests)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">تصفية حسب حالة الاعتماد</label>
                    <select wire:model.live="filterStatus" class="w-full px-3 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 font-bold text-xs">
                        <option value="ALL">-- جميع الحالات --</option>
                        @foreach($statuses as $st)
                            <option value="{{ $st->value }}">{{ $st->label() }} ({{ $st->value }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 dark:text-slate-300 mb-1">بحث بالاسم / رقم الجواز</label>
                    <div class="relative">
                        <input type="text" wire:model.live.debounce.300ms="searchTerm" placeholder="ابحث بالاسم، الجواز، المؤسسة..." class="w-full ps-3 pe-8 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 font-bold text-xs">
                        <span class="absolute end-2.5 top-2.5 text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>


        {{-- ══════════════════════════════════════════
             OFFICIAL MINISTERIAL REPORT CONTAINER (A4 PRINTABLE)
        ══════════════════════════════════════════ --}}
        <div class="bg-white text-slate-950 p-6 sm:p-8 rounded-3xl shadow-xl border border-slate-200 print:border-none print:shadow-none print:p-0 print:rounded-none">

            {{-- OFFICIAL HEADER (REPUBLIC & MINISTRY EMBLEMS) --}}
            <div class="border-b-2 border-slate-900 pb-5 mb-6 avoid-break">
                <div class="flex items-center justify-between gap-4 text-center sm:text-start">
                    
                    {{-- Right Logo: Algerian Republic Emblem --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('republic_logo.png') }}" alt="Republic of Algeria" class="h-16 sm:h-20 w-auto object-contain">
                        <div class="text-right">
                            <p class="text-[11px] font-black text-slate-700 uppercase tracking-wide">الجمهورية الجزائرية الديمقراطية الشعبية</p>
                            <p class="text-xs sm:text-sm font-black text-slate-950">وزارة التكوين والتعليم المهنيين</p>
                            <p class="text-[10px] font-bold text-slate-600">Ministère de la Formation et de l'Enseignement Professionnels</p>
                        </div>
                    </div>

                    {{-- Center: Official Event Seal --}}
                    <div class="text-center px-4 hidden md:block">
                        <p class="text-[10px] font-bold text-amber-700 tracking-wider uppercase">تحت الرعاية السامية لوزارة التكوين والتعليم المهنيين</p>
                        <h2 class="text-sm font-black text-slate-900 mt-0.5">منتدى سياسات المهارات لأفريقيا 2026</h2>
                        <p class="text-[10px] font-mono font-bold text-slate-500">WorldSkills Africa Policy Forum & Competitions</p>
                    </div>

                    {{-- Left Logos: Africa Skills & African Union --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('au_logo.png') }}" alt="African Union" class="h-14 sm:h-16 w-auto object-contain">
                        <img src="{{ asset('africa-logo.png') }}" alt="WorldSkills Africa" class="h-14 sm:h-16 w-auto object-contain">
                    </div>
                </div>

                {{-- Report Title & Reference Banner --}}
                <div class="mt-4 pt-3 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
                    <div>
                        <span class="inline-block px-3 py-1 bg-slate-900 text-white font-black text-[11px] rounded-lg">
                            وثيقة إدارية رسمية — تقرير المسجلين والوفود المعتمدة
                        </span>
                        <span class="ms-2 font-bold text-slate-700">
                            الطبعة: {{ $activeEdition?->name_ar ?? 'طبعة 2026' }} (الجزائر العاصمة)
                        </span>
                    </div>

                    <div class="flex items-center gap-4 text-[11px] text-slate-600 font-mono">
                        <div>
                            <span class="font-bold text-slate-400">الرقم المرجعي:</span>
                            <span class="font-black text-slate-900">{{ $reportRefNumber }}</span>
                        </div>
                        <div>
                            <span class="font-bold text-slate-400">تاريخ الاستخراج:</span>
                            <span class="font-black text-slate-900">{{ $generationTimestamp }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════
                 EXECUTIVE STATISTICAL SUMMARY TILES
            ══════════════════════════════════════════ --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6 avoid-break">
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                    <span class="block text-[11px] font-bold text-slate-500 uppercase">إجمالي طلبات التسجيل</span>
                    <span class="block text-2xl font-black text-slate-900 font-mono mt-0.5">{{ $totalRegistered }}</span>
                    <span class="text-[10px] text-slate-400 font-bold">جميع الفئات المسجلة بالمنصة</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-emerald-50/80 border border-emerald-200 text-center">
                    <span class="block text-[11px] font-bold text-emerald-800 uppercase">المعتمدون رسمياً (مقبول)</span>
                    <span class="block text-2xl font-black text-emerald-700 font-mono mt-0.5">{{ $approvedCount }}</span>
                    <span class="text-[10px] text-emerald-600 font-bold">جاهزون لإصدار الشارات والتأشيرة</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-amber-50/80 border border-amber-200 text-center">
                    <span class="block text-[11px] font-bold text-amber-800 uppercase">قيد المراجعة والتدقيق</span>
                    <span class="block text-2xl font-black text-amber-700 font-mono mt-0.5">{{ $pendingCount }}</span>
                    <span class="text-[10px] text-amber-600 font-bold">في انتظار استكمال الوثائق</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-blue-50/80 border border-blue-200 text-center">
                    <span class="block text-[11px] font-bold text-blue-800 uppercase">الدول والوفود المشاركة</span>
                    <span class="block text-2xl font-black text-blue-700 font-mono mt-0.5">{{ $countriesRepresented }}</span>
                    <span class="text-[10px] text-blue-600 font-bold">دول أفريقية ودولية معتمدة</span>
                </div>
            </div>

            {{-- ══════════════════════════════════════════
                 SUMMARY TABLE OF TOP PARTICIPATING DELEGATIONS
            ══════════════════════════════════════════ --}}
            @if($delegationsSummary->isNotEmpty() && empty($filterCountry))
                <div class="mb-6 p-4 rounded-2xl bg-slate-50/80 border border-slate-200 avoid-break">
                    <h3 class="text-xs font-black text-slate-900 mb-2.5 flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>توزيع المسجلين حسب الوفود والدول الرسمية:</span>
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2 text-xs">
                        @foreach($delegationsSummary as $d)
                            <div class="px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between text-[11px]">
                                <span class="font-bold text-slate-800 truncate" title="{{ $d->name_ar }}">
                                    [{{ $d->iso2 }}] {{ $d->name_ar }}
                                </span>
                                <span class="font-mono font-black text-slate-900 bg-slate-100 px-1.5 py-0.5 rounded text-[10px]">
                                    {{ $d->approved_registrations_count }}/{{ $d->registrations_count }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ══════════════════════════════════════════
                 COMPREHENSIVE MINISTERIAL DETAIL TABLE
            ══════════════════════════════════════════ --}}
            <div class="overflow-x-auto">
                <table class="w-full text-right text-xs border border-slate-300">
                    <thead class="bg-slate-900 text-white text-[11px] font-black uppercase">
                        <tr>
                            <th class="py-2.5 px-2 border border-slate-700 text-center w-8">#</th>
                            <th class="py-2.5 px-2.5 border border-slate-700 text-center">رقم الاعتماد</th>
                            <th class="py-2.5 px-3 border border-slate-700">الاسم الكامل (العربية واللاتينية)</th>
                            <th class="py-2.5 px-2.5 border border-slate-700">الدولة / الوفد</th>
                            <th class="py-2.5 px-2.5 border border-slate-700 text-center">رقم جواز السفر</th>
                            <th class="py-2.5 px-3 border border-slate-700">الصفة / الوظيفة الحقيقية</th>
                            <th class="py-2.5 px-2.5 border border-slate-700">الهيئة / المؤسسة</th>
                            <th class="py-2.5 px-2.5 border border-slate-700">الاتصال (الهاتف / البريد)</th>
                            <th class="py-2.5 px-2 border border-slate-700 text-center">حالة الاعتماد</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 text-[11px]">
                        @forelse($registrations as $index => $reg)
                            @php
                                $p = $reg->participant;
                                $nameAr = trim(($p?->first_name_ar ?? '') . ' ' . ($p?->last_name_ar ?? ''));
                                $nameLatin = trim(($p?->first_name_fr ?? $p?->first_name_en ?? '') . ' ' . ($p?->last_name_fr ?? $p?->last_name_en ?? ''));
                                $statusVal = $reg->status instanceof \BackedEnum ? $reg->status->value : (string)($reg->status ?? 'PENDING');
                                $isApproved = $statusVal === 'APPROVED';
                                $isRejected = $statusVal === 'REJECTED';
                            @endphp
                            <tr class="hover:bg-slate-50 transition {{ $index % 2 === 1 ? 'bg-slate-50/50' : '' }}">
                                
                                {{-- # --}}
                                <td class="py-2 px-1.5 border border-slate-300 text-center font-mono font-bold text-slate-500 text-[10px]">
                                    {{ $index + 1 }}
                                </td>

                                {{-- Registration Number --}}
                                <td class="py-2 px-2 border border-slate-300 text-center font-mono font-black text-slate-800 text-[10px]">
                                    {{ $reg->registration_number }}
                                </td>

                                {{-- Full Name --}}
                                <td class="py-2 px-3 border border-slate-300">
                                    <div class="font-black text-slate-900 leading-tight">
                                        {{ $nameAr ?: ($reg->user?->name ?? '—') }}
                                    </div>
                                    @if($nameLatin)
                                        <div class="text-[10px] font-mono text-slate-600 font-semibold" dir="ltr">
                                            {{ $nameLatin }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Country / Delegation --}}
                                <td class="py-2 px-2.5 border border-slate-300">
                                    <div class="font-bold text-slate-800">
                                        {{ $reg->country?->name_ar ?? 'غير محدد' }}
                                    </div>
                                    <div class="text-[10px] font-mono text-slate-500">
                                        [{{ $reg->country?->iso2 ?? '--' }}] {{ $reg->country?->name_fr ?? '' }}
                                    </div>
                                </td>

                                {{-- Passport Number & Expiry --}}
                                <td class="py-2 px-2 border border-slate-300 text-center">
                                    <div class="font-mono font-black text-slate-900">
                                        {{ $p?->passport_number ?: ($p?->national_id ?: '—') }}
                                    </div>
                                    @if($p?->passport_expiry)
                                        <div class="text-[9px] font-mono text-slate-500">
                                            صلاحية: {{ $p->passport_expiry }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Real Job Title & Capacity --}}
                                <td class="py-2 px-3 border border-slate-300">
                                    <div class="font-black text-slate-900">
                                        {{ $reg->job_title ?: ($reg->skill?->name_ar ?? 'اعتماد عام') }}
                                    </div>
                                    @if($reg->skill)
                                        <div class="text-[10px] text-amber-700 font-bold">
                                            المجال: {{ $reg->skill->name_ar }}
                                        </div>
                                    @endif
                                </td>

                                {{-- Organization --}}
                                <td class="py-2 px-2.5 border border-slate-300">
                                    <div class="font-bold text-slate-800">
                                        {{ $reg->organization_name ?: ($p?->organization?->name_ar ?? 'وزارة / هيئة وطنية') }}
                                    </div>
                                </td>

                                {{-- Contact Phone & Email --}}
                                <td class="py-2 px-2.5 border border-slate-300 text-[10px] font-mono">
                                    @if($p?->phone)
                                        <div class="text-slate-800 font-bold" dir="ltr">{{ $p->phone }}</div>
                                    @endif
                                    <div class="text-slate-500 truncate max-w-[150px]" dir="ltr">
                                        {{ $p?->email ?? $reg->user?->email ?? '—' }}
                                    </div>
                                </td>

                                {{-- Status Badge --}}
                                <td class="py-2 px-2 border border-slate-300 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-black uppercase {{ $isApproved ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : ($isRejected ? 'bg-rose-100 text-rose-800 border border-rose-300' : 'bg-amber-100 text-amber-800 border border-amber-300') }}">
                                        {{ $reg->status instanceof \App\Enums\ParticipantStatus ? $reg->status->label() : $statusVal }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-slate-500 font-bold text-xs">
                                    لا توجد تسجيلات مطابقة لمعايير البحث والتصفية المحددة.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ══════════════════════════════════════════
                 OFFICIAL MINISTERIAL SIGNATURES & SEALS BLOCK
            ══════════════════════════════════════════ --}}
            <div class="mt-8 pt-6 border-t-2 border-slate-800 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center text-xs avoid-break">
                
                {{-- Accreditation Office --}}
                <div class="p-4 rounded-xl border border-slate-200">
                    <p class="font-black text-slate-900">مصلحة التسجيل وضبط الاعتمادات</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Bureau des Inscriptions et Accréditations</p>
                    <div class="h-16 mt-3 border-b border-dashed border-slate-300 flex items-end justify-center pb-1 text-[10px] text-slate-400">
                        التوقيع والمصادقة
                    </div>
                </div>

                {{-- Organizing Committee President --}}
                <div class="p-4 rounded-xl border border-slate-200">
                    <p class="font-black text-slate-900">رئيس اللجنة التنظيمية العليا</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Président du Comité d'Organisation</p>
                    <div class="h-16 mt-3 border-b border-dashed border-slate-300 flex items-end justify-center pb-1 text-[10px] text-slate-400">
                        التوقيع والمصادقة
                    </div>
                </div>

                {{-- Ministry Official Visa & Seal --}}
                <div class="p-4 rounded-xl border-2 border-slate-900 bg-slate-50">
                    <p class="font-black text-slate-950">تأشيرة وزارة التكوين والتعليم المهنيين</p>
                    <p class="text-[10px] text-slate-600 mt-0.5">Visa & Sceau Officiel du Ministère</p>
                    <div class="h-16 mt-3 flex items-center justify-center text-[10px] font-bold text-slate-400 border border-dashed border-slate-300 rounded-lg">
                        مكان الختم الرسمي للوزارة
                    </div>
                </div>

            </div>

            {{-- Document Footer Note --}}
            <div class="mt-4 pt-3 border-t border-slate-200 text-center text-[10px] text-slate-500 font-mono">
                وثيقة رسمية صادرة آلياً عن المنصة الرقمية الرسمية لمنتدى سياسات المهارات لأفريقيا 2026 — الجمهورية الجزائرية الديمقراطية الشعبية
            </div>

        </div>

    </div>

</div>
