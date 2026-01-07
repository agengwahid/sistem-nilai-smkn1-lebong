<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\TahunAjarController;
use App\Http\Controllers\Admin\MengajarController as AdminMengajarController;
use App\Http\Controllers\Admin\NaikKelasController;
use App\Http\Controllers\Admin\WaliSiswaController;
use App\Http\Controllers\Admin\ArsipNilaiController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\MengajarController as GuruMengajarController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\RekapController;
use App\Http\Controllers\Guru\WaliRekapController;
use App\Http\Controllers\Guru\WaliKelasController;
use App\Http\Controllers\Siswa\SiswaDashboardController;
use App\Http\Controllers\Siswa\SiswaNilaiController;
use App\Http\Controllers\Wali\WaliDashboardController;
use App\Http\Controllers\Wali\WaliNilaiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');

    Route::get('/ganti-password', [ProfileController::class, 'editPassword'])
        ->name('password.edit');

    Route::post('/ganti-password', [ProfileController::class, 'updatePassword'])
        ->name('password.update');
});

// routes/web.php
Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('/reset-password/{user}', 
            [\App\Http\Controllers\Admin\UserController::class, 'resetPassword']
        )->name('user.reset-password');
});

Route::middleware(['auth', 'role:admin'])->get('/test-admin', function () {
    return 'ADMIN OK';
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
});

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {
    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas']);
    Route::resource('mapel', MapelController::class);
    Route::resource('mengajar', AdminMengajarController::class)
        ->except(['show','edit','update']);
});

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource(
            'wali-siswa',
            \App\Http\Controllers\Admin\WaliSiswaController::class
        );
});

Route::prefix('admin')
    ->middleware(['auth','role:admin'])
    ->name('admin.')
    ->group(function () {

        Route::get('/tahun-ajar', [TahunAjarController::class,'index'])
            ->name('tahun-ajar.index');

        Route::get('/tahun-ajar/create', [TahunAjarController::class,'create'])
            ->name('tahun-ajar.create');

        Route::post('/tahun-ajar', [TahunAjarController::class,'store'])
            ->name('tahun-ajar.store');

        Route::get('/tahun-ajar/{id}/edit', [TahunAjarController::class,'edit'])
            ->name('tahun-ajar.edit');

        Route::put('/tahun-ajar/{id}', [TahunAjarController::class,'update'])
            ->name('tahun-ajar.update');

        Route::put('/tahun-ajar/{id}/aktifkan', [TahunAjarController::class,'setAktif'])
            ->name('tahun-ajar.aktifkan');

        Route::delete('/tahun-ajar/{id}', [TahunAjarController::class,'destroy'])
            ->name('tahun-ajar.destroy');

        Route::post('/mengajar/{mengajar}/buka-kunci-nilai', [AdminMengajarController::class,'bukaKunciNilai'])
            ->name('nilai.buka');
    });


    Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/naik-kelas', [NaikKelasController::class,'index'])
            ->name('naik-kelas.index');
        Route::post('/naik-kelas', [NaikKelasController::class,'proses'])
            ->name('naik-kelas.proses');
    });

    Route::prefix('admin')->middleware(['auth','role:admin'])->group(function () {

        Route::get('/arsip-nilai', [ArsipNilaiController::class, 'index'])
            ->name('admin.arsip.index');

        Route::get('/arsip-nilai/detail', [ArsipNilaiController::class, 'detail'])
            ->name('admin.arsip-nilai.detail');

        Route::get('/arsip-nilai/export/pdf/{kelas}/{tahun}/{semester}', [ArsipNilaiController::class, 'exportPdf'])
            ->name('admin.arsip.export.pdf');

        Route::get('/arsip-nilai/export/csv/{kelas}/{tahun}/{semester}', [ArsipNilaiController::class, 'exportCsv'])
            ->name('admin.arsip.export.csv');
    });

    Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {

        Route::get('/maintenance', [\App\Http\Controllers\Admin\BackupController::class, 'index'])
            ->name('admin.maintenance');

        // Backup Manual
        Route::post('/backup-database', [\App\Http\Controllers\Admin\BackupController::class, 'backupDatabase']
        )->name('admin.backup.database');

    });

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

    // =====================
    // DASHBOARD
    // =====================
    Route::get('/dashboard', [GuruDashboard::class, 'index'])
        ->name('dashboard');

    // =====================
    // DAFTAR MENGAJAR
    // =====================
    Route::get('/mengajar', [GuruMengajarController::class, 'index'])
        ->name('mengajar.index');

    // =====================
    // HALAMAN KELAS / MAPEL
    // =====================
    Route::get('/mengajar/{mengajar}', [GuruMengajarController::class, 'show'])
        ->name('mengajar.show');

    // =====================
    // MATERI
    // =====================
    Route::post('/mengajar/{mengajar}/materi', [MateriController::class, 'store'])
        ->name('materi.store');

    Route::put('/materi/{materi}', [MateriController::class, 'update'])
        ->name('materi.update');

    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])
        ->name('materi.destroy');

    // =====================
    // NILAI MATERI
    // (TUGAS & UH) - PER SEMESTER
    // =====================
    Route::get('/materi/{materi}/nilai', [NilaiController::class, 'materi'])
        ->name('nilai.materi.edit');

    Route::put('/materi/{materi}/nilai', [NilaiController::class, 'updateMateri'])
        ->name('nilai.materi.update');

    // =====================
    // NILAI UTS (PER SEMESTER)
    // =====================
    Route::get('/mengajar/{mengajar}/uts', [NilaiController::class, 'editUTS'])
        ->name('nilai.uts.edit');

    Route::post('/mengajar/{mengajar}/uts', [NilaiController::class, 'storeUTS'])
        ->name('nilai.uts.store');

    // =====================
    // NILAI UAS (PER SEMESTER)
    // =====================
    Route::get('/mengajar/{mengajar}/uas', [NilaiController::class, 'editUAS'])
        ->name('nilai.uas.edit');

    Route::post('/mengajar/{mengajar}/uas', [NilaiController::class, 'storeUAS'])
        ->name('nilai.uas.store');

    // =====================
    // REKAP NILAI
    // =====================
    Route::get('/mengajar/{mengajar}/rekap', [RekapController::class, 'rekapKelas'])
        ->name('rekap.kelas');

    Route::get('/mengajar/{mengajar}/rekap/pdf', [RekapController::class, 'exportPdf'])
        ->name('rekap.export.pdf');

    Route::get('/mengajar/{mengajar}/rekap/csv', [RekapController::class, 'exportCsv'])
        ->name('rekap.export.csv');
    
    // =====================
    // KUNCI NILAI
    // =====================
    Route::post('/mengajar/{mengajar}/kunci-nilai', [NilaiController::class, 'kunciNilai'])
        ->name('nilai.kunci'); 
        
});

Route::middleware(['auth','role:guru'])
    ->prefix('wali')
    ->name('wali.')
    ->group(function () {

    Route::get('/wali-kelas/{kelas}', [WaliKelasController::class, 'detail'])
            ->name('kelas.detail');

    Route::get('/kelas/{kelas}/rekap', [WaliRekapController::class, 'rekapKelas'])
        ->name('rekap.kelas');

    Route::get('/kelas/{kelas}/rekap/pdf', [WaliRekapController::class, 'exportPdf'])
        ->name('rekap.export.pdf');

});

Route::middleware(['auth','role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

    Route::get('/dashboard', [SiswaDashboardController::class,'index'])
        ->name('dashboard');

    // LIST MAPEL
    Route::get('/nilai', [SiswaNilaiController::class,'index'])
        ->name('nilai.index');

    // DETAIL NILAI PER MAPEL
    Route::get('/nilai/{mengajar}', [SiswaNilaiController::class,'show'])
        ->name('nilai.show');

    Route::get('/riwayat-nilai', [SiswaNilaiController::class,'riwayat'])
        ->name('nilai.riwayat');

    Route::get('/riwayat-nilai/{tahunAjar}/{semester}', [SiswaNilaiController::class,'riwayatDetail'])
        ->name('nilai.riwayat.detail');

});

Route::middleware(['auth','role:wali_siswa'])
    ->prefix('wali')
    ->name('wali.')
    ->group(function () {

    Route::get('/dashboard', [WaliDashboardController::class,'index'])
        ->name('dashboard');

    Route::get('/nilai', [WaliNilaiController::class,'index'])
        ->name('nilai.index');

    Route::get('/nilai/{mengajar}', [WaliNilaiController::class,'show'])
        ->name('nilai.show');

    Route::get('/riwayat-nilai', [WaliNilaiController::class,'riwayat'])
        ->name('nilai.riwayat');

    Route::get('/riwayat-nilai/{tahunAjar}/{semester}', [WaliNilaiController::class,'riwayatDetail'])
        ->name('nilai.riwayat.detail');
});

