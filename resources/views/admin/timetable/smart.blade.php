{{--
    واجهة توليد الجداول الذكي (Smart Timetable Generation)
    تسمح للمدير بتوليد جدول حصص تلقائياً بناءً على إعدادات مخصصة.
    تعرض أيضاً سجل عمليات التوليد السابقة مع إحصائياتها.
--}}
@extends('layouts.app')

@section('header')
    <i class="fas fa-magic"></i> {{ __('توليد الجداول الذكي') }}
@endsection

@section('content')

{{-- ═══ بطاقات المعلومات السريعة ═══ --}}
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 24px;">
    {{-- عدد الصفوف --}}
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $classCount }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">صف دراسي</div>
        <i class="fas fa-school" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- عدد المعلمين --}}
    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $teacherCount }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">معلم فعّال</div>
        <i class="fas fa-chalkboard-teacher" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- عدد التعيينات --}}
    <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 2rem; font-weight: 800;">{{ $assignmentCount }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">تعيين مادة/معلم</div>
        <i class="fas fa-link" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>

    {{-- الفصل الدراسي --}}
    <div style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden;">
        <div style="font-size: 1.2rem; font-weight: 800;">الفصل {{ $semester }} - {{ $academicYear }}</div>
        <div style="font-size: 0.85rem; opacity: 0.9;">الفترة الحالية</div>
        <i class="fas fa-calendar" style="position: absolute; bottom: -5px; left: 10px; font-size: 3rem; opacity: 0.15;"></i>
    </div>
</div>

{{-- ═══ نموذج التوليد الذكي ═══ --}}
<div class="card" style="margin-bottom: 24px;">
    <div class="card-header" style="display: flex; align-items: center; gap: 8px;">
        <i class="fas fa-cogs"></i>
        <strong>إعدادات التوليد الذكي</strong>
    </div>
    <div class="card-body">
        @if($assignmentCount == 0)
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i>
                لا توجد تعيينات مواد/معلمين.
                <a href="{{ route('admin.teacher-subjects.index') }}">قم بتعيين المواد للمعلمين أولاً</a>
                حتى تتمكن الخوارزمية من توليد الجدول.
            </div>
        @else
            <form action="{{ route('admin.timetable.smart.generate') }}" method="POST" onsubmit="return confirm('هل تريد تشغيل خوارزمية التوليد الذكي؟')">
                @csrf

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 16px;">
                    {{-- اسم عملية التوليد --}}
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> اسم العملية <span style="color: red;">*</span></label>
                        <input type="text" name="name" class="form-control" required
                               value="جدول الفصل {{ $semester }} - {{ $academicYear }}"
                               placeholder="مثال: جدول الفصل الأول 2026">
                        <small class="text-muted">اسم وصفي لتمييز هذه العملية</small>
                    </div>

                    {{-- عدد الحصص في اليوم --}}
                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> عدد الحصص في اليوم <span style="color: red;">*</span></label>
                        <select name="periods_per_day" class="form-control" required>
                            <option value="5">5 حصص</option>
                            <option value="6">6 حصص</option>
                            <option value="7" selected>7 حصص</option>
                            <option value="8">8 حصص</option>
                        </select>
                    </div>

                    {{-- الحد الأقصى للحصص المتتالية --}}
                    <div class="form-group">
                        <label><i class="fas fa-layer-group"></i> الحد الأقصى للحصص المتتالية للمعلم</label>
                        <select name="max_consecutive" class="form-control" required>
                            <option value="2">2 حصص متتالية</option>
                            <option value="3" selected>3 حصص متتالية</option>
                            <option value="4">4 حصص متتالية</option>
                            <option value="5">5 حصص متتالية</option>
                        </select>
                        <small class="text-muted">لمنع إرهاق المعلم</small>
                    </div>

                    {{-- القاعات المتاحة --}}
                    <div class="form-group">
                        <label><i class="fas fa-door-open"></i> القاعات المتاحة (اختياري)</label>
                        <input type="text" name="rooms" class="form-control"
                               placeholder="مثال: قاعة 1, قاعة 2, معمل الحاسوب">
                        <small class="text-muted">افصل بين القاعات بفاصلة. اتركه فارغاً إذا لم تكن القاعات محددة</small>
                    </div>
                </div>

                {{-- ملاحظة عن الخوارزمية --}}
                <div class="alert alert-info" style="margin-top: 16px;">
                    <i class="fas fa-info-circle"></i>
                    <strong>كيف تعمل الخوارزمية:</strong>
                    <ul style="margin-top: 8px; margin-bottom: 0;">
                        <li>تمنع تضارب المعلمين (لا يُعيّن معلم في حصتين في نفس الوقت)</li>
                        <li>تمنع تضارب الشُعب (لا تحصل شعبة على حصتين في نفس الوقت)</li>
                        <li>تمنع تضارب القاعات (إذا تم تحديد قاعات)</li>
                        <li>توزّع حصص المعلمين بعدالة عبر أيام الأسبوع</li>
                        <li>تتجنب الحصص المتتالية المرهقة للمعلمين</li>
                        <li>تُنوّع المواد خلال اليوم (لا تكرار نفس المادة في يوم واحد)</li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-primary" style="display: flex; align-items: center; gap: 8px; margin-top: 12px;">
                    <i class="fas fa-magic"></i>
                    توليد الجدول الذكي
                </button>
            </form>
        @endif
    </div>
</div>

{{-- ═══ سجل عمليات التوليد السابقة ═══ --}}
<div class="card">
    <div class="card-header">
        <i class="fas fa-history"></i> سجل عمليات التوليد
    </div>
    <div class="card-body">
        @if($generations->isEmpty())
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                لم يتم توليد أي جدول بعد. استخدم النموذج أعلاه لتوليد جدول جديد.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead style="background: #f8fafc;">
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الفصل / السنة</th>
                            <th>الحالة</th>
                            <th>الإحصائيات</th>
                            <th>التاريخ</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($generations as $gen)
                            <tr>
                                <td>{{ $gen->id }}</td>
                                <td><strong>{{ $gen->name }}</strong></td>
                                <td>الفصل {{ $gen->semester }} - {{ $gen->academic_year }}</td>
                                <td>
                                    {{-- شارة الحالة --}}
                                    @php
                                        $statusLabels = [
                                            'draft' => ['label' => 'مسودة', 'class' => 'secondary'],
                                            'generating' => ['label' => 'قيد التوليد', 'class' => 'warning'],
                                            'completed' => ['label' => 'مكتمل', 'class' => 'info'],
                                            'published' => ['label' => 'منشور', 'class' => 'success'],
                                            'failed' => ['label' => 'فشل', 'class' => 'danger'],
                                        ];
                                        $st = $statusLabels[$gen->status] ?? ['label' => $gen->status, 'class' => 'secondary'];
                                    @endphp
                                    <span class="badge badge-{{ $st['class'] }}" style="padding: 4px 12px; border-radius: 12px; font-size: 0.8rem; background: {{ $gen->status_color }}; color: white;">
                                        {{ $st['label'] }}
                                    </span>
                                </td>
                                <td>
                                    @if($gen->stats)
                                        <small>
                                            حصص: {{ $gen->stats['filled_slots'] ?? '-' }}
                                            | تضاربات: {{ $gen->stats['conflicts'] ?? 0 }}
                                            | توازن: {{ ($gen->stats['teacher_balance'] ?? 0) * 100 }}%
                                            | وقت: {{ $gen->stats['time_ms'] ?? '-' }}ms
                                        </small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td>{{ $gen->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div style="display: flex; gap: 4px;">
                                        {{-- زر النشر (فقط للمكتمل) --}}
                                        @if($gen->status === 'completed')
                                            <form action="{{ route('admin.timetable.smart.publish', $gen) }}" method="POST"
                                                  onsubmit="return confirm('هل تريد نشر هذا الجدول؟ سيتم حذف الجدول القديم واستبداله بالجديد.')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success" title="نشر الجدول">
                                                    <i class="fas fa-upload"></i> نشر
                                                </button>
                                            </form>
                                        @endif

                                        {{-- زر الحذف --}}
                                        @if($gen->status !== 'published')
                                            <form action="{{ route('admin.timetable.smart.delete', $gen) }}" method="POST"
                                                  onsubmit="return confirm('هل تريد حذف هذه العملية؟')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- رسالة الخطأ عند الفشل --}}
                                        @if($gen->status === 'failed' && $gen->error_log)
                                            <button type="button" class="btn btn-sm btn-warning" title="{{ $gen->error_log }}"
                                                    onclick="alert('{{ addslashes($gen->error_log) }}')">
                                                <i class="fas fa-exclamation-triangle"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- ═══ رابط للجدول اليدوي ═══ --}}
<div style="margin-top: 16px;">
    <a href="{{ route('admin.timetable.index') }}" class="btn btn-secondary">
        <i class="fas fa-calendar-alt"></i> الذهاب للجدول اليدوي
    </a>
</div>

@endsection
