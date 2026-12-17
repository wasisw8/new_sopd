@extends('layouts.clarvo')

@section('title', 'SKRD')
@section('breadcrumb', 'Retribusi / SKRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Ketetapan Retribusi Daerah (SKRD)</h1>
        <p class="page-sub">Server-side DataTable (`skrd`) ketetapan retribusi daerah.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('skrd-modal')">+ Terbitkan SKRD</button>
</div>

<div class="card">
    <div id="dt-skrd"></div>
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

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-skrd', {
    url: @json(route('datatable.query', 'skrd')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. SKRD / NPWPD / Nama…',
    columns: [
        { label: 'No. SKRD', sort: 'no_skrd', render: r => `<strong>${ClarvoDataTable.esc(r.no_skrd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tgl)}</div>` },
        { label: 'Wajib Retribusi', render: r => `${ClarvoDataTable.esc(r.nama)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Lokasi Pasar', field: 'lokasi_pasar' },
        { label: 'Ketetapan', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Lunas' : 'Belum Bayar'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus SKRD ini?') }
    ]
});
</script>
@endpush
