<?php

use App\Http\Controllers\Auth\AdminPasswordOtpController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordOtpController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\ChildProgressController;
use App\Http\Controllers\MissionProgressController;
use App\Http\Controllers\PublicStoryController;
use App\Http\Middleware\EnsureUserRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\Admin\BadgeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HelpMessageController as AdminHelpMessageController;
use App\Http\Controllers\Admin\MissionController;
use App\Http\Controllers\Admin\ReflectionController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Admin\StoryPageController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;
use App\Http\Controllers\HelpMessageController;

/* Halaman publik */
// Beranda, Cerita and Detail Cerita show the published stories (folder's code, D-70)
Route::get('/', [PublicStoryController::class, 'home'])->name('home');
Route::get('/cerita', [PublicStoryController::class, 'index'])->name('cerita');
Route::view('/tentang', 'user.tentang')->name('tentang');
// Footer pages, blank for now; the team will write them (D-57)
Route::view('/kebijakan-privasi', 'user.kebijakan_privasi')->name('privacy');
Route::view('/ketentuan-layanan', 'user.ketentuan_layanan')->name('terms');
Route::redirect('/detail-cerita', '/cerita')->name('detail-cerita');
Route::get('/detail-cerita/{storyId}', [PublicStoryController::class, 'show'])->name('public.stories.show');

/* Autentikasi Parent */
Route::view('/login', 'user.login')->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');

/* Masuk dengan Google, parents only (D-85, Laravel Socialite) */
Route::middleware('throttle:10,1,google')->group(function () {
    Route::get('/auth/google', [AuthenticatedSessionController::class, 'googleRedirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthenticatedSessionController::class, 'googleCallback'])->name('google.callback');
});

Route::view('/registrasi', 'user.registrasi')->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('register.store');

/* Lupa Sandi Orang Tua (D-61): kode OTP 6 angka lewat email, lalu kata sandi baru */
Route::middleware('cache.headers:no_store;private')->group(function () {
    // "Lupa Sandi?" (Masuk / Ubah Sandi) and "Kirim Ulang OTP". The "lupa-sandi" prefix
    // gives these 2 routes their own 10-per-minute count, apart from the login's.
    Route::post('/lupa-sandi/kirim', [PasswordOtpController::class, 'send'])
        ->middleware('throttle:10,1,lupa-sandi')
        ->name('password.otp.send');
    Route::get('/lupa-sandi', [PasswordOtpController::class, 'show'])->name('password.request');
    Route::post('/lupa-sandi/verifikasi', [PasswordOtpController::class, 'verify'])
        ->middleware('throttle:10,1,lupa-sandi')
        ->name('password.otp.verify');
    Route::put('/lupa-sandi', [PasswordOtpController::class, 'reset'])->name('password.otp.reset');
});

/* Halaman yang hanya dapat diakses akun Parent */
// cache.headers no_store: the browser keeps no copy of logged-in pages, so after logout
// the Back button can't show them again (D-32).
Route::middleware([EnsureUserRole::class . ':parent', 'cache.headers:no_store;private'])->group(function () {
    Route::get('/dashboard', [ParentDashboardController::class, 'index'])->name('parent.dashboard');
    Route::get('/halaman-anak', [ChildController::class, 'index'])->name('children.index');
    Route::view('/profil-orangtua', 'user.profil_orangtua');
    Route::get('/progress-anak', [ChildProgressController::class, 'progress'])->name('children.progress');
    Route::get('/belajar-bersama', [ChildProgressController::class, 'learn'])->name('children.learn');
    Route::get('/tambah-anak', [ChildController::class, 'create'])->name('children.create');
    Route::post('/tambah-anak', [ChildController::class, 'store'])->name('children.store');
    Route::get('/edit-anak/{child}', [ChildController::class, 'edit'])->whereNumber('child')->name('children.edit');
    Route::put('/edit-anak/{child}', [ChildController::class, 'update'])->whereNumber('child')->name('children.update');
    Route::delete('/edit-anak/{child}', [ChildController::class, 'destroy'])->whereNumber('child')->name('children.destroy');
    Route::get('/halaman-baca', [ChildProgressController::class, 'readingPage'])->name('stories.read.show');
    // Selesai membaca (dihitung sekali per kunjungan). block(): permintaan bersamaan dari sesi yang sama dijalankan bergantian.
    Route::post('/halaman-baca', [ChildProgressController::class, 'finishReading'])->name('stories.read')->block(10, 10);
    Route::get('/halaman-refleksi', [ChildProgressController::class, 'reflectionPage'])->name('reflections.show');
    Route::post('/halaman-refleksi', [ChildProgressController::class, 'saveReflections'])->name('reflections.store');
    // Misi (Gandhi's mission progress, D-63): each Sudah/Belum is saved right away
    Route::get('/halaman-misi', [MissionProgressController::class, 'show'])->name('mission-progress.show');
    Route::post('/mission-progress/mulai', [MissionProgressController::class, 'start'])->name('mission-progress.start');
    Route::post('/mission-progress/jawaban', [MissionProgressController::class, 'answer'])->name('mission-progress.answer');
    Route::get('/rekap-cerita', [ChildProgressController::class, 'recapPage'])->name('stories.recap');
    Route::view('/edit-profil', 'user.edit_profil');
    Route::put('/edit-profil', [ParentProfileController::class, 'update'])->name('parent.profile.update');
    Route::view('/ubah-sandi', 'user.ubah_sandi');
    Route::put('/ubah-sandi', [ParentProfileController::class, 'updatePassword'])->name('parent.password.update');
    Route::view('/halaman-bantuan', 'user.halaman_bantuan');
    // "Kirim Pesan Bantuan": saved in help_messages (D-50, D-51)
    Route::post('/halaman-bantuan', [HelpMessageController::class, 'store'])->name('help.store');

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

/* Lupa Sandi Admin (D-72): kode OTP 6 angka lewat email, hanya untuk admin di ADMIN_EMAILS */
Route::middleware('cache.headers:no_store;private')->prefix('admin')->group(function () {
    Route::post('/lupa-sandi/kirim', [AdminPasswordOtpController::class, 'send'])
        ->middleware('throttle:10,1,admin-lupa-sandi')
        ->name('admin.password.otp.send');
    Route::get('/lupa-sandi', [AdminPasswordOtpController::class, 'show'])->name('admin.password.request');
    Route::post('/lupa-sandi/verifikasi', [AdminPasswordOtpController::class, 'verify'])
        ->middleware('throttle:10,1,admin-lupa-sandi')
        ->name('admin.password.otp.verify');
    Route::put('/lupa-sandi', [AdminPasswordOtpController::class, 'reset'])->name('admin.password.otp.reset');
});


/* Seluruh halaman manajemen Admin memerlukan role admin */
Route::prefix('admin')->middleware([EnsureUserRole::class . ':admin', 'cache.headers:no_store;private'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/user-management', [AdminUserManagementController::class, 'parents'])->name('admin.users.parents');
    Route::get('/user-management-anak', [AdminUserManagementController::class, 'children'])->name('admin.users.children');
    // "Aktifkan Kembali" on a Nonaktif child (D-65)
    Route::post('/user-management-anak/{childId}/aktifkan', [AdminUserManagementController::class, 'reactivate'])
        ->whereNumber('childId')->name('admin.users.children.reactivate');
    Route::get('/aktivitas-pengguna', [AdminUserManagementController::class, 'activities'])->name('admin.users.activities');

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
    // Delete several pages at once; at least 5 must remain (folder's rule, D-69)
    Route::delete('/detail-cerita/{storyId}/halaman', [StoryPageController::class, 'bulkDestroy'])
        ->name('admin.story-pages.bulk-destroy');
    // Edit Halaman Cerita (D-73): ?story_id=...&page_id=... from Detail Cerita
    Route::get('/edit-halaman-cerita', [StoryPageController::class, 'edit'])->name('admin.story-pages.edit');
    Route::put('/edit-halaman-cerita/{storyId}/{pageId}', [StoryPageController::class, 'update'])
        ->whereNumber('pageId')->name('admin.story-pages.update');

    /*
    | REFLEKSI MANAGEMENT (D-35, D-36)
    */
    Route::get('/refleksi-management', [ReflectionController::class, 'index'])->name('admin.reflections.index');
    Route::get('/tambah-refleksi', [ReflectionController::class, 'create'])->name('admin.reflections.create');
    Route::post('/refleksi-management', [ReflectionController::class, 'store'])->name('admin.reflections.store');
    Route::get('/lihat-refleksi/{storyId}', [ReflectionController::class, 'show'])->name('admin.reflections.show');
    Route::get('/edit-refleksi/{storyId}', [ReflectionController::class, 'edit'])->name('admin.reflections.edit');
    Route::put('/edit-refleksi/{storyId}', [ReflectionController::class, 'update'])->name('admin.reflections.update');
    Route::delete('/refleksi-management/{storyId}', [ReflectionController::class, 'destroy'])->name('admin.reflections.destroy');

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

    /*
    | LENCANA MANAGEMENT (D-38, D-39)
    */
    Route::get('/lencana-management', [BadgeController::class, 'index'])->name('admin.badges.index');
    Route::get('/tambah-lencana', [BadgeController::class, 'create'])->name('admin.badges.create');
    Route::post('/lencana-management', [BadgeController::class, 'store'])->name('admin.badges.store');
    Route::get('/edit-lencana/{badgeId}', [BadgeController::class, 'edit'])->whereNumber('badgeId')->name('admin.badges.edit');
    Route::put('/edit-lencana/{badgeId}', [BadgeController::class, 'update'])->whereNumber('badgeId')->name('admin.badges.update');
    Route::delete('/lencana-management/{badgeId}', [BadgeController::class, 'destroy'])->whereNumber('badgeId')->name('admin.badges.destroy');

    /*
    | PESAN BANTUAN in the admin bell (D-52): JSON for global_admin.js
    */
    Route::get('/pesan-bantuan', [AdminHelpMessageController::class, 'index'])->name('admin.help.index');
    Route::post('/pesan-bantuan/dibaca-semua', [AdminHelpMessageController::class, 'markAllRead'])->name('admin.help.read-all');
    Route::post('/pesan-bantuan/{messageId}/dibaca', [AdminHelpMessageController::class, 'markRead'])->whereNumber('messageId')->name('admin.help.read');
    Route::post('/pesan-bantuan/{messageId}/dibalas', [AdminHelpMessageController::class, 'markReplied'])->whereNumber('messageId')->name('admin.help.replied');
    Route::delete('/pesan-bantuan/{messageId}', [AdminHelpMessageController::class, 'destroy'])->whereNumber('messageId')->name('admin.help.destroy');

    Route::view('/profil', 'admin.profil_admin')
    ->name('admin.profile');

    Route::post('/profil', [
        AdminProfileController::class,
        'update'
    ])->name('admin.profile.update');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('admin.logout');
});
