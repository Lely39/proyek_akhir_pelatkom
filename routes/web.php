<?php
use App\Http\Controllers\{AuthController, BookingController, PaymentController, ProgramController};
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [ProgramController::class, 'home'])->name('home');
Route::get('/program', [ProgramController::class, 'catalog'])->name('catalog');

// Laravel 10 mengarahkan pengguna yang sudah login ke /home
Route::redirect('/home', '/');

// Halaman menu header
foreach (['tentang', 'galeri', 'blog', 'kontak'] as $halaman) {
    Route::view("/$halaman", 'pages.halaman', ['halaman' => $halaman])->name($halaman);
}

// Login dan daftar
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::view('/daftar', 'auth.register')->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pemesanan oleh user
    // Alur reservasi: form, konfirmasi, simpan, tiket
    Route::get('/pesan/{program}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/pesan/{program}', [BookingController::class, 'konfirmasi'])->name('booking.confirm');
    Route::post('/pesan/{program}/simpan', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/pesanan/{booking}/ubah', [BookingController::class, 'edit'])->name('booking.edit');
    Route::patch('/pesanan/{booking}', [BookingController::class, 'update'])->name('booking.update');
    Route::patch('/pesanan/{booking}/batal', [BookingController::class, 'batal'])->name('booking.cancel');
    Route::get('/tiket/{booking}', [BookingController::class, 'tiket'])->name('booking.ticket');
    Route::get('/tiket/{booking}/pdf', [BookingController::class, 'tiketPdf'])->name('booking.ticket.pdf');
    Route::get('/pesanan-saya', [BookingController::class, 'index'])->name('booking.index');
    Route::get('/bayar/{booking}', [PaymentController::class, 'create'])->name('payment.create');
    Route::post('/bayar/{booking}', [PaymentController::class, 'store'])->name('payment.store');

    // Khusus admin
    Route::middleware(IsAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [BookingController::class, 'dashboard'])->name('dashboard');
        Route::patch('/pesanan/{booking}', [BookingController::class, 'updateStatus'])->name('booking.status');
        Route::get('/pembayaran/{booking}/bukti', [PaymentController::class, 'proof'])->name('payment.proof');
        Route::patch('/pembayaran/{booking}', [PaymentController::class, 'verify'])->name('payment.verify');
        Route::get('/rekap/cetak', [BookingController::class, 'cetakRekap'])->name('rekap.cetak');
        Route::resource('programs', ProgramController::class)->except('show');
    });
});
