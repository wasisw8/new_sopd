@extends('layouts.clarvo')

@section('title', 'SPTPD ' . $meta['short'])
@section('breadcrumb', 'Pendataan / ' . $meta['label'])

@section('content')
<div class="page-head">
    <div>
        <h1>SPTPD — {{ $meta['label'] }} ({{ $kode }})</h1>
        <p class="page-sub">Kelola Surat Pemberitahuan Terutang Pajak Daerah untuk kategori {{ $meta['short'] }}.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendataan.sptpd.create', $kode) }}" class="btn btn-primary">+ Input SPTPD {{ $kode }}</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <div class="seg-pills">
            @foreach($types as $k => $t)
                <a href="{{ route('pendataan.sptpd.index', $k) }}" class="seg-pill {{ $k === $kode ? 'is-active' : '' }}">{{ $t['short'] }}</a>
            @endforeach
        </div>
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. SPTPD / NPWPD…" style="width:210px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. SPTPD</th>
                    <th>NPWPD</th>
                    <th>Nama Perusahaan</th>
                    <th>Masa Pajak</th>
                    <th style="text-align:right;">Omset / DPP</th>
                    <th style="text-align:right;">Pajak (Rp)</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php $compName = $row->{$meta['company_col']} ?? '-'; @endphp
                    <tr>
                        <td><strong>{{ $row->no_sptpd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tgl_diterima }}</div></td>
                        <td>{{ $row->npwpd }}</td>
                        <td>{{ $compName }}<div style="font-size:11px; color:var(--muted);">{{ $row->alamat }}</div></td>
                        <td>{{ $row->masa_pajak1 }} s/d {{ $row->masa_pajak2 }}</td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($row->omset ?? $row->ketetapan ?? 0) }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jml_bayar) }}</td>
                        <td>
                            @if((int)$row->status === 1)
                                <span class="badge badge-good">Lunas / Tetap</span>
                            @else
                                <span class="badge badge-warn">Baru</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('pendataan.sptpd.edit', [$kode, $row->id]) }}" class="btn btn-sm">Edit</a>
                            <form method="POST" action="{{ route('pendataan.sptpd.destroy', [$kode, $row->id]) }}" style="display:inline;" onsubmit="return confirm('Hapus SPTPD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data SPTPD {{ $meta['short'] }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
