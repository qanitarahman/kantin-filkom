<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Mahasiswa\PemesananController;
use App\Http\Controllers\Mahasiswa\PesananSayaController;
use App\Http\Controllers\Penjual\AntreanController;
use App\Http\Controllers\Penjual\MenuController;
use App\Http\Controllers\Penjual\PesananMasukController;
use App\Http\Middleware\EnsurePeran;
use App\Models\Akun;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login dan peran
// (UI-14: penjual yang berhasil login membuka Pesanan Masuk)
Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return redirect()->route(
        Auth::user()->peran === Akun::PERAN_PENJUAL ? 'penjual.pesanan.index' : 'mahasiswa.menu'
    );
});

// Hanya untuk yang belum login
Route::middleware('guest')->group(function () {
    // Nama 'login' dipakai Laravel untuk mengarahkan tamu yang belum login
    Route::get('/login', fn () => redirect()->route('login.mahasiswa'))->name('login');

    Route::get('/login/mahasiswa', [LoginController::class, 'tampilFormMahasiswa'])->name('login.mahasiswa');
    Route::post('/login/mahasiswa', [LoginController::class, 'loginMahasiswa']);

    Route::get('/login/penjual', [LoginController::class, 'tampilFormPenjual'])->name('login.penjual');
    Route::post('/login/penjual', [LoginController::class, 'loginPenjual']);

    Route::get('/daftar/mahasiswa', [RegisterController::class, 'tampilFormMahasiswa'])->name('daftar.mahasiswa');
    Route::post('/daftar/mahasiswa', [RegisterController::class, 'simpanMahasiswa']);

    Route::get('/daftar/penjual', [RegisterController::class, 'tampilFormPenjual'])->name('daftar.penjual');
    Route::post('/daftar/penjual', [RegisterController::class, 'simpanPenjual']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Area Mahasiswa
Route::middleware(['auth', EnsurePeran::class . ':' . Akun::PERAN_MAHASISWA])
    ->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        // Pilih kantin & menu, buat pesanan (UI-01)
        Route::get('/menu', [PemesananController::class, 'pilihMenu'])->name('menu');
        Route::post('/pesanan', [PemesananController::class, 'simpan'])->name('pesanan.store');

        // Status pesanan (UI-05), tindak lanjut stok habis (UI-03), pembayaran (UI-06)
        Route::get('/pesanan', [PesananSayaController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/daftar', [PesananSayaController::class, 'daftar'])->name('pesanan.daftar');
        Route::post('/pesanan/{idPesanan}/batal', [PesananSayaController::class, 'batalkan'])->whereNumber('idPesanan')->name('pesanan.batal');
        Route::post('/pesanan/{idPesanan}/pesan-ulang', [PesananSayaController::class, 'pesanUlang'])->whereNumber('idPesanan')->name('pesanan.ulang');
        Route::get('/pesanan/{idPesanan}/pembayaran', [PesananSayaController::class, 'pembayaran'])->whereNumber('idPesanan')->name('pesanan.pembayaran');
        Route::post('/pesanan/{idPesanan}/pembayaran', [PesananSayaController::class, 'simpanPembayaran'])->whereNumber('idPesanan')->name('pesanan.pembayaran.simpan');
    });

// Area Penjual Kantin
Route::middleware(['auth', EnsurePeran::class . ':' . Akun::PERAN_PENJUAL])
    ->prefix('penjual')->name('penjual.')->group(function () {
        // Pesanan Masuk (UI-02, UC-02)
        Route::get('/pesanan', [PesananMasukController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/daftar', [PesananMasukController::class, 'daftar'])->name('pesanan.daftar');
        Route::post('/pesanan/item/{idItem}/status', [PesananMasukController::class, 'tandaiItem'])->whereNumber('idItem')->name('pesanan.item');
        Route::post('/pesanan/{idPesanan}/terima', [PesananMasukController::class, 'terima'])->whereNumber('idPesanan')->name('pesanan.terima');

        // Antrean (UI-10), Kelola Status (UI-04), Konfirmasi Pengambilan (UI-07)
        Route::get('/antrean', [AntreanController::class, 'index'])->name('antrean.index');
        Route::get('/antrean/{idPesanan}', [AntreanController::class, 'kelola'])->whereNumber('idPesanan')->name('antrean.kelola');
        Route::post('/antrean/{idPesanan}/status', [AntreanController::class, 'ubahStatus'])->whereNumber('idPesanan')->name('antrean.status');
        Route::get('/antrean/{idPesanan}/pengambilan', [AntreanController::class, 'pengambilan'])->whereNumber('idPesanan')->name('antrean.pengambilan');
        Route::post('/antrean/{idPesanan}/pembayaran', [AntreanController::class, 'konfirmasiPembayaran'])->whereNumber('idPesanan')->name('antrean.pembayaran');
        Route::post('/antrean/{idPesanan}/ambil', [AntreanController::class, 'konfirmasiPengambilan'])->whereNumber('idPesanan')->name('antrean.ambil');

        // Kelola menu (UI-09)
        Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
        Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
        Route::post('/menu/{idMenu}/ubah', [MenuController::class, 'update'])->whereNumber('idMenu')->name('menu.update');
        Route::post('/menu/{idMenu}/hapus', [MenuController::class, 'destroy'])->whereNumber('idMenu')->name('menu.destroy');
    });
