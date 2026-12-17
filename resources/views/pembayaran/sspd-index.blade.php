@extends('layouts.clarvo')

@section('title', 'Pembayaran SSPD')
@section('breadcrumb', 'Pembayaran / Daftar SSPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Setoran Pajak Daerah (SSPD)</h1>
        <p class="page-sub">Bukti setoran pajak daerah dari Loket Bapenda maupun Host-to-Host Bank.</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            <a href="{{ route('pembayaran.sspd.index') }}" class="seg-pill {{ $channel === '' ? 'is-active' : '' }}">Semua</a>
            <a href="{{ route('pembayaran.sspd.index', ['channel' => '1']) }}" class="seg-pill {{ $channel === '1' ? 'is-active' : '' }}">Loket</a>
            <a href="{{ route('pembayaran.sspd.index', ['channel' => '2']) }}" class="seg-pill {{ $channel === '2' ? 'is-active' : '' }}">Bank H2H</a>
        </div>
        <a href="{{ route('pembayaran.sspd.create') }}" class="btn btn-primary">+ Catat Pembayaran</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" style="display:flex; gap:8px;">
            @if($channel !== '')<input type="hidden" name="channel" value="{{ $channel }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. SSPD / SKPD / Billing / WP…" style="width:280px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. SSPD</th>
                    <th>No. Ketetapan / Billing</th>
                    <th>Wajib Pajak</th>
                    <th>Kanal</th>
                    <th style="text-align:right;">Pokok</th>
                    <th style="text-align:right;">Denda</th>
                    <th style="text-align:right;">Total Setoran</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_sspd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tanggal }}</div></td>
                        <td>{{ $row->nomor }}<div style="font-size:11px; color:var(--muted);">Billing: {{ $row->id_billing ?? '-' }}</div></td>
                        <td>{{ $row->nama_perusahaan }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td>
                            @if(in_array(strtoupper((string)$row->pembayaran), ['2', 'BANK'], true))
                                <span class="badge badge-good">Bank {{ $row->kode_bank ?? 'H2H' }}</span>
                            @else
                                <span class="badge badge-info">Loket / BKP</span>
                            @endif
                        </td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($row->ketetapan) }}</td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($row->denda) }}</td>
                        <td style="text-align:right; font-weight:800;">{{ \App\Support\FormatHelper::rupiah($row->total_setoran) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('pembayaran.sspd.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('pembayaran.sspd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Batalkan SSPD ini? Status SKPD/SPTPD akan kembali Belum Bayar.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; color:var(--muted); padding:24px;">Belum ada pembayaran SSPD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
