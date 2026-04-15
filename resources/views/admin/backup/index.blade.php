@extends('layouts.app')
@section('header', __('Backup'))

@section('content')
<!--
    واجهة إدارة النسخ الاحتياطية (Backup Index)
    تتيح للأدمن أخذ نسخة احتياطية من قاعدة البيانات وملفات النظام، 
    إلى جانب إمكانية تنزيل أو حذف النسخ السابقة.
-->
<div class="card">
    <div class="card-header d-flex justify-between align-center">
        <h3><i class="fas fa-database"></i> {{ __('Backup') }}</h3>
        <form method="POST" action="{{ route('admin.backup.create') }}" style="display:inline;">
            @csrf
            <button class="btn btn-primary"><i class="fas fa-plus"></i> {{ __('Create Backup') }}</button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('File Size') }}</th>
                        <th>{{ __('Date') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                    <tr>
                        <td><i class="fas fa-file-code"></i> {{ $backup['filename'] }}</td>
                        <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                        <td>{{ date('Y-m-d H:i', $backup['date']) }}</td>
                        <td>
                            <a href="{{ route('admin.backup.download', $backup['filename']) }}" class="btn btn-sm btn-success"><i class="fas fa-download"></i></a>
                            <form method="POST" action="{{ route('admin.backup.destroy', $backup['filename']) }}" style="display:inline;" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">{{ __('No data available') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
