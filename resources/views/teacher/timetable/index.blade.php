@extends('layouts.app')
@section('header', __('Timetable'))

@section('content')
<!--
    واجهة الجدول الدراسي للمعلم (Teacher Timetable)
    تعرض للمعلم جدول حصصه الأسبوعي بشكل جدول (الأيام × الحصص) مع المادة والفصل والوقت.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header">
        <h3><i class="fas fa-calendar-alt"></i> {{ __('Timetable') }}</h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>{{ __('Day / Period') }}</th>
                        @for($i=1; $i<=7; $i++)
                            <th>{{ __('Period') }} {{ $i }}</th>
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
                    @endphp
                    @foreach($days as $dayNum => $dayName)
                        <tr>
                            <th class="align-middle">{{ $dayName }}</th>
                            @for($period=1; $period<=7; $period++)
                                @php
                                    $entry = $timetable[$dayNum][$period] ?? null;
                                @endphp
                                <td style="min-width: 120px; height: 100px; vertical-align: middle;">
                                    @if($entry)
                                        <div style="background-color: #f0f9ff; padding: 5px; border-radius: 4px; border: 1px solid #bae6fd;">
                                            <strong>{{ $entry->subject->{'name_'.app()->getLocale()} }}</strong><br>
                                            <small>{{ $entry->schoolClass->{'name_'.app()->getLocale()} }} - {{ $entry->section->section_name ?? '' }}</small><br>
                                            <small class="text-muted">{{ $entry->start_time }} - {{ $entry->end_time }}</small>
                                        </div>
                                    @else
                                        -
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
