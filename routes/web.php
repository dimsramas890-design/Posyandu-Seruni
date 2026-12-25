<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BidanController;
use App\Http\Controllers\Kader1Controller;
use App\Http\Controllers\Kader2Controller;
use Illuminate\Support\Facades\Route;

// General / Autentikasi
Route::get('/', [AuthController::class, 'home'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/password/forgot', [AuthController::class, 'forgotPassword'])->name('password.forgot');

Route::middleware(['auth', 'nocache'])->group(function () {
    Route::post('/password/change', [AuthController::class, 'changePassword'])->name('password.change');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // KADER 1 (6 Halaman + Aksi)
    Route::prefix('kader1')->name('kader1.')->middleware('role:Kader 1')->group(function () {
        Route::get('/dashboard', [Kader1Controller::class, 'dashboard'])->name('dashboard');
        Route::get('/pasien', [Kader1Controller::class, 'pasienIndex'])->name('pasien');
        Route::get('/pasien/tambah', [Kader1Controller::class, 'pasienCreate'])->name('pasien.create');
        Route::post('/pasien', [Kader1Controller::class, 'pasienStore'])->name('pasien.store');
        Route::get('/pasien/edit/{id}', [Kader1Controller::class, 'pasienEdit'])->name('pasien.edit');
        Route::put('/pasien/{id}', [Kader1Controller::class, 'pasienUpdate'])->name('pasien.update');
        Route::delete('/pasien/{id}', [Kader1Controller::class, 'pasienDestroy'])->name('pasien.destroy');
        Route::get('/kunjungan', [Kader1Controller::class, 'kunjunganIndex'])->name('kunjungan');
        Route::post('/kunjungan', [Kader1Controller::class, 'kunjunganStore'])->name('kunjungan.store');
        Route::get('/antrean', [Kader1Controller::class, 'antreanIndex'])->name('antrean');
        Route::post('/antrean/{id}/status', [Kader1Controller::class, 'antreanUpdateStatus'])->name('antrean.status');
    });

    // KADER 2 (5 Halaman + Aksi)
    Route::prefix('kader2')->name('kader2.')->middleware('role:Kader 2')->group(function () {
        Route::get('/dashboard', [Kader2Controller::class, 'dashboard'])->name('dashboard');
        Route::get('/antrean', [Kader2Controller::class, 'antreanIndex'])->name('antrean');
        Route::post('/antrean/{id}/panggil', [Kader2Controller::class, 'panggilUkur'])->name('antrean.panggil');
        Route::get('/pengukuran/balita', [Kader2Controller::class, 'formBalita'])->name('pengukuran.balita');
        Route::post('/pengukuran/balita', [Kader2Controller::class, 'storeBalita'])->name('pengukuran.balita.store');
        Route::get('/pengukuran/ibu-hamil', [Kader2Controller::class, 'formIbuHamil'])->name('pengukuran.ibu-hamil');
        Route::post('/pengukuran/ibu-hamil', [Kader2Controller::class, 'storeIbuHamil'])->name('pengukuran.ibu-hamil.store');
        Route::get('/pengukuran/lansia', [Kader2Controller::class, 'formLansia'])->name('pengukuran.lansia');
        Route::post('/pengukuran/lansia', [Kader2Controller::class, 'storeLansia'])->name('pengukuran.lansia.store');
    });

    // BIDAN (6 Halaman + Aksi)
    Route::prefix('bidan')->name('bidan.')->middleware('role:Bidan')->group(function () {
        Route::get('/dashboard', [BidanController::class, 'dashboard'])->name('dashboard');
        Route::get('/pemeriksaan', [BidanController::class, 'pemeriksaanIndex'])->name('pemeriksaan');
        Route::post('/pemeriksaan/{id}/panggil', [BidanController::class, 'panggilMasuk'])->name('pemeriksaan.panggil');
        Route::get('/pemeriksaan/detail/{id}', [BidanController::class, 'pemeriksaanDetail'])->name('pemeriksaan.detail');
        Route::get('/pemeriksaan/form/{id}', [BidanController::class, 'pemeriksaanForm'])->name('pemeriksaan.form');
        Route::post('/pemeriksaan/form/{id}', [BidanController::class, 'pemeriksaanStore'])->name('pemeriksaan.store');
        Route::get('/riwayat', [BidanController::class, 'riwayatIndex'])->name('riwayat');
        Route::get('/riwayat/detail/{id}', [BidanController::class, 'riwayatDetail'])->name('riwayat.detail');
    });
});
