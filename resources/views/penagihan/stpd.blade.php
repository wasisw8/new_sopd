@extends('layouts.clarvo')

@section('title', 'STPD')
@section('breadcrumb', 'Penagihan / STPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Tagihan Pajak Daerah (STPD)</h1>
        <p class="page-sub">Penerbitan tagihan sanksi administrasi bunga/denda (2%/bulan, maksimal 48%) atas keterlambatan pembayaran SKPD.</p>
    </div>
    <div class="head-actions">
        <form method="GET" style="display:flex; gap:8px;">
            <input name="q" value="{{ $search }}" class="input" placeholder="Cari No. STPD / SKPD / WP…" style="width:230px;">
            <button type="submit" class="btn">Cari</button>
        </form>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('stpd-modal')">+ Terbitkan STPD</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. STPD</th>
                    <th>Ref. SKPD</th>
                    <th>Wajib Pajak</th>
                    <th>Jatuh Tempo</th>
                    <th style="text-align:right;">Tagihan / Sanksi</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_stpd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tanggal }}</div></td>
                        <td>{{ $row->no_skpd }}</td>
                        <td>{{ $row->nama }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td>{{ $row->tanggal_tempo }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td><span class="badge {{ (int)$row->status === 1 ? 'badge-good' : 'badge-warn' }}">{{ (int)$row->status === 1 ? 'Lunas' : 'Aktif' }}</span></td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('penagihan.stpd.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('penagihan.stpd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus STPD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data STPD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="stpd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan STPD</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('stpd-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.stpd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SKPD Tunggakan</label>
                <select name="no_skpd" class="input" required>
                    @foreach($unpaidSkpd as $sk)
                        <option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal STPD</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Jatuh Tempo STPD</label><input name="tanggal_tempo" type="date" class="input" required value="{{ date('Y-m-d', strtotime('+15 days')) }}"></div>
            <div class="field col-span-2"><label>Nominal Tagihan / Sanksi (kosongkan untuk hitung otomatis 2%/bln)</label><input name="jumlah" type="number" class="input" placeholder="Otomatis jika 0"></div>
            <div class="field col-span-2"><label>Keterangan</label><textarea name="ket" class="input" rows="2"></textarea></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('stpd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan STPD</button>
            </div>
        </form>
    </div>
</div>
@endsection
