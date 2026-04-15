@extends('layouts.app')
@section('header')
    <i class="fas fa-bullhorn"></i> {{ __('Announcements') }}
@endsection

@section('content')
<!--
    واجهة الإعلانات المدرسية (School Announcements)
    تعرض لولي الأمر أحدث الإعلانات والتعاميم الصادرة من إدارة المدرسة.
    يتم تمييز الإعلانات الهامة/العاجلة (Urgent) بشكل مختلف عن الإعلانات العادية،
    مع عرض عنوان الإعلان، تاريخ النشر، ونص الإعلان.
-->
<div class="admin-page">
    <div class="card">
        <div class="card-header">
            <i class="fas fa-bullhorn"></i> {{ __('School Announcements') }}
        </div>
        <div class="card-body">
            @forelse($announcements as $announcement)
                <article class="announcement-item">
                    <div class="announcement-icon {{ $announcement->priority === 'urgent' ? 'urgent' : 'normal' }}">
                        <i class="fas fa-{{ $announcement->priority === 'urgent' ? 'exclamation-circle' : 'bullhorn' }}"></i>
                    </div>
                    <div class="announcement-body">
                        <h3 class="announcement-title">{{ $announcement->title }}</h3>
                        <div class="announcement-meta">
                            <span class="badge badge-{{ $announcement->priority === 'urgent' ? 'danger' : 'secondary' }}">{{ __(ucfirst($announcement->priority)) }}</span>
                            <span class="announcement-date"><i class="fas fa-calendar-alt"></i> {{ $announcement->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="announcement-content">{!! nl2br(e($announcement->content)) !!}</div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <i class="fas fa-bullhorn"></i>
                    <p>{{ __('No announcements at the moment') }}</p>
                </div>
            @endforelse
        </div>
        @if($announcements->hasPages())
            <div class="card-footer pagination-wrap">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
</div>

<style>
.announcement-item { display: flex; gap: 16px; padding: 20px 0; border-bottom: 1px solid var(--border-color, #e2e8f0); align-items: flex-start; }
.announcement-item:last-child { border-bottom: none; }
.announcement-icon { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; flex-shrink: 0; }
.announcement-icon.normal { background: linear-gradient(135deg, rgba(99,102,241,0.12), rgba(99,102,241,0.2)); color: #6366f1; }
.announcement-icon.urgent { background: linear-gradient(135deg, rgba(239,68,68,0.12), rgba(239,68,68,0.2)); color: #ef4444; }
.announcement-body { flex: 1; min-width: 0; }
.announcement-title { margin: 0 0 8px; font-size: 1.1rem; font-weight: 700; color: var(--dark-color, #1e293b); }
body.dark-mode .announcement-title { color: #e2e8f0; }
.announcement-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; margin-bottom: 10px; }
.announcement-date { font-size: 0.85rem; color: #64748b; }
.announcement-content { font-size: 0.95rem; line-height: 1.65; color: #475569; }
body.dark-mode .announcement-content { color: #94a3b8; }
.empty-state { text-align: center; padding: 48px 24px; color: #94a3b8; }
.empty-state i { font-size: 3rem; opacity: 0.4; margin-bottom: 16px; display: block; }
@media (max-width: 576px) { .announcement-item { flex-direction: column; gap: 12px; padding: 16px 0; } }
</style>
@endsection
