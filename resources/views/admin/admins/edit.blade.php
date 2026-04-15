@extends('layouts.app')
@section('header')
    <i class="fas fa-user-edit"></i> {{ __('Edit Admin') }}: {{ $admin->name }}
@endsection

@section('content')
<!--
    واجهة تعديل بيانات المشرف (Edit Admin)
    تسمح للمدير العام بتعديل معلومات المشرف الفرعي المحدد (الاسم، البريد)
    بالإضافة لخيار إعادة تعيين كلمة المرور الخاصة به.
-->
<div class="card" style="max-width: 600px;">
    <div class="card-header">{{ __('Edit Admin Account') }}</div>
    <div class="card-body">
        <form action="{{ route('admin.admins.update', $admin) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $admin->name) }}" required>
                @error('name') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $admin->email) }}" required>
                @error('email') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $admin->phone) }}">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('New Password') }} <small style="color: #94a3b8;">({{ __('leave blank to keep current') }})</small></label>
                <input type="password" name="password" class="form-control" minlength="6">
                @error('password') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Confirm Password') }}</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Update') }}</button>
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
