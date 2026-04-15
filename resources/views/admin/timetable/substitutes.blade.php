{{--
    صفحة اقتراح بدائل المعلم الغائب
    [الجدولة الذكية الإصدار الثاني]

    تعرض:
    1. نموذج اختيار المعلم الغائب واليوم والحصة
    2. قائمة البدلاء المقترحين مرتبة بالأولوية
    3. زر تطبيق البديل مؤقتاً
--}}
@extends('layouts.app')
@section('header', __('اقتراح معلم بديل'))

@section('content')
<div class="ultra-container">

    {{-- ═══ نموذج البحث عن بديل ═══ --}}
    <div class="card" style="margin-bottom: 24px; border-radius: 16px; overflow: hidden;">
        <div class="card-header" style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 20px 24px;">
            <h3 style="margin: 0; font-size: 1.2rem;">
                <i class="fas fa-user-friends"></i> {{ __('اقتراح معلم بديل عند الغياب') }}
            </h3>
            <p style="margin: 6px 0 0; font-size: 0.85rem; opacity: 0.9;">
                {{ __('اختر المعلم الغائب واليوم والحصة، وسيقترح النظام البدائل المناسبة تلقائياً.') }}
            </p>
        </div>
        <div class="card-body" style="padding: 24px;">
            <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">

                {{-- اختيار المعلم الغائب --}}
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('المعلم الغائب') }}</label>
                    <select id="teacher_id" class="form-control" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                        <option value="">{{ __('اختر المعلم...') }}</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->user->full_name_ar ?? $teacher->user->name ?? '' }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- اختيار اليوم --}}
                <div style="min-width: 140px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('اليوم') }}</label>
                    <select id="day" class="form-control" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                        @foreach($days as $num => $name)
                            <option value="{{ $num }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- اختيار الحصة --}}
                <div style="min-width: 120px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الحصة') }}</label>
                    <select id="period" class="form-control" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                        @foreach($periods as $p)
                            <option value="{{ $p }}">{{ __('الحصة') }} {{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- زر البحث --}}
                <button type="button" onclick="searchSubstitutes()" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #f59e0b, #d97706); color: white; border: none; cursor: pointer; font-weight: 600; font-size: 0.95rem;">
                    <i class="fas fa-search"></i> {{ __('بحث عن بدائل') }}
                </button>
            </div>
        </div>
    </div>

    {{-- ═══ نتائج البحث ═══ --}}
    <div id="results-container" style="display: none;">
        <div class="card" style="border-radius: 16px; overflow: hidden;">
            <div class="card-header" style="padding: 16px 24px; border-bottom: 1px solid var(--border-color, #e2e8f0);">
                <h4 style="margin: 0;"><i class="fas fa-list-ol"></i> {{ __('البدائل المقترحة') }} <span id="results-count" style="color: var(--text-muted, #94a3b8); font-size: 0.85rem;"></span></h4>
            </div>
            <div id="results-body" style="padding: 16px;">
                {{-- يُملأ ديناميكياً عبر JavaScript --}}
            </div>
        </div>
    </div>

    {{-- ═══ حالة عدم وجود نتائج ═══ --}}
    <div id="no-results" style="display: none; text-align: center; padding: 40px; color: var(--text-muted, #94a3b8);">
        <i class="fas fa-user-slash" style="font-size: 2.5rem; margin-bottom: 12px;"></i>
        <p style="font-size: 1.1rem;">{{ __('لا يوجد معلمون بدلاء متاحون لهذه الحصة.') }}</p>
    </div>

    {{-- ═══ مؤشر التحميل ═══ --}}
    <div id="loading" style="display: none; text-align: center; padding: 40px;">
        <div style="display: inline-block; width: 40px; height: 40px; border: 4px solid #e2e8f0; border-top-color: #f59e0b; border-radius: 50%; animation: spin 0.8s linear infinite;"></div>
        <p style="margin-top: 12px; color: var(--text-muted, #94a3b8);">{{ __('جاري البحث عن بدائل...') }}</p>
    </div>

    {{-- ═══ التبديلات المؤقتة النشطة ═══ --}}
    @if(isset($activeLogs) && $activeLogs->count() > 0)
    <div class="card" style="margin-top: 24px; border-radius: 16px; overflow: hidden; border: 2px solid #f59e0b;">
        <div class="card-header" style="background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #78350f; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center;">
            <h4 style="margin: 0; font-size: 1.05rem;">
                <i class="fas fa-exchange-alt"></i> {{ __('التبديلات المؤقتة النشطة') }}
                <span style="background: #78350f; color: white; padding: 2px 8px; border-radius: 10px; font-size: 0.75rem; margin-inline-start: 8px;">{{ $activeLogs->count() }}</span>
            </h4>
            <button onclick="revertAll()" style="padding: 6px 16px; border-radius: 8px; background: #dc2626; color: white; border: none; cursor: pointer; font-weight: 600; font-size: 0.8rem;">
                <i class="fas fa-undo-alt"></i> {{ __('إرجاع الكل') }}
            </button>
        </div>
        <div style="padding: 16px;">
            @php
                $dayNames = [1 => 'الأحد', 2 => 'الاثنين', 3 => 'الثلاثاء', 4 => 'الأربعاء', 5 => 'الخميس'];
            @endphp
            @foreach($activeLogs as $log)
            <div id="log-{{ $log->id }}" style="display: flex; justify-content: space-between; align-items: center; padding: 14px 16px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 12px; margin-bottom: 10px; background: #fffbeb;">
                <div style="flex: 1;">
                    <div style="font-weight: 700; font-size: 0.95rem; margin-bottom: 4px;">
                        <span style="color: #dc2626; text-decoration: line-through;">{{ $log->originalTeacher->user->full_name_ar ?? '' }}</span>
                        <i class="fas fa-arrow-left" style="margin: 0 8px; color: #f59e0b;"></i>
                        <span style="color: #16a34a;">{{ $log->substituteTeacher->user->full_name_ar ?? '' }}</span>
                    </div>
                    <div style="font-size: 0.82rem; color: var(--text-muted, #94a3b8);">
                        <span><i class="fas fa-calendar-day"></i> {{ $dayNames[$log->day_of_week] ?? '' }} — {{ __('الحصة') }} {{ $log->period_number }}</span>
                        <span style="margin-inline-start: 12px;"><i class="fas fa-school"></i> {{ $log->timetable->schoolClass->name_ar ?? '' }} - {{ $log->timetable->section->section_name ?? '' }}</span>
                        <span style="margin-inline-start: 12px;"><i class="fas fa-book"></i> {{ $log->timetable->subject->name_ar ?? '' }}</span>
                        <span style="margin-inline-start: 12px;"><i class="fas fa-clock"></i> {{ $log->created_at->format('H:i') }}</span>
                    </div>
                </div>
                <button onclick="revertOne({{ $log->id }})" style="padding: 6px 16px; border-radius: 8px; background: #1a5276; color: white; border: none; cursor: pointer; font-weight: 600; font-size: 0.82rem;">
                    <i class="fas fa-undo"></i> {{ __('إرجاع') }}
                </button>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<style>
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

{{-- ═══ سكريبت البحث والتطبيق والإرجاع ═══ --}}
<script>
/**
 * البحث عن معلمين بدلاء عبر Ajax.
 */
function searchSubstitutes() {
    const teacherId = document.getElementById('teacher_id').value;
    const day = document.getElementById('day').value;
    const period = document.getElementById('period').value;

    if (!teacherId) {
        alert('{{ __("يرجى اختيار المعلم الغائب.") }}');
        return;
    }

    document.getElementById('loading').style.display = 'block';
    document.getElementById('results-container').style.display = 'none';
    document.getElementById('no-results').style.display = 'none';

    fetch('{{ route("admin.substitutes.suggest") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ teacher_id: teacherId, day: parseInt(day), period: parseInt(period) }),
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('loading').style.display = 'none';

        if (data.success && data.count > 0) {
            document.getElementById('results-container').style.display = 'block';
            document.getElementById('results-count').textContent = '(' + data.count + ' {{ __("بديل") }})';

            let html = '';
            data.substitutes.forEach((sub, index) => {
                const priorityColor = sub.priority_score >= 80 ? '#10b981' : (sub.priority_score >= 0 ? '#f59e0b' : '#ef4444');
                html += `
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 16px; border: 1px solid var(--border-color, #e2e8f0); border-radius: 12px; margin-bottom: 12px; transition: all 0.2s;" onmouseover="this.style.boxShadow='0 4px 12px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow=''">
                        <div style="flex: 1;">
                            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px; flex-wrap: wrap;">
                                <span style="background: ${priorityColor}; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.85rem;">${index + 1}</span>
                                <span style="font-weight: 700; font-size: 1rem;">${sub.teacher_name}</span>
                                ${sub.teaches_same_subject ? '<span style="background: #eff6ff; color: #3b82f6; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">{{ __("نفس المادة") }}</span>' : ''}
                                ${sub.teaches_same_class ? '<span style="background: #dcfce7; color: #16a34a; padding: 2px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">{{ __("يعرف الصف") }}</span>' : ''}
                            </div>
                            <div style="font-size: 0.85rem; color: var(--text-muted, #94a3b8);">
                                <span><i class="fas fa-book"></i> ${sub.subject_name}</span>
                                <span style="margin-inline-start: 16px;"><i class="fas fa-clock"></i> {{ __("حصصه اليوم") }}: ${sub.day_load}</span>
                            </div>
                        </div>
                        <button onclick="applySubstitute(${teacherId}, ${sub.teacher_id}, ${day}, ${period})" style="padding: 8px 20px; border-radius: 8px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; cursor: pointer; font-weight: 600; font-size: 0.85rem;">
                            <i class="fas fa-check"></i> {{ __("تطبيق") }}
                        </button>
                    </div>
                `;
            });
            document.getElementById('results-body').innerHTML = html;
        } else {
            document.getElementById('no-results').style.display = 'block';
        }
    })
    .catch(err => {
        document.getElementById('loading').style.display = 'none';
        alert('{{ __("حدث خطأ أثناء البحث. حاول مرة أخرى.") }}');
        console.error(err);
    });
}

/**
 * تطبيق البديل مؤقتاً (مع حفظ السجل للإرجاع).
 */
function applySubstitute(originalTeacherId, substituteTeacherId, day, period) {
    if (!confirm('{{ __("هل تريد تطبيق هذا البديل مؤقتاً؟ يمكنك إرجاعه لاحقاً.") }}')) return;

    fetch('{{ route("admin.substitutes.apply") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({
            original_teacher_id: originalTeacherId,
            substitute_teacher_id: substituteTeacherId,
            day: day,
            period: period,
        }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload(); // إعادة تحميل الصفحة لتحديث قائمة التبديلات النشطة
        } else {
            alert('⚠️ ' + (data.message || '{{ __("حدث خطأ") }}'));
        }
    })
    .catch(err => {
        alert('{{ __("حدث خطأ أثناء التطبيق.") }}');
        console.error(err);
    });
}

/**
 * إرجاع تبديل واحد (المعلم الأصلي يرجع).
 */
function revertOne(logId) {
    if (!confirm('{{ __("هل تريد إرجاع المعلم الأصلي؟") }}')) return;

    fetch('/school-laravel/public/admin/substitutes/' + logId + '/revert', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            // إخفاء السجل من القائمة
            const el = document.getElementById('log-' + logId);
            if (el) el.style.display = 'none';
            location.reload();
        } else {
            alert('⚠️ ' + (data.message || '{{ __("حدث خطأ") }}'));
        }
    })
    .catch(err => {
        alert('{{ __("حدث خطأ أثناء الإرجاع.") }}');
        console.error(err);
    });
}

/**
 * إرجاع جميع التبديلات النشطة دفعة واحدة.
 */
function revertAll() {
    if (!confirm('{{ __("هل تريد إرجاع جميع التبديلات المؤقتة؟ سيتم إرجاع كل المعلمين الأصليين.") }}')) return;

    fetch('{{ route("admin.substitutes.revert-all") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('⚠️ ' + (data.message || '{{ __("حدث خطأ") }}'));
        }
    })
    .catch(err => {
        alert('{{ __("حدث خطأ أثناء الإرجاع.") }}');
        console.error(err);
    });
}
</script>
@endsection
