<div class="min-h-screen w-full relative flex flex-col justify-center items-center py-10 px-4 sm:px-6 lg:px-8 overflow-hidden bg-[#052D48]" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    <!-- Clean Vibrant Hero Background Image with Subtle Platform Gradient -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <img src="{{ asset('images/hero_slide_1.png') }}" 
             alt="Africa Skills Policy Forum 2026" 
             class="w-full h-full object-cover object-center filter brightness-90 contrast-105 scale-105"
             onerror="this.onerror=null; this.src='{{ asset('images/african_pattern_bg.jpg') }}';">
        <div class="absolute inset-0 bg-gradient-to-br from-[#052D48]/75 via-[#052D48]/60 to-[#031424]/85 backdrop-blur-[2px]"></div>
    </div>

    <!-- Ambient Platform Teal Light Glows -->
    <div class="absolute -top-32 -start-32 w-[35rem] h-[35rem] bg-[#24BDC3]/30 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 -end-32 w-[35rem] h-[35rem] bg-[#052D48]/70 rounded-full blur-3xl pointer-events-none"></div>

    <!-- Executive Glassmorphism Central Login Card -->
    <div class="max-w-5xl w-full mx-auto bg-white/95 dark:bg-[#031424]/95 backdrop-blur-2xl rounded-3xl sm:rounded-[2.5rem] shadow-[0_25px_60px_rgba(5,45,72,0.35)] border border-white/40 dark:border-[#24BDC3]/30 overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative z-20">
        
        <!-- Left Column: Official Pan-African Leadership Header Card -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#052D48] via-[#042238] to-[#031424] p-8 sm:p-10 text-white flex flex-col justify-between relative overflow-hidden border-b lg:border-b-0 lg:border-e border-white/10">
            
            <!-- Subtle Ambient Light Glow -->
            <div class="absolute top-0 end-0 w-64 h-64 bg-[#24BDC3]/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="space-y-6 relative z-10">
                
                <!-- 1. Premium Dual Official Logos Container -->
                <div class="flex items-center justify-start gap-4 border-b border-white/15 pb-6">
                    <div class="h-12 sm:h-14 px-3.5 bg-white/95 backdrop-blur-md rounded-2xl border border-white/40 shadow-lg flex items-center justify-center shrink-0 hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('images/republic_logo.png') }}" alt="وزارة التكوين والتعليم المهنيين" class="h-8 sm:h-10 w-auto object-contain">
                    </div>
                    <div class="h-8 w-px bg-white/25"></div>
                    <div class="h-12 sm:h-14 px-3.5 bg-white/95 backdrop-blur-md rounded-2xl border border-white/40 shadow-lg flex items-center justify-center shrink-0 hover:scale-105 transition-transform duration-300">
                        <img src="{{ asset('images/au_logo.png') }}" alt="African Union Logo" class="h-8 sm:h-10 w-auto object-contain">
                    </div>
                </div>

                <!-- 2. Republic Official Title -->
                <div>
                    <p class="text-[11px] sm:text-xs font-black text-[#24BDC3] uppercase tracking-wider leading-relaxed">
                        {{ polyTrans("الجمهورية الجزائرية الديمقراطية الشعبية", "République Algérienne Démocratique et Populaire", "People's Democratic Republic of Algeria") }}
                    </p>
                    <p class="text-[10px] font-bold text-slate-300 mt-0.5">
                        {{ polyTrans("وزارة التكوين والتعليم المهنيين & مفوضية الاتحاد الأفريقي", "Ministère de la Formation et de l'Enseignement Professionnels", "Ministry of Vocational Training & African Union Commission") }}
                    </p>
                </div>

                <!-- 3. Forum Event Title & Slogan -->
                <div class="space-y-2 pt-2">
                    <h1 class="font-black text-xl sm:text-2xl text-white leading-snug drop-shadow-md">
                        {{ polyTrans("منتدى السياسات الأفريقية للمهارات 2026", "Forum des Politiques Africaines des Compétences 2026", "Africa Skills Policy Forum 2026") }}
                    </h1>
                    <p class="text-xs font-bold text-[#24BDC3] leading-relaxed">
                        "{{ polyTrans("صياغة مستقبل المهارات، تمكين الشباب الأفريقي", "Façonner l'avenir des compétences, autonomiser la jeunesse africaine", "Shaping the Future of Skills, Empowering Africa's Youth") }}"
                    </p>
                </div>

                <!-- 4. Portal Description -->
                <p class="text-xs text-blue-100/80 leading-relaxed font-medium pt-1">
                    {{ polyTrans("بوابة الوصول الآمن لمركز القيادة المخصص لمدراء النظام، الوفود الوطنية والدولية، والمركز الإعلامي.", "Portail sécurisé pour le Centre de Commandement, la Présidence du Forum, les Délégations et le Centre des Médias.", "Secure portal access for Command Center, Forum Directorate, Official Delegations, and Media Center.") }}
                </p>

            </div>

            <!-- Clean Footer Date Badge (Requested phrase removed) -->
            <div class="pt-6 relative z-10 border-t border-white/15 mt-8 flex items-center justify-between">
                <span class="text-[11px] font-extrabold text-[#24BDC3] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#24BDC3] animate-ping"></span>
                    <span>16 - 18 NOV 2026</span>
                </span>
                <span class="text-[10px] font-bold text-slate-300">ORAN, ALGERIA</span>
            </div>
        </div>

        <!-- Right Column: Executive Glass Login Form -->
        <div class="lg:col-span-7 p-8 sm:p-12 flex flex-col justify-center space-y-8 bg-white dark:bg-[#031424] text-[#052D48] dark:text-white">
            
            <div class="space-y-2">
                <h2 class="text-2xl font-black text-[#052D48] dark:text-white">
                    {{ polyTrans("تسجيل الدخول إلى المنصة الرسمية", "Connexion au Portail Officiel", "Official Portal Login") }}
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-bold">
                    {{ polyTrans("يرجى إدخال اسم المستخدم أو البريد الإلكتروني وكلمة المرور للدخول.", "Veuillez saisir votre identifiant et votre mot de passe.", "Please enter your username/email and password to continue.") }}
                </p>
            </div>

            <form wire:submit.prevent="login" class="space-y-5">
                <div>
                    <label class="block text-xs font-extrabold text-[#052D48] dark:text-slate-200 mb-1.5">
                        {{ __('messages.email_or_username') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 pointer-events-none flex items-center ps-3.5 text-slate-400">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <input type="text" wire:model="loginInput" required placeholder="{{ __('messages.email_or_username_placeholder') }}" class="w-full ps-10 pe-4 py-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-white/15 text-xs font-mono font-bold text-[#052D48] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#24BDC3] focus:bg-white dark:focus:bg-slate-900 transition shadow-xs">
                    </div>
                    @error('loginInput') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-[#052D48] dark:text-slate-200 mb-1.5">
                        {{ __('messages.password_label') }}
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 start-0 pointer-events-none flex items-center ps-3.5 text-slate-400">
                            <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <input type="password" wire:model="password" required placeholder="••••••••" class="w-full ps-10 pe-4 py-3.5 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-white/15 text-xs font-mono font-bold text-[#052D48] dark:text-white focus:outline-none focus:ring-2 focus:ring-[#24BDC3] focus:bg-white dark:focus:bg-slate-900 transition shadow-xs">
                    </div>
                    @error('password') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-[#24BDC3] focus:ring-[#24BDC3]">
                        <span class="text-xs font-bold text-slate-600 dark:text-slate-300">
                            {{ __('messages.remember_me') }}
                        </span>
                    </label>

                    <a href="{{ route('password.request') }}" class="text-xs font-bold text-[#052D48] dark:text-[#24BDC3] hover:underline transition">
                        {{ polyTrans("نسيت كلمة المرور / الحساب؟", "Mot de passe oublié ?", "Forgot password?") }}
                    </a>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-[#052D48] via-[#24BDC3] to-[#052D48] hover:opacity-95 text-white font-black text-xs shadow-xl shadow-[#24BDC3]/20 transition-all duration-300 flex items-center justify-center gap-2 transform hover:scale-[1.01] border border-white/20 cursor-pointer">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>{{ __('messages.login_button') }}</span>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 dark:border-white/10 text-center flex items-center justify-between text-xs">
                <a href="{{ route('home') }}" class="font-bold text-[#052D48] dark:text-[#24BDC3] hover:underline inline-flex items-center gap-1.5 transition">
                    <svg class="w-4 h-4 rtl:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>{{ __('messages.back_to_main_portal') }}</span>
                </a>
                <a href="{{ route('official.registration') }}" class="font-black text-[#24BDC3] hover:underline">
                    {{ polyTrans("اعتماد الوفود الرسمية ←", "Accréditation Officielle ←", "Official Accreditation ←") }}
                </a>
            </div>
        </div>

    </div>
</div>
