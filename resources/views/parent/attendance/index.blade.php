@extends('layouts.app')

@section('header')
    <i class="fas fa-clipboard-check"></i> {{ __('Children Attendance') }}
@endsection

@section('content')
<!--
    واجهة سجل الحضور للأبناء (Children Attendance)
    تعرض لولي الأمر تقريراً مفصلاً عن حالة حضور وغياب وتأخر أبنائه.
    لكل ابن يتم عرض إحصائية سريعة (عدد أيام الحضور، الغياب، والتأخير)،
    بالإضافة إلى جدول يوضح حالة الحضور لكل يوم دراسي مسجل.
-->
<div class="admin-page">
    
    @forelse($students as $student)
    <div class="card crud-card mb-4" style="border-top: 3px solid #6366f1;">
        <div class="card-header" style="background: linear-gradient(135deg, #f8fafc, #f1f5f9);">
            <div style="display:flex; align-items:center; gap: 12px;">
                <div style="width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.1rem; color: #1e293b; font-weight: 700;">{{ $student->{'full_name_'.app()->getLocale()} ?? $student->full_name_ar }}</h3>
                    <p style="margin: 0; font-size: 0.85rem; color: #64748b;">{{ __('Attendance Record') }}</p>
                </div>
            </div>
            
            @php
                $studentData = $attendanceData[$student->full_name_ar] ?? collect();
                $presentCount = $studentData->where('status', 'present')->count();
                $absentCount = $studentData->where('status', 'absent')->count();
                $lateCount = $studentData->where('status', 'late')->count();
            @endphp
            
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <span class="badge" style="background: rgba(16,185,129,0.1); color: #10b981; padding: 6px 12px; font-size: 0.85rem;"><i class="fas fa-check-circle" style="margin-inline-end:5px;"></i> {{ __('Present') }}: <strong>{{ $presentCount }}</strong></span>
                <span class="badge" style="background: rgba(239,68,68,0.1); color: #ef4444; padding: 6px 12px; font-size: 0.85rem;"><i class="fas fa-times-circle" style="margin-inline-end:5px;"></i> {{ __('Absent') }}: <strong>{{ $absentCount }}</strong></span>
                @if($lateCount > 0)
                <span class="badge" style="background: rgba(245,158,11,0.1); color: #f59e0b; padding: 6px 12px; font-size: 0.85rem;"><i class="fas fa-clock" style="margin-inline-end:5px;"></i> {{ __('Late') }}: <strong>{{ $lateCount }}</strong></span>
                @endif
            </div>
        </div>

        <div class="card-body" style="padding: 0;">
            @if(isset($attendanceData[$student->full_name_ar]) && $attendanceData[$student->full_name_ar]->count() > 0)
            <div class="table-responsive">
                <table class="table" style="margin-bottom: 0;">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th style="padding-inline-start: 24px;"><i class="far fa-calendar-alt"></i> {{ __('Date') }}</th>
                            <th>{{ __('Day') }}</th>
                            <th><i class="fas fa-info-circle"></i> {{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendanceData[$student->full_name_ar] as $att)
                        @php
                            $dateObj = \Carbon\Carbon::parse($att->date)->locale(app()->getLocale());
                        @endphp
                        <tr>
                            <td style="padding-inline-start: 24px; font-weight: 600; color: #475569;">
                                {{ $dateObj->translatedFormat('Y-m-d') }}
                            </td>
                            <td style="color: #64748b;">
                                {{ $dateObj->translatedFormat('l') }}
                            </td>
                            <td>
                                @if($att->status == 'present')
                                    <span class="badge" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(16, 185, 129, 0.18)); color: #059669; padding: 6px 14px; border-radius: 8px;">
                                        <i class="fas fa-check" style="margin-inline-end: 4px;"></i> {{ __('حاضر') }}
                                    </span>
                                @elseif($att->status == 'absent')
                                    <span class="badge" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.12), rgba(239, 68, 68, 0.18)); color: #dc2626; padding: 6px 14px; border-radius: 8px;">
                                        <i class="fas fa-times" style="margin-inline-end: 4px;"></i> {{ __('غائب') }}
                                    </span>
                                @elseif($att->status == 'late')
                                    <span class="badge" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.12), rgba(245, 158, 11, 0.18)); color: #d97706; padding: 6px 14px; border-radius: 8px;">
                                        <i class="fas fa-clock" style="margin-inline-end: 4px;"></i> {{ __('متأخر') }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary">{{ __(ucfirst($att->status)) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <div class="crud-empty" style="padding: 40px 20px;">
                    <i class="fas fa-clipboard-check" style="color: #cbd5e1; font-size: 3rem; margin-bottom: 16px; display: block;"></i>
                    <p style="color: #64748b; font-size: 1.05rem; margin: 0;">{{ __('No attendance records found for this student.') }}</p>
                </div>
            @endif
        </div>
    </div>
    @empty
        <div class="card crud-card">
            <div class="card-body">
                <div class="crud-empty">
                    <i class="fas fa-users-slash"></i>
                    <p>{{ __('No children found.') }}</p>
                </div>
            </div>
        </div>
    @endforelse

</div>
@endsection
