<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\MengajarController as AdminMengajarController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboard;
use App\Http\Controllers\Guru\MengajarController as GuruMengajarController;
use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\MateriController;
use App\Http\Controllers\Guru\RekapController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->get('/test-admin', function () {
    return 'ADMIN OK';
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        });
    });

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'));
    Route::resource('guru', GuruController::class);
    Route::resource('siswa', SiswaController::class);
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas']);
    Route::resource('mapel', MapelController::class);
    Route::resource('mengajar', AdminMengajarController::class)
        ->except(['show','edit','update']);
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

    Route::get('/materi/{materi}/edit', [MateriController::class, 'edit'])
        ->name('materi.edit');

    Route::put('/materi/{materi}', [MateriController::class, 'update'])
        ->name('materi.update');

    Route::delete('/materi/{materi}', [MateriController::class, 'destroy'])
        ->name('materi.destroy');

    // =====================
    // NILAI PER MATERI
    // (TUGAS & UH)
    // =====================
    Route::get('/materi/{materi}/nilai', [NilaiController::class, 'materi'])
        ->name('nilai.materi');

    Route::post('/materi/{materi}/nilai', [NilaiController::class, 'storeMateri'])
        ->name('nilai.materi.store');

    Route::get('/materi/{materi}/nilai/edit', [NilaiController::class, 'editMateri'])
    ->name('nilai.materi.edit');

    Route::put('/materi/{materi}/nilai', [NilaiController::class, 'updateMateri'])
        ->name('nilai.materi.update');


    // =====================
    // NILAI UTS
    // =====================
    Route::get('/mengajar/{mengajar}/uts', [NilaiController::class, 'uts'])
        ->name('nilai.uts');

    Route::post('/mengajar/{mengajar}/uts', [NilaiController::class, 'storeUts'])
        ->name('nilai.uts.store');

    // =====================
    // UTS & UAS
    // =====================
    Route::get('/mengajar/{mengajar}/uts', [NilaiController::class, 'editUts'])
        ->name('nilai.uts.edit');

    Route::put('/mengajar/{mengajar}/uts', [NilaiController::class, 'updateUts'])
        ->name('nilai.uts.update');

    Route::get('/mengajar/{mengajar}/uas', [NilaiController::class, 'editUas'])
        ->name('nilai.uas.edit');

    Route::put('/mengajar/{mengajar}/uas', [NilaiController::class, 'updateUas'])
        ->name('nilai.uas.update');

    // =====================
    // REKAP NILAI
    // =====================
    Route::get('/mengajar/{mengajar}/rekap', [RekapController::class, 'rekapKelas'])
        ->name('rekap.kelas');

    Route::post('/mengajar/{mengajar}/nilai-akhir', [NilaiController::class, 'storeAkhir'])
        ->name('nilai.akhir.store');

    Route::get('/mengajar/{mengajar}/rekap/pdf', [RekapController::class, 'exportPdf'])
        ->name('rekap.export.pdf');

    Route::get('/mengajar/{mengajar}/rekap/csv',[RekapController::class, 'exportCsv'])
        ->name('rekap.export.csv');

});



