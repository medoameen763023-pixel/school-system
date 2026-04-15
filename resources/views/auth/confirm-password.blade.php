<!--
    صفحة تأكيد كلمة المرور (Confirm Password)
    تصميم Stitch - Shield Lock مع Dark Glassmorphism
-->
<x-guest-layout>
    @section('auth-title', __('تأكيد كلمة المرور'))
    @section('auth-subtitle', __('هذه منطقة آمنة. يرجى تأكيد كلمة المرور قبل المتابعة'))

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6" id="confirmForm">
        @csrf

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
                <button type="button" onclick="togglePassword()" class="absolute {{ app()->getLocale() == 'ar' ? 'left-4' : 'right-4' }} top-1/2 -translate-y-1/2 text-slate-500 hover:text-white transition-colors" tabindex="-1">
                    <i class="fas fa-eye text-[20px]" id="toggleIcon"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-red-400 text-sm mt-1" />
        </div>

        <!-- Submit Button -->
        <button
            type="submit"
            id="confirmBtn"
            class="w-full bg-gradient-to-l from-teal-500 to-primary-container hover:shadow-[0_0_20px_rgba(45,212,191,0.3)] hover:-translate-y-0.5 text-[#003731] font-black py-4 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-3 active:scale-95"
        >
            <span class="btn-text flex items-center gap-2">
                <span>{{ __('تأكيد') }}</span>
                <i class="fas fa-circle text-xl"></i>
            </span>
            <span class="btn-spinner hidden items-center gap-2">
                <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" fill="currentColor"></path>
                </svg>
                <span>{{ __('جاري التحقق...') }}</span>
            </span>
        </button>
    </form>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility_off';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility';
            }
        }

        document.getElementById('confirmForm').addEventListener('submit', function() {
            const btn = document.getElementById('confirmBtn');
            btn.querySelector('.btn-text').classList.add('hidden');
            btn.querySelector('.btn-spinner').classList.remove('hidden');
            btn.querySelector('.btn-spinner').classList.add('flex');
            btn.classList.add('opacity-80', 'pointer-events-none');
        });
    </script>
</x-guest-layout>
