@extends('layouts.clarvo')

@section('title', 'Semua SPTPD')
@section('breadcrumb', 'Pendataan / Semua SPTPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendataan Pajak Daerah (SPTPD)</h1>
        <p class="page-sub">Server-side DataTable untuk seluruh 9 jenis pajak daerah Kabupaten Sanggau.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendataan.sptpd.create', $activeKode ?: 'HTL') }}" class="btn btn-primary">+ Input SPTPD {{ $activeKode ?: 'HTL' }}</a>
    </div>
</div>

<div class="card">
    <div id="dt-sptpd-all"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-sptpd-all', {
    url: @json(route('datatable.query', 'sptpd')),
    defaultSort: { col: 'tanggal', dir: 'desc' },
    initialQuery: @json($search),
    filters: { kode: @json($activeKode) },
    searchPlaceholder: 'Cari No. SPTPD / NPWPD / Nama WP…',
    filterPills: {
        key: 'kode',
        items: [
            { value: '', label: 'Semua' },
            @foreach($types as $k => $m)
                { value: @json($k), label: @json($k) },
            @endforeach
        ]
    },
    columns: [
        { label: 'No. SPTPD', sort: 'no_sptpd', render: r => `<strong>${ClarvoDataTable.esc(r.no_sptpd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tanggal)}</div>` },
        { label: 'NPWPD / Wajib Pajak', sort: 'npwpd', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Masa Pajak', field: 'masa' },
        { label: 'ID Billing', render: r => `<code>${ClarvoDataTable.esc(r.id_billing)}</code>` },
        { label: 'Pajak Terutang', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', sort: 'status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Diproses / Lunas' : 'Draft / Baru'}</span>` },
        { label: 'Tindak Lanjut', align: 'right', nowrap: true, render: r => (r.status === 0 ? `<a href="${ClarvoDataTable.esc(r.nhp_url)}" class="btn btn-sm">Buat NHP →</a> ` : '') + `<a href="${ClarvoDataTable.esc(r.kode_url)}" class="btn btn-sm">Buka ${ClarvoDataTable.esc(r.kode)}</a>` }
    ]
});
</script>
@endpush
