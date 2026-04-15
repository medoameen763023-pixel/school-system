@extends('layouts.app')
@section('header', __('Student Behavior'))

@section('content')
<!--
    واجهة استعراض سجلات السلوك (Behavior Index)
    تعرض للأدمن قائمة بالسلوكيات (الإيجابية والسلبية) المسجلة للطلاب،
    طبيعة السلوك، النقاط المستحقة، وتاريخ تسجيل السلوك ومن قام بتسجيله.
-->
<div class="card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-user-shield"></i> {{ __('Student Behavior') }}</h3>
        <a href="{{ route('admin.behavior.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <form method="GET" class="filter-form mb-3">
            <select name="type" class="form-control form-control-sm" onchange="this.form.submit()">
                <option value="">{{ __('All') }}</option>
                <option value="positive" {{ request('type') == 'positive' ? 'selected' : '' }}>{{ __('Positive') }}</option>
                <option value="negative" {{ request('type') == 'negative' ? 'selected' : '' }}>{{ __('Negative') }}</option>
            </select>
        </form>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Student') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Category') }}</th>
                        <th>{{ __('Points') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Recorded By') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                    <tr>
                        <td>{{ $record->student->full_name_ar ?? '-' }}</td>
                        <td><span class="badge badge-{{ $record->type == 'positive' ? 'success' : 'danger' }}">{{ __( ucfirst($record->type) ) }}</span></td>
                        <td>{{ $record->category }}</td>
                        <td>{{ $record->points }}</td>
                        <td>{{ $record->date->format('Y-m-d') }}</td>
                        <td>{{ $record->teacher->full_name_ar ?? '-' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.behavior.destroy', $record) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $records->links() }}
    </div>
</div>
@endsection
