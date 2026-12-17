@extends('layouts.clarvo')

@section('title', 'Fiskal Reklame')
@section('breadcrumb', 'Penagihan / Fiskal Reklame')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Keterangan Fiskal Pajak Reklame</h1>
        <p class="page-sub">Server-side DataTable (`fiskal_reklame`) bukti lunas pajak reklame.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('fsk-modal')">+ Terbitkan Fiskal</button>
</div>

<div class="card">
    <div id="dt-fiskal"></div>
</div>

<div id="fsk-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Fiskal Reklame</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('fsk-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.fiskal.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SSPD Pajak Reklame (Lunas)</label>
                <select name="no_sspd" class="input" required>
                    @foreach($paidReklameSspd as $sp)
                        <option value="{{ $sp->no_sspd }}">{{ $sp->no_sspd }} — {{ $sp->nama_perusahaan }} ({{ \App\Support\FormatHelper::rupiah($sp->total_setoran) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field col-span-2"><label>Penandatangan</label><input name="ttd" class="input" value="Wellem Suherman, S.H."></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('fsk-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan Fiskal</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-fiskal', {
    url: @json(route('datatable.query', 'fiskal-reklame')),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari No. Fiskal / SSPD / SKPD / NPWPD…',
    columns: [
        { label: 'No. Fiskal', sort: 'no_fiskal', render: r => `<strong>${ClarvoDataTable.esc(r.no_fiskal)}</strong>` },
        { label: 'No. SSPD', field: 'no_sspd' },
        { label: 'No. SKPD', field: 'no_skpd' },
        { label: 'NPWPD', field: 'npwpd' },
        { label: 'Nominal Lunas', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus Fiskal ini?') }
    ]
});
</script>
@endpush
