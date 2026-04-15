@extends('layouts.app')

@section('header')
    <i class="fas fa-envelope-open"></i> {{ __('Read Message') }}
@endsection

@section('content')
<!--
    واجهة قراءة الرسالة (Read Message)
    تعرض للأدمن تفاصيل الرسالة المحددة (سواء واردة أو مرسلة)،
    بما في ذلك اسم المرسل والمستلم، وقت الإرسال، ومحتوى الرسالة بالكامل،
    مع خيارات للعودة إلى صندوق البريد أو حذف الرسالة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-envelope-open" style="margin-inline-end: 8px;"></i> {{ $message->subject }}</span>
            <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            {{-- Message Meta --}}
            <div style="display: flex; align-items: center; gap: 14px; padding: 16px 20px; background: var(--dp-surface-hover, #f8fafc); border-radius: 12px; margin-bottom: 20px;">
                <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #6366f1, #8b5cf6); display: flex; align-items: center; justify-content: center; color: #fff; font-weight: 700; font-size: 1.2rem; flex-shrink: 0;">
                    {{ mb_substr($message->sender->name, 0, 1) }}
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 700; color: var(--dp-text, #1e293b); font-size: 0.95rem;">
                        <span style="color: var(--dp-text-muted, #94a3b8); font-weight: 500;">{{ __('From') }}:</span> {{ $message->sender->name }}
                    </div>
                    <div style="font-size: 0.88rem; color: var(--dp-text-secondary, #64748b); margin-top: 2px;">
                        <span style="color: var(--dp-text-muted, #94a3b8); font-weight: 500;">{{ __('To') }}:</span> {{ $message->receiver->name }}
                    </div>
                </div>
                <div style="font-size: 0.82rem; color: var(--dp-text-muted, #94a3b8); display: flex; align-items: center; gap: 6px;">
                    <i class="far fa-clock"></i> {{ $message->created_at->format('Y-m-d h:i A') }}
                </div>
            </div>

            {{-- Message Body --}}
            <div style="padding: 20px; line-height: 1.9; font-size: 0.95rem; color: var(--dp-text, #334155); min-height: 150px;">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>
        <div class="card-footer" style="display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-top: 1px solid var(--dp-border, #e2e8f0);">
            <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
            <form action="{{ route('messages.destroy', $message->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ __('Delete this message?') }}')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
            </form>
        </div>
    </div>
</div>
@endsection
