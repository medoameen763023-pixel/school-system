{{-- صفحة عرض التقويم المدرسي (أحداث وإجازات) --}}
@extends('layouts.app')
@section('header')
    <i class="fas fa-calendar"></i> {{ __('Calendar') }}
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-calendar-alt"></i> {{ __('School Calendar') }}</h3>
    </div>
    <div class="card-body">
        @if($events->count() > 0)
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Title') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Start Date') }}</th>
                        <th>{{ __('End Date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td style="font-weight: 600;">{{ $event->{'title_'.app()->getLocale()} ?? $event->title_ar }}</td>
                        <td>
                            <span class="badge" style="background: {{ $event->color ?? '#6c757d' }}; color: #fff; padding: 4px 12px; border-radius: 12px;">
                                {{ __(ucfirst($event->type)) }}
                            </span>
                        </td>
                        <td>{{ Str::limit($event->description ?? '', 80) }}</td>
                        <td>{{ $event->start_date->format('Y-m-d') }}</td>
                        <td>{{ $event->end_date->format('Y-m-d') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $events->links() }}
        @else
        <div style="text-align: center; padding: 40px 0; color: #94a3b8;">
            <i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 15px;"></i>
            <p style="font-size: 1.1rem;">{{ __('No upcoming events') }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
