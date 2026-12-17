@extends('layouts.clarvo')

@section('title', 'Pembayaran SSPD')
@section('breadcrumb', 'Pembayaran / Daftar SSPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Setoran Pajak Daerah (SSPD)</h1>
        <p class="page-sub">Server-side DataTable (`sspd`) — siap menampung jutaan transaksi setoran Loket &amp; Bank H2H.</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('pembayaran.sspd.create') }}" class="btn btn-primary">+ Catat Pembayaran</a>
    </div>
</div>

<div class="card">
    <div id="dt-sspd"></div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-sspd', {
    url: @json(route('datatable.query', 'sspd')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    filters: { channel: @json($channel) },
    searchPlaceholder: 'Cari No. SSPD / SKPD / Billing / WP…',
    filterPills: {
        key: 'channel',
        items: [
            { value: '', label: 'Semua Kanal' },
            { value: '1', label: 'Loket / BKP' },
            { value: '2', label: 'Bank H2H' }
        ]
    },
    columns: [
        { label: 'No. SSPD', sort: 'no_sspd', render: r => `<strong>${ClarvoDataTable.esc(r.no_sspd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tanggal)}</div>` },
        { label: 'No. Ketetapan / Billing', render: r => `${ClarvoDataTable.esc(r.nomor)}<div style="font-size:11px; color:var(--muted);">Billing: ${ClarvoDataTable.esc(r.id_billing)}</div>` },
        { label: 'Wajib Pajak', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Kanal', render: r => `<span class="badge ${r.is_bank ? 'badge-good' : 'badge-info'}">${ClarvoDataTable.esc(r.channel_label)}</span>` },
        { label: 'Pokok', align: 'right', field: 'ketetapan_fmt' },
        { label: 'Denda', align: 'right', field: 'denda_fmt' },
        { label: 'Total Setoran', sort: 'total_setoran', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.total_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Batalkan SSPD ini? Status SKPD/SPTPD akan kembali Belum Bayar.', null, 'Batal') }
    ]
});
</script>
@endpush
