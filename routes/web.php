<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingChatController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\MobileStylistController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaymentSandboxController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalonOwnerController;
use App\Http\Controllers\WaitlistController;
use App\Http\Controllers\WebRtcCallController;
use Illuminate\Support\Facades\Route;

// Public Marketplace, Services, Salons, Barbers, Slots, Gallery Photos & Locale
Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/services', [MarketplaceController::class, 'servicesPage'])->name('services.index');
Route::get('/salons', [MarketplaceController::class, 'salonsPage'])->name('salons.index');
Route::get('/mobile-stylists', [MarketplaceController::class, 'mobileHub'])->name('mobile.hub');
Route::get('/salons/{slug}', [MarketplaceController::class, 'showSalon'])->name('salons.show');
Route::get('/stylists/{slug}', [MarketplaceController::class, 'showStylist'])->name('stylists.show');
Route::get('/providers/{type}/{id}/slots', [MarketplaceController::class, 'availableSlots'])
    ->whereIn('type', ['salon', 'mobile_stylist'])
    ->name('providers.slots');
Route::get('/photos/{photo}', [MarketplaceController::class, 'servePhoto'])->name('photos.show');
Route::get('/avatars/{user}', [ProfileController::class, 'serveAvatar'])->name('avatars.show');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
    Route::post('/login/demo/{role}', [AuthController::class, 'demoLogin'])->middleware('throttle:15,1')->name('login.demo');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
});

// Password Reset (accessible even if browser already holds an active session)
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->middleware('throttle:6,1')->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:6,1')->name('password.update');

Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
    ->name('verification.verify');

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// OTP / Email Verification Gate (for authenticated but unverified accounts)
Route::middleware('auth')->group(function () {
    Route::get('/verify-account', [AuthController::class, 'showVerifyOtp'])->name('verification.notice');
    Route::post('/verify-account/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:otp-verify')->name('verification.otp');
    Route::post('/verify-account/check-email', [AuthController::class, 'checkEmailVerified'])->middleware('throttle:otp-verify')->name('verification.check_email');
    Route::post('/verify-account/resend', [AuthController::class, 'resendOtp'])->middleware('throttle:otp-resend')->name('verification.resend_otp');
    Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
});

// Shared Verified Authenticated Endpoints
Route::middleware(['auth', 'verified_otp'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/edit', [ProfileController::class, 'editForm'])->name('profile.edit_form');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroyAccount'])->name('profile.destroy');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::post('/profile/switch-role/{role}', [ProfileController::class, 'switchDemoRole'])->name('profile.switch_role');
    Route::post('/email/verify-code', [ProfileController::class, 'verifyCode'])
        ->middleware('throttle:10,1')
        ->name('verification.code');
    Route::post('/email/verification-notification', [ProfileController::class, 'resendVerification'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read_all');

    Route::get('/bookings/{booking}/receipt', [CustomerBookingController::class, 'downloadReceipt'])->name('bookings.receipt');
    Route::post('/reports', [ReportController::class, 'store'])->middleware('throttle:10,1')->name('reports.store');

    Route::get('/bookings/{booking}/chat', [BookingChatController::class, 'show'])->name('bookings.chat.show');
    Route::get('/bookings/{booking}/messages', [BookingChatController::class, 'messages'])->name('bookings.chat.messages');
    Route::post('/bookings/{booking}/messages', [BookingChatController::class, 'store'])->middleware('throttle:60,1')->name('bookings.chat.store');
    Route::get('/bookings/{booking}/messages/{message}/attachment', [BookingChatController::class, 'attachment'])->name('bookings.chat.attachment');

    Route::post('/bookings/{booking}/call/signal', [WebRtcCallController::class, 'sendSignal'])->middleware('throttle:120,1')->name('bookings.call.signal');
    Route::get('/bookings/{booking}/call/signals', [WebRtcCallController::class, 'pollSignals'])->name('bookings.call.signals');
});

// 1. Customer Panel
Route::middleware(['auth', 'verified_otp', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/deposit', [CustomerBookingController::class, 'submitDeposit'])->name('bookings.deposit');
    Route::patch('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [CustomerBookingController::class, 'storeReview'])->name('bookings.review');
    Route::post('/waitlist', [WaitlistController::class, 'store'])->name('waitlist.store');
    Route::post('/waitlist/{waitlist}/confirm', [WaitlistController::class, 'confirm'])->name('waitlist.confirm');
    Route::delete('/waitlist/{waitlist}', [WaitlistController::class, 'destroy'])->name('waitlist.destroy');
    Route::get('/payments/sandbox/{booking}', [PaymentSandboxController::class, 'show'])->name('sandbox.show');
    Route::post('/payments/sandbox/{booking}', [PaymentSandboxController::class, 'process'])->name('sandbox.process');
    Route::get('/waitlist/{waitlist}/sandbox', [PaymentSandboxController::class, 'showWaitlist'])->name('waitlist.sandbox.show');
    Route::post('/waitlist/{waitlist}/sandbox', [PaymentSandboxController::class, 'processWaitlist'])->name('waitlist.sandbox.process');
});

// 2. Salon Owner Panel
Route::middleware(['auth', 'verified_otp', 'role:salon_owner'])->prefix('salon')->name('salon.')->group(function () {
    Route::get('/dashboard', [SalonOwnerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile/edit', [SalonOwnerController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [SalonOwnerController::class, 'saveProfile'])->name('profile.save');
    Route::post('/services', [SalonOwnerController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [SalonOwnerController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [SalonOwnerController::class, 'deleteService'])->name('services.delete');
    Route::post('/photos', [SalonOwnerController::class, 'storePhoto'])->name('photos.store');
    Route::delete('/photos/{photo}', [SalonOwnerController::class, 'deletePhoto'])->name('photos.delete');
    Route::post('/schedule', [SalonOwnerController::class, 'saveWorkingSchedule'])->name('schedule.save');
    Route::post('/time-blocks', [SalonOwnerController::class, 'storeTimeBlock'])->name('time_blocks.store');
    Route::delete('/time-blocks/{block}', [SalonOwnerController::class, 'deleteTimeBlock'])->name('time_blocks.delete');
    Route::patch('/bookings/{booking}/status', [SalonOwnerController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::get('/subscription/sandbox/{plan}', [PaymentSandboxController::class, 'showSubscription'])->name('subscription.sandbox.show');
    Route::post('/subscription/sandbox/{plan}', [PaymentSandboxController::class, 'processSubscription'])->name('subscription.sandbox.process');
});

// 3. Mobile Stylist Panel
Route::middleware(['auth', 'verified_otp', 'role:mobile_stylist'])->prefix('stylist')->name('stylist.')->group(function () {
    Route::get('/dashboard', [MobileStylistController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile/edit', [MobileStylistController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [MobileStylistController::class, 'saveProfile'])->name('profile.save');
    Route::post('/services', [MobileStylistController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [MobileStylistController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [MobileStylistController::class, 'deleteService'])->name('services.delete');
    Route::post('/photos', [MobileStylistController::class, 'storePhoto'])->name('photos.store');
    Route::delete('/photos/{photo}', [MobileStylistController::class, 'deletePhoto'])->name('photos.delete');
    Route::post('/schedule', [MobileStylistController::class, 'saveWorkingSchedule'])->name('schedule.save');
    Route::post('/time-blocks', [MobileStylistController::class, 'storeTimeBlock'])->name('time_blocks.store');
    Route::delete('/time-blocks/{block}', [MobileStylistController::class, 'deleteTimeBlock'])->name('time_blocks.delete');
    Route::patch('/bookings/{booking}/status', [MobileStylistController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::get('/subscription/sandbox/{plan}', [PaymentSandboxController::class, 'showStylistSubscription'])->name('subscription.sandbox.show');
    Route::post('/subscription/sandbox/{plan}', [PaymentSandboxController::class, 'processStylistSubscription'])->name('subscription.sandbox.process');
});

// 4. Platform Owner & Admin Panel
Route::middleware(['auth', 'verified_otp', 'role:platform_owner,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/staff', [AdminController::class, 'createStaffAdmin'])->name('staff.store');
    Route::patch('/salons/{salon}/status', [AdminController::class, 'updateSalonStatus'])->name('salons.status');
    Route::delete('/salons/{salon}', [AdminController::class, 'deleteSalon'])->name('salons.delete');
    Route::patch('/stylists/{stylist}/status', [AdminController::class, 'updateStylistStatus'])->name('stylists.status');
    Route::delete('/stylists/{stylist}', [AdminController::class, 'deleteStylist'])->name('stylists.delete');
    Route::patch('/bookings/{booking}/status', [AdminController::class, 'updateBookingStatus'])->name('bookings.status');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
    Route::patch('/reports/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
    Route::patch('/reviews/{review}/toggle', [AdminController::class, 'toggleReviewVisibility'])->name('reviews.toggle');
});
