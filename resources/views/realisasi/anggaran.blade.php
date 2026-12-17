@extends('layouts.clarvo')

@section('title', 'RKA Anggaran')
@section('breadcrumb', 'Realisasi / Anggaran (RKA)')

@section('content')
<div class="page-head">
    <div>
        <h1>Rencana Kegiatan &amp; Anggaran (RKA)</h1>
        <p class="page-sub">Pengelolaan anggaran pendapatan SKPD Bapenda (`trdrka`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('rka-modal')">+ Tambah RKA</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. TRDRKA</th><th>Kode Rekening</th><th>Uraian Rekening / Kegiatan</th><th style="text-align:right;">Anggaran (Rp)</th><th style="text-align:right;">Perubahan (Rp)</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_trdrka }}</strong></td>
                        <td>{{ $row->kd_rek5 }}</td>
                        <td>{{ $row->nm_rek5 }}<div style="font-size:11px; color:var(--muted);">{{ $row->nm_kegiatan }}</div></td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($row->nilai) }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->nilai_ubah) }}</td>
                        <td style="text-align:right;">
                            <form method="POST" action="{{ route('realisasi.anggaran.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus RKA ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data RKA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="rka-modal" class="modal-backdrop"><div class="modal-box"><div class="modal-head"><h2>Tambah RKA Pendapatan</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('rka-modal')">✕</button></div>
    <form method="POST" action="{{ route('realisasi.anggaran.store') }}" class="form-grid">@csrf
        <div class="field"><label>No. RKA</label><input name="no_trdrka" class="input" required value="RKA-{{ date('Y') }}-03"></div>
        <div class="field"><label>Kode Kegiatan</label><input name="kd_kegiatan" class="input" required value="4.04.01.03"></div>
        <div class="field col-span-2"><label>Nama Kegiatan</label><input name="nm_kegiatan" class="input" required></div>
        <div class="field"><label>Kode Rekening</label><input name="kd_rek5" class="input" required value="4.1.1.02"></div>
        <div class="field"><label>Nama Rekening</label><input name="nm_rek5" class="input" required></div>
        <div class="field"><label>Nilai Anggaran (Rp)</label><input name="nilai" type="number" class="input" required value="0"></div>
        <div class="field"><label>Sumber Dana</label><input name="sumber" class="input" value="PAD"></div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end;"><button type="submit" class="btn btn-primary">Simpan RKA</button></div>
    </form>
</div></div>
@endsection
