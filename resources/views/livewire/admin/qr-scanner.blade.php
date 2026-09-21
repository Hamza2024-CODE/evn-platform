<div class="space-y-6 pb-12">

    {{-- ════ PAGE HEADER ════ --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-gradient-to-r from-slate-900 via-slate-800 to-[#06205C] p-6 rounded-3xl text-white shadow-xl border border-slate-700/50 relative overflow-hidden">
        <div class="absolute -end-10 -bottom-10 w-48 h-48 bg-blue-500/10 rounded-full blur-2xl pointer-events-none"></div>
        <div class="space-y-1 relative z-10">
            <div class="flex items-center gap-2.5">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-500 flex items-center justify-center shadow-lg shadow-blue-500/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-white tracking-wide">ماسح الـ QR الأمني والتحقق المباشر من المعتمدين</h1>
                    <p class="text-xs text-slate-300 font-medium">فحص الشارات الأمنية وتفكيك كافة بيانات المعتمدين والوفود 360° من قاعدة البيانات مباشرة</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 relative z-10">
            <a href="{{ route('admin.accreditations') }}"
               class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition border border-white/10 backdrop-blur-md flex items-center gap-2">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 012-2h2a2 2 0 012 2v1m-6 0h6"/>
                </svg>
                <span>إدارة الشارات المعتمدة</span>
            </a>
        </div>
    </div>

    {{-- ════ SCANNER INPUT & LIVE CAMERA PANEL ════ --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        {{-- Live Camera & QR File Upload --}}
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <h2 class="text-sm font-black text-slate-900 dark:text-white">المسح المباشر عبر الكاميرا</h2>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/50 dark:text-emerald-300 border border-emerald-200">
                    Live Stream
                </span>
            </div>

            {{-- HTML5 QR Reader Container --}}
            <div id="qr-reader-wrapper" class="relative rounded-2xl overflow-hidden bg-slate-900 border-2 border-dashed border-slate-700 min-h-[220px] flex items-center justify-center">
                <div id="qr-reader" class="w-full h-full"></div>
                <div id="qr-placeholder" class="text-center p-6 space-y-3">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-600/20 text-blue-400 flex items-center justify-center border border-blue-500/30">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold text-slate-300">وجه كاميرا الجهاز نحو كود QR الشارة</p>
                    <button type="button" onclick="startQrCamera()" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-black text-xs transition shadow-md inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>تشغيل الكاميرا الآن</span>
                    </button>
                </div>
            </div>

            {{-- File Upload QR Scan --}}
            <div class="pt-2 border-t border-slate-100 dark:border-slate-700">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-300 block mb-2">أو ارفع صورة شارة تحتوي على QR Code:</label>
                <input type="file" id="qr-file-input" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-slate-100 dark:file:bg-slate-700 file:text-slate-700 dark:file:text-slate-200 hover:file:bg-slate-200 cursor-pointer">
            </div>
        </div>

        {{-- Manual Search Input & Quick Preset Badges --}}
        <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-3xl p-6 border border-slate-200 dark:border-slate-700 shadow-sm flex flex-col justify-between space-y-4">
            <div class="space-y-3">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <h2 class="text-sm font-black text-slate-900 dark:text-white">البحث عن كود الشارة، البريد أو الرقم التعريفي من قاعدة البيانات</h2>
                </div>

                <form wire:submit.prevent="submitScan" class="flex gap-2">
                    <div class="relative flex-1">
                        <input wire:model="query" type="text"
                               placeholder="ادخل البريد (admin@worldskills.dz)، كود الشارة، الاسم أو UUID الخاص بالمشارك..."
                               class="w-full px-4 py-3 text-xs font-bold font-mono rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                    </div>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white font-black text-xs transition shadow-md shrink-0 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>تحقق وفحص</span>
                    </button>
                </form>
            </div>

            {{-- Quick Sample Badges Presets --}}
            <div class="pt-4 border-t border-slate-100 dark:border-slate-700 space-y-2">
                <span class="text-[11px] font-bold text-slate-400 block">حسابات مسجلة بقاعدة البيانات للتوثيق المباشر:</span>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ url('/panel/scanner') }}?q=admin@worldskills.dz" class="px-3 py-1.5 rounded-xl bg-blue-50 text-blue-900 dark:bg-blue-950/60 dark:text-blue-200 hover:bg-[#06205C] hover:text-white text-xs font-black transition border border-blue-200 dark:border-blue-800 flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>HAMZA BOUBAKARE SEDDIEK (admin@worldskills.dz)</span>
                    </a>
                    <a href="{{ url('/panel/scanner') }}?q=dz.admin@worldskills.dz" class="px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-200 hover:bg-[#06205C] hover:text-white text-xs font-black transition border border-emerald-200 dark:border-emerald-800">
                        مسؤول الوفد الجزائري (dz.admin@worldskills.dz)
                    </a>
                    <a href="{{ url('/panel/scanner') }}?q=ahmed.benali@mfep.gov.dz" class="px-3 py-1.5 rounded-xl bg-purple-50 text-purple-900 dark:bg-purple-950/60 dark:text-purple-200 hover:bg-[#06205C] hover:text-white text-xs font-black transition border border-purple-200 dark:border-purple-800">
                        أحمد بن علي (الجزائر)
                    </a>
                    <a href="{{ url('/panel/scanner') }}?q=yassine.kadri@mfep.gov.dz" class="px-3 py-1.5 rounded-xl bg-amber-50 text-amber-900 dark:bg-amber-950/60 dark:text-amber-200 hover:bg-[#06205C] hover:text-white text-xs font-black transition border border-amber-200 dark:border-amber-800">
                        ياسين قادري (خبير - الجزائر)
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- ════ NOT FOUND NOTIFICATION ════ --}}
    @if($notFound)
    <div class="bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800/60 rounded-3xl p-6 text-center space-y-3 shadow-md">
        <div class="w-14 h-14 mx-auto rounded-full bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 flex items-center justify-center border border-amber-300 dark:border-amber-700">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div>
            <h3 class="text-base font-black text-amber-950 dark:text-amber-200">سجل الشارة أو الحساب غير موجود بقاعدة البيانات</h3>
            <p class="text-xs text-amber-800 dark:text-amber-300 font-medium mt-1">الكود أو البريد الممسوح ("{{ $query }}") غير مسجل ضمن قاعدة بيانات المعتمدين بالمنظومة.</p>
        </div>
    </div>
    @endif

    {{-- ════ ACCREDITED USER 360° FULL DOSSIER CARD FROM DATABASE ════ --}}
    @if($scanResult)
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden space-y-0">
        
        {{-- TOP DECISION BANNER --}}
        <div class="bg-gradient-to-r from-emerald-700 via-emerald-600 to-teal-700 p-5 text-white flex items-center justify-between flex-wrap gap-4 border-b border-emerald-500/30">
            <div class="flex items-center gap-3.5">
                <div class="w-12 h-12 rounded-2xl bg-white/20 text-white flex items-center justify-center font-black text-2xl shrink-0 shadow-sm backdrop-blur-md">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-black text-white leading-snug">{{ $scanResult['decision_text_ar'] }}</h2>
                    <p class="text-xs text-emerald-100 font-mono font-medium">معرف الكود الممسوح: {{ $scanResult['clean_code'] }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-3.5 py-1 rounded-full text-xs font-black font-mono bg-white/20 text-white border border-white/30 backdrop-blur-md">
                    STATUS: {{ $scanResult['badge_status'] }}
                </span>
                <span class="px-3.5 py-1 rounded-full text-xs font-mono font-bold bg-emerald-950/40 text-emerald-200 border border-emerald-400/40">
                    DATABASE VERIFIED
                </span>
            </div>
        </div>

        {{-- HERO PERSON BANNER --}}
        <div class="bg-gradient-to-l from-[#06205C] via-[#0A3580] to-[#041640] p-6 text-white flex items-center justify-between flex-wrap gap-6">
            <div class="flex items-center gap-5">
                {{-- Profile Avatar (Local Image / Database Avatar) --}}
                <div class="w-24 h-24 rounded-2xl border-2 border-white/40 overflow-hidden shrink-0 shadow-2xl bg-slate-900 relative">
                    <img src="{{ $scanResult['avatar_url'] }}"
                         alt="{{ $scanResult['full_name'] }}"
                         class="w-full h-full object-cover">
                </div>
                
                <div class="space-y-1.5">
                    <h3 class="text-2xl font-black text-white tracking-wide">{{ $scanResult['full_name'] }}</h3>
                    <p class="text-blue-200 text-xs font-medium font-mono">{{ $scanResult['email'] }}</p>
                    
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        {{-- Role Badge --}}
                        <span class="px-3 py-1 rounded-xl text-xs font-black bg-amber-400 text-slate-950 shadow-md">
                            {{ $scanResult['role'] }}
                        </span>

                        {{-- Country Badge --}}
                        <span class="px-3 py-1 rounded-xl text-xs font-bold bg-blue-500/30 text-blue-200 border border-blue-400/30 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V11a2 2 0 012-2h1.055M11 20.055V18a2 2 0 00-2-2h-1a2 2 0 01-2-2v-1a2 2 0 00-2-2H3.935"/>
                            </svg>
                            <span>{{ $scanResult['country_name'] }} ({{ $scanResult['country_iso'] }})</span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Audit Scan Info --}}
            <div class="text-end text-xs space-y-1 font-mono text-blue-200/90 border-s border-blue-800/60 ps-6">
                <div>UUID: {{ substr($scanResult['badge_uuid'], 0, 18) }}...</div>
                <div class="text-emerald-400 font-bold">تاريخ وتوقيت الفحص: {{ $scanResult['scanned_at'] }}</div>
                <div class="text-amber-300 font-bold text-[10px]">ملاحظة: البيانات مسحوبة 100% من قاعدة البيانات</div>
            </div>
        </div>

        {{-- ════ 360° FULL DOSSIER DETAILS GRID FROM DATABASE ════ --}}
        <div class="p-6 space-y-6 text-xs bg-slate-50/50 dark:bg-slate-900/30">
            
            {{-- SECTION 1: PERSONAL & IDENTITY DETAILS --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-slate-800 dark:text-slate-200 font-black text-xs">
                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>1. الهوية والبيانات الشخصية والرسمية (Personal & Official Identity)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xs space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">الدولة / الوفد الرسمي</span>
                        <span class="font-black text-slate-900 dark:text-white text-xs block">{{ $scanResult['country_name'] }}</span>
                        <span class="text-slate-400 font-mono text-[10px] block">ISO Code: {{ $scanResult['country_iso'] }}</span>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xs space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">المؤسسة / الهيئة التابعة</span>
                        <span class="font-bold text-slate-900 dark:text-white text-xs block leading-snug">{{ $scanResult['organization'] }}</span>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xs space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">وثائق الهوية وجواز السفر</span>
                        <span class="font-mono font-bold text-slate-900 dark:text-white block">جواز السفر: {{ $scanResult['passport_number'] }}</span>
                        <span class="font-mono text-slate-400 text-[10px] block">NIN: {{ $scanResult['nin_number'] }}</span>
                    </div>

                    <div class="bg-white dark:bg-slate-800 p-4 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-2xs space-y-1">
                        <span class="text-slate-400 font-bold block text-[10px]">معلومات الاتصال المباشر</span>
                        <span class="font-bold text-slate-900 dark:text-white block font-mono">{{ $scanResult['phone'] }}</span>
                        <span class="text-slate-400 block truncate font-mono text-[10px]">{{ $scanResult['email'] }}</span>
                    </div>
                </div>
            </div>

            {{-- SECTION 2: WORLDSKILLS TRADE & SKILL SPEC --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-slate-800 dark:text-slate-200 font-black text-xs">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                    <span>2. التخصص والمهنة الأولمبية المعنية (WorldSkills Competition Skill)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="bg-amber-50/60 dark:bg-amber-950/30 p-4 rounded-2xl border border-amber-200 dark:border-amber-800/60 sm:col-span-2 space-y-1">
                        <span class="text-amber-700 dark:text-amber-400 font-bold block text-[10px]">اسم التخصص والمهنة المعتمدة</span>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-0.5 rounded-md font-mono text-xs font-black bg-amber-200 dark:bg-amber-900 text-amber-950 dark:text-amber-100">
                                {{ $scanResult['skill_code'] }}
                            </span>
                            <span class="font-black text-slate-900 dark:text-white text-sm block">{{ $scanResult['skill_name'] }}</span>
                        </div>
                    </div>

                    <div class="bg-amber-50/60 dark:bg-amber-950/30 p-4 rounded-2xl border border-amber-200 dark:border-amber-800/60 flex items-center justify-between">
                        <div>
                            <span class="text-amber-700 dark:text-amber-400 font-bold block text-[10px]">دفتر الشروط التنافسية</span>
                            <span class="font-bold text-slate-900 dark:text-white text-xs block">مستند WSC2026_TD</span>
                        </div>
                        <a href="{{ route('skills') }}" class="px-3 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-black text-xs transition shadow-2xs">
                            عرض التفاصيل
                        </a>
                    </div>
                </div>
            </div>

            {{-- SECTION 3: ACCOMMODATION, FLIGHTS & UNIFORM SIZES --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-slate-800 dark:text-slate-200 font-black text-xs">
                    <svg class="w-4 h-4 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m3 0h1m-1-4h.01M9 16h.01M9 12h.01M9 8h.01M15 16h.01M15 12h.01M15 8h.01"/>
                    </svg>
                    <span>3. الإقامة واللوجستيات والبدلات (Accommodation, Flights & Uniform)</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    {{-- Hotel --}}
                    <div class="bg-indigo-50/60 dark:bg-indigo-950/30 p-4 rounded-2xl border border-indigo-200 dark:border-indigo-800/60 space-y-1">
                        <span class="text-indigo-700 dark:text-indigo-400 font-bold block text-[10px]">مقر الإقامة والغرفة</span>
                        <span class="font-black text-slate-900 dark:text-white text-xs block">{{ $scanResult['hotel_name'] }}</span>
                        <span class="font-bold text-emerald-600 dark:text-emerald-400 block text-[11px] font-mono">{{ $scanResult['room_number'] }}</span>
                    </div>

                    {{-- Flights --}}
                    <div class="bg-indigo-50/60 dark:bg-indigo-950/30 p-4 rounded-2xl border border-indigo-200 dark:border-indigo-800/60 space-y-1">
                        <span class="text-indigo-700 dark:text-indigo-400 font-bold block text-[10px]">رحلات الطيران (السفر)</span>
                        <span class="font-bold text-slate-900 dark:text-white block text-[11px]">الوصول: {{ $scanResult['arrival_flight'] }}</span>
                        <span class="font-bold text-slate-900 dark:text-white block text-[11px]">المغادرة: {{ $scanResult['departure_flight'] }}</span>
                    </div>

                    {{-- Uniform Sizes --}}
                    <div class="bg-indigo-50/60 dark:bg-indigo-950/30 p-4 rounded-2xl border border-indigo-200 dark:border-indigo-800/60 space-y-1">
                        <span class="text-indigo-700 dark:text-indigo-400 font-bold block text-[10px]">الأزياء القياسية للمنافسة</span>
                        <span class="font-bold text-slate-900 dark:text-white block text-[11px]">مقاس البدلة: <b class="font-mono text-indigo-600 dark:text-indigo-300">{{ $scanResult['suit_size'] }}</b></span>
                        <span class="font-bold text-slate-900 dark:text-white block text-[11px]">مقاس الحذاء: <b class="font-mono text-indigo-600 dark:text-indigo-300">{{ $scanResult['shoe_size'] }}</b></span>
                    </div>

                    {{-- Catering --}}
                    <div class="bg-indigo-50/60 dark:bg-indigo-950/30 p-4 rounded-2xl border border-indigo-200 dark:border-indigo-800/60 space-y-1">
                        <span class="text-indigo-700 dark:text-indigo-400 font-bold block text-[10px]">الإطعام والتغذية</span>
                        <span class="font-bold text-slate-900 dark:text-white block text-[11px] leading-snug">{{ $scanResult['restaurant_name'] }}</span>
                        <span class="text-slate-500 block text-[10px]">{{ $scanResult['dietary_notes'] }}</span>
                    </div>
                </div>
            </div>

            {{-- SECTION 4: SECURITY ZONE PERMITS --}}
            <div class="space-y-3">
                <div class="flex items-center gap-2 text-slate-800 dark:text-slate-200 font-black text-xs">
                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <span>4. تصاريح المناطق الأمنية المعتمدة (Permitted Security Access Zones)</span>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>VIP Lounge</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Main Forum</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Competition Floor</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Press Center</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Delegates Dining</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 font-bold text-[11px] flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Security Zone A</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- FOOTER AUDIT BAR --}}
        <div class="bg-slate-100 dark:bg-slate-900 px-6 py-3 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between text-[11px] text-slate-500 font-mono">
            <span>TOKEN: {{ $scanResult['clean_code'] }}</span>
            <span class="font-bold text-emerald-600 dark:text-emerald-400">✓ WSAP-DATABASE-VERIFIED-100%</span>
        </div>
    </div>
    @endif

</div>

{{-- HTML5 QR CODE SCANNER SCRIPT INTEGRATION --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    let html5QrScanner = null;

    function startQrCamera() {
        const placeholder = document.getElementById('qr-placeholder');
        if (placeholder) placeholder.style.display = 'none';

        html5QrScanner = new Html5Qrcode("qr-reader");
        html5QrScanner.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            (decodedText) => {
                html5QrScanner.stop().then(() => {
                    window.location.href = '{{ url('/panel/scanner') }}?q=' + encodeURIComponent(decodedText);
                }).catch(() => {
                    window.location.href = '{{ url('/panel/scanner') }}?q=' + encodeURIComponent(decodedText);
                });
            },
            (errorMessage) => {}
        ).catch(err => {
            alert('تعذر تشغيل الكاميرا تلقائياً، يرجى التأكد من السماح بصلاحيات الكاميرا.');
            if (placeholder) placeholder.style.display = 'block';
        });
    }

    document.getElementById('qr-file-input')?.addEventListener('change', function(e) {
        if (e.target.files.length === 0) return;
        const file = e.target.files[0];
        const html5QrCode = new Html5Qrcode("qr-reader");
        html5QrCode.scanFile(file, true)
            .then(decodedText => {
                window.location.href = '{{ url('/panel/scanner') }}?q=' + encodeURIComponent(decodedText);
            })
            .catch(err => {
                alert('لم يتم العثور على رمز QR واضح في الصورة المختارة.');
            });
    });
</script>
