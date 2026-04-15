<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    return view('welcome');
});

// التسجيل الإلكتروني
Route::get('/admission', [App\Http\Controllers\Front\AdmissionController::class, 'create'])->name('front.admission.create');
Route::post('/admission', [App\Http\Controllers\Front\AdmissionController::class, 'store'])->name('front.admission.store');

// تبديل اللغة (عربي / إنجليزي)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['ar', 'en'])) {
        Session::put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

// لوحة التحكم - توجيه حسب الدور
Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ─── Role-based Routes (المسارات حسب الدور) ─────────────────────────────────────
require __DIR__.'/admin.php';
require __DIR__.'/teacher.php';
require __DIR__.'/student.php';
require __DIR__.'/parent.php';

// ─── Shared Routes (مسارات مشتركة) ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // مسارات مشابهة لـ API لطلبات AJAX
    Route::get('/api/sections/{class}', function (App\Models\SchoolClass $class) {
        return $class->sections;
    });

    Route::get('/api/students/{section}', function (App\Models\Section $section) {
        return $section->students()->with('user')->get();
    });

    // التقويم (مشترك لجميع الأدوار - للقراءة فقط)
    Route::get('/calendar', [App\Http\Controllers\SharedCalendarController::class, 'index'])->name('calendar.index');

    // الرسائل (مشتركة لجميع الأدوار)
    Route::get('/messages', [App\Http\Controllers\SharedMessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/create', [App\Http\Controllers\SharedMessageController::class, 'create'])->name('messages.create');
    Route::post('/messages', [App\Http\Controllers\SharedMessageController::class, 'store'])->name('messages.store');

    // الإرسال الجماعي (متاح للمدير فقط) — يجب أن يكون قبل {message} لتجنب التعارض
    Route::get('/messages/bulk', [App\Http\Controllers\SharedMessageController::class, 'bulkCreate'])->name('messages.bulk');
    Route::post('/messages/bulk', [App\Http\Controllers\SharedMessageController::class, 'bulkSend'])->name('messages.bulk.send');

    // مسارات الرسائل بمعرّف ديناميكي — يجب أن تكون بعد المسارات الثابتة
    Route::get('/messages/{message}', [App\Http\Controllers\SharedMessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{message}/reply', [App\Http\Controllers\SharedMessageController::class, 'reply'])->name('messages.reply');

    // الملف الشخصي
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
