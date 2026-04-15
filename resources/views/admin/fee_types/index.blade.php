@extends('layouts.app')

@section('header')
    <i class="fas fa-tags"></i> {{ __('Fee Types') }}
@endsection

@section('content')
<!--
    واجهة إدارة أنواع الرسوم (Fee Types Index)
    تعرض للأدمن قائمة بأنواع الرسوم الدراسية المعتمدة في المدرسة
    (مثل: رسوم دراسية، رسوم باص، زي مدرسي) مع تحديد مبلغ كل نوع من الرسوم.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('Manage Fee Types') }}</span>
            <a href="{{ route('admin.fee-types.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> {{ __('Add Fee Type') }}</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Name (AR)') }}</th>
                        <th>{{ __('Name (EN)') }}</th>
                        <th>{{ __('Amount') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feeTypes as $feeType)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $feeType->name_ar }}</td>
                        <td>{{ $feeType->name_en }}</td>
                        <td>{{ number_format($feeType->amount ?? 0, 2) }} ر.ي</td>
                        <td>{{ Str::limit($feeType->description, 50) }}</td>
                        <td>
                            <div class="crud-actions">
                                <a href="{{ route('admin.fee-types.edit', $feeType->id) }}" class="btn btn-warning btn-sm" title="{{ __('Edit') }}"><i class="fas fa-edit"></i> {{ __('Edit') }}</a>
                                <form action="{{ route('admin.fee-types.destroy', $feeType->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure?') }}')" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="{{ __('Delete') }}"><i class="fas fa-trash"></i> {{ __('Delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('No fee types found') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
