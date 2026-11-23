<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PendaftaranKaderController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendaftaranKaderAdminController;
use App\Http\Controllers\Admin\PesanKontakAdminController;
use App\Http\Controllers\Admin\ArticleAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Admin\LeadershipPeriodAdminController;
use App\Http\Controllers\Admin\LeadershipMemberAdminController;
use App\Http\Controllers\Admin\LeadershipDepartmentAdminController;
use App\Http\Controllers\OrganizationStructureController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\CommissariateAdminController;
use App\Http\Controllers\Admin\CommissariateAdminAssignmentController;
use App\Http\Controllers\Admin\CommissariateDashboardController;
use App\Http\Controllers\CommissariateController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\EventAdminController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\Admin\GalleryAdminController;
use App\Http\Controllers\Admin\AlumniProfileAdminController;
use App\Http\Controllers\KahmiController;

Route::get('/', [
    OrganizationStructureController::class,
    'home',
])->name('home');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/komisariat', [CommissariateController::class, 'index'])
    ->name('komisariat');

Route::get('/kahmi', [KahmiController::class, 'index'])
    ->name('kahmi');

Route::get('/berita', [BeritaController::class, 'index'])
    ->name('berita');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])
    ->name('berita.show');

Route::get('/galeri', [
    \App\Http\Controllers\GalleryController::class,
    'index'
])->name('galeri');

Route::get('/agenda', [AgendaController::class, 'index'])
    ->name('agenda');

Route::view('/kontak', 'kontak')->name('kontak');

Route::post('/kontak', [KontakController::class, 'store'])
    ->name('kontak.store');

Route::get('/pendaftaran', [
    PendaftaranKaderController::class,
    'create',
])->name('pendaftaran');

Route::post('/pendaftaran', [
    PendaftaranKaderController::class,
    'store',
])->middleware('throttle:5,1')->name('pendaftaran.store');


// Login Admin
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');
// Lupa dan reset password
Route::get('/admin/forgot-password', [
    PasswordResetController::class,
    'requestForm'
])->name('password.request');

Route::post('/admin/forgot-password', [
    PasswordResetController::class,
    'sendResetLink'
])->name('password.email');

Route::get('/admin/reset-password/{token}', [
    PasswordResetController::class,
    'resetForm'
])->name('password.reset');

Route::post('/admin/reset-password', [
    PasswordResetController::class,
    'resetPassword'
])->name('password.update');


Route::middleware([
    'auth',
    'admin.access',
    'role:super_admin,admin_hmi',
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        // Manajemen Komisariat
        Route::prefix('komisariat')
            ->name('commissariates.')
            ->controller(CommissariateAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{id}/edit', 'edit')
                    ->whereNumber('id')
                    ->name('edit');
                Route::put('/{id}', 'update')
                    ->whereNumber('id')
                    ->name('update');
                Route::delete('/{id}', 'destroy')
                    ->whereNumber('id')
                    ->name('destroy');
                // Manajemen Galeri Dokumentasi Komisariat
                Route::prefix('galeri')
                    ->name('galeri.')
                    ->controller(GalleryAdminController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create', 'create')->name('create');
                        Route::get('/{gallery}', 'show')
                            ->whereNumber('gallery')
                            ->name('show');
                        Route::post('/', 'store')->name('store');
                        Route::post('/{gallery}/publish', 'publish')
                            ->whereNumber('gallery')
                            ->name('publish');
                        Route::delete('/{gallery}', 'destroy')
                            ->whereNumber('gallery')
                            ->name('destroy');
                    });
            });

        Route::get('/permission-test', function () {
            return response()->json([
                'message' => 'Permission user.manage berhasil diperiksa.',
            ]);
        })->middleware('permission:user.manage')
            ->name('permission-test');

        Route::middleware([
            'role:super_admin',
            'permission:user.manage',
        ])
            ->prefix('users')
            ->name('users.')
            ->controller(UserAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::patch('/{user}/status', [
                    UserAdminController::class,
                    'updateStatus',
                ])->whereNumber('user')->name('status');

                Route::delete('/{user}/roles/{role}', [
                    UserAdminController::class,
                    'revokeRole',
                ])->whereNumber('user')->whereNumber('role')->name('roles.revoke');

                Route::get('/{user}/edit', 'edit')
                    ->whereNumber('user')
                    ->name('edit');

                Route::put('/{user}', 'update')
                    ->whereNumber('user')
                    ->name('update');
            });
        // Penugasan Admin Komisariat
        Route::prefix('penugasan-komisariat')
            ->name('commissariate-assignments.')
            ->controller(CommissariateAdminAssignmentController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::delete('/{id}', 'destroy')
                    ->whereNumber('id')
                    ->name('destroy');
            });

        // Manajemen pendaftaran kader.
        Route::get('/pendaftaran-kader', [
            PendaftaranKaderAdminController::class,
            'index',
        ])->name('pendaftaran-kader.index');

        Route::get('/pendaftaran-kader/{pendaftaranKader}', [
            PendaftaranKaderAdminController::class,
            'show',
        ])->name('pendaftaran-kader.show');

        Route::put('/pendaftaran-kader/{pendaftaranKader}/status', [
            PendaftaranKaderAdminController::class,
            'updateStatus',
        ])->name('pendaftaran-kader.update-status');

        // Manajemen pesan kontak.
        Route::get('/pesan-kontak', [
            PesanKontakAdminController::class,
            'index',
        ])->name('pesan-kontak.index');

        Route::get('/pesan-kontak/{pesanKontak}', [
            PesanKontakAdminController::class,
            'show',
        ])->name('pesan-kontak.show');

        Route::put('/pesan-kontak/{pesanKontak}/status', [
            PesanKontakAdminController::class,
            'updateStatus',
        ])->name('pesan-kontak.update-status');
        Route::delete('/pesan-kontak/{pesanKontak}',
            [PesanKontakAdminController::class, 'destroy']
        )->name('pesan-kontak.destroy');

        // Manajemen berita.
        Route::get('/berita', [
            ArticleAdminController::class,
            'index',
        ])->name('berita.index');
        // Form tambah berita.
        Route::get('/berita/create', [
            ArticleAdminController::class,
            'create',
        ])->name('berita.create');

        // Simpan berita baru.
        Route::post('/berita', [
            ArticleAdminController::class,
            'store',
        ])->name('berita.store');

        // Form edit berita.
        Route::get('/berita/{article}/edit', [
            ArticleAdminController::class,
            'edit',
        ])->name('berita.edit');

        // Simpan perubahan berita.
        Route::put('/berita/{article}', [
            ArticleAdminController::class,
            'update',
        ])->name('berita.update');

        // Hapus berita.
        Route::delete('/berita/{article}', [
            ArticleAdminController::class,
            'destroy',
        ])->name('berita.destroy');
        // Ubah status publikasi berita.
        Route::put('/berita/{article}/status', [
            ArticleAdminController::class,
            'updateStatus',
        ])->name('berita.update-status');
        // Daftar berita yang menunggu persetujuan.
        Route::get('/berita/menunggu-persetujuan', [
            ArticleAdminController::class,
            'pendingReview',
        ])->name('berita.pending-review');

        // Menyetujui berita dari Komisariat.
        Route::put('/berita/{article}/approve', [
            ArticleAdminController::class,
            'approve',
        ])->name('berita.approve');

        // Manajemen Kategori Berita
        Route::get('/kategori', [
            CategoryAdminController::class,
            'index',
        ])->name('kategori.index');

        Route::get('/kategori/tambah', [
            CategoryAdminController::class,
            'create',
        ])->name('kategori.create');

        Route::post('/kategori', [
            CategoryAdminController::class,
            'store',
        ])->name('kategori.store');

        Route::get('/kategori/{kategori}/edit', [
            CategoryAdminController::class,
            'edit',
        ])->name('kategori.edit');

        Route::put('/kategori/{kategori}', [
            CategoryAdminController::class,
            'update',
        ])->name('kategori.update');

        Route::delete('/kategori/{kategori}', [
            CategoryAdminController::class,
            'destroy',
        ])->name('kategori.destroy');
        Route::get('/kepengurusan/periode', [
            LeadershipPeriodAdminController::class,
            'index',
        ])->name('kepengurusan.periode.index');

        Route::get('/kepengurusan/periode/tambah', [
            LeadershipPeriodAdminController::class,
            'create',
        ])->name('kepengurusan.periode.create');

        Route::post('/kepengurusan/periode', [
            LeadershipPeriodAdminController::class,
            'store',
        ])->name('kepengurusan.periode.store');

        Route::get('/kepengurusan/periode/{periode}/edit', [
            LeadershipPeriodAdminController::class,
            'edit',
        ])->name('kepengurusan.periode.edit');

        Route::put('/kepengurusan/periode/{periode}', [
            LeadershipPeriodAdminController::class,
            'update',
        ])->name('kepengurusan.periode.update');

        Route::delete('/kepengurusan/periode/{periode}', [
            LeadershipPeriodAdminController::class,
            'destroy',
        ])->name('kepengurusan.periode.destroy');
        // Manajemen Anggota Pengurus
        Route::get('/kepengurusan/pengurus', [
            LeadershipMemberAdminController::class,
            'index',
        ])->name('kepengurusan.pengurus.index');

        Route::get('/kepengurusan/pengurus/tambah', [
            LeadershipMemberAdminController::class,
            'create',
        ])->name('kepengurusan.pengurus.create');

        Route::post('/kepengurusan/pengurus', [
            LeadershipMemberAdminController::class,
            'store',
        ])->name('kepengurusan.pengurus.store');

        Route::get('/kepengurusan/pengurus/{pengurus}/edit', [
            LeadershipMemberAdminController::class,
            'edit',
        ])->name('kepengurusan.pengurus.edit');

        Route::put('/kepengurusan/pengurus/{pengurus}', [
            LeadershipMemberAdminController::class,
            'update',
        ])->name('kepengurusan.pengurus.update');

        Route::delete('/kepengurusan/pengurus/{pengurus}', [
            LeadershipMemberAdminController::class,
            'destroy',
        ])->name('kepengurusan.pengurus.destroy');
        // Manajemen Departemen
        Route::prefix('kepengurusan/departemen')
            ->name('kepengurusan.departemen.')
            ->group(function () {
                Route::get('/', [
                    LeadershipDepartmentAdminController::class,
                    'index',
                ])->name('index');

                Route::get('/tambah', [
                    LeadershipDepartmentAdminController::class,
                    'create',
                ])->name('create');

                Route::post('/', [
                    LeadershipDepartmentAdminController::class,
                    'store',
                ])->name('store');

                Route::get('/{departemen}/edit', [
                    LeadershipDepartmentAdminController::class,
                    'edit',
                ])->name('edit');

                Route::put('/{departemen}', [
                    LeadershipDepartmentAdminController::class,
                    'update',
                ])->name('update');

                Route::delete('/{departemen}', [
                    LeadershipDepartmentAdminController::class,
                    'destroy',
                ])->name('destroy');
            });
        // Agenda untuk Super Admin
        Route::middleware('role:super_admin')
            ->prefix('agenda')
            ->name('agenda.')
            ->controller(EventAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{event}/edit', 'edit')->name('edit');
                Route::put('/{event}', 'update')->name('update');
                Route::put('/{event}/status', 'updateStatus')->name('update-status');
                Route::delete('/{event}', 'destroy')->name('destroy');
            });

        // Manajemen Galeri Dokumentasi
        Route::prefix('galeri')
            ->name('galeri.')
            ->controller(GalleryAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{gallery}/edit', 'edit')
                    ->whereNumber('gallery')
                    ->name('edit');

                Route::put('/{gallery}', 'update')
                    ->whereNumber('gallery')
                    ->name('update');


                Route::post('/{gallery}/publish', 'publish')
                    ->whereNumber('gallery')
                    ->name('publish');

                Route::get('/{gallery}', 'show')
                    ->whereNumber('gallery')
                    ->name('show');

                Route::delete('/{gallery}', 'destroy')
                    ->whereNumber('gallery')
                    ->name('destroy');
            });
        // Manajemen Alumni KAHMI — khusus Super Admin.
        Route::middleware('role:super_admin')
            ->prefix('kahmi/alumni')
            ->name('kahmi.alumni.')
            ->controller(AlumniProfileAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{alumni}/edit', 'edit')->name('edit');
                Route::put('/{alumni}', 'update')->name('update');
                Route::delete('/{alumni}', 'destroy')->name('destroy');
                Route::patch('/{alumni}/activate', 'activate')
                    ->name('activate');
            });
    });

Route::middleware([
    'auth',
    'admin.access',
    'role:admin_komisariat',
])
    ->prefix('admin/komisariat')
    ->name('admin.commissariate.')
    ->group(function () {
        Route::get('/dashboard', [
            CommissariateDashboardController::class,
            'index',
        ])->name('dashboard');

        // Manajemen berita Komisariat.
        Route::get('/berita', [
            ArticleAdminController::class,
            'index',
        ])->name('berita.index');

        Route::get('/berita/create', [
            ArticleAdminController::class,
            'create',
        ])->name('berita.create');

        Route::post('/berita', [
            ArticleAdminController::class,
            'store',
        ])->name('berita.store');

        Route::get('/berita/{article}/edit', [
            ArticleAdminController::class,
            'edit',
        ])->name('berita.edit');

        Route::put('/berita/{article}', [
            ArticleAdminController::class,
            'update',
        ])->name('berita.update');

        Route::delete('/berita/{article}', [
            ArticleAdminController::class,
            'destroy',
        ])->name('berita.destroy');

        Route::put('/berita/{article}/status', [
            ArticleAdminController::class,
            'updateStatus',
        ])->name('berita.update-status');
        // Agenda untuk Admin Komisariat
        Route::prefix('agenda')
            ->name('agenda.')
            ->controller(EventAdminController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{event}/edit', 'edit')->name('edit');
                Route::put('/{event}', 'update')->name('update');
                Route::put('/{event}/status', 'updateStatus')->name('update-status');
                Route::delete('/{event}', 'destroy')->name('destroy');
            });
    });
Route::get(
    '/struktur-organisasi',
    [OrganizationStructureController::class, 'index']
)->name('struktur-organisasi');
