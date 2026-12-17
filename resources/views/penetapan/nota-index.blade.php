@extends('layouts.clarvo')

@section('title', 'Nota Hitung Pajak')
@section('breadcrumb', 'Penetapan / Nota Hitung (NHP)')

@section('content')
<div class="page-head">
    <div>
        <h1>Nota Hitung Pajak (NHP)</h1>
        <p class="page-sub">Server-side DataTable (`nota_hitung`) — cepat meski puluhan ribu hingga jutaan baris.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('penetapan.nota.create') }}" class="btn btn-primary">+ Buat Nota Hitung</a>
    </div>
</div>

<div class="card">
    <div id="dt-nota"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-nota', {
    url: @json(route('datatable.query', 'nota-hitung')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari No. Nota / SPTPD / NPWPD / Nama…',
    filterPills: {
        key: 'status',
        items: [
            { value: '', label: 'Semua' },
            { value: '0', label: 'Menunggu SKPD' },
            { value: '1', label: 'Sudah SKPD' }
        ]
    },
    columns: [
        { label: 'No. Nota Hitung', sort: 'no_nota', render: r => `<strong>${ClarvoDataTable.esc(r.no_nota)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tgl)}</div>` },
        { label: 'No. SPTPD', field: 'sptpd' },
        { label: 'Wajib Pajak', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Jenis', render: r => `<span class="badge badge-info">${ClarvoDataTable.esc(r.nama_sptpd)}</span>` },
        { label: 'Total Ketetapan', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', sort: 'status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Sudah SKPD' : 'Menunggu SKPD'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => (r.status === 0 ? `<a href="${ClarvoDataTable.esc(r.skpd_url)}" class="btn btn-sm btn-good">Terbitkan SKPD →</a> ` : '') + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus Nota Hitung ini?') }
    ]
});
</script>
@endpush
