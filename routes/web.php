<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/tentang-kami', [HomeController::class, 'tentang'])->name('tentang');
Route::get('/kontak', [HomeController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [HomeController::class, 'sendKontak'])->name('kontak.send');
Route::get('/produk/{id}', [HomeController::class, 'showProduct'])->name('produk.show');

// Cart (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [HomeController::class, 'cart'])->name('cart');
    Route::post('/cart/add', [HomeController::class, 'cartAdd'])->name('cart.add');
    Route::patch('/cart/{id}', [HomeController::class, 'cartUpdate'])->name('cart.update');
    Route::delete('/cart/{id}', [HomeController::class, 'cartRemove'])->name('cart.remove');
    Route::post('/cart/checkout', [HomeController::class, 'cartCheckout'])->name('cart.checkout');

    // Order routes
    Route::get('/pesanan/{id}/konfirmasi', [HomeController::class, 'orderKonfirmasi'])->name('order.konfirmasi');
    Route::post('/pesanan/{id}/konfirmasi', [HomeController::class, 'orderSetDikonfirmasi'])->name('order.konfirmasi.post');
    Route::post('/pesanan/{id}/batalkan', [HomeController::class, 'orderBatalkan'])->name('order.batalkan');
    Route::get('/pesanan', [HomeController::class, 'orderRiwayat'])->name('order.riwayat');
});

// Auth Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.post');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
    
    // Password Reset Routes
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout Route (Auth only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Google OAuth Routes
Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Admin Routes (Auth + specific email for simplicity)
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    // A real app would use a Gate or Role-based middleware, but for this demo we'll check in controller
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Produk
    Route::resource('produk', AdminController::class)->names('produk')->parameters(['produk' => 'product']);
    
    // Kategori
    Route::get('kategori', [AdminController::class, 'kategoriIndex'])->name('kategori.index');
    Route::post('kategori', [AdminController::class, 'kategoriStore'])->name('kategori.store');
    Route::delete('kategori/{id}', [AdminController::class, 'kategoriDestroy'])->name('kategori.destroy');
    
    // Pengguna
    Route::get('pengguna', [AdminController::class, 'penggunaIndex'])->name('pengguna.index');
    Route::delete('pengguna/{id}', [AdminController::class, 'penggunaDestroy'])->name('pengguna.destroy');
    
    // Pengaturan
    Route::get('pengaturan', [AdminController::class, 'pengaturanIndex'])->name('pengaturan.index');
    Route::post('pengaturan', [AdminController::class, 'pengaturanStore'])->name('pengaturan.store');
    
    // Pesan Masuk
    Route::get('pesan', [AdminController::class, 'pesanIndex'])->name('pesan.index');
    Route::get('pesan/{id}', [AdminController::class, 'pesanShow'])->name('pesan.show');
    Route::delete('pesan/{id}', [AdminController::class, 'pesanDestroy'])->name('pesan.destroy');

    // Pesanan
    Route::get('pesanan', [AdminController::class, 'pesananIndex'])->name('pesanan.index');
});
