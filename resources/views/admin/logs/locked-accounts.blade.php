{{--
    صفحة الحسابات المقفلة - Locked Accounts
    تعرض قائمة بجميع الحسابات المقفلة حالياً مع إمكانية فك القفل يدوياً.
    متاحة فقط للمسؤولين.
--}}
@extends('layouts.app')
@section('header')
    <i class="fas fa-lock"></i> {{ __('Locked Accounts') }}
@endsection

@section('content')
{{-- زر العودة لسجل النشاطات --}}
<div style="margin-bottom: 16px;">
    <a href="{{ route('admin.logs.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; background: #f1f5f9; color: #475569; border-radius: 8px; font-weight: 600; text-decoration: none; border: 1px solid #e2e8f0; transition: all 0.2s;">
        <i class="fas fa-arrow-right"></i> {{ __('Back to Activity Logs') }}
    </a>
</div>

<div class="card">
    <div class="card-header" style="background: #fef2f2; color: #dc2626;">
        <h3><i class="fas fa-user-lock"></i> {{ __('Locked Accounts') }}</h3>
    </div>
    <div class="card-body">
        {{-- رسالة نجاح --}}
        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($lockedUsers->isEmpty())
            {{-- لا توجد حسابات مقفلة --}}
            <div style="text-align: center; padding: 40px 20px; color: #94a3b8;">
                <i class="fas fa-lock-open" style="font-size: 3rem; margin-bottom: 12px; display: block;"></i>
                <p style="font-size: 1.1rem; font-weight: 600;">{{ __('No locked accounts') }}</p>
                <p style="font-size: 0.85rem;">{{ __('All accounts are currently accessible.') }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>{{ __('User') }}</th>
                            <th>{{ __('Email') }}</th>
                            <th>{{ __('Role') }}</th>
                            <th>{{ __('Failed Attempts') }}</th>
                            <th>{{ __('Locked Until') }}</th>
                            <th>{{ __('Remaining Time') }}</th>
                            <th>{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lockedUsers as $user)
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="width: 32px; height: 32px; border-radius: 50%; background: #fef2f2; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-user-lock" style="color: #dc2626; font-size: 0.8rem;"></i>
                                    </span>
                                    {{ $user->name }}
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span style="padding: 4px 8px; border-radius: 6px; font-size: 0.8rem; font-weight: 600;
                                    background: {{ $user->role === 'admin' ? '#dbeafe' : '#f3e8ff' }};
                                    color: {{ $user->role === 'admin' ? '#1e40af' : '#7c3aed' }};">
                                    {{ __(ucfirst($user->role)) }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <span style="color: #dc2626; font-weight: 700;">{{ $user->failed_login_attempts }}</span>
                            </td>
                            <td>{{ $user->locked_until ? $user->locked_until->format('Y-m-d H:i') : '-' }}</td>
                            <td>
                                @if($user->locked_until && $user->locked_until->isFuture())
                                    <span style="color: #dc2626; font-weight: 600;">
                                        {{ $user->locked_until->diffForHumans() }}
                                    </span>
                                @else
                                    <span style="color: #16a34a;">{{ __('Expired') }}</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.unlock-account', $user->id) }}" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-primary" style="font-size: 0.8rem; padding: 6px 12px;">
                                        <i class="fas fa-unlock"></i> {{ __('Unlock') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
