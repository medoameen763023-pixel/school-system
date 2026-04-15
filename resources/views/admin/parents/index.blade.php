@extends('layouts.app')

@section('header')
    <i class="fas fa-user-friends"></i> {{ __('Parents') }}
@endsection

@section('content')
<!--
    واجهة إدارة أولياء الأمور (Parents Index)
    تعرض للأدمن قائمة بجميع أولياء الأمور المسجلين في النظام،
    وتشمل بياناتهم الأساسية كأسماء الأبناء المرتبطين بهم، أرقام الهواتف،
    مع إمكانيات الإضافة، التعديل الحذف.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Parents') }}</span>
            <a href="{{ route('admin.parents.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Parent') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Full Name') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Student') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parents as $parent)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $parent->{'full_name_'.app()->getLocale()} ?? $parent->name }}</td>
                        <td>{{ $parent->phone ?? '-' }}</td>
                        <td>
                            @foreach($parent->children as $child)
                                <span class="badge bg-info">{{ $child->{'full_name_'.app()->getLocale()} }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.parents.edit', $parent->id) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <form action="{{ route('admin.parents.destroy', $parent->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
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
            
            <div class="pagination-wrap">{{ $parents->links() }}</div>
        </div>
    </div>
</div>
@endsection
