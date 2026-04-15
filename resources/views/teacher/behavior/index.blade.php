@extends('layouts.app')
@section('header', __('Behavior'))

@section('content')
<!--
    واجهة سجل السلوك (Teacher Behavior)
    تعرض للمعلم قائمة بسجلات السلوك التي سجلها للطلاب (إيجابي/سلبي) مع الفئة والنقاط والتاريخ.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-user-shield"></i> {{ __('Behavior') }}</h3>
        <a href="{{ route('teacher.behavior.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Student') }}</th><th>{{ __('Type') }}</th><th>{{ __('Category') }}</th><th>{{ __('Points') }}</th><th>{{ __('Date') }}</th></tr></thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td>{{ $record->student->full_name_ar ?? '-' }}</td>
                        <td><span class="badge badge-{{ $record->type == 'positive' ? 'success' : 'danger' }}">{{ __( ucfirst($record->type) ) }}</span></td>
                        <td>{{ $record->category }}</td>
                        <td>{{ $record->points }}</td>
                        <td>{{ $record->date->format('Y-m-d') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $records->links() }}
    </div>
</div>
</div>

@endsection
