@extends('layouts.app')

@section('header')
    <i class="fas fa-envelope"></i> {{ __('Messages') }}
@endsection

@section('content')
<!--
    واجهة صندوق الرسائل (Messages Inbox & Sent)
    تعتبر نظام المراسلة الداخلي للمدرسة، تعرض للإدارة الرسائل الواردة والمرسلة 
    في تبويبات منفصلة، مع مؤشرات للرسائل غير المقروءة، وتتيح للمستخدم الانتقال لقراءة 
    رسالة معينة أو إنشاء رسالة جديدة للطلاب، المعلمين، أو أولياء الأمور.
-->
<div class="admin-page">
    <div class="messages-container">
        {{-- Header Bar --}}
        <div class="msg-header-bar">
            <div class="msg-header-right">
                <div class="msg-header-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h4 class="msg-header-title">{{ __('الرسائل') }}</h4>
                    <p class="msg-header-sub">
                        @php $unreadCount = $receivedMessages->where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                            <span class="msg-unread-badge">{{ $unreadCount }}</span> {{ __('رسالة غير مقروءة') }}
                        @else
                            {{ __('لا توجد رسائل جديدة') }}
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('messages.create') }}" class="msg-compose-btn">
                <i class="fas fa-plus"></i> {{ __('إنشاء رسالة') }}
            </a>
        </div>

        {{-- Tabs --}}
        <div class="msg-tabs-bar">
            <button class="msg-tab active" data-tab="inbox" onclick="switchTab('inbox')">
                <i class="fas fa-inbox"></i>
                {{ __('صندوق الوارد') }}
                @if($unreadCount > 0)
                    <span class="tab-badge">{{ $unreadCount }}</span>
                @endif
            </button>
            <button class="msg-tab" data-tab="sent" onclick="switchTab('sent')">
                <i class="fas fa-paper-plane"></i>
                {{ __('المرسلة') }}
            </button>
        </div>

        {{-- Messages List --}}
        <div class="msg-list-wrap">
            {{-- Inbox Tab --}}
            <div class="msg-tab-content active" id="tab-inbox">
                @forelse($receivedMessages as $message)
                    <a href="{{ route('messages.show', $message->id) }}" class="msg-item {{ !$message->is_read ? 'unread' : '' }}">
                        @if(!$message->is_read)
                            <div class="msg-unread-dot"></div>
                        @endif
                        <div class="msg-item-avatar" style="background: {{ !$message->is_read ? 'linear-gradient(135deg, #6366f1, #8b5cf6)' : 'linear-gradient(135deg, #94a3b8, #64748b)' }};">
                            {{ mb_substr($message->sender->name ?? '?', 0, 1) }}
                        </div>
                        <div class="msg-item-body">
                            <div class="msg-item-top">
                                <span class="msg-item-sender">{{ $message->sender->name ?? __('غير معروف') }}</span>
                                <span class="msg-item-time"><i class="far fa-clock"></i> {{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="msg-item-subject">{{ $message->subject }}</div>
                            @if($message->message)
                                <div class="msg-item-preview">{{ Str::limit(strip_tags($message->message), 80) }}</div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="msg-empty">
                        <div class="msg-empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <h5>{{ __('صندوق الوارد فارغ') }}</h5>
                        <p>{{ __('لا توجد رسائل واردة حالياً') }}</p>
                    </div>
                @endforelse
                @if($receivedMessages->hasPages())
                    <div class="msg-pagination">{{ $receivedMessages->appends(['sent_page' => request('sent_page')])->links() }}</div>
                @endif
            </div>

            {{-- Sent Tab --}}
            <div class="msg-tab-content" id="tab-sent">
                @forelse($sentMessages as $message)
                    <a href="{{ route('messages.show', $message->id) }}" class="msg-item">
                        <div class="msg-item-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-paper-plane" style="font-size: 0.75rem;"></i>
                        </div>
                        <div class="msg-item-body">
                            <div class="msg-item-top">
                                <span class="msg-item-sender">
                                    <span style="color: #94a3b8; font-weight: 500;">{{ __('إلى:') }}</span>
                                    {{ $message->receiver->name ?? __('غير معروف') }}
                                </span>
                                <span class="msg-item-time"><i class="far fa-clock"></i> {{ $message->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="msg-item-subject">{{ $message->subject }}</div>
                            @if($message->message)
                                <div class="msg-item-preview">{{ Str::limit(strip_tags($message->message), 80) }}</div>
                            @endif
                        </div>
                    </a>
                @empty
                    <div class="msg-empty">
                        <div class="msg-empty-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.04));">
                            <i class="fas fa-paper-plane" style="color: #10b981;"></i>
                        </div>
                        <h5>{{ __('لا توجد رسائل مرسلة') }}</h5>
                        <p>{{ __('لم تقم بإرسال أي رسالة بعد') }}</p>
                    </div>
                @endforelse
                @if($sentMessages->hasPages())
                    <div class="msg-pagination">{{ $sentMessages->appends(['inbox_page' => request('inbox_page')])->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
/* ═══ MESSAGES CONTAINER ═══ */
.messages-container {
    background: var(--dp-card-bg, #fff);
    border-radius: 16px;
    border: 1px solid var(--dp-border, #e2e8f0);
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}

/* ═══ HEADER BAR ═══ */
.msg-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--dp-border, #e2e8f0);
    flex-wrap: wrap;
    gap: 12px;
}
.msg-header-right {
    display: flex;
    align-items: center;
    gap: 14px;
}
.msg-header-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(139,92,246,0.08));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: #6366f1;
}
.msg-header-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--dp-text, #1e293b);
}
.msg-header-sub {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: var(--dp-text-secondary, #64748b);
    display: flex;
    align-items: center;
    gap: 6px;
}
.msg-unread-badge {
    background: linear-gradient(135deg, #ef4444, #f87171);
    color: #fff;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 1px 7px;
    border-radius: 8px;
    min-width: 18px;
    text-align: center;
}

/* Compose button */
.msg-compose-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 22px;
    border-radius: 12px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    font-size: 0.88rem;
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 2px 12px rgba(99,102,241,0.25);
    border: none;
    cursor: pointer;
}
.msg-compose-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(99,102,241,0.35);
    color: #fff;
    text-decoration: none;
}

/* ═══ TABS BAR ═══ */
.msg-tabs-bar {
    display: flex;
    padding: 0 24px;
    border-bottom: 1px solid var(--dp-border, #e2e8f0);
    background: var(--dp-surface, rgba(248,250,252,0.5));
    gap: 0;
}
.msg-tab {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 20px;
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--dp-text-secondary, #64748b);
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    cursor: pointer;
    transition: all 0.25s;
    position: relative;
    font-family: inherit;
}
.msg-tab:hover {
    color: var(--dp-primary, #6366f1);
    background: rgba(99,102,241,0.04);
}
.msg-tab.active {
    color: var(--dp-primary, #6366f1);
    border-bottom-color: var(--dp-primary, #6366f1);
    font-weight: 700;
}
.msg-tab i { font-size: 0.85rem; }
.tab-badge {
    background: linear-gradient(135deg, #ef4444, #f87171);
    color: #fff;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 8px;
    min-width: 16px;
    text-align: center;
    line-height: 1.4;
}

/* ═══ MESSAGE LIST ═══ */
.msg-list-wrap {
    min-height: 300px;
}
.msg-tab-content {
    display: none;
}
.msg-tab-content.active {
    display: block;
}

/* Message Item */
.msg-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--dp-border, #f1f5f9);
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    color: inherit;
    position: relative;
}
.msg-item:hover {
    background: var(--dp-surface-hover, rgba(99,102,241,0.02));
    text-decoration: none;
    color: inherit;
}
.msg-item:last-child { border-bottom: none; }

/* Unread state */
.msg-item.unread {
    background: rgba(99,102,241,0.03);
}
.msg-item.unread .msg-item-sender {
    font-weight: 800;
    color: var(--dp-text, #1e293b);
}
.msg-item.unread .msg-item-subject {
    font-weight: 700;
    color: var(--dp-text, #334155);
}

.msg-unread-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #6366f1;
    flex-shrink: 0;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
}

/* Avatar */
.msg-item-avatar {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 800; font-size: 1.05rem;
    flex-shrink: 0;
    text-transform: uppercase;
}

/* Body */
.msg-item-body {
    flex: 1;
    min-width: 0;
}
.msg-item-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 3px;
    gap: 10px;
}
.msg-item-sender {
    font-size: 0.92rem;
    font-weight: 600;
    color: var(--dp-text, #334155);
}
.msg-item-time {
    font-size: 0.76rem;
    color: var(--dp-text-muted, #94a3b8);
    white-space: nowrap;
    display: flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}
.msg-item-subject {
    font-size: 0.88rem;
    font-weight: 600;
    color: var(--dp-text, #475569);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}
.msg-item-preview {
    font-size: 0.82rem;
    color: var(--dp-text-muted, #94a3b8);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.5;
}

/* ═══ EMPTY STATE ═══ */
.msg-empty {
    text-align: center;
    padding: 60px 20px;
}
.msg-empty-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.04));
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    font-size: 1.8rem;
    color: #6366f1;
}
.msg-empty h5 {
    margin: 0 0 6px;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--dp-text, #334155);
}
.msg-empty p {
    margin: 0;
    font-size: 0.88rem;
    color: var(--dp-text-muted, #94a3b8);
}

/* Pagination */
.msg-pagination {
    padding: 14px 24px;
    border-top: 1px solid var(--dp-border, #f1f5f9);
}

/* ═══ RESPONSIVE ═══ */
@media (max-width: 640px) {
    .msg-header-bar { padding: 16px; }
    .msg-item { padding: 12px 16px; }
    .msg-tabs-bar { padding: 0 16px; }
    .msg-item-preview { display: none; }
    .msg-compose-btn span { display: none; }
}
</style>

<script>
function switchTab(tabName) {
    // Toggle tab buttons
    document.querySelectorAll('.msg-tab').forEach(btn => {
        btn.classList.toggle('active', btn.dataset.tab === tabName);
    });
    // Toggle tab content
    document.querySelectorAll('.msg-tab-content').forEach(content => {
        content.classList.toggle('active', content.id === 'tab-' + tabName);
    });
}
</script>
@endsection
