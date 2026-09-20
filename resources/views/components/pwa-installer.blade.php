<!-- PWA Service Worker Registration & Installation Prompt Banner matching WorldSkills Floating App Badge -->
<div x-data="{
    deferredPrompt: window.deferredPwaPrompt || null,
    showBanner: true,
    isIOS: false,
    isAndroid: false,
    showAndroidGuide: false,
    init() {
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.getRegistrations().then(registrations => {
                for (let r of registrations) { r.unregister(); }
            });
        }

        const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
        if (isStandalone) {
            this.showBanner = false;
            return;
        }

        const ua = window.navigator.userAgent;
        this.isIOS = /iPad|iPhone|iPod/.test(ua) && !window.MSStream;
        this.isAndroid = /Android/.test(ua);

        if (window.deferredPwaPrompt) {
            this.deferredPrompt = window.deferredPwaPrompt;
        }

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            this.deferredPrompt = e;
            window.deferredPwaPrompt = e;
            this.showBanner = true;
        });

        if (localStorage.getItem('asf_pwa_dismissed')) {
            this.showBanner = false;
        }
    },
    installApp() {
        if (this.deferredPrompt) {
            this.deferredPrompt.prompt();
            this.deferredPrompt.userChoice.then((choiceResult) => {
                this.deferredPrompt = null;
                window.deferredPwaPrompt = null;
                this.showBanner = false;
            });
        } else if (this.isAndroid) {
            this.showAndroidGuide = true;
        } else {
            alert('App installation ready in browser menu.');
        }
    },
    dismissBanner() {
        this.showBanner = false;
        localStorage.setItem('asf_pwa_dismissed', 'true');
    }
}" x-init="init()" x-show="showBanner" x-transition:enter="transition ease-out duration-300 transform" x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200 transform" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-full opacity-0" class="fixed bottom-4 start-4 sm:start-6 sm:end-auto z-50 max-w-xs sm:max-w-sm print:hidden select-none" x-cloak dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    <!-- WorldSkills Bottom Floating Badge Card Container -->
    <div class="bg-[#051c2c]/95 text-white p-3.5 sm:p-4 rounded-2xl sm:rounded-3xl shadow-2xl border border-blue-400/30 backdrop-blur-xl relative overflow-hidden">
        <!-- Ambient Glow -->
        <div class="absolute -top-10 -right-10 w-28 h-28 bg-[#24BDC3]/20 rounded-full blur-2xl pointer-events-none"></div>

        <div class="relative z-10 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 sm:gap-3">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl bg-white/10 p-1 shadow-md border border-white/20 shrink-0 flex items-center justify-center overflow-hidden">
                    <img src="/icon-192.png" alt="Africa Skills Forum App" class="w-full h-full object-contain rounded-xl" onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                </div>
                <div class="space-y-0.5">
                    <h4 class="text-xs sm:text-xs font-black text-white leading-tight">
                        {{ polyTrans('تثبيت تطبيق أولمبياد المهن', 'Installer l\'Application des Métiers', 'Install WorldSkills App') }}
                    </h4>
                    <p class="text-[10px] text-blue-200 font-bold leading-tight">
                        <span>{{ polyTrans('تطبيق هاتف سريع للوصول المباشر والإشعارات', 'Accès rapide et notifications directes', 'Fast mobile access & notifications') }}</span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" @click="installApp()" class="px-3 py-1.5 rounded-full bg-[#ffb703] hover:bg-amber-400 text-slate-950 font-black text-xs shadow-md transition transform active:scale-95 whitespace-nowrap cursor-pointer">
                    {{ polyTrans('تثبيت الآن', 'Installer', 'Install') }}
                </button>

                <button type="button" @click="dismissBanner()" class="p-1 rounded-full text-slate-400 hover:text-white hover:bg-white/10 transition cursor-pointer" title="{{ polyTrans('إغلاق', 'Fermer', 'Close') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Android Step-by-Step Guide Modal -->
        <div x-show="showAndroidGuide" x-transition class="mt-3 pt-2.5 border-t border-white/15 text-xs space-y-1.5 text-amber-200">
            <p class="font-bold flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ polyTrans('طريقة التثبيت على أندرويد:', 'Installation sur Android :', 'Install on Android:') }}</span>
            </p>
            <ol class="list-decimal list-inside text-[10px] text-white/90 space-y-0.5 font-medium">
                <li>{{ polyTrans('اضغط خيارات المتصفح (⋮)', 'Appuyez sur les 3 points (⋮)', 'Tap browser menu (⋮)') }}</li>
                <li>{{ polyTrans('اختر "التثبيت في الشاشة الرئيسية"', 'Sélectionnez "Ajouter à l\'écran d\'accueil"', 'Select "Add to Home screen"') }}</li>
            </ol>
        </div>
    </div>
</div>
