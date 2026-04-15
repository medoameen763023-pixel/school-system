@extends('layouts.app')
@section('header', __('Homework'))

@section('content')
<!--
    واجهة قائمة الواجبات المنزلية (Teacher Homework)
    تعرض للمعلم قائمة الواجبات التي أنشأها (العنوان، المادة، الفصل، تاريخ التسليم) مع إمكانية الحذف.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-book-open"></i> {{ __('Homework') }}</h3>
        <a href="{{ route('teacher.homework.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Subject') }}</th><th>{{ __('Class') }}</th><th>{{ __('Due Date') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @forelse($homework as $hw)
                    <tr>
                        <td>{{ $hw->title }}</td>
                        <td>{{ $hw->subject->name_ar ?? '-' }}</td>
                        <td>{{ $hw->schoolClass->name_ar ?? '-' }} - {{ $hw->section->section_name ?? '' }}</td>
                        <td>{{ $hw->due_date->format('Y-m-d') }}</td>
                        <td>
                            <form method="POST" action="{{ route('teacher.homework.destroy', $hw) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $homework->links() }}
    </div>
</div>
</div>

@endsection
