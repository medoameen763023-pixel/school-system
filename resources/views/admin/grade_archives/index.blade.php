@extends('layouts.app')

@section('header')
    <i class="fas fa-archive"></i> {{ __('أرشيف الدرجات') }}
@endsection

@section('content')
<!--
    واجهة أرشيف الدرجات (Grade Archives Index)
    تعرض للأدمن قائمة بالطلاب مع إمكانية البحث والتصفية حسب الصف والشعبة،
    للوصول إلى سجلات درجاتهم القديمة (أرشيف السنوات السابقة) والاطلاع على تقدمهم الأكاديمي.
-->
<div class="card">
    <div class="card-header" style="background:linear-gradient(135deg,#1a5276,#2980b9); color:white;">
        <i class="fas fa-users-cog"></i> {{ __('سجل الطلاب المؤرشف') }}
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('admin.grade-archives.index') }}" class="mb-4">
            <div class="row" style="align-items: flex-end;">
                <div class="col-md-3">
                    <label>{{ __('الصف') }}</label>
                    <select name="class_id" id="classSelect" class="form-control">
                        <option value="">{{ __('الكل') }}</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->{"name_".app()->getLocale()} }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>{{ __('الشعبة') }}</label>
                    <select name="section_id" id="sectionSelect" class="form-control">
                        <option value="">{{ __('الكل') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>{{ __('بحث عن طالب') }}</label>
                    <input type="text" name="student_name" class="form-control" value="{{ request('student_name') }}" placeholder="{{ __('الاسم أو الرقم الدراسي') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> {{ __('تصفية') }}
                    </button>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead style="background-color: #f8f9fa;">
                    <tr>
                        <th>#</th>
                        <th>{{ __('الرقم الدراسي') }}</th>
                        <th>{{ __('الاسم') }}</th>
                        <th>{{ __('الصف الأخير/الحالي') }}</th>
                        <th>{{ __('الشعبة') }}</th>
                        <th>{{ __('الإجراءات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td>{{ $loop->iteration + $students->firstItem() - 1 }}</td>
                            <td>{{ $student->student_id }}</td>
                            <td>{{ $student->{"full_name_".app()->getLocale()} }}</td>
                            <td>{{ $student->schoolClass->{"name_".app()->getLocale()} ?? '-' }}</td>
                            <td>{{ $student->section->section_name ?? $student->section->name_ar ?? '-' }}</td>
                            <td>
                                <a href="{{ route('admin.grade-archives.show', $student) }}" class="btn btn-info btn-sm text-white">
                                    <i class="fas fa-folder-open"></i> {{ __('عرض الأرشيف') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">{{ __('لا يوجد طلاب متاحين في الأرشيف') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            {{ $students->links() }}
        </div>
    </div>
</div>

<script>
    document.getElementById('classSelect').addEventListener('change', function() {
        var classId = this.value;
        var sectionSelect = document.getElementById('sectionSelect');
        sectionSelect.innerHTML = '<option value="">{{ __("الكل") }}</option>';
        
        if (classId) {
            fetch('{{ url("/api/sections") }}/' + classId)
                .then(r => r.json())
                .then(data => {
                    data.forEach(s => {
                        let isSelected = s.id == "{{ request('section_id') }}" ? 'selected' : '';
                        sectionSelect.innerHTML += `<option value="${s.id}" ${isSelected}>${s.section_name ?? s.name_ar ?? ''}</option>`;
                    });
                });
        }
    });

    // Trigger on load for old selections
    if(document.getElementById('classSelect').value) {
        document.getElementById('classSelect').dispatchEvent(new Event('change'));
    }
</script>
@endsection
