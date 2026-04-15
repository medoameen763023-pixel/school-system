@extends('layouts.app')
@section('header')
    <i class="fas fa-user-graduate"></i> {{ __('Student Reports') }}
@endsection

@section('content')
<!--
    واجهة تقارير الطلاب للطابعة (Student Reports Print View)
    تسمح للإدارة باختيار طالب محدد من القائمة المنسدلة وتوليد وطباعة تقريره
    الأكاديمي الشامل (PDF) مباشرة من نفس الصفحة عبر استخدام iframe مخفي.
-->
<div class="card">
    <div class="card-header">{{ __('Student Reports') }}</div>
    <div class="card-body">
        <form id="student-report-form" onsubmit="return generateReport(event)">
            <div class="form-group" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">{{ __('Select Student') }}</label>
                <select name="student_id" id="student_id" class="form-control" required>
                    <option value="">{{ __('Select Student') }}</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">
                            {{ $student->full_name_ar ?? $student->user->name ?? '-' }}
                            ({{ $student->schoolClass->{'name_'.app()->getLocale()} ?? '-' }} - {{ $student->section->section_name ?? '-' }})
                        </option>
                    @endforeach
                </select>
                @error('student_id')
                    <div style="color: #e74c3c; font-size: 0.85rem; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary" id="btn-generate-report">
                <i class="fas fa-file-pdf"></i> {{ __('Generate Report') }}
            </button>
        </form>
        
        <script>
        function generateReport(e) {
            e.preventDefault();
            
            var btn = document.getElementById('btn-generate-report');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التجهيز...';
            document.body.style.cursor = 'wait';
            
            var studentId = document.getElementById('student_id').value;
            if (!studentId) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-file-pdf"></i> {{ __("Generate Report") }}';
                document.body.style.cursor = 'default';
                return false;
            }
            
            // Build form data for POST
            var formData = new FormData();
            formData.append('student_id', studentId);
            formData.append('_token', '{{ csrf_token() }}');
            
            // Fetch the report HTML via POST
            fetch('{{ route("admin.reports.student.generate") }}', {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            })
            .then(function(response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.text();
            })
            .then(function(html) {
                // Remove old print iframe
                var oldFrame = document.getElementById('print-iframe');
                if (oldFrame) oldFrame.remove();
                
                // Create blank same-origin iframe
                var iframe = document.createElement('iframe');
                iframe.id = 'print-iframe';
                iframe.style.position = 'fixed';
                iframe.style.top = '-10000px';
                iframe.style.left = '-10000px';
                iframe.style.width = '1px';
                iframe.style.height = '1px';
                iframe.style.border = '0';
                document.body.appendChild(iframe);
                
                // Strip scripts to prevent double-print
                html = html.replace(/<script[\s\S]*?<\/script>/gi, '');
                
                // Write HTML directly (guaranteed same-origin)
                var doc = iframe.contentDocument || iframe.contentWindow.document;
                doc.open();
                doc.write(html);
                doc.close();
                
                // Wait for images to render, then print
                setTimeout(function() {
                    document.body.style.cursor = 'default';
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-file-pdf"></i> {{ __("Generate Report") }}';
                    try {
                        iframe.contentWindow.focus();
                        iframe.contentWindow.print();
                    } catch(err) {
                        console.error('Print error:', err);
                    }
                }, 600);
            })
            .catch(function(err) {
                document.body.style.cursor = 'default';
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-file-pdf"></i> {{ __("Generate Report") }}';
                console.error('Report fetch error:', err);
                alert('حدث خطأ أثناء إنشاء التقرير. الرجاء المحاولة مرة أخرى.');
            });
            
            return false;
        }
        </script>
    </div>
</div>

@endsection
