<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DownloadsController;
use App\Http\Controllers\RequesterAuthController;
use App\Http\Controllers\RequesterPortalController;
use App\Http\Controllers\SocialiteController;
use App\Http\Controllers\StorageFileController;

Route::get('/', [FrontController::class, 'index'])->name('index');
Route::get('/news', [FrontController::class, 'news'])->name('news.index');
Route::get('/news/{slug}', [FrontController::class, 'newsShow'])->name('news.show');
Route::get('/track', [FrontController::class, 'track'])->name('track');

// Requester Authentication & Onboarding
Route::get('/register', [RequesterAuthController::class, 'showRegister'])->name('requester.register');
Route::post('/register', [RequesterAuthController::class, 'register'])->name('requester.register.submit');
Route::post('/register/umis-lookup', [RequesterAuthController::class, 'umisLookup'])->name('requester.register.umis');
Route::get('/login', [RequesterAuthController::class, 'showLogin'])->name('requester.login');
Route::post('/login', [RequesterAuthController::class, 'login'])->name('requester.login.submit');
Route::post('/logout', [RequesterAuthController::class, 'logout'])->name('requester.logout');
Route::get('/forgot-password', [RequesterAuthController::class, 'showForgotPassword'])->name('requester.password.request');
Route::post('/forgot-password', [RequesterAuthController::class, 'sendResetLink'])->name('requester.password.email');
Route::get('/reset-password/{token}', [RequesterAuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [RequesterAuthController::class, 'resetPassword'])->name('requester.password.update');

// Authenticated Requester Frontend Portal
Route::prefix('portal')->name('portal.')->middleware('auth:requester')->group(function () {
    Route::get('/', [RequesterPortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/notifications/{id}/read', [RequesterPortalController::class, 'markNotificationRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [RequesterPortalController::class, 'markAllNotificationsRead'])->name('notifications.read-all');

    Route::get('/profile', [RequesterPortalController::class, 'profile'])->name('profile');
    Route::post('/profile', [RequesterPortalController::class, 'updateProfile'])->name('profile.update');
    Route::post('/degrees', [RequesterPortalController::class, 'storeDegree'])->name('degrees.store');
    Route::delete('/degrees/{schoolDetail}', [RequesterPortalController::class, 'destroyDegree'])->name('degrees.destroy');

    Route::get('/requests', [RequesterPortalController::class, 'requestsIndex'])->name('requests.index');
    Route::get('/requests/create', [RequesterPortalController::class, 'createRequest'])->name('requests.create');
    Route::post('/requests', [RequesterPortalController::class, 'storeRequest'])->name('requests.store');
    Route::get('/requests/courier-options', [RequesterPortalController::class, 'courierOptions'])->name('requests.courier-options');
    Route::post('/requests/calculate-fees', [RequesterPortalController::class, 'calculateFees'])->name('requests.calculate-fees');
    Route::get('/requests/{transcriptRequest}', [RequesterPortalController::class, 'showRequest'])->name('requests.show');
    Route::post('/requests/{transcriptRequest}/pay', [RequesterPortalController::class, 'payRequest'])->name('requests.pay');

    Route::get('/messages', [RequesterPortalController::class, 'messagesIndex'])->name('messages.index');
    Route::post('/requests/{transcriptRequest}/messages', [RequesterPortalController::class, 'sendMessage'])->name('requests.messages.store');

    Route::post('/push/subscribe', [RequesterPortalController::class, 'subscribePush'])->name('push.subscribe');
    Route::post('/push/unsubscribe', [RequesterPortalController::class, 'unsubscribePush'])->name('push.unsubscribe');
    Route::post('/push/test', [RequesterPortalController::class, 'testPush'])->name('push.test');
});

Route::get('/auth/{provider}/redirect', [SocialiteController::class, 'redirect'])->name('socialite.redirect');
Route::get('/auth/{provider}/callback', [SocialiteController::class, 'callback'])->name('socialite.callback');

Route::get('payment/receipt/{id}', [DownloadsController::class, 'receipt'])->name('payment-receipt');
Route::get('/payment/flw-callback', [PaymentController::class, 'flw_callback'])->name('payment.flw-callback');
Route::get('/payment/verification/{transRef}', [PaymentController::class, 'verify_transaction'])->name('verify_payment_button');

Route::get('/portal-files/{path}', [StorageFileController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.file');