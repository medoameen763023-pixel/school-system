{{-- صفحة تعديل الملف الشخصي للمستخدم (تحديث البيانات وكلمة المرور) --}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-user-circle"></i> {{ __('My Profile') }}
@endsection

@section('content')
<div class="row" style="display: flex; flex-wrap: wrap; gap: 20px;">
    {{-- معلومات الملف الشخصي --}}
    <div class="card" style="flex: 1; min-width: 300px;">
        <div class="card-header">
            <i class="fas fa-user-edit"></i> {{ __('Profile Information') }}
        </div>
        <div class="card-body">
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">
                {{ __("Update your account's profile information and email address.") }}
            </p>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('patch')

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="name" style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Name') }}</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
                    @error('name')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="email" style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Email') }}</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                @if($user->phone)
                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Phone') }}</label>
                    <input type="text" class="form-control" value="{{ $user->phone }}" disabled style="background: #f1f5f9;">
                </div>
                @endif

                <div class="form-group" style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Role') }}</label>
                    <input type="text" class="form-control" value="{{ __(ucfirst($user->role)) }}" disabled style="background: #f1f5f9;">
                </div>

                <div style="display: flex; align-items: center; gap: 15px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ __('Save') }}
                    </button>

                    @if (session('status') === 'profile-updated')
                        <span style="color: #27ae60; font-size: 0.9rem;">
                            <i class="fas fa-check-circle"></i> {{ __('Saved.') }}
                        </span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- تحديث كلمة المرور --}}
    <div class="card" style="flex: 1; min-width: 300px;">
        <div class="card-header">
            <i class="fas fa-lock"></i> {{ __('Update Password') }}
        </div>
        <div class="card-body">
            <p style="color: #64748b; font-size: 0.9rem; margin-bottom: 20px;">
                {{ __('Ensure your account is using a long, random password to stay secure.') }}
            </p>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('put')

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="current_password" style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Current Password') }}</label>
                    <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password">
                    @error('current_password', 'updatePassword')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="password" style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('New Password') }}</label>
                    <input type="password" id="password" name="password" class="form-control" autocomplete="new-password">
                    @error('password', 'updatePassword')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom: 15px;">
                    <label for="password_confirmation" style="display: block; margin-bottom: 5px; font-weight: 600;">{{ __('Confirm Password') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
                    @error('password_confirmation', 'updatePassword')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display: flex; align-items: center; gap: 15px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> {{ __('Save') }}
                    </button>

                    @if (session('status') === 'password-updated')
                        <span style="color: #27ae60; font-size: 0.9rem;">
                            <i class="fas fa-check-circle"></i> {{ __('Saved.') }}
                        </span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>

{{-- بطاقة معلومات الحساب --}}
{{-- بطاقة معلومات الحساب --}}
<div class="card" style="margin-top: 20px;">
    <div class="card-header" style="background: #fef3c7; color: #92400e;">
        <i class="fas fa-info-circle"></i> {{ __('Account Information') }}
    </div>
    <div class="card-body">
        <div style="display: flex; flex-wrap: wrap; gap: 30px;">
            <div>
                <span style="color: #64748b; font-size: 0.85rem;">{{ __('Member Since') }}</span>
                <p style="font-weight: 600;">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '—' }}</p>
            </div>
            <div>
                <span style="color: #64748b; font-size: 0.85rem;">{{ __('Last Updated') }}</span>
                <p style="font-weight: 600;">{{ $user->updated_at ? $user->updated_at->format('Y-m-d H:i') : '—' }}</p>
            </div>
            <div>
                <span style="color: #64748b; font-size: 0.85rem;">{{ __('Email Verified') }}</span>
                <p style="font-weight: 600;">
                    @if($user->email_verified_at)
                        <span style="color: #27ae60;"><i class="fas fa-check-circle"></i> {{ __('Verified') }}</span>
                    @else
                        <span style="color: #e74c3c;"><i class="fas fa-times-circle"></i> {{ __('Not Verified') }}</span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════ --}}
{{-- بطاقة إدارة المصادقة الثنائية (2FA Management) --}}
{{-- ═══════════════════════════════════════════════════════════ --}}
@if(in_array($user->role, ['admin', 'teacher']))
<div class="card" style="margin-top: 20px;">
    <div class="card-header" style="background: {{ $user->hasTwoFactorEnabled() ? '#dcfce7' : '#fef3c7' }}; color: {{ $user->hasTwoFactorEnabled() ? '#166534' : '#92400e' }};">
        <i class="fas fa-shield-alt"></i> {{ __('Two-Factor Authentication') }}
    </div>
    <div class="card-body">
        @if($user->hasTwoFactorEnabled())
            {{-- 2FA مُفعّل --}}
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <span style="width: 40px; height: 40px; border-radius: 50%; background: #dcfce7; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-check-circle" style="color: #16a34a; font-size: 1.2rem;"></i>
                </span>
                <div>
                    <p style="font-weight: 700; color: #166534; margin: 0;">{{ __('Two-factor authentication is enabled') }}</p>
                    <p style="font-size: 0.82rem; color: #64748b; margin: 0;">
                        {{ __('Enabled since:') }} {{ $user->two_factor_confirmed_at ? $user->two_factor_confirmed_at->format('Y-m-d H:i') : '—' }}
                    </p>
                </div>
            </div>

            <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                {{-- إعادة توليد أكواد الاسترداد --}}
                <button type="button" class="btn btn-primary" style="font-size: 0.85rem;" onclick="document.getElementById('regenerateModal').style.display='flex'">
                    <i class="fas fa-sync-alt"></i> {{ __('Regenerate Recovery Codes') }}
                </button>

                {{-- إلغاء تفعيل 2FA (غير متاح للمسؤولين) --}}
                @if(!$user->mustUseTwoFactor())
                <button type="button" class="btn" style="font-size: 0.85rem; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;" onclick="document.getElementById('disableModal').style.display='flex'">
                    <i class="fas fa-times-circle"></i> {{ __('Disable 2FA') }}
                </button>
                @else
                <span style="font-size: 0.82rem; color: #92400e; background: #fef3c7; padding: 8px 12px; border-radius: 8px;">
                    <i class="fas fa-lock"></i> {{ __('2FA is mandatory for administrators') }}
                </span>
                @endif
            </div>
        @else
            {{-- 2FA غير مُفعّل --}}
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
                <span style="width: 40px; height: 40px; border-radius: 50%; background: #fef3c7; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b; font-size: 1.2rem;"></i>
                </span>
                <div>
                    <p style="font-weight: 700; color: #92400e; margin: 0;">{{ __('Two-factor authentication is not enabled') }}</p>
                    <p style="font-size: 0.82rem; color: #64748b; margin: 0;">
                        {{ __('Add an extra layer of security to your account by enabling 2FA.') }}
                    </p>
                </div>
            </div>

            <a href="{{ route('two-factor.setup') }}" class="btn btn-primary" style="font-size: 0.85rem;">
                <i class="fas fa-shield-alt"></i> {{ __('Enable Two-Factor Authentication') }}
            </a>
        @endif
    </div>
</div>

{{-- مودال إعادة توليد أكواد الاسترداد --}}
<div id="regenerateModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:24px; max-width:400px; width:90%; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
        <h3 style="margin:0 0 8px; font-size:1.1rem;"><i class="fas fa-sync-alt" style="color: #6366f1;"></i> {{ __('Regenerate Recovery Codes') }}</h3>
        <p style="color:#64748b; font-size:0.85rem; margin-bottom:16px;">{{ __('This will invalidate all existing recovery codes. Enter your password to confirm.') }}</p>
        <form method="POST" action="{{ route('two-factor.regenerate') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <input type="password" name="password" class="form-control" placeholder="{{ __('Current Password') }}" required style="width:100%;" />
            </div>
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#f1f5f9;" onclick="document.getElementById('regenerateModal').style.display='none'">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('Regenerate') }}</button>
            </div>
        </form>
    </div>
</div>

{{-- مودال إلغاء تفعيل 2FA --}}
@if(!$user->mustUseTwoFactor())
<div id="disableModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:16px; padding:24px; max-width:400px; width:90%; box-shadow: 0 25px 50px rgba(0,0,0,0.25);">
        <h3 style="margin:0 0 8px; font-size:1.1rem; color:#dc2626;"><i class="fas fa-exclamation-triangle"></i> {{ __('Disable Two-Factor Authentication') }}</h3>
        <p style="color:#64748b; font-size:0.85rem; margin-bottom:16px;">{{ __('This will reduce the security of your account. Enter your password to confirm.') }}</p>
        <form method="POST" action="{{ route('two-factor.disable') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <input type="password" name="password" class="form-control" placeholder="{{ __('Current Password') }}" required style="width:100%;" />
            </div>
            <div style="display:flex; gap:8px; justify-content:flex-end;">
                <button type="button" class="btn" style="background:#f1f5f9;" onclick="document.getElementById('disableModal').style.display='none'">{{ __('Cancel') }}</button>
                <button type="submit" class="btn" style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca;">{{ __('Disable') }}</button>
            </div>
        </form>
    </div>
</div>
@endif
@endif
@endsection
