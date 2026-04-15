@extends('layouts.app')

@section('header')
    <i class="fas fa-pen"></i> {{ __('Compose Message') }}
@endsection

@section('content')
<!--
    واجهة إنشاء رسالة جديدة (Compose Message)
    نموذج يتيح للإدارة إرسال رسالة نصية لأي مستخدم في النظام
    (إداري آخر، معلم، طالب، أو ولي أمر)، عبر اختيار المستلم وكتابة عنوان وموضوع الرسالة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-pen" style="margin-inline-end: 8px;"></i> {{ __('Compose Message') }}</span>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('messages.store') }}" method="POST">
                @csrf

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="font-weight: 600; margin-bottom: 8px; display: block;">{{ __('Recipient') }}</label>
                    <select name="receiver_id" class="form-control select2" required>
                        <option value="">{{ __('Select Receiver') }}</option>

                        @if($admins->count() > 0)
                            <optgroup label="{{ __('Admins') }}">
                                @foreach($admins as $user)
                                    <option value="{{ $user->id }}">{{ $user->{'full_name_'.app()->getLocale()} ?? $user->name }}</option>
                                @endforeach
                            </optgroup>
                        @endif

                        @if($teachers->count() > 0)
                            <optgroup label="{{ __('Teachers') }}">
                                @foreach($teachers as $user)
                                    <option value="{{ $user->id }}">{{ $user->{'full_name_'.app()->getLocale()} ?? $user->full_name_en }} ({{ $user->username }})</option>
                                @endforeach
                            </optgroup>
                        @endif

                        @if($students->count() > 0)
                            <optgroup label="{{ __('Students') }}">
                                @foreach($students as $user)
                                    <option value="{{ $user->id }}">{{ $user->{'full_name_'.app()->getLocale()} ?? $user->full_name_en }} ({{ $user->username }})</option>
                                @endforeach
                            </optgroup>
                        @endif

                         @if($parents->count() > 0)
                            <optgroup label="{{ __('Parents') }}">
                                @foreach($parents as $user)
                                    <option value="{{ $user->id }}">{{ $user->{'full_name_'.app()->getLocale()} ?? $user->full_name_en }} ({{ $user->username }})</option>
                                @endforeach
                            </optgroup>
                        @endif
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="font-weight: 600; margin-bottom: 8px; display: block;">{{ __('Subject') }}</label>
                    <input type="text" name="subject" class="form-control" required placeholder="{{ __('Subject') }}...">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label class="form-label" style="font-weight: 600; margin-bottom: 8px; display: block;">{{ __('Message') }}</label>
                    <textarea name="message" class="form-control" rows="10" required placeholder="{{ __('Message') }}..." style="resize: vertical;"></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> {{ __('Send') }}</button>
                    <a href="{{ route('messages.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
