@extends('layouts.clarvo')

@section('title', 'REST API & Token')
@section('breadcrumb', 'Pengaturan / REST API & Sanctum')

@section('content')
<div class="page-head">
    <div>
        <h1>REST API SIMPATDA (Laravel Sanctum)</h1>
        <p class="page-sub">Endpoint JSON terstandar untuk aplikasi mobile, portal wajib pajak, host-to-host Bank, dan POS Tapping Box.</p>
    </div>
</div>

@if(session('generated_token'))
    <div class="card" style="border:2px solid var(--accent); background:var(--accent-soft);">
        <div style="font-weight:800; margin-bottom:6px;">Token Bearer Baru Anda (salin sekarang, tidak akan ditampilkan lagi):</div>
        <code style="display:block; padding:10px; background:var(--card); border-radius:10px; word-break:break-all;">{{ session('generated_token') }}</code>
    </div>
@endif

<div class="orow2">
    <div class="card">
        <div class="card-head"><h2 class="card-title">Buat Personal Access Token</h2></div>
        <form method="POST" action="{{ route('settings.api-token') }}" style="display:flex; gap:10px; align-items:flex-end;">
            @csrf
            <div class="field" style="flex:1;">
                <label>Nama Integrasi / Klien</label>
                <input name="token_name" class="input" required placeholder="contoh: Bank Kalbar H2H">
            </div>
            <button type="submit" class="btn btn-primary">Generate Token</button>
        </form>
    </div>

    <div class="card">
        <div class="card-head"><h2 class="card-title">Daftar Endpoint Utama</h2></div>
        <div class="table-wrap">
            <table class="ctable">
                <thead><tr><th>Method</th><th>Endpoint</th><th>Keterangan</th></tr></thead>
                <tbody>
                    <tr><td><span class="badge badge-info">POST</span></td><td><code>/api/v1/auth/login</code></td><td>Login &amp; dapatkan Bearer Token</td></tr>
                    <tr><td><span class="badge badge-good">GET</span></td><td><code>/api/v1/dashboard/summary</code></td><td>KPI &amp; tren realisasi PAD</td></tr>
                    <tr><td><span class="badge badge-good">GET</span></td><td><code>/api/v1/sptpd/{kode}</code></td><td>Daftar SPTPD (HTL..AIR)</td></tr>
                    <tr><td><span class="badge badge-info">POST</span></td><td><code>/api/v1/sptpd/{kode}</code></td><td>Buat SPTPD baru</td></tr>
                    <tr><td><span class="badge badge-good">GET</span></td><td><code>/api/v1/billing/{id_billing}</code></td><td>Inquiry tagihan H2H Bank</td></tr>
                    <tr><td><span class="badge badge-info">POST</span></td><td><code>/api/v1/billing/{id_billing}/pay</code></td><td>Pelunasan SSPD via H2H Bank</td></tr>
                    <tr><td><span class="badge badge-good">GET/POST</span></td><td><code>/api/v1/stpd</code></td><td>Surat Tagihan Pajak Daerah</td></tr>
                    <tr><td><span class="badge badge-good">GET/POST</span></td><td><code>/api/v1/ketetapan/{jenis}</code></td><td>SKPDKB / SKPDKBT / SKPDLB / SKPDN</td></tr>
                    <tr><td><span class="badge badge-good">GET/POST</span></td><td><code>/api/v1/teguran/{level}</code></td><td>Pemberitahuan &amp; Teguran I–III</td></tr>
                    <tr><td><span class="badge badge-good">GET/POST</span></td><td><code>/api/v1/retribusi/ssrd</code></td><td>Pendataan &amp; Setoran Retribusi</td></tr>
                    <tr><td><span class="badge badge-good">GET/POST</span></td><td><code>/api/v1/realisasi/sts</code></td><td>STS / Bend-17 Kas Daerah</td></tr>
                    <tr><td><span class="badge badge-good">GET</span></td><td><code>/api/v1/laporan/{slug}</code></td><td>JSON Laporan &amp; Rekapitulasi</td></tr>
                    <tr><td><span class="badge badge-warn">POST</span></td><td><code>/api/c_api/insertDataIntoDatabase</code></td><td>Kompatibilitas POS Restoran legacy</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
