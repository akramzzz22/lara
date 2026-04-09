<?php
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Siswa1Controller;
use App\Http\Controllers\Siswa2Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\TSiswaController;

Route::get('/siswa', [TSiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [TSiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [TSiswaController::class, 'store'])->name('siswa.store');



Route::get('/kelas', [KelasController::class, 'index']);
Route::get('/kelas/create', [KelasController::class, 'create']);
Route::post('/kelas', [KelasController::class, 'store']);

Route::get('/kelas/{id}/edit', [KelasController::class, 'edit']);
Route::put('/kelas/{id}', [KelasController::class, 'update']);
Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);





Route::get('/', function () {
    return view('welcome');
});

Route::get('/belajar', [SiswaController::class, 'index']);

Route::get('/moses', [Siswa1Controller::class, 'index']);

Route::get('/aidil', [Siswa2Controller::class, 'index']);

