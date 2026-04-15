@extends('layouts.app')

@section('header')
    <i class="fas fa-bullhorn"></i> {{ __('Announcements') }}
@endsection

@section('content')
{{--
    واجهة استعراض الإعلانات والتعاميم (Announcements Index)
    تعرض للأدمن قائمة بكافة الإعلانات المدرسية مع تحديد الفئة المستهدفة،
    تاريخ الصلاحية، ومستوى الأهمية (عادي، وعاجل).
--}}

<div class="card crud-card">
    <div class="card-header">
        <div style="display:flex; justify-content:space-between; align-items:center; width:100%;">
            <span><i class="fas fa-bullhorn" style="margin-inline-end:8px; color:#6366f1;"></i> {{ __('School Announcements') }}</span>
            <a href="{{ route('admin.announcements.create') }}" class="btn btn-primary btn-sm" style="border-radius:10px; padding:8px 18px; font-weight:600;">
                <i class="fas fa-plus" style="margin-inline-end:6px;"></i> {{ __('Create Announcement') }}
            </a>
        </div>
    </div>
    <div class="card-body" style="padding:0;">
        @if($announcements->count() > 0)
        <div class="table-responsive">
            <table style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--dp-surface-hover, #f8fafc); border-bottom:2px solid var(--dp-border, #e2e8f0);">
                        <th style="padding:14px 18px; text-align:start; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">#</th>
                        <th style="padding:14px 18px; text-align:start; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">{{ __('Title') }}</th>
                        <th style="padding:14px 18px; text-align:center; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">{{ __('Target Audience') }}</th>
                        <th style="padding:14px 18px; text-align:center; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">{{ __('Duration') }}</th>
                        <th style="padding:14px 18px; text-align:center; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">{{ __('Priority') }}</th>
                        <th style="padding:14px 18px; text-align:center; font-size:0.8rem; font-weight:700; color:var(--dp-text-muted, #94a3b8); text-transform:uppercase; letter-spacing:0.5px;">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($announcements as $announcement)
                    <tr style="border-bottom:1px solid var(--dp-border, #f1f5f9); transition:background 0.2s;" onmouseover="this.style.background='var(--dp-surface-hover, #f8fafc)'" onmouseout="this.style.background='transparent'">
                        <td style="padding:16px 18px; font-weight:700; color:var(--dp-text-muted, #94a3b8); font-size:0.85rem;">{{ $loop->iteration }}</td>
                        <td style="padding:16px 18px; min-width:200px;">
                            <div style="display:flex; align-items:center; gap:12px;">
                                <div style="width:40px; height:40px; border-radius:12px; background:{{ $announcement->priority == 'urgent' ? 'linear-gradient(135deg, rgba(239,68,68,0.1), rgba(239,68,68,0.18))' : 'linear-gradient(135deg, rgba(99,102,241,0.1), rgba(99,102,241,0.18))' }}; color:{{ $announcement->priority == 'urgent' ? '#ef4444' : '#6366f1' }}; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1rem;">
                                    <i class="fas {{ $announcement->priority == 'urgent' ? 'fa-exclamation-circle' : 'fa-megaphone' }}"></i>
                                </div>
                                <div>
                                    <div style="font-weight:650; color:var(--dp-text, #1e293b); font-size:0.92rem; line-height:1.4;">{{ $announcement->{'title_'.app()->getLocale()} }}</div>
                                    <div style="color:var(--dp-text-muted, #94a3b8); font-size:0.78rem; margin-top:2px; line-height:1.5;">{{ Str::limit($announcement->{'content_'.app()->getLocale()}, 60) }}</div>
                                </div>
                            </div>
                        </td>
                        <td style="padding:16px 18px; text-align:center;">
                            @php
                                $audienceColors = [
                                    'all' => ['bg' => 'rgba(99,102,241,0.1)', 'color' => '#6366f1', 'icon' => 'fa-globe'],
                                    'students' => ['bg' => 'rgba(16,185,129,0.1)', 'color' => '#10b981', 'icon' => 'fa-user-graduate'],
                                    'teachers' => ['bg' => 'rgba(245,158,11,0.1)', 'color' => '#f59e0b', 'icon' => 'fa-chalkboard-teacher'],
                                    'parents' => ['bg' => 'rgba(168,85,247,0.1)', 'color' => '#a855f7', 'icon' => 'fa-users'],
                                    'class' => ['bg' => 'rgba(6,182,212,0.1)', 'color' => '#06b6d4', 'icon' => 'fa-school'],
                                ];
                                $ac = $audienceColors[$announcement->target_audience] ?? $audienceColors['all'];
                            @endphp
                            <span style="display:inline-flex; align-items:center; gap:6px; background:{{ $ac['bg'] }}; color:{{ $ac['color'] }}; padding:5px 14px; border-radius:8px; font-size:0.78rem; font-weight:700;">
                                <i class="fas {{ $ac['icon'] }}"></i>
                                {{ __(ucfirst($announcement->target_audience)) }}
                            </span>
                            @if($announcement->target_audience == 'class' && $announcement->class_id)
                                <div style="font-size:0.72rem; color:var(--dp-text-muted, #94a3b8); margin-top:4px;">{{ \App\Models\SchoolClass::find($announcement->class_id)->{'name_'.app()->getLocale()} ?? '-' }}</div>
                            @endif
                        </td>
                        <td style="padding:16px 18px; text-align:center;">
                            <div style="display:flex; align-items:center; justify-content:center; gap:8px; font-size:0.82rem; color:var(--dp-text-secondary, #64748b);">
                                <span style="background:rgba(16,185,129,0.08); color:#10b981; padding:3px 10px; border-radius:6px; font-size:0.75rem; font-weight:600;">{{ $announcement->start_date }}</span>
                                <i class="fas fa-arrow-left" style="font-size:0.65rem; color:var(--dp-text-muted, #94a3b8);"></i>
                                <span style="background:rgba(239,68,68,0.08); color:#ef4444; padding:3px 10px; border-radius:6px; font-size:0.75rem; font-weight:600;">{{ $announcement->end_date }}</span>
                            </div>
                        </td>
                        <td style="padding:16px 18px; text-align:center;">
                            @if($announcement->priority == 'urgent')
                                <span style="display:inline-flex; align-items:center; gap:5px; background:rgba(239,68,68,0.1); color:#ef4444; padding:5px 14px; border-radius:8px; font-size:0.78rem; font-weight:700;">
                                    <i class="fas fa-bolt"></i> {{ __('Urgent') }}
                                </span>
                            @else
                                <span style="display:inline-flex; align-items:center; gap:5px; background:rgba(16,185,129,0.1); color:#10b981; padding:5px 14px; border-radius:8px; font-size:0.78rem; font-weight:700;">
                                    <i class="fas fa-check-circle"></i> {{ __('Normal') }}
                                </span>
                            @endif
                        </td>
                        <td style="padding:16px 18px; text-align:center;">
                            <div style="display:flex; align-items:center; justify-content:center; gap:8px;">
                                <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.08); color:#ef4444; border:none; border-radius:10px; width:36px; height:36px; display:flex; align-items:center; justify-content:center; transition:all 0.2s;" onmouseover="this.style.background='rgba(239,68,68,0.18)'" onmouseout="this.style.background='rgba(239,68,68,0.08)'">
                                        <i class="fas fa-trash-alt" style="font-size:0.85rem;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div style="padding:16px 20px; border-top:1px solid var(--dp-border, #f1f5f9);">
            {{ $announcements->links() }}
        </div>
        @else
            <div style="text-align:center; padding:60px 20px; color:var(--dp-text-muted, #94a3b8);">
                <i class="fas fa-bullhorn" style="font-size:3rem; opacity:0.2; display:block; margin-bottom:16px;"></i>
                <p style="font-size:1rem; font-weight:600;">{{ __('No data available') }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
