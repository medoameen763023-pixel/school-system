<!--
    صفحة نسيت كلمة المرور (Forgot Password)
    تصميم Stitch - Dark Glassmorphism
-->
<x-guest-layout>
    @section('auth-title', __('نسيت كلمة المرور؟'))
    @section('auth-subtitle', __('أدخل بريدك الإلكتروني وسنرسل لك رابط إعادة التعيين'))

    <!-- Session Status (Success Message) -->
    @if (session('status'))
        <div class="glass-panel border-emerald-500/30 !bg-emerald-500/10 p-4 rounded-2xl flex items-center gap-4 mb-6">
            <i class="fas fa-check-circle text-emerald-400" style="font-variation-settings: 'FILL' 1;"></i>
            <span class="text-emerald-50 text-sm">{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6" id="forgotForm">
        @csrf

        <!-- Email Input -->
        <div class="space-y-2 relative group">
            <label class="block text-sm font-medium text-slate-300 {{ app()->getLocale() == 'ar' ? 'pr-1' : 'pl-1' }}" for="email">
                {{ __('البريد الإلكتروني') }}
            </label>
            <div class="relative">
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="example@school.edu"
                    class="glass-input w-full {{ app()->getLocale() == 'ar' ? 'pr-12 pl-4' : 'pl-12 pr-4' }} py-4 rounded-[14px] text-white font-['Inter'] placeholder:text-slate-600 transition-all duration-300 focus:bg-white/[0.06] @error('email') !border-red-500 @enderror"
                />
                <i class="fas fa-envelope absolute {{ app()->getLocale() == 'ar' ? 'right-4' : 'left-4' }} top-1/2 -translate-y-1/2 text-slate-500 group-focus-within:text-primary transition-colors"></i>
            </div>
            <x-input-error :messages="$errors->get('email')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="forgotBtn"
            class="w-full bg-gradient-to-l from-teal-500 to-primary-container hover:shadow-[0_0_20px_rgba(45,212,191,0.3)] hover:-translate-y-0.5 text-[#003731] font-black py-4 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-3 active:scale-95"
        >
            <span class="btn-text flex items-center gap-2">
                <span>{{ __('إرسال رابط الاستعادة') }}</span>
                <i class="fas fa-paper-plane text-xl"></i>
            </span>
            <span class="btn-spinner hidden items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                </svg>
                <span>{{ __('جاري الإرسال...') }}</span>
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
        document.getElementById('forgotForm').addEventListener('submit', function() {
            const btn = document.getElementById('forgotBtn');
            const btnText = btn.querySelector('.btn-text');
            const btnSpinner = btn.querySelector('.btn-spinner');
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnSpinner.classList.add('flex');
            btn.classList.add('opacity-80', 'pointer-events-none');
        });
    </script>
</x-guest-layout>
