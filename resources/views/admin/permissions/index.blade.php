@extends('layouts.app')

@section('title', __('إدارة الصلاحيات'))

@section('content')
<!--
    واجهة إدارة الصلاحيات والأدوار (Roles & Permissions)
    تسمح للمدير الفائق (Super Admin) بإضافة أدوار (Roles) جديدة، إنشاء صلاحيات (Permissions)،
    وربط كل دور بمجموعة من الصلاحيات عبر مصفوفة (جدول). كما تتيح تعيين دور محدد لأي مستخدم في النطام.
-->
<div style="max-width: 1200px; margin: 0 auto;">
    <h3 style="margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-shield-alt" style="color: var(--primary-color, #6366f1);"></i>
        {{ __('إدارة الأدوار والصلاحيات') }}
    </h3>

    {{-- Create New Role / Permission --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
        {{-- New Role --}}
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 12px 16px;">
                <i class="fas fa-user-tag"></i> {{ __('إضافة دور جديد') }}
            </div>
            <div class="card-body" style="padding: 16px;">
                <form action="{{ route('admin.permissions.store-role') }}" method="POST" style="display: flex; gap: 10px;">
                    @csrf
                    <input type="text" name="name" class="form-control" placeholder="{{ __('اسم الدور (بالإنجليزية)') }}" required>
                    <button type="submit" class="btn btn-primary" style="white-space: nowrap;">
                        <i class="fas fa-plus"></i> {{ __('إضافة') }}
                    </button>
                </form>
            </div>
        </div>

        {{-- New Permission --}}
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 12px 16px;">
                <i class="fas fa-key"></i> {{ __('إضافة صلاحية جديدة') }}
            </div>
            <div class="card-body" style="padding: 16px;">
                <form action="{{ route('admin.permissions.store-permission') }}" method="POST" style="display: flex; gap: 10px;">
                    @csrf
                    <input type="text" name="name" class="form-control" placeholder="{{ __('اسم الصلاحية (مثال: manage_students)') }}" required>
                    <button type="submit" class="btn btn-success" style="white-space: nowrap;">
                        <i class="fas fa-plus"></i> {{ __('إضافة') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Roles & Permissions Matrix --}}
    <div class="card" style="margin-bottom: 30px;">
        <div class="card-header" style="padding: 14px 18px; background: var(--card-header-bg, #f1f5f9);">
            <h5 style="margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-table" style="color: var(--primary-color, #6366f1);"></i>
                {{ __('مصفوفة الصلاحيات') }}
            </h5>
        </div>
        <div class="card-body" style="padding: 0; overflow-x: auto;">
            @if($permissions->count() > 0)
            <table class="table" style="margin: 0; font-size: 0.85rem;">
                <thead>
                    <tr style="background: var(--table-header-bg, #f8fafc);">
                        <th style="padding: 12px 16px; min-width: 150px;">{{ __('الدور') }}</th>
                        @foreach($permissions as $permission)
                        <th style="padding: 12px 8px; text-align: center; font-size: 0.75rem; white-space: nowrap;">
                            {{ $permission->name }}
                        </th>
                        @endforeach
                        <th style="padding: 12px 16px;">{{ __('إجراء') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td style="padding: 10px 16px;">
                            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; 
                                background: {{ $role->name == 'admin' ? '#6366f1' : ($role->name == 'teacher' ? '#10b981' : ($role->name == 'student' ? '#f59e0b' : '#94a3b8')) }}20; 
                                color: {{ $role->name == 'admin' ? '#6366f1' : ($role->name == 'teacher' ? '#10b981' : ($role->name == 'student' ? '#f59e0b' : '#64748b')) }};">
                                <i class="fas {{ $role->name == 'admin' ? 'fa-crown' : ($role->name == 'teacher' ? 'fa-chalkboard-teacher' : ($role->name == 'student' ? 'fa-user-graduate' : 'fa-user')) }}"></i>
                                {{ $role->name }}
                            </span>
                        </td>
                        <form action="{{ route('admin.permissions.update-role', $role) }}" method="POST">
                            @csrf @method('PUT')
                            @foreach($permissions as $permission)
                            <td style="padding: 10px 8px; text-align: center;">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                    {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}
                                    style="width: 18px; height: 18px; accent-color: var(--primary-color, #6366f1); cursor: pointer;">
                            </td>
                            @endforeach
                            <td style="padding: 10px 16px; display: flex; gap: 6px;">
                                <button type="submit" class="btn btn-sm btn-primary" title="{{ __('حفظ') }}">
                                    <i class="fas fa-save"></i>
                                </button>
                                @if(!in_array($role->name, ['admin', 'teacher', 'student', 'parent']))
                                </form>
                                <form action="{{ route('admin.permissions.delete-role', $role) }}" method="POST" onsubmit="return confirm('{{ __('هل أنت متأكد؟') }}')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="{{ __('حذف') }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @else
                                </form>
                                @endif
                            </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @else
            <div style="text-align: center; padding: 40px; color: var(--text-muted, #94a3b8);">
                <i class="fas fa-key" style="font-size: 2rem; margin-bottom: 10px;"></i>
                <p>{{ __('لا توجد صلاحيات بعد. أضف صلاحيات جديدة أعلاه.') }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Assign Role to User --}}
    <div class="card">
        <div class="card-header" style="padding: 14px 18px; background: var(--card-header-bg, #f1f5f9);">
            <h5 style="margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-user-cog" style="color: var(--primary-color, #6366f1);"></i>
                {{ __('تعيين دور لمستخدم') }}
            </h5>
        </div>
        <div class="card-body" style="padding: 20px;">
            <form action="{{ route('admin.permissions.assign-role') }}" method="POST" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 12px; align-items: end;">
                @csrf
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">{{ __('المستخدم') }}</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">{{ __('اختر المستخدم') }}...</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }}) — {{ $user->role }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="margin: 0;">
                    <label class="form-label">{{ __('الدور') }}</label>
                    <select name="role" class="form-control" required>
                        @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary" style="height: 42px;">
                    <i class="fas fa-user-check"></i> {{ __('تعيين') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
