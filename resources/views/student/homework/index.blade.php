@extends('layouts.app')
@section('header', __('Homework'))

@section('content')
<!--
    واجهة الواجبات المنزلية للطالب (Student Homework)
    تعرض للطالب قائمة الواجبات المكلف بها (العنوان، المادة، المعلم، تاريخ التسليم، الحالة).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-book-open" style="margin-inline-end: 8px; color: #10b981;"></i> {{ __('Homework') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Teacher') }}</th><th>{{ __('Due Date') }}</th><th>{{ __('Status') }}</th></tr></thead>
                    <tbody>
                        @forelse($homework as $hw)
                        <tr>
                            <td><strong>{{ $hw->title }}</strong></td>
                            <td>{{ $hw->subject->name_ar ?? '-' }}</td>
                            <td>{{ $hw->teacher->full_name_ar ?? '-' }}</td>
                            <td>{{ $hw->due_date->format('Y-m-d') }}</td>
                            <td>
                                @if($hw->due_date->isPast())
                                    <span class="badge" style="background: rgba(239,68,68,0.1); color: #ef4444; padding: 4px 12px; border-radius: 8px;">{{ __('Overdue') }}</span>
                                @else
                                    <span class="badge" style="background: rgba(16,185,129,0.1); color: #10b981; padding: 4px 12px; border-radius: 8px;">{{ __('Active') }}</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center">
                            <div class="crud-empty"><i class="fas fa-folder-open"></i><p>{{ __('No data available') }}</p></div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $homework->links() }}</div>
        </div>
    </div>
</div>
@endsection
