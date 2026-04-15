@extends('layouts.app')

@section('header')
    <i class="fas fa-clipboard-list"></i> {{ __('Daily Reports') }}
@endsection

@section('content')
<!--
    واجهة التقارير اليومية للمعلم (Daily Reports)
    تعرض سجل التقارير اليومية التي أعدها المعلم لكل حصة (التاريخ، المادة، الفصل، المواضيع).
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <span>{{ __('My Daily Reports') }}</span>
        <a href="{{ route('teacher.daily-reports.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        @if($reports->count())
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Subject') }}</th>
                        <th>{{ __('Class') }}</th>
                        <th>{{ __('Topics Covered') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    <tr>
                        <td>{{ $loop->iteration + ($reports->currentPage() - 1) * $reports->perPage() }}</td>
                        <td>{{ $report->report_date }}</td>
                        <td>{{ $report->subject->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $report->schoolClass->{'name_'.app()->getLocale()} ?? '-' }} ({{ $report->section->section_name ?? '-' }})</td>
                        <td>{{ Str::limit($report->topics_covered, 80) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $reports->links() }}
        @else
            <p class="text-center text-muted">{{ __('No data available') }}</p>
        @endif
    </div>
</div>
</div>

@endsection
