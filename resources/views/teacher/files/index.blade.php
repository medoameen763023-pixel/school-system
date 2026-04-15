@extends('layouts.app')
@section('header', __('Files'))

@section('content')
<!--
    واجهة الملفات المرفوعة (Teacher Files)
    تعرض للمعلم قائمة الملفات التي رفعها (العنوان، الفئة، الحجم، التاريخ) مع إمكانية الحذف ورفع ملف جديد.
-->
<div class="admin-page">
<div class="card crud-card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-folder-open"></i> {{ __('Files') }}</h3>
        <a href="{{ route('teacher.files.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Upload File') }}</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Category') }}</th><th>{{ __('File Size') }}</th><th>{{ __('Date') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                <tbody>
                    @forelse($files as $file)
                    <tr>
                        <td><i class="fas fa-file"></i> {{ $file->title_ar }}</td>
                        <td>{{ $file->category }}</td>
                        <td>{{ number_format(($file->getFirstMedia('default')->size ?? 0) / 1024, 2) }} KB</td>
                        <td>{{ $file->created_at->format('Y-m-d') }}</td>
                        <td>
                            <form method="POST" action="{{ route('teacher.files.destroy', $file) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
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
        {{ $files->links() }}
    </div>
</div>
</div>

@endsection
