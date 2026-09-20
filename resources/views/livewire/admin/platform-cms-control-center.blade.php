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
         EXECUTIVE HERO BANNER & TABS NAVIGATION
    ══════════════════════════════════════ --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#052D48] via-[#0A3D62] to-[#031424] p-6 sm:p-8 text-white shadow-2xl border border-white/10">
        {{-- Background Geometric Blurs --}}
        <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#24BDC3]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-purple-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-bold text-[#24BDC3]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $t('مركز إدارة وتخصيص محتوى وإعدادات المنظومة', 'Gestion du Contenu & Paramètres', 'Content & Platform Settings Hub') }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">
                    {{ $t('إعدادات ومحتوى منصة المهارات إفريقيا', 'Paramètres & Gestion du Contenu CMS', 'Platform Settings & Content CMS Center') }}
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl font-medium leading-relaxed">
                    {{ $t('المركز الموحد لإدارة الصفحة الرئيسية، البث المباشر، الأخبار، معرض الصور والفيديوهات، المظهر والشركاء.', 'Gestion unifiée du contenu, diffusion en direct, actualités, galeries, apparence et partenaires.', 'Unified hub to manage homepage CMS, live streaming, news, galleries, appearance, and partners.') }}
                </p>
            </div>
        </div>

        {{-- UNIFIED TABS NAVIGATION --}}
        <div class="mt-8 pt-4 border-t border-white/10 overflow-x-auto">
            <div class="flex items-center gap-2 min-w-max">
                
                {{-- Tab 1: Homepage --}}
                <button wire:click="setTab('homepage')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'homepage' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>{{ $t('الصفحة الرئيسية', 'Accueil', 'Homepage') }}</span>
                </button>

                {{-- Tab 2: Live TV --}}
                <button wire:click="setTab('livetv')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'livetv' ? 'bg-rose-500 text-white border-rose-400 shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>{{ $t('البث المباشر Live TV', 'En Direct', 'Live Stream') }}</span>
                </button>

                {{-- Tab 3: News --}}
                <button wire:click="setTab('news')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'news' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span>{{ $t('الأخبار والمقال', 'Actualités', 'News & Press') }}</span>
                </button>

                {{-- Tab 4: Photos --}}
                <button wire:click="setTab('photos')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'photos' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>{{ $t('معرض الصور', 'Photos', 'Photo Gallery') }}</span>
                </button>

                {{-- Tab 5: Videos --}}
                <button wire:click="setTab('videos')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'videos' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $t('معرض الفيديوهات', 'Vidéos', 'Video Gallery') }}</span>
                </button>

                {{-- Tab 6: Appearance --}}
                <button wire:click="setTab('appearance')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'appearance' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    <span>{{ $t('المظهر والهوية', 'Apparence', 'Appearance') }}</span>
                </button>

                {{-- Tab 7: Legal --}}
                <button wire:click="setTab('legal')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'legal' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('الصفحات القانونية', 'Mentions Légales', 'Legal Pages') }}</span>
                </button>

                {{-- Tab 8: Partners --}}
                <button wire:click="setTab('partners')"
                    class="px-4 py-2.5 rounded-2xl text-xs font-black transition flex items-center gap-2 cursor-pointer border {{ $activeTab === 'partners' ? 'bg-[#24BDC3] text-[#031424] border-[#24BDC3] shadow-lg' : 'bg-white/5 text-slate-200 border-white/10 hover:bg-white/10' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span>{{ $t('الشركاء والداعمون', 'Partenaires', 'Partners') }}</span>
                </button>

            </div>
        </div>
    </div>


    {{-- ══════════════════════════════════════
         TAB 1 — HOMEPAGE SETTINGS
    ══════════════════════════════════════ --}}
    @if($activeTab === 'homepage')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="border-b border-slate-100 dark:border-white/10 pb-4">
                <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span>{{ $t('إعدادات ونصوص الصفحة الرئيسية (Hero CMS)', 'Paramètres de la Page d\'Accueil', 'Homepage CMS Settings') }}</span>
                </h3>
            </div>

            <div class="space-y-4 text-xs font-bold">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('العنوان الرئيسي (بالعربية)', 'Titre Principal (Arabe)', 'Main Title (Arabic)') }}</label>
                        <input type="text" wire:model="hero_title_ar" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]">
                    </div>
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('العنوان الرئيسي (بالفرنسية)', 'Titre Principal (Français)', 'Main Title (French)') }}</label>
                        <input type="text" wire:model="hero_title_fr" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الوصف الفرعي (بالعربية)', 'Sous-titre (Arabe)', 'Subtitle (Arabic)') }}</label>
                        <textarea wire:model="hero_subtitle_ar" rows="3" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold focus:ring-2 focus:ring-[#24BDC3]"></textarea>
                    </div>
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الوصف الفرعي (بالفرنسية)', 'Sous-titre (Français)', 'Subtitle (French)') }}</label>
                        <textarea wire:model="hero_subtitle_fr" rows="3" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]"></textarea>
                    </div>
                </div>

                {{-- Stats Counters Settings --}}
                <div class="pt-4 border-t border-slate-100 dark:border-white/10 space-y-3">
                    <h4 class="text-xs font-black text-[#052D48] dark:text-white uppercase tracking-wider">{{ $t('أرقام وإحصائيات شريط الواجهة', 'Statistiques de la Page d\'Accueil', 'Homepage Stats Numbers') }}</h4>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-slate-500 mb-1">{{ $t('عدد المشاركين', 'Délégués', 'Delegates') }}</label>
                            <input type="text" wire:model="stat_delegates" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-slate-500 mb-1">{{ $t('عدد الدول', 'Pays', 'Countries') }}</label>
                            <input type="text" wire:model="stat_countries" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 font-mono font-bold">
                        </div>
                        <div>
                            <label class="block text-slate-500 mb-1">{{ $t('عدد التخصصات/المهارات', 'Métiers', 'Skills') }}</label>
                            <input type="text" wire:model="stat_skills" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 font-mono font-bold">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="saveHomepageSettings" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('حفظ نصوص وإعدادات الواجهة', 'Enregistrer les Paramètres', 'Save Homepage Settings') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 2 — LIVE TV & STREAMING
    ══════════════════════════════════════ --}}
    @if($activeTab === 'livetv')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Form Controls --}}
            <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
                <div class="border-b border-slate-100 dark:border-white/10 pb-4">
                    <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>{{ $t('إعدادات وقناة البث المباشر Live TV', 'Configuration de la Diffusion en Direct', 'Live TV Settings') }}</span>
                    </h3>
                </div>

                <div class="space-y-4 text-xs font-bold">
                    {{-- Live Toggle Switch --}}
                    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-900/50 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-3.5 h-3.5 rounded-full {{ $livetv_is_live ? 'bg-rose-600 animate-ping' : 'bg-slate-400' }}"></span>
                            <div>
                                <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('تفعيل البث المباشر الآن في المنصة', 'Activer le Direct', 'Enable Live Stream') }}</span>
                                <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $livetv_is_live ? $t('البث المباشر حي ويعمل في شريط المنصة', 'Stream en direct actif', 'Live stream active on site') : $t('البث المباشر متوقف حالياً', 'Stream en direct inactif', 'Live stream currently offline') }}</span>
                            </div>
                        </div>

                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="livetv_is_live" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-slate-600 peer-checked:bg-rose-600"></div>
                        </label>
                    </div>

                    {{-- Stream URL --}}
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('رابط البث المباشر (YouTube Embed / HLS Stream URL)', 'URL de la vidéo Embed', 'Stream Embed URL') }}</label>
                        <input type="text" wire:model="livetv_stream_url" placeholder="https://www.youtube.com/embed/..." class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono font-bold focus:ring-2 focus:ring-[#24BDC3]">
                    </div>

                    {{-- Title Ar / Fr --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('عنوان القناة/البث (عربي)', 'Titre (Arabe)', 'Title (Ar)') }}</label>
                            <input type="text" wire:model="livetv_title_ar" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                        </div>
                        <div>
                            <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('عنوان القناة/البث (لاتيني)', 'Titre (Français)', 'Title (Fr)') }}</label>
                            <input type="text" wire:model="livetv_title_fr" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium">
                        </div>
                    </div>

                    <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-white/10">
                        <button wire:click="saveLiveTvSettings" class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-lg transition cursor-pointer">
                            {{ $t('حفظ وتطبيق إعدادات البث', 'Enregistrer Direct', 'Save Live TV Settings') }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- Inline Live Video Player Preview --}}
            <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-4 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4 mb-4">
                        <span class="text-xs font-black text-[#052D48] dark:text-white flex items-center gap-2">
                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $t('معاينة حية للبث المباشر داخل المنظومة', 'Aperçu du Direct en Temps Réel', 'Realtime Live Player Preview') }}</span>
                        </span>
                        @if($livetv_is_live)
                            <span class="px-2.5 py-1 rounded-full bg-rose-600 text-white font-black text-[10px] animate-pulse">LIVE 🔴</span>
                        @endif
                    </div>

                    <div class="rounded-2xl overflow-hidden bg-slate-950 aspect-video border border-slate-800 flex items-center justify-center relative shadow-2xl">
                        @if($livetv_stream_url)
                            <iframe src="{{ $livetv_stream_url }}" class="w-full h-full border-0" allowfullscreen allow="autoplay"></iframe>
                        @else
                            <div class="text-center text-slate-500 space-y-2 p-6">
                                <svg class="w-12 h-12 mx-auto text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                <p class="text-xs font-bold">{{ $t('يرجى إدخال رابط البث المباشر لتفعيله والمعاينة', 'Veuillez entrer une URL de direct', 'Please enter live stream URL to preview') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 3 — NEWS ARTICLES
    ══════════════════════════════════════ --}}
    @if($activeTab === 'news')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-white/10 pb-4">
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                        <span>{{ $t('إدارة الأخبار والبيانات الصحفية للمنظومة', 'Actualités & Communiqués de Presse', 'News & Press Releases') }}</span>
                    </h3>
                </div>

                <button wire:click="openCreateNews" class="px-5 py-2.5 rounded-2xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة خبر صحفي جديد', 'Ajouter un article', 'Add News Article') }}</span>
                </button>
            </div>

            {{-- News Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($newsArticles as $n)
                    <div class="bg-slate-50 dark:bg-slate-900/80 rounded-2xl border border-slate-100 dark:border-white/10 overflow-hidden shadow-md flex flex-col justify-between group">
                        @if($n->image_url)
                            <div class="relative h-44 overflow-hidden">
                                <img src="{{ $n->image_url }}" alt="News" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <button wire:click="openMediaModal('{{ $n->image_url }}', '{{ $n->title_ar }}', 'image')" class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold cursor-pointer">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        @endif

                        <div class="p-4 space-y-2">
                            <span class="text-[10px] font-mono text-[#24BDC3] font-bold">{{ $n->created_at?->format('Y-m-d') }}</span>
                            <h4 class="text-sm font-black text-[#052D48] dark:text-white line-clamp-2">{{ $n->title_ar }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 line-clamp-2">{{ $n->content_ar }}</p>
                        </div>

                        <div class="p-4 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-white/5 flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300 font-bold text-[10px]">{{ $t('منشور', 'Publié', 'Published') }}</span>
                            <button wire:click="confirmDelete('news', {{ $n->id }})" class="text-rose-500 hover:text-rose-700 text-xs font-bold cursor-pointer">
                                {{ $t('حذف', 'Supprimer', 'Delete') }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 font-bold text-xs">
                        {{ $t('لا توجد أخبار صحفية مسجلة حالياً', 'Aucun article enregistré', 'No news articles available') }}
                    </div>
                @endforelse
            </div>

            @if($newsArticles->hasPages())
                <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                    {{ $newsArticles->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 4 — PHOTO GALLERY
    ══════════════════════════════════════ --}}
    @if($activeTab === 'photos')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-white/10 pb-4">
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>{{ $t('معرض الصور والأرشيف الفوتوغرافي', 'Galerie Photos & Archives', 'Photo Gallery & Archives') }}</span>
                    </h3>
                </div>

                <button wire:click="openCreatePhoto" class="px-5 py-2.5 rounded-2xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة صورة جديدة المعرض', 'Ajouter une Photo', 'Add Photo') }}</span>
                </button>
            </div>

            {{-- Photos Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @forelse($photos as $p)
                    <div class="group relative rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-800 bg-slate-900 aspect-square shadow-md">
                        <img src="{{ $p->url ?? $p->storage_path ?? asset('placeholder-gallery.jpg') }}" alt="Gallery Photo" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition p-3 flex flex-col justify-between">
                            <div class="flex justify-end">
                                <button wire:click="confirmDelete('photo', {{ $p->id }})" class="p-1.5 rounded-lg bg-rose-600/80 hover:bg-rose-600 text-white cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>

                            <button wire:click="openMediaModal('{{ $p->url ?? $p->storage_path }}', '{{ addslashes($p->title ?? $p->title_ar ?? 'صورة المعرض') }}', 'image')" class="text-right text-white space-y-1 cursor-pointer">
                                <p class="text-xs font-black truncate">{{ $p->title ?? $p->title_ar ?? "صورة المعرض" }}</p>
                                <span class="text-[10px] text-[#24BDC3] font-bold block">{{ $t('تكبير ومعاينة الصورة', 'Agrandir', 'Zoom') }}</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 font-bold text-xs">
                        {{ $t('لا توجد صور في المعرض حالياً', 'Aucune photo disponible', 'No photos available') }}
                    </div>
                @endforelse
            </div>

            @if($photos->hasPages())
                <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                    {{ $photos->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 5 — VIDEO GALLERY
    ══════════════════════════════════════ --}}
    @if($activeTab === 'videos')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-white/10 pb-4">
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $t('معرض الفيديوهات والملخصات المرئية', 'Galerie Vidéos & Résumés', 'Video Gallery & Highlights') }}</span>
                    </h3>
                </div>

                <button wire:click="openCreateVideo" class="px-5 py-2.5 rounded-2xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة فيديو جديد', 'Ajouter une Vidéo', 'Add Video') }}</span>
                </button>
            </div>

            {{-- Videos Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($videos as $v)
                    <div class="bg-slate-50 dark:bg-slate-900/80 rounded-2xl border border-slate-100 dark:border-white/10 overflow-hidden shadow-md flex flex-col justify-between group">
                        
                        {{-- Video Embed / Thumbnail --}}
                        <div class="relative aspect-video bg-slate-950 flex items-center justify-center overflow-hidden">
                            @if(str_contains($v->video_url, 'youtube') || str_contains($v->video_url, 'embed'))
                                <iframe src="{{ $v->video_url }}" class="w-full h-full border-0 pointer-events-none"></iframe>
                            @else
                                <div class="w-12 h-12 rounded-full bg-rose-600 text-white flex items-center justify-center shadow-lg">
                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                            @endif

                            {{-- In-App Video Play Button Overlay --}}
                            <button wire:click="openMediaModal('{{ $v->video_url }}', '{{ $v->title_ar }}', 'video_embed')" class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white font-bold text-xs gap-2 cursor-pointer">
                                <div class="w-10 h-10 rounded-full bg-[#24BDC3] text-[#031424] flex items-center justify-center shadow-xl">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                                <span>{{ $t('مشاهدة بالفيديو داخل المنظومة', 'Regarder la Vidéo', 'Watch Video In-App') }}</span>
                            </button>
                        </div>

                        <div class="p-4 space-y-1">
                            <h4 class="text-sm font-black text-[#052D48] dark:text-white line-clamp-1">{{ $v->title_ar }}</h4>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-mono">{{ $v->category ?: 'فعاليات المنتدى' }}</p>
                        </div>

                        <div class="p-4 bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-white/5 flex items-center justify-end">
                            <button wire:click="confirmDelete('video', {{ $v->id }})" class="text-rose-500 hover:text-rose-700 text-xs font-bold cursor-pointer">
                                {{ $t('حذف الفيديو', 'Supprimer', 'Delete') }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 font-bold text-xs">
                        {{ $t('لا توجد فيديوهات مسجلة حالياً', 'Aucune vidéo disponible', 'No videos available') }}
                    </div>
                @endforelse
            </div>

            @if($videos->hasPages())
                <div class="pt-4 border-t border-slate-100 dark:border-white/10">
                    {{ $videos->links() }}
                </div>
            @endif
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 6 — APPEARANCE & BRANDING
    ══════════════════════════════════════ --}}
    @if($activeTab === 'appearance')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="border-b border-slate-100 dark:border-white/10 pb-4">
                <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                    <span>{{ $t('تخصيص المظهر، الهوية البصرية والألوان الرسمية', 'Apparence & Couleurs Officielles', 'Appearance & Official Branding') }}</span>
                </h3>
            </div>

            <div class="space-y-4 text-xs font-bold">
                {{-- Colors Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('اللون الرئيسي للمنظومة (Primary Color)', 'Couleur Principale', 'Primary Color') }}</span>
                            <span class="text-slate-400 font-mono text-[11px]">{{ $primary_color }}</span>
                        </div>
                        <input type="color" wire:model="primary_color" class="w-10 h-10 rounded-xl border-0 cursor-pointer bg-transparent">
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-100 dark:border-white/10 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('اللون الثانوي والتأكيدي (Accent Color)', 'Couleur d\'Accent', 'Accent Color') }}</span>
                            <span class="text-slate-400 font-mono text-[11px]">{{ $accent_color }}</span>
                        </div>
                        <input type="color" wire:model="accent_color" class="w-10 h-10 rounded-xl border-0 cursor-pointer bg-transparent">
                    </div>
                </div>

                {{-- Toggles --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('إظهار قسم الشركاء في الهامش', 'Afficher Partenaires', 'Show Partners Section') }}</span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $t('عرض شعارات الشركاء في الصفحة الرئيسية للعموم.', 'Afficher les logos des partenaires', 'Display partner logos in footer.') }}</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="show_partners" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-slate-600 peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-800 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-[#052D48] dark:text-white block">{{ $t('إظهار شريط البث المباشر في الترويسة', 'Bannière Direct', 'Show Live Banner') }}</span>
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 block">{{ $t('عرض شريط تنبيه البث الحي في الهيدر.', 'Afficher la bannière du direct', 'Display live stream alert top banner.') }}</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="show_live_banner" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:after:border-slate-600 peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="saveAppearanceSettings" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('حفظ وتطبيق المظهر والهوية', 'Enregistrer l\'Apparence', 'Save Appearance') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 7 — LEGAL & POLICY PAGES
    ══════════════════════════════════════ --}}
    @if($activeTab === 'legal')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="border-b border-slate-100 dark:border-white/10 pb-4">
                <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>{{ $t('الصفحات القانونية والسياسات الرسمية للمنظومة', 'Mentions Légales & Politiques de Confidentialité', 'Legal & Policy Pages') }}</span>
                </h3>
            </div>

            <div class="space-y-4 text-xs font-bold">
                <div>
                    <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('الشروط والأحكام الرسمية (Terms of Service)', 'Conditions d\'Utilisation', 'Terms of Service') }}</label>
                    <textarea wire:model="legal_terms_ar" rows="4" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]"></textarea>
                </div>

                <div>
                    <label class="block text-slate-700 dark:text-slate-300 mb-1.5">{{ $t('سياسة الخصوصية وحماية البيانات (Privacy Policy)', 'Politique de Confidentialité', 'Privacy Policy') }}</label>
                    <textarea wire:model="legal_privacy_ar" rows="4" class="w-full px-4 py-2.5 text-xs sm:text-sm rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-medium focus:ring-2 focus:ring-[#24BDC3]"></textarea>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="saveLegalSettings" class="px-6 py-3 rounded-2xl bg-gradient-to-r from-[#052D48] to-[#0A3D62] dark:from-[#24BDC3] dark:to-teal-400 text-white dark:text-[#031424] font-black text-xs shadow-lg transition cursor-pointer">
                        {{ $t('حفظ النصوص والسياسات القانونية', 'Enregistrer les Mentions', 'Save Legal Pages') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         TAB 8 — PARTNERS & SPONSORS
    ══════════════════════════════════════ --}}
    @if($activeTab === 'partners')
        <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 dark:border-white/10 pb-4">
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>{{ $t('إدارة الشركاء والداعمين الرسميين للمنتدى', 'Partenaires & Sponsors Officiels', 'Official Partners & Sponsors') }}</span>
                    </h3>
                </div>

                <button wire:click="openCreatePartner" class="px-5 py-2.5 rounded-2xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span>{{ $t('إضافة شريك / راعي جديد', 'Ajouter un Partenaire', 'Add Partner') }}</span>
                </button>
            </div>

            {{-- Partners Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                @forelse($partners as $ptr)
                    <div class="bg-slate-50 dark:bg-slate-900/80 rounded-2xl border border-slate-100 dark:border-white/10 p-4 shadow-md flex flex-col justify-between items-center text-center space-y-3 group">
                        
                        {{-- Logo Image --}}
                        <div class="w-20 h-20 rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 p-2 flex items-center justify-center shrink-0 shadow-sm relative">
                            <img src="{{ $ptr->logo_url }}" alt="{{ $ptr->name_ar }}" class="max-h-full max-w-full object-contain" onerror="this.onerror=null;this.src='/africa-logo-trimmed.png';">
                            <button wire:click="openMediaModal('{{ $ptr->logo_url }}', '{{ $ptr->name_ar }}', 'image')" class="absolute inset-0 bg-slate-950/40 rounded-2xl opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-bold cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>

                        <div>
                            <h4 class="text-xs font-black text-[#052D48] dark:text-white">{{ $ptr->name_ar }}</h4>
                            <p class="text-[10px] text-slate-400 font-bold uppercase mt-0.5">{{ $ptr->tier }} PARTNER</p>
                        </div>

                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800 w-full flex items-center justify-between">
                            @if($ptr->website)
                                <a href="{{ $ptr->website }}" target="_blank" class="text-[#24BDC3] hover:underline font-mono text-[10px] font-bold">
                                    {{ $t('الموقع', 'Site Web', 'Website') }}
                                </a>
                            @else
                                <span></span>
                            @endif

                            <button wire:click="confirmDelete('partner', {{ $ptr->id }})" class="text-rose-500 hover:text-rose-700 text-xs font-bold cursor-pointer">
                                {{ $t('حذف', 'Supprimer', 'Delete') }}
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center text-slate-400 font-bold text-xs">
                        {{ $t('لا يوجد شركاء مسجلين حالياً', 'Aucun partenaire enregistré', 'No partners available') }}
                    </div>
                @endforelse
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 1 — IN-APP MEDIA LIGHTBOX & VIDEO PLAYER
    ══════════════════════════════════════ --}}
    @if($mediaModalOpen && $mediaModalUrl)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/90 backdrop-blur-lg">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-4xl w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative overflow-hidden flex flex-col max-h-[90vh]">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3 shrink-0">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#052D48] text-[#24BDC3] flex items-center justify-center font-black">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-[#052D48] dark:text-white">
                                {{ $mediaModalTitle ?: $t('معاينة الوسائط الفورية', 'Aperçu Média', 'Media Preview') }}
                            </h3>
                        </div>
                    </div>
                    <button wire:click="closeMediaModal" class="text-slate-400 hover:text-rose-500 font-black text-xl cursor-pointer p-1">✕</button>
                </div>

                <div class="flex-1 overflow-auto rounded-2xl bg-slate-950 border border-slate-800 p-2 flex items-center justify-center min-h-[400px]">
                    @if($mediaModalType === 'video_embed')
                        <iframe src="{{ $mediaModalUrl }}" class="w-full h-[65vh] rounded-xl border-0" allowfullscreen allow="autoplay"></iframe>
                    @else
                        <img src="{{ $mediaModalUrl }}" alt="Preview" class="max-h-[65vh] max-w-full rounded-xl object-contain shadow-2xl">
                    @endif
                </div>

            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 2 — CREATE / EDIT NEWS MODAL
    ══════════════════════════════════════ --}}
    @if($newsModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md overflow-y-auto">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative my-8">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إضافة خبر صحفي جديد', 'Ajouter un Article', 'Add News Article') }}</h3>
                    <button wire:click="$set('newsModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs font-bold">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('عنوان الخبر (بالعربية) *', 'Titre *', 'Title (Arabic) *') }}</label>
                        <input type="text" wire:model="news_title_ar" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('رابط الصورة البارزة (Image URL)', 'URL Image', 'Image URL') }}</label>
                        <input type="text" wire:model="news_image_url" placeholder="https://..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('محتوى الخبر (بالعربية)', 'Contenu', 'Content') }}</label>
                        <textarea wire:model="news_content_ar" rows="4" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold"></textarea>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('newsModalOpen', false)" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveNews" class="px-5 py-2 rounded-xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('حفظ الخبر', 'Enregistrer', 'Save Article') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 3 — CREATE PHOTO MODAL
    ══════════════════════════════════════ --}}
    @if($photoModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إضافة صورة جديدة للمعرض', 'Ajouter une Photo', 'Add Photo') }}</h3>
                    <button wire:click="$set('photoModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs font-bold">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('عنوان الصورة (بالعربية) *', 'Titre *', 'Title *') }}</label>
                        <input type="text" wire:model="photo_title_ar" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('رابط الصورة (Image URL) *', 'URL Image *', 'Image URL *') }}</label>
                        <input type="text" wire:model="photo_image_url" placeholder="https://..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('photoModalOpen', false)" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="savePhoto" class="px-5 py-2 rounded-xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('إضافة الصورة', 'Ajouter', 'Add Photo') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 4 — CREATE VIDEO MODAL
    ══════════════════════════════════════ --}}
    @if($videoModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إضافة فيديو جديد المعرض', 'Ajouter une Vidéo', 'Add Video') }}</h3>
                    <button wire:click="$set('videoModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs font-bold">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('عنوان الفيديو (بالعربية) *', 'Titre *', 'Title *') }}</label>
                        <input type="text" wire:model="video_title_ar" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('رابط الفيديو (YouTube Embed / MP4 URL) *', 'URL Vidéo *', 'Video URL *') }}</label>
                        <input type="text" wire:model="video_url" placeholder="https://www.youtube.com/embed/..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('videoModalOpen', false)" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="saveVideo" class="px-5 py-2 rounded-xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('إضافة الفيديو', 'Ajouter', 'Add Video') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 5 — CREATE PARTNER MODAL
    ══════════════════════════════════════ --}}
    @if($partnerModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl border border-white/30 dark:border-[#24BDC3]/30 relative">
                
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-3">
                    <h3 class="text-sm font-black text-[#052D48] dark:text-white">{{ $t('إضافة شريك أو راعي جديد', 'Ajouter un Partenaire', 'Add Partner') }}</h3>
                    <button wire:click="$set('partnerModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-3 text-xs font-bold">
                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('اسم الشريك (بالعربية) *', 'Nom *', 'Name *') }}</label>
                        <input type="text" wire:model="partner_name_ar" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('رابط شعار الشريك (Logo URL)', 'URL Logo', 'Logo URL') }}</label>
                        <input type="text" wire:model="partner_logo_url" placeholder="https://..." class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('موقع الشريك الإلكتروني', 'Site Web', 'Website') }}</label>
                        <input type="text" wire:model="partner_website" placeholder="https://partner.com" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-mono">
                    </div>

                    <div>
                        <label class="block text-slate-700 dark:text-slate-300 mb-1">{{ $t('درجة ورتبة الرعاية', 'Niveau de Partenariat', 'Sponsorship Tier') }}</label>
                        <select wire:model="partner_tier" class="w-full px-3.5 py-2 text-xs rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 text-[#052D48] dark:text-white font-bold">
                            <option value="OFFICIAL">راعي رسمي (Official Partner)</option>
                            <option value="GOLD">راعي ذهبي (Gold Sponsor)</option>
                            <option value="SILVER">راعي فضي (Silver Sponsor)</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-3 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('partnerModalOpen', false)" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="savePartner" class="px-5 py-2 rounded-xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('حفظ الشريك', 'Enregistrer', 'Save Partner') }}
                    </button>
                </div>
            </div>
        </div>
    @endif


    {{-- ══════════════════════════════════════
         MODAL 6 — DELETE CONFIRMATION MODAL
    ══════════════════════════════════════ --}}
    @if($deleteModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] text-[#052D48] dark:text-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 shadow-2xl border border-rose-500/30">
                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 text-rose-500 flex items-center justify-center mx-auto">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-[#052D48] dark:text-white">{{ $t('تأكيد الحذف النهائي', 'Confirmer la Suppression', 'Confirm Deletion') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ $t('هل أنت متأكد من حذف هذا العنصر نهائياً من المنظومة؟', 'Voulez-vous supprimer cet élément ?', 'Are you sure you want to delete this item?') }}</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button wire:click="$set('deleteModalOpen', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="deleteItem" class="px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تأكيد الحذف', 'Supprimer', 'Delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
