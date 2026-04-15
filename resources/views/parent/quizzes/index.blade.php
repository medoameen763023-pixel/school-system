@extends('layouts.app')
@section('header', __('Children Quizzes'))

@section('content')
<!--
    واجهة الاختبارات القصيرة للأطفال (Children Quizzes)
    تعرض لولي الأمر قائمة بالاختبارات القصيرة (الكويزات) المقررة على أبنائه.
    يتم استعراض الاختبارات لكل ابن في جدول يتضمن عنوان الاختبار، المادة الدراسية،
    والمدة الزمنية المحددة للاختبار بالدقائق.
-->
<div class="admin-page">
@forelse($students as $student)
<div class="card mb-3">
    <div class="card-header"><h3><i class="fas fa-question-circle"></i> {{ $student->full_name_ar }} - {{ __('Quizzes') }}</h3></div>
    <div class="card-body">
        @if(isset($quizData[$student->full_name_ar]) && $quizData[$student->full_name_ar]->count())
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Time Limit') }}</th></tr></thead>
                <tbody>
                    @foreach($quizData[$student->full_name_ar] as $quiz)
                    <tr>
                        <td>{{ $quiz->title }}</td>
                        <td>{{ $quiz->subject->name_ar ?? '-' }}</td>
                        <td>{{ $quiz->duration_minutes ?? '-' }} {{ __('Minutes') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p class="text-center">{{ __('No data available') }}</p>
        @endif
    </div>
</div>
@empty
    <div class="card"><div class="card-body text-center">{{ __('No data available') }}</div></div>
@endforelse
</div>
@endsection
