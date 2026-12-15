<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PatientPaymentController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use Illuminate\Support\Facades\Route;

// Halaman Publik (Frontend)
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/profil', [FrontendController::class, 'profile'])->name('public.profile');
Route::get('/dokter', [FrontendController::class, 'doctors'])->name('public.doctors');
Route::get('/poli', [FrontendController::class, 'polis'])->name('public.polis');
Route::get('/jadwal', [FrontendController::class, 'schedules'])->name('public.schedules');
Route::get('/antrean', [FrontendController::class, 'queueBoard'])->name('public.queue');
Route::view('/kontak', 'frontend.contact')->name('public.contact');

Route::get('/daftar-online', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('visits.create')
            : redirect()->route('my-visits.create');
    }

    return redirect()->route('login')
        ->with('info', 'Silakan masuk atau daftar akun pasien terlebih dahulu untuk mendaftar kunjungan.');
})->name('public.register');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Halaman Pengelola & Pasien (Backend)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::resource('patients', PatientController::class)->except(['show']);
        Route::resource('polis', PoliController::class)->except(['show']);
        Route::resource('doctors', DoctorController::class)->except(['show']);
        Route::resource('schedules', ScheduleController::class)->except(['show']);
        Route::resource('visits', VisitController::class)->except(['show']);
        Route::resource('billings', BillingController::class)->only(['index', 'edit', 'update']);
        Route::resource('users', UserController::class)->except(['show']);
        Route::post('/billings/{billing}/pay', [BillingController::class, 'quickPay'])->name('billings.pay');
        Route::get('/reports', [DashboardController::class, 'report'])->name('reports');
    });

    // Area Pasien & Akses Tiket/Kuitansi
    Route::get('/daftar-kunjungan', [VisitController::class, 'myVisits'])->name('my-visits');
    Route::get('/daftar-kunjungan/create', [VisitController::class, 'create'])->name('my-visits.create');
    Route::post('/daftar-kunjungan', [VisitController::class, 'store'])->name('my-visits.store');
    Route::patch('/daftar-kunjungan/{visit}/cancel', [VisitController::class, 'cancel'])->name('visits.cancel');
    Route::get('/kunjungan/{visit}/tiket', [VisitController::class, 'ticket'])->name('visits.ticket');
    Route::get('/pembayaran', [PatientPaymentController::class, 'index'])->name('payments.index');
    Route::post('/pembayaran/{billing}/bayar', [PatientPaymentController::class, 'pay'])->name('payments.pay');
    Route::get('/pembayaran/{billing}/kuitansi', [BillingController::class, 'receipt'])->name('billings.receipt');
});