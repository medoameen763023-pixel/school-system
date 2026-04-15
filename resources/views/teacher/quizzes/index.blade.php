@extends('layouts.app')
@section('header', __('Quizzes'))

@section('content')
<!--
    واجهة قائمة الاختبارات القصيرة (Teacher Quizzes)
    تعرض للمعلم الاختبارات القصيرة التي أنشأها (العنوان، المادة، الفصل، المدة) مع إمكانية الحذف.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-question-circle"></i> {{ __('Quizzes') }}</h3>
        <a href="{{ route('teacher.quizzes.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Class') }}</th><th>{{ __('Time Limit') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @forelse($quizzes as $quiz)
                    <tr>
                        <td>{{ $quiz->title }}</td>
                        <td>{{ $quiz->subject->name_ar ?? '-' }}</td>
                        <td>{{ $quiz->schoolClass->name_ar ?? '-' }}</td>
                        <td>{{ $quiz->duration_minutes ?? '-' }} {{ __('Minutes') }}</td>
                        <td>
                            <form method="POST" action="{{ route('teacher.quizzes.destroy', $quiz) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $quizzes->links() }}
    </div>
</div>
</div>

@endsection
