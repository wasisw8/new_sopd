@extends('layouts.clarvo')

@section('title', 'SPTPD ' . $meta['short'])
@section('breadcrumb', 'Pendataan / ' . $meta['label'])

@section('content')
<div class="page-head">
    <div>
        <h1>SPTPD — {{ $meta['label'] }} ({{ $kode }})</h1>
        <p class="page-sub">Server-side DataTable untuk kategori pajak {{ $meta['short'] }}.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendataan.sptpd.create', $kode) }}" class="btn btn-primary">+ Input SPTPD {{ $kode }}</a>
    </div>
</div>

<div class="card">
    <div style="margin-bottom:12px;">
        <div class="seg-pills">
            @foreach($types as $k => $t)
                <a href="{{ route('pendataan.sptpd.index', $k) }}" class="seg-pill {{ $k === $kode ? 'is-active' : '' }}">{{ $t['short'] }}</a>
            @endforeach
        </div>
    </div>
    <div id="dt-sptpd-kode"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-sptpd-kode', {
    url: @json(route('datatable.query', 'sptpd-' . strtolower($kode))),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari No. SPTPD / NPWPD / Nama Perusahaan…',
    columns: [
        { label: 'No. SPTPD', sort: 'no_sptpd', render: r => `<strong>${ClarvoDataTable.esc(r.no_sptpd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tgl_diterima)}</div>` },
        { label: 'NPWPD', field: 'npwpd' },
        { label: 'Nama Perusahaan', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.alamat)}</div>` },
        { label: 'Masa Pajak', field: 'masa' },
        { label: 'Omset / DPP', align: 'right', field: 'omset_fmt' },
        { label: 'Pajak (Rp)', sort: 'jml_bayar', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.bayar_fmt)}</strong>` },
        { label: 'Status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Lunas / Tetap' : 'Baru'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.edit_url)}" class="btn btn-sm">Edit</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus SPTPD ini?') }
    ]
});
</script>
@endpush
