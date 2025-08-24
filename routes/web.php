<?php

use App\Models\Komentar;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\JadwalPelajaranController;
use App\Http\Controllers\JawabanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\KomentarController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SoalController;
use App\Http\Controllers\TahunAkademikController;
use App\Http\Controllers\TugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;




Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); // untuk logout

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/guru/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard');
    Route::get('/siswa/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');
});
// untuk menu guru 
Route::prefix('admin')->group(function () {
    Route::resource('guru', GuruController::class)->names([
        'index' => 'admin.guru.index',
        'create' => 'admin.guru.create',
        'store' => 'admin.guru.store',
        'edit' => 'admin.guru.edit',
        'update' => 'admin.guru.update',
        'destroy' => 'admin.guru.destroy',
    ]);
});

//untuk jadwal pelajaran
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jadwalpelajaran', JadwalPelajaranController::class);
});

//untuk menu biodata
Route::prefix('admin')->group(function () {
    Route::resource('biodata', BiodataController::class)->names([
        'index' => 'admin.biodata.index',
        'create' => 'admin.biodata.create',
        'store' => 'admin.biodata.store',
        'edit' => 'admin.biodata.edit',
        'update' => 'admin.biodata.update',
        'destroy' => 'admin.biodata.destroy',
    ]);
});


//untuk jawaban
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('jawaban', JawabanController::class);
});


//untuk kelas
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('kelas', KelasController::class)
        ->parameters(['kelas' => 'kelas']);
});

//untuk Komentar
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('komentar', KomentarController::class);
});

// untuk mata pelajaran
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('matapelajaran', MataPelajaranController::class);
});

//untuk materi
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('materi', MateriController::class);
});

// untuk nilai
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('nilai', NilaiController::class);
});

// untuk soal
Route::prefix('admin')->group(function () {
    Route::resource('soal', SoalController::class)->names([
        'index' => 'admin.soal.index',
        'create' => 'admin.soal.create',
        'store' => 'admin.soal.store',
        'edit' => 'admin.soal.edit',
        'update' => 'admin.soal.update',
        'destroy' => 'admin.soal.destroy',
    ]);
});

// untuk tahun akademik
Route::prefix('admin')->group(function () {
Route::resource('tahunakademik', TahunAkademikController::class)->names([
        'index'   => 'admin.tahunakademik.index',
        'create'  => 'admin.tahunakademik.create',
        'store'   => 'admin.tahunakademik.store',
        'edit'    => 'admin.tahunakademik.edit',
        'update'  => 'admin.tahunakademik.update',
        'destroy' => 'admin.tahunakademik.destroy',
    ]);
});

// untuk users
Route::prefix('admin')->group(function () {
Route::resource('user', UserController::class)->names([
    'index' => 'admin.user.index',
        'create' => 'admin.user.create',
        'store' => 'admin.user.store',
        'edit' => 'admin.user.edit',
        'update' => 'admin.user.update',
        'destroy' => 'admin.user.destroy',
    ]);
});

// untuk tugas
Route::prefix('admin')->group(function () {
Route::resource('tugas', TugasController::class)->names([
 'index' => 'admin.tugas.index',
        'create' => 'admin.tugas.create',
        'store' => 'admin.tugas.store',
        'edit' => 'admin.tugas.edit',
        'update' => 'admin.tugas.update',
        'destroy' => 'admin.tugas.destroy',
    ]);
});

Route::get('/siswa/biodata', [SiswaController::class, 'biodata'])->name('siswa.biodata');
