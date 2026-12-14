<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\MobileStylistController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SalonOwnerController;
use Illuminate\Support\Facades\Route;

// Public Marketplace & Locale
Route::get('/', [MarketplaceController::class, 'index'])->name('home');
Route::get('/salons/{slug}', [MarketplaceController::class, 'showSalon'])->name('salons.show');
Route::get('/stylists/{slug}', [MarketplaceController::class, 'showStylist'])->name('stylists.show');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::post('/login/demo/{role}', [AuthController::class, 'demoLogin'])->name('login.demo');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Shared Authenticated Endpoints
Route::middleware('auth')->group(function () {
    Route::get('/bookings/{booking}/receipt', [CustomerBookingController::class, 'downloadReceipt'])->name('bookings.receipt');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
});

// 1. Customer Panel
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
    Route::post('/bookings/{booking}/deposit', [CustomerBookingController::class, 'submitDeposit'])->name('bookings.deposit');
    Route::patch('/bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::post('/bookings/{booking}/review', [CustomerBookingController::class, 'storeReview'])->name('bookings.review');
});

// 2. Salon Owner Panel
Route::middleware(['auth', 'role:salon_owner'])->prefix('salon')->name('salon.')->group(function () {
    Route::get('/dashboard', [SalonOwnerController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile', [SalonOwnerController::class, 'saveProfile'])->name('profile.save');
    Route::post('/services', [SalonOwnerController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [SalonOwnerController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [SalonOwnerController::class, 'deleteService'])->name('services.delete');
    Route::patch('/bookings/{booking}/status', [SalonOwnerController::class, 'updateBookingStatus'])->name('bookings.status');
});

// 3. Mobile Stylist Panel
Route::middleware(['auth', 'role:mobile_stylist'])->prefix('stylist')->name('stylist.')->group(function () {
    Route::get('/dashboard', [MobileStylistController::class, 'dashboard'])->name('dashboard');
    Route::post('/profile', [MobileStylistController::class, 'saveProfile'])->name('profile.save');
    Route::post('/services', [MobileStylistController::class, 'storeService'])->name('services.store');
    Route::put('/services/{service}', [MobileStylistController::class, 'updateService'])->name('services.update');
    Route::delete('/services/{service}', [MobileStylistController::class, 'deleteService'])->name('services.delete');
    Route::patch('/bookings/{booking}/status', [MobileStylistController::class, 'updateBookingStatus'])->name('bookings.status');
});

// 4. Admin Panel
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::patch('/salons/{salon}/status', [AdminController::class, 'updateSalonStatus'])->name('salons.status');
    Route::patch('/stylists/{stylist}/status', [AdminController::class, 'updateStylistStatus'])->name('stylists.status');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::patch('/reports/{report}', [AdminController::class, 'updateReport'])->name('reports.update');
});
