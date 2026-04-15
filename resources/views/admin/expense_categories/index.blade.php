@extends('layouts.app')

@section('header')
    <i class="fas fa-tags"></i> {{ __('تصنيفات المصروفات') }}
@endsection

@section('content')
<!--
    واجهة إدارة تصنيفات المصروفات (Expense Categories Index)
    تعرض قائمة بالتصنيفات التي تُدرج تحتها مصاريف المدرسة (مثال: فواتير خدمات، صيانة، رواتب).
    وتتيح إضافة تصنيفات جديدة، وتعديل أو حذف التصنيفات الحالية عبر نوافذ منبثقة (Modals).
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('قائمة تصنيفات المصروفات') }}</span>
            <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('createCategoryModal').classList.add('show')">
                <i class="fas fa-plus"></i> {{ __('إضافة تصنيف جديد') }}
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('الاسم (عربي)') }}</th>
                            <th>{{ __('الاسم (إنجليزي)') }}</th>
                            <th>{{ __('الوصف') }}</th>
                            <th>{{ __('العمليات') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $category->name_ar }}</td>
                                <td>{{ $category->name_en }}</td>
                                <td>{{ Str::limit($category->description, 50) }}</td>
                                <td>
                                    <div class="crud-actions">
                                        <button type="button" class="btn btn-warning btn-sm" title="{{ __('تعديل') }}" onclick="editCategory({{ $category->id }}, '{{ addslashes($category->name_ar) }}', '{{ addslashes($category->name_en) }}', '{{ addslashes($category->description) }}')">
                                            <i class="fas fa-edit"></i> {{ __('تعديل') }}
                                        </button>
                                        <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="{{ __('حذف') }}" onclick="return confirm('{{ __('هل أنت متأكد من رغبتك في حذف هذا التصنيف؟') }}')">
                                                <i class="fas fa-trash"></i> {{ __('حذف') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('لا توجد تصنيفات لعرضها.') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Create Modal -->
<div id="createCategoryModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal-dialog">
        <div class="modal-header">{{ __('إضافة تصنيف مصروفات جديد') }}</div>
        <form action="{{ route('admin.expense-categories.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('الاسم (عربي)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_ar" class="form-control" required value="{{ old('name_ar') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('الاسم (إنجليزي)') }}</label>
                    <input type="text" name="name_en" class="form-control" value="{{ old('name_en') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('الوصف') }}</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('createCategoryModal').classList.remove('show')">{{ __('إلغاء') }}</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('حفظ') }}</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editCategoryModal" class="admin-modal" onclick="if(event.target===this) this.classList.remove('show')">
    <div class="modal-dialog">
        <div class="modal-header">{{ __('تعديل التصنيف') }}</div>
        <form id="editCategoryForm" method="POST">
            @csrf
            @method('PUT')
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">{{ __('الاسم (عربي)') }} <span style="color:var(--danger-color,#dc3545);">*</span></label>
                    <input type="text" name="name_ar" id="editCategoryNameAr" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('الاسم (إنجليزي)') }}</label>
                    <input type="text" name="name_en" id="editCategoryNameEn" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">{{ __('الوصف') }}</label>
                    <textarea name="description" id="editCategoryDescription" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('editCategoryModal').classList.remove('show')">{{ __('إلغاء') }}</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('حفظ التعديلات') }}</button>
            </div>
        </form>
    </div>
</div>

<script>
function editCategory(id, nameAr, nameEn, description) {
    document.getElementById('editCategoryForm').action = '{{ url("admin/expense-categories") }}/' + id;
    document.getElementById('editCategoryNameAr').value = nameAr || '';
    document.getElementById('editCategoryNameEn').value = nameEn || '';
    document.getElementById('editCategoryDescription').value = description || '';
    document.getElementById('editCategoryModal').classList.add('show');
}
</script>
@endsection
