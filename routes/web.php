
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProfilController;
use App\Http\Controllers\Public\AkademikController;
use App\Http\Controllers\Public\DosenController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\KontakController;
use App\Http\Controllers\Public\FasilitasController;
use App\Http\Controllers\Public\GkmController;
use App\Http\Controllers\Public\MutuController;

use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\DosenAdminController;
use App\Http\Controllers\Admin\BeritaAdminController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\KurikulumAdminController;
use App\Http\Controllers\Admin\FasilitasAdminController;
use App\Http\Controllers\Admin\GkmAdminController;
use App\Http\Controllers\Admin\DokumenMutuAdminController;
use App\Http\Controllers\Admin\AkreditasiAdminController;


// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/akademik', [AkademikController::class, 'index'])->name('akademik');
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen');
Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita:slug}', [BeritaController::class, 'show'])->name('berita.show');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas');
Route::get('/gkm', [GkmController::class, 'index'])->name('gkm');
Route::get('/mutu', [MutuController::class, 'index'])->name('mutu');


// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardAdminController::class, 'index'])
        ->name('dashboard');

    Route::resource('berita', BeritaAdminController::class)->parameters([
        'berita' => 'berita'
    ]);

    Route::resource('dosen', DosenAdminController::class)
        ->except(['show']);

    Route::resource('kurikulum', KurikulumAdminController::class)
        ->except(['show']);

    Route::resource('fasilitas', FasilitasAdminController::class)
        ->except(['show'])
        ->parameters(['fasilitas' => 'fasilitas']);

    Route::resource('gkm', GkmAdminController::class)
        ->except(['show'])
        ->parameters(['gkm' => 'anggota']);

    Route::resource('dokumen-mutu', DokumenMutuAdminController::class)
        ->except(['show'])
        ->parameters(['dokumen-mutu' => 'dokumen']);

    Route::resource('akreditasi', AkreditasiAdminController::class)
        ->except(['show']);

    Route::get('/profil', [AdminProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil', [AdminProfilController::class, 'update'])
        ->name('profil.update');
});
