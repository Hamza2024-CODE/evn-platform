<div class="max-w-5xl mx-auto space-y-8 pb-16">
@php
    $loc = app()->getLocale();
    $t = function($ar, $fr, $en) use ($loc) {
        return match($loc) {
            'fr' => $fr,
            'en' => $en,
            default => $ar,
        };
    };
    $isDeletionPending = !empty($user->deletion_requested_at);
@endphp

    {{-- DELETION WARNING HERO BANNER --}}
    @if($isDeletionPending)
        <div class="p-6 rounded-3xl bg-rose-500/10 border-2 border-rose-500/40 text-rose-900 dark:text-rose-200 shadow-xl flex flex-col md:flex-row items-start md:items-center justify-between gap-6 relative overflow-hidden">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-500/20 text-rose-500 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-black text-rose-600 dark:text-rose-400 flex items-center gap-2">
                        <span>{{ $t('تنبيه: حسابك قيد التجميد وطلب الحذف النهائي', 'Attention: Compte en cours de suppression', 'Warning: Account Deletion Pending') }}</span>
                    </h3>
                    <p class="text-xs font-bold text-slate-700 dark:text-slate-300 leading-relaxed">
                        {{ $t('تم تسجيل طلب حذف هذا الحساب بتاريخ', 'Demande enregistrée le', 'Deletion requested on') }}
                        <span class="font-mono text-rose-600 dark:text-rose-400">{{ \Carbon\Carbon::parse($user->deletion_requested_at)->format('Y-m-d H:i') }}</span>.
                        {{ $t('سيتم حذف البيانات نهائياً بعد 3 أيام (الموعد المستهدف:', 'Suppression définitive dans 3 jours (prévue le:', 'Permanent purge in 3 days (scheduled for:') }}
                        <span class="font-mono font-black text-rose-600 dark:text-rose-400">{{ \Carbon\Carbon::parse($user->deletion_requested_at)->addDays(3)->format('Y-m-d H:i') }}</span>).
                    </p>
                </div>
            </div>

            <button wire:click="cancelAccountDeletion" class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg transition flex items-center gap-2 shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                <span>{{ $t('إلغاء طلب الحذف وإعادة تفعيل الحساب', 'Annuler la suppression', 'Cancel Deletion Request') }}</span>
            </button>
        </div>
    @endif

    {{-- SUCCESS TOAST NOTIFICATION --}}
    @if($successMessage)
        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-800 dark:text-emerald-300 font-bold text-xs flex items-center justify-between shadow-md animate-in fade-in duration-200">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ $successMessage }}</span>
            </div>
            <button wire:click="$set('successMessage', '')" class="text-emerald-500 hover:text-emerald-700 font-black text-sm">✕</button>
        </div>
    @endif

    {{-- ERROR SUMMARY BANNER --}}
    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-800 dark:text-rose-300 font-bold text-xs shadow-md space-y-1.5 animate-in fade-in duration-200">
            <div class="flex items-center justify-between text-rose-600 dark:text-rose-400 font-black">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $t('يرجى تصحيح الأخطاء التالية لإكمال حفظ البيانات:', 'Veuillez corriger les erreurs suivantes:', 'Please fix the following errors to save:') }}</span>
                </div>
            </div>
            <ul class="list-disc list-inside ms-6 text-[11px] font-semibold space-y-0.5 text-rose-700 dark:text-rose-300">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- EXECUTIVE HEADER PROFILE CARD --}}
    <div class="relative rounded-3xl bg-gradient-to-br from-[#052D48] via-[#031424] to-[#020B14] border border-slate-700/60 p-6 sm:p-8 shadow-2xl overflow-hidden text-white">
        {{-- Background Glow Accent --}}
        <div class="absolute -top-24 -end-24 w-72 h-72 bg-[#24BDC3]/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 relative z-10">
            {{-- Avatar Container --}}
            <div class="relative group shrink-0 flex flex-col items-center gap-2">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-slate-800 border-2 border-[#24BDC3]/40 overflow-hidden shadow-xl flex items-center justify-center relative">
                    @if($photo)
                        <img src="{{ $photo->temporaryUrl() }}" alt="Preview" class="w-full h-full object-cover">
                    @elseif($user->avatar_path)
                        <img src="{{ asset('storage/' . $user->avatar_path) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-[#052D48] to-[#24BDC3] flex items-center justify-center font-black text-3xl text-white">
                            {{ mb_substr($user->name, 0, 1) }}
                        </div>
                    @endif

                    {{-- Loading Spinner for Photo --}}
                    <div wire:loading wire:target="photo" class="absolute inset-0 bg-slate-900/80 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#24BDC3] animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    </div>
                </div>

                {{-- Photo Change Overlay Button --}}
                <label class="px-3 py-1 rounded-xl bg-[#24BDC3] text-[#031424] hover:bg-[#1faab0] font-black text-[10px] flex items-center gap-1.5 shadow-md cursor-pointer transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>{{ $t('تغيير الصورة', 'Changer la photo', 'Change Photo') }}</span>
                    <input type="file" wire:model="photo" class="hidden" accept="image/*">
                </label>

                @if($photo)
                    <button wire:click="updateProfile" type="button" class="px-3 py-1 rounded-xl bg-emerald-500 text-white font-black text-[10px] flex items-center gap-1 shadow-md cursor-pointer animate-pulse">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ $t('حفظ الصورة الجديدة الآن', 'Enregistrer la photo', 'Save New Photo') }}</span>
                    </button>
                @endif
            </div>

            {{-- User Main Information --}}
            <div class="flex-1 text-center sm:text-start space-y-2">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <h1 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                        {{ $user->name }}
                    </h1>
                    @if($user->roles->first())
                        <span class="px-3 py-1 rounded-full bg-[#24BDC3]/20 border border-[#24BDC3]/40 text-[#24BDC3] text-[11px] font-black uppercase tracking-wide">
                            {{ $user->roles->first()->name }}
                        </span>
                    @endif
                </div>

                <p class="text-xs text-slate-300 font-medium flex flex-wrap items-center justify-center sm:justify-start gap-3">
                    <span class="flex items-center gap-1">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ $user->email }}</span>
                    </span>

                    @if($user->country)
                        <span class="flex items-center gap-1 text-slate-300">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7.5a2.5 2.5 0 00-2.5-2.5H15M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $user->country->name_ar }}</span>
                        </span>
                    @endif
                </p>

                {{-- NIN Verified Badge --}}
                <div class="pt-2 flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-400 text-xs font-mono font-black shadow-xs">
                        <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span>NIN: {{ $nin_number }}</span>
                        <span class="text-[10px] font-sans font-bold bg-emerald-500/20 px-2 py-0.5 rounded-full text-emerald-300">
                            {{ $t('موثق رسمياً', 'Vérifié', 'Verified') }}
                        </span>
                    </div>

                    @if($user->avatar_path)
                        <button wire:click="removePhoto" type="button" class="text-xs text-rose-400 hover:text-rose-300 font-bold underline cursor-pointer ms-2">
                            {{ $t('حذف الصورة الحالية', 'Supprimer photo', 'Remove photo') }}
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN FORM & SETTINGS CONTAINER --}}
    <div class="bg-white dark:bg-[#031424] rounded-3xl border border-slate-200/80 dark:border-[#24BDC3]/20 p-6 sm:p-8 shadow-xl space-y-8">

        {{-- Section 1: Personal Information Form --}}
        <form wire:submit.prevent="updateProfile" class="space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span>{{ $t('البيانات الشخصية والمعلومات الأساسية', 'Informations Personnelles', 'Personal & Account Details') }}</span>
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Full Name --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('الاسم الكامل والحقيقي', 'Nom & Prénom', 'Full Name') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" wire:model="name" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
                    @error('name') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Email Address --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('البريد الإلكتروني المعتمد', 'Adresse E-mail', 'Email Address') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" wire:model="email" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
                    @error('email') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Phone Number --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('رقم الهاتف للتواصل الرسمي', 'Numéro de Téléphone', 'Phone Number') }}
                    </label>
                    <input type="text" wire:model="phone" placeholder="+213..." class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
                    @error('phone') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Preferred Language --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('اللغة المفضلة للنظام والواجهة', 'Langue Préférée', 'Preferred Language') }}
                    </label>
                    <select wire:model="locale" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
                        <option value="ar">العربية (Arabic - RTL)</option>
                        <option value="fr">Français (French - LTR)</option>
                        <option value="en">English (English - LTR)</option>
                    </select>
                </div>

                {{-- Passport Number --}}
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('رقم جواز السفر الدولي', 'Numéro de Passeport', 'Passport Number') }}
                    </label>
                    <input type="text" wire:model="passport_number" placeholder="DZ-1234567" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-mono font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none transition">
                    @error('passport_number') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- READ ONLY: NATIONAL IDENTIFICATION NUMBER (NIN) --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">
                            {{ $t('الرقم التعريفي الوطني (NIN)', 'Numéro NIN (NIDA)', 'National Identification Number (NIN)') }}
                        </label>
                        <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-full flex items-center gap-1 border border-amber-500/20">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>{{ $t('غير قابل للتعديل 🔒', 'Non Modifiable 🔒', 'Read Only 🔒') }}</span>
                        </span>
                    </div>

                    <div class="relative">
                        <input type="text" value="{{ $nin_number }}" disabled readonly class="w-full bg-slate-100 dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 rounded-xl px-4 py-3 text-xs font-mono font-bold text-slate-500 dark:text-slate-400 cursor-not-allowed select-all">
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 dark:text-slate-500 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $t('الرقم التعريفي الوطني محمي وموثق رسميًا ولا يمكن تعديله لأسباب أمنية وتنظيمية.', 'Le NIN est protégé et ne peut pas être modifié.', 'NIN is protected and cannot be edited for security compliance.') }}</span>
                    </p>
                </div>
            </div>

            {{-- Attire Sizes & Physical Attributes --}}
            <div class="pt-4 border-t border-slate-100 dark:border-white/10 space-y-4">
                <h4 class="text-xs font-black text-slate-600 dark:text-slate-400 uppercase tracking-wider">
                    {{ $t('المقاسات الخاصة بالزي الرسمي والاعتماد الميداني:', 'Tailles & Attributs Physique:', 'Attire & Equipment Sizes:') }}
                </h4>

                <div class="grid grid-cols-3 gap-4 sm:gap-6">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('مقاس البدلة', 'Taille Costume', 'Suit Size') }}
                        </label>
                        <select wire:model="suit_size" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-900 dark:text-white">
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                            <option value="XXL">XXL</option>
                            <option value="3XL">3XL</option>
                        </select>
                        @error('suit_size') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('مقاس الحذاء', 'Pointure', 'Shoe Size') }}
                        </label>
                        <input type="text" wire:model="shoe_size" placeholder="42" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-900 dark:text-white">
                        @error('shoe_size') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('الطول (سم)', 'Taille (cm)', 'Height (cm)') }}
                        </label>
                        <input type="number" wire:model="height_cm" placeholder="175" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-900 dark:text-white">
                        @error('height_cm') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end pt-2">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-[#052D48] text-white dark:bg-[#24BDC3] dark:text-[#031424] font-black text-xs shadow-lg hover:scale-105 transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ $t('حفظ وتحديث البيانات الشخصية', 'Enregistrer les modifications', 'Save Personal Details') }}</span>
                </button>
            </div>
        </form>

        {{-- Section 2: Change Password & Security --}}
        <form wire:submit.prevent="updatePassword" class="space-y-6 pt-6 border-t border-slate-100 dark:border-white/10">
            <div class="flex items-center justify-between pb-2">
                <h3 class="text-base font-black text-[#052D48] dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>{{ $t('تغيير كلمة المرور وتأمين الحساب', 'Changer le Mot de Passe & Sécurité', 'Change Password & Security') }}</span>
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('كلمة المرور الحالية', 'Mot de Passe Actuel', 'Current Password') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" wire:model="current_password" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none">
                    @error('current_password') <span class="text-xs text-rose-500 mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('كلمة المرور الجديدة', 'Nouveau Mot de Passe', 'New Password') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" wire:model="new_password" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none">
                    @error('new_password') <span class="text-xs text-rose-500 mt-1 block font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                        {{ $t('تأكيد كلمة المرور الجديدة', 'Confirmer le Mot de Passe', 'Confirm Password') }} <span class="text-rose-500">*</span>
                    </label>
                    <input type="password" wire:model="new_password_confirmation" required class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-[#24BDC3] outline-none">
                </div>
            </div>

            <div class="flex items-center justify-end pt-2">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-slate-800 hover:bg-slate-900 text-white font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-[#24BDC3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>{{ $t('تحديث كلمة المرور', 'Mettre à jour le mot de passe', 'Update Password') }}</span>
                </button>
            </div>
        </form>

        {{-- Section 3: Account Deletion & Deactivation Zone --}}
        <div class="pt-6 border-t border-slate-100 dark:border-white/10 space-y-4">
            <div class="p-6 rounded-3xl bg-rose-50 dark:bg-rose-950/20 border border-rose-200 dark:border-rose-900/40 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 shadow-sm">
                <div class="space-y-1">
                    <h4 class="text-sm font-black text-rose-600 dark:text-rose-400 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        <span>{{ $t('منطقة تعطيل وحذف الحساب النهائيات', 'Zone de Suppression & Désactivation du Compte', 'Account Deactivation & Deletion Zone') }}</span>
                    </h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 font-bold leading-relaxed max-w-2xl">
                        {{ $t('عند طلب حذف الحساب، سيتم تجميد حسابك وإيقافه فوراً في قاعدة البيانات لمدة 3 أيام فقط، وفي حال عدم إلغاء الطلب سيتم حذف حسابك وجميع بياناتك نهائياً بعد انقضاء الـ 3 أيام.', 'En cas de demande de suppression, votre compte sera suspended pendant 3 jours avant suppression définitive.', 'When requesting account deletion, your account will be suspended for 3 days before permanent purge.') }}
                    </p>
                </div>

                <div>
                    @if($isDeletionPending)
                        <button wire:click="cancelAccountDeletion" class="px-5 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>{{ $t('إلغاء طلب الحذف واستعادة الحساب', 'Annuler la suppression', 'Cancel Deletion') }}</span>
                        </button>
                    @else
                        <button wire:click="openDeleteModal" class="px-5 py-2.5 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>{{ $t('طلب حذف الحساب والتجميد', 'Demander la suppression', 'Request Account Deletion') }}</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

    </div>

    {{-- DELETION CONFIRMATION MODAL --}}
    @if($deleteModalOpen)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md">
            <div class="bg-white dark:bg-[#031424] rounded-3xl border border-rose-500/30 max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl relative animate-in fade-in zoom-in duration-200">
                <div class="flex items-center justify-between border-b border-slate-100 dark:border-white/10 pb-4">
                    <h3 class="text-base font-black text-rose-600 dark:text-rose-400 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>{{ $t('تأكيد طلب حذف الحساب', 'Confirmer la suppression', 'Confirm Account Deletion') }}</span>
                    </h3>
                    <button wire:click="$set('deleteModalOpen', false)" class="text-slate-400 hover:text-rose-500 font-black text-lg cursor-pointer">✕</button>
                </div>

                <div class="space-y-4">
                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300 leading-relaxed">
                        {{ $t('يرجى إدخال كلمة المرور الحالية لتأكيد طلب تجميد وحذف الحساب. سيتم إيقاف الحساب لمدة 3 أيام قبل الحذف النهائي مع إمكانية إلغاء الطلب.', 'Veuillez saisir votre mot de passe pour confirmer la suspension de 3 jours.', 'Please enter your current password to confirm 3-day account suspension & deletion.') }}
                    </p>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">
                            {{ $t('كلمة المرور لتأكيد الهوية', 'Mot de passe de confirmation', 'Password Confirmation') }}
                        </label>
                        <input type="password" wire:model="delete_password" placeholder="••••••••" class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-xl px-4 py-3 text-xs font-bold text-slate-900 dark:text-white focus:ring-2 focus:ring-rose-500 outline-none">
                        @error('delete_password') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100 dark:border-white/10">
                    <button wire:click="$set('deleteModalOpen', false)" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold text-xs cursor-pointer">
                        {{ $t('تراجع / إلغاء', 'Annuler', 'Cancel') }}
                    </button>
                    <button wire:click="requestAccountDeletion" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-black text-xs shadow-md transition cursor-pointer">
                        {{ $t('تأكيد وإيقاف الحساب لمدة 3 أيام', 'Confirmer la suppression', 'Confirm & Suspend (3 Days)') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>
