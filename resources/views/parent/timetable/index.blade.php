@extends('layouts.app')
@section('header', __('Children Timetable'))

@section('content')
<!--
    واجهة الجدول الدراسي للأطفال (Children Timetable)
    تعرض لولي الأمر الجدول الأسبوعي للحصص الدراسية الخاص بكل ابن تفصيلياً.
    يتم استعراض كل يوم دراسي مع الحصص الموزعة عليه، مبيناً فيها اسم المادة، اسم المعلم، ووقت الحصة.
-->
<div class="admin-page">
@forelse($students as $student)
<div class="card mb-4">
    <div class="card-header">
        <h3><i class="fas fa-calendar-alt"></i> {{ $student->full_name_ar }} - {{ __('Timetable') }}</h3>
    </div>
    <div class="card-body">
        @if(isset($timetableData[$student->full_name_ar]) && !empty($timetableData[$student->full_name_ar]))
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
                                        $entry = $timetableData[$student->full_name_ar][$dayNum][$period] ?? null;
                                    @endphp
                                    <td style="min-width: 120px; height: 100px; vertical-align: middle;">
                                        @if($entry)
                                            <div style="background-color: #f0f9ff; padding: 5px; border-radius: 4px; border: 1px solid #bae6fd;">
                                                <strong>{{ $entry->subject->{'name_'.app()->getLocale()} }}</strong><br>
                                                <small>{{ $entry->teacher->{'full_name_'.app()->getLocale()} }}</small><br>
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
        @else
            <p class="text-muted text-center my-3">{{ __('No schedule available for this student') }}</p>
        @endif
    </div>
</div>
@empty
    <div class="card"><div class="card-body text-center">{{ __('No data available') }}</div></div>
@endforelse
</div>
@endsection
