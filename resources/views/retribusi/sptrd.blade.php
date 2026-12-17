@extends('layouts.clarvo')

@section('title', 'SPTRD')
@section('breadcrumb', 'Retribusi / SPTRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendataan Retribusi Daerah (SPTRD)</h1>
        <p class="page-sub">Surat Pemberitahuan Terutang Retribusi Daerah (`sptrd`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('sptrd-modal')">+ Input SPTRD</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. SPTRD</th><th>NPWPD</th><th>Tanggal</th><th style="text-align:right;">Jumlah (Rp)</th><th>Status</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_sptrd }}</strong></td>
                        <td>{{ $row->npwpd }}</td>
                        <td>{{ $row->tanggal }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td><span class="badge {{ (int)$row->status === 1 ? 'badge-good' : 'badge-warn' }}">{{ (int)$row->status === 1 ? 'Sudah SKRD' : 'Baru' }}</span></td>
                        <td style="text-align:right;">
                            <form method="POST" action="{{ route('retribusi.sptrd.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus SPTRD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada SPTRD.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="sptrd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Input SPTRD Baru</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('sptrd-modal')">✕</button></div>
        <form method="POST" action="{{ route('retribusi.sptrd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Wajib Retribusi (NPWPD)</label>
                <select name="npwpd" class="input" required>
                    @foreach($companies as $c)<option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Nominal Retribusi (Rp)</label><input name="jumlah" type="number" class="input" required value="150000"></div>
            <div class="field"><label>Kode Rekening</label><input name="kd_rek" class="input" value="4.1.2.01.01"></div>
            <div class="field"><label>Uraian Retribusi</label><input name="nm_rek" class="input" value="Retribusi Pelayanan Pasar"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('sptrd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan SPTRD</button>
            </div>
        </form>
    </div>
</div>
@endsection
