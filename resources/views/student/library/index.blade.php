@extends('layouts.app')
@section('header', __('Library'))

@section('content')
<!--
    واجهة المكتبة للطالب (Student Library)
    تعرض للطالب الكتب المستعارة حالياً مع موعد الإرجاع، وقائمة الكتب المتاحة للاستعارة.
-->
<div class="admin-page">
    @if($borrowed->count())
    <div class="card crud-card" style="margin-bottom: 20px;">
        <div class="card-header">
            <span><i class="fas fa-book" style="margin-inline-end: 8px; color: #f59e0b;"></i> {{ __('Borrowed Books') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Due Date') }}</th><th>{{ __('Status') }}</th></tr></thead>
                    <tbody>
                        @foreach($borrowed as $b)
                        <tr>
                            <td><i class="fas fa-book-open" style="color: #f59e0b; margin-inline-end: 6px;"></i> {{ $b->book->title_ar ?? '-' }}</td>
                            <td>{{ $b->due_date }}</td>
                            <td><span class="badge" style="background: rgba(245,158,11,0.1); color: #f59e0b; padding: 4px 12px; border-radius: 8px;">{{ __('Borrowed') }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-book-reader" style="margin-inline-end: 8px; color: #06b6d4;"></i> {{ __('Library') }} — {{ __('Available') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Author') }}</th><th>{{ __('Category') }}</th><th>{{ __('Status') }}</th></tr></thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr>
                            <td><i class="fas fa-book" style="color: #06b6d4; margin-inline-end: 6px;"></i> {{ $book->title_ar }}</td>
                            <td>{{ $book->author ?? '-' }}</td>
                            <td>{{ $book->category ?? '-' }}</td>
                            <td><span class="badge" style="background: rgba(16,185,129,0.1); color: #10b981; padding: 4px 12px; border-radius: 8px;">{{ __('Available') }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">
                            <div class="crud-empty"><i class="fas fa-book-reader"></i><p>{{ __('No data available') }}</p></div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $books->links() }}</div>
        </div>
    </div>
</div>
@endsection
