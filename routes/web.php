<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\RaporController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/kelas/pilih/{kelas}', [BerandaController::class, 'pilihKelas'])->name('kelas.pilih');
    Route::post('/agenda', [BerandaController::class, 'tambahAgenda'])->name('agenda.simpan');
    Route::delete('/agenda/{agenda}', [BerandaController::class, 'hapusAgenda'])->name('agenda.hapus');

    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::post('/absensi/simpan', [AbsensiController::class, 'simpan'])->name('absensi.simpan');
    Route::post('/absensi/semua-hadir', [AbsensiController::class, 'semuaHadir'])->name('absensi.semua_hadir');

    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');
    Route::post('/nilai', [NilaiController::class, 'simpan'])->name('nilai.simpan');
    Route::post('/nilai/aspek', [NilaiController::class, 'tambahAspek'])->name('nilai.aspek');
    Route::get('/nilai/export', [NilaiController::class, 'export'])->name('nilai.export');

    Route::get('/rapor', [RaporController::class, 'index'])->name('rapor.index');
    Route::post('/rapor/generate', [RaporController::class, 'generate'])->name('rapor.generate');
    Route::post('/rapor', [RaporController::class, 'simpan'])->name('rapor.simpan');

    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::post('/kelas/siswa', [KelasController::class, 'siswaSimpan'])->name('kelas.siswa.simpan');
    Route::delete('/kelas/siswa/{siswa}', [KelasController::class, 'siswaHapus'])->name('kelas.siswa.hapus');
    Route::post('/kelas/guru', [KelasController::class, 'guruSimpan'])->name('kelas.guru.simpan');
    Route::delete('/kelas/guru/{pengguna}', [KelasController::class, 'guruHapus'])->name('kelas.guru.hapus');
    Route::post('/kelas/admin', [KelasController::class, 'kelasSimpan'])->name('kelas.admin.simpan');
    Route::delete('/kelas/admin/{kelas}', [KelasController::class, 'kelasHapus'])->name('kelas.admin.hapus');
});
