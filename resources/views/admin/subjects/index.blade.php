@extends('layouts.app')

@section('header')
    <i class="fas fa-book"></i> {{ __('Subjects') }}
@endsection

@section('content')
<!--
    واجهة إدارة المواد الدراسية (Subjects Management)
    تعرض قائمة بجميع المواد الدراسية المسجلة وتتيح إدارتها (إضافة مادة جديدة،
    تعديل اسم أو رمز مادة، وحذف المواد) باستخدام النوافذ المنبثقة (Modals)
    لتسهيل العمل دون مغادرة الصفحة.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Subjects') }}</span>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('addSubjectModal').classList.add('show')">
                <i class="fas fa-plus"></i> {{ __('Add Subject') }}
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Subject Name') }}</th>
                        <th>{{ __('Code') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $subject->{'name_'.app()->getLocale()} }}</td>
                        <td>{{ $subject->code ?? '-' }}</td>
                        <td>
                            <div class="crud-actions">
                                <button type="button" class="btn btn-warning btn-sm" title="{{ __('Edit') }}" onclick="editSubject({{ $subject->id }}, '{{ addslashes($subject->name_ar) }}', '{{ addslashes($subject->name_en) }}', '{{ addslashes($subject->code ?? '') }}')">
                                    <i class="fas fa-edit"></i> {{ __('Edit') }}
                                </button>
                                <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Subject Modal -->
<div id="addSubjectModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal-dialog">
        <div class="modal-header">{{ __('Add New Subject') }}</div>
        <form action="{{ route('admin.subjects.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('Name (Arabic)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_ar" class="form-control" required placeholder="{{ __('Name (Arabic)') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Name (English)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_en" class="form-control" required placeholder="{{ __('Name (English)') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Code') }} ({{ __('Optional') }})</label>
                    <input type="text" name="code" class="form-control" placeholder="MATH, ENG, ...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('addSubjectModal').classList.remove('show')">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Subject Modal -->
<div id="editSubjectModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal-dialog">
        <div class="modal-header">{{ __('Edit Subject') }}</div>
        <form id="editSubjectForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('Name (Arabic)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_ar" id="editSubjectNameAr" class="form-control" required placeholder="{{ __('Name (Arabic)') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Name (English)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_en" id="editSubjectNameEn" class="form-control" required placeholder="{{ __('Name (English)') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('Code') }} ({{ __('Optional') }})</label>
                    <input type="text" name="code" id="editSubjectCode" class="form-control" placeholder="MATH, ENG, ...">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('editSubjectModal').classList.remove('show')">{{ __('Cancel') }}</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Update') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSubject(id, nameAr, nameEn, code) {
    document.getElementById('editSubjectForm').action = '{{ url("admin/subjects") }}/' + id;
    document.getElementById('editSubjectNameAr').value = nameAr || '';
    document.getElementById('editSubjectNameEn').value = nameEn || '';
    document.getElementById('editSubjectCode').value = code || '';
    document.getElementById('editSubjectModal').classList.add('show');
}
document.querySelectorAll('.admin-modal').forEach(function(m) {
    m.addEventListener('click', function(e) { if (e.target === m) m.classList.remove('show'); });
});
</script>
@endsection
