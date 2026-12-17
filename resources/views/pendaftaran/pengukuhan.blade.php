@extends('layouts.clarvo')

@section('title', 'Surat Pengukuhan')
@section('breadcrumb', 'Pendaftaran / Surat Pengukuhan')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Pengukuhan Wajib Pajak</h1>
        <p class="page-sub">Server-side DataTable (`pengukuhan`) beserta cetak surat resmi.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('ukuh-modal')">+ Terbitkan Pengukuhan</button>
</div>

<div class="card">
    <div id="dt-pengukuhan"></div>
</div>

<div id="ukuh-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Surat Pengukuhan</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('ukuh-modal')">✕</button></div>
        <form method="POST" action="{{ route('pendaftaran.pengukuhan.store') }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="field"><label>Pilih Wajib Pajak (NPWPD)</label>
                <select name="npwpd" class="input" required>
                    @foreach($companies as $c)
                        <option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Kewajiban Perpajakan</label>
                <textarea name="kewajiban" class="input" rows="3" required>Wajib memungut, memperhitungkan, menyetor, dan melaporkan SPTPD pajak daerah setiap masa pajak.</textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('ukuh-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-pengukuhan', {
    url: @json(route('datatable.query', 'pengukuhan')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari No. Pengukuhan / NPWPD / Nama…',
    columns: [
        { label: 'No. Pengukuhan', sort: 'no_ukuh', render: r => `<strong>${ClarvoDataTable.esc(r.no_ukuh)}</strong>` },
        { label: 'NPWPD', sort: 'npwpd', field: 'npwpd' },
        { label: 'Nama Usaha', render: r => `${ClarvoDataTable.esc(r.nama)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.alamat)}</div>` },
        { label: 'Kewajiban Pajak', field: 'kewajiban' },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus surat pengukuhan ini?') }
    ]
});
</script>
@endpush
