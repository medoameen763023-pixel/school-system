@extends('layouts.app')
@section('header')
    <i class="fas fa-tasks"></i> {{ __('Plan Review') }}
@endsection

@section('content')
<!--
    واجهة مراجعة الخطط الأسبوعية (Weekly Plans Review)
    تمكن الإدارة من عرض وتقييم خطط تفصيل الدروس الأسبوعية المقدمة من المعلمين.
    تتضمن الواجهة فلاتر للبحث حسب حالة الخطة (مسلمة، معتمدة، مرفوضة، مسودة) أو حسب المعلم،
    وتعرض محتوى الخطة مع إمكانية إضافة ملاحظات واعتماد/رفض الخطة.
-->
{{-- الفلاتر --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: center;">
            <div>
                <label style="font-weight: 600; font-size: 0.85rem;">{{ __('Status') }}</label>
                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">{{ __('All') }}</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>{{ __('Submitted') }}</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>{{ __('Approved') }}</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>{{ __('Rejected') }}</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>{{ __('Draft') }}</option>
                </select>
            </div>
            <div>
                <label style="font-weight: 600; font-size: 0.85rem;">{{ __('Teacher') }}</label>
                <select name="teacher_id" class="form-control form-control-sm" onchange="this.form.submit()">
                    <option value="">{{ __('All') }}</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->full_name_ar }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

{{-- قائمة الخطط --}}
@forelse($plans as $plan)
<div class="card" style="margin-bottom: 15px; border-right: 4px solid {{ $plan->status == 'approved' ? '#22c55e' : ($plan->status == 'submitted' ? '#f59e0b' : ($plan->status == 'rejected' ? '#ef4444' : '#94a3b8')) }};">
    <div class="card-body">
        {{-- ترويسة الخطة --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h4 style="margin: 0 0 5px 0; color: #1e293b;">
                    {{ $plan->teacher->full_name_ar ?? '-' }} — {{ $plan->subject->name_ar ?? '-' }}
                </h4>
                <div style="font-size: 0.85rem; color: #64748b;">
                    {{ $plan->schoolClass->name_ar ?? '-' }}
                    | {{ $plan->week_start->format('Y-m-d') }} → {{ $plan->week_end->format('Y-m-d') }}
                </div>
            </div>
            <span style="padding: 4px 14px; border-radius: 12px; font-size: 0.8rem; font-weight: 600;
                background: {{ $plan->status == 'approved' ? '#dcfce7' : ($plan->status == 'submitted' ? '#fef3c7' : ($plan->status == 'rejected' ? '#fee2e2' : '#f1f5f9')) }};
                color: {{ $plan->status == 'approved' ? '#16a34a' : ($plan->status == 'submitted' ? '#92400e' : ($plan->status == 'rejected' ? '#dc2626' : '#64748b')) }};">
                {{ __(ucfirst($plan->status)) }}
            </span>
        </div>

        {{-- محتوى الخطة في 4 أعمدة --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px;">
            <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                <div style="font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 5px;">
                    <i class="fas fa-bullseye" style="color: #6366f1;"></i> {{ __('Week Objectives') }}
                </div>
                <div style="font-size: 0.9rem; color: #374151;">{{ $plan->objectives ?? '-' }}</div>
            </div>
            <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                <div style="font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 5px;">
                    <i class="fas fa-book" style="color: #22c55e;"></i> {{ __('Lesson Content') }}
                </div>
                <div style="font-size: 0.9rem; color: #374151;">{{ $plan->plan_details ?? '-' }}</div>
            </div>
            <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                <div style="font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 5px;">
                    <i class="fas fa-star" style="color: #f59e0b;"></i> {{ __('Accompanying Activities') }}
                </div>
                <div style="font-size: 0.9rem; color: #374151;">{{ $plan->activities ?? '-' }}</div>
            </div>
            <div style="background: #f8fafc; padding: 12px; border-radius: 8px;">
                <div style="font-weight: 600; color: #475569; font-size: 0.85rem; margin-bottom: 5px;">
                    <i class="fas fa-clipboard-list" style="color: #ef4444;"></i> {{ __('Planned Homework') }}
                </div>
                <div style="font-size: 0.9rem; color: #374151;">{{ $plan->homework ?? '-' }}</div>
            </div>
        </div>

        {{-- ملاحظات المسؤول والإجراءات --}}
        @if($plan->status == 'submitted')
        <div style="border-top: 1px solid #e2e8f0; padding-top: 15px;">
            <div style="margin-bottom: 10px;">
                <label style="font-weight: 600; font-size: 0.9rem;">{{ __('Admin Notes') }}</label>
                <textarea id="notes-{{ $plan->id }}" class="form-control" rows="2" placeholder="{{ __('Write your notes here') }}..." style="border-radius: 8px;"></textarea>
            </div>
            <div style="display: flex; gap: 10px;">
                <form method="POST" action="{{ route('admin.weekly-plans.approve', $plan) }}">
                    @csrf
                    <button class="btn btn-success" style="border-radius: 20px; padding: 6px 24px;">
                        <i class="fas fa-check"></i> {{ __('Approve') }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.weekly-plans.reject', $plan) }}">
                    @csrf
                    <button class="btn btn-danger" style="border-radius: 20px; padding: 6px 24px;">
                        <i class="fas fa-times"></i> {{ __('Reject') }}
                    </button>
                </form>
            </div>
        </div>
        @endif

        @if($plan->admin_notes)
        <div style="margin-top: 10px; background: #fef3c7; padding: 10px; border-radius: 8px; font-size: 0.9rem;">
            <strong>{{ __('Admin Notes') }}:</strong> {{ $plan->admin_notes }}
        </div>
        @endif
    </div>
</div>
@empty
<div class="card">
    <div class="card-body" style="text-align: center; padding: 40px; color: #94a3b8;">
        <i class="fas fa-clipboard-check" style="font-size: 3rem; margin-bottom: 15px;"></i>
        <p>{{ __('No weekly plans found') }}</p>
    </div>
</div>
@endforelse

{{ $plans->links() }}
@endsection
