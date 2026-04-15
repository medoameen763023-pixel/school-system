@extends('layouts.app')
@section('header', __('Quizzes'))

@section('content')
<!--
    واجهة قائمة الاختبارات القصيرة للطالب (Student Quizzes)
    تعرض للطالب الاختبارات القصيرة المتاحة (العنوان، المادة، المدة) مع زر لعرض تفاصيل كل اختبار.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-question-circle" style="margin-inline-end: 8px; color: #8b5cf6;"></i> {{ __('Quizzes') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Time Limit') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($quizzes as $quiz)
                        <tr>
                            <td><strong>{{ $quiz->title }}</strong></td>
                            <td>{{ $quiz->subject->name_ar ?? '-' }}</td>
                            <td><span class="badge" style="background: rgba(139,92,246,0.1); color: #8b5cf6; padding: 4px 12px; border-radius: 8px;"><i class="fas fa-clock" style="margin-inline-end: 4px;"></i> {{ $quiz->duration_minutes ?? '-' }} {{ __('Minutes') }}</span></td>
                            <td>
                                <div class="crud-actions">
                                    <a href="{{ route('student.quizzes.show', $quiz) }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> {{ __('View') }}</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">
                            <div class="crud-empty"><i class="fas fa-question-circle"></i><p>{{ __('No data available') }}</p></div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $quizzes->links() }}</div>
        </div>
    </div>
</div>
@endsection
