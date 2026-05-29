<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Public\GaleriController;
use App\Http\Controllers\Public\KegiatanController;
use App\Http\Controllers\Public\LayananController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Admin\LayananController as AdminLayananController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan.index');
Route::get('/kegiatan/{id}', [KegiatanController::class, 'show'])->name('kegiatan.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{id}', [GaleriController::class, 'show'])->name('galeri.show');
Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/login', '/admin/login');
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('admin.auth')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('kegiatans')->name('kegiatans.')->group(function () {
        Route::get('/', [AdminKegiatanController::class, 'index'])->name('index');
        Route::get('/create', [AdminKegiatanController::class, 'create'])->name('create');
        Route::post('/store', [AdminKegiatanController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [AdminKegiatanController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [AdminKegiatanController::class, 'update'])->name('update');
        Route::get('/delete/{id}', [AdminKegiatanController::class, 'delete'])->name('delete');
    });

    Route::prefix('galeris')->name('galeris.')->group(function () {
        Route::get('/', [AdminGaleriController::class, 'index'])->name('index');
        Route::get('/create', [AdminGaleriController::class, 'create'])->name('create');
        Route::post('/store', [AdminGaleriController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [AdminGaleriController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [AdminGaleriController::class, 'update'])->name('update');
        Route::get('/delete/{id}', [AdminGaleriController::class, 'destroy'])->name('delete');
    });

    Route::prefix('layanans')->name('layanans.')->group(function () {
        Route::get('/', [AdminLayananController::class, 'index'])->name('index');
        Route::get('/create', [AdminLayananController::class, 'create'])->name('create');
        Route::post('/store', [AdminLayananController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [AdminLayananController::class, 'edit'])->name('edit');
        Route::post('/update/{id}', [AdminLayananController::class, 'update'])->name('update');
        Route::get('/delete/{id}', [AdminLayananController::class, 'destroy'])->name('delete');
    });

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::post('/setting/update', [SettingController::class, 'update'])->name('setting.update');

    /*
    |--------------------------------------------------------------------------
    | Legacy Admin URLs
    |--------------------------------------------------------------------------
    |
    | Beberapa view lama masih pernah memakai URL singular. Redirect ini menjaga
    | menu lama tetap masuk ke halaman baru selama proses migrasi Laravel.
    |
    */

    Route::redirect('/kegiatan', '/admin/kegiatans');
    Route::redirect('/kegiatan/create', '/admin/kegiatans/create');
    Route::redirect('/galeri', '/admin/galeris');
    Route::redirect('/galeri/create', '/admin/galeris/create');
    Route::redirect('/layanan', '/admin/layanans');
    Route::redirect('/layanan/create', '/admin/layanans/create');
    Route::redirect('/background', '/admin/setting');
});
