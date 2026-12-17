@extends('layouts.clarvo')

@section('title', 'Surat Paksa')
@section('breadcrumb', 'Penagihan / Surat Paksa')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Paksa Penagihan Pajak</h1>
        <p class="page-sub">Server-side DataTable (`surat_paksa`) penagihan lanjutan.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('paksa-modal')">+ Terbitkan Surat Paksa</button>
</div>

<div class="card">
    <div id="dt-paksa"></div>
</div>

<div id="paksa-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Surat Paksa</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('paksa-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.paksa.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>SKPD Tunggakan</label>
                <select name="no_sk" class="input" required>
                    @foreach($unpaidSkpd as $sk)<option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>No. Surat Teguran</label><input name="no_surat_tegur" class="input" required value="{{ $tegurans->first()?->no_teguran ?? '-' }}"></div>
            <div class="field"><label>Tanggal Surat Paksa</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Nama Penerima</label><input name="penerima" class="input" required></div>
            <div class="field col-span-2"><label>Alamat Penerima</label><input name="alamat_penerima" class="input" required></div>
            <div class="field"><label>Biaya Harian (Rp)</label><input name="biaya_harian" type="number" class="input" value="50000"></div>
            <div class="field"><label>Biaya Perjalanan (Rp)</label><input name="biaya_perjalanan" type="number" class="input" value="100000"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('paksa-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-paksa', {
    url: @json(route('datatable.query', 'surat-paksa')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. Surat Paksa / SKPD / Penerima…',
    columns: [
        { label: 'No. Surat Paksa', sort: 'nomor', render: r => `<strong>${ClarvoDataTable.esc(r.nomor)}</strong>` },
        { label: 'Ref. SKPD', field: 'no_sk' },
        { label: 'Ref. Teguran', field: 'no_surat_tegur' },
        { label: 'Penerima', render: r => `${ClarvoDataTable.esc(r.penerima)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.alamat_penerima)}</div>` },
        { label: 'Tanggal', sort: 'tanggal', field: 'tanggal' },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus Surat Paksa ini?') }
    ]
});
</script>
@endpush
