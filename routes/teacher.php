<?php

use Illuminate\Support\Facades\Route;

// ─── Teacher Routes (مسارات المعلم) ───────────────────────────────────────────────
Route::middleware(['auth', 'check_role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('attendance', [App\Http\Controllers\Teacher\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [App\Http\Controllers\Teacher\AttendanceController::class, 'store'])->name('attendance.store');

    Route::get('grades', [App\Http\Controllers\Teacher\GradeController::class, 'index'])->name('grades.index');
    Route::post('grades', [App\Http\Controllers\Teacher\GradeController::class, 'store'])->name('grades.store');

    Route::resource('homework', App\Http\Controllers\Teacher\HomeworkController::class);
    Route::resource('behavior', App\Http\Controllers\Teacher\BehaviorController::class);
    
    Route::get('timetable', [App\Http\Controllers\Teacher\TimetableController::class, 'index'])->name('timetable.index');

    Route::resource('weekly-plans', App\Http\Controllers\Teacher\WeeklyPlanController::class);
    Route::post('weekly-plans/{weeklyPlan}/submit', [App\Http\Controllers\Teacher\WeeklyPlanController::class, 'submit'])->name('weekly-plans.submit');

    Route::resource('leave-requests', App\Http\Controllers\Teacher\LeaveRequestController::class);
    Route::resource('quizzes', App\Http\Controllers\Teacher\QuizController::class);
    Route::resource('files', App\Http\Controllers\Teacher\FileController::class);
    Route::resource('daily-reports', App\Http\Controllers\Teacher\DailyReportController::class)->only(['index', 'create', 'store']);
    Route::get('exams', [App\Http\Controllers\Teacher\ExamScheduleController::class, 'index'])->name('exams.index');
    
    // الموارد البشرية والرواتب
    Route::get('advances', [App\Http\Controllers\Teacher\AdvanceController::class, 'index'])->name('advances.index');
    Route::post('advances', [App\Http\Controllers\Teacher\AdvanceController::class, 'store'])->name('advances.store');
    Route::get('salaries', [App\Http\Controllers\Teacher\SalaryController::class, 'index'])->name('salaries.index');
});
