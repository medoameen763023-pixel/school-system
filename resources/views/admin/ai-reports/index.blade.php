{{--
    صفحة التقارير الذكية الرئيسية - AI Reports Index
    تعرض فلاتر لتوليد التقارير (طالب/صف/ملخص تنفيذي) مع قائمة التقارير السابقة.
    كل تقرير يحتوي على زر طباعة يستخدم inlinePrint().
--}}
@extends('layouts.app')
@section('header', __('التقارير الذكية'))

@section('content')
<div class="ultra-container">

    {{-- ═══ نماذج توليد التقارير ═══ --}}
    <div class="card" style="margin-bottom: 24px; border-radius: 16px; overflow: hidden;">
        <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 20px 24px;">
            <h3 style="margin: 0; font-size: 1.2rem;"><i class="fas fa-robot"></i> {{ __('توليد تقرير جديد') }}</h3>
        </div>
        <div class="card-body" style="padding: 24px;">

            {{-- ── تبويبات نوع التقرير ── --}}
            <div style="display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;">
                <button type="button" class="tab-btn active" onclick="switchTab('student')" id="tab-student" style="padding: 10px 20px; border-radius: 10px; border: 2px solid #6366f1; background: #6366f1; color: white; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                    <i class="fas fa-user-graduate"></i> {{ __('تقرير طالب') }}
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('class')" id="tab-class" style="padding: 10px 20px; border-radius: 10px; border: 2px solid #6366f1; background: transparent; color: #6366f1; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                    <i class="fas fa-users"></i> {{ __('تقرير صف') }}
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('executive')" id="tab-executive" style="padding: 10px 20px; border-radius: 10px; border: 2px solid #6366f1; background: transparent; color: #6366f1; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                    <i class="fas fa-building"></i> {{ __('ملخص تنفيذي') }}
                </button>
                <button type="button" class="tab-btn" onclick="switchTab('batch')" id="tab-batch" style="padding: 10px 20px; border-radius: 10px; border: 2px solid #10b981; background: transparent; color: #10b981; cursor: pointer; font-weight: 600; transition: all 0.3s;">
                    <i class="fas fa-layer-group"></i> {{ __('توليد جماعي') }}
                </button>
            </div>

            {{-- ── نموذج تقرير الطالب ── --}}
            <form action="{{ route('admin.ai-reports.generate-student') }}" method="POST" id="form-student">
                @csrf
                <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 200px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الطالب') }}</label>
                        <select name="student_id" required class="form-control" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                            <option value="">{{ __('اختر الطالب...') }}</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->full_name_ar }} — {{ $student->schoolClass->name_ar ?? '' }} {{ $student->section->section_name ?? '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشهر') }}</label>
                        <input type="month" name="month" value="{{ date('Y-m') }}" required class="form-control" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                    </div>
                    <button type="submit" class="btn" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-magic"></i> {{ __('توليد') }}
                    </button>
                </div>
            </form>

            {{-- ── نموذج تقرير الصف ── --}}
            <form action="{{ route('admin.ai-reports.generate-class') }}" method="POST" id="form-class" style="display: none;">
                @csrf
                <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الصف') }}</label>
                        <select name="class_id" required class="form-control class-select" onchange="loadSections(this.value, this.closest('form').querySelector('.section-select'))" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                            <option value="">{{ __('اختر الصف...') }}</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشعبة') }}</label>
                        <select name="section_id" required class="form-control section-select" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                            <option value="">{{ __('اختر الصف أولاً...') }}</option>
                        </select>
                    </div>
                    <div style="min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشهر') }}</label>
                        <input type="month" name="month" value="{{ date('Y-m') }}" required class="form-control" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                    </div>
                    <button type="submit" class="btn" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-magic"></i> {{ __('توليد') }}
                    </button>
                </div>
            </form>

            {{-- ── نموذج الملخص التنفيذي ── --}}
            <form action="{{ route('admin.ai-reports.generate-executive') }}" method="POST" id="form-executive" style="display: none;">
                @csrf
                <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشهر') }}</label>
                        <input type="month" name="month" value="{{ date('Y-m') }}" required class="form-control" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                    </div>
                    <button type="submit" class="btn" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-magic"></i> {{ __('توليد الملخص التنفيذي') }}
                    </button>
                </div>
            </form>

            {{-- ── نموذج التوليد الجماعي ── --}}
            <form action="{{ route('admin.ai-reports.batch') }}" method="POST" id="form-batch" style="display: none;">
                @csrf
                <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الصف') }}</label>
                        <select name="class_id" required class="form-control class-select" onchange="loadSections(this.value, this.closest('form').querySelector('.section-select'))" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                            <option value="">{{ __('اختر الصف...') }}</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex: 1; min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشعبة') }}</label>
                        <select name="section_id" required class="form-control section-select" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                            <option value="">{{ __('اختر الصف أولاً...') }}</option>
                        </select>
                    </div>
                    <div style="min-width: 160px;">
                        <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.85rem;">{{ __('الشهر') }}</label>
                        <input type="month" name="month" value="{{ date('Y-m') }}" required class="form-control" style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0);">
                    </div>
                    <button type="submit" class="btn" style="padding: 10px 24px; border-radius: 10px; background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; cursor: pointer; font-weight: 600;">
                        <i class="fas fa-layer-group"></i> {{ __('توليد تقارير لكل الطلاب') }}
                    </button>
                </div>
            </form>

        </div>
    </div>

    {{-- ═══ قائمة التقارير السابقة ═══ --}}
    <div class="card" style="border-radius: 16px; overflow: hidden;">
        <div class="card-header" style="padding: 16px 24px; border-bottom: 1px solid var(--border-color, #e2e8f0); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <h3 style="margin: 0; font-size: 1.1rem;"><i class="fas fa-history"></i> {{ __('التقارير السابقة') }}</h3>
                @if($reports->count() > 0)
                <form action="{{ route('admin.ai-reports.destroy-all') }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف جميع التقارير؟ لا يمكن التراجع!') }}')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="padding: 5px 14px; border-radius: 8px; background: #ef4444; color: white; border: none; cursor: pointer; font-size: 0.78rem; font-weight: 600;">
                        <i class="fas fa-trash"></i> {{ __('حذف الكل') }}
                    </button>
                </form>
                @endif
            </div>

            {{-- فلتر سريع --}}
            <form method="GET" style="display: flex; gap: 8px; flex-wrap: wrap;">
                <select name="type" class="form-control" style="padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0); font-size: 0.85rem;" onchange="this.form.submit()">
                    <option value="">{{ __('الكل') }}</option>
                    <option value="student" {{ request('type') == 'student' ? 'selected' : '' }}>{{ __('تقارير الطلاب') }}</option>
                    <option value="class" {{ request('type') == 'class' ? 'selected' : '' }}>{{ __('تقارير الصفوف') }}</option>
                    <option value="executive" {{ request('type') == 'executive' ? 'selected' : '' }}>{{ __('الملخصات التنفيذية') }}</option>
                </select>
                <input type="month" name="month" value="{{ request('month') }}" class="form-control" style="padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border-color, #e2e8f0); font-size: 0.85rem;" onchange="this.form.submit()">
            </form>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: var(--bg-secondary, #f8fafc);">
                        <th style="padding: 12px 16px; text-align: right; font-size: 0.85rem; font-weight: 600;">{{ __('النوع') }}</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 0.85rem; font-weight: 600;">{{ __('التفاصيل') }}</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 0.85rem; font-weight: 600;">{{ __('الشهر') }}</th>
                        <th style="padding: 12px 16px; text-align: right; font-size: 0.85rem; font-weight: 600;">{{ __('تاريخ التوليد') }}</th>
                        <th style="padding: 12px 16px; text-align: center; font-size: 0.85rem; font-weight: 600;">{{ __('إجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr style="border-bottom: 1px solid var(--border-color, #e2e8f0); transition: background 0.2s;" onmouseover="this.style.background='var(--bg-secondary, #f8fafc)'" onmouseout="this.style.background=''">
                            <td style="padding: 12px 16px;">
                                @if($report->type === 'student')
                                    <span style="background: #eff6ff; color: #3b82f6; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600;">
                                        <i class="fas fa-user-graduate"></i> {{ __('طالب') }}
                                    </span>
                                @elseif($report->type === 'class')
                                    <span style="background: #f0fdf4; color: #10b981; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600;">
                                        <i class="fas fa-users"></i> {{ __('صف') }}
                                    </span>
                                @else
                                    <span style="background: #fef3c7; color: #f59e0b; padding: 4px 10px; border-radius: 6px; font-size: 0.78rem; font-weight: 600;">
                                        <i class="fas fa-building"></i> {{ __('تنفيذي') }}
                                    </span>
                                @endif
                            </td>
                            <td style="padding: 12px 16px; font-size: 0.9rem;">
                                @if($report->type === 'student')
                                    {{ $report->student->full_name_ar ?? '—' }}
                                @elseif($report->type === 'class')
                                    {{ $report->schoolClass->name_ar ?? '' }} - {{ $report->section->name ?? '' }}
                                @else
                                    {{ __('ملخص أداء المدرسة') }}
                                @endif
                            </td>
                            <td style="padding: 12px 16px; font-size: 0.85rem; color: var(--text-muted, #94a3b8);">{{ $report->month }}</td>
                            <td style="padding: 12px 16px; font-size: 0.85rem; color: var(--text-muted, #94a3b8);">{{ $report->created_at->format('Y-m-d H:i') }}</td>
                            <td style="padding: 12px 16px; text-align: center;">
                                <a href="{{ route('admin.ai-reports.show', $report) }}" style="color: #6366f1; margin: 0 4px;" title="{{ __('عرض') }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <button onclick="inlinePrint('{{ route('admin.ai-reports.print', $report) }}')" style="background: none; border: none; color: #10b981; cursor: pointer; margin: 0 4px;" title="{{ __('طباعة') }}">
                                    <i class="fas fa-print"></i>
                                </button>
                                <form action="{{ route('admin.ai-reports.destroy', $report) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ __('هل أنت متأكد من حذف هذا التقرير؟') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; margin: 0 4px;" title="{{ __('حذف') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted, #94a3b8);">
                                <i class="fas fa-file-alt" style="font-size: 2rem; margin-bottom: 8px;"></i>
                                <p>{{ __('لا توجد تقارير بعد. ابدأ بتوليد تقريرك الأول!') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reports->hasPages())
            <div style="padding: 16px 24px; display: flex; justify-content: center;">
                {{ $reports->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

</div>

{{-- ═══ سكريبت تبديل التبويبات وتحميل الشُعب ═══ --}}
<script>
/**
 * تبديل بين نماذج التوليد (طالب/صف/تنفيذي/جماعي).
 * يُخفي جميع النماذج ويُظهر النموذج المحدد.
 */
function switchTab(type) {
    // إخفاء كل النماذج
    ['student', 'class', 'executive', 'batch'].forEach(t => {
        document.getElementById('form-' + t).style.display = 'none';
        const tab = document.getElementById('tab-' + t);
        tab.style.background = 'transparent';
        tab.style.color = t === 'batch' ? '#10b981' : '#6366f1';
    });

    // إظهار النموذج المحدد
    document.getElementById('form-' + type).style.display = 'block';
    const activeTab = document.getElementById('tab-' + type);
    activeTab.style.background = type === 'batch'
        ? 'linear-gradient(135deg, #10b981, #059669)'
        : '#6366f1';
    activeTab.style.color = 'white';
}

/**
 * تحميل شُعب الصف المحدد عبر Ajax.
 * يُحدّث قائمة الشُعب في النموذج المعني.
 */
function loadSections(classId, selectEl) {
    selectEl.innerHTML = '<option value="">{{ __("جاري التحميل...") }}</option>';
    if (!classId) {
        selectEl.innerHTML = '<option value="">{{ __("اختر الصف أولاً...") }}</option>';
        return;
    }

    fetch('{{ route("admin.ai-reports.sections") }}?class_id=' + classId, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(sections => {
        selectEl.innerHTML = '<option value="">{{ __("اختر الشعبة...") }}</option>';
        sections.forEach(s => {
            selectEl.innerHTML += '<option value="' + s.id + '">' + s.name + '</option>';
        });
    })
    .catch(() => {
        selectEl.innerHTML = '<option value="">{{ __("خطأ في التحميل") }}</option>';
    });
}
</script>
@endsection
