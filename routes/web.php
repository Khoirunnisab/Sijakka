<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SistemAduanController;
use App\Http\Controllers\Admin\AduanController;
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\KategoriFasilitasController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanAduanController;
/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [SistemAduanController::class, 'beranda']);
Route::get('/buat-aduan', [SistemAduanController::class, 'buatAduan']);
Route::post('/buat-aduan', [SistemAduanController::class, 'simpanAduan']);

Route::get('/cek-status', [SistemAduanController::class, 'cekStatus']);
Route::post('/cek-status', [SistemAduanController::class, 'cariStatus']);

Route::get('/tentang', [SistemAduanController::class, 'tentang']);
Route::get('/kontak', [SistemAduanController::class, 'kontak']);

Route::view('/aduan-sukses', 'aduan-sukses');

/*
|--------------------------------------------------------------------------
| ADMIN AUTH
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminLoginController::class, 'index'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'authenticate'])
    ->name('admin.login.process');

Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| ADMIN PANEL (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('admin.dashboard');

    Route::get('/data-aduan', [AduanController::class, 'index'])
        ->name('admin.dataaduan');

    Route::get('/data-aduan/{aduan}', [AduanController::class, 'show'])
        ->name('admin.dataaduan.show');

    Route::put('/data-aduan/{aduan}/update', [AduanController::class, 'update'])
        ->name('admin.dataaduan.update');
    
    Route::get('/kategori-fasilitas', [KategoriFasilitasController::class, 'index'])->name('admin.kategorifasilitas');
    Route::post('/kategori-fasilitas', [KategoriFasilitasController::class, 'store']);
    Route::put('/kategori-fasilitas/{id}', [KategoriFasilitasController::class, 'update']);
    Route::delete('/kategori-fasilitas/{id}', [KategoriFasilitasController::class, 'destroy']);

    Route::get('/laporanaduan', [LaporanAduanController::class, 'index'])
        ->name('admin.laporanaduan');
    Route::get('/laporanaduan/pdf', [LaporanAduanController::class, 'cetakPdf'])
        ->name('admin.laporanaduanpdf');

});




