@extends('layouts.app')
@section('header', __('Weekly Plans'))

@section('content')
<!--
    واجهة الخطط الأسبوعية (Weekly Plans)
    تعرض للمعلم قائمة الخطط الأسبوعية (المادة، الفصل، الأسبوع، الحالة) مع إمكانية إرسال المسودات وحذفها.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-tasks"></i> {{ __('Weekly Plans') }}</h3>
        <a href="{{ route('teacher.weekly-plans.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Add New') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Subject') }}</th><th>{{ __('Class') }}</th><th>{{ __('Week Start') }}</th><th>{{ __('Week End') }}</th><th>{{ __('Status') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @forelse($plans as $plan)
                    <tr>
                        <td>{{ $plan->subject->name_ar ?? '-' }}</td>
                        <td>{{ $plan->schoolClass->name_ar ?? '-' }}</td>
                        <td>{{ $plan->week_start->format('Y-m-d') }}</td>
                        <td>{{ $plan->week_end->format('Y-m-d') }}</td>
                        <td><span class="badge badge-{{ $plan->status == 'approved' ? 'success' : ($plan->status == 'submitted' ? 'warning' : 'secondary') }}">{{ __( ucfirst($plan->status) ) }}</span></td>
                        <td>
                            @if($plan->status == 'draft')
                            <form method="POST" action="{{ route('teacher.weekly-plans.submit', $plan) }}" style="display:inline;">
                                @csrf
                                <button class="btn btn-sm btn-info"><i class="fas fa-paper-plane"></i></button>
                            </form>
                            <form method="POST" action="{{ route('teacher.weekly-plans.destroy', $plan) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $plans->links() }}
    </div>
</div>
</div>

@endsection
