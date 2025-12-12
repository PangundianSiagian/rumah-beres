<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\TechnicianController;
use App\Http\Controllers\Web\ChatController;

// Rute Halaman Utama (Landing Page)
Route::get('/', [HomeController::class, 'index']); 

// Rute Pilihan Login/Register
Route::get('/login-option', [AuthController::class, 'loginSelection']);
Route::get('/register-option', [AuthController::class, 'registerSelection']);

// Route Halaman Register Teknisi
Route::get('/register/technician', [AuthController::class, 'registerTechnicianView']);
// Route Submit Form Teknisi
Route::post('/register/technician', [AuthController::class, 'registerTechnicianStore'])->name('register.technician.submit');
// Route Customer
Route::get('/register/customer', [AuthController::class, 'registerCustomerView']);
Route::post('/register/customer', [AuthController::class, 'registerCustomerStore'])->name('register.customer.submit');
// Halaman Verifikasi Teknisi (Khusus Teknisi)
Route::get('/register/technician/verification', [AuthController::class, 'technicianVerificationView']);
Route::post('/register/technician/verification', [AuthController::class, 'technicianVerificationStore'])->name('technician.verification.submit');

// ROUTE LOGIN (BARU)
Route::get('/login', [AuthController::class, 'loginView'])->name('login');
Route::post('/login', [AuthController::class, 'loginStore'])->name('login.submit');
// 1. Input Email
Route::get('/forgot-password', [ForgotPasswordController::class, 'showEmailForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetCode'])->name('password.email');

// 2. Input Kode
Route::get('/forgot-password/verify', [ForgotPasswordController::class, 'showCodeForm'])->name('password.verify');
Route::post('/forgot-password/verify', [ForgotPasswordController::class, 'verifyCode'])->name('password.verify.submit');

// 3. Ganti Password
Route::get('/forgot-password/reset', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/forgot-password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');

// Halaman Detail Order
Route::get('/orders/{id}', [OrderController::class, 'show'])->middleware('auth')->name('orders.show');
// Halaman Kategori Customer (Wajib Login)
Route::get('/categories', [CategoryController::class, 'index'])->middleware('auth')->name('categories.index');
// Halaman Detail Kategori (List Tukang)
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->middleware('auth')->name('categories.show');
// Halaman Profil Teknisi (Detail)
Route::get('/technician/{id}', [TechnicianController::class, 'show'])->middleware('auth')->name('technician.show');
use App\Http\Controllers\Web\BookingController;

// Halaman Form Booking
Route::get('/booking/{technician_id}', [BookingController::class, 'create'])->middleware('auth')->name('booking.create');
Route::post('/booking', [BookingController::class, 'store'])->middleware('auth')->name('booking.store');

// Route untuk melihat Detail Pesanan setelah booking
Route::get('/orders/{id}', [OrderController::class, 'show'])->middleware('auth')->name('orders.show');

// Halaman Chat
Route::get('/booking/{id}/chat', [ChatController::class, 'show'])->middleware('auth')->name('chat.show');
Route::post('/booking/{id}/chat', [ChatController::class, 'store'])->middleware('auth')->name('chat.store');

// Halaman Video Call
Route::get('/booking/{id}/call', [ChatController::class, 'videoCall'])->middleware('auth')->name('chat.video');
// Route untuk Halaman Tracking Map
Route::get('/booking/{id}/track', [OrderController::class, 'track'])->middleware('auth')->name('booking.track');

// ROUTE LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
