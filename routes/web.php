<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{MahasiswaController, MataKuliahController, NilaiController};

Route::redirect('/', '/nilai');
Route::resource('mahasiswa', MahasiswaController::class)->except(['create', 'show']);
Route::resource('matakuliah', MataKuliahController::class)->except(['create', 'show']);
Route::resource('nilai', NilaiController::class)->except(['create', 'show']);
