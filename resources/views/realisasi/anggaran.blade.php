@extends('layouts.clarvo')

@section('title', 'RKA Anggaran')
@section('breadcrumb', 'Realisasi / Anggaran (RKA)')

@section('content')
<div class="page-head">
    <div>
        <h1>Rencana Kegiatan &amp; Anggaran (RKA)</h1>
        <p class="page-sub">Server-side DataTable (`trdrka`) pengelolaan anggaran pendapatan Bapenda.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('rka-modal')">+ Tambah RKA</button>
</div>

<div class="card">
    <div id="dt-anggaran"></div>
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

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-anggaran', {
    url: @json(route('datatable.query', 'anggaran')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. RKA / Kode Rekening / Kegiatan…',
    columns: [
        { label: 'No. TRDRKA', render: r => `<strong>${ClarvoDataTable.esc(r.no_trdrka)}</strong>` },
        { label: 'Kode Rekening', sort: 'kd_rek5', field: 'kd_rek5' },
        { label: 'Uraian Rekening / Kegiatan', render: r => `${ClarvoDataTable.esc(r.nm_rek5)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.nm_kegiatan)}</div>` },
        { label: 'Anggaran (Rp)', sort: 'nilai', align: 'right', field: 'nilai_fmt' },
        { label: 'Perubahan (Rp)', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.nilai_ubah_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus RKA ini?') }
    ]
});
</script>
@endpush
