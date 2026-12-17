@extends('layouts.clarvo')

@section('title', 'SKRD')
@section('breadcrumb', 'Retribusi / SKRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Ketetapan Retribusi Daerah (SKRD)</h1>
        <p class="page-sub">Penetapan ketetapan retribusi daerah dari SPTRD atau langsung (`skrd`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('skrd-modal')">+ Terbitkan SKRD</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. SKRD</th><th>Wajib Retribusi</th><th>Lokasi Pasar</th><th style="text-align:right;">Ketetapan</th><th>Status</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_skrd }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tgl }}</div></td>
                        <td>{{ $row->nama }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td>{{ $row->lokasi_pasar ?? '-' }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td><span class="badge {{ (int)$row->status === 1 ? 'badge-good' : 'badge-warn' }}">{{ (int)$row->status === 1 ? 'Lunas' : 'Belum Bayar' }}</span></td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('retribusi.skrd.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('retribusi.skrd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus SKRD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada SKRD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="skrd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan SKRD</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('skrd-modal')">✕</button></div>
        <form method="POST" action="{{ route('retribusi.skrd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Dari SPTRD (opsional)</label>
                <select id="skrd_sptrd" name="no_sptrd" class="input" onchange="const o=this.options[this.selectedIndex]; if(o.dataset.jml){document.getElementById('skrd_jml').value=o.dataset.jml; document.getElementById('skrd_npwpd').value=o.dataset.npwpd;}">
                    <option value="">-- Terbitkan SKRD Langsung --</option>
                    @foreach($pendingSptrd as $sp)
                        <option value="{{ $sp->no_sptrd }}" data-jml="{{ $sp->jumlah }}" data-npwpd="{{ $sp->npwpd }}">{{ $sp->no_sptrd }} — {{ $sp->npwpd }} ({{ \App\Support\FormatHelper::rupiah($sp->jumlah) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field col-span-2"><label>Wajib Retribusi (NPWPD)</label>
                <select id="skrd_npwpd" name="npwpd" class="input">
                    @foreach($companies as $c)<option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal Terbit</label><input name="tgl" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Jatuh Tempo</label><input name="tgl_jth_tempo" type="date" class="input" required value="{{ date('Y-m-d', strtotime('+30 days')) }}"></div>
            <div class="field"><label>Lokasi Pasar</label>
                <select name="lokasi_pasar" class="input">
                    @foreach($lokasiPasar as $lp)<option value="{{ $lp->kode }}">{{ $lp->kode }} — {{ $lp->nm_lokasi }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Nominal SKRD (Rp)</label><input id="skrd_jml" name="jumlah" type="number" class="input" required value="150000"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('skrd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan SKRD</button>
            </div>
        </form>
    </div>
</div>
@endsection
