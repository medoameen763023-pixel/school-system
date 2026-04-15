@extends('layouts.app')

@section('title', __('Children Transport'))

@section('content')
<!--
    واجهة النقل المدرسي للأطفال (Children Transport)
    تُوفّر لولي الأمر إمكانية متابعة تفاصيل اشتراك النقل المدرسي لأبنائه.
    التصميم مطابق لنمط صفحة الرسائل (messages container style).
-->
<div class="admin-page">
    <div class="transport-container">
        {{-- شريط العنوان --}}
        <div class="tp-header-bar">
            <div class="tp-header-right">
                <div class="tp-header-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div>
                    <h4 class="tp-header-title">{{ __('النقل المدرسي للأبناء') }}</h4>
                    <p class="tp-header-sub">
                        @if(count($subscriptions) > 0)
                            <span class="tp-active-badge"><i class="fas fa-check-circle"></i></span>
                            {{ count($subscriptions) }} {{ __('اشتراك نشط') }}
                        @else
                            {{ __('لا توجد اشتراكات حالياً') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if(count($subscriptions) > 0)
            {{-- قائمة الاشتراكات --}}
            <div class="tp-list-wrap">
                @foreach($subscriptions as $subscription)
                <div class="tp-child-section {{ !$loop->last ? 'has-border' : '' }}">
                    {{-- ترويسة الطفل --}}
                    <div class="tp-child-header">
                        <div class="tp-item-avatar" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                            {{ mb_substr($subscription->student->name_ar ?? '?', 0, 1) }}
                        </div>
                        <div class="tp-item-body">
                            <div class="tp-child-name">{{ $subscription->student->name_ar }}</div>
                            <div class="tp-child-class">{{ __('الفصل:') }} {{ $subscription->student->schoolClass->name ?? '--' }}</div>
                        </div>
                        <div class="tp-child-badges">
                            <span class="tp-badge tp-badge-success"><span class="tp-pulse"></span> {{ __('نشط') }}</span>
                            <span class="tp-badge tp-badge-primary">{{ $subscription->subscriptionTypeLabel }}</span>
                        </div>
                    </div>

                    {{-- التفاصيل --}}
                    <div class="tp-detail-list">
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-route"></i> {{ __('خط السير') }}</span>
                            <span class="tp-detail-val">{{ $subscription->route->name ?? '--' }}</span>
                        </div>
                        @if($subscription->route && $subscription->route->description)
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-map-marker-alt"></i> {{ __('المحطات') }}</span>
                            <span class="tp-detail-val">{{ $subscription->route->description }}</span>
                        </div>
                        @endif
                        @if($subscription->vehicle)
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-bus-alt"></i> {{ __('رقم اللوحة') }}</span>
                            <span class="tp-detail-val"><span class="tp-plate">{{ $subscription->vehicle->plate_number }}</span></span>
                        </div>
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-id-badge"></i> {{ __('اسم السائق') }}</span>
                            <span class="tp-detail-val">{{ $subscription->vehicle->driver_name }}</span>
                        </div>
                        @if($subscription->vehicle->driver_phone)
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-phone-alt"></i> {{ __('التواصل') }}</span>
                            <span class="tp-detail-val">
                                <a href="tel:{{ $subscription->vehicle->driver_phone }}" class="tp-call-btn" dir="ltr">
                                    <i class="fas fa-phone-alt"></i> {{ $subscription->vehicle->driver_phone }}
                                </a>
                            </span>
                        </div>
                        @endif
                        @else
                        <div class="tp-detail-row">
                            <span class="tp-detail-key"><i class="fas fa-bus-alt"></i> {{ __('الحافلة') }}</span>
                            <span class="tp-detail-val" style="color: #f59e0b;"><i class="fas fa-clock"></i> {{ __('لم يتم التعيين بعد') }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
        {{-- حالة فارغة --}}
        <div class="tp-empty-state">
            <div class="tp-empty-icon"><i class="fas fa-bus"></i></div>
            <h5>{{ __('لا توجد اشتراكات نشطة') }}</h5>
            <p>{{ __('لا يوجد أي من أبنائك مشتركاً حالياً في خدمة النقل المدرسي. للاشتراك، يرجى التواصل مع إدارة المدرسة.') }}</p>
        </div>
        @endif
    </div>
</div>

<style>
/* ═══ TRANSPORT CONTAINER ═══ */
.transport-container {
    background: var(--dp-card-bg, #fff);
    border-radius: 16px;
    border: 1px solid var(--dp-border, #e2e8f0);
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
}

/* ═══ HEADER BAR ═══ */
.tp-header-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--dp-border, #e2e8f0);
    flex-wrap: wrap;
    gap: 12px;
}
.tp-header-right {
    display: flex;
    align-items: center;
    gap: 14px;
}
.tp-header-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(139,92,246,0.08));
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: #6366f1;
}
.tp-header-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: var(--dp-text, #1e293b);
}
.tp-header-sub {
    margin: 2px 0 0;
    font-size: 0.82rem;
    color: var(--dp-text-secondary, #64748b);
    display: flex;
    align-items: center;
    gap: 6px;
}
.tp-active-badge { color: #10b981; font-size: 0.8rem; }

/* ═══ CHILD SECTIONS ═══ */
.tp-list-wrap { min-height: 200px; }
.tp-child-section { padding: 20px 24px; }
.tp-child-section.has-border { border-bottom: 1px solid var(--dp-border, #e2e8f0); }

.tp-child-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
}
.tp-item-avatar {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 800; font-size: 1.05rem;
    flex-shrink: 0;
}
.tp-item-body { flex: 1; min-width: 0; }
.tp-child-name {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--dp-text, #1e293b);
}
.tp-child-class {
    font-size: 0.8rem;
    color: var(--dp-text-muted, #94a3b8);
    font-weight: 500;
}
.tp-child-badges {
    display: flex;
    gap: 8px;
    flex-shrink: 0;
}

/* ═══ BADGES ═══ */
.tp-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 700;
}
.tp-badge-success {
    background: rgba(16,185,129,0.1);
    color: #059669;
}
.tp-badge-primary {
    background: rgba(99,102,241,0.1);
    color: #6366f1;
}
.tp-pulse {
    width: 7px; height: 7px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    animation: tp-pulse-anim 2s infinite;
}
@keyframes tp-pulse-anim {
    0%, 100% { box-shadow: 0 0 0 2px rgba(16,185,129,0.3); }
    50% { box-shadow: 0 0 0 5px rgba(16,185,129,0.05); }
}

/* ═══ DETAIL LIST ═══ */
.tp-detail-list {
    border: 1px solid var(--dp-border, #f1f5f9);
    border-radius: 12px;
    overflow: hidden;
}
.tp-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 18px;
    border-bottom: 1px solid var(--dp-border, #f1f5f9);
    transition: background 0.2s;
}
.tp-detail-row:last-child { border-bottom: none; }
.tp-detail-row:hover { background: var(--dp-surface, rgba(248,250,252,0.8)); }
.tp-detail-key {
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--dp-text-secondary, #64748b);
    display: flex;
    align-items: center;
    gap: 8px;
}
.tp-detail-key i {
    color: #6366f1;
    width: 16px;
    text-align: center;
    font-size: 0.8rem;
}
.tp-detail-val {
    font-size: 0.9rem;
    font-weight: 700;
    color: var(--dp-text, #1e293b);
}

/* ═══ PLATE NUMBER ═══ */
.tp-plate {
    display: inline-block;
    background: #fbbf24;
    color: #1e293b;
    padding: 3px 14px;
    border-radius: 4px;
    font-weight: 900;
    font-size: 0.9rem;
    letter-spacing: 2px;
    font-family: 'Courier New', monospace;
    border: 1.5px solid #f59e0b;
    direction: ltr;
}

/* ═══ CALL BUTTON ═══ */
.tp-call-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 14px;
    border-radius: 8px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff !important;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(16,185,129,0.25);
}
.tp-call-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(16,185,129,0.35);
}

/* ═══ EMPTY STATE ═══ */
.tp-empty-state {
    text-align: center;
    padding: 60px 20px;
}
.tp-empty-icon {
    width: 72px; height: 72px;
    border-radius: 20px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.04));
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 18px;
    font-size: 1.8rem;
    color: #6366f1;
}
.tp-empty-state h5 {
    margin: 0 0 6px;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--dp-text, #334155);
}
.tp-empty-state p {
    margin: 0;
    font-size: 0.88rem;
    color: var(--dp-text-muted, #94a3b8);
}

/* ═══ DARK MODE ═══ */
body.dark-mode .transport-container { background: var(--dp-card-bg, #1e293b); border-color: var(--dp-border, #334155); }

/* ═══ RESPONSIVE ═══ */
@media (max-width: 640px) {
    .tp-header-bar { padding: 16px; }
    .tp-child-section { padding: 16px; }
    .tp-child-header { flex-wrap: wrap; }
    .tp-child-badges { width: 100%; }
    .tp-detail-row { flex-direction: column; align-items: flex-start; gap: 4px; }
}
</style>
@endsection
