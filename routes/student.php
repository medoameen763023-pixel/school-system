<?php

use Illuminate\Support\Facades\Route;

// ─── Student Routes (مسارات الطالب) ───────────────────────────────────────────────
Route::middleware(['auth', 'check_role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('grades', [App\Http\Controllers\Student\GradeController::class, 'index'])->name('grades.index');
    Route::get('homework', [App\Http\Controllers\Student\HomeworkController::class, 'index'])->name('homework.index');
    Route::post('homework/{homework}/submit', [App\Http\Controllers\Student\HomeworkController::class, 'submit'])->name('homework.submit');
    Route::get('timetable', [App\Http\Controllers\Student\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('library', [App\Http\Controllers\Student\LibraryController::class, 'index'])->name('library.index');
    Route::get('quizzes', [App\Http\Controllers\Student\QuizController::class, 'index'])->name('quizzes.index');
    Route::get('quizzes/{quiz}', [App\Http\Controllers\Student\QuizController::class, 'show'])->name('quizzes.show');
    Route::post('quizzes/{quiz}/attempt', [App\Http\Controllers\Student\QuizController::class, 'attempt'])->name('quizzes.attempt');
    Route::get('files', [App\Http\Controllers\Student\FileController::class, 'index'])->name('files.index');
    Route::get('files/{file}/download', [App\Http\Controllers\Student\FileController::class, 'download'])->name('files.download');
    Route::get('exams', [App\Http\Controllers\Student\ExamScheduleController::class, 'index'])->name('exams.index');
    Route::get('transport', [App\Http\Controllers\Student\TransportController::class, 'index'])->name('transport.index');
});
