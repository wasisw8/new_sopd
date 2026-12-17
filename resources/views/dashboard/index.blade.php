@extends('layouts.clarvo')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')

@section('content')
@php
    $k = $summary['kpis'];
    $series = $summary['monthly_series'];
    $byTax = $summary['by_tax'];
    $channels = $summary['channels'];
    $recentSspd = $summary['recent_sspd'];
    $unpaidSkpd = $summary['unpaid_skpd'];

    // Build SVG Area Path from 12-month realisasi
    $vals = array_column($series, 'realisasi');
    $maxVal = max(1, max($vals));
    $w = 640; $h = 190; $padX = 16; $padY = 18;
    $count = max(1, count($series));
    $pts = [];
    foreach ($series as $idx => $pt) {
        $x = $count > 1 ? $padX + ($idx * ($w - 2 * $padX) / ($count - 1)) : $w / 2;
        $y = $h - $padY - (($pt['realisasi'] / $maxVal) * ($h - 2 * $padY));
        $pts[] = [round($x, 1), round($y, 1), $pt];
    }
    $linePath = collect($pts)->map(fn($p, $i) => ($i === 0 ? 'M' : 'L') . $p[0] . ',' . $p[1])->implode(' ');
    $areaPath = $linePath . ' L' . end($pts)[0] . ',' . ($h - $padY) . ' L' . $pts[0][0] . ',' . ($h - $padY) . ' Z';
@endphp

<div class="page-head">
    <div>
        <h1>Overview Pendapatan Daerah</h1>
        <p class="page-sub">Ringkasan pendaftaran wajib pajak, pelaporan SPTPD, ketetapan SKPD, dan realisasi penerimaan SSPD.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendataan.sptpd.all') }}" class="btn">Input SPTPD</a>
        <a href="{{ route('pembayaran.sspd.create') }}" class="btn btn-primary">+ Terima SSPD</a>
    </div>
</div>

{{-- 4-up Clarvo KPI Cards --}}
<section class="otiles">
    <article class="otile otile--cobalt">
        <div class="otile-top">
            <span class="otile-label">Realisasi PAD {{ date('Y') }}</span>
            <span class="delta">{{ $k['capaian_pct'] }}%</span>
        </div>
        <div class="otile-mid">
            <div class="otile-val">{{ \App\Support\FormatHelper::rupiah($k['total_realisasi'], true) }}</div>
            <svg width="48" height="48" viewBox="0 0 36 36">
                <circle cx="18" cy="18" r="15" fill="none" stroke="rgba(255,255,255,0.22)" stroke-width="3.5"/>
                <circle cx="18" cy="18" r="15" fill="none" stroke="#5fe3c8" stroke-width="3.5" stroke-dasharray="{{ min(100, $k['capaian_pct']) }}, 100" stroke-linecap="round" transform="rotate(-90 18 18)"/>
            </svg>
        </div>
        <div class="otile-foot">Target APBD: {{ \App\Support\FormatHelper::rupiah($k['total_target'], true) }}</div>
    </article>

    <article class="otile otile--navy">
        <div class="otile-top">
            <span class="otile-label">Wajib Pajak Aktif</span>
            <span class="delta">{{ $k['pending_register'] }} pending</span>
        </div>
        <div class="otile-mid">
            <div class="otile-val">{{ number_format($k['total_wp'], 0, ',', '.') }}</div>
            <svg width="78" height="32" viewBox="0 0 78 32">
                <polyline fill="none" stroke="#5fe3c8" stroke-width="2.4" stroke-linecap="round" points="2,26 16,22 30,24 44,14 58,16 76,6"/>
            </svg>
        </div>
        <div class="otile-foot">Terdaftar pada Bapenda Sanggau</div>
    </article>

    <article class="otile otile--teal">
        <div class="otile-top">
            <span class="otile-label">Total Pelaporan SPTPD</span>
            <span class="delta">{{ $k['sptpd_bulan_ini'] }} bln ini</span>
        </div>
        <div class="otile-mid">
            <div class="otile-val">{{ number_format($k['total_sptpd'], 0, ',', '.') }}</div>
            <svg width="78" height="32" viewBox="0 0 78 32">
                <polyline fill="none" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" points="2,24 18,18 32,20 48,11 62,13 76,5"/>
            </svg>
        </div>
        <div class="otile-foot">{{ $k['pending_nota'] }} NHP menunggu terbit SKPD</div>
    </article>

    <article class="otile otile--glass">
        <div class="otile-top">
            <span class="otile-label">Piutang SKPD Belum Bayar</span>
            <span class="delta badge-warn">{{ $k['piutang_count'] }} SKPD</span>
        </div>
        <div class="otile-mid">
            <div class="otile-val">{{ \App\Support\FormatHelper::rupiah($k['piutang_total'], true) }}</div>
        </div>
        <div class="otile-foot">
            <a href="{{ route('penetapan.skpd.index', ['status' => '0']) }}" style="color:var(--accent); font-weight:700;">Lihat tagihan aktif →</a>
        </div>
    </article>
</section>

{{-- Row 1: Area Chart + Realisasi per Jenis Pajak --}}
<section class="orow1">
    <div class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Tren Penerimaan Pajak 12 Bulan</h2>
                <div class="card-sub">Akumulasi setoran SSPD bulanan (Loket &amp; Bank)</div>
            </div>
            <div class="seg-pills">
                <button type="button" class="seg-pill is-active" data-chart-metric="realisasi">Realisasi</button>
                <button type="button" class="seg-pill" data-chart-metric="sptpd">SPTPD</button>
                <button type="button" class="seg-pill" data-chart-metric="skpd">SKPD</button>
            </div>
        </div>

        <div id="clarvo-area-chart">
            <svg viewBox="0 0 {{ $w }} {{ $h }}" style="width:100%; height:220px; overflow:visible;">
                <defs>
                    <linearGradient id="clarvoAreaGrad" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="var(--accent)" stop-opacity="0.30"/>
                        <stop offset="100%" stop-color="var(--accent)" stop-opacity="0.01"/>
                    </linearGradient>
                </defs>
                <line x1="{{ $padX }}" y1="{{ $h - $padY }}" x2="{{ $w - $padX }}" y2="{{ $h - $padY }}" stroke="var(--line-2)" stroke-dasharray="3 4"/>
                <line x1="{{ $padX }}" y1="{{ $h / 2 }}" x2="{{ $w - $padX }}" y2="{{ $h / 2 }}" stroke="var(--line)" stroke-dasharray="3 4"/>
                <path id="clarvo-chart-area" d="{{ $areaPath }}" fill="url(#clarvoAreaGrad)"/>
                <path id="clarvo-chart-line" d="{{ $linePath }}" fill="none" stroke="var(--accent)" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                <g id="clarvo-chart-dots">
                    @foreach($pts as $p)
                        <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="4" fill="var(--card)" stroke="var(--accent)" stroke-width="2.2">
                            <title>{{ $p[2]['label'] }}: {{ \App\Support\FormatHelper::rupiah($p[2]['realisasi']) }}</title>
                        </circle>
                        <text x="{{ $p[0] }}" y="{{ $h - 2 }}" text-anchor="middle" font-size="10.5" fill="var(--muted)" font-weight="600">{{ $p[2]['short'] }}</text>
                    @endforeach
                </g>
            </svg>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Realisasi per Jenis Pajak</h2>
                <div class="card-sub">Perbandingan setoran terhadap target APBD</div>
            </div>
        </div>
        <div class="bar-list">
            @foreach(array_slice($byTax, 0, 6) as $row)
                <div class="bar-row">
                    <div class="bar-meta">
                        <span>{{ $row['nama'] }}</span>
                        <span>{{ \App\Support\FormatHelper::rupiah($row['realisasi'], true) }} <span style="color:var(--muted);">({{ $row['pct'] }}%)</span></span>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ max(3, $row['pct']) }}%; background: {{ $row['color'] }};"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Row 2: Recent SSPD Payments + Unpaid SKPD & Channel Mix --}}
<section class="orow2">
    <div class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Setoran Pajak Terbaru (SSPD)</h2>
                <div class="card-sub">Transaksi penerimaan daerah terbaru</div>
            </div>
            <a href="{{ route('pembayaran.sspd.index') }}" class="btn btn-sm">Semua SSPD</a>
        </div>

        <div class="table-wrap">
            <table class="ctable">
                <thead>
                    <tr>
                        <th>No. SSPD</th>
                        <th>Wajib Pajak</th>
                        <th>Jenis</th>
                        <th>Channel</th>
                        <th style="text-align:right;">Total Setoran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentSspd as $sspd)
                        <tr>
                            <td><strong>{{ $sspd->no_sspd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $sspd->tanggal }}</div></td>
                            <td>{{ $sspd->nama_perusahaan }}<div style="font-size:11px; color:var(--muted);">{{ $sspd->npwpd }}</div></td>
                            <td><span class="badge badge-info">{{ $sspd->kode_pajak }}</span></td>
                            <td>
                                @if(in_array(strtoupper((string)$sspd->pembayaran), ['2', 'BANK'], true))
                                    <span class="badge badge-good">Bank H2H</span>
                                @else
                                    <span class="badge badge-muted">Loket / BKP</span>
                                @endif
                            </td>
                            <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($sspd->total_setoran) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center; color:var(--muted); padding:24px;">Belum ada setoran SSPD.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="display:flex; flex-direction:column; gap:16px;">
        <div>
            <div class="card-head" style="margin-bottom:8px;">
                <div>
                    <h2 class="card-title">Kanal Pembayaran</h2>
                    <div class="card-sub">Loket Bapenda vs Host-to-Host Bank</div>
                </div>
            </div>
            <div style="display:flex; gap:10px;">
                <div style="flex:1; padding:12px; border-radius:14px; background:var(--card-2);">
                    <div style="font-size:11.5px; color:var(--muted); font-weight:700;">Bank H2H ({{ $channels['bank_pct'] }}%)</div>
                    <div style="font-size:18px; font-weight:800; margin-top:4px; color:var(--accent);">{{ \App\Support\FormatHelper::rupiah($channels['bank'], true) }}</div>
                </div>
                <div style="flex:1; padding:12px; border-radius:14px; background:var(--card-2);">
                    <div style="font-size:11.5px; color:var(--muted); font-weight:700;">Loket ({{ $channels['loket_pct'] }}%)</div>
                    <div style="font-size:18px; font-weight:800; margin-top:4px; color:var(--teal);">{{ \App\Support\FormatHelper::rupiah($channels['loket'], true) }}</div>
                </div>
            </div>
        </div>

        <div>
            <div class="card-head" style="margin-bottom:8px;">
                <div>
                    <h2 class="card-title">SKPD Jatuh Tempo / Belum Bayar</h2>
                </div>
                <a href="{{ route('penetapan.skpd.index') }}" class="btn btn-sm">Semua</a>
            </div>
            <div style="display:flex; flex-direction:column; gap:8px;">
                @forelse($unpaidSkpd as $sk)
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; padding:10px 12px; border-radius:12px; background:var(--card-3); border:1px solid var(--line);">
                        <div>
                            <div style="font-weight:700; font-size:13px;">{{ $sk->nama }}</div>
                            <div style="font-size:11.5px; color:var(--muted);">{{ $sk->no_skpd }} · Billing: {{ $sk->id_billing }}</div>
                        </div>
                        <div style="text-align:right;">
                            <div style="font-weight:800; font-size:13px;">{{ \App\Support\FormatHelper::rupiah($sk->jumlah) }}</div>
                            <a href="{{ route('pembayaran.sspd.create', ['q' => $sk->no_skpd]) }}" style="font-size:11px; color:var(--accent); font-weight:700;">Bayar →</a>
                        </div>
                    </div>
                @empty
                    <div style="color:var(--muted); font-size:13px;">Semua SKPD sudah lunas.</div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function(){
    const series = @json($series);
    const w = {{ $w }}, h = {{ $h }}, padX = {{ $padX }}, padY = {{ $padY }};
    const metricMap = {
        realisasi: d => d.realisasi,
        sptpd: d => d.sptpd_count,
        skpd: d => d.skpd_count
    };
    document.querySelectorAll('[data-chart-metric]').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('[data-chart-metric]').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
            const fn = metricMap[btn.dataset.chartMetric] || metricMap.realisasi;
            const vals = series.map(fn);
            const maxVal = Math.max(1, ...vals);
            const count = Math.max(1, series.length);
            const pts = series.map((pt, idx) => {
                const x = count > 1 ? padX + (idx * (w - 2 * padX) / (count - 1)) : w / 2;
                const y = h - padY - ((fn(pt) / maxVal) * (h - 2 * padY));
                return [x.toFixed(1), y.toFixed(1), pt, fn(pt)];
            });
            const linePath = pts.map((p, i) => (i === 0 ? 'M' : 'L') + p[0] + ',' + p[1]).join(' ');
            const areaPath = linePath + ' L' + pts[pts.length - 1][0] + ',' + (h - padY) + ' L' + pts[0][0] + ',' + (h - padY) + ' Z';
            document.getElementById('clarvo-chart-line').setAttribute('d', linePath);
            document.getElementById('clarvo-chart-area').setAttribute('d', areaPath);
            const g = document.getElementById('clarvo-chart-dots');
            g.innerHTML = pts.map(p => `<circle cx="${p[0]}" cy="${p[1]}" r="4" fill="var(--card)" stroke="var(--accent)" stroke-width="2.2"><title>${p[2].label}: ${p[3].toLocaleString('id-ID')}</title></circle><text x="${p[0]}" y="${h - 2}" text-anchor="middle" font-size="10.5" fill="var(--muted)" font-weight="600">${p[2].short}</text>`).join('');
        });
    });
})();
</script>
@endpush
