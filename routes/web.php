<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ChildProgressController;
use App\Http\Controllers\MissionProgressController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\MissionController;
use App\Http\Controllers\Admin\StoryPageController;
use App\Http\Controllers\StoryCatalogController;

/* Halaman publik */
Route::view('/', 'user.index')->name('home');
Route::view('/cerita', 'user.cerita')->name('cerita');
Route::view('/tentang', 'user.tentang')->name('tentang');
Route::view('/detail-cerita', 'user.detail_cerita')->name('detail-cerita');

/* Autentikasi Parent */
Route::view('/login', 'user.login')->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');

Route::view('/registrasi', 'user.registrasi')->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.store');

Route::view('/lupa-sandi', 'user.lupa_sandi')->name('password.request');

/* Halaman yang hanya dapat diakses akun Parent */
Route::middleware(EnsureUserRole::class . ':parent')->group(function () {
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])
        ->name('parent.dashboard');

    // Manajemen Profil Anak
    Route::get('/halaman-anak', [ChildController::class, 'index'])
        ->name('children.index');

    Route::get('/tambah-anak', [ChildController::class, 'create'])
        ->name('children.create');

    Route::post('/tambah-anak', [ChildController::class, 'store'])
        ->name('children.store');

    Route::get('/edit-anak/{child}', [ChildController::class, 'edit'])
        ->whereNumber('child')
        ->name('children.edit');

    Route::put('/edit-anak/{child}', [ChildController::class, 'update'])
        ->whereNumber('child')
        ->name('children.update');

    Route::delete('/edit-anak/{child}', [ChildController::class, 'destroy'])
        ->whereNumber('child')
        ->name('children.destroy');

    Route::view('/profil-orangtua', 'user.profil_orangtua');
    Route::get('/progress-anak', [ChildProgressController::class, 'progress'])
        ->name('children.progress');
    Route::get('/belajar-bersama', [ChildProgressController::class, 'learn'])
        ->name('children.learn');


    Route::get('/halaman-baca', [ChildProgressController::class, 'storyPage'])
        ->defaults('page', 'user.halaman_baca')
        ->name('children.story.read');
    Route::get('/halaman-refleksi', [ChildProgressController::class, 'storyPage'])
        ->defaults('page', 'user.halaman_refleksi')
        ->name('children.story.reflection');
    // Mission Progress
    Route::get('/halaman-misi', [MissionProgressController::class, 'show'])
        ->name('mission-progress.show');

    Route::post('/mission-progress/mulai', [MissionProgressController::class, 'start'])
        ->name('mission-progress.start');

    Route::post('/mission-progress/jawaban', [MissionProgressController::class, 'answer'])
        ->name('mission-progress.answer');
    Route::get('/rekap-cerita', [ChildProgressController::class, 'storyPage'])
        ->defaults('page', 'user.rekap_cerita')
        ->name('children.story.recap');
    Route::view('/edit-profil', 'user.edit_profil')
        ->name('parent.profile.edit');

    Route::put('/edit-profil', [ParentProfileController::class, 'update'])
        ->name('parent.profile.update');
    Route::view('/ubah-sandi', 'user.ubah_sandi')
        ->name('parent.password.edit');

    Route::put('/ubah-sandi', [ParentProfileController::class, 'updatePassword'])
        ->name('parent.password.update');
    Route::view('/halaman-bantuan', 'user.halaman_bantuan');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});


/* Halaman Login Admin dapat dibuka untuk pergantian akun.
   Dashboard Admin tetap dilindungi middleware EnsureUserRole. */

Route::view('/admin/login', 'admin.login_admin')
    ->name('admin.login');

Route::post('/admin/login', [
    AuthenticatedSessionController::class,
    'adminStore'
])
    ->middleware('throttle:10,1')
    ->name('admin.login.store');

/* Halaman lupa sandi Admin */
Route::view('/admin/lupa-sandi', 'admin.lupa_sandi_admin')
    ->name('admin.password.request');


/* Seluruh halaman manajemen Admin memerlukan role admin */
Route::prefix('admin')->middleware(EnsureUserRole::class . ':admin')->group(function () {
    Route::view('/dashboard', 'admin.beranda_admin')->name('admin.dashboard');
    Route::view('/user-management', 'admin.user_management_ortu');
    Route::view('/user-management-anak', 'admin.user_management_anak');
    Route::view('/aktivitas-pengguna', 'admin.aktivitas_pengguna');

   /*
    |--------------------------------------------------------------------------
    | STORY MANAGEMENT
    |--------------------------------------------------------------------------
    */

    // Menampilkan daftar cerita
    Route::get('/story-management', [
        StoryController::class,
        'index'
    ])->name('admin.stories.index');

    // Menampilkan form tambah cerita
    Route::get('/tambah-cerita', [
        StoryController::class,
        'create'
    ])->name('admin.stories.create');

    // Menyimpan cerita baru
    Route::post('/story-management', [
        StoryController::class,
        'store'
    ])->name('admin.stories.store');

    // Menampilkan detail cerita
    Route::get('/detail-cerita/{storyId}', [
        StoryController::class,
        'show'
    ])->name('admin.stories.show');

    // Menampilkan form edit cerita
    Route::get('/edit-cerita/{storyId}', [
        StoryController::class,
        'edit'
    ])->name('admin.stories.edit');

    // Menyimpan perubahan cerita
    Route::put('/edit-cerita/{storyId}', [
        StoryController::class,
        'update'
    ])->name('admin.stories.update');

    // Menghapus cerita
    Route::delete('/story-management/{storyId}', [
        StoryController::class,
        'destroy'
    ])->name('admin.stories.destroy');

    Route::get('/tambah-halaman-cerita', [StoryPageController::class, 'create'])
        ->name('admin.story-pages.create');

    Route::post('/tambah-halaman-cerita/{storyId}', [StoryPageController::class, 'store'])
        ->name('admin.story-pages.store');
    Route::view('/edit-halaman-cerita', 'admin.edit_halaman_cerita');

    Route::view('/refleksi-management', 'admin.refleksi_management');
    Route::view('/tambah-refleksi', 'admin.tambah_refleksi');
    Route::view('/edit-refleksi', 'admin.edit_refleksi');
    Route::view('/lihat-refleksi', 'admin.lihat_refleksi');

    // MISSION MANAGEMENT
    Route::get('/mission-management', [MissionController::class, 'index'])
        ->name('admin.missions.index');

    Route::get('/edit-misi', [MissionController::class, 'edit'])
        ->name('admin.missions.edit');

    Route::get('/tambah-misi', [MissionController::class, 'create'])
        ->name('admin.missions.create');

    Route::post('/mission-management', [MissionController::class, 'store'])
        ->name('admin.missions.store');

    Route::put('/mission-management/{storyId}', [MissionController::class, 'update'])
        ->name('admin.missions.update');

    Route::delete('/mission-management/{storyId}', [MissionController::class, 'destroy'])
        ->name('admin.missions.destroy');

    Route::get('/lihat-misi', [MissionController::class, 'show'])
        ->name('admin.missions.show');

    Route::view('/lencana-management', 'admin.lencana_management');
    Route::view('/tambah-lencana', 'admin.tambah_lencana');
    Route::view('/edit-lencana', 'admin.edit_lencana');
    Route::view('/profil', 'admin.profil_admin')
    ->name('admin.profile');

    Route::post('/profil', [
        AdminProfileController::class,
        'update'
    ])->name('admin.profile.update');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');
});
