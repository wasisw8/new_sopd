@extends('layouts.clarvo')

@section('title', 'SPTRD')
@section('breadcrumb', 'Retribusi / SPTRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendataan Retribusi Daerah (SPTRD)</h1>
        <p class="page-sub">Server-side DataTable (`sptrd`) pendataan retribusi daerah.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('sptrd-modal')">+ Input SPTRD</button>
</div>

<div class="card">
    <div id="dt-sptrd"></div>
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

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-sptrd', {
    url: @json(route('datatable.query', 'sptrd')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. SPTRD / NPWPD…',
    columns: [
        { label: 'No. SPTRD', sort: 'no_sptrd', render: r => `<strong>${ClarvoDataTable.esc(r.no_sptrd)}</strong>` },
        { label: 'NPWPD', field: 'npwpd' },
        { label: 'Tanggal', sort: 'tanggal', field: 'tanggal' },
        { label: 'Jumlah (Rp)', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Sudah SKRD' : 'Baru'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus SPTRD ini?') }
    ]
});
</script>
@endpush
