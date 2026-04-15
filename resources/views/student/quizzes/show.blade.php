@extends('layouts.app')
@section('header', __('Quizzes') . ' - ' . $quiz->title)

@section('content')
<!--
    واجهة تفاصيل الاختبار القصير (Quiz Details)
    تعرض للطالب تفاصيل الاختبار (المادة، المدة، الوصف) مع عرض الأسئلة وخيارات الإجابة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-question-circle" style="margin-inline-end: 8px; color: #8b5cf6;"></i> {{ $quiz->title }}</span>
            <a href="{{ route('student.quizzes.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-right"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <div style="display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; background: rgba(99,102,241,0.06); border-radius: 10px; border: 1px solid rgba(99,102,241,0.1);">
                    <i class="fas fa-book" style="color: #6366f1;"></i>
                    <div><small style="color: #94a3b8;">{{ __('Subject') }}</small><div style="font-weight: 600;">{{ $quiz->subject->name_ar ?? '-' }}</div></div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px; padding: 10px 16px; background: rgba(245,158,11,0.06); border-radius: 10px; border: 1px solid rgba(245,158,11,0.1);">
                    <i class="fas fa-clock" style="color: #f59e0b;"></i>
                    <div><small style="color: #94a3b8;">{{ __('Time Limit') }}</small><div style="font-weight: 600;">{{ $quiz->duration_minutes ?? '-' }} {{ __('Minutes') }}</div></div>
                </div>
            </div>

            @if($quiz->description)
                <p style="color: var(--dp-text-secondary, #64748b); line-height: 1.8; margin-bottom: 20px;">{{ $quiz->description }}</p>
            @endif

            @if($quiz->questions && count($quiz->questions))
                <hr style="border-color: var(--dp-border, #e2e8f0); margin: 20px 0;">
                @foreach($quiz->questions as $i => $question)
                    <div style="margin-bottom: 16px; padding: 16px; background: var(--dp-surface-hover, #f8fafc); border-radius: 12px; border: 1px solid var(--dp-border, #e2e8f0);">
                        <strong style="color: var(--dp-text, #334155);">{{ $i + 1 }}. {{ $question['text'] ?? '' }}</strong>
                        @if(!empty($question['options']))
                        <ul style="margin-top: 10px; padding-inline-start: 20px;">
                            @foreach($question['options'] as $opt)
                                <li style="padding: 4px 0; color: var(--dp-text-secondary, #64748b);">{{ $opt }}</li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="crud-empty"><i class="fas fa-clipboard-check"></i><p>{{ __('No data available') }}</p></div>
            @endif
        </div>
    </div>
</div>
@endsection
