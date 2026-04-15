@extends('layouts.app')

@section('header')
    <i class="fas fa-level-up-alt"></i> {{ __('الترقية الأكاديمية') }}
@endsection

@section('content')

<!--
    واجهة الترقية الأكاديمية (Academic Promotions)
    تسمح للأدمن بترقية الطلاب من صف دراسي وشعبة إلى صف وشعبة أخرى للعام الدراسي التالي،
    تعرض قائمة الطلاب ليتمكن المدير من تحديد (توصيف) الناجحين للترقية 
    (يوجد خيار للترقية الإجبارية لتجاوز الرسوب)، وتحفظ السجلات القديمة.
-->

{{-- Promotion Form --}}
<div class="card">
    <div class="card-header" style="background:linear-gradient(135deg,#1a5276,#2980b9); color:white;">
        <i class="fas fa-exchange-alt"></i> {{ __('ترقية الطلاب') }}
        <small style="opacity:0.8; margin-right:10px;">{{ __('العام الدراسي') }}: {{ $academic_year }}</small>
    </div>
    <div class="card-body">
        <form id="promotionForm" action="{{ route('admin.promotions.promote') }}" method="POST">
            @csrf
            <div style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end;">
                {{-- From Class --}}
                <div class="form-group" style="flex:1; min-width:180px;">
                    <label><i class="fas fa-arrow-right" style="color:#dc3545;"></i> {{ __('من الصف') }}</label>
                    <select name="from_class_id" id="fromClassSelect" class="form-control" required>
                        <option value="">-- {{ __('اختر الصف الحالي') }} --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->{'name_'.app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- From Section --}}
                <div class="form-group" style="min-width:140px;">
                    <label>{{ __('الشعبة') }}</label>
                    <select id="fromSectionSelect" class="form-control">
                        <option value="">{{ __('الكل') }}</option>
                    </select>
                </div>

                {{-- To Class --}}
                <div class="form-group" style="flex:1; min-width:180px;">
                    <label><i class="fas fa-arrow-left" style="color:#198754;"></i> {{ __('إلى الصف') }}</label>
                    <select name="to_class_id" id="toClassSelect" class="form-control" required>
                        <option value="">-- {{ __('اختر الصف المستهدف') }} --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->{'name_'.app()->getLocale()} }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- To Section --}}
                <div class="form-group" style="min-width:140px;">
                    <label>{{ __('الشعبة المستهدفة') }}</label>
                    <select name="to_section_id" id="toSectionSelect" class="form-control">
                        <option value="">{{ __('نفس الشعبة') }}</option>
                    </select>
                </div>

                {{-- Load Students Button --}}
                <div class="form-group">
                    <button type="button" id="loadStudentsBtn" class="btn btn-primary">
                        <i class="fas fa-search"></i> {{ __('عرض الطلاب') }}
                    </button>
                </div>
            </div>

            {{-- Options --}}
            <div style="margin-top:10px; padding:10px; background:#fff3cd; border-radius:8px; display:flex; gap:20px; align-items:center;">
                <label style="display:flex; align-items:center; gap:5px; margin:0; cursor:pointer;">
                    <input type="checkbox" name="force" value="1" id="forcePromote"> 
                    <span style="font-size:0.85rem;">{{ __('ترقية إجبارية (تجاوز شرط الرسوب)') }}</span>
                </label>
            </div>

            {{-- Students Table --}}
            <div id="studentsContainer" style="margin-top:20px; display:none;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <h5 style="margin:0; color:#333;"><i class="fas fa-users"></i> <span id="studentCountLabel">0</span> {{ __('طالب') }}</h5>
                    <div style="display:flex; gap:8px;">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="selectAll()">
                            <i class="fas fa-check-double"></i> {{ __('تحديد الكل') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="selectPassed()">
                            <i class="fas fa-check"></i> {{ __('تحديد الناجحين فقط') }}
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="deselectAll()">
                            <i class="fas fa-times"></i> {{ __('إلغاء التحديد') }}
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="studentsTable">
                        <thead>
                            <tr style="background:#1a5276; color:white;">
                                <th style="width:40px;"><input type="checkbox" id="selectAllCheckbox" onclick="toggleAll(this)"></th>
                                <th>#</th>
                                <th>{{ __('الرقم الدراسي') }}</th>
                                <th>{{ __('اسم الطالب') }}</th>
                                <th>{{ __('الشعبة') }}</th>
                                <th>{{ __('المجموع') }}</th>
                                <th>{{ __('النسبة') }}</th>
                                <th>{{ __('التقدير') }}</th>
                                <th>{{ __('الحالة') }}</th>
                            </tr>
                        </thead>
                        <tbody id="studentsBody">
                        </tbody>
                    </table>
                </div>

                <div style="margin-top:15px; display:flex; gap:10px;">
                    <button type="submit" class="btn btn-success btn-lg" id="promoteBtn">
                        <i class="fas fa-level-up-alt"></i> {{ __('تنفيذ الترقية') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Recent Promotions History --}}
@if($recentPromotions->count() > 0)
<div class="card" style="margin-top:20px;">
    <div class="card-header">
        <i class="fas fa-history"></i> {{ __('سجل الترقيات الأخيرة') }}
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>{{ __('الطالب') }}</th>
                        <th>{{ __('من') }}</th>
                        <th>{{ __('إلى') }}</th>
                        <th>{{ __('العام') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('التاريخ') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentPromotions as $promo)
                    <tr>
                        <td>{{ $promo->student->{'full_name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $promo->fromClass->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $promo->toClass->{'name_'.app()->getLocale()} ?? '-' }}</td>
                        <td>{{ $promo->academic_year }}</td>
                        <td>
                            @if($promo->status === 'promoted')
                                <span class="badge badge-success" style="background:#198754; color:white; padding:3px 8px; border-radius:4px;">{{ __('تمت الترقية') }}</span>
                            @elseif($promo->status === 'retained')
                                <span class="badge badge-danger" style="background:#dc3545; color:white; padding:3px 8px; border-radius:4px;">{{ __('مستبقى') }}</span>
                            @else
                                <span class="badge badge-info" style="background:#0dcaf0; color:white; padding:3px 8px; border-radius:4px;">{{ __('تخرج') }}</span>
                            @endif
                        </td>
                        <td>{{ $promo->created_at->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

<script>
const classesData = @json($classes);

// Load sections for From class
document.getElementById('fromClassSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('fromSectionSelect');
    sectionSelect.innerHTML = '<option value="">{{ __("الكل") }}</option>';
    
    if (classId) {
        fetch('{{ url("/api/sections") }}/' + classId)
            .then(r => r.json())
            .then(data => {
                data.forEach(s => {
                    sectionSelect.innerHTML += `<option value="${s.id}">${s.section_name ?? s.name_ar ?? ''}</option>`;
                });
            });
    }
});

// Load sections for To class
document.getElementById('toClassSelect').addEventListener('change', function() {
    var classId = this.value;
    var sectionSelect = document.getElementById('toSectionSelect');
    sectionSelect.innerHTML = '<option value="">{{ __("نفس الشعبة") }}</option>';
    
    if (classId) {
        fetch('{{ url("/api/sections") }}/' + classId)
            .then(r => r.json())
            .then(data => {
                data.forEach(s => {
                    sectionSelect.innerHTML += `<option value="${s.id}">${s.section_name ?? s.name_ar ?? ''}</option>`;
                });
            });
    }
});

// Load students
document.getElementById('loadStudentsBtn').addEventListener('click', function() {
    var classId = document.getElementById('fromClassSelect').value;
    var sectionId = document.getElementById('fromSectionSelect').value;
    
    if (!classId) {
        alert('{{ __("يرجى اختيار الصف أولاً") }}');
        return;
    }

    var url = '{{ route("admin.promotions.students") }}?class_id=' + classId;
    if (sectionId) url += '&section_id=' + sectionId;

    this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> {{ __("جاري التحميل...") }}';
    this.disabled = true;

    fetch(url)
        .then(r => r.json())
        .then(data => {
            var tbody = document.getElementById('studentsBody');
            tbody.innerHTML = '';
            document.getElementById('studentCountLabel').textContent = data.length;

            data.forEach((s, i) => {
                var passColor = s.passed ? '#198754' : '#dc3545';
                var passText = s.passed ? '{{ __("ناجح") }}' : '{{ __("راسب") }}';
                var disabled = s.already_promoted ? 'disabled' : '';
                var statusNote = s.already_promoted ? '<small style="color:#999;">{{ __("تم ترقيته") }}</small>' : '';

                tbody.innerHTML += `
                    <tr style="${s.already_promoted ? 'opacity:0.5;' : ''}">
                        <td><input type="checkbox" name="student_ids[]" value="${s.id}" class="student-checkbox" data-passed="${s.passed}" ${disabled}></td>
                        <td>${i + 1}</td>
                        <td>${s.student_id}</td>
                        <td>${s.name_ar}</td>
                        <td>${s.section}</td>
                        <td>${s.total_score} / ${s.total_max}</td>
                        <td style="font-weight:600; color:${passColor};">${s.percentage}%</td>
                        <td>${s.rating}</td>
                        <td><span style="color:${passColor}; font-weight:600;">${passText}</span> ${statusNote}</td>
                    </tr>
                `;
            });

            document.getElementById('studentsContainer').style.display = 'block';
            this.innerHTML = '<i class="fas fa-search"></i> {{ __("عرض الطلاب") }}';
            this.disabled = false;
        })
        .catch(err => {
            alert('{{ __("حدث خطأ في تحميل البيانات") }}');
            this.innerHTML = '<i class="fas fa-search"></i> {{ __("عرض الطلاب") }}';
            this.disabled = false;
        });
});

function selectAll() {
    document.querySelectorAll('.student-checkbox:not(:disabled)').forEach(cb => cb.checked = true);
}

function selectPassed() {
    document.querySelectorAll('.student-checkbox:not(:disabled)').forEach(cb => {
        cb.checked = cb.dataset.passed === 'true' || cb.dataset.passed === '1';
    });
}

function deselectAll() {
    document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = false);
}

function toggleAll(main) {
    document.querySelectorAll('.student-checkbox:not(:disabled)').forEach(cb => cb.checked = main.checked);
}

// Confirm before promote
document.getElementById('promotionForm').addEventListener('submit', function(e) {
    var selected = document.querySelectorAll('.student-checkbox:checked').length;
    if (selected === 0) {
        e.preventDefault();
        alert('{{ __("يرجى تحديد طالب واحد على الأقل") }}');
        return;
    }
    if (!confirm('{{ __("هل أنت متأكد من ترقية") }} ' + selected + ' {{ __("طالب؟ سيتم أرشفة درجاتهم ونقلهم للصف الجديد.") }}')) {
        e.preventDefault();
    }
});
</script>

@endsection
