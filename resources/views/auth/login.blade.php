<!--
    صفحة تسجيل الدخول (Login)
    تصميم Stitch - Dark Glassmorphism مع Split Screen
-->
<x-guest-layout>
    @section('auth-title', __('مرحباً بعودتك'))
    @section('auth-subtitle', __('أدخل بياناتك للوصول إلى حسابك الأكاديمي'))

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
        @csrf

        <!-- Email / Username -->
        <div class="space-y-2 relative group">
            <label class="block text-sm font-medium text-slate-300 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                {{ __('البريد الإلكتروني أو اسم المستخدم') }}
            </label>
            <div class="relative">
                <input
                    type="text"
                    id="login"
                    name="login"
                    value="{{ old('login') }}"
                    required
                    autofocus
                    placeholder="name@school.edu"
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-4 rounded-[14px] text-white font-['Inter'] placeholder:text-slate-600 transition-all duration-300 focus:bg-white/[0.06] @error('login') !border-red-500 @enderror"
                />
                <i class="fas fa-envelope absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary transition-colors"></i>
            </div>
            <x-input-error :messages="$errors->get('login')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Password -->
        <div class="space-y-2 relative group">
            <label class="block text-sm font-medium text-slate-300 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}">
                {{ __('كلمة المرور') }}
            </label>
            <div class="relative">
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-12' : 'pl-12 pr-12' }} py-4 rounded-[14px] text-white font-['Inter'] placeholder:text-slate-600 transition-all duration-300 focus:bg-white/[0.06] @error('password') !border-red-500 @enderror"
                />
                <i class="fas fa-lock absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary transition-colors"></i>
                <button
                    type="button"
                    onclick="togglePassword()"
                    class="absolute {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 text-slate-500 hover:text-white transition-colors"
                    tabindex="-1"
                    aria-label="{{ __('إظهار كلمة المرور') }}"
                >
                    <i class="fas fa-eye text-[20px]" id="toggleIcon"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : 'flex-row' }} items-center justify-between text-sm">
            <label class="flex items-center gap-2 cursor-pointer select-none">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember_me"
                    {{ old('remember') ? 'checked' : '' }}
                    class="w-4 h-4 rounded border-slate-700 bg-slate-800 text-primary-container focus:ring-primary-container/50"
                />
                <span class="text-slate-300">{{ __('تذكرني') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="text-primary hover:text-teal-300 font-bold transition-colors" href="{{ route('password.request') }}">
                    {{ __('نسيت كلمة المرور؟') }}
                </a>
            @endif
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="loginBtn"
            class="w-full bg-gradient-to-l from-[#3dd68c] to-[#0d9b5e] hover:shadow-[0_0_20px_rgba(61,214,140,0.3)] hover:-translate-y-0.5 text-[#003731] font-black py-4 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-3 active:scale-95"
        >
            <span class="btn-text flex items-center gap-2">
                <span>{{ __('تسجيل الدخول') }}</span>
                <i class="fas fa-sign-in-alt text-xl"></i>
            </span>
            <span class="btn-spinner hidden items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                </svg>
                <span>{{ __('جاري تسجيل الدخول...') }}</span>
            </span>
        </button>

        <!-- Contact Admin -->
        <div class="pt-4 border-t border-white/5 text-center">
            <p class="text-slate-500 text-sm">
                {{ __('ليس لديك حساب؟') }}
                <a class="text-white hover:text-primary transition-colors font-bold mr-1" href="{{ url('/') }}">{{ __('تواصل مع الإدارة') }}</a>
            </p>
        </div>
    </form>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-eye-slash text-[20px]';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-eye text-[20px]';
            }
        }

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnSpinner = btn.querySelector('.btn-spinner');
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnSpinner.classList.add('flex');
            btn.classList.add('opacity-80', 'pointer-events-none');
        });
    </script>
</x-guest-layout>
