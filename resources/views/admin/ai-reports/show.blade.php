{{--
    عرض تقرير ذكي واحد
    يعرض التقرير بالكامل مع النص التحليلي والبيانات المُهيكلة.
    يحتوي على زر طباعة يستخدم inlinePrint().
--}}
@extends('layouts.app')
@section('header', __('عرض التقرير الذكي'))

@section('content')
<div class="ultra-container">

    {{-- ═══ شريط الأدوات ═══ --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
        <a href="{{ route('admin.ai-reports.index') }}" style="color: #6366f1; text-decoration: none; font-weight: 600;">
            <i class="fas fa-arrow-right"></i> {{ __('العودة للتقارير') }}
        </a>
        <button onclick="inlinePrint('{{ route('admin.ai-reports.print', $report) }}')" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; cursor: pointer; font-weight: 600; font-size: 0.95rem;">
            <i class="fas fa-print"></i> {{ __('طباعة التقرير') }}
        </button>
    </div>

    {{-- ═══ معلومات التقرير ═══ --}}
    <div class="card" style="border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
        <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 20px 24px;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <h3 style="margin: 0; font-size: 1.2rem;">
                    @if($report->type === 'student')
                        <i class="fas fa-user-graduate"></i> {{ __('تقرير أداء الطالب') }}: {{ $report->student->full_name_ar ?? '' }}
                    @elseif($report->type === 'class')
                        <i class="fas fa-users"></i> {{ __('تقرير أداء الصف') }}: {{ $report->schoolClass->name_ar ?? '' }} - {{ $report->section->name ?? '' }}
                    @else
                        <i class="fas fa-building"></i> {{ __('الملخص التنفيذي لأداء المدرسة') }}
                    @endif
                </h3>
                <div style="font-size: 0.85rem; opacity: 0.9;">
                    <span><i class="fas fa-calendar"></i> {{ $report->month }}</span>
                    <span style="margin-inline-start: 12px;"><i class="fas fa-clock"></i> {{ $report->created_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ التحليل والتوصيات (بهوية المدرسة) ═══ --}}
    <div class="card" style="border-radius: 16px; overflow: hidden; margin-bottom: 24px; border: 2px solid #1a5276;">
        <div style="background: #1a5276; color: white; padding: 14px 24px;">
            <h4 style="margin: 0; font-size: 1.05rem;"><i class="fas fa-chart-line"></i> {{ __('التحليل والتوصيات') }}</h4>
        </div>
        <div style="padding: 24px; background: #fafbfd;">
            <div style="white-space: pre-wrap; line-height: 1.9; font-size: 0.95rem; font-family: 'Tajawal', 'Segoe UI', sans-serif; direction: rtl; color: #333;">{{ $report->narrative }}</div>
        </div>
    </div>

    {{-- ═══ البيانات المُفصّلة (حسب نوع التقرير) ═══ --}}
    @if($report->type === 'student' && !empty($report->content['subject_grades']))
        <div class="card" style="border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div class="card-header" style="padding: 16px 24px; border-bottom: 1px solid var(--border-color, #e2e8f0);">
                <h4 style="margin: 0;"><i class="fas fa-chart-bar"></i> {{ __('تفاصيل الدرجات') }}</h4>
            </div>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: var(--bg-secondary, #f8fafc);">
                            <th style="padding: 12px 16px; text-align: right;">{{ __('المادة') }}</th>
                            <th style="padding: 12px 16px; text-align: center;">{{ __('النسبة') }}</th>
                            <th style="padding: 12px 16px; text-align: center;">{{ __('التقدير') }}</th>
                            <th style="padding: 12px 16px; text-align: center;">{{ __('الاتجاه') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report->content['subject_grades'] as $subjectId => $sg)
                            <tr style="border-bottom: 1px solid var(--border-color, #e2e8f0);">
                                <td style="padding: 12px 16px; font-weight: 600;">{{ $sg['name'] }}</td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    <div style="background: {{ $sg['percentage'] >= 80 ? '#dcfce7' : ($sg['percentage'] >= 60 ? '#fef3c7' : '#fee2e2') }}; color: {{ $sg['percentage'] >= 80 ? '#16a34a' : ($sg['percentage'] >= 60 ? '#d97706' : '#dc2626') }}; padding: 4px 12px; border-radius: 8px; font-weight: 700; display: inline-block;">
                                        {{ $sg['percentage'] }}%
                                    </div>
                                </td>
                                <td style="padding: 12px 16px; text-align: center;">{{ $sg['rating'] }}</td>
                                <td style="padding: 12px 16px; text-align: center;">
                                    @php $trend = $report->content['trends'][$subjectId] ?? null; @endphp
                                    @if($trend && $trend['direction'] === 'improving')
                                        <span style="color: #16a34a;"><i class="fas fa-arrow-up"></i> +{{ $trend['change_percent'] }}%</span>
                                    @elseif($trend && $trend['direction'] === 'declining')
                                        <span style="color: #dc2626;"><i class="fas fa-arrow-down"></i> {{ $trend['change_percent'] }}%</span>
                                    @else
                                        <span style="color: #94a3b8;">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- ═══ إحصائيات الحضور (لتقرير الطالب) ═══ --}}
    @if($report->type === 'student' && !empty($report->content['attendance']))
        @php $att = $report->content['attendance']; @endphp
        <div class="card" style="border-radius: 16px; overflow: hidden; margin-bottom: 24px;">
            <div class="card-header" style="padding: 16px 24px; border-bottom: 1px solid var(--border-color, #e2e8f0);">
                <h4 style="margin: 0;"><i class="fas fa-calendar-check"></i> {{ __('إحصائيات الحضور') }}</h4>
            </div>
            <div class="card-body" style="padding: 24px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 16px;">
                    <div style="text-align: center; padding: 16px; background: #f0fdf4; border-radius: 12px;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: #16a34a;">{{ $att['present'] }}</div>
                        <div style="font-size: 0.8rem; color: #6b7280; margin-top: 4px;">{{ __('حاضر') }}</div>
                    </div>
                    <div style="text-align: center; padding: 16px; background: #fef2f2; border-radius: 12px;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: #dc2626;">{{ $att['absent'] }}</div>
                        <div style="font-size: 0.8rem; color: #6b7280; margin-top: 4px;">{{ __('غائب') }}</div>
                    </div>
                    <div style="text-align: center; padding: 16px; background: #fef3c7; border-radius: 12px;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: #d97706;">{{ $att['late'] }}</div>
                        <div style="font-size: 0.8rem; color: #6b7280; margin-top: 4px;">{{ __('متأخر') }}</div>
                    </div>
                    <div style="text-align: center; padding: 16px; background: #eff6ff; border-radius: 12px;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: #3b82f6;">{{ $att['percentage'] }}%</div>
                        <div style="font-size: 0.8rem; color: #6b7280; margin-top: 4px;">{{ __('نسبة الحضور') }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
