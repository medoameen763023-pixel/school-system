@extends('layouts.app')
@section('header', __('Calendar'))

@section('content')
<!--
    واجهة التقويم المدرسي (Calendar Index)
    تعرض للأدمن قائمة بالفعاليات، العطلات، الامتحانات، والاجتماعات المجدولة،
    مع إمكانية إضافة أحداث جديدة أو حذف الأحداث الحالية.
-->
<div class="card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-calendar"></i> {{ __('Calendar') }}</h3>
        <a href="{{ route('admin.calendar.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                    <tr>
                        <td>{{ $event->title_ar }}</td>
                        <td><span class="badge" style="background: {{ $event->color ?? '#6c757d' }}; color: #fff;">{{ __( ucfirst($event->type) ) }}</span></td>
                        <td>{{ $event->start_date->format('Y-m-d') }}</td>
                        <td>{{ $event->end_date->format('Y-m-d') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.calendar.destroy', $event) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
        {{ $events->links() }}
    </div>
</div>
@endsection
