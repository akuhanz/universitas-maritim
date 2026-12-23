<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\MaritimeCourseController as AdminMaritimeCourseController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\ShipScheduleController as AdminShipScheduleController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaritimeCourseController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ShipScheduleController;
use App\Http\Controllers\StudyProgramController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/berita', [NewsController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('pengumuman.show');

Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('program-studi.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('program-studi.show');

Route::get('/fasilitas', [FacilityController::class, 'index'])->name('fasilitas.index');
Route::get('/fasilitas/{slug}', [FacilityController::class, 'show'])->name('fasilitas.show');

Route::get('/pelatihan-bahari', [MaritimeCourseController::class, 'index'])->name('pelatihan-bahari.index');
Route::get('/pelatihan-bahari/{slug}', [MaritimeCourseController::class, 'show'])->name('pelatihan-bahari.show');

Route::get('/jadwal-kapal-latih', [ShipScheduleController::class, 'index'])->name('jadwal-kapal.index');

Route::get('/login', [LoginController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/berita', [AdminNewsController::class, 'index'])->name('berita.index');
    Route::get('/berita/tambah', [AdminNewsController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminNewsController::class, 'store'])->name('berita.store');
    Route::get('/berita/{news}/ubah', [AdminNewsController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{news}', [AdminNewsController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{news}', [AdminNewsController::class, 'destroy'])->name('berita.destroy');

    Route::get('/pengumuman', [AdminAnnouncementController::class, 'index'])->name('pengumuman.index');
    Route::get('/pengumuman/tambah', [AdminAnnouncementController::class, 'create'])->name('pengumuman.create');
    Route::post('/pengumuman', [AdminAnnouncementController::class, 'store'])->name('pengumuman.store');
    Route::get('/pengumuman/{announcement}/ubah', [AdminAnnouncementController::class, 'edit'])->name('pengumuman.edit');
    Route::put('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('pengumuman.update');
    Route::delete('/pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('pengumuman.destroy');

    Route::middleware('role:'.User::ROLE_ADMIN)->group(function () {
        Route::get('/pelatihan-bahari', [AdminMaritimeCourseController::class, 'index'])->name('pelatihan-bahari.index');
        Route::get('/pelatihan-bahari/tambah', [AdminMaritimeCourseController::class, 'create'])->name('pelatihan-bahari.create');
        Route::post('/pelatihan-bahari', [AdminMaritimeCourseController::class, 'store'])->name('pelatihan-bahari.store');
        Route::get('/pelatihan-bahari/{maritime_course}/ubah', [AdminMaritimeCourseController::class, 'edit'])->name('pelatihan-bahari.edit');
        Route::put('/pelatihan-bahari/{maritime_course}', [AdminMaritimeCourseController::class, 'update'])->name('pelatihan-bahari.update');
        Route::delete('/pelatihan-bahari/{maritime_course}', [AdminMaritimeCourseController::class, 'destroy'])->name('pelatihan-bahari.destroy');

        Route::get('/jadwal-kapal-latih', [AdminShipScheduleController::class, 'index'])->name('jadwal-kapal.index');
        Route::get('/jadwal-kapal-latih/tambah', [AdminShipScheduleController::class, 'create'])->name('jadwal-kapal.create');
        Route::post('/jadwal-kapal-latih', [AdminShipScheduleController::class, 'store'])->name('jadwal-kapal.store');
        Route::get('/jadwal-kapal-latih/{ship_schedule}/ubah', [AdminShipScheduleController::class, 'edit'])->name('jadwal-kapal.edit');
        Route::put('/jadwal-kapal-latih/{ship_schedule}', [AdminShipScheduleController::class, 'update'])->name('jadwal-kapal.update');
        Route::delete('/jadwal-kapal-latih/{ship_schedule}', [AdminShipScheduleController::class, 'destroy'])->name('jadwal-kapal.destroy');

        Route::get('/program-studi', [AdminStudyProgramController::class, 'index'])->name('program-studi.index');
        Route::get('/program-studi/tambah', [AdminStudyProgramController::class, 'create'])->name('program-studi.create');
        Route::post('/program-studi', [AdminStudyProgramController::class, 'store'])->name('program-studi.store');
        Route::get('/program-studi/{study_program}/ubah', [AdminStudyProgramController::class, 'edit'])->name('program-studi.edit');
        Route::put('/program-studi/{study_program}', [AdminStudyProgramController::class, 'update'])->name('program-studi.update');
        Route::delete('/program-studi/{study_program}', [AdminStudyProgramController::class, 'destroy'])->name('program-studi.destroy');

        Route::get('/fasilitas', [AdminFacilityController::class, 'index'])->name('fasilitas.index');
        Route::get('/fasilitas/tambah', [AdminFacilityController::class, 'create'])->name('fasilitas.create');
        Route::post('/fasilitas', [AdminFacilityController::class, 'store'])->name('fasilitas.store');
        Route::get('/fasilitas/{facility}/ubah', [AdminFacilityController::class, 'edit'])->name('fasilitas.edit');
        Route::put('/fasilitas/{facility}', [AdminFacilityController::class, 'update'])->name('fasilitas.update');
        Route::delete('/fasilitas/{facility}', [AdminFacilityController::class, 'destroy'])->name('fasilitas.destroy');

        Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('pengaturan.update');

        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/tambah', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/ubah', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});
