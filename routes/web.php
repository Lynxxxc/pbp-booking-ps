<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AdminPegawaiController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\MenuOrderController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PegawaiBookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Notifikasi pembayaran dari Midtrans (tanpa login, diverifikasi signature)
Route::post('/midtrans/notifikasi', [MidtransController::class, 'notifikasi'])
    ->name('midtrans.notifikasi');

Route::post('/chatbot', [ChatbotController::class, 'chat'])
    ->middleware('throttle:20,1')
    ->name('chatbot');

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/login/guest', [AuthController::class, 'guestLogin'])->name('login.guest');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/otp', [OtpController::class, 'show'])->name('otp.show');
    Route::post('/otp', [OtpController::class, 'verify'])->name('otp.verify')->middleware('throttle:10,1');
    Route::post('/otp/kirim-ulang', [OtpController::class, 'resend'])->name('otp.resend')->middleware('throttle:5,1');
    Route::get('/lupa-password', [PasswordResetController::class, 'showLinkRequest'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pengguna'])->name('dashboard.pengguna');
    Route::get('/menu', [DashboardController::class, 'menu'])->name('menu');
    Route::post('/menu/{menu}/pesan', [MenuOrderController::class, 'store'])->name('menu.order');
    Route::post('/menu/keranjang/{menu}', [MenuOrderController::class, 'tambahKeranjang'])->name('menu.keranjang.tambah');
    Route::post('/menu/keranjang/{menu}/ubah', [MenuOrderController::class, 'ubahKeranjang'])->name('menu.keranjang.ubah');
    Route::post('/menu/keranjang/{menu}/hapus', [MenuOrderController::class, 'hapusKeranjang'])->name('menu.keranjang.hapus');
    Route::post('/menu/checkout', [MenuOrderController::class, 'checkout'])->name('menu.checkout');
    Route::post('/menu/checkout/{checkout}/bayar-qris', [MenuOrderController::class, 'bayarQris'])->name('menu.checkout.qris');
    Route::post('/menu/checkout/{checkout}/bayar-ewallet', [MenuOrderController::class, 'bayarEwallet'])->name('menu.checkout.ewallet');
    Route::get('/menu/checkout/{checkout}/status', [MenuOrderController::class, 'statusCheckout'])->name('menu.checkout.status');
    Route::post('/menu/checkout/{checkout}/batal', [MenuOrderController::class, 'batalCheckout'])->name('menu.checkout.batal');
    Route::get('/booking/{unit}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{unit}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking-saya', [BookingController::class, 'saya'])->name('booking.saya');
    Route::get('/poin-saya', [DashboardController::class, 'riwayatPoin'])->name('poin.saya');
    Route::post('/booking/{booking}/batal', [BookingController::class, 'batal'])->name('booking.batal');
    Route::post('/booking/{booking}/bayar', [MidtransController::class, 'token'])->name('booking.bayar');
    Route::post('/booking/{booking}/refund', [RefundController::class, 'minta'])->name('booking.refund');
    Route::post('/booking/{booking}/review', [ReviewController::class, 'store'])->name('booking.review');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/booking/{booking}/bayar-qris', [MidtransController::class, 'qris'])->name('booking.bayar-qris');
    Route::get('/booking/{booking}/status-bayar', [MidtransController::class, 'statusBayar'])->name('booking.status-bayar');
});

Route::middleware(['auth', 'role:pegawai,admin'])->group(function () {
    Route::get('/pegawai', [DashboardController::class, 'pegawai'])->name('dashboard.pegawai');
    Route::get('/pegawai/booking', [PegawaiBookingController::class, 'index'])->name('pegawai.booking');
    Route::post('/pegawai/booking/{booking}/tandai-lunas', [PegawaiBookingController::class, 'tandaiLunas'])->name('pegawai.booking.tandai-lunas');
    Route::post('/pegawai/booking/{booking}/konfirmasi', [PegawaiBookingController::class, 'konfirmasi'])->name('pegawai.booking.konfirmasi');
    Route::post('/pegawai/booking/{booking}/checkin', [PegawaiBookingController::class, 'checkin'])->name('pegawai.booking.checkin');
    Route::post('/pegawai/booking/{booking}/selesai', [PegawaiBookingController::class, 'selesai'])->name('pegawai.booking.selesai');
    Route::post('/pegawai/booking/{booking}/refund-setujui', [RefundController::class, 'setujui'])->name('pegawai.refund.setujui');
    Route::post('/pegawai/booking/{booking}/refund-tolak', [RefundController::class, 'tolak'])->name('pegawai.refund.tolak');
    Route::post('/pegawai/pesanan-menu/{order}/selesai', [MenuOrderController::class, 'done'])->name('pegawai.menu-order.done');
    Route::get('/pegawai/walkin', [PegawaiBookingController::class, 'walkinForm'])->name('pegawai.walkin');
    Route::post('/pegawai/walkin', [PegawaiBookingController::class, 'walkinStore'])->name('pegawai.walkin.store');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    Route::get('/admin/menu', [AdminMenuController::class, 'index'])->name('admin.menu.index');
    Route::get('/admin/pembayaran', [AdminPembayaranController::class, 'index'])->name('admin.pembayaran.index');
    Route::post('/admin/menu', [AdminMenuController::class, 'store'])->name('admin.menu.store');
    Route::delete('/admin/menu/{menu}', [AdminMenuController::class, 'destroy'])->name('admin.menu.destroy');
    Route::get('/admin/menu/{menu}/edit', [AdminMenuController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/admin/menu/{menu}', [AdminMenuController::class, 'update'])->name('admin.menu.update');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pegawai', [AdminPegawaiController::class, 'index'])->name('admin.pegawai.index');
    Route::post('/admin/pegawai', [AdminPegawaiController::class, 'store'])->name('admin.pegawai.store');
    Route::delete('/admin/pegawai/{pegawai}', [AdminPegawaiController::class, 'destroy'])->name('admin.pegawai.destroy');
});

Route::middleware(['auth', 'role:pegawai'])->group(function () {
    Route::get('/pegawai/absensi', [AbsensiController::class, 'index'])->name('pegawai.absensi');
    Route::post('/pegawai/absensi', [AbsensiController::class, 'store'])->name('pegawai.absensi.store');
});