<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\DataTableController;
use App\Http\Controllers\Web\LaporanController;
use App\Http\Controllers\Web\MasterController;
use App\Http\Controllers\Web\PembayaranController;
use App\Http\Controllers\Web\PenagihanController;
use App\Http\Controllers\Web\PendaftaranController;
use App\Http\Controllers\Web\PenetapanController;
use App\Http\Controllers\Web\RealisasiStsController;
use App\Http\Controllers\Web\RetribusiController;
use App\Http\Controllers\Web\SettingsController;
use App\Http\Controllers\Web\SptpdController;
use Illuminate\Support\Facades\Route;

// Guest / Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Clarvo Overview Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Server-Side DataTable & Fast Lookup Endpoints (million-row ready)
    Route::get('/datatable/lookup/{type}', [DataTableController::class, 'lookup'])->name('datatable.lookup');
    Route::get('/datatable/{entity}', [DataTableController::class, 'query'])->name('datatable.query');

    // Settings & API Explorer
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/appearance', [SettingsController::class, 'appearance'])->name('appearance');
        Route::get('/api-docs', [SettingsController::class, 'apiDocs'])->name('api-docs');
        Route::post('/api-docs/token', [SettingsController::class, 'generateToken'])->name('api-token');
    });

    // Master Data & RBAC (Menu B)
    Route::prefix('master')->name('master.')->middleware('menu:B')->group(function () {
        Route::get('/groups', [MasterController::class, 'groups'])->name('groups.index');
        Route::post('/groups', [MasterController::class, 'storeGroup'])->name('groups.store');
        Route::put('/groups/{id}', [MasterController::class, 'updateGroup'])->name('groups.update');
        Route::delete('/groups/{id}', [MasterController::class, 'destroyGroup'])->name('groups.destroy');

        Route::get('/users', [MasterController::class, 'users'])->name('users.index');
        Route::post('/users', [MasterController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{id}', [MasterController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [MasterController::class, 'destroyUser'])->name('users.destroy');

        Route::get('/{resource}', [MasterController::class, 'index'])->name('resource');
        Route::post('/{resource}', [MasterController::class, 'store'])->name('resource.store');
        Route::put('/{resource}/{id}', [MasterController::class, 'update'])->name('resource.update');
        Route::delete('/{resource}/{id}', [MasterController::class, 'destroy'])->name('resource.destroy');
    });

    // Pendaftaran Wajib Pajak (Menu C)
    Route::prefix('pendaftaran')->name('pendaftaran.')->middleware('menu:C')->group(function () {
        Route::get('/register', [PendaftaranController::class, 'registerIndex'])->name('register.index');
        Route::get('/register/create', [PendaftaranController::class, 'registerCreate'])->name('register.create');
        Route::post('/register', [PendaftaranController::class, 'registerStore'])->name('register.store');
        Route::post('/register/{id}/approve', [PendaftaranController::class, 'registerApprove'])->name('register.approve');
        Route::delete('/register/{id}', [PendaftaranController::class, 'registerDestroy'])->name('register.destroy');

        Route::get('/pemilik', [PendaftaranController::class, 'pemilikIndex'])->name('pemilik.index');
        Route::post('/pemilik', [PendaftaranController::class, 'pemilikStore'])->name('pemilik.store');
        Route::put('/pemilik/{id}', [PendaftaranController::class, 'pemilikUpdate'])->name('pemilik.update');
        Route::delete('/pemilik/{id}', [PendaftaranController::class, 'pemilikDestroy'])->name('pemilik.destroy');

        Route::get('/perusahaan', [PendaftaranController::class, 'perusahaanIndex'])->name('perusahaan.index');
        Route::post('/perusahaan', [PendaftaranController::class, 'perusahaanStore'])->name('perusahaan.store');
        Route::put('/perusahaan/{id}', [PendaftaranController::class, 'perusahaanUpdate'])->name('perusahaan.update');
        Route::delete('/perusahaan/{id}', [PendaftaranController::class, 'perusahaanDestroy'])->name('perusahaan.destroy');

        Route::get('/pengukuhan', [PendaftaranController::class, 'pengukuhanIndex'])->name('pengukuhan.index');
        Route::post('/pengukuhan', [PendaftaranController::class, 'pengukuhanStore'])->name('pengukuhan.store');
        Route::get('/pengukuhan/{id}/print', [PendaftaranController::class, 'pengukuhanPrint'])->name('pengukuhan.print');
        Route::delete('/pengukuhan/{id}', [PendaftaranController::class, 'pengukuhanDestroy'])->name('pengukuhan.destroy');
    });

    // Pendataan Pajak - 9 Jenis SPTPD (Menu D)
    Route::prefix('pendataan')->name('pendataan.')->middleware('menu:D')->group(function () {
        Route::get('/sptpd', [SptpdController::class, 'all'])->name('sptpd.all');
        Route::get('/sptpd/{kode}', [SptpdController::class, 'index'])->name('sptpd.index');
        Route::get('/sptpd/{kode}/create', [SptpdController::class, 'create'])->name('sptpd.create');
        Route::post('/sptpd/{kode}', [SptpdController::class, 'store'])->name('sptpd.store');
        Route::get('/sptpd/{kode}/{id}/edit', [SptpdController::class, 'edit'])->name('sptpd.edit');
        Route::put('/sptpd/{kode}/{id}', [SptpdController::class, 'update'])->name('sptpd.update');
        Route::delete('/sptpd/{kode}/{id}', [SptpdController::class, 'destroy'])->name('sptpd.destroy');
    });

    // Penetapan Pajak: NHP & SKPD (Menu E)
    Route::prefix('penetapan')->name('penetapan.')->middleware('menu:E')->group(function () {
        Route::get('/nota-hitung', [PenetapanController::class, 'notaIndex'])->name('nota.index');
        Route::get('/nota-hitung/create', [PenetapanController::class, 'notaCreate'])->name('nota.create');
        Route::post('/nota-hitung', [PenetapanController::class, 'notaStore'])->name('nota.store');
        Route::delete('/nota-hitung/{id}', [PenetapanController::class, 'notaDestroy'])->name('nota.destroy');

        Route::get('/skpd', [PenetapanController::class, 'skpdIndex'])->name('skpd.index');
        Route::get('/skpd/create', [PenetapanController::class, 'skpdCreate'])->name('skpd.create');
        Route::post('/skpd', [PenetapanController::class, 'skpdStore'])->name('skpd.store');
        Route::get('/skpd/{id}/print', [PenetapanController::class, 'skpdPrint'])->name('skpd.print');
        Route::delete('/skpd/{id}', [PenetapanController::class, 'skpdDestroy'])->name('skpd.destroy');
    });

    // Pembayaran Pajak: SSPD / BKP (Menu F)
    Route::prefix('pembayaran')->name('pembayaran.')->middleware('menu:F')->group(function () {
        Route::get('/sspd', [PembayaranController::class, 'index'])->name('sspd.index');
        Route::get('/sspd/create', [PembayaranController::class, 'create'])->name('sspd.create');
        Route::post('/sspd', [PembayaranController::class, 'store'])->name('sspd.store');
        Route::get('/sspd/{id}/print', [PembayaranController::class, 'print'])->name('sspd.print');
        Route::delete('/sspd/{id}', [PembayaranController::class, 'destroy'])->name('sspd.destroy');
    });

    // Penagihan & Ketetapan Lanjutan (Menu H)
    Route::prefix('penagihan')->name('penagihan.')->middleware('menu:H')->group(function () {
        Route::get('/stpd', [PenagihanController::class, 'stpdIndex'])->name('stpd.index');
        Route::post('/stpd', [PenagihanController::class, 'stpdStore'])->name('stpd.store');
        Route::get('/stpd/{id}/print', [PenagihanController::class, 'stpdPrint'])->name('stpd.print');
        Route::delete('/stpd/{id}', [PenagihanController::class, 'stpdDestroy'])->name('stpd.destroy');

        Route::get('/ketetapan/{jenis?}', [PenagihanController::class, 'ketetapanIndex'])->name('ketetapan.index');
        Route::post('/ketetapan/{jenis}', [PenagihanController::class, 'ketetapanStore'])->name('ketetapan.store');
        Route::delete('/ketetapan/{jenis}/{id}', [PenagihanController::class, 'ketetapanDestroy'])->name('ketetapan.destroy');

        Route::get('/teguran', [PenagihanController::class, 'teguranIndex'])->name('teguran.index');
        Route::post('/teguran/{level}', [PenagihanController::class, 'teguranStore'])->name('teguran.store');
        Route::get('/teguran/{level}/{id}/print', [PenagihanController::class, 'teguranPrint'])->name('teguran.print');
        Route::delete('/teguran/{level}/{id}', [PenagihanController::class, 'teguranDestroy'])->name('teguran.destroy');

        Route::get('/surat-paksa', [PenagihanController::class, 'paksaIndex'])->name('paksa.index');
        Route::post('/surat-paksa', [PenagihanController::class, 'paksaStore'])->name('paksa.store');
        Route::get('/surat-paksa/{id}/print', [PenagihanController::class, 'paksaPrint'])->name('paksa.print');
        Route::delete('/surat-paksa/{id}', [PenagihanController::class, 'paksaDestroy'])->name('paksa.destroy');

        Route::get('/fiskal-reklame', [PenagihanController::class, 'fiskalIndex'])->name('fiskal.index');
        Route::post('/fiskal-reklame', [PenagihanController::class, 'fiskalStore'])->name('fiskal.store');
        Route::get('/fiskal-reklame/{id}/print', [PenagihanController::class, 'fiskalPrint'])->name('fiskal.print');
        Route::delete('/fiskal-reklame/{id}', [PenagihanController::class, 'fiskalDestroy'])->name('fiskal.destroy');
    });

    // Retribusi Daerah (Menu F)
    Route::prefix('retribusi')->name('retribusi.')->middleware('menu:F')->group(function () {
        Route::get('/sptrd', [RetribusiController::class, 'sptrdIndex'])->name('sptrd.index');
        Route::post('/sptrd', [RetribusiController::class, 'sptrdStore'])->name('sptrd.store');
        Route::delete('/sptrd/{id}', [RetribusiController::class, 'sptrdDestroy'])->name('sptrd.destroy');

        Route::get('/skrd', [RetribusiController::class, 'skrdIndex'])->name('skrd.index');
        Route::post('/skrd', [RetribusiController::class, 'skrdStore'])->name('skrd.store');
        Route::get('/skrd/{id}/print', [RetribusiController::class, 'skrdPrint'])->name('skrd.print');
        Route::delete('/skrd/{id}', [RetribusiController::class, 'skrdDestroy'])->name('skrd.destroy');

        Route::get('/ssrd', [RetribusiController::class, 'ssrdIndex'])->name('ssrd.index');
        Route::post('/ssrd', [RetribusiController::class, 'ssrdStore'])->name('ssrd.store');
        Route::get('/ssrd/{id}/print', [RetribusiController::class, 'ssrdPrint'])->name('ssrd.print');
        Route::delete('/ssrd/{id}', [RetribusiController::class, 'ssrdDestroy'])->name('ssrd.destroy');

        Route::get('/master', [RetribusiController::class, 'masterIndex'])->name('master.index');
        Route::post('/master/lokasi', [RetribusiController::class, 'storeLokasi'])->name('master.lokasi');
        Route::post('/master/tarif', [RetribusiController::class, 'storeTarif'])->name('master.tarif');
    });

    // Realisasi Anggaran & STS / Bend-17 (Menu Y)
    Route::prefix('realisasi')->name('realisasi.')->middleware('menu:Y')->group(function () {
        Route::get('/anggaran', [RealisasiStsController::class, 'anggaranIndex'])->name('anggaran.index');
        Route::post('/anggaran', [RealisasiStsController::class, 'anggaranStore'])->name('anggaran.store');
        Route::delete('/anggaran/{id}', [RealisasiStsController::class, 'anggaranDestroy'])->name('anggaran.destroy');

        Route::get('/sts', [RealisasiStsController::class, 'stsIndex'])->name('sts.index');
        Route::post('/sts', [RealisasiStsController::class, 'stsStore'])->name('sts.store');
        Route::get('/sts/print', [RealisasiStsController::class, 'stsPrint'])->name('sts.print');
        Route::delete('/sts', [RealisasiStsController::class, 'stsDestroy'])->name('sts.destroy');
    });

    // Laporan & Ekspor (Menu I)
    Route::prefix('laporan')->name('laporan.')->middleware('menu:I')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/{slug}', [LaporanController::class, 'show'])->name('show');
        Route::get('/{slug}/print', [LaporanController::class, 'print'])->name('print');
        Route::get('/{slug}/export', [LaporanController::class, 'export'])->name('export');
    });
});
