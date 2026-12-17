@extends('layouts.clarvo')

@section('title', 'SSRD')
@section('breadcrumb', 'Retribusi / SSRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Setoran Retribusi Daerah (SSRD)</h1>
        <p class="page-sub">Pencatatan pembayaran retribusi daerah dari SKRD (`ssrd`, `pembayaran_ret`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('ssrd-modal')">+ Catat Pembayaran SSRD</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. SSRD</th><th>No. SKRD</th><th>Wajib Retribusi</th><th>Kanal</th><th style="text-align:right;">Total Setoran</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_ssrd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tanggal }}</div></td>
                        <td>{{ $row->nomor }}</td>
                        <td>{{ $row->nama_perusahaan }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td><span class="badge {{ $row->pembayaran === '2' ? 'badge-good' : 'badge-info' }}">{{ $row->pembayaran === '2' ? 'Bank H2H' : 'Loket' }}</span></td>
                        <td style="text-align:right; font-weight:800;">{{ \App\Support\FormatHelper::rupiah($row->total_setoran) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('retribusi.ssrd.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('retribusi.ssrd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Batalkan SSRD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Batal</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada SSRD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="ssrd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Catat Pembayaran SSRD</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('ssrd-modal')">✕</button></div>
        <form method="POST" action="{{ route('retribusi.ssrd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SKRD Belum Bayar</label>
                <select name="nomor" class="input" required onchange="const o=this.options[this.selectedIndex]; if(o.dataset.jml){document.getElementById('ssrd_ket').value=o.dataset.jml; document.getElementById('ssrd_set').value=o.dataset.jml;}">
                    <option value="">-- Pilih SKRD --</option>
                    @foreach($unpaidSkrd as $sk)
                        <option value="{{ $sk->no_skrd }}" data-jml="{{ (int)$sk->jumlah }}">{{ $sk->no_skrd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal Setor</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Kanal</label><select name="pembayaran" class="input"><option value="1">1 — Loket</option><option value="2">2 — Bank</option></select></div>
            <div class="field"><label>Ketetapan (Rp)</label><input id="ssrd_ket" name="ketetapan" type="number" class="input" required value="0"></div>
            <div class="field"><label>Denda (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            <div class="field col-span-2"><label>Total Setoran (Rp)</label><input id="ssrd_set" name="setoran" type="number" class="input" required value="0"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('ssrd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan &amp; Lunas</button>
            </div>
        </form>
    </div>
</div>
@endsection
