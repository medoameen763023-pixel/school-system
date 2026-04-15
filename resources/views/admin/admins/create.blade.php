@extends('layouts.app')
@section('header')
    <i class="fas fa-user-plus"></i> {{ __('Add Sub-Admin') }}
@endsection

@section('content')
<!--
    واجهة إضافة مشرف فرعي جديد (Create Admin)
    تحتوي على نموذج (Form) لإدخال بيانات المشرف الجديد (الاسم، البريد، كلمة المرور).
-->
<div class="card" style="max-width: 600px;">
    <div class="card-header">{{ __('New Sub-Admin Account') }}</div>
    <div class="card-body">
        <form action="{{ route('admin.admins.store') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                @error('phone') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Password') }} *</label>
                <input type="password" name="password" class="form-control" required minlength="6">
                @error('password') <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div> @enderror
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Confirm Password') }} *</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
                <a href="{{ route('admin.admins.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
