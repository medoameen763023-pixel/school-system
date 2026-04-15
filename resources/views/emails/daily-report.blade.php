{{-- قالب البريد الإلكتروني للتقرير اليومي (Daily Report Email) --}}
@component('mail::message')
# {{ __('Daily Report') }} - {{ $date }}

@if(!empty($data['attendance']))
## {{ __('Attendance Summary') }}

| {{ __('Status') }} | {{ __('Count') }} |
|---|---|
| {{ __('Present') }} | {{ $data['attendance']['present'] ?? 0 }} |
| {{ __('Absent') }} | {{ $data['attendance']['absent'] ?? 0 }} |
| {{ __('Late') }} | {{ $data['attendance']['late'] ?? 0 }} |
@endif

@if(!empty($data['notes']))
## {{ __('Notes') }}

{{ $data['notes'] }}
@endif

@component('mail::button', ['url' => url('/dashboard')])
{{ __('View Dashboard') }}
@endcomponent

{{ config('app.name') }}
@endcomponent
