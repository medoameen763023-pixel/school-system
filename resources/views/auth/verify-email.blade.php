<!--
    صفحة التحقق من البريد الإلكتروني (Verify Email)
    تصميم Stitch - Dark Glassmorphism
-->
<x-guest-layout>
    @section('auth-title', __('تحقق من بريدك الإلكتروني'))
    @section('auth-subtitle', __('يرجى التحقق من بريدك الإلكتروني للمتابعة'))

    <!-- Info Message -->
    <div class="glass-panel border border-white/5 p-5 rounded-2xl flex items-start gap-4 mb-6">
        <i class="fas fa-envelope text-primary text-2xl mt-0.5" style="font-variation-settings: 'FILL' 1;"></i>
        <p class="text-slate-300 text-sm leading-relaxed">
            {{ __('شكراً للتسجيل! يرجى التحقق من بريدك الإلكتروني بالنقر على الرابط الذي أرسلناه إليك. إذا لم تستلم البريد، يمكننا إعادة إرساله.') }}
        </p>
    </div>

    <!-- Success Notification -->
    @if (session('status') == 'verification-link-sent')
        <div class="glass-panel border-emerald-500/30 !bg-emerald-500/10 p-4 rounded-2xl flex items-center gap-4 mb-6">
            <i class="fas fa-check-circle text-emerald-400" style="font-variation-settings: 'FILL' 1;"></i>
            <span class="text-emerald-50 text-sm">{{ __('تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.') }}</span>
        </div>
    @endif

    <div class="flex flex-col gap-4">
        <!-- Resend Button -->
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button
                type="submit"
                class="w-full bg-gradient-to-l from-teal-500 to-primary-container hover:shadow-[0_0_20px_rgba(45,212,191,0.3)] hover:-translate-y-0.5 text-[#003731] font-black py-4 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-3 active:scale-95"
            >
                <span>{{ __('إعادة إرسال رابط التحقق') }}</span>
                <i class="fas fa-paper-plane text-xl"></i>
            </button>
        </form>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full border border-white/10 text-slate-400 hover:text-white hover:border-white/20 font-medium py-3 rounded-[14px] transition-all duration-300 flex items-center justify-center gap-2 text-sm"
            >
                <i class="fas fa-sign-out-alt text-base"></i>
                <span>{{ __('تسجيل الخروج') }}</span>
            </button>
        </form>
    </div>
</x-guest-layout>
