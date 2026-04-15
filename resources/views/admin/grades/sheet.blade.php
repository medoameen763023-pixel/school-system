@extends('layouts.app')

@section('header')
    <i class="fas fa-table"></i> {{ __('كشف الدرجات التفصيلي') }}
@endsection

@section('content')

<!--
    واجهة كشف الدرجات التفصيلي (Student Detail Grade Sheet)
    تعرض للأدمن جدولاً تفصيلياً (شهادة مدرسية) لكل طالب في الصف/الشعبة المحددة،
    يوضح درجات جميع المواد عبر الفصول الدراسية (شهري ونهائي) والمجموع والتقدير العام،
    مع خيارات للطباعة لكل طالب على حدة أو تصدير القائمة في ملف Excel.
-->

{{-- Filter --}}
<div class="card">
    <div class="card-header"><i class="fas fa-filter"></i> {{ __('Filter') }}</div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.grades.sheet') }}" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end;">
            <div class="form-group" style="min-width:160px; flex:1;">
                <label>{{ __('Class') }}</label>
                <select name="class_id" id="classSelect" class="form-control" required>
                    <option value="">-- {{ __('Select Class') }} --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ $selected_class == $class->id ? 'selected' : '' }}>
                            {{ $class->{'name_'.app()->getLocale()} }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="min-width:140px;">
                <label>{{ __('Section') }}</label>
                <select name="section_id" id="sectionSelect" class="form-control" required>
                    <option value="">{{ __('Select Class First') }}</option>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> {{ __('عرض') }}</button>
            </div>
            @if($selected_class && $selected_section)
            <div class="form-group" style="display:flex; gap:10px;">
                <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="btn btn-success" title="{{ __('تصدير التقرير إلى إكسل') }}">
                    <i class="fas fa-file-excel"></i> {{ __('تصدير إكسل') }}
                </a>
            </div>
            @endif
        </form>
    </div>
</div>

@if($students->count() > 0 && $subjects->count() > 0)
{{-- Grade Structure Legend --}}
<div style="margin-top:15px; padding:12px 18px; background:linear-gradient(135deg,#f0f7ff,#e3f0f8); border:1px solid #b8daff; border-radius:10px;">
    <div style="display:flex; flex-wrap:wrap; gap:15px; font-size:0.85rem; color:#004085;">
        <span><i class="fas fa-info-circle"></i> <strong>{{ __('هيكل الدرجات') }}:</strong></span>
        <span>{{ __('محصلة الشهري (المجموع ÷ 6)') }} = <strong>20</strong></span>
        <span>{{ __('النهائي') }} = <strong>30</strong></span>
        <span>{{ __('مجموع الفصل') }} = <strong>50</strong></span>
        <span>{{ __('المجموع الكلي') }} = <strong>100</strong></span>
    </div>
</div>

{{-- Student Grade Sheets --}}
@foreach($students as $student)
<div class="card" style="margin-top:20px;">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <i class="fas fa-user-graduate"></i>
            <strong>{{ $student->{'full_name_'.app()->getLocale()} }}</strong>
            <small style="color:#888;">({{ $student->student_id }})</small>
        </div>
        <a href="javascript:void(0)" onclick="inlinePrint('{{ route('admin.grades.reportCard', $student->id) }}')" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-print"></i> {{ __('طباعة كشف') }}
        </a>
    </div>
    <div class="card-body" style="overflow-x:auto;">
        <table class="table table-bordered table-sm" style="font-size:0.82rem; text-align:center;">
            <thead>
                <tr style="background:#1a5276; color:white;">
                    <th rowspan="2" style="vertical-align:middle;">{{ __('المادة') }}</th>
                    <th colspan="5" style="background:#1a6f9e;">{{ __('الفصل الأول') }}</th>
                    <th colspan="5" style="background:#1a8f4e;">{{ __('الفصل الثاني') }}</th>
                    <th rowspan="2" style="vertical-align:middle; background:#c9302c; color:white;">{{ __('المجموع الكلي') }}<br>(100)</th>
                </tr>
                <tr style="background:#e9ecef; color:#333; font-size:0.75rem;">
                    <th>{{ __('ش1') }}</th>
                    <th>{{ __('ش2') }}</th>
                    <th>{{ __('ش3') }}</th>
                    <th style="background:#d6eaf8;">{{ __('شهري') }}<br>(20)</th>
                    <th style="background:#d5f5e3;">{{ __('نهائي') }}<br>(30)</th>
                    <th>{{ __('ش1') }}</th>
                    <th>{{ __('ش2') }}</th>
                    <th>{{ __('ش3') }}</th>
                    <th style="background:#d6eaf8;">{{ __('شهري') }}<br>(20)</th>
                    <th style="background:#d5f5e3;">{{ __('نهائي') }}<br>(30)</th>
                </tr>
            </thead>
            <tbody>
                @php $studentTotal = 0; $subjectCount = 0; @endphp
                @foreach($subjects as $subject)
                @php
                    $data = $gradeData[$student->id][$subject->id] ?? null;
                    $grades = $data ? $data['grades'] : collect();
                    $yearTotal = $data ? $data['year_total'] : 0;
                    $studentTotal += $yearTotal;
                    $subjectCount++;
                @endphp
                <tr>
                    <td style="text-align:right; font-weight:600;">{{ $subject->{'name_'.app()->getLocale()} }}</td>
                    {{-- Semester 1 --}}
                    <td>{{ $grades->get('1_monthly_1')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('1_monthly_2')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('1_monthly_3')->grade ?? '-' }}</td>
                    <td style="background:#eaf5fc; font-weight:600;">{{ $data ? round($data['sem1_monthly'], 1) : '-' }}</td>
                    <td style="background:#eafff0; font-weight:600;">{{ $grades->get('1_final')->grade ?? '-' }}</td>
                    {{-- Semester 2 --}}
                    <td>{{ $grades->get('2_monthly_1')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('2_monthly_2')->grade ?? '-' }}</td>
                    <td>{{ $grades->get('2_monthly_3')->grade ?? '-' }}</td>
                    <td style="background:#eaf5fc; font-weight:600;">{{ $data ? round($data['sem2_monthly'], 1) : '-' }}</td>
                    <td style="background:#eafff0; font-weight:600;">{{ $grades->get('2_final')->grade ?? '-' }}</td>
                    {{-- Year Total --}}
                    @php
                        $totalColor = $yearTotal >= 50 ? '#198754' : '#dc3545';
                    @endphp
                    <td style="font-weight:700; color:{{ $totalColor }}; background:#fff3cd;">{{ round($yearTotal, 1) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                @php
                    $maxTotal = $subjectCount * 100;
                    $pct = $maxTotal > 0 ? round(($studentTotal / $maxTotal) * 100, 1) : 0;
                    $rating = \App\Models\Grade::getRating($pct);
                    $ratingColor = $pct >= 90 ? '#198754' : ($pct >= 70 ? '#0d6efd' : ($pct >= 50 ? '#ffc107' : '#dc3545'));
                @endphp
                <tr style="background:#1a5276; color:white; font-weight:700;">
                    <td>{{ __('المجموع العام') }}</td>
                    <td colspan="10"></td>
                    <td style="background:#f39c12; color:white; font-size:1.1rem;">{{ round($studentTotal, 1) }} / {{ $maxTotal }}</td>
                </tr>
                <tr>
                    <td><strong>{{ __('النسبة والتقدير') }}</strong></td>
                    <td colspan="10"></td>
                    <td style="font-weight:700; color:{{ $ratingColor }}; font-size:1rem;">
                        {{ $pct }}% - {{ $rating }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endforeach

@elseif($selected_class && $selected_section)
<div class="card" style="margin-top:20px;">
    <div class="card-body">
        <p style="text-align:center; color:#888; padding:30px 0;">
            <i class="fas fa-info-circle" style="font-size:2rem; display:block; margin-bottom:10px;"></i>
            {{ __('لا توجد بيانات لعرضها.') }}
        </p>
    </div>
</div>
@endif

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('sectionSelect');
    fetch('{{ url("/api/sections") }}/' + classId)
        .then(r => r.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">{{ __("Select Section") }}</option>';
            data.forEach(s => {
                let sel = s.id == "{{ $selected_section }}" ? "selected" : "";
                sectionSelect.innerHTML += `<option value="${s.id}" ${sel}>${s.section_name || s.name_ar}</option>`;
            });
        });
});
if ("{{ $selected_class }}") {
    document.getElementById('classSelect').dispatchEvent(new Event('change'));
}
</script>

@if(isset($print_mode) && $print_mode)
<style>
    /* Hide the filter card */
    .card:first-of-type { display: none !important; }
    
    /* Hide app layout elements */
    header.top-header, .sidebar-wrapper, footer.footer { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; width: 100% !important; min-height: auto !important; }
    
    @page { margin: 0.5cm; }
</style>
<script>
    window.onload = function() {
        setTimeout(function() {
            window.print();
        }, 500);
    };
</script>
@endif

@endsection
