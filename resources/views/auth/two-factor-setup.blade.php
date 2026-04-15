{{--
    صفحة إعداد المصادقة الثنائية (2FA Setup)
    تعرض المفتاح السري لربط تطبيق Google Authenticator.
    تظهر للمسؤولين إلزامياً عند أول تسجيل دخول، واختيارياً للمعلمين.
--}}
<x-guest-layout>
    @section('auth-title', __('Two-Factor Authentication Setup'))
    @section('auth-subtitle', __('Scan the QR code with your authenticator app'))

    {{-- تنبيه للمسؤولين بأن 2FA إلزامي --}}
    @if(auth()->user()->mustUseTwoFactor())
    <div class="tfa-alert tfa-alert-warning">
        <i class="fas fa-shield-alt"></i>
        {{ __('Two-factor authentication is mandatory for administrators.') }}
    </div>
    @endif

    <div class="tfa-setup-container">
        {{-- الخطوة 1: نسخ المفتاح السري --}}
        <div class="tfa-step">
            <div class="tfa-step-number">1</div>
            <div class="tfa-step-content">
                <h3 class="tfa-step-title">{{ __('Copy Secret Key') }}</h3>
                <p class="tfa-step-desc">{{ __('Open Google Authenticator app, tap + then "Enter a setup key", and paste this code:') }}</p>

                {{-- المفتاح السري للنسخ --}}
                <div class="tfa-secret-box">
                    <span class="tfa-secret-label">
                        <i class="fas fa-key" style="color: #6366f1;"></i>
                        {{ __('Your secret key:') }}
                    </span>
                    <div class="tfa-secret-code">
                        <code id="secretCode">{{ $secret }}</code>
                        <button type="button" class="tfa-copy-btn" onclick="copySecret()" title="{{ __('Copy') }}">
                            <i class="fas fa-copy"></i>
                            <span id="copyText">{{ __('Copy') }}</span>
                        </button>
                    </div>
                </div>

                {{-- تعليمات بسيطة --}}
                <div class="tfa-instructions">
                    <div class="tfa-instruction-item">
                        <i class="fas fa-mobile-alt"></i>
                        <span>{{ __('Open Google Authenticator on your phone') }}</span>
                    </div>
                    <div class="tfa-instruction-item">
                        <i class="fas fa-plus-circle"></i>
                        <span>{{ __('Tap the + button, then "Enter a setup key"') }}</span>
                    </div>
                    <div class="tfa-instruction-item">
                        <i class="fas fa-paste"></i>
                        <span>{{ __('Paste the code above and save') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- الخطوة 2: إدخال كود التحقق --}}
        <div class="tfa-step">
            <div class="tfa-step-number">2</div>
            <div class="tfa-step-content">
                <h3 class="tfa-step-title">{{ __('Enter Verification Code') }}</h3>
                <p class="tfa-step-desc">{{ __('Enter the 6-digit code from your authenticator app to confirm setup.') }}</p>

                <form method="POST" action="{{ route('two-factor.enable') }}" id="enableForm">
                    @csrf

                    <div class="tfa-code-input-group">
                        <input type="text" name="code" id="code"
                               class="tfa-code-input @error('code') tfa-input-error @enderror"
                               maxlength="6" inputmode="numeric" pattern="[0-9]*"
                               placeholder="000000" autocomplete="one-time-code" autofocus required />
                    </div>
                    @error('code')
                        <div class="tfa-error">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="tfa-btn tfa-btn-primary" id="enableBtn">
                        <i class="fas fa-check-circle"></i>
                        {{ __('Enable Two-Factor Authentication') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- رابط التخطي للمعلمين (2FA اختياري لهم) --}}
    @if(!auth()->user()->mustUseTwoFactor())
    <div class="tfa-skip">
        <a href="{{ route('dashboard') }}" class="tfa-skip-link">
            {{ __('Skip for now') }}
            <i class="fas fa-arrow-left" style="margin-right: 4px;"></i>
        </a>
    </div>
    @endif

    <style>
        /* ═══ تنبيه 2FA ═══ */
        .tfa-alert { padding: 12px 16px; border-radius: 12px; font-size: 0.88rem; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .tfa-alert-warning { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .tfa-alert i { font-size: 1.1rem; }

        /* ═══ حاوية الإعداد ═══ */
        .tfa-setup-container { display: flex; flex-direction: column; gap: 24px; }
        .tfa-step { display: flex; gap: 16px; align-items: flex-start; }
        .tfa-step-number { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, var(--auth-primary, #6366f1) 0%, #4f46e5 100%); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0; }
        .tfa-step-content { flex: 1; }
        .tfa-step-title { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .tfa-step-desc { font-size: 0.85rem; color: #64748b; margin-bottom: 16px; }

        /* ═══ المفتاح السري ═══ */
        .tfa-secret-box { background: #f0f4ff; border: 2px solid #c7d2fe; border-radius: 14px; padding: 16px 20px; margin-bottom: 16px; }
        .tfa-secret-label { font-size: 0.82rem; color: #4f46e5; display: flex; align-items: center; gap: 6px; margin-bottom: 10px; font-weight: 600; }
        .tfa-secret-code { display: flex; align-items: center; gap: 10px; }
        .tfa-secret-code code { font-family: 'Courier New', monospace; font-size: 1.1rem; color: #1e293b; font-weight: 700; letter-spacing: 3px; word-break: break-all; flex: 1; background: #fff; padding: 10px 14px; border-radius: 10px; border: 1px solid #e2e8f0; }
        .tfa-copy-btn { background: #4f46e5; border: none; border-radius: 10px; padding: 10px 16px; cursor: pointer; color: #fff; transition: all 0.2s; display: flex; align-items: center; gap: 6px; font-size: 0.85rem; font-weight: 600; white-space: nowrap; }
        .tfa-copy-btn:hover { background: #4338ca; transform: translateY(-1px); }

        /* ═══ التعليمات ═══ */
        .tfa-instructions { display: flex; flex-direction: column; gap: 10px; }
        .tfa-instruction-item { display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: #475569; padding: 8px 12px; background: #f8fafc; border-radius: 10px; border: 1px solid #f1f5f9; }
        .tfa-instruction-item i { color: #6366f1; width: 18px; text-align: center; }

        /* ═══ حقل الكود ═══ */
        .tfa-code-input-group { margin-bottom: 12px; }
        .tfa-code-input { width: 100%; height: 58px; border: 2px solid #e2e8f0; border-radius: 14px; background: #f8fafc; font-size: 1.8rem; font-weight: 700; color: #1e293b; text-align: center; letter-spacing: 12px; transition: all 0.3s; outline: none; font-family: 'Courier New', monospace; }
        .tfa-code-input:focus { border-color: var(--auth-primary, #6366f1); background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08); }
        .tfa-code-input.tfa-input-error { border-color: #ef4444 !important; }
        .tfa-error { color: #ef4444; font-size: 0.82rem; margin-top: 4px; margin-bottom: 8px; }

        /* ═══ أزرار ═══ */
        .tfa-btn { width: 100%; padding: 14px 24px; border: none; border-radius: 14px; font-size: 1rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s; font-family: inherit; }
        .tfa-btn-primary { background: linear-gradient(135deg, var(--auth-primary, #6366f1) 0%, #4f46e5 100%); color: #fff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); }
        .tfa-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4); }

        /* ═══ رابط التخطي ═══ */
        .tfa-skip { text-align: center; margin-top: 16px; }
        .tfa-skip-link { color: #64748b; font-size: 0.85rem; text-decoration: none; transition: color 0.2s; }
        .tfa-skip-link:hover { color: var(--auth-primary, #6366f1); }
    </style>

    <script>
        // نسخ المفتاح السري إلى الحافظة
        function copySecret() {
            var code = document.getElementById('secretCode').textContent;
            navigator.clipboard.writeText(code).then(function() {
                var btn = document.querySelector('.tfa-copy-btn');
                btn.innerHTML = '<i class="fas fa-check" style="color: #10b981;"></i> {{ __("Copied!") }}';
                setTimeout(function() { btn.innerHTML = '<i class="fas fa-copy"></i> <span>{{ __("Copy") }}</span>'; }, 2000);
            });
        }

        // تقييد الإدخال للأرقام فقط
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</x-guest-layout>
