@extends('layouts.app')
@section('header', __('Children Homework'))

@section('content')
<!--
    واجهة الواجبات المدرسية للأطفال (Children Homework)
    تعرض لولي الأمر قائمة بالواجبات المدرسية المكلف بها أبناؤه.
    يتم عرض الواجبات لكل ابن في جدول منفصل يحتوي على عنوان الواجب، المادة الدراسية،
    تاريخ التسليم المتوقع، وحالة الواجب (نشط إذا لم يتجاوز تاريخ التسليم، أو متأخر).
-->
<div class="admin-page">
@forelse($students as $student)
<div class="card mb-3">
    <div class="card-header"><h3><i class="fas fa-book-open"></i> {{ $student->full_name_ar }} - {{ __('Homework') }}</h3></div>
    <div class="card-body">
        @if(isset($homeworkData[$student->full_name_ar]) && $homeworkData[$student->full_name_ar]->count())
        <div class="table-responsive">
            <table class="table table-sm">
                <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Due Date') }}</th><th>{{ __('Status') }}</th></tr></thead>
                <tbody>
                    @foreach($homeworkData[$student->full_name_ar] as $hw)
                    <tr>
                        <td>{{ $hw->title }}</td>
                        <td>{{ $hw->subject->name_ar ?? '-' }}</td>
                        <td>{{ $hw->due_date->format('Y-m-d') }}</td>
                        <td>
                            @if($hw->due_date->isPast())
                                <span class="badge badge-danger">{{ __('Overdue') }}</span>
                            @else
                                <span class="badge badge-success">{{ __('Active') }}</span>
                            @endif
                        </td>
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
