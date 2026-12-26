<?php

/*
|--------------------------------------------------------------------------
| RUTE WEB — Aplikasi Pemesanan Wrapping
|--------------------------------------------------------------------------
| File ini mendefinisikan semua rute yang bisa diakses via browser.
| Terdiri dari: halaman publik (landing page), halaman terproteksi
| (dashboard customer), serta fitur admin (offline orders & laporan).
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\AutentikasiAdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\TransaksiController;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Route;

/*
 * Middleware throttle:180,1 — Proteksi agar user tidak melakukan
 * spam/serangan DoS tanpa menghambat navigasi dan interaksi checkout normal.
 */
Route::middleware('throttle:180,1')->group(function () {

    // ====================================================================
    // RUTE PUBLIK — Landing page & halaman yang bisa diakses siapa saja
    // ====================================================================

    // Endpoint monitoring khusus localhost (cek kesehatan aplikasi)
    Route::get('/metrics', function () {
        $allowedIps = ['127.0.0.1', '::1'];
        if (! in_array(request()->ip(), $allowedIps)) {
            abort(403, 'Akses ditolak.');
        }

        return response("# HELP app_status Application status\n# TYPE app_status gauge\napp_status 1\n", 200)
            ->header('Content-Type', 'text/plain; version=0.0.4');
    });

    Route::get('/', [BerandaController::class, 'index'])->name('home');
    Route::get('/profil-perusahaan', [BerandaController::class, 'profile'])->name('profil.perusahaan');
    Route::get('/tentang-kami', [BerandaController::class, 'tentangKami'])->name('tentang-kami');
    Route::get('/layanan', [BerandaController::class, 'layanan'])->name('layanan');
    Route::get('/katalog-layanan', [PelangganController::class, 'katalog'])->name('katalog.user');
    Route::get('/galeri-karya', [GaleriController::class, 'index'])->name('galeri.user');
    Route::get('/galeri/{kategori}', [GaleriController::class, 'kategori'])->name('galeri.kategori');
    Route::get('/kebijakan-privasi', [BerandaController::class, 'kebijakanPrivasi'])->name('kebijakan-privasi');
    Route::get('/testimoni', [TestimoniController::class, 'index'])->name('testimoni.index');

    // [REMOVED] KALKULATOR WRAPPING & ESTIMASI BIAYA
    // Fitur dinonaktifkan sesuai permintaan pengguna; URL lama dialihkan ke booking.
    Route::redirect('/kalkulator-wrapping', '/booking/buat')->name('kalkulator.index');
    Route::redirect('/admin/login.', '/admin/login');
    Route::post('/admin/login', [AutentikasiAdminController::class, 'login'])->name('admin.login.submit');

    // Logout via POST ??? wajib POST untuk menghindari Error 419 dan keamanan
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout.post');

    // Logout via GET ??? hanya untuk menampilkan pesan, dilarang untuk aksi
    Route::get('/logout', function () {
        return response()->json(['message' => 'Method Not Allowed'], 405);
    })->name('logout.get');

    // ====================================================================
    // RUTE TERPROTEKSI — Wajib login + verifikasi email
    // ====================================================================
    Route::middleware(['auth'])->group(function () {

        // Dashboard & Profile — bisa diakses oleh admin maupun user biasa
        Route::middleware('role:user')->group(function () {
            Route::get('/dashboard', [PelangganController::class, 'dashboard'])->name('dashboard');

            Route::controller(ProfilController::class)->group(function () {
                Route::get('/profile', 'edit')->name('profile.edit');
                Route::patch('/profile', 'update')->name('profile.update');
                Route::delete('/profile', 'destroy')->name('profile.destroy');
            });
        });

        // ================================================================
        // RUTE KHUSUS ADMIN — Hanya dapat diakses oleh role:admin
        // ================================================================
        Route::middleware('role:admin')->group(function () {
            // Cetak laporan penjualan
            Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
        });

        // ================================================================
        // HUB TRANSAKSI TERPADU (FASE 1)
        // ================================================================
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/tagihan', [TransaksiController::class, 'tagihan'])->name('transaksi.tagihan');

        // ================================================================
        // KERANJANG BELANJA
        // ================================================================
        Route::prefix('keranjang')->group(function () {
            Route::get('/', [KeranjangController::class, 'index'])->name('keranjang.index');
            Route::post('/tambah', [KeranjangController::class, 'tambah'])->name('keranjang.tambah');
            Route::post('/pilihan', [KeranjangController::class, 'simpanPilihan'])->name('keranjang.pilihan');
            Route::patch('/update/{id}', [KeranjangController::class, 'update'])->name('keranjang.update');
            Route::delete('/hapus/{id}', [KeranjangController::class, 'hapus'])->name('keranjang.hapus');
            Route::delete('/kosongkan', [KeranjangController::class, 'kosongkan'])->name('keranjang.kosongkan');
        });

        // ================================================================
        // PESANAN / ORDER
        // ================================================================
        Route::prefix('pesanan')->group(function () {
            Route::get('/', [PesananController::class, 'index'])->name('pesanan.index');

            // Direct order diarahkan ke Booking Jadwal (Fase Integrasi)
            Route::get('/buat', function () {
                $packageId = request('package_id');
                return redirect()->route('booking.create', $packageId ? ['layanan_id' => $packageId] : []);
            })->name('pesanan.direct-order');

            // Checkout keranjang dengan barang terpilih
            Route::get('/checkout', [PesananController::class, 'checkoutForm'])->name('pesanan.checkout.form');

            Route::post('/checkout', [PesananController::class, 'checkout'])->name('pesanan.checkout.store');
            Route::get('/{id}', [PesananController::class, 'show'])->name('pesanan.show');
            Route::get('/{id}/invoice', [PesananController::class, 'invoice'])->name('pesanan.invoice');
            Route::post('/{id}/upload-bukti', [PesananController::class, 'uploadBukti'])->name('pesanan.upload-bukti');

            // Alur 1: Rating per layanan dalam pesanan (hanya status selesai)
            Route::get('/{id}/rating', [PenilaianController::class, 'form'])->name('pesanan.rating.form');
            Route::post('/{id}/rating', [PenilaianController::class, 'store'])->name('pesanan.rating.store');
        });

        // ================================================================
        // RESERVASI / BOOKING — Fitur reservasi jadwal pengerjaan wrapping
        // ================================================================
        Route::prefix('booking')->name('booking.')->group(function () {
            Route::get('/', [ReservasiController::class, 'index'])->name('index');
            Route::get('/buat', [ReservasiController::class, 'create'])->name('create');
            Route::post('/', [ReservasiController::class, 'store'])
                ->middleware('throttle:15,1')
                ->name('store');
            Route::get('/{id}', [ReservasiController::class, 'show'])->name('show');
            Route::get('/{id}/invoice', [ReservasiController::class, 'invoice'])->name('invoice');
            Route::get('/{id}/garansi', [ReservasiController::class, 'garansi'])->name('garansi');
            Route::post('/{id}/upload-bukti', [ReservasiController::class, 'uploadBukti'])
                ->middleware('throttle:10,1')
                ->name('upload-bukti');
            Route::post('/{id}/cancel', [ReservasiController::class, 'cancel'])->name('cancel');

            // Rating Booking (Hanya untuk booking berstatus selesai)
            Route::post('/{id}/rating', [PenilaianController::class, 'storeBooking'])->name('rating.store');
        });

        // Endpoint Terpadu Quick Submit Rating (Modal)
        Route::post('/rating/quick-submit', [PenilaianController::class, 'quickSubmit'])->name('rating.quick-submit');
    });
});

// Rute auth default Laravel Breeze (login, register, forgot password, dll)
require __DIR__.'/auth.php';
