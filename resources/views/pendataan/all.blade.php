@extends('layouts.clarvo')

@section('title', 'Semua SPTPD')
@section('breadcrumb', 'Pendataan / Semua SPTPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendataan Pajak Daerah (SPTPD)</h1>
        <p class="page-sub">Ringkasan seluruh pelaporan 9 jenis pajak daerah Kabupaten Sanggau.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendataan.sptpd.create', $activeKode ?: 'HTL') }}" class="btn btn-primary">+ Input SPTPD {{ $activeKode ?: 'HTL' }}</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div class="seg-pills">
            <a href="{{ route('pendataan.sptpd.all') }}" class="seg-pill {{ $activeKode === '' ? 'is-active' : '' }}">Semua</a>
            @foreach($types as $kode => $meta)
                <a href="{{ route('pendataan.sptpd.all', ['kode' => $kode]) }}" class="seg-pill {{ $activeKode === $kode ? 'is-active' : '' }}">{{ $kode }}</a>
            @endforeach
        </div>
        <form method="GET" style="display:flex; gap:8px;">
            @if($activeKode)<input type="hidden" name="kode" value="{{ $activeKode }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. SPTPD / NPWPD…" style="width:220px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. SPTPD</th>
                    <th>NPWPD / Wajib Pajak</th>
                    <th>Masa Pajak</th>
                    <th>ID Billing</th>
                    <th style="text-align:right;">Pajak Terutang</th>
                    <th>Status</th>
                    <th style="text-align:right;">Tindak Lanjut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php $kode = \App\Services\SptpdRegistry::detectKodeFromNoSptpd($row->no_sptpd); @endphp
                    <tr>
                        <td><strong>{{ $row->no_sptpd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tanggal }}</div></td>
                        <td>{{ $row->perusahaan?->nama_perusahaan ?? '-' }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td>{{ $row->masa_pajak1 }}–{{ $row->masa_pajak2 }} / {{ $row->tahun }}</td>
                        <td><code>{{ $row->id_billing ?? '-' }}</code></td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td>
                            @if((int)$row->status === 1)
                                <span class="badge badge-good">Diproses / Lunas</span>
                            @else
                                <span class="badge badge-warn">Draft / Baru</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            @if((int)$row->status === 0)
                                <a href="{{ route('penetapan.nota.create', ['sptpd' => $row->no_sptpd]) }}" class="btn btn-sm">Buat NHP →</a>
                            @endif
                            <a href="{{ route('pendataan.sptpd.index', $kode) }}" class="btn btn-sm">Buka {{ $kode }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data SPTPD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
