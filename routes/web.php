<?php

use App\Http\Controllers\DosenController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\ProdiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/hello-world', function () {
    return "Hello World";
});

Route::get('/loginPage', [LoginController::class, 'login_page'])->name('login');
Route::post('/handleLogin', [LoginController::class, 'handle_login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/home', [HomeController::class, 'home'])->name('dashboard');

        // route data dosen
        Route::prefix('dosen')->group(function () {
            Route::get('/data_dosen', [DosenController::class, 'index']);
            Route::get('/view_form_tambah_data_dosen', [DosenController::class, 'create']);
            Route::post('/tambah_data_dosen', [DosenController::class, 'store']);
            Route::get('/view_form_edit_data_dosen/{dosen}', [DosenController::class, 'edit']);
            Route::put('/edit_data_dosen/{dosen}', [DosenController::class, 'update']);
            Route::delete('/delete_data_dosen/{dosen}', [DosenController::class, 'destroy']);
        });

        // route data prodi
        Route::prefix('prodi')->group(function () {
            Route::get('/data_prodi', [ProdiController::class, 'index']);
            Route::get('/view_form_tambah_data_prodi', [ProdiController::class, 'create']);
            Route::post('/tambah_data_prodi', [ProdiController::class, 'store']);
            Route::get('/view_form_edit_data_prodi/{prodi}', [ProdiController::class, 'edit']);
            Route::put('/edit_data_prodi/{prodi}', [ProdiController::class, 'edit']);
            Route::delete('/delete_data_prodi/{prodi}', [ProdiController::class, 'destroy']);
        });


        // route data mahasiswa
        Route::prefix('mahasiswa')->group(function () {
            Route::get('/data_mahasiswa', [MahasiswaController::class, 'index']);
            Route::get('/view_form_tambah_data_mahasiswa', [MahasiswaController::class, 'create']);
            Route::post('/tambah_data_mahasiswa', [MahasiswaController::class, 'store']);
            Route::get('/view_form_edit_data_mahasiswa/{mahasiswa}', [MahasiswaController::class, 'edit']);
            Route::put('/edit_data_mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update']);
            Route::delete('/delete_data_mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy']);
        });

        // route mata kuliah
        Route::prefix('matakuliah')->group(function () {
            Route::get('/data_matakuliah', [MatakuliahController::class, 'index']);
            Route::get('/view_form_tambah_data_matakuliah', [MatakuliahController::class, 'create']);
            Route::post('/tambah_data_matakuliah', [MatakuliahController::class, 'store']);
            Route::get('/view_form_edit_data_matakuliah/{matakuliah}', [MatakuliahController::class, 'edit']);
            Route::put('/edit_data_matakuliah/{matakuliah}', [MatakuliahController::class, 'update']);
        });
    });
});
