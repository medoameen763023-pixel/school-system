@extends('layouts.app')
@section('header', __('Timetable'))

@section('content')
<!--
    واجهة الجدول الدراسي للطالب (Student Timetable)
    تعرض للطالب جدول حصصه الأسبوعي (الأيام × الحصص) مع المادة والمعلم والوقت.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-calendar-alt" style="margin-inline-end: 8px; color: #6366f1;"></i> {{ __('Timetable') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th style="background: linear-gradient(135deg, var(--dp-primary, #6366f1), #8b5cf6); color: #fff; min-width: 100px;">{{ __('Day / Period') }}</th>
                            @for($i=1; $i<=7; $i++)
                                <th style="min-width: 120px;">{{ __('Period') }} {{ $i }}</th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $days = [
                                1 => __('Sunday'),
                                2 => __('Monday'),
                                3 => __('Tuesday'),
                                4 => __('Wednesday'),
                                5 => __('Thursday'),
                            ];
                            $colors = ['#6366f1','#10b981','#f59e0b','#ec4899','#06b6d4'];
                        @endphp
                        @foreach($days as $dayNum => $dayName)
                            <tr>
                                <th class="align-middle" style="background: rgba(99,102,241,0.05); font-weight: 700;">{{ $dayName }}</th>
                                @for($period=1; $period<=7; $period++)
                                    @php $entry = $timetable[$dayNum][$period] ?? null; @endphp
                                    <td style="vertical-align: middle; padding: 8px;">
                                        @if($entry)
                                            <div style="background: linear-gradient(135deg, rgba(99,102,241,0.06), rgba(139,92,246,0.06)); padding: 8px 10px; border-radius: 10px; border: 1px solid rgba(99,102,241,0.12);">
                                                <strong style="color: var(--dp-primary, #6366f1); font-size: 0.85rem;">{{ $entry->subject->{'name_'.app()->getLocale()} }}</strong><br>
                                                <small style="color: var(--dp-text-secondary, #64748b);">{{ $entry->teacher->{'full_name_'.app()->getLocale()} }}</small><br>
                                                <small class="text-muted" style="font-size: 0.75rem;">{{ $entry->start_time }} - {{ $entry->end_time }}</small>
                                            </div>
                                        @else
                                            <span style="color: #cbd5e1;">—</span>
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
