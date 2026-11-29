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
use App\Http\Controllers\AcademicController;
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
    Route::get('/guru/jadwal', [AcademicController::class, 'teacherSchedules'])
        ->name('guru.academic.schedules')->middleware('role:guru');
    Route::get('/siswa/dashboard', [DashboardController::class, 'siswaDashboard'])
        ->name('siswa.dashboard')->middleware('role:siswa');
    Route::get('/siswa/rapor', [AcademicController::class, 'reportCard'])
        ->name('siswa.report-card')->middleware('role:siswa');
    Route::get('/siswa/jadwal', [AcademicController::class, 'studentSchedule'])
        ->name('siswa.academic.schedule')->middleware('role:siswa');

    Route::middleware('role:admin,staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'staffDashboard'])->name('dashboard');
        Route::get('/ppdb', [AdminPpdbController::class, 'index'])->name('ppdb.index');
        Route::patch('/ppdb/{pendaftaran}/status', [AdminPpdbController::class, 'updateStatus'])->name('ppdb.status');
        Route::resource('siswa', SiswaController::class)->only(['index', 'edit', 'update']);
        Route::resource('struktur-organisasi', StrukturOrganisasiController::class)
            ->only(['index', 'edit', 'update'])
            ->parameters(['struktur-organisasi' => 'strukturOrganisasi']);
        Route::get('/akademik/jadwal', [AcademicController::class, 'schedules'])->name('academic.schedules');
        Route::post('/akademik/kelas', [AcademicController::class, 'storeClassroom'])->name('academic.classrooms.store');
        Route::post('/akademik/jadwal', [AcademicController::class, 'storeSchedule'])->name('academic.schedules.store');
        Route::put('/akademik/jadwal/{schedule}', [AcademicController::class, 'updateSchedule'])->name('academic.schedules.update');
        Route::delete('/akademik/jadwal/{schedule}', [AcademicController::class, 'destroySchedule'])->name('academic.schedules.destroy');
    });

    Route::middleware('role:admin,guru,staff')->group(function () {
        Route::get('/akademik/jadwal/{schedule}/presensi', [AcademicController::class, 'attendance'])->name('academic.attendance');
        Route::put('/akademik/jadwal/{schedule}/presensi', [AcademicController::class, 'saveAttendance'])->name('academic.attendance.save');
        Route::get('/akademik/nilai', [AcademicController::class, 'grades'])->name('academic.grades');
        Route::post('/akademik/nilai', [AcademicController::class, 'storeGrade'])->name('academic.grades.store');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin,guru,staff')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('berita', BeritaController::class)
            ->except(['edit', 'update', 'destroy'])
            ->parameters(['berita' => 'berita']);
    });

    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::resource('berita', BeritaController::class)->only(['index', 'create', 'store']);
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