<?php

use Illuminate\Support\Facades\Route;

// ─── Parent Routes (مسارات ولي الأمر) ────────────────────────────────────────────────
Route::middleware(['auth', 'check_role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('grades', [App\Http\Controllers\ParentPortal\GradeController::class, 'index'])->name('grades.index');
    Route::get('attendance', [App\Http\Controllers\ParentPortal\AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('homework', [App\Http\Controllers\ParentPortal\HomeworkController::class, 'index'])->name('homework.index');
    Route::get('timetable', [App\Http\Controllers\ParentPortal\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('quizzes', [App\Http\Controllers\ParentPortal\QuizController::class, 'index'])->name('quizzes.index');
    Route::get('announcements', [App\Http\Controllers\ParentPortal\AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('exams', [App\Http\Controllers\ParentPortal\ExamScheduleController::class, 'index'])->name('exams.index');
    Route::get('transport', [App\Http\Controllers\ParentPortal\TransportController::class, 'index'])->name('transport.index');
    
    // الرسوم والمدفوعات
    Route::get('fees', [App\Http\Controllers\ParentPortal\FeeController::class, 'index'])->name('fees.index');
    Route::get('fees/{invoice}/export-pdf', [App\Http\Controllers\ParentPortal\FeeController::class, 'exportPdf'])->name('fees.exportPdf');
    
    // المدفوعات الإلكترونية
    Route::get('payments/checkout/{invoice}', [App\Http\Controllers\ParentPortal\PaymentController::class, 'checkout'])->name('payments.checkout');
    Route::get('payments/success', [App\Http\Controllers\ParentPortal\PaymentController::class, 'success'])->name('payments.success');
    Route::get('payments/cancel', [App\Http\Controllers\ParentPortal\PaymentController::class, 'cancel'])->name('payments.cancel');
});
