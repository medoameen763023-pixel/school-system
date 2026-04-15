@extends('layouts.app')

@section('title', __('My Transport'))

@section('content')
<!--
    واجهة النقل المدرسي للطالب (My Transport)
    تعرض للطالب تفاصيل اشتراكه في خدمة النقل المدرسي مع بيانات خط السير والحافلة والسائق.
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
                    <h4 class="tp-header-title">{{ __('النقل المدرسي') }}</h4>
                    <p class="tp-header-sub">
                        @if($subscription)
                            <span class="tp-active-badge"><i class="fas fa-check-circle"></i></span> {{ __('لديك اشتراك نشط') }}
                        @else
                            {{ __('لا يوجد اشتراك حالياً') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if($subscription)
        {{-- قسم معلومات الطالب --}}
        <div class="tp-section">
            <div class="tp-section-title"><i class="fas fa-user-graduate"></i> {{ __('بيانات الطالب') }}</div>
            <div class="tp-info-grid">
                <div class="tp-info-item">
                    <div class="tp-item-avatar" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                        {{ mb_substr(Auth::user()->student->name_ar ?? '?', 0, 1) }}
                    </div>
                    <div class="tp-item-body">
                        <div class="tp-item-label">{{ __('اسم الطالب') }}</div>
                        <div class="tp-item-value">{{ Auth::user()->student->name_ar }}</div>
                    </div>
                </div>
                <div class="tp-info-item">
                    <div class="tp-item-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="tp-item-body">
                        <div class="tp-item-label">{{ __('الفصل') }}</div>
                        <div class="tp-item-value">{{ Auth::user()->student->schoolClass->name ?? '--' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- تفاصيل الاشتراك --}}
        <div class="tp-section">
            <div class="tp-section-title"><i class="fas fa-clipboard-check"></i> {{ __('تفاصيل الاشتراك') }}</div>
            <div class="tp-info-grid">
                <div class="tp-info-item">
                    <div class="tp-item-icon" style="background: linear-gradient(135deg, rgba(16,185,129,0.12), rgba(16,185,129,0.04)); color: #10b981;"><i class="fas fa-check-circle"></i></div>
                    <div class="tp-item-body">
                        <div class="tp-item-label">{{ __('الحالة') }}</div>
                        <div class="tp-item-value"><span class="tp-badge tp-badge-success"><span class="tp-pulse"></span> {{ __('نشط') }}</span></div>
                    </div>
                </div>
                <div class="tp-info-item">
                    <div class="tp-item-icon" style="background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.04)); color: #6366f1;"><i class="fas fa-exchange-alt"></i></div>
                    <div class="tp-item-body">
                        <div class="tp-item-label">{{ __('نوع الاشتراك') }}</div>
                        <div class="tp-item-value">{{ $subscription->subscriptionTypeLabel }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- تفاصيل المسار --}}
        <div class="tp-section">
            <div class="tp-section-title"><i class="fas fa-route"></i> {{ __('خط السير') }}</div>
            <div class="tp-detail-list">
                <div class="tp-detail-row">
                    <span class="tp-detail-key"><i class="fas fa-map-signs"></i> {{ __('اسم الخط') }}</span>
                    <span class="tp-detail-val">{{ $subscription->route->name ?? '--' }}</span>
                </div>
                @if($subscription->route && $subscription->route->description)
                <div class="tp-detail-row">
                    <span class="tp-detail-key"><i class="fas fa-map-marker-alt"></i> {{ __('المحطات / الوصف') }}</span>
                    <span class="tp-detail-val">{{ $subscription->route->description }}</span>
                </div>
                @endif
                @if($subscription->route && $subscription->route->cost)
                <div class="tp-detail-row">
                    <span class="tp-detail-key"><i class="fas fa-money-bill-wave"></i> {{ __('التكلفة') }}</span>
                    <span class="tp-detail-val tp-cost">{{ number_format($subscription->route->cost, 2) }} {{ __('ر.ي') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- المركبة والسائق --}}
        <div class="tp-section">
            <div class="tp-section-title"><i class="fas fa-bus-alt"></i> {{ __('الحافلة والسائق') }}</div>
            @if($subscription->vehicle)
            <div class="tp-vehicle-card">
                <div class="tp-plate-wrap">
                    <div class="tp-plate" dir="ltr">{{ $subscription->vehicle->plate_number }}</div>
                </div>
                <div class="tp-detail-list" style="border: none;">
                    <div class="tp-detail-row">
                        <span class="tp-detail-key"><i class="fas fa-id-badge"></i> {{ __('اسم السائق') }}</span>
                        <span class="tp-detail-val">{{ $subscription->vehicle->driver_name }}</span>
                    </div>
                    @if($subscription->vehicle->driver_phone)
                    <div class="tp-detail-row">
                        <span class="tp-detail-key"><i class="fas fa-phone-alt"></i> {{ __('رقم الجوال') }}</span>
                        <span class="tp-detail-val">
                            <a href="tel:{{ $subscription->vehicle->driver_phone }}" class="tp-call-btn" dir="ltr">
                                <i class="fas fa-phone-alt"></i> {{ $subscription->vehicle->driver_phone }}
                            </a>
                        </span>
                    </div>
                    @endif
                </div>
            </div>
            @else
            <div class="tp-empty-vehicle">
                <div class="tp-empty-icon"><i class="fas fa-clock"></i></div>
                <h5>{{ __('لم يتم تعيين حافلة بعد') }}</h5>
                <p>{{ __('ستقوم الإدارة بتعيين حافلة لك قريباً') }}</p>
            </div>
            @endif
        </div>

        @else
        {{-- لا يوجد اشتراك --}}
        <div class="tp-empty-state">
            <div class="tp-empty-icon"><i class="fas fa-bus"></i></div>
            <h5>{{ __('لا يوجد اشتراك نشط') }}</h5>
            <p>{{ __('أنت غير مشترك حالياً في خدمة النقل المدرسي. للاشتراك، يرجى التواصل مع إدارة المدرسة.') }}</p>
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
.tp-active-badge {
    color: #10b981;
    font-size: 0.8rem;
}

/* ═══ SECTIONS ═══ */
.tp-section {
    padding: 20px 24px;
    border-bottom: 1px solid var(--dp-border, #f1f5f9);
}
.tp-section:last-child { border-bottom: none; }
.tp-section-title {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--dp-text-secondary, #64748b);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.tp-section-title i {
    color: #6366f1;
    font-size: 0.85rem;
}

/* ═══ INFO GRID ═══ */
.tp-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.tp-info-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    border-radius: 12px;
    border: 1px solid var(--dp-border, #f1f5f9);
    background: var(--dp-surface, rgba(248,250,252,0.5));
    transition: all 0.2s;
}
.tp-info-item:hover {
    background: var(--dp-surface-hover, rgba(99,102,241,0.02));
}
.tp-item-avatar {
    width: 44px; height: 44px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 800; font-size: 1.05rem;
    flex-shrink: 0;
    text-transform: uppercase;
}
.tp-item-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.04));
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: #6366f1;
    flex-shrink: 0;
}
.tp-item-body { flex: 1; min-width: 0; }
.tp-item-label {
    font-size: 0.76rem;
    color: var(--dp-text-muted, #94a3b8);
    font-weight: 600;
    margin-bottom: 2px;
}
.tp-item-value {
    font-size: 0.95rem;
    font-weight: 700;
    color: var(--dp-text, #1e293b);
}

/* ═══ BADGES ═══ */
.tp-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 12px;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
}
.tp-badge-success {
    background: rgba(16,185,129,0.1);
    color: #059669;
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
    padding: 14px 18px;
    border-bottom: 1px solid var(--dp-border, #f1f5f9);
    transition: background 0.2s;
}
.tp-detail-row:last-child { border-bottom: none; }
.tp-detail-row:hover { background: var(--dp-surface, rgba(248,250,252,0.8)); }
.tp-detail-key {
    font-size: 0.88rem;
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
    font-size: 0.85rem;
}
.tp-detail-val {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--dp-text, #1e293b);
}
.tp-cost {
    color: #059669;
    font-size: 1rem;
}

/* ═══ VEHICLE CARD ═══ */
.tp-vehicle-card {
    border: 1px solid var(--dp-border, #e2e8f0);
    border-radius: 12px;
    overflow: hidden;
}
.tp-plate-wrap {
    padding: 18px;
    text-align: center;
    background: linear-gradient(135deg, #1e293b, #334155);
}
.tp-plate {
    display: inline-block;
    background: #fbbf24;
    color: #1e293b;
    padding: 8px 28px;
    border-radius: 6px;
    font-weight: 900;
    font-size: 1.25rem;
    letter-spacing: 3px;
    font-family: 'Courier New', monospace;
    border: 2px solid #f59e0b;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

/* ═══ CALL BUTTON ═══ */
.tp-call-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 16px;
    border-radius: 8px;
    background: linear-gradient(135deg, #10b981, #059669);
    color: #fff !important;
    font-size: 0.85rem;
    font-weight: 700;
    text-decoration: none !important;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(16,185,129,0.25);
}
.tp-call-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(16,185,129,0.35);
}

/* ═══ EMPTY STATES ═══ */
.tp-empty-state, .tp-empty-vehicle {
    text-align: center;
    padding: 60px 20px;
}
.tp-empty-vehicle {
    padding: 30px 20px;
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
.tp-empty-vehicle .tp-empty-icon {
    background: linear-gradient(135deg, rgba(245,158,11,0.12), rgba(245,158,11,0.04));
    color: #f59e0b;
    width: 56px; height: 56px;
    border-radius: 16px;
    font-size: 1.4rem;
}
.tp-empty-state h5, .tp-empty-vehicle h5 {
    margin: 0 0 6px;
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--dp-text, #334155);
}
.tp-empty-state p, .tp-empty-vehicle p {
    margin: 0;
    font-size: 0.88rem;
    color: var(--dp-text-muted, #94a3b8);
}

/* ═══ DARK MODE ═══ */
body.dark-mode .transport-container { background: var(--dp-card-bg, #1e293b); border-color: var(--dp-border, #334155); }
body.dark-mode .tp-vehicle-card { border-color: var(--dp-border, #334155); }
body.dark-mode .tp-plate-wrap { background: linear-gradient(135deg, #0f172a, #1e293b); }

/* ═══ RESPONSIVE ═══ */
@media (max-width: 640px) {
    .tp-header-bar { padding: 16px; }
    .tp-section { padding: 16px; }
    .tp-info-grid { grid-template-columns: 1fr; }
    .tp-detail-row { flex-direction: column; align-items: flex-start; gap: 4px; }
}
</style>
@endsection
