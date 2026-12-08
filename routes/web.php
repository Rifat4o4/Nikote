<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PaymentCallbackController;
use App\Livewire\BookingCheckout;
use App\Livewire\Driver\MyBookings;
use App\Livewire\Owner\ParkingSpaceManager;
use App\Livewire\SearchParking;
use Illuminate\Support\Facades\Route;

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', fn () => view('pages.search'))->name('search');
Route::get('/parking/{parkingSpace}', [BookingController::class, 'show'])->name('parking.show');
Route::post('/parking/{parkingSpace}/hold', [BookingController::class, 'hold'])->name('booking.hold');

Route::get('/faq', fn () => view('pages.faq'))->name('faq');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');
Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

// Booking Flow
Route::get('/booking/{booking}/checkout', fn (\App\Models\Booking $booking) => view('pages.checkout', compact('booking')))->name('booking.checkout');
Route::get('/booking/pass/{code}', [BookingController::class, 'success'])->name('booking.success');
Route::get('/booking/{booking}/navigate', [BookingController::class, 'navigate'])->name('booking.navigate');

// Universal Payment Gateways (Callbacks & IPN Webhooks)
Route::match(['get', 'post'], '/payment/callback/{gateway}', [PaymentCallbackController::class, 'handle'])->name('payment.callback');
Route::post('/payment/ipn/{gateway}', [PaymentCallbackController::class, 'ipn'])->name('payment.ipn');
Route::get('/payment/mock/{payment_id}', [PaymentCallbackController::class, 'mockCheckout'])->name('payment.mock.checkout');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Driver Routes
Route::middleware(['auth', 'role:driver,admin'])->group(function () {
    Route::get('/my-bookings', fn () => view('pages.my-bookings'))->name('driver.bookings');
});

// Protected Owner Routes
Route::middleware(['auth', 'role:owner,admin'])->prefix('owner')->group(function () {
    Route::get('/dashboard', fn () => view('pages.owner-dashboard'))->name('owner.dashboard');
});

// Admin Panel Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/verification', fn () => view('admin.pages.verification'))->name('admin.verification');
    Route::get('/users', fn () => view('admin.pages.users'))->name('admin.users');
    Route::get('/bookings', fn () => view('admin.pages.bookings'))->name('admin.bookings');
    Route::get('/payments', fn () => view('admin.pages.payments'))->name('admin.payments');
    Route::get('/complaints', fn () => view('admin.pages.complaints'))->name('admin.complaints');
    Route::get('/export/bookings', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'exportBookingsCsv'])->name('admin.export.bookings');
    Route::get('/users/{user}/nid/{type}', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'viewNidDocument'])->name('admin.user.nid');
});
