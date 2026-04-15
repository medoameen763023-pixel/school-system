@extends('layouts.app')
@section('header')
    <i class="fas fa-plus"></i> {{ __('Add Advance') }}
@endsection

@section('content')
<!--
    واجهة إضافة سلفة جديدة (Create Advance)
    تسمح للإدارة بإضافة سلفة مالية جديدة لموظف أو معلم مع تحديد المبلغ وتاريخ الخصم.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span>{{ __('New Salary Advance') }}</span>
            <a href="{{ route('admin.hr.advances.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> {{ __('Back') }}</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.hr.advances.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Staff Type') }} <span class="text-danger">*</span></label>
                        <select name="staff_type" class="form-control" id="staffType" required>
                            <option value="teacher">{{ __('Teacher') }}</option>
                            <option value="employee">{{ __('Employee') }}</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">{{ __('Staff Member') }} <span class="text-danger">*</span></label>
                        <select name="staff_id" class="form-control" id="staffId" required>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" data-type="teacher">{{ $t->full_name_ar }}</option>
                            @endforeach
                            @foreach($employees as $e)
                                <option value="{{ $e->id }}" data-type="employee" style="display:none">{{ $e->full_name_ar }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Amount') }} <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Advance Date') }} <span class="text-danger">*</span></label>
                        <input type="date" name="advance_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">{{ __('Deduct Month') }}</label>
                        <input type="month" name="deduct_month" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">{{ __('Notes') }}</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ __('Save') }}</button>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('staffType').addEventListener('change', function() {
    const type = this.value;
    const opts = document.querySelectorAll('#staffId option');
    opts.forEach(o => {
        o.style.display = o.dataset.type === type ? '' : 'none';
        o.selected = false;
    });
    const first = document.querySelector(`#staffId option[data-type="${type}"]`);
    if (first) first.selected = true;
});
</script>
@endsection
