@extends('layouts.app')

@section('header')
    <i class="fas fa-user-plus"></i> {{ __('طلبات القبول') }}
@endsection

@section('content')
<!--
    واجهة إدارة طلبات القبول (Admissions Index)
    تعرض للأدمن قائمة بالطلبات الجديدة المقدمة من أولياء الأمور لتسجيل أبنائهم.
    تتيح قبول الطالب (مما يفتح نافذة لاختيار الفصل والشعبة) أو رفض الطلب.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('طلبات القبول') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('اسم الطالب') }}</th>
                        <th>{{ __('المرحلة') }}</th>
                        <th>{{ __('ولي الأمر') }}</th>
                        <th>{{ __('الهاتف') }}</th>
                        <th>{{ __('الحالة') }}</th>
                        <th>{{ __('التاريخ') }}</th>
                        <th>{{ __('العمليات') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @php $classes = \App\Models\SchoolClass::all(); @endphp
                    @forelse($applications as $app)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $app->student_first_name }} {{ $app->student_last_name }}</td>
                        <td>{{ $app->grade_level }}</td>
                        <td>{{ $app->parent_first_name }} {{ $app->parent_last_name }}</td>
                        <td>{{ $app->parent_phone }}</td>
                        <td>
                            @if($app->status == 'pending')
                                <span class="badge bg-warning text-dark">{{ __('قيد الانتظار') }}</span>
                            @elseif($app->status == 'approved')
                                <span class="badge bg-success">{{ __('مقبول') }}</span>
                            @else
                                <span class="badge bg-danger">{{ __('مرفوض') }}</span>
                            @endif
                        </td>
                        <td>{{ $app->created_at?->format('Y-m-d') }}</td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.admissions.show', $app->id) }}" class="btn btn-info btn-sm" title="{{ __('عرض') }}"><i class="fas fa-eye"></i> {{ __('عرض') }}</a>
                                @if($app->status == 'pending')
                                    <button type="button" class="btn btn-success btn-sm" title="{{ __('قبول') }}" onclick="openApproveModal({{ $app->id }}, '{{ $app->student_first_name }} {{ $app->student_last_name }}')">
                                        <i class="fas fa-check"></i> {{ __('قبول') }}
                                    </button>
                                    <form action="{{ route('admin.admissions.reject', $app->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm" title="{{ __('رفض') }}"><i class="fas fa-times"></i> {{ __('رفض') }}</button>
                                    </form>
                                @endif
                                <form action="{{ route('admin.admissions.destroy', $app->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('حذف') }}"><i class="fas fa-trash"></i> {{ __('حذف') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center">{{ __('لا توجد طلبات قبول') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            
            <div class="pagination-wrap">{{ $applications->links() }}</div>
        </div>
    </div>
</div>

<!-- Approve Modal (نافذة القبول لاختيار الفصل والشعبة) -->
<div id="approveModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal-dialog" style="max-width: 480px; margin: 1.75rem auto;">
        <div class="modal-content border-0 shadow" style="background-color: var(--card-bg, #fff); border-radius: 0.5rem; overflow: hidden;">
            <form id="approveForm" method="POST">
                @csrf
                <div class="modal-header bg-success text-white" style="padding: 1rem 1.5rem;">
                    <h5 class="modal-title m-0"><i class="fas fa-check-circle me-2"></i> {{ __('قبول الطالب') }}: <span id="approveStudentName"></span></h5>
                    <button type="button" class="close text-white" onclick="document.getElementById('approveModal').classList.remove('show')" style="background: none; border: none; font-size: 1.5rem; color: #fff;">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p>{{ __('اختر الفصل والشعبة لإتمام التسجيل.') }}</p>
                    <div class="form-group mb-3">
                        <label>{{ __('الفصل') }} <span class="text-danger">*</span></label>
                        <select name="class_id" id="approveClassSelect" class="form-control" required onchange="fetchSectionsForAdmission(this.value)">
                            <option value="">-- {{ __('اختر الفصل') }} --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name_ar ?? $class->name_en }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label>{{ __('الشعبة') }} <span class="text-danger">*</span></label>
                        <select name="section_id" id="approveSectionSelect" class="form-control" required>
                            <option value="">-- {{ __('اختر الفصل أولاً') }} --</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="padding: 1rem 1.5rem; display: flex; justify-content: flex-end; gap: 8px;">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('approveModal').classList.remove('show')">{{ __('إلغاء') }}</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> {{ __('قبول وإنشاء طالب') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openApproveModal(appId, studentName) {
    document.getElementById('approveStudentName').textContent = studentName;
    document.getElementById('approveForm').action = '{{ url("admin/admissions") }}/' + appId + '/approve';
    document.getElementById('approveClassSelect').value = '';
    document.getElementById('approveSectionSelect').innerHTML = '<option value="">-- {{ __("اختر الفصل أولاً") }} --</option>';
    document.getElementById('approveModal').classList.add('show');
}

function fetchSectionsForAdmission(classId) {
    let sectionSelect = document.getElementById('approveSectionSelect');
    sectionSelect.innerHTML = '<option value="">{{ __("جاري التحميل...") }}</option>';
    
    if(!classId) {
        sectionSelect.innerHTML = '<option value="">-- {{ __("اختر الفصل أولاً") }} --</option>';
        return;
    }

    fetch('{{ url("/api/sections") }}/' + classId)
        .then(r => r.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">-- {{ __("اختر الشعبة") }} --</option>';
            data.forEach(s => {
                sectionSelect.innerHTML += `<option value="${s.id}">${s.section_name || s.name_ar}</option>`;
            });
        }).catch(err => {
            sectionSelect.innerHTML = '<option value="">{{ __("خطأ في تحميل الشعب") }}</option>';
        });
}
</script>
@endsection
