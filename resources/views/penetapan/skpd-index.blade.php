@extends('layouts.clarvo')

@section('title', 'Daftar SKPD')
@section('breadcrumb', 'Penetapan / SKPD & Billing')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Ketetapan Pajak Daerah (SKPD)</h1>
        <p class="page-sub">Kelola SKPD dan kode ID Billing untuk pembayaran melalui Loket atau Bank H2H.</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            <a href="{{ route('penetapan.skpd.index') }}" class="seg-pill {{ $status === '' ? 'is-active' : '' }}">Semua</a>
            <a href="{{ route('penetapan.skpd.index', ['status' => '0']) }}" class="seg-pill {{ $status === '0' ? 'is-active' : '' }}">Belum Bayar</a>
            <a href="{{ route('penetapan.skpd.index', ['status' => '1']) }}" class="seg-pill {{ $status === '1' ? 'is-active' : '' }}">Lunas</a>
        </div>
        <a href="{{ route('penetapan.skpd.create') }}" class="btn btn-primary">+ Terbitkan SKPD</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" style="display:flex; gap:8px;">
            @if($status !== '')<input type="hidden" name="status" value="{{ $status }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. SKPD / Billing / WP…" style="width:260px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. SKPD</th>
                    <th>ID Billing</th>
                    <th>Wajib Pajak</th>
                    <th>Jatuh Tempo</th>
                    <th style="text-align:right;">Ketetapan</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_skpd }}</strong><div style="font-size:11px; color:var(--muted);">NHP: {{ $row->nota_hitung }}</div></td>
                        <td><code>{{ $row->id_billing }}</code></td>
                        <td>{{ $row->nama }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td>{{ $row->tgl_jth_tempo }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td>
                            @if((int)$row->status === 1)
                                <span class="badge badge-good">Lunas</span>
                            @else
                                <span class="badge badge-warn">Belum Bayar</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            @if((int)$row->status === 0)
                                <a href="{{ route('pembayaran.sspd.create', ['q' => $row->no_skpd]) }}" class="btn btn-sm btn-good">Bayar SSPD</a>
                            @endif
                            <a href="{{ route('penetapan.skpd.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('penetapan.skpd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus SKPD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data SKPD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
