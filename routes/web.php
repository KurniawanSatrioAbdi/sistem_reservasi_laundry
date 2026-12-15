<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceDetailsController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectDetailsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamDetailsController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\FaqsController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BlogStandardController;
use App\Http\Controllers\BlogDetailsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotFoundController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ReservationController;

// ==========================================
// HALAMAN PUBLIK (FRONTEND)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pesan', [HomeController::class, 'pesan'])->name('pesan');
Route::post('/reservasi', [HomeController::class, 'storeReservasi'])->name('reservasi.store');
Route::get('/cek-status', [HomeController::class, 'cekStatus'])->name('cek.status');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/service', [ServiceController::class, 'index'])->name('service');
Route::get('/service-details', [ServiceDetailsController::class, 'index'])->name('service.details');
Route::get('/project', [ProjectController::class, 'index'])->name('project');
Route::get('/project-details', [ProjectDetailsController::class, 'index'])->name('project.details');
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/team-details', [TeamDetailsController::class, 'index'])->name('team.details');
Route::get('/pricing', [PricingController::class, 'index'])->name('pricing');
Route::get('/faqs', [FaqsController::class, 'index'])->name('faqs');
Route::get('/news', [BlogController::class, 'blog'])->name('blog');
Route::get('/news-standard', [BlogStandardController::class, 'index'])->name('blog.standard');
Route::get('/news-details', [BlogDetailsController::class, 'index'])->name('blog.details');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

// Tambahan Alur Reservasi Baru, Pembayaran Midtrans & Tiket QR
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
Route::get('/reservations/{kode}', [ReservationController::class, 'detail'])->name('reservations.detail');
Route::post('/reservations/{kode}/pay', [ReservationController::class, 'pay'])->name('reservations.pay');
Route::post('/reservations/{kode}/verify-payment', [ReservationController::class, 'verifyPayment'])->name('reservations.verify_payment');
Route::post('/midtrans/callback', [ReservationController::class, 'callback'])->name('midtrans.callback');

// ==========================================
// HALAMAN AUTH & ADMIN (XELORO)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminController::class, 'login'])->name('login');
    Route::post('/login', [AdminController::class, 'loginSubmit'])->name('login.post');
    Route::get('/register', [AdminController::class, 'register'])->name('register');
    Route::post('/register', [AdminController::class, 'registerSubmit'])->name('register.post');
});

Route::post('/logout', [AdminController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('index');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Data Reservasi
    Route::get('/reservasi', [AdminController::class, 'reservasiIndex'])->name('reservasi.index');
    Route::post('/reservasi', [AdminController::class, 'reservasiStore'])->name('reservasi.store');
    Route::put('/reservasi/{reservasi}', [AdminController::class, 'reservasiUpdate'])->name('reservasi.update');
    Route::delete('/reservasi/{reservasi}', [AdminController::class, 'reservasiDestroy'])->name('reservasi.destroy');

    // Tambahan Admin: Input Berat Tagihan & Validasi QR Pengambilan
    Route::put('/reservations/{id}/bill', [ReservationController::class, 'updateBill'])->name('reservations.bill');
    Route::post('/reservations/verify-pickup', [ReservationController::class, 'verifyPickup'])->name('reservations.pickup');

    // Layanan & Paket
    Route::get('/layanan', [AdminController::class, 'layananIndex'])->name('layanan.index');
    Route::post('/layanan', [AdminController::class, 'layananStore'])->name('layanan.store');
    Route::put('/layanan/{layanan}', [AdminController::class, 'layananUpdate'])->name('layanan.update');
    Route::delete('/layanan/{layanan}', [AdminController::class, 'layananDestroy'])->name('layanan.destroy');

    // Kalender Jadwal
    Route::get('/kalender', [AdminController::class, 'kalenderIndex'])->name('kalender.index');

    // Laporan Transaksi
    Route::get('/laporan', [AdminController::class, 'laporanIndex'])->name('laporan.index');

    // Inbox, Profile, & Settings
    Route::get('/inbox', [AdminController::class, 'inbox'])->name('inbox');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    Route::put('/settings/password', [AdminController::class, 'passwordUpdate'])->name('settings.password');

    // Notifikasi Real-time & Bahasa Header
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/read', [AdminController::class, 'notificationsRead'])->name('notifications.read');
    Route::get('/lang/{locale}', [AdminController::class, 'switchLanguage'])->name('lang');
});

// ==========================================
// FALLBACK 404 (WAJIB DI PALING BAWAH)
// ==========================================
Route::fallback([NotFoundController::class, 'index']);