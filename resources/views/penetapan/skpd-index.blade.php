@extends('layouts.clarvo')

@section('title', 'Daftar SKPD')
@section('breadcrumb', 'Penetapan / SKPD & Billing')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Ketetapan Pajak Daerah (SKPD)</h1>
        <p class="page-sub">Server-side DataTable (`skpd`) — pencarian cepat No. SKPD, ID Billing, dan status bayar.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('penetapan.skpd.create') }}" class="btn btn-primary">+ Terbitkan SKPD</a>
    </div>
</div>

<div class="card">
    <div id="dt-skpd"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-skpd', {
    url: @json(route('datatable.query', 'skpd')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    filters: { status: @json($status) },
    searchPlaceholder: 'Cari No. SKPD / ID Billing / NPWPD / WP…',
    filterPills: {
        key: 'status',
        items: [
            { value: '', label: 'Semua' },
            { value: '0', label: 'Belum Bayar' },
            { value: '1', label: 'Lunas' }
        ]
    },
    columns: [
        { label: 'No. SKPD', sort: 'no_skpd', render: r => `<strong>${ClarvoDataTable.esc(r.no_skpd)}</strong><div style="font-size:11px; color:var(--muted);">NHP: ${ClarvoDataTable.esc(r.nota_hitung)}</div>` },
        { label: 'ID Billing', render: r => `<code>${ClarvoDataTable.esc(r.id_billing)}</code>` },
        { label: 'Wajib Pajak', render: r => `${ClarvoDataTable.esc(r.nama)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Jatuh Tempo', sort: 'tgl_jth_tempo', field: 'tgl_jth_tempo' },
        { label: 'Ketetapan', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', sort: 'status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Lunas' : 'Belum Bayar'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => (r.status === 0 ? `<a href="${ClarvoDataTable.esc(r.pay_url)}" class="btn btn-sm btn-good">Bayar SSPD</a> ` : '') + `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus SKPD ini?') }
    ]
});
</script>
@endpush
