<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController, MahasiswaController, MataKuliahController, NilaiController};

Route::get('/', [HomeController::class, 'index'])->name('beranda');
Route::resource('mahasiswa', MahasiswaController::class)->except(['create', 'show']);
Route::resource('matakuliah', MataKuliahController::class)->except(['create', 'show']);
Route::resource('nilai', NilaiController::class)->except(['create', 'show']);
