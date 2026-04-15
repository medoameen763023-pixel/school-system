{{--
    صفحة عرض أكواد الاسترداد الاحتياطية (Recovery Codes)
    تظهر بعد تفعيل 2FA أو بعد إعادة توليد أكواد جديدة.
    يجب على المستخدم حفظ هذه الأكواد في مكان آمن.
    كل كود يُستخدم مرة واحدة فقط.
--}}
<x-guest-layout>
    @section('auth-title', __('Recovery Codes'))
    @section('auth-subtitle', __('Save these codes in a safe place'))

    <div class="rc-container">
        {{-- تنبيه مهم --}}
        <div class="rc-alert">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>{{ __('Important!') }}</strong>
                {{ __('Save these recovery codes in a safe place. Each code can only be used once. If you lose access to your authenticator app, you can use one of these codes to sign in.') }}
            </div>
        </div>

        {{-- عرض الأكواد --}}
        <div class="rc-codes-grid" id="recoveryCodesBox">
            @foreach($recoveryCodes as $code)
                <div class="rc-code-item">
                    <code>{{ $code }}</code>
                </div>
            @endforeach
        </div>

        {{-- أزرار الإجراءات --}}
        <div class="rc-actions">
            {{-- زر النسخ --}}
            <button type="button" class="rc-btn rc-btn-outline" onclick="copyCodes()">
                <i class="fas fa-copy"></i>
                {{ __('Copy Codes') }}
            </button>

            {{-- زر التحميل كملف نصي --}}
            <button type="button" class="rc-btn rc-btn-outline" onclick="downloadCodes()">
                <i class="fas fa-download"></i>
                {{ __('Download') }}
            </button>
        </div>

        {{-- زر المتابعة --}}
        <a href="{{ route('dashboard') }}" class="rc-btn rc-btn-primary">
            <i class="fas fa-check-circle"></i>
            {{ __('I have saved my codes - Continue') }}
        </a>
    </div>

    <style>
        .rc-container { display: flex; flex-direction: column; gap: 16px; }

        /* ═══ التنبيه ═══ */
        .rc-alert { background: #fef3c7; border: 1px solid #fde68a; border-radius: 12px; padding: 14px 16px; font-size: 0.85rem; color: #92400e; display: flex; gap: 12px; align-items: flex-start; }
        .rc-alert i { font-size: 1.1rem; margin-top: 2px; }
        .rc-alert strong { display: block; margin-bottom: 4px; }

        /* ═══ شبكة الأكواد ═══ */
        .rc-codes-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 14px; padding: 16px; }
        .rc-code-item { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px; text-align: center; }
        .rc-code-item code { font-family: 'Courier New', monospace; font-size: 0.95rem; font-weight: 700; color: #1e293b; letter-spacing: 1px; }

        /* ═══ الأزرار ═══ */
        .rc-actions { display: flex; gap: 8px; }
        .rc-btn { flex: 1; padding: 12px 16px; border-radius: 12px; font-size: 0.9rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s; font-family: inherit; text-decoration: none; }
        .rc-btn-outline { background: #fff; border: 2px solid #e2e8f0; color: #475569; }
        .rc-btn-outline:hover { border-color: var(--auth-primary, #6366f1); color: var(--auth-primary, #6366f1); }
        .rc-btn-primary { background: linear-gradient(135deg, var(--auth-primary, #6366f1) 0%, #4f46e5 100%); color: #fff; border: none; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); }
        .rc-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4); color: #fff; }
    </style>

    <script>
        // نسخ جميع أكواد الاسترداد إلى الحافظة
        function copyCodes() {
            var codes = @json($recoveryCodes);
            var text = '{{ config("app.name") }} - {{ __("Recovery Codes") }}\n\n' + codes.join('\n');
            navigator.clipboard.writeText(text).then(function() {
                var btn = event.target.closest('.rc-btn');
                btn.innerHTML = '<i class="fas fa-check" style="color: #10b981;"></i> {{ __("Copied!") }}';
                setTimeout(function() { btn.innerHTML = '<i class="fas fa-copy"></i> {{ __("Copy Codes") }}'; }, 2000);
            });
        }

        // تحميل الأكواد كملف نصي
        function downloadCodes() {
            var codes = @json($recoveryCodes);
            var text = '{{ config("app.name") }} - {{ __("Recovery Codes") }}\n';
            text += '{{ __("Generated at:") }} ' + new Date().toLocaleString() + '\n\n';
            codes.forEach(function(code, i) {
                text += (i + 1) + '. ' + code + '\n';
            });
            text += '\n{{ __("Each code can only be used once.") }}';

            var blob = new Blob([text], { type: 'text/plain' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = '2fa-recovery-codes.txt';
            a.click();
        }
    </script>
</x-guest-layout>
