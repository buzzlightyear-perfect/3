<?php

use App\Http\Controllers\KrsController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Selamat datang di Praktikum Teknologi Web - Framework Laravel!';
});

Route::get('/info-kampus', function () {
    return [
        'universitas' => 'Universitas Jenderal Achmad Yani',
        'fakultas' => 'Fakultas Sains dan Informatika',
        'jurusan' => 'Informatika',
        'tahun' => 2024,
    ];
});

Route::get('/salam/{nama?}', function ($nama = 'Mahasiswa') {
    return 'Halo, Selamat Belajar '.htmlspecialchars($nama).'!';
});

Route::get('/tentang-laboratorium-web', function () {
    return 'Halaman Resmi Laboratorium Komputer dan Teknologi Web.';
})->name('lab.about');

Route::get('/uji-redirect', function () {
    return redirect()->route('lab.about');
});

Route::prefix('akademik')->name('akademik.')->group(function () {
    Route::get('/jadwal', function () {
        return 'Jadwal Perkuliahan Semester Berjalan';
    })->name('jadwal');
    Route::get('/krs', function () {
        return 'Halaman Pengisian Kartu Rencana Studi (KRS)';
    })->name('krs');
    Route::get('/nilai', function () {
        return 'Kartu Hasil Studi (KHS) dan Transkrip Nilai';
    })->name('nilai');
});

Route::get('/krs/{mahasiswa}', [KrsController::class, 'index'])
    ->name('krs.index');
Route::post('/krs/{mahasiswa}', [KrsController::class, 'store'])
    ->name('krs.store');

Route::resource('mahasiswa', MahasiswaController::class);
