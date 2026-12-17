<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LegacyPosApiController;
use App\Http\Controllers\Api\MasterApiController;
use App\Http\Controllers\Api\Phase2ApiController;
use App\Http\Controllers\Api\TaxWorkflowApiController;
use Illuminate\Support\Facades\Route;

// Public v1 Auth
Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Dashboard & Global Search
        Route::get('/dashboard/summary', [MasterApiController::class, 'dashboardSummary']);
        Route::get('/search', [MasterApiController::class, 'search']);

        // Master Data
        Route::get('/master/{resource}', [MasterApiController::class, 'index']);
        Route::post('/master/{resource}', [MasterApiController::class, 'store']);
        Route::get('/master/{resource}/{id}', [MasterApiController::class, 'show']);
        Route::put('/master/{resource}/{id}', [MasterApiController::class, 'update']);
        Route::delete('/master/{resource}/{id}', [MasterApiController::class, 'destroy']);

        // Pendaftaran WP
        Route::get('/register', [TaxWorkflowApiController::class, 'registerIndex']);
        Route::post('/register', [TaxWorkflowApiController::class, 'registerStore']);
        Route::post('/register/{id}/approve', [TaxWorkflowApiController::class, 'registerApprove']);
        Route::get('/pemilik', [TaxWorkflowApiController::class, 'pemilikIndex']);
        Route::post('/pemilik', [TaxWorkflowApiController::class, 'pemilikStore']);
        Route::get('/perusahaan', [TaxWorkflowApiController::class, 'perusahaanIndex']);
        Route::post('/perusahaan', [TaxWorkflowApiController::class, 'perusahaanStore']);
        Route::get('/pengukuhan', [TaxWorkflowApiController::class, 'pengukuhanIndex']);
        Route::post('/pengukuhan', [TaxWorkflowApiController::class, 'pengukuhanStore']);

        // Pendataan 9 Jenis SPTPD
        Route::get('/sptpd', [TaxWorkflowApiController::class, 'sptpdAll']);
        Route::get('/sptpd/{kode}', [TaxWorkflowApiController::class, 'sptpdIndex']);
        Route::post('/sptpd/{kode}', [TaxWorkflowApiController::class, 'sptpdStore']);
        Route::get('/sptpd/{kode}/{id}', [TaxWorkflowApiController::class, 'sptpdShow']);
        Route::put('/sptpd/{kode}/{id}', [TaxWorkflowApiController::class, 'sptpdUpdate']);
        Route::delete('/sptpd/{kode}/{id}', [TaxWorkflowApiController::class, 'sptpdDestroy']);

        // Penetapan (NHP & SKPD)
        Route::get('/nota-hitung', [TaxWorkflowApiController::class, 'notaIndex']);
        Route::post('/nota-hitung', [TaxWorkflowApiController::class, 'notaStore']);
        Route::delete('/nota-hitung/{id}', [TaxWorkflowApiController::class, 'notaDestroy']);
        Route::get('/skpd', [TaxWorkflowApiController::class, 'skpdIndex']);
        Route::post('/skpd', [TaxWorkflowApiController::class, 'skpdStore']);
        Route::delete('/skpd/{id}', [TaxWorkflowApiController::class, 'skpdDestroy']);

        // Pembayaran (SSPD) & Host-to-Host Bank Billing
        Route::get('/sspd', [TaxWorkflowApiController::class, 'sspdIndex']);
        Route::post('/sspd', [TaxWorkflowApiController::class, 'sspdStore']);
        Route::delete('/sspd/{id}', [TaxWorkflowApiController::class, 'sspdDestroy']);
        Route::get('/billing/{id_billing}', [TaxWorkflowApiController::class, 'billingInquiry']);
        Route::post('/billing/{id_billing}/pay', [TaxWorkflowApiController::class, 'billingPay']);

        // Tahap 2: Penagihan & Ketetapan Lanjutan
        Route::get('/stpd', [Phase2ApiController::class, 'stpdIndex']);
        Route::post('/stpd', [Phase2ApiController::class, 'stpdStore']);
        Route::delete('/stpd/{id}', [Phase2ApiController::class, 'stpdDestroy']);
        Route::get('/ketetapan/{jenis}', [Phase2ApiController::class, 'ketetapanIndex']);
        Route::post('/ketetapan/{jenis}', [Phase2ApiController::class, 'ketetapanStore']);
        Route::get('/teguran/{level}', [Phase2ApiController::class, 'teguranIndex']);
        Route::post('/teguran/{level}', [Phase2ApiController::class, 'teguranStore']);
        Route::get('/surat-paksa', [Phase2ApiController::class, 'paksaIndex']);
        Route::post('/surat-paksa', [Phase2ApiController::class, 'paksaStore']);
        Route::get('/fiskal-reklame', [Phase2ApiController::class, 'fiskalIndex']);
        Route::post('/fiskal-reklame', [Phase2ApiController::class, 'fiskalStore']);

        // Tahap 2: Retribusi, Realisasi STS, & Laporan
        Route::get('/retribusi/sptrd', [Phase2ApiController::class, 'sptrdIndex']);
        Route::post('/retribusi/sptrd', [Phase2ApiController::class, 'sptrdStore']);
        Route::get('/retribusi/skrd', [Phase2ApiController::class, 'skrdIndex']);
        Route::post('/retribusi/skrd', [Phase2ApiController::class, 'skrdStore']);
        Route::get('/retribusi/ssrd', [Phase2ApiController::class, 'ssrdIndex']);
        Route::post('/retribusi/ssrd', [Phase2ApiController::class, 'ssrdStore']);
        Route::get('/realisasi/sts', [Phase2ApiController::class, 'stsIndex']);
        Route::post('/realisasi/sts', [Phase2ApiController::class, 'stsStore']);
        Route::delete('/realisasi/sts', [Phase2ApiController::class, 'stsDestroy']);
        Route::get('/laporan/{slug}', [Phase2ApiController::class, 'reportShow']);
    });
});

// Legacy CI2 C_api POS Tapping Box Compatibility
Route::prefix('c_api')->group(function () {
    Route::post('/insertDataIntoDatabase', [LegacyPosApiController::class, 'insertDataIntoDatabase']);
    Route::post('/insertDataIntoDatabaseDetail', [LegacyPosApiController::class, 'insertDataIntoDatabaseDetail']);
});
