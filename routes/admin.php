<?php

use Illuminate\Support\Facades\Route;

// ─── مسارات المسؤول ─────────────────────────────────────────────────
Route::middleware(['auth', 'check_role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // الهيكل الأكاديمي
    Route::resource('classes', App\Http\Controllers\Admin\ClassController::class);
    Route::post('sections', [App\Http\Controllers\Admin\SectionController::class, 'store'])->name('sections.store');
    Route::put('sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'update'])->name('sections.update');
    Route::delete('sections/{section}', [App\Http\Controllers\Admin\SectionController::class, 'destroy'])->name('sections.destroy');
    Route::resource('subjects', App\Http\Controllers\Admin\SubjectController::class);

    // إدارة المستخدمين
    Route::resource('students', App\Http\Controllers\Admin\StudentController::class);
    Route::resource('teachers', App\Http\Controllers\Admin\TeacherController::class);
    Route::resource('parents', App\Http\Controllers\Admin\ParentController::class);

    // الحضور والغياب
    Route::get('attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'store'])->name('attendance.store');

    // الجدول الدراسي
    Route::get('timetable', [App\Http\Controllers\Admin\TimetableController::class, 'index'])->name('timetable.index');
    Route::post('timetable', [App\Http\Controllers\Admin\TimetableController::class, 'store'])->name('timetable.store');
    Route::delete('timetable/{id}', [App\Http\Controllers\Admin\TimetableController::class, 'destroy'])->name('timetable.destroy');

    // توليد الجداول الذكي
    Route::get('timetable/smart', [App\Http\Controllers\Admin\TimetableController::class, 'smartIndex'])->name('timetable.smart');
    Route::post('timetable/smart/generate', [App\Http\Controllers\Admin\TimetableController::class, 'smartGenerate'])->name('timetable.smart.generate');
    Route::post('timetable/smart/{generation}/publish', [App\Http\Controllers\Admin\TimetableController::class, 'smartPublish'])->name('timetable.smart.publish');
    Route::delete('timetable/smart/{generation}', [App\Http\Controllers\Admin\TimetableController::class, 'smartDelete'])->name('timetable.smart.delete');

    // التنبؤ بالأداء الأكاديمي
    Route::get('predictions', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'index'])->name('predictions.index');
    Route::get('predictions/{prediction}', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'show'])->name('predictions.show');
    Route::post('predictions/run-analysis', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'runAnalysis'])->name('predictions.run');
    Route::post('predictions/analyze-student/{student}', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'analyzeStudent'])->name('predictions.analyze-student');
    Route::post('predictions/{prediction}/acknowledge', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'acknowledge'])->name('predictions.acknowledge');
    Route::post('predictions/{prediction}/update-status', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'updateStatus'])->name('predictions.update-status');
    Route::post('predictions/{prediction}/follow-up-note', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'addFollowUpNote'])->name('predictions.follow-up-note');
    Route::post('predictions/{prediction}/notify-parent', [App\Http\Controllers\Admin\PerformancePredictionController::class, 'sendCustomNotification'])->name('predictions.notify-parent');

    // الدرجات
    Route::get('grades', [App\Http\Controllers\Admin\GradeController::class, 'index'])->name('grades.index');
    Route::get('grades/sheet', [App\Http\Controllers\Admin\GradeController::class, 'gradeSheet'])->name('grades.sheet');
    Route::post('grades', [App\Http\Controllers\Admin\GradeController::class, 'store'])->name('grades.store');
    Route::patch('grades/{grade}', [App\Http\Controllers\Admin\GradeController::class, 'update'])->name('grades.update');
    Route::delete('grades/{grade}', [App\Http\Controllers\Admin\GradeController::class, 'destroy'])->name('grades.destroy');

    // ترقيات الطلاب
    Route::get('promotions', [App\Http\Controllers\Admin\PromotionController::class, 'index'])->name('promotions.index');
    Route::get('promotions/students', [App\Http\Controllers\Admin\PromotionController::class, 'getStudents'])->name('promotions.students');
    Route::post('promotions/promote', [App\Http\Controllers\Admin\PromotionController::class, 'promote'])->name('promotions.promote');
    
    // أرشيف الدرجات
    Route::get('grade-archives', [App\Http\Controllers\Admin\GradeArchiveController::class, 'index'])->name('grade-archives.index');
    Route::get('grade-archives/{student}', [App\Http\Controllers\Admin\GradeArchiveController::class, 'show'])->name('grade-archives.show');

    // الواجبات المنزلية
    Route::resource('homework', App\Http\Controllers\Admin\HomeworkController::class);

    // المكتبة، الرسائل، الإعلانات
    Route::resource('library', App\Http\Controllers\Admin\LibraryController::class);
    Route::post('library/borrow', [App\Http\Controllers\Admin\LibraryController::class, 'borrow'])->name('library.borrow');
    Route::post('library/return', [App\Http\Controllers\Admin\LibraryController::class, 'returnBook'])->name('library.return');
    Route::resource('announcements', App\Http\Controllers\Admin\AnnouncementController::class);

    // التسجيل الإلكتروني
    Route::resource('admissions', App\Http\Controllers\Admin\AdmissionController::class)->only(['index', 'show', 'destroy']);
    Route::post('admissions/{admission}/approve', [App\Http\Controllers\Admin\AdmissionController::class, 'approve'])->name('admissions.approve');
    Route::post('admissions/{admission}/reject', [App\Http\Controllers\Admin\AdmissionController::class, 'reject'])->name('admissions.reject');

    // ميزات المسؤول الجديدة
    Route::resource('exams', App\Http\Controllers\Admin\ExamScheduleController::class);
    Route::resource('daily-reports', App\Http\Controllers\Admin\DailyReportController::class);
    Route::resource('weekly-plans', App\Http\Controllers\Admin\WeeklyPlanController::class);
    Route::post('weekly-plans/{weeklyPlan}/approve', [App\Http\Controllers\Admin\WeeklyPlanController::class, 'approve'])->name('weekly-plans.approve');
    Route::post('weekly-plans/{weeklyPlan}/reject', [App\Http\Controllers\Admin\WeeklyPlanController::class, 'reject'])->name('weekly-plans.reject');
    
    Route::get('leave-requests', [App\Http\Controllers\Admin\LeaveRequestController::class, 'index'])->name('leave-requests.index');
    Route::post('leave-requests/{leaveRequest}/approve', [App\Http\Controllers\Admin\LeaveRequestController::class, 'approve'])->name('leave-requests.approve');
    Route::post('leave-requests/{leaveRequest}/reject', [App\Http\Controllers\Admin\LeaveRequestController::class, 'reject'])->name('leave-requests.reject');

    Route::get('teacher-attendance', [App\Http\Controllers\Admin\TeacherAttendanceController::class, 'index'])->name('teacher-attendance.index');
    Route::post('teacher-attendance', [App\Http\Controllers\Admin\TeacherAttendanceController::class, 'store'])->name('teacher-attendance.store');

    Route::resource('behavior', App\Http\Controllers\Admin\StudentBehaviorController::class);
    Route::resource('calendar', App\Http\Controllers\Admin\CalendarController::class);
    
    Route::get('settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('settings/test-whatsapp', [App\Http\Controllers\Admin\SettingsController::class, 'testWhatsApp'])->name('settings.testWhatsApp');
    Route::post('settings/test-sms', [App\Http\Controllers\Admin\SettingsController::class, 'testSms'])->name('settings.testSms');

    Route::get('front-settings', [App\Http\Controllers\Admin\FrontSettingController::class, 'index'])->name('front_settings.index');
    Route::post('front-settings', [App\Http\Controllers\Admin\FrontSettingController::class, 'store'])->name('front_settings.store');

    // إدارة الصلاحيات
    Route::get('permissions', [App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('permissions.index');
    Route::post('permissions/roles', [App\Http\Controllers\Admin\PermissionController::class, 'storeRole'])->name('permissions.store-role');
    Route::post('permissions/permissions', [App\Http\Controllers\Admin\PermissionController::class, 'storePermission'])->name('permissions.store-permission');
    Route::put('permissions/roles/{role}', [App\Http\Controllers\Admin\PermissionController::class, 'updateRolePermissions'])->name('permissions.update-role');
    Route::post('permissions/assign-role', [App\Http\Controllers\Admin\PermissionController::class, 'assignRole'])->name('permissions.assign-role');
    Route::delete('permissions/roles/{role}', [App\Http\Controllers\Admin\PermissionController::class, 'deleteRole'])->name('permissions.delete-role');

    Route::get('logs', [App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('logs.index');

    // إدارة الحسابات المقفلة
    Route::get('locked-accounts', [App\Http\Controllers\Admin\ActivityLogController::class, 'lockedAccounts'])->name('locked-accounts');
    Route::post('unlock-account/{user}', [App\Http\Controllers\Admin\ActivityLogController::class, 'unlockAccount'])->name('unlock-account');
    // محو جميع السجلات (للمدير الرئيسي فقط)
    Route::delete('logs/clear', [App\Http\Controllers\Admin\ActivityLogController::class, 'clearLogs'])->name('logs.clear');

    Route::get('backup', [App\Http\Controllers\Admin\BackupController::class, 'index'])->name('backup.index');
    Route::post('backup', [App\Http\Controllers\Admin\BackupController::class, 'create'])->name('backup.create');
    Route::get('backup/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'download'])->name('backup.download');
    Route::delete('backup/{filename}', [App\Http\Controllers\Admin\BackupController::class, 'destroy'])->name('backup.destroy');

    // التقارير
    Route::get('reports/attendance', [App\Http\Controllers\Admin\ReportController::class, 'attendance'])->name('reports.attendance');
    Route::get('reports/attendance/pdf', [App\Http\Controllers\Admin\ReportController::class, 'attendancePdf'])->name('reports.attendance.pdf');

    // تقارير الطلاب
    Route::get('reports/students', [App\Http\Controllers\Admin\StudentReportController::class, 'index'])->name('reports.students');
    Route::post('reports/students/generate', [App\Http\Controllers\Admin\StudentReportController::class, 'generate'])->name('reports.student.generate');

    // التقارير الذكية
    Route::get('ai-reports', [App\Http\Controllers\Admin\AiReportController::class, 'index'])->name('ai-reports.index');
    Route::get('ai-reports/sections', [App\Http\Controllers\Admin\AiReportController::class, 'getSections'])->name('ai-reports.sections');
    Route::get('ai-reports/{report}', [App\Http\Controllers\Admin\AiReportController::class, 'show'])->name('ai-reports.show');
    Route::get('ai-reports/{report}/print', [App\Http\Controllers\Admin\AiReportController::class, 'print'])->name('ai-reports.print');
    Route::post('ai-reports/student', [App\Http\Controllers\Admin\AiReportController::class, 'generateStudent'])->name('ai-reports.generate-student');
    Route::post('ai-reports/class', [App\Http\Controllers\Admin\AiReportController::class, 'generateClass'])->name('ai-reports.generate-class');
    Route::post('ai-reports/executive', [App\Http\Controllers\Admin\AiReportController::class, 'generateExecutive'])->name('ai-reports.generate-executive');
    Route::post('ai-reports/batch', [App\Http\Controllers\Admin\AiReportController::class, 'batchGenerate'])->name('ai-reports.batch');
    Route::delete('ai-reports/{report}', [App\Http\Controllers\Admin\AiReportController::class, 'destroy'])->name('ai-reports.destroy');
    Route::delete('ai-reports-all/destroy', [App\Http\Controllers\Admin\AiReportController::class, 'destroyAll'])->name('ai-reports.destroy-all');

    // بدائل المعلمين
    Route::get('substitutes', [App\Http\Controllers\Admin\SubstituteTeacherController::class, 'index'])->name('substitutes.index');
    Route::post('substitutes/suggest', [App\Http\Controllers\Admin\SubstituteTeacherController::class, 'suggest'])->name('substitutes.suggest');
    Route::post('substitutes/apply', [App\Http\Controllers\Admin\SubstituteTeacherController::class, 'apply'])->name('substitutes.apply');
    Route::post('substitutes/{log}/revert', [App\Http\Controllers\Admin\SubstituteTeacherController::class, 'revert'])->name('substitutes.revert');
    Route::post('substitutes/revert-all', [App\Http\Controllers\Admin\SubstituteTeacherController::class, 'revertAll'])->name('substitutes.revert-all');

    // الإدارة المالية
    Route::resource('fee-types', App\Http\Controllers\Admin\FeeTypeController::class)->except(['show']);
    Route::resource('fee-invoices', App\Http\Controllers\Admin\FeeInvoiceController::class)->except(['show']);
    Route::resource('receipts', App\Http\Controllers\Admin\ReceiptController::class)->except(['show', 'edit', 'update']);
    Route::resource('expense-categories', App\Http\Controllers\Admin\ExpenseCategoryController::class)->except(['show', 'create', 'edit']);
    Route::get('expenses/{expense}/print', [App\Http\Controllers\Admin\ExpenseController::class, 'print'])->name('expenses.print');
    Route::resource('expenses', App\Http\Controllers\Admin\ExpenseController::class);
    Route::get('financial-reports', [App\Http\Controllers\Admin\FinancialReportController::class, 'index'])->name('financial-reports.index');

    // إدارة الموارد البشرية والرواتب
    Route::prefix('hr')->name('hr.')->group(function () {
        // رواتب الموظفين (المعلمين والموظفين)
        Route::get('salaries', [App\Http\Controllers\Admin\EmployeeSalaryController::class, 'index'])->name('salaries.index');
        Route::get('salaries/{type}/{id}/edit', [App\Http\Controllers\Admin\EmployeeSalaryController::class, 'edit'])->name('salaries.edit');
        Route::put('salaries/{type}/{id}', [App\Http\Controllers\Admin\EmployeeSalaryController::class, 'update'])->name('salaries.update');

        // الموظفون (الكادر غير التعليمي)
        Route::resource('employees', App\Http\Controllers\Admin\EmployeeController::class);

        // السلف
        Route::get('advances', [App\Http\Controllers\Admin\EmployeeAdvanceController::class, 'index'])->name('advances.index');
        Route::get('advances/create', [App\Http\Controllers\Admin\EmployeeAdvanceController::class, 'create'])->name('advances.create');
        Route::post('advances', [App\Http\Controllers\Admin\EmployeeAdvanceController::class, 'store'])->name('advances.store');
        Route::post('advances/{advance}/approve', [App\Http\Controllers\Admin\EmployeeAdvanceController::class, 'approve'])->name('advances.approve');
        Route::delete('advances/{advance}', [App\Http\Controllers\Admin\EmployeeAdvanceController::class, 'destroy'])->name('advances.destroy');

        // الرواتب الشهرية
        Route::resource('payrolls', App\Http\Controllers\Admin\PayrollController::class)->except(['edit', 'update']);
        Route::post('payrolls/{payroll}/approve', [App\Http\Controllers\Admin\PayrollController::class, 'approve'])->name('payrolls.approve');
        Route::post('payrolls/{payroll}/mark-paid', [App\Http\Controllers\Admin\PayrollController::class, 'markAsPaid'])->name('payrolls.markAsPaid');

        // قسائم الرواتب
        Route::get('slips/{slip}/edit', [App\Http\Controllers\Admin\PayrollController::class, 'editSlip'])->name('payrolls.slips.edit');
        Route::put('slips/{slip}', [App\Http\Controllers\Admin\PayrollController::class, 'updateSlip'])->name('payrolls.slips.update');
        Route::get('slips/{slip}/pdf', [App\Http\Controllers\Admin\PayrollController::class, 'slipPdf'])->name('payrolls.slips.pdf');
    });

    // الخصومات
    Route::resource('discounts', App\Http\Controllers\Admin\DiscountController::class);

    // إدارة المسؤولين (المسؤولون الفرعيون)
    Route::resource('admins', App\Http\Controllers\Admin\AdminManagementController::class)->except(['show']);

    // تصدير ملفات PDF
    Route::get('receipts/{receipt}/pdf', [App\Http\Controllers\Admin\ReceiptController::class, 'exportPdf'])->name('receipts.pdf');
    Route::get('fee-invoices/{feeInvoice}/pdf', [App\Http\Controllers\Admin\FeeInvoiceController::class, 'exportPdf'])->name('fee-invoices.pdf');
    Route::get('students/{student}/certificate', [App\Http\Controllers\Admin\StudentController::class, 'certificate'])->name('students.certificate');
    Route::get('students/{student}/id-card', [App\Http\Controllers\Admin\StudentController::class, 'idCard'])->name('students.idCard');
    Route::get('grades/report/{student}', [App\Http\Controllers\Admin\GradeController::class, 'reportCard'])->name('grades.reportCard');

    // ملف PDF للجدول الدراسي
    Route::get('timetable/pdf', [App\Http\Controllers\Admin\TimetableController::class, 'exportPdf'])->name('timetable.pdf');

    // تعيين مواد المعلم
    Route::get('teacher-subjects', [App\Http\Controllers\Admin\TeacherSubjectController::class, 'index'])->name('teacher-subjects.index');
    Route::post('teacher-subjects', [App\Http\Controllers\Admin\TeacherSubjectController::class, 'store'])->name('teacher-subjects.store');
    Route::delete('teacher-subjects/{id}', [App\Http\Controllers\Admin\TeacherSubjectController::class, 'destroy'])->name('teacher-subjects.destroy');

    // إدارة النقل
    Route::prefix('transport')->name('transport-')->group(function () {
        Route::resource('routes', App\Http\Controllers\Admin\TransportRouteController::class);
        Route::resource('vehicles', App\Http\Controllers\Admin\TransportVehicleController::class);
        Route::resource('subscribers', App\Http\Controllers\Admin\TransportSubscriberController::class)
            ->parameters(['subscribers' => 'transportSubscriber']);
        Route::get('api/vehicles-by-route', [App\Http\Controllers\Admin\TransportSubscriberController::class, 'getVehiclesByRoute'])->name('api.vehicles-by-route');
    });
});
