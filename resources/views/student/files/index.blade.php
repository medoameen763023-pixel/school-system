@extends('layouts.app')
@section('header', __('Files'))

@section('content')
<!--
    واجهة الملفات التعليمية للطالب (Student Files)
    تعرض للطالب الملفات المرفوعة من المعلمين (العنوان، الفئة، الحجم) مع إمكانية التحميل.
-->
<div class="admin-page">
    <div class="card crud-card">
        <div class="card-header">
            <span><i class="fas fa-folder-open" style="margin-inline-end: 8px; color: #ec4899;"></i> {{ __('Files') }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>{{ __('Title') }}</th><th>{{ __('Category') }}</th><th>{{ __('File Size') }}</th><th>{{ __('Actions') }}</th></tr></thead>
                    <tbody>
                        @forelse($files as $file)
                        <tr>
                            <td><i class="fas fa-file" style="color: #6366f1; margin-inline-end: 6px;"></i> {{ $file->title_ar }}</td>
                            <td><span class="badge" style="background: rgba(139,92,246,0.1); color: #8b5cf6; padding: 4px 12px; border-radius: 8px;">{{ $file->category }}</span></td>
                            <td>{{ number_format(($file->getFirstMedia('default')->size ?? 0) / 1024, 2) }} KB</td>
                            <td>
                                <div class="crud-actions">
                                    <a href="{{ route('student.files.download', $file) }}" class="btn btn-sm btn-success"><i class="fas fa-download"></i> {{ __('Download') }}</a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center">
                            <div class="crud-empty"><i class="fas fa-folder-open"></i><p>{{ __('No data available') }}</p></div>
                        </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination-wrap">{{ $files->links() }}</div>
        </div>
    </div>
</div>
@endsection
