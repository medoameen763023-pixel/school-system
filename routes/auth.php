<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store'])
        ->middleware('throttle:3,1');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // ═══ مسارات المصادقة الثنائية (2FA Routes) ═══
    // صفحة إعداد 2FA (عرض QR Code والمفتاح السري)
    Route::get('two-factor/setup', [TwoFactorController::class, 'setup'])->name('two-factor.setup');

    // تفعيل 2FA بعد إدخال الكود الصحيح
    Route::post('two-factor/enable', [TwoFactorController::class, 'enable'])->name('two-factor.enable');

    // إلغاء تفعيل 2FA (يتطلب كلمة المرور)
    Route::post('two-factor/disable', [TwoFactorController::class, 'disable'])->name('two-factor.disable');

    // صفحة إدخال كود التحقق بعد تسجيل الدخول
    Route::get('two-factor/verify', [TwoFactorController::class, 'showVerify'])->name('two-factor.verify');

    // التحقق من كود المصادقة الثنائية
    Route::post('two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify.submit');

    // التحقق باستخدام كود استرداد احتياطي
    Route::post('two-factor/recovery', [TwoFactorController::class, 'verifyRecovery'])->name('two-factor.verify.recovery');

    // إعادة توليد أكواد الاسترداد (يتطلب كلمة المرور)
    Route::post('two-factor/regenerate', [TwoFactorController::class, 'regenerateCodes'])->name('two-factor.regenerate');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
