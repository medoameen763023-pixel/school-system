{{-- صفحة عرض تفاصيل الرسالة والمحادثة (الردود) --}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-envelope-open"></i> {{ $message->subject }}
@endsection

@section('content')
<div style="margin-bottom: 15px;">
    <a href="{{ route('messages.index') }}" class="btn btn-secondary btn-sm" style="border-radius: 20px;">
        <i class="fas fa-arrow-right"></i> {{ __('Back to Messages') }}
    </a>
</div>

{{-- ترويسة الرسالة --}}
<div class="card" style="margin-bottom: 0; border-bottom: none; border-radius: 12px 12px 0 0;">
    <div class="card-body" style="padding: 20px;">
        <h3 style="margin: 0 0 10px 0; color: #1e293b;">{{ $message->subject }}</h3>
        <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; color: #64748b; font-size: 0.9rem;">
            <div>
                <strong>{{ __('From') }}:</strong> {{ $message->sender->name ?? '-' }}
                <span style="background: #e0e7ff; color: #4338ca; padding: 2px 10px; border-radius: 10px; font-size: 0.75rem; margin-inline-start: 5px;">{{ __($message->sender->role ?? '-') }}</span>
                <span style="margin: 0 8px;">→</span>
                <strong>{{ __('To') }}:</strong> {{ $message->receiver->name ?? '-' }}
                <span style="background: #dbeafe; color: #1d4ed8; padding: 2px 10px; border-radius: 10px; font-size: 0.75rem; margin-inline-start: 5px;">{{ __($message->receiver->role ?? '-') }}</span>
            </div>
        </div>
    </div>
</div>

{{-- سلسلة المحادثة --}}
<div class="card" style="border-radius: 0 0 12px 12px; border-top: 1px solid #e2e8f0;">
    <div class="card-body" style="padding: 0;">
        {{-- الرسالة الأصلية --}}
        <div class="conversation-message" style="padding: 20px; border-bottom: 1px solid #f1f5f9; {{ $message->sender_id === auth()->id() ? 'background: #f0fdf4;' : 'background: #fefce8;' }}">
            <div style="display: flex; align-items: flex-start; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 50%; background: {{ $message->sender_id === auth()->id() ? '#22c55e' : '#6366f1' }}; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0;">
                    {{ strtoupper(substr($message->sender->name ?? '?', 0, 1)) }}
                </div>
                <div style="flex: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                        <strong style="color: #1e293b;">{{ $message->sender->name ?? '-' }}</strong>
                        <small style="color: #94a3b8;">
                            <i class="fas fa-clock"></i> {{ $message->created_at->format('Y-m-d H:i') }}
                            ({{ $message->created_at->diffForHumans() }})
                        </small>
                    </div>
                    <div style="line-height: 1.8; color: #374151;">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
            </div>
        </div>

        {{-- الردود --}}
        @if($message->replies && $message->replies->count() > 0)
            <div style="padding: 10px 20px; background: #f8fafc; font-size: 0.85rem; color: #64748b; font-weight: 600;">
                <i class="fas fa-comments"></i> {{ __('Replies') }} ({{ $message->replies->count() }})
            </div>
            @foreach($message->replies as $reply)
            <div class="conversation-message" style="padding: 20px; border-bottom: 1px solid #f1f5f9; {{ $reply->sender_id === auth()->id() ? 'background: #f0fdf4;' : '' }}">
                <div style="display: flex; align-items: flex-start; gap: 12px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: {{ $reply->sender_id === auth()->id() ? '#22c55e' : '#6366f1' }}; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0;">
                        {{ strtoupper(substr($reply->sender->name ?? '?', 0, 1)) }}
                    </div>
                    <div style="flex: 1;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <strong style="color: #1e293b; font-size: 0.9rem;">{{ $reply->sender->name ?? '-' }}</strong>
                            <small style="color: #94a3b8;">{{ $reply->created_at->format('Y-m-d H:i') }} ({{ $reply->created_at->diffForHumans() }})</small>
                        </div>
                        <div style="line-height: 1.8; color: #374151; font-size: 0.95rem;">
                            {!! nl2br(e($reply->message)) !!}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @endif

        {{-- نموذج الرد --}}
        <div style="padding: 20px; background: #f8fafc; border-top: 2px solid #e2e8f0;">
            <h4 style="margin: 0 0 12px 0; color: #475569; font-size: 1rem;">
                <i class="fas fa-reply"></i> {{ __('Write a Reply') }}
            </h4>
            <form action="{{ route('messages.reply', $message) }}" method="POST">
                @csrf
                <div class="form-group" style="margin-bottom: 12px;">
                    <textarea name="message" class="form-control" rows="4" required placeholder="{{ __('Type your reply here...') }}" style="border-radius: 10px; border: 1px solid #e2e8f0; resize: vertical;">{{ old('message') }}</textarea>
                    @error('message')
                        <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
                <div style="display: flex; justify-content: flex-end; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="border-radius: 20px; padding: 8px 24px;">
                        <i class="fas fa-paper-plane"></i> {{ __('Send Reply') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
