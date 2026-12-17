@extends('layouts.clarvo')

@section('title', 'SSRD')
@section('breadcrumb', 'Retribusi / SSRD')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Setoran Retribusi Daerah (SSRD)</h1>
        <p class="page-sub">Server-side DataTable (`ssrd`) penerimaan retribusi daerah.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('ssrd-modal')">+ Catat Pembayaran SSRD</button>
</div>

<div class="card">
    <div id="dt-ssrd"></div>
</div>

<div id="ssrd-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Catat Pembayaran SSRD</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('ssrd-modal')">✕</button></div>
        <form method="POST" action="{{ route('retribusi.ssrd.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SKRD Belum Bayar</label>
                <select name="nomor" class="input" required onchange="const o=this.options[this.selectedIndex]; if(o.dataset.jml){document.getElementById('ssrd_ket').value=o.dataset.jml; document.getElementById('ssrd_set').value=o.dataset.jml;}">
                    <option value="">-- Pilih SKRD --</option>
                    @foreach($unpaidSkrd as $sk)
                        <option value="{{ $sk->no_skrd }}" data-jml="{{ (int)$sk->jumlah }}">{{ $sk->no_skrd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal Setor</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Kanal</label><select name="pembayaran" class="input"><option value="1">1 — Loket</option><option value="2">2 — Bank</option></select></div>
            <div class="field"><label>Ketetapan (Rp)</label><input id="ssrd_ket" name="ketetapan" type="number" class="input" required value="0"></div>
            <div class="field"><label>Denda (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            <div class="field col-span-2"><label>Total Setoran (Rp)</label><input id="ssrd_set" name="setoran" type="number" class="input" required value="0"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('ssrd-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan &amp; Lunas</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-ssrd', {
    url: @json(route('datatable.query', 'ssrd')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. SSRD / SKRD / NPWPD / Nama…',
    columns: [
        { label: 'No. SSRD', sort: 'no_ssrd', render: r => `<strong>${ClarvoDataTable.esc(r.no_ssrd)}</strong><div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.tanggal)}</div>` },
        { label: 'No. SKRD', field: 'nomor' },
        { label: 'Wajib Retribusi', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd)}</div>` },
        { label: 'Kanal', render: r => `<span class="badge badge-info">${ClarvoDataTable.esc(r.channel_label)}</span>` },
        { label: 'Total Setoran', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.total_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Batalkan SSRD ini?', null, 'Batal') }
    ]
});
</script>
@endpush
