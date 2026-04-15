@extends('layouts.app')
@section('header')
    <i class="fas fa-chart-pie"></i> {{ __('التقرير الشهري الشامل') }}
@endsection

@section('content')
<!--
    واجهة التقرير الشهري الشامل (Monthly Comprehensive Report)
    تعرض للأدمن لوحة معلومات (Dashboard) تلخص إحصائيات شهر معين،
    تشمل أيام الحضور والغياب، عدد الاختبارات المنفذة، الواجبات، وطلبات الإجازة،
    بالإضافة لجدول تفصيلي لحضور الطلاب مقسماً بالشُعب وبطاقات لملخص الإجازات.
-->
{{-- Month/Year Filter --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
        <label style="font-weight: 600;">{{ __('الشهر') }}:</label>
        <form method="GET" style="display: flex; gap: 10px; align-items: center;">
            <select name="month" class="form-control" style="width: auto;">
                @for($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create(null, $m)->locale('ar')->translatedFormat('F') }}
                    </option>
                @endfor
            </select>
            <select name="year" class="form-control" style="width: auto;">
                @for($y = date('Y') - 2; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> {{ __('عرض') }}</button>
        </form>
        <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.reports.monthly.pdf', ['month' => $month, 'year' => $year]) }}')" class="btn btn-success btn-sm" style="margin-inline-start: auto;">
            <i class="fas fa-print"></i> {{ __('طباعة') }}
        </a>
    </div>
</div>

{{-- Title Banner --}}
<div style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 20px; border-radius: 12px; text-align: center; margin-bottom: 20px;">
    <h2 style="margin: 0; font-size: 1.4rem;">{{ __('التقرير الشهري الشامل') }} — {{ $monthName }} {{ $year }}</h2>
</div>

{{-- Summary Cards --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 25px;">
    <div style="background: #22c55e; color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <div style="font-size: 2rem; font-weight: 700;">{{ $totalPresent }}</div>
        <div>{{ __('أيام الحضور') }}</div>
    </div>
    <div style="background: #ef4444; color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <div style="font-size: 2rem; font-weight: 700;">{{ $totalAbsent }}</div>
        <div>{{ __('أيام الغياب') }}</div>
    </div>
    <div style="background: #6366f1; color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <div style="font-size: 2rem; font-weight: 700;">{{ $examCount ?? 0 }}</div>
        <div>{{ __('الاختبارات المنفذة') }}</div>
    </div>
    <div style="background: #f59e0b; color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <div style="font-size: 2rem; font-weight: 700;">{{ $leaveCount }}</div>
        <div>{{ __('طلبات الإجازة') }}</div>
    </div>
    <div style="background: #8b5cf6; color: white; padding: 20px; border-radius: 12px; text-align: center;">
        <div style="font-size: 2rem; font-weight: 700;">{{ $homeworkCount }}</div>
        <div>{{ __('الواجبات') }}</div>
    </div>
</div>

{{-- Attendance Table --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-header">
        <h3><i class="fas fa-clipboard-check"></i> {{ __('إحصائيات حضور الطلاب') }}</h3>
    </div>
    <div class="card-body">
        @if(count($attendanceStats) > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('الشعبة') }}</th>
                        <th>{{ __('الفصل') }}</th>
                        <th>{{ __('إجمالي الطلاب') }}</th>
                        <th>{{ __('حاضر') }}</th>
                        <th>{{ __('غائب') }}</th>
                        <th>{{ __('متأخر') }}</th>
                        <th>{{ __('نسبة الحضور') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendanceStats as $stat)
                    <tr>
                        <td style="font-weight: 600;">{{ $stat['section']->section_name }}</td>
                        <td>{{ $stat['section']->schoolClass->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $stat['total_students'] }}</td>
                        <td style="color: #16a34a; font-weight: 600;">{{ $stat['present'] }}</td>
                        <td style="color: #dc2626; font-weight: 600;">{{ $stat['absent'] }}</td>
                        <td style="color: #f59e0b; font-weight: 600;">{{ $stat['late'] }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <div style="flex: 1; background: #f1f5f9; border-radius: 8px; height: 8px; overflow: hidden;">
                                    <div style="width: {{ $stat['percentage'] }}%; background: {{ $stat['percentage'] >= 80 ? '#22c55e' : ($stat['percentage'] >= 60 ? '#f59e0b' : '#ef4444') }}; height: 100%; border-radius: 8px;"></div>
                                </div>
                                <span style="font-weight: 600; font-size: 0.85rem;">{{ $stat['percentage'] }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-center" style="color: #94a3b8; padding: 20px;">{{ __('لا توجد بيانات حضور لهذا الشهر') }}</p>
        @endif
    </div>
</div>

{{-- Leave Requests Summary --}}
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-plane-departure"></i> {{ __('طلبات الإجازة') }}</h3>
    </div>
    <div class="card-body">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; text-align: center;">
            <div style="background: #dbeafe; padding: 20px; border-radius: 12px;">
                <div style="font-size: 1.8rem; font-weight: 700; color: #2563eb;">{{ $pendingLeaves }}</div>
                <div style="color: #3b82f6;">{{ __('قيد الانتظار') }}</div>
            </div>
            <div style="background: #dcfce7; padding: 20px; border-radius: 12px;">
                <div style="font-size: 1.8rem; font-weight: 700; color: #16a34a;">{{ $approvedLeaves }}</div>
                <div style="color: #22c55e;">{{ __('موافق عليها') }}</div>
            </div>
            <div style="background: #fee2e2; padding: 20px; border-radius: 12px;">
                <div style="font-size: 1.8rem; font-weight: 700; color: #dc2626;">{{ $rejectedLeaves }}</div>
                <div style="color: #ef4444;">{{ __('مرفوضة') }}</div>
            </div>
        </div>
    </div>
</div>


@endsection

