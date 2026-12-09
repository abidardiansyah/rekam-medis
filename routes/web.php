<?php

use App\Http\Controllers\AntreanController;
use App\Http\Controllers\AntreanV2Controller;
use App\Http\Controllers\ApotekController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\JadwalDokterController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PengaturanObatController;
use App\Http\Controllers\PerawatController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\PoliController;
use App\Http\Controllers\SpesialisasiController;
use App\Http\Controllers\WorkScheduleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::view('/master-data/hari-libur', 'master-data.hari-libur')->name('master-libur.index');
    Route::view('/master-data', 'master-data.index')->name('master-data.index');
    Route::get('/master-data/jadwal', [WorkScheduleController::class, 'master'])->name('master-jadwal.index');
    Route::get('/master-data/pengaturan-obat', [PengaturanObatController::class, 'index'])->name('master-pengaturan-obat.index');
    Route::post('/master-data/pengaturan-obat', [PengaturanObatController::class, 'store'])->name('master-pengaturan-obat.store');
    Route::put('/master-data/pengaturan-obat/{obatReference}', [PengaturanObatController::class, 'update'])->name('master-pengaturan-obat.update');
    Route::delete('/master-data/pengaturan-obat/{obatReference}', [PengaturanObatController::class, 'destroy'])->name('master-pengaturan-obat.destroy');
    Route::get('/master-data/poli', [PoliController::class, 'index'])->name('master-poli.index');
    Route::post('/master-data/poli', [PoliController::class, 'store'])->name('master-poli.store');
    Route::put('/master-data/poli/{poli}', [PoliController::class, 'update'])->name('master-poli.update');
    Route::delete('/master-data/poli/{poli}', [PoliController::class, 'destroy'])->name('master-poli.destroy');
    Route::get('/master-data/spesialisasi', [SpesialisasiController::class, 'index'])->name('master-spesialisasi.index');
    Route::post('/master-data/spesialisasi', [SpesialisasiController::class, 'store'])->name('master-spesialisasi.store');
    Route::put('/master-data/spesialisasi/{spesialisasi}', [SpesialisasiController::class, 'update'])->name('master-spesialisasi.update');
    Route::delete('/master-data/spesialisasi/{spesialisasi}', [SpesialisasiController::class, 'destroy'])->name('master-spesialisasi.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('dokter', DokterController::class);
    Route::resource('perawat', PerawatController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('jadwal-dokter', JadwalDokterController::class);
    Route::resource('registrasi', RegistrasiController::class);
    Route::get('/api/registrasi/available-doctors', [RegistrasiController::class, 'getAvailableDoctors']);
    Route::get('/api/registrasi/booked-slots', [RegistrasiController::class, 'getBookedSlots']);
    Route::resource('antrean', AntreanController::class);
    Route::post('/display-antrean/audio/{registrasi}', [AntreanController::class, 'claimAudio'])->name('display-antrean.audio');
    Route::get('/display-antrean', [AntreanController::class, 'display'])->name('display-antrean');
    Route::post('antrean-v2/{registrasi}/nomor', [AntreanV2Controller::class, 'issue']);
    Route::post('antrean-v2/{registrasi}/panggil', [AntreanV2Controller::class, 'panggil']);
    Route::post('antrean-v2/{registrasi}/periksa', [AntreanV2Controller::class, 'periksa']);
    Route::post('antrean-v2/{registrasi}/selesai', [AntreanV2Controller::class, 'selesai']);
    Route::get('antrean-v2', [AntreanV2Controller::class, 'index'])->name('antrean-v2.index');
    Route::resource('obat', ApotekController::class)->parameters(['obat' => 'apotek']);
    Route::get('/display-antrean-kasir', [\App\Http\Controllers\KasirController::class, 'display'])->name('display-antrean-kasir');
    Route::get('/kasir', [\App\Http\Controllers\KasirController::class, 'index'])->name('kasir.index');
    Route::get('/kasir/{record}', [\App\Http\Controllers\KasirController::class, 'show'])->name('kasir.show');
    Route::post('/kasir/{record}/penyerahan', [\App\Http\Controllers\KasirController::class, 'serahkan'])->name('kasir.serahkan');
    Route::post('/kasir/{record}', [\App\Http\Controllers\KasirController::class, 'bayar'])->name('kasir.bayar');
    Route::get('/apotek', [\App\Http\Controllers\KasirApotekController::class, 'index'])->name('apotek.index');
    Route::post('/apotek', [\App\Http\Controllers\KasirApotekController::class, 'store'])->name('apotek.store');
    Route::get('/apotek/riwayat', [\App\Http\Controllers\KasirApotekController::class, 'history'])->name('apotek.history');
    Route::post('/rekam-medis/kunjungan/{registrasi}/periksa', [RekamMedisController::class, 'periksa'])->name('rekam-medis.periksa');
    Route::resource('rekam-medis', RekamMedisController::class);
    Route::resource('work-schedules', WorkScheduleController::class);
    Route::get('work-schedules/{workSchedule}/assign', [WorkScheduleController::class, 'assign'])->name('work-schedules.assign');
    Route::post('work-schedules/{workSchedule}/assign', [WorkScheduleController::class, 'storeAssignment'])->name('work-schedules.store-assignment');
    Route::delete('schedule-assignments/{assignment}', [WorkScheduleController::class, 'destroyAssignment'])->name('work-schedules.destroy-assignment');

    // AJAX API routes
    Route::get('/api/rekam-medis/search-pasien', [RekamMedisController::class, 'searchPasien']);
    Route::get('/api/rekam-medis/pasien/{id}', [RekamMedisController::class, 'getPasienDetail']);
    Route::get('/api/rekam-medis/{id}', [RekamMedisController::class, 'show']);
    Route::get('/api/dokters', [RekamMedisController::class, 'getDokters']);
    Route::get('/api/obats', [RekamMedisController::class, 'getObats']);
    Route::post('/api/rekam-medis', [RekamMedisController::class, 'store']);
    Route::put('/api/rekam-medis/{id}', [RekamMedisController::class, 'update']);
    Route::delete('/api/rekam-medis/{id}', [RekamMedisController::class, 'destroy']);
    Route::get('/api/jadwal-dokter/{dokter_id}', [JadwalDokterController::class, 'byDokter']);
});


