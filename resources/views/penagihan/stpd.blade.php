@extends('layouts.clarvo')

@section('title', 'STPD')
@section('breadcrumb', 'Penagihan / STPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Tagihan Pajak Daerah (STPD)</h1>
        <p class="page-sub">Server-side DataTable (`stpd`) dengan perhitungan sanksi keterlambatan otomatis 2%/bulan.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('stpd-modal')">+ Terbitkan STPD</button>
    </div>
</div>

<div class="card">
    <div id="dt-stpd"></div>
</div>

<div id="stpd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan STPD</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('stpd-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.stpd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SKPD Tunggakan</label>
                <select name="no_skpd" class="input" required>
                    @foreach($unpaidSkpd as $sk)
                        <option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal STPD</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Jatuh Tempo STPD</label><input name="tanggal_tempo" type="date" class="input" required value="{{ date('Y-m-d', strtotime('+15 days')) }}"></div>
            <div class="field col-span-2"><label>Nominal Tagihan / Sanksi (kosongkan untuk hitung otomatis 2%/bln)</label><input name="jumlah" type="number" class="input" placeholder="Otomatis jika 0"></div>
            <div class="field col-span-2"><label>Keterangan</label><textarea name="ket" class="input" rows="2"></textarea></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('stpd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan STPD</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-stpd', {
    url: @json(route('datatable.query', 'stpd')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari No. STPD / SKPD / NPWPD / Nama…',
    columns: [
        { label: 'No. STPD', sort: 'no_stpd', render: r => `<strong>${ClarvoDataTable.esc(r.no_stpd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tanggal)}</div>` },
        { label: 'Ref. SKPD', field: 'no_skpd' },
        { label: 'Wajib Pajak', render: r => `${ClarvoDataTable.esc(r.nama)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Jatuh Tempo', field: 'tanggal_tempo' },
        { label: 'Tagihan / Sanksi', sort: 'jumlah', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Status', render: r => `<span class="badge ${r.status === 1 ? 'badge-good' : 'badge-warn'}">${r.status === 1 ? 'Lunas' : 'Aktif'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus STPD ini?') }
    ]
});
</script>
@endpush
