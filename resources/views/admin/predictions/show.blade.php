{{--
    واجهة تفاصيل تنبؤ الأداء الأكاديمي لطالب محدد
    تعرض تقرير تحليلي احترافي يتضمن:
    1. التشخيص العام
    2. المشكلات المكتشفة بالتفصيل
    3. التوصيات والحلول المقترحة
    4. بطاقات العوامل الأربعة
    5. سجل التنبيهات المرسلة
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-brain"></i> {{ __('تفاصيل التنبؤ') }}
@endsection

@section('content')

{{-- ═══ بطاقة الطالب والمؤشر ═══ --}}
<div class="card" style="margin-bottom: 20px; border-right: 5px solid {{ $prediction->risk_color }}; overflow: hidden;">
    <div class="card-body" style="padding: 0;">
        <div style="display: flex; flex-wrap: wrap;">
            {{-- القسم الأيسر: مؤشر الخطر --}}
            <div style="background: linear-gradient(135deg, {{ $prediction->risk_color }}22, {{ $prediction->risk_color }}08); padding: 24px; display: flex; flex-direction: column; align-items: center; justify-content: center; min-width: 160px;">
                <div style="width: 110px; height: 110px; border-radius: 50%; border: 8px solid {{ $prediction->risk_color }}; display: flex; align-items: center; justify-content: center; background: white;">
                    <span style="font-size: 1.8rem; font-weight: 800; color: {{ $prediction->risk_color }};">{{ $prediction->risk_score }}%</span>
                </div>
                <div style="margin-top: 10px;">
                    <span style="padding: 5px 18px; border-radius: 20px; font-size: 0.85rem; font-weight: 700; color: white; background: {{ $prediction->risk_color }};">
                        <i class="fas {{ $prediction->risk_icon }}"></i>
                        @switch($prediction->risk_level)
                            @case('critical') مستوى حرج @break
                            @case('high') خطر عالي @break
                            @case('medium') خطر متوسط @break
                            @default خطر منخفض
                        @endswitch
                    </span>
                </div>
            </div>

            {{-- القسم الأيمن: معلومات الطالب --}}
            <div style="flex: 1; padding: 24px; display: flex; flex-direction: column; justify-content: center;">
                <h3 style="margin: 0 0 8px; font-size: 1.25rem; font-weight: 700;">{{ $prediction->student->full_name_ar ?? '-' }}</h3>
                <div style="display: flex; flex-wrap: wrap; gap: 16px; color: #64748b; font-size: 0.9rem;">
                    <span><i class="fas fa-school" style="color: #667eea;"></i> {{ $prediction->student->schoolClass->{'name_'.app()->getLocale()} ?? '-' }} / {{ $prediction->student->section->section_name ?? '-' }}</span>
                    <span><i class="fas fa-book" style="color: #f59e0b;"></i> {{ $prediction->subject->name_ar ?? 'تحليل عام' }}</span>
                    <span><i class="fas fa-calendar" style="color: #10b981;"></i> الفصل {{ $prediction->semester }} - {{ $prediction->academic_year }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══ التقرير التحليلي الاحترافي ═══ --}}
@if($prediction->prediction_text)
    @php
        // تقسيم النص إلى أقسامه الثلاثة
        $fullText = $prediction->prediction_text;
        $sections = preg_split('/\n\n(?=📋|🔍|💡)/', $fullText);
    @endphp

    @foreach($sections as $section)
        @php
            $section = trim($section);
            if (empty($section)) continue;

            // تحديد نوع القسم ولونه
            $sectionType = 'info';
            $sectionIcon = 'fa-info-circle';
            $sectionColor = '#3b82f6';
            $sectionBg = '#eff6ff';
            $sectionTitle = '';
            $sectionBody = $section;

            if (str_starts_with($section, '📋 التشخيص:')) {
                $sectionType = 'diagnosis';
                $sectionIcon = 'fa-stethoscope';
                $sectionColor = $prediction->risk_color;
                $sectionBg = $prediction->risk_level === 'critical' ? '#fef2f2' : ($prediction->risk_level === 'high' ? '#fffbeb' : ($prediction->risk_level === 'medium' ? '#eff6ff' : '#f0fdf4'));
                $sectionTitle = 'التشخيص';
                $sectionBody = trim(str_replace('📋 التشخيص:', '', $section));
            } elseif (str_starts_with($section, '🔍 المشكلات المكتشفة:')) {
                $sectionType = 'problems';
                $sectionIcon = 'fa-search';
                $sectionColor = '#ef4444';
                $sectionBg = '#fef2f2';
                $sectionTitle = 'المشكلات المكتشفة';
                $sectionBody = trim(str_replace('🔍 المشكلات المكتشفة:', '', $section));
            } elseif (str_starts_with($section, '💡 التوصيات والحلول المقترحة:')) {
                $sectionType = 'recommendations';
                $sectionIcon = 'fa-lightbulb';
                $sectionColor = '#10b981';
                $sectionBg = '#f0fdf4';
                $sectionTitle = 'التوصيات والحلول المقترحة';
                $sectionBody = trim(str_replace('💡 التوصيات والحلول المقترحة:', '', $section));
            }
        @endphp

        <div class="card" style="margin-bottom: 16px; border-right: 4px solid {{ $sectionColor }}; overflow: hidden;">
            {{-- عنوان القسم --}}
            <div class="card-header" style="background: {{ $sectionBg }}; border-bottom: 1px solid {{ $sectionColor }}22; padding: 14px 20px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 36px; height: 36px; border-radius: 50%; background: {{ $sectionColor }}; display: flex; align-items: center; justify-content: center;">
                        <i class="fas {{ $sectionIcon }}" style="color: white; font-size: 0.9rem;"></i>
                    </div>
                    <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: {{ $sectionColor }};">{{ $sectionTitle }}</h4>
                </div>
            </div>

            {{-- محتوى القسم --}}
            <div class="card-body" style="padding: 20px;">
                @if($sectionType === 'diagnosis')
                    {{-- التشخيص: عرض كفقرة واحدة --}}
                    <p style="font-size: 0.95rem; line-height: 1.85; color: #334155; margin: 0;">
                        {{ $sectionBody }}
                    </p>

                @elseif($sectionType === 'problems')
                    {{-- المشكلات: عرض كبطاقات منفصلة --}}
                    @php
                        $problemItems = array_filter(preg_split('/\n\n/', $sectionBody));
                    @endphp
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        @foreach($problemItems as $problem)
                            @php
                                $problem = trim($problem);
                                if (empty($problem)) continue;

                                // تحديد لون البطاقة حسب الأيقونة
                                $pColor = '#64748b';
                                $pBg = '#f8fafc';
                                if (str_contains($problem, '📉') || str_contains($problem, '⚠️') || str_contains($problem, '🚫') || str_contains($problem, '🔴')) {
                                    $pColor = '#dc2626'; $pBg = '#fef2f2';
                                } elseif (str_contains($problem, '🟡') || str_contains($problem, '⏰')) {
                                    $pColor = '#d97706'; $pBg = '#fffbeb';
                                } elseif (str_contains($problem, '📊')) {
                                    $pColor = '#2563eb'; $pBg = '#eff6ff';
                                } elseif (str_contains($problem, '✅')) {
                                    $pColor = '#059669'; $pBg = '#f0fdf4';
                                }

                                // فصل العنوان عن التفصيل
                                $parts = explode(':', $problem, 2);
                                $pTitle = trim($parts[0] ?? '');
                                $pDetail = trim($parts[1] ?? '');
                            @endphp
                            <div style="background: {{ $pBg }}; border-radius: 10px; padding: 14px 18px; border-right: 3px solid {{ $pColor }};">
                                <div style="font-weight: 700; color: {{ $pColor }}; margin-bottom: 4px; font-size: 0.9rem;">{{ $pTitle }}</div>
                                @if($pDetail)
                                    <p style="color: #475569; margin: 0; font-size: 0.88rem; line-height: 1.75;">{{ $pDetail }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>

                @elseif($sectionType === 'recommendations')
                    {{-- التوصيات: عرض كقائمة مرقمة --}}
                    @php
                        $recItems = array_filter(array_map('trim', explode("\n", $sectionBody)));
                    @endphp
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        @foreach($recItems as $idx => $rec)
                            @if(!empty($rec))
                                <div style="display: flex; align-items: flex-start; gap: 12px; padding: 12px 16px; background: #f0fdf4; border-radius: 10px; border-right: 3px solid #10b981;">
                                    <span style="background: #10b981; color: white; min-width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; margin-top: 2px;">{{ $idx + 1 }}</span>
                                    <p style="color: #334155; margin: 0; font-size: 0.88rem; line-height: 1.75;">{{ $rec }}</p>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endforeach
@endif

{{-- ═══ بطاقات العوامل الأربعة (المؤشرات الرقمية) ═══ --}}
@php $factors = $prediction->factors ?? []; @endphp

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; margin-bottom: 24px;">

    {{-- عامل 1: اتجاه الدرجات --}}
    @if(isset($factors['grade_trend']))
        @php $gt = $factors['grade_trend']; @endphp
        <div class="card" style="border-top: 3px solid #667eea;">
            <div class="card-body" style="padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #667eea22; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-chart-line" style="color: #667eea;"></i>
                        </div>
                        <strong style="font-size: 0.9rem;">اتجاه الدرجات</strong>
                    </div>
                    <span style="padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700; background: {{ $gt['risk'] > 50 ? '#fee2e2' : ($gt['risk'] > 25 ? '#fef3c7' : '#d1fae5') }}; color: {{ $gt['risk'] > 50 ? '#dc2626' : ($gt['risk'] > 25 ? '#d97706' : '#059669') }};">
                        {{ $gt['risk'] ?? 0 }}%
                    </span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 0.82rem; color: #475569;">
                    <div><span style="color: #94a3b8;">المتوسط:</span> <strong>{{ $gt['avg_percentage'] ?? '-' }}%</strong></div>
                    <div><span style="color: #94a3b8;">الدرجات:</span> <strong>{{ $gt['grade_count'] ?? 0 }}</strong></div>
                </div>
            </div>
        </div>
    @endif

    {{-- عامل 2: الحضور --}}
    @if(isset($factors['attendance']))
        @php $at = $factors['attendance']; @endphp
        <div class="card" style="border-top: 3px solid #10b981;">
            <div class="card-body" style="padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #10b98122; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-clipboard-check" style="color: #10b981;"></i>
                        </div>
                        <strong style="font-size: 0.9rem;">الحضور والغياب</strong>
                    </div>
                    <span style="padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700; background: {{ $at['risk'] > 50 ? '#fee2e2' : ($at['risk'] > 25 ? '#fef3c7' : '#d1fae5') }}; color: {{ $at['risk'] > 50 ? '#dc2626' : ($at['risk'] > 25 ? '#d97706' : '#059669') }};">
                        {{ $at['risk'] ?? 0 }}%
                    </span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 0.82rem; color: #475569;">
                    <div><span style="color: #94a3b8;">الحضور:</span> <strong>{{ $at['attendance_pct'] ?? '-' }}%</strong></div>
                    <div><span style="color: #94a3b8;">الغياب:</span> <strong>{{ $at['absent_days'] ?? 0 }} يوم</strong></div>
                    <div><span style="color: #94a3b8;">التأخر:</span> <strong>{{ $at['late_days'] ?? 0 }}</strong></div>
                    <div><span style="color: #94a3b8;">الإجمالي:</span> <strong>{{ $at['total_days'] ?? 0 }} يوم</strong></div>
                </div>
            </div>
        </div>
    @endif

    {{-- عامل 3: السلوك --}}
    @if(isset($factors['behavior']))
        @php $bh = $factors['behavior']; @endphp
        <div class="card" style="border-top: 3px solid #f59e0b;">
            <div class="card-body" style="padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #f59e0b22; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-shield" style="color: #f59e0b;"></i>
                        </div>
                        <strong style="font-size: 0.9rem;">السلوك المدرسي</strong>
                    </div>
                    <span style="padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700; background: {{ $bh['risk'] > 50 ? '#fee2e2' : ($bh['risk'] > 25 ? '#fef3c7' : '#d1fae5') }}; color: {{ $bh['risk'] > 50 ? '#dc2626' : ($bh['risk'] > 25 ? '#d97706' : '#059669') }};">
                        {{ $bh['risk'] ?? 0 }}%
                    </span>
                </div>
                <div style="font-size: 0.82rem; color: #475569;">
                    <span style="color: #94a3b8;">سلوكيات سلبية:</span> <strong>{{ $bh['negative_count'] ?? 0 }}</strong>
                </div>
            </div>
        </div>
    @endif

    {{-- عامل 4: المقارنة بالصف --}}
    @if(isset($factors['class_comparison']))
        @php $cc = $factors['class_comparison']; @endphp
        <div class="card" style="border-top: 3px solid #3b82f6;">
            <div class="card-body" style="padding: 16px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 32px; height: 32px; border-radius: 8px; background: #3b82f622; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-users" style="color: #3b82f6;"></i>
                        </div>
                        <strong style="font-size: 0.9rem;">المقارنة بالصف</strong>
                    </div>
                    <span style="padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 700; background: {{ $cc['risk'] > 50 ? '#fee2e2' : ($cc['risk'] > 25 ? '#fef3c7' : '#d1fae5') }}; color: {{ $cc['risk'] > 50 ? '#dc2626' : ($cc['risk'] > 25 ? '#d97706' : '#059669') }};">
                        {{ $cc['risk'] ?? 0 }}%
                    </span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 0.82rem; color: #475569;">
                    <div><span style="color: #94a3b8;">الطالب:</span> <strong>{{ $cc['student_avg'] ?? '-' }}%</strong></div>
                    <div><span style="color: #94a3b8;">الصف:</span> <strong>{{ $cc['class_avg'] ?? '-' }}%</strong></div>
                    <div style="grid-column: span 2;">
                        <span style="color: #94a3b8;">الفرق:</span>
                        <strong style="color: {{ ($cc['difference'] ?? 0) < 0 ? '#dc2626' : '#059669' }};">
                            {{ ($cc['difference'] ?? 0) > 0 ? '+' : '' }}{{ $cc['difference'] ?? 0 }}%
                        </strong>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- ═══ سجل التنبيهات المرسلة ═══ --}}
@if($prediction->alerts && $prediction->alerts->count() > 0)
    <div class="card" style="margin-bottom: 20px;">
        <div class="card-header">
            <i class="fas fa-bell"></i> التنبيهات المرسلة ({{ $prediction->alerts->count() }})
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>المعلم / المسؤول</th>
                        <th>النوع</th>
                        <th>الحالة</th>
                        <th>تاريخ الإرسال</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($prediction->alerts as $alert)
                        <tr>
                            <td>{{ $alert->user->name ?? '-' }}</td>
                            <td>{{ $alert->type }}</td>
                            <td>
                                @if($alert->is_read)
                                    <span style="color: #10b981;"><i class="fas fa-check-circle"></i> مقروء</span>
                                @else
                                    <span style="color: #f59e0b;"><i class="fas fa-clock"></i> غير مقروء</span>
                                @endif
                            </td>
                            <td>{{ $alert->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- ═══ قسم الإجراءات والمتابعة ═══ --}}
<div class="card" style="margin-bottom: 20px; border-right: 4px solid {{ $prediction->status_color ?? '#3b82f6' }};">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-clipboard-list"></i>
            <strong>الإجراءات والمتابعة</strong>
        </div>
        {{-- شارة حالة المتابعة --}}
        <span style="padding: 5px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; color: white; background: {{ $prediction->status_color ?? '#3b82f6' }};">
            <i class="fas {{ $prediction->status_icon ?? 'fa-clock' }}"></i>
            {{ $prediction->status_label ?? 'جديد' }}
        </span>
    </div>
    <div class="card-body">

        @if(!$prediction->is_acknowledged)
            {{-- ═══ نموذج تأكيد الاطلاع (يظهر فقط إذا لم يتم التأكيد بعد) ═══ --}}
            <form action="{{ route('admin.predictions.acknowledge', $prediction) }}" method="POST">
                @csrf
                <h5 style="margin: 0 0 16px; font-weight: 700; color: #334155;">
                    <i class="fas fa-pen-fancy" style="color: #667eea;"></i> تأكيد الاطلاع وتسجيل الإجراء
                </h5>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                    {{-- ملاحظات المعلم --}}
                    <div class="form-group" style="grid-column: span 2;">
                        <label style="font-weight: 600; font-size: 0.9rem;"><i class="fas fa-comment-medical" style="color: #3b82f6;"></i> ملاحظاتك حول حالة الطالب <small class="text-muted">(اختياري)</small></label>
                        <textarea name="teacher_notes" class="form-control" rows="3" placeholder="اكتب ملاحظاتك هنا... مثال: الطالب يعاني من صعوبة في الفهم، تم التواصل معه شخصياً...">{{ old('teacher_notes') }}</textarea>
                    </div>

                    {{-- الإجراء المتخذ --}}
                    <div class="form-group">
                        <label style="font-weight: 600; font-size: 0.9rem;"><i class="fas fa-hand-holding-medical" style="color: #10b981;"></i> الإجراء المتخذ</label>
                        <select name="action_taken" class="form-control">
                            <option value="">اختر الإجراء...</option>
                            <option value="extra_classes">تخصيص حصص تقوية إضافية</option>
                            <option value="parent_meeting">عقد اجتماع مع ولي الأمر</option>
                            <option value="counselor_referral">إحالة للمرشد الطلابي</option>
                            <option value="peer_tutoring">تفعيل التعلم بالأقران</option>
                            <option value="personal_follow_up">متابعة شخصية من المعلم</option>
                            <option value="study_plan">وضع خطة دراسية فردية</option>
                            <option value="behavior_plan">وضع خطة تعديل سلوك</option>
                            <option value="monitoring">مراقبة مستمرة فقط</option>
                            <option value="other">إجراء آخر</option>
                        </select>
                    </div>

                    {{-- تاريخ المراجعة القادم --}}
                    <div class="form-group">
                        <label style="font-weight: 600; font-size: 0.9rem;"><i class="fas fa-calendar-check" style="color: #f59e0b;"></i> تاريخ المراجعة القادم</label>
                        <input type="date" name="follow_up_date" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('follow_up_date', date('Y-m-d', strtotime('+2 weeks'))) }}">
                        <small class="text-muted">موعد إعادة تقييم حالة الطالب</small>
                    </div>
                </div>

                {{-- خيار إشعار ولي الأمر --}}
                <div style="margin-top: 16px; padding: 14px; background: #eff6ff; border-radius: 10px; border-right: 3px solid #3b82f6;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin: 0;">
                        <input type="checkbox" name="notify_parent" value="1" style="width: 18px; height: 18px;">
                        <div>
                            <strong style="font-size: 0.9rem;"><i class="fas fa-envelope" style="color: #3b82f6;"></i> إرسال إشعار لولي الأمر</strong>
                            <p style="margin: 2px 0 0; font-size: 0.82rem; color: #64748b;">سيتم إرسال إشعار يُفيد بأن المدرسة تتابع أداء الطالب وتعمل على دعمه.</p>
                        </div>
                    </label>
                </div>

                <div style="margin-top: 16px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-success" style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-check-circle"></i>
                        تأكيد الاطلاع وبدء المتابعة
                    </button>
                </div>
            </form>

        @else
            {{-- ═══ معلومات التأكيد (بعد تأكيد الاطلاع) ═══ --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px;">
                {{-- من اطلع --}}
                <div style="padding: 12px; background: #f0fdf4; border-radius: 10px;">
                    <small style="color: #64748b;">تم الاطلاع بواسطة</small>
                    <div style="font-weight: 700; font-size: 0.95rem;">
                        <i class="fas fa-user-check" style="color: #10b981;"></i>
                        {{ $prediction->acknowledgedByUser->name ?? '-' }}
                    </div>
                    <small style="color: #94a3b8;">{{ $prediction->acknowledged_at ? $prediction->acknowledged_at->format('Y-m-d H:i') : '-' }}</small>
                </div>

                {{-- الإجراء المتخذ --}}
                @if($prediction->action_taken)
                    @php
                        $actionLabels = [
                            'extra_classes' => 'حصص تقوية إضافية',
                            'parent_meeting' => 'اجتماع مع ولي الأمر',
                            'counselor_referral' => 'إحالة للمرشد الطلابي',
                            'peer_tutoring' => 'تعلم بالأقران',
                            'personal_follow_up' => 'متابعة شخصية',
                            'study_plan' => 'خطة دراسية فردية',
                            'behavior_plan' => 'خطة تعديل سلوك',
                            'monitoring' => 'مراقبة مستمرة',
                            'other' => 'إجراء آخر',
                        ];
                    @endphp
                    <div style="padding: 12px; background: #eff6ff; border-radius: 10px;">
                        <small style="color: #64748b;">الإجراء المتخذ</small>
                        <div style="font-weight: 700; font-size: 0.95rem;">
                            <i class="fas fa-hand-holding-medical" style="color: #3b82f6;"></i>
                            {{ $actionLabels[$prediction->action_taken] ?? $prediction->action_taken }}
                        </div>
                    </div>
                @endif

                {{-- تاريخ المراجعة --}}
                @if($prediction->follow_up_date)
                    <div style="padding: 12px; background: {{ $prediction->follow_up_date->isPast() ? '#fef2f2' : '#fffbeb' }}; border-radius: 10px;">
                        <small style="color: #64748b;">موعد المراجعة القادم</small>
                        <div style="font-weight: 700; font-size: 0.95rem;">
                            <i class="fas fa-calendar-check" style="color: {{ $prediction->follow_up_date->isPast() ? '#dc2626' : '#f59e0b' }};"></i>
                            {{ $prediction->follow_up_date->format('Y-m-d') }}
                            @if($prediction->follow_up_date->isPast())
                                <small style="color: #dc2626;">(متأخر)</small>
                            @else
                                <small style="color: #64748b;">(بعد {{ $prediction->follow_up_date->diffForHumans() }})</small>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- حالة إشعار ولي الأمر --}}
                <div style="padding: 12px; background: {{ $prediction->parent_notified ? '#f0fdf4' : '#f8fafc' }}; border-radius: 10px;">
                    <small style="color: #64748b;">إشعار ولي الأمر</small>
                    <div style="font-weight: 700; font-size: 0.95rem;">
                        @if($prediction->parent_notified)
                            <i class="fas fa-check-circle" style="color: #10b981;"></i> تم الإشعار
                            <small style="color: #94a3b8;">{{ $prediction->parent_notified_at ? $prediction->parent_notified_at->format('Y-m-d') : '' }}</small>
                        @else
                            <i class="fas fa-times-circle" style="color: #94a3b8;"></i> لم يُرسل بعد
                        @endif
                    </div>
                </div>
            </div>

            {{-- ملاحظات المعلم --}}
            @if($prediction->teacher_notes)
                <div style="padding: 14px; background: #f8fafc; border-radius: 10px; border-right: 3px solid #667eea; margin-bottom: 16px;">
                    <small style="color: #64748b; display: block; margin-bottom: 4px;"><i class="fas fa-comment"></i> ملاحظات المعلم:</small>
                    <p style="margin: 0; color: #334155; line-height: 1.7; white-space: pre-line;">{{ $prediction->teacher_notes }}</p>
                </div>
            @endif

            {{-- ═══ إرسال إشعار مخصص لولي الأمر ═══ --}}
            <div style="margin-bottom: 16px; padding: 16px; background: #f0f9ff; border-radius: 12px; border: 1px dashed #93c5fd;">
                <h6 style="margin: 0 0 12px; font-weight: 700; color: #1e40af;">
                    <i class="fas fa-paper-plane" style="color: #3b82f6;"></i> إرسال إشعار لولي الأمر
                </h6>
                <form action="{{ route('admin.predictions.notify-parent', $prediction) }}" method="POST">
                    @csrf
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                        {{-- نوع الإشعار --}}
                        <div class="form-group" style="margin-bottom: 0;">
                            <label style="font-size: 0.82rem; font-weight: 600;">نوع الإشعار:</label>
                            <select name="notification_type" class="form-control" id="notifType" onchange="updateNotifPreset()">
                                <option value="success">✅ إيجابي (تشجيع/إشادة)</option>
                                <option value="info">ℹ️ إعلامي (متابعة عامة)</option>
                                <option value="warning">⚠️ تنبيهي (يحتاج انتباه)</option>
                            </select>
                        </div>
                        {{-- عنوان الإشعار --}}
                        <div class="form-group" style="margin-bottom: 0; grid-column: span 1;">
                            <label style="font-size: 0.82rem; font-weight: 600;">عنوان الإشعار:</label>
                            <input type="text" name="notification_title" id="notifTitle" class="form-control" required
                                   value="تحسّن ملحوظ في أداء الطالب: {{ $prediction->student->full_name_ar ?? '' }}">
                        </div>
                    </div>
                    <div class="form-group" style="margin: 12px 0 0;">
                        <label style="font-size: 0.82rem; font-weight: 600;">نص الرسالة:</label>
                        <textarea name="notification_message" id="notifMessage" class="form-control" rows="3" required>نُسعد بإبلاغكم بأن الطالب/ة {{ $prediction->student->full_name_ar ?? '' }} أظهر/ت تحسّناً في مادة {{ $prediction->subject->name_ar ?? '' }}. نشكركم على متابعتكم ودعمكم المستمر. مع تحيات إدارة المدرسة.</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm" style="margin-top: 10px; display: flex; align-items: center; gap: 6px;">
                        <i class="fas fa-paper-plane"></i> إرسال الإشعار لولي الأمر
                    </button>
                </form>
            </div>

            {{-- ═══ تحديث الحالة ═══ --}}
            <div style="display: flex; flex-wrap: wrap; gap: 10px; padding-top: 16px; border-top: 1px solid #e5e7eb;">
                {{-- تغيير الحالة --}}
                <form action="{{ route('admin.predictions.update-status', $prediction) }}" method="POST" style="display: flex; align-items: flex-end; gap: 8px;">
                    @csrf
                    <div class="form-group" style="margin-bottom: 0;">
                        <label style="font-size: 0.8rem; font-weight: 600;">تغيير الحالة:</label>
                        <select name="status" class="form-control" style="min-width: 160px;">
                            <option value="new" {{ $prediction->status === 'new' ? 'selected' : '' }}>🔵 جديد</option>
                            <option value="under_review" {{ $prediction->status === 'under_review' ? 'selected' : '' }}>🟡 قيد المعالجة</option>
                            <option value="resolved" {{ $prediction->status === 'resolved' ? 'selected' : '' }}>🟢 تمت المعالجة</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0; flex: 1;">
                        <input type="text" name="resolution_note" class="form-control" placeholder="ملاحظة عند تغيير الحالة (اختياري)">
                    </div>
                    <button type="submit" class="btn btn-warning" style="white-space: nowrap;">
                        <i class="fas fa-exchange-alt"></i> تحديث
                    </button>
                </form>
            </div>

            {{-- ═══ إضافة ملاحظة متابعة ═══ --}}
            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #e5e7eb;">
                <form action="{{ route('admin.predictions.follow-up-note', $prediction) }}" method="POST" style="display: flex; gap: 8px; align-items: flex-end;">
                    @csrf
                    <div class="form-group" style="margin-bottom: 0; flex: 1;">
                        <label style="font-size: 0.8rem; font-weight: 600;"><i class="fas fa-sticky-note"></i> إضافة ملاحظة متابعة:</label>
                        <input type="text" name="note" class="form-control" required placeholder="مثال: تم التواصل مع ولي الأمر وتحسن مستوى الطالب...">
                    </div>
                    <button type="submit" class="btn btn-info" style="white-space: nowrap;">
                        <i class="fas fa-plus"></i> إضافة
                    </button>
                </form>
            </div>

            {{-- ═══ سجل ملاحظات المتابعة (Timeline) ═══ --}}
            @if($prediction->follow_up_notes && count($prediction->follow_up_notes) > 0)
                <div style="margin-top: 20px;">
                    <h6 style="font-weight: 700; color: #475569; margin-bottom: 12px;">
                        <i class="fas fa-stream"></i> سجل المتابعة ({{ count($prediction->follow_up_notes) }})
                    </h6>
                    <div style="border-right: 3px solid #e5e7eb; padding-right: 20px; margin-right: 10px;">
                        @foreach(array_reverse($prediction->follow_up_notes) as $fnote)
                            @php
                                $noteTypeColors = [
                                    'under_review' => '#f59e0b',
                                    'resolved' => '#10b981',
                                    'follow_up' => '#3b82f6',
                                    'new' => '#94a3b8',
                                    'parent_notification' => '#8b5cf6',
                                ];
                                $noteTypeLabels = [
                                    'under_review' => 'تحويل لقيد المعالجة',
                                    'resolved' => 'تمت المعالجة',
                                    'follow_up' => 'ملاحظة متابعة',
                                    'new' => 'إعادة فتح',
                                    'parent_notification' => 'إشعار ولي أمر',
                                ];
                                $nColor = $noteTypeColors[$fnote['type'] ?? 'follow_up'] ?? '#3b82f6';
                                $nLabel = $noteTypeLabels[$fnote['type'] ?? 'follow_up'] ?? 'ملاحظة';
                            @endphp
                            <div style="position: relative; padding: 12px 0 16px; border-bottom: 1px dashed #f1f5f9;">
                                {{-- نقطة الـ Timeline --}}
                                <div style="position: absolute; right: -28px; top: 14px; width: 12px; height: 12px; border-radius: 50%; background: {{ $nColor }}; border: 2px solid white; box-shadow: 0 0 0 2px {{ $nColor }}33;"></div>
                                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                                    <span style="padding: 2px 8px; border-radius: 10px; font-size: 0.7rem; font-weight: 600; color: white; background: {{ $nColor }};">{{ $nLabel }}</span>
                                    <small style="color: #94a3b8;">{{ $fnote['created_at'] ?? '-' }} • {{ $fnote['user_name'] ?? '-' }}</small>
                                </div>
                                <p style="margin: 0; color: #334155; font-size: 0.88rem; line-height: 1.6;">{{ $fnote['note'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

{{-- ═══ أزرار التنقل ═══ --}}
<div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px;">
    <a href="{{ route('admin.predictions.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-right"></i> العودة للقائمة
    </a>
    <form action="{{ route('admin.predictions.analyze-student', $prediction->student_id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-sync-alt"></i> إعادة التحليل
        </button>
    </form>
</div>

{{-- سكريبت تحديث الرسائل الجاهزة حسب نوع الإشعار --}}
<script>
function updateNotifPreset() {
    var type = document.getElementById('notifType').value;
    var title = document.getElementById('notifTitle');
    var msg = document.getElementById('notifMessage');
    var studentName = '{{ $prediction->student->full_name_ar ?? "" }}';
    var subjectName = '{{ $prediction->subject->name_ar ?? "" }}';

    if (type === 'success') {
        title.value = 'تحسّن ملحوظ في أداء الطالب: ' + studentName;
        msg.value = 'نُسعد بإبلاغكم بأن الطالب/ة ' + studentName + ' أظهر/ت تحسّناً في مادة ' + subjectName + '. نشكركم على متابعتكم ودعمكم المستمر. مع تحيات إدارة المدرسة.';
    } else if (type === 'info') {
        title.value = 'متابعة أداء الطالب: ' + studentName;
        msg.value = 'نُحيطكم علماً بأن المدرسة تتابع أداء الطالب/ة ' + studentName + ' في مادة ' + subjectName + '. نعمل مع فريقنا التعليمي على تقديم الدعم اللازم. نرجو التواصل مع إدارة المدرسة لمزيد من التفاصيل.';
    } else if (type === 'warning') {
        title.value = 'تنبيه بشأن أداء الطالب: ' + studentName;
        msg.value = 'نودّ إبلاغكم بأن الطالب/ة ' + studentName + ' يحتاج لمزيد من الاهتمام والمتابعة في مادة ' + subjectName + '. نأمل التعاون معنا من خلال متابعة المذاكرة والواجبات في المنزل. نرجو التواصل مع معلم المادة أو إدارة المدرسة.';
    }
}
</script>
@endsection
