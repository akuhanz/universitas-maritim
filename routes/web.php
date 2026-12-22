<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaritimeCourseController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ShipScheduleController;
use App\Http\Controllers\StudyProgramController;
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
