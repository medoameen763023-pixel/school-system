@extends('layouts.app')
@section('header', __('Exam Schedule'))

@section('content')
<!--
    واجهة جدول الاختبارات (Exam Schedule)
    تعرض لولي الأمر جداول الامتحانات المدرجة لأبنائه.
    يمكن لولي الأمر اختيار الابن المراد عرض جدوله، وعند اختياره، يُعرض جدول الامتحانات المخططة
    والتي تتضمن المادة، نوع الاختبار (نهائي، نصفي، شهري)، التاريخ، وقت البداية والنهاية، واللجنة/القاعة.
-->
<div class="admin-page">

<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-file-alt"></i> {{ __('Exam Schedule') }}</h3>
        
        @if($children->count() > 1)
        <form method="GET" class="d-flex align-items-center">
            <label class="mr-2">{{ __('Select Child:') }}</label>
            <select name="child_id" class="form-control form-control-sm" onchange="this.form.submit()">
                @foreach($children as $c)
                    <option value="{{ $c->id }}" {{ $selectedChildId == $c->id ? 'selected' : '' }}>{{ $c->full_name_ar }}</option>
                @endforeach
            </select>
        </form>
        @endif
    </div>

    @if($child)
    <div class="card-body">
        <h5>{{ __('Exams for:') }} {{ $child->full_name_ar }} ({{ $child->schoolClass->name_ar ?? '-' }})</h5>
        <div class="table-responsive mt-3">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Subject') }}</th>
                        <th>{{ __('Exam Type') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Time') }}</th>
                        <th>{{ __('Room') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                    <tr>
                        <td>{{ $exam->subject->name_ar ?? '-' }}</td>
                        <td><span class="badge badge-{{ $exam->exam_type == 'final' ? 'danger' : ($exam->exam_type == 'midterm' ? 'warning' : 'info') }}">{{ __( ucfirst($exam->exam_type) ) }}</span></td>
                        <td>{{ $exam->exam_date->format('Y-m-d') }}</td>
                        <td>{{ $exam->start_time }} - {{ $exam->end_time }}</td>
                        <td>{{ $exam->room ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">{{ __('No exams scheduled.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @else
    <div class="card-body">
        <div class="alert alert-info">{{ __('No children linked to your account.') }}</div>
    </div>
    @endif
</div>
</div>

@endsection
