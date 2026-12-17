@extends('layouts.clarvo')

@section('title', 'Data Register WP')
@section('breadcrumb', 'Pendaftaran / Data Register')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendaftaran Calon Wajib Pajak</h1>
        <p class="page-sub">Verifikasi permohonan pendaftaran WP baru dan terbitkan NPWPD secara otomatis.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pendaftaran.register.create') }}" class="btn btn-primary">+ Register Baru</a>
    </div>
</div>

<div class="card">
    <div id="dt-register"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-register', {
    url: @json(route('datatable.query', 'register')),
    defaultSort: { col: 'tgl_daftar', dir: 'desc' },
    initialQuery: @json($search),
    filters: { status: @json($status) },
    searchPlaceholder: 'Cari No. Daftar / Usaha / Pemilik…',
    filterPills: {
        key: 'status',
        items: [
            { value: '', label: 'Semua' },
            { value: 'PENDING', label: 'Pending' },
            { value: 'APPROVED', label: 'Disetujui' }
        ]
    },
    columns: [
        { label: 'No. Daftar', sort: 'no_daftar', render: r => `<strong>${ClarvoDataTable.esc(r.no_daftar)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tgl_daftar)}</div>` },
        { label: 'Nama Usaha', sort: 'nama_perusahaan', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.alamat_perusahaan)}</div>` },
        { label: 'Pemilik', render: r => `${ClarvoDataTable.esc(r.nama_pemilik)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.telp_pemilik)}</div>` },
        { label: 'Perkiraan Omset', sort: 'perkiraan_omset', field: 'omset_fmt' },
        { label: 'Status', render: r => `<span class="badge ${r.status_laporan === 'APPROVED' ? 'badge-good' : 'badge-warn'}">${ClarvoDataTable.esc(r.status_laporan)}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => (r.status_laporan !== 'APPROVED' ? ClarvoDataTable.postBtn(r.approve_url, 'Setujui & NPWPD') + ' ' : '') + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus register ini?') }
    ]
});
</script>
@endpush
