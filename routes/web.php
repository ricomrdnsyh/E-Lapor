<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\SsoController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUnitController;
use App\Http\Controllers\Admin\AdminKategoriController;
use App\Http\Controllers\Admin\AdminHistoryLaporanController;
use App\Http\Controllers\Admin\AdminGedungController;
use App\Http\Controllers\Admin\AdminLantaiController;
use App\Http\Controllers\Admin\AdminFungsiRuanganController;
use App\Http\Controllers\Admin\AdminRuanganController;
use App\Http\Controllers\Admin\AdminSubKategoriController;
use App\Http\Controllers\Admin\AdminLaporanController;
use App\Http\Controllers\Admin\AdminLaporanSsoTrackingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminPanduanController;
use App\Http\Controllers\Admin\AdminPengalihanLaporanController;
use App\Http\Controllers\Admin\AdminStatistikUnitController;
use App\Http\Controllers\Unit\UnitDashboardController;
use App\Http\Controllers\Unit\UnitHistoryLaporanController;
use App\Http\Controllers\Unit\UnitPanduanController;
use App\Http\Controllers\Unit\UnitPengalihanLaporanController;
use App\Http\Controllers\Unit\UnitStatistikController;
use App\Http\Controllers\Pimpinan\PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\PimpinanHistoryLaporanController;
use App\Http\Controllers\Pimpinan\PimpinanPanduanController;
use App\Http\Controllers\Pimpinan\PimpinanStatistikController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Landing\FAQController;
use App\Http\Controllers\Landing\AlurController;
use App\Http\Controllers\Landing\LacakController;
use App\Http\Controllers\Landing\LaporController;
use App\Http\Controllers\Landing\BerandaController;
use App\Http\Controllers\Landing\KategoriController;
use App\Http\Controllers\Landing\StatistikController;
use App\Http\Controllers\LaporanAttachmentController;
use App\Http\Controllers\Telegram\TelegramCallbackController;

Route::get('log-viewer', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index'])->middleware(['auth', 'role:admin']);

// Telegram Webhook Callback dari SSO UNUJA saat user membalas pesan
Route::post('/api/telegram/callback', [TelegramCallbackController::class, 'handle'])
    ->name('api.telegram.callback');

Route::get('/', [BerandaController::class, 'beranda'])->name('beranda');
Route::get('/kategori', [KategoriController::class, 'kategori'])->name('kategori');
Route::get('/alur', [AlurController::class, 'alur'])->name('alur');
Route::get('/faq', [FAQController::class, 'faq'])->name('faq');
Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');
Route::get('/statistik/data', [StatistikController::class, 'getData'])->name('statistik.data');
Route::get('/lapor', [LaporController::class, 'index'])->name('lapor');
Route::post('/lapor', [LaporController::class, 'store'])->name('lapor.store')->middleware('throttle:3,1');
Route::get('/lapor/data/units', [LaporController::class, 'getUnits'])->name('lapor.units');
Route::get('/lapor/data/categories', [LaporController::class, 'getCategories'])->name('lapor.categories');
Route::get('/lapor/data/gedungs', [LaporController::class, 'getGedungs'])->name('lapor.gedungs');
Route::get('/lapor/data/lantai', [LaporController::class, 'getLantaiByGedung'])->name('lapor.lantai');
Route::get('/lapor/data/subkategori', [LaporController::class, 'getSubKategoris'])->name('lapor.subkategoris');
Route::get('/lapor/data/ruangan', [LaporController::class, 'getRuanganByLantai'])->name('lapor.ruangan');
Route::get('/lapor/captcha', [LaporController::class, 'generateCaptcha'])->name('lapor.captcha');
Route::get('/lacak', [LacakController::class, 'index'])->name('lacak');
Route::get('/lampiran/laporan/{filename}', [LaporanAttachmentController::class, 'show'])
    ->name('lampiran.laporan')
    ->middleware(['auth', 'role:admin,unit,pimpinan'])
    ->where('filename', '[^/\\\\]+');

Route::get('/login-admin', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/sso', [SsoController::class, 'sso']);
Route::get('/sso/lapor', [SsoController::class, 'lapor']);
Route::get('/sso/admin', [SsoController::class, 'admin']);
Route::get('/sso/pilih', [SsoController::class, 'pilih'])->name('sso.pilih');
Route::get('/sso/pilih/dashboard', [SsoController::class, 'pilihDashboard'])->name('sso.pilih.dashboard');
Route::get('/sso/pilih/lapor', [SsoController::class, 'pilihLapor'])->name('sso.pilih.lapor');
Route::get('/sso/logout/{sessionId}', [SsoController::class, 'logout']);

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/unit-data', [AdminDashboardController::class, 'getUnitChartData'])->name('dashboard.unit-data');

    Route::get('/statistik-unit', [AdminStatistikUnitController::class, 'index'])->name('statistik-unit.index');
    Route::get('/statistik-unit/data', [AdminStatistikUnitController::class, 'getData'])->name('statistik-unit.data');
    Route::get('/statistik-unit/kategori-data', [AdminStatistikUnitController::class, 'getKategoriData'])->name('statistik-unit.kategori-data');
    Route::get('/statistik-unit/unit-data', [AdminStatistikUnitController::class, 'getUnitData'])->name('statistik-unit.unit-data');

    Route::get('/unit/data', [AdminUnitController::class, 'getUnit'])->name('unit.data');
    Route::post('/unit/sinkronisasi', [AdminUnitController::class, 'syncFromApi'])->name('unit.sync');
    Route::resource('unit', AdminUnitController::class, ['only' => ['index', 'show', 'edit', 'update', 'destroy']]);

    Route::get('/kategori/data', [AdminKategoriController::class, 'getKategori'])->name('kategori.data');
    Route::resource('kategori', AdminKategoriController::class);

    Route::get('/gedung/data', [AdminGedungController::class, 'getGedung'])->name('gedung.data');
    Route::resource('gedung', AdminGedungController::class);

    Route::get('/lantai/data', [AdminLantaiController::class, 'getLantai'])->name('lantai.data');
    Route::resource('lantai', AdminLantaiController::class);

    Route::get('/fungsi-ruangan/data', [AdminFungsiRuanganController::class, 'getFungsiRuangan'])->name('fungsi-ruangan.data');
    Route::resource('fungsi-ruangan', AdminFungsiRuanganController::class);

    Route::get('/ruangan/data', [AdminRuanganController::class, 'getRuangan'])->name('ruangan.data');
    Route::resource('ruangan', AdminRuanganController::class);

    Route::get('/sub-kategori/data', [AdminSubKategoriController::class, 'getSubKategori'])->name('sub-kategori.data');
    Route::resource('sub-kategori', AdminSubKategoriController::class);

    Route::get('/laporan/data', [AdminLaporanController::class, 'getLaporan'])->name('laporan.data');
    Route::resource('laporan', AdminLaporanController::class, ['only' => ['index', 'show', 'edit', 'update']]);

    Route::get('/history-laporan/data', [AdminHistoryLaporanController::class, 'getHistoryLaporan'])->name('history-laporan.data');
    Route::resource('history-laporan', AdminHistoryLaporanController::class, ['only' => ['index', 'show', 'edit', 'update', 'destroy']]);

    Route::get('/pengalihan-laporan', [AdminPengalihanLaporanController::class, 'index'])->name('pengalihan-laporan.index');
    Route::get('/pengalihan-laporan/data', [AdminPengalihanLaporanController::class, 'getData'])->name('pengalihan-laporan.data');
    Route::get('/pengalihan-laporan/{id}', [AdminPengalihanLaporanController::class, 'show'])->name('pengalihan-laporan.show');
    Route::post('/pengalihan-laporan/{id}/approve', [AdminPengalihanLaporanController::class, 'approve'])->name('pengalihan-laporan.approve');
    Route::post('/pengalihan-laporan/{id}/reject', [AdminPengalihanLaporanController::class, 'reject'])->name('pengalihan-laporan.reject');

    Route::get('/panduan/data', [AdminPanduanController::class, 'getPanduan'])->name('panduan.data');
    Route::resource('panduan', AdminPanduanController::class);

    Route::get('/users/karyawan-api', [AdminUserController::class, 'getKaryawanApi'])->name('users.karyawan-api');
    Route::get('/users/data', [AdminUserController::class, 'getUsers'])->name('users.data');
    Route::resource('users', AdminUserController::class);

    Route::get('/sso-tracking', [AdminLaporanSsoTrackingController::class, 'index'])->name('sso-tracking.index');
    Route::get('/sso-tracking/data', [AdminLaporanSsoTrackingController::class, 'getData'])->name('sso-tracking.data');
});

Route::prefix('unit')->name('unit.')->middleware(['auth', 'role:unit'])->group(function () {
    Route::get('/dashboard', [UnitDashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/sub-kategori-data', [UnitDashboardController::class, 'getSubKategoriData'])->name('dashboard.sub-kategori-data');
    Route::get('/history-laporan/data', [UnitHistoryLaporanController::class, 'getHistoryLaporan'])->name('history-laporan.data');
    Route::post('/history-laporan/{id}/pengalihan', [UnitPengalihanLaporanController::class, 'store'])->name('history-laporan.pengalihan.store');
    Route::resource('history-laporan', UnitHistoryLaporanController::class, ['only' => ['index', 'show', 'edit', 'update']]);

    Route::get('/statistik', [UnitStatistikController::class, 'index'])->name('statistik.index');
    Route::get('/statistik/data', [UnitStatistikController::class, 'getData'])->name('statistik.data');

    Route::get('/panduan', [UnitPanduanController::class, 'index'])->name('panduan.index');
});

Route::prefix('pimpinan')->name('pimpinan.')->middleware(['auth', 'role:pimpinan'])->group(function () {
    Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/sub-kategori-data', [PimpinanDashboardController::class, 'getSubKategoriData'])->name('dashboard.sub-kategori-data');
    Route::get('/history-laporan/data', [PimpinanHistoryLaporanController::class, 'getHistoryLaporan'])->name('history-laporan.data');
    Route::resource('history-laporan', PimpinanHistoryLaporanController::class, ['only' => ['index', 'show']]);

    Route::get('/statistik', [PimpinanStatistikController::class, 'index'])->name('statistik.index');
    Route::get('/statistik/data', [PimpinanStatistikController::class, 'getData'])->name('statistik.data');
    Route::get('/statistik/unit-data', [PimpinanStatistikController::class, 'getUnitData'])->name('statistik.unit-data');

    Route::get('/panduan', [PimpinanPanduanController::class, 'index'])->name('panduan.index');
});
