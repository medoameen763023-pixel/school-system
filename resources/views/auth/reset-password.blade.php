<!--
    صفحة إعادة تعيين كلمة المرور (Reset Password)
    تصميم Stitch - Dark Glassmorphism مع مقياس قوة كلمة المرور
-->
<x-guest-layout>
    @section('auth-title', __('إعادة تعيين كلمة المرور'))
    @section('auth-subtitle', __('أدخل كلمة المرور الجديدة لحماية حسابك'))

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6" id="resetForm">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email (Read-only) -->
        <div class="space-y-2">
            <label class="text-sm font-medium text-on-surface-variant {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">{{ __('البريد الإلكتروني') }}</label>
            <div class="relative group">
                <i class="fas fa-envelope absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-slate-500"></i>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $request->email) }}"
                    required
                    autofocus
                    autocomplete="username"
                    readonly
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-4 rounded-[14px] text-slate-400 font-['Inter'] cursor-not-allowed focus:ring-0 @error('email') !border-red-500 @enderror"
                />
            </div>
            <x-input-error :messages="$errors->get('email')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- New Password -->
        <div class="space-y-2 relative group">
            <label class="text-sm font-medium text-slate-300 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">{{ __('كلمة المرور الجديدة') }}</label>
            <div class="relative">
                <i class="fas fa-lock absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-primary"></i>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-12' : 'pl-12 pr-12' }} py-4 rounded-[14px] text-white font-['Inter'] placeholder:text-slate-600 transition-all duration-300 focus:bg-white/[0.06] @error('password') !border-red-500 @enderror"
                    oninput="checkPasswordStrength(this.value)"
                />
                <button type="button" onclick="togglePass('password','togIcon1')" class="absolute {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 text-slate-500 hover:text-white transition-colors" tabindex="-1">
                    <i class="fas fa-eye text-[20px]" id="togIcon1"></i>
                </button>
            </div>
            <!-- Strength Indicator -->
            <div class="px-1 space-y-1" id="strengthBox" style="display: none;">
                <div class="flex justify-between items-center text-[10px] font-bold uppercase tracking-wider">
                    <span class="text-slate-400">{{ __('قوة كلمة المرور') }}</span>
                    <span id="strengthLabel" class="text-slate-500">—</span>
                </div>
                <div class="h-1.5 w-full bg-surface-container-highest rounded-full overflow-hidden">
                    <div id="strengthBar" class="h-full rounded-full transition-all duration-500" style="width: 0%; background: #64748b;"></div>
                </div>
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-2 relative group">
            <label class="text-sm font-medium text-slate-300 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">{{ __('تأكيد كلمة المرور') }}</label>
            <div class="relative">
                <i class="fas fa-unlock-alt absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-primary"></i>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-12' : 'pl-12 pr-12' }} py-4 rounded-[14px] text-white font-['Inter'] placeholder:text-slate-600 transition-all duration-300 focus:bg-white/[0.06]"
                />
                <button type="button" onclick="togglePass('password_confirmation','togIcon2')" class="absolute {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 text-slate-500 hover:text-white transition-colors" tabindex="-1">
                    <i class="fas fa-eye text-[20px]" id="togIcon2"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Password Requirements -->
        <div class="glass-panel p-5 rounded-2xl space-y-3 border border-white/5">
            <div class="flex items-center gap-3 text-sm" id="req-length">
                <i class="fas fa-circle text-slate-500 text-lg"></i>
                <span class="text-slate-400">{{ __('على الأقل 8 أحرف') }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm" id="req-number">
                <i class="fas fa-circle text-slate-500 text-lg"></i>
                <span class="text-slate-400">{{ __('تحتوي على أرقام') }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm" id="req-special">
                <i class="fas fa-circle text-slate-500 text-lg"></i>
                <span class="text-slate-400">{{ __('تحتوي على رمز خاص (#$@)') }}</span>
            </div>
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="resetBtn"
            class="w-full bg-gradient-to-l from-teal-500 to-primary-container hover:shadow-[0_0_20px_rgba(45,212,191,0.3)] hover:-translate-y-0.5 text-[#003731] font-black py-4 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-3 active:scale-95"
        >
            <span class="btn-text flex items-center gap-2">
                <span>{{ __('تغيير كلمة المرور') }}</span>
                <i class="fas fa-unlock-alt text-xl"></i>
            </span>
            <span class="btn-spinner hidden items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                </svg>
                <span>{{ __('جاري التغيير...') }}</span>
            </span>
        </button>

        <!-- Back to Login -->
        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-slate-400 hover:text-primary transition-colors group text-sm font-medium">
                <span class="material-symbols-outlined text-sm {{ app()->getLocale() == 'ar' ? 'group-hover:translate-x-1' : 'group-hover:-translate-x-1' }} transition-transform">{{ app()->getLocale() == 'ar' ? 'arrow_forward' : 'arrow_back' }}</span>
                <span>{{ __('العودة لتسجيل الدخول') }}</span>
            </a>
        </div>
    </form>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        function checkPasswordStrength(pass) {
            const box = document.getElementById('strengthBox');
            const bar = document.getElementById('strengthBar');
            const label = document.getElementById('strengthLabel');

            if (pass.length === 0) { box.style.display = 'none'; return; }
            box.style.display = 'block';

            let score = 0;
            const hasLength = pass.length >= 8;
            const hasNumber = /\d/.test(pass);
            const hasSpecial = /[!@#$%^&*(),.?":{}|<>]/.test(pass);

            if (hasLength) score++;
            if (hasNumber) score++;
            if (hasSpecial) score++;
            if (pass.length >= 12) score++;

            // Update requirement checks
            updateReq('req-length', hasLength);
            updateReq('req-number', hasNumber);
            updateReq('req-special', hasSpecial);

            const levels = [
                { w: '25%', c: '#ef4444', t: 'ضعيفة' },
                { w: '50%', c: '#f59e0b', t: 'متوسطة' },
                { w: '75%', c: '#2dd4bf', t: 'جيدة' },
                { w: '100%', c: '#22c55e', t: 'قوية جداً' },
            ];
            const lvl = levels[Math.min(score, 4) - 1] || levels[0];
            bar.style.width = lvl.w;
            bar.style.background = lvl.c;
            label.textContent = lvl.t;
            label.style.color = lvl.c;
        }

        function updateReq(id, met) {
            const el = document.getElementById(id);
            const icon = el.querySelector('.material-symbols-outlined');
            const text = el.querySelector('span:last-child');
            if (met) {
                icon.textContent = 'check_circle';
                icon.style.fontVariationSettings = "'FILL' 1";
                icon.classList.remove('text-slate-500');
                icon.classList.add('text-primary');
                text.classList.remove('text-slate-400');
                text.classList.add('text-on-surface-variant');
            } else {
                icon.textContent = 'radio_button_unchecked';
                icon.style.fontVariationSettings = "'FILL' 0";
                icon.classList.add('text-slate-500');
                icon.classList.remove('text-primary');
                text.classList.add('text-slate-400');
                text.classList.remove('text-on-surface-variant');
            }
        }

        document.getElementById('resetForm').addEventListener('submit', function() {
            const btn = document.getElementById('resetBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnSpinner = btn.querySelector('.btn-spinner');
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnSpinner.classList.add('flex');
            btn.classList.add('opacity-80', 'pointer-events-none');
        });
    </script>
</x-guest-layout>
