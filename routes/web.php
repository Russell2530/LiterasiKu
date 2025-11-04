<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JurnalController;
use Illuminate\Support\Facades\Route;


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
// 🏠 Halaman awal (landing page)
Route::get('/', function () {
    return view('welcome');
});

// 🧑‍🎓 Rute untuk siswa (CRUD jurnal pribadi)
Route::middleware(['auth', 'role:siswa'])->group(function () {
    // Resource otomatis buat index, create, store, edit, update, destroy
    Route::resource('jurnal', JurnalController::class)->except(['show']);

    // Siswa juga diarahkan ke dashboard pribadi
    Route::get('jurnal.index', [JurnalController::class, 'index'])->name('siswa.dashboard');
});

// 👩‍🏫 Rute untuk guru (dashboard pemantauan jurnal)
Route::middleware(['auth', 'role:guru'])->get('/dashboard', [JurnalController::class, 'dashboard'])->name('dashboard');


// 📘 Rute dokumentasi (bisa diakses semua yang login)
Route::get('/dokumentasi', function () {
    return view('dokumentasi');
})->middleware('auth')->name('dokumentasi');

require __DIR__ . '/auth.php';
