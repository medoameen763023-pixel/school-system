{{-- قالب البريد الإلكتروني للترحيب بالمستخدم الجديد (Welcome Email) --}}
@component('mail::message')
# {{ __('Welcome to') }} {{ config('app.name') }}

{{ __('Hello') }} **{{ $user->full_name_ar ?? $user->name }}**,

{{ __('Your account has been created successfully.') }}

@if($plainPassword)
{{ __('Here are your login credentials:') }}

- **{{ __('Email') }}**: {{ $user->email }}
- **{{ __('Password') }}**: {{ $plainPassword }}

> {{ __('Please change your password after first login for security.') }}
@endif

@component('mail::button', ['url' => $loginUrl])
{{ __('Login Now') }}
@endcomponent

{{ __('Thank you for using our school system!') }}

{{ config('app.name') }}
@endcomponent
