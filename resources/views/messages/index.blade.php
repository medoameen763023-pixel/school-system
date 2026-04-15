{{-- صفحة قائمة الرسائل (صندوق الوارد والمرسل) --}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-envelope"></i> {{ __('Messages') }}
    @if(isset($unreadCount) && $unreadCount > 0)
        <span style="background: #ef4444; color: white; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; margin-inline-start: 8px;">{{ $unreadCount }}</span>
    @endif
@endsection

@section('content')
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('messages.index', ['tab' => 'inbox']) }}" class="btn btn-sm {{ $tab === 'inbox' ? 'btn-primary' : 'btn-outline-primary' }}" style="border-radius: 20px; padding: 6px 18px;">
                <i class="fas fa-inbox"></i> {{ __('Inbox') }}
                @if(isset($unreadCount) && $unreadCount > 0 && $tab !== 'inbox')
                    <span style="background: #ef4444; color: white; padding: 1px 7px; border-radius: 10px; font-size: 0.7rem; margin-inline-start: 4px;">{{ $unreadCount }}</span>
                @endif
            </a>
            <a href="{{ route('messages.index', ['tab' => 'sent']) }}" class="btn btn-sm {{ $tab === 'sent' ? 'btn-primary' : 'btn-outline-primary' }}" style="border-radius: 20px; padding: 6px 18px;">
                <i class="fas fa-paper-plane"></i> {{ __('Sent') }}
            </a>
        </div>
        <a href="{{ route('messages.create') }}" class="btn btn-success btn-sm" style="border-radius: 20px; padding: 6px 18px;">
            <i class="fas fa-plus"></i> {{ __('Compose') }}
        </a>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($messages->count())
            <div class="message-list">
                @foreach($messages as $msg)
                <div onclick="window.location.href='{{ route('messages.show', $msg) }}'" class="message-item" style="display: flex; align-items: center; padding: 15px 20px; border-bottom: 1px solid #f1f5f9; cursor: pointer; transition: background 0.2s; {{ $tab === 'inbox' && !$msg->is_read ? 'background: #eff6ff; font-weight: 600;' : '' }}">
                    {{-- الصورة الرمزية --}}
                    <div style="width: 42px; height: 42px; border-radius: 50%; background: {{ $tab === 'inbox' && !$msg->is_read ? '#6366f1' : '#94a3b8' }}; color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; flex-shrink: 0;">
                        {{ strtoupper(mb_substr(($tab === 'inbox' ? ($msg->sender->name ?? '?') : ($msg->receiver->name ?? '?')), 0, 1)) }}
                    </div>
                    {{-- المحتوى --}}
                    <div style="flex: 1; margin-inline-start: 12px; min-width: 0;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 0.95rem;">{{ $tab === 'inbox' ? ($msg->sender->name ?? '-') : ($msg->receiver->name ?? '-') }}</span>
                            <span style="font-size: 0.75rem; color: #94a3b8; white-space: nowrap; margin-inline-start: 10px;">{{ $msg->created_at->diffForHumans() }}</span>
                        </div>
                        <div style="font-size: 0.9rem; color: #475569; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $msg->subject }}
                        </div>
                        <div style="font-size: 0.8rem; color: #94a3b8; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ Str::limit($msg->message, 80) }}
                        </div>
                    </div>
                    {{-- الشارات --}}
                    <div style="margin-inline-start: 10px; display: flex; flex-direction: column; align-items: flex-end; gap: 4px; flex-shrink: 0;">
                        @if($tab === 'inbox' && !$msg->is_read)
                            <span style="width: 10px; height: 10px; background: #6366f1; border-radius: 50%; display: inline-block;"></span>
                        @endif
                        @if($msg->replies_count > 0)
                            <span style="background: #e0e7ff; color: #4338ca; padding: 2px 8px; border-radius: 10px; font-size: 0.7rem;">
                                <i class="fas fa-reply"></i> {{ $msg->replies_count }}
                            </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            <div style="padding: 15px;">
                {{ $messages->appends(['tab' => $tab])->links() }}
            </div>
        @else
            <div style="text-align: center; padding: 50px 0; color: #94a3b8;">
                <i class="fas fa-envelope-open" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p style="font-size: 1.1rem;">{{ $tab === 'inbox' ? __('No messages received') : __('No messages sent') }}</p>
                <a href="{{ route('messages.create') }}" class="btn btn-primary" style="margin-top: 10px; border-radius: 20px;">
                    <i class="fas fa-plus"></i> {{ __('Compose New Message') }}
                </a>
            </div>
        @endif
    </div>
</div>

<style>
    .message-item:hover { background: #f8fafc !important; }
</style>
@endsection
