{{-- 
    واجهة لوحة التنبؤ بالأداء الأكاديمي (Academic Performance Predictions Dashboard)
    تعرض الطلاب مجمّعين مع قوائم منسدلة لعرض مواد كل طالب.
    كل طالب يظهر كصف واحد قابل للطي يعرض تفاصيل مواده عند الضغط عليه.
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-brain"></i> {{ __('التنبؤ بالأداء الأكاديمي') }}
@endsection

@section('content')

{{-- ═══ بطاقات الإحصائيات السريعة ═══ --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 16px; margin-bottom: 24px;">
    {{-- بطاقة: عدد الطلاب --}}
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['students_count'] ?? 0 }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">طالب مُحلّل</div>
        <i class="fas fa-users" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- بطاقة: إجمالي التنبؤات --}}
    <div style="background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['total'] }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">إجمالي التنبؤات</div>
        <i class="fas fa-chart-line" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- بطاقة: حالة حرجة --}}
    <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['critical'] }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">حالة حرجة ⚠️</div>
        <i class="fas fa-exclamation-triangle" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- بطاقة: خطر عالي --}}
    <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['high'] }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">خطر عالي 🔴</div>
        <i class="fas fa-exclamation-circle" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- بطاقة: خطر متوسط --}}
    <div style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['medium'] }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">خطر متوسط 🟡</div>
        <i class="fas fa-info-circle" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- بطاقة: تحتاج متابعة --}}
    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $stats['unacknowledged'] }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">تحتاج متابعة</div>
        <i class="fas fa-bell" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>
</div>

{{-- ═══ شريط الأدوات ═══ --}}
<div class="card" style="margin-bottom: 20px;">
    <div class="card-body" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
        {{-- زر تشغيل التحليل --}}
        <form action="{{ route('admin.predictions.run') }}" method="POST" onsubmit="return confirm('هل تريد تشغيل تحليل الأداء لجميع الطلاب؟ قد يستغرق بعض الوقت.')">
            @csrf
            <button type="submit" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-play-circle"></i>
                تشغيل التحليل الكامل
            </button>
        </form>

        {{-- فلاتر التصفية --}}
        <form method="GET" action="{{ route('admin.predictions.index') }}" style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
            {{-- تصفية حسب مستوى الخطر --}}
            <div class="form-group" style="margin-bottom: 0;">
                <select name="risk_level" class="form-control" onchange="this.form.submit()">
                    <option value="">كل المستويات</option>
                    <option value="critical" {{ request('risk_level') == 'critical' ? 'selected' : '' }}>⚠️ حرج</option>
                    <option value="high" {{ request('risk_level') == 'high' ? 'selected' : '' }}>🔴 عالي</option>
                    <option value="medium" {{ request('risk_level') == 'medium' ? 'selected' : '' }}>🟡 متوسط</option>
                    <option value="low" {{ request('risk_level') == 'low' ? 'selected' : '' }}>🟢 منخفض</option>
                </select>
            </div>

            {{-- تصفية حسب الصف --}}
            <div class="form-group" style="margin-bottom: 0;">
                <select name="class_id" class="form-control" onchange="this.form.submit()">
                    <option value="">كل الصفوف</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

{{-- ═══ قائمة الطلاب المجمّعة (Accordion) ═══ --}}
<div class="card">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between;">
        <span><i class="fas fa-list"></i> قائمة الطلاب - الفصل {{ $semester }} - {{ $academicYear }}</span>
        <small class="text-muted">{{ $stats['students_count'] ?? 0 }} طالب | {{ $stats['total'] }} تنبؤ</small>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($groupedPredictions->isEmpty())
            <div class="alert alert-info" style="margin: 20px;">
                <i class="fas fa-info-circle"></i>
                لا توجد تنبؤات حالياً. اضغط على "تشغيل التحليل الكامل" لبدء تحليل أداء الطلاب.
            </div>
        @else
            {{-- ═══ صفوف الطلاب ═══ --}}
            @foreach($groupedPredictions as $index => $group)
                @php
                    // تحديد لون الشريط الجانبي بناءً على أعلى مستوى خطر
                    $borderColor = match($group->max_risk_level) {
                        'critical' => '#ef4444',
                        'high' => '#f59e0b',
                        'medium' => '#3b82f6',
                        default => '#10b981',
                    };
                    $bgColor = match($group->max_risk_level) {
                        'critical' => '#fef2f2',
                        'high' => '#fffbeb',
                        'medium' => '#eff6ff',
                        default => '#f0fdf4',
                    };
                    $riskLabel = match($group->max_risk_level) {
                        'critical' => 'حرج',
                        'high' => 'عالي',
                        'medium' => 'متوسط',
                        default => 'منخفض',
                    };
                    $riskIcon = match($group->max_risk_level) {
                        'critical' => 'fa-exclamation-triangle',
                        'high' => 'fa-exclamation-circle',
                        'medium' => 'fa-info-circle',
                        default => 'fa-check-circle',
                    };
                @endphp

                {{-- صف الطالب الرئيسي (قابل للنقر لعرض/إخفاء المواد) --}}
                <div class="student-accordion-item" style="border-bottom: 1px solid #e5e7eb;">
                    {{-- رأس الطالب --}}
                    <div class="student-header" onclick="toggleStudentDetails({{ $index }})"
                         style="display: flex; align-items: center; gap: 12px; padding: 14px 20px; cursor: pointer; transition: background 0.2s; border-right: 4px solid {{ $borderColor }}; background: {{ $bgColor }};"
                         onmouseenter="this.style.background='#f1f5f9'" onmouseleave="this.style.background='{{ $bgColor }}'">

                        {{-- أيقونة الطي/العرض --}}
                        <i class="fas fa-chevron-down student-chevron" id="chevron-{{ $index }}"
                           style="color: #94a3b8; font-size: 0.8rem; transition: transform 0.3s; min-width: 16px;"></i>

                        {{-- رقم الترتيب --}}
                        <span style="background: {{ $borderColor }}; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; min-width: 28px;">
                            {{ $index + 1 }}
                        </span>

                        {{-- اسم الطالب --}}
                        <div style="flex: 1; min-width: 0;">
                            <strong style="font-size: 0.95rem; display: block;">{{ $group->student->full_name_ar ?? '-' }}</strong>
                            <small style="color: #64748b;">
                                {{ $group->student->schoolClass->{'name_'.app()->getLocale()} ?? '-' }}
                                / {{ $group->student->section->section_name ?? '-' }}
                            </small>
                        </div>

                        {{-- عدد المواد --}}
                        <span style="background: #e5e7eb; color: #374151; padding: 2px 10px; border-radius: 12px; font-size: 0.75rem; font-weight: 600;">
                            {{ $group->subjects_count }} {{ $group->subjects_count > 1 ? 'مواد' : 'مادة' }}
                        </span>

                        {{-- مؤشر الخطر الأعلى --}}
                        <div style="display: flex; align-items: center; gap: 6px; min-width: 80px;">
                            <div style="flex: 1; height: 8px; background: #e5e7eb; border-radius: 4px; overflow: hidden;">
                                <div style="height: 100%; width: {{ $group->max_risk_score }}%; background: {{ $borderColor }}; border-radius: 4px;"></div>
                            </div>
                            <small style="font-weight: 700; color: {{ $borderColor }};">{{ $group->max_risk_score }}%</small>
                        </div>

                        {{-- شارة مستوى الخطر --}}
                        <span style="padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; color: white; background: {{ $borderColor }}; white-space: nowrap;">
                            <i class="fas {{ $riskIcon }}"></i>
                            {{ $riskLabel }}
                        </span>

                        {{-- عدد المواد ذات الخطر العالي --}}
                        @if($group->high_risk_count > 0)
                            <span style="background: #fee2e2; color: #dc2626; padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; font-weight: 600;">
                                {{ $group->high_risk_count }} ⚠️
                            </span>
                        @endif

                        {{-- زر إعادة التحليل --}}
                        <form action="{{ route('admin.predictions.analyze-student', $group->student->id) }}" method="POST"
                              onclick="event.stopPropagation();" style="margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary" title="إعادة التحليل" style="padding: 3px 8px; font-size: 0.75rem;">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </form>
                    </div>

                    {{-- ═══ تفاصيل المواد (مخفية افتراضياً) ═══ --}}
                    <div class="student-details" id="details-{{ $index }}" style="display: none; background: #fafbfc;">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f1f5f9;">
                                    <th style="padding: 10px 20px 10px 50px; text-align: right; font-weight: 600; font-size: 0.8rem; color: #64748b;">المادة</th>
                                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; font-size: 0.8rem; color: #64748b;">مستوى الخطر</th>
                                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; font-size: 0.8rem; color: #64748b;">المؤشر</th>
                                    <th style="padding: 10px 12px; text-align: center; font-weight: 600; font-size: 0.8rem; color: #64748b;">الحالة</th>
                                    <th style="padding: 10px 20px; text-align: center; font-weight: 600; font-size: 0.8rem; color: #64748b;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($group->predictions as $prediction)
                                    <tr style="border-top: 1px solid #f1f5f9; transition: background 0.15s;"
                                        onmouseenter="this.style.background='#f8fafc'" onmouseleave="this.style.background='transparent'">
                                        {{-- اسم المادة --}}
                                        <td style="padding: 10px 20px 10px 50px;">
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <i class="fas fa-book" style="color: {{ $prediction->risk_color }}; font-size: 0.85rem;"></i>
                                                <strong style="font-size: 0.9rem;">{{ $prediction->subject->name_ar ?? 'عام' }}</strong>
                                            </div>
                                        </td>
                                        {{-- شارة مستوى الخطر --}}
                                        <td style="padding: 10px 12px; text-align: center;">
                                            <span style="display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 16px; font-size: 0.75rem; font-weight: 600; color: white; background: {{ $prediction->risk_color }};">
                                                <i class="fas {{ $prediction->risk_icon }}" style="font-size: 0.7rem;"></i>
                                                @switch($prediction->risk_level)
                                                    @case('critical') حرج @break
                                                    @case('high') عالي @break
                                                    @case('medium') متوسط @break
                                                    @default منخفض
                                                @endswitch
                                            </span>
                                        </td>
                                        {{-- شريط المؤشر --}}
                                        <td style="padding: 10px 12px; text-align: center;">
                                            <div style="display: flex; align-items: center; gap: 6px; justify-content: center;">
                                                <div style="width: 60px; height: 6px; background: #e5e7eb; border-radius: 3px; overflow: hidden;">
                                                    <div style="height: 100%; width: {{ $prediction->risk_score }}%; background: {{ $prediction->risk_color }}; border-radius: 3px;"></div>
                                                </div>
                                                <small style="font-weight: 600; font-size: 0.75rem;">{{ $prediction->risk_score }}%</small>
                                            </div>
                                        </td>
                                        {{-- حالة الاطلاع --}}
                                        <td style="padding: 10px 12px; text-align: center;">
                                            @if($prediction->is_acknowledged)
                                                <span style="color: #10b981; font-size: 0.8rem;">
                                                    <i class="fas fa-check-circle"></i> مُتابَع
                                                </span>
                                            @else
                                                <span style="color: #f59e0b; font-size: 0.8rem;">
                                                    <i class="fas fa-clock"></i> جديد
                                                </span>
                                            @endif
                                        </td>
                                        {{-- أزرار الإجراءات --}}
                                        <td style="padding: 10px 20px; text-align: center;">
                                            <div style="display: flex; gap: 4px; justify-content: center;">
                                                {{-- زر عرض التفاصيل --}}
                                                <a href="{{ route('admin.predictions.show', $prediction) }}" class="btn btn-sm btn-info" title="التفاصيل" style="padding: 3px 8px; font-size: 0.75rem;">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                {{-- زر تأكيد الاطلاع --}}
                                                @if(!$prediction->is_acknowledged)
                                                    <form action="{{ route('admin.predictions.acknowledge', $prediction) }}" method="POST" style="display: inline;">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" title="تأكيد الاطلاع" style="padding: 3px 8px; font-size: 0.75rem;">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

{{-- ═══ سكريبت التحكم بالقوائم المنسدلة ═══ --}}
<script>
/**
 * فتح/إغلاق تفاصيل مواد طالب معين.
 * يُظهر أو يُخفي القائمة المنسدلة مع تحريك السهم.
 *
 * @param {number} index رقم الطالب في القائمة
 */
function toggleStudentDetails(index) {
    var details = document.getElementById('details-' + index);
    var chevron = document.getElementById('chevron-' + index);

    if (details.style.display === 'none') {
        // فتح القائمة مع تأثير حركي
        details.style.display = 'block';
        chevron.style.transform = 'rotate(180deg)';
    } else {
        // إغلاق القائمة
        details.style.display = 'none';
        chevron.style.transform = 'rotate(0deg)';
    }
}

/**
 * فتح/إغلاق جميع القوائم المنسدلة دفعة واحدة.
 *
 * @param {boolean} open فتح (true) أو إغلاق (false)
 */
function toggleAll(open) {
    var allDetails = document.querySelectorAll('.student-details');
    var allChevrons = document.querySelectorAll('.student-chevron');

    allDetails.forEach(function(el) {
        el.style.display = open ? 'block' : 'none';
    });
    allChevrons.forEach(function(el) {
        el.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
    });
}
</script>
@endsection
