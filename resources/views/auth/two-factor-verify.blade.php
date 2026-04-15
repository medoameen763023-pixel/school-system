{{--
    صفحة التحقق بالمصادقة الثنائية (2FA Verify)
    تظهر بعد تسجيل الدخول الناجح عندما يكون 2FA مُفعّلاً.
    تطلب من المستخدم إدخال الكود المكون من 6 أرقام من تطبيق المصادقة.
    تتضمن خيار استخدام كود استرداد احتياطي.
--}}
<x-guest-layout>
    @section('auth-title', __('Two-Factor Verification'))
    @section('auth-subtitle', __('Enter the code from your authenticator app'))

    <div class="tfa-verify-container">
        {{-- أيقونة القفل --}}
        <div class="tfa-icon-wrapper">
            <div class="tfa-icon">
                <i class="fas fa-shield-alt"></i>
            </div>
        </div>

        {{-- نموذج إدخال الكود --}}
        <div id="codeForm" class="tfa-form-section">
            <form method="POST" action="{{ route('two-factor.verify.submit') }}">
                @csrf

                <div class="tfa-code-input-group">
                    <label class="tfa-label" for="code">
                        <i class="fas fa-key" style="margin-inline-end: 6px; opacity: 0.5;"></i>
                        {{ __('Verification Code') }}
                    </label>
                    <input type="text" name="code" id="code"
                           class="tfa-code-input @error('code') tfa-input-error @enderror"
                           maxlength="6" inputmode="numeric" pattern="[0-9]*"
                           placeholder="000000" autocomplete="one-time-code" autofocus required />
                </div>
                @error('code')
                    <div class="tfa-error">{{ $message }}</div>
                @enderror

                <button type="submit" class="tfa-btn tfa-btn-primary">
                    <i class="fas fa-check-circle"></i>
                    {{ __('Verify') }}
                </button>
            </form>

            {{-- رابط التبديل لاستخدام كود الاسترداد --}}
            <div class="tfa-switch">
                <button type="button" class="tfa-switch-btn" onclick="toggleRecoveryForm()">
                    <i class="fas fa-life-ring"></i>
                    {{ __('Use a recovery code') }}
                </button>
            </div>
        </div>

        {{-- نموذج كود الاسترداد (مخفي افتراضياً) --}}
        <div id="recoveryForm" class="tfa-form-section" style="display: none;">
            <form method="POST" action="{{ route('two-factor.verify.recovery') }}">
                @csrf

                <div class="tfa-code-input-group">
                    <label class="tfa-label" for="recovery_code">
                        <i class="fas fa-life-ring" style="margin-inline-end: 6px; opacity: 0.5;"></i>
                        {{ __('Recovery Code') }}
                    </label>
                    <input type="text" name="recovery_code" id="recovery_code"
                           class="tfa-recovery-input @error('recovery_code') tfa-input-error @enderror"
                           placeholder="XXXXX-XXXXX" autocomplete="off" />
                </div>
                @error('recovery_code')
                    <div class="tfa-error">{{ $message }}</div>
                @enderror

                <button type="submit" class="tfa-btn tfa-btn-primary">
                    <i class="fas fa-unlock"></i>
                    {{ __('Verify with Recovery Code') }}
                </button>
            </form>

            {{-- رابط العودة لإدخال الكود العادي --}}
            <div class="tfa-switch">
                <button type="button" class="tfa-switch-btn" onclick="toggleRecoveryForm()">
                    <i class="fas fa-mobile-alt"></i>
                    {{ __('Use authenticator app code') }}
                </button>
            </div>
        </div>

        {{-- زر تسجيل الخروج --}}
        <div class="tfa-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="tfa-logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    {{ __('Log out') }}
                </button>
            </form>
        </div>
    </div>

    <style>
        /* ═══ حاوية التحقق ═══ */
        .tfa-verify-container { display: flex; flex-direction: column; align-items: center; }
        .tfa-form-section { width: 100%; }

        /* ═══ أيقونة القفل ═══ */
        .tfa-icon-wrapper { margin-bottom: 20px; }
        .tfa-icon { width: 64px; height: 64px; border-radius: 50%; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); display: flex; align-items: center; justify-content: center; box-shadow: 0 8px 25px rgba(99, 102, 241, 0.3); }
        .tfa-icon i { font-size: 1.6rem; color: #fff; }

        /* ═══ حقل الكود ═══ */
        .tfa-label { display: block; font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 8px; }
        .tfa-code-input-group { margin-bottom: 12px; }
        .tfa-code-input { width: 100%; height: 58px; border: 2px solid #e2e8f0; border-radius: 14px; background: #f8fafc; font-size: 1.8rem; font-weight: 700; color: #1e293b; text-align: center; letter-spacing: 12px; transition: all 0.3s; outline: none; font-family: 'Courier New', monospace; box-sizing: border-box; }
        .tfa-code-input:focus { border-color: var(--auth-primary, #6366f1); background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08); }
        .tfa-recovery-input { width: 100%; height: 58px; border: 2px solid #e2e8f0; border-radius: 14px; background: #f8fafc; font-size: 1.2rem; font-weight: 700; color: #1e293b; text-align: center; letter-spacing: 4px; transition: all 0.3s; outline: none; font-family: 'Courier New', monospace; box-sizing: border-box; }
        .tfa-recovery-input:focus { border-color: var(--auth-primary, #6366f1); background: #fff; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08); }
        .tfa-input-error { border-color: #ef4444 !important; }
        .tfa-error { color: #ef4444; font-size: 0.82rem; margin-top: 4px; margin-bottom: 8px; }

        /* ═══ أزرار ═══ */
        .tfa-btn { width: 100%; padding: 14px 24px; border: none; border-radius: 14px; font-size: 1rem; font-weight: 700; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s; font-family: inherit; margin-top: 8px; }
        .tfa-btn-primary { background: linear-gradient(135deg, var(--auth-primary, #6366f1) 0%, #4f46e5 100%); color: #fff; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); }
        .tfa-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4); }

        /* ═══ تبديل النماذج ═══ */
        .tfa-switch { text-align: center; margin-top: 16px; }
        .tfa-switch-btn { background: none; border: none; color: var(--auth-primary, #6366f1); font-size: 0.88rem; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s; font-family: inherit; }
        .tfa-switch-btn:hover { color: #4f46e5; text-decoration: underline; }

        /* ═══ تسجيل الخروج ═══ */
        .tfa-logout { margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0; width: 100%; text-align: center; }
        .tfa-logout-btn { background: none; border: none; color: #94a3b8; font-size: 0.85rem; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: color 0.2s; font-family: inherit; }
        .tfa-logout-btn:hover { color: #ef4444; }
    </style>

    <script>
        // التبديل بين نموذج الكود العادي ونموذج كود الاسترداد
        function toggleRecoveryForm() {
            var codeForm = document.getElementById('codeForm');
            var recoveryForm = document.getElementById('recoveryForm');
            if (codeForm.style.display === 'none') {
                codeForm.style.display = 'block';
                recoveryForm.style.display = 'none';
                document.getElementById('code').focus();
            } else {
                codeForm.style.display = 'none';
                recoveryForm.style.display = 'block';
                document.getElementById('recovery_code').focus();
            }
        }

        // تقييد حقل الكود للأرقام فقط
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    </script>
</x-guest-layout>
