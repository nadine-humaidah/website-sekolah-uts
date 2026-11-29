<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\ProfilSekolahController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StrukturOrganisasiController;
use App\Http\Controllers\AdminPpdbController;
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/profil', [ProfilSekolahController::class, 'index'])->name('profil.index');
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
Route::post('/ppdb', [PpdbController::class, 'store'])->middleware('throttle:5,1')->name('ppdb.store');
Route::get('/berita',      [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('berita.show');
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/guru/dashboard', [DashboardController::class, 'guruDashboard'])
        ->name('guru.dashboard')->middleware('role:guru');
    Route::get('/siswa/dashboard', [DashboardController::class, 'siswaDashboard'])
        ->name('siswa.dashboard')->middleware('role:siswa');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin,guru')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('berita', BeritaController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['berita' => 'berita']);
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/ppdb', [AdminPpdbController::class, 'index'])->name('ppdb.index');
        Route::patch('/ppdb/{pendaftaran}/status', [AdminPpdbController::class, 'updateStatus'])->name('ppdb.status');
        Route::resource('berita', BeritaController::class)
            ->only(['edit', 'update', 'destroy'])
            ->parameters(['berita' => 'berita']);
        Route::resource('struktur-organisasi', StrukturOrganisasiController::class)
            ->except(['show'])
            ->parameters(['struktur-organisasi' => 'strukturOrganisasi']);
        Route::resource('guru', GuruController::class)->except(['show']);
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::resource('staff', StaffController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';