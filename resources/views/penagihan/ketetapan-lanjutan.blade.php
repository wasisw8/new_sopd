@extends('layouts.clarvo')

@section('title', strtoupper($jenis))
@section('breadcrumb', 'Penagihan / ' . strtoupper($jenis))

@section('content')
@php
    $titles = [
        'skpdkb' => 'SKPD Kurang Bayar (SKPDKB)',
        'skpdkbt' => 'SKPD Kurang Bayar Tambahan (SKPDKBT)',
        'skpdlb' => 'SKPD Lebih Bayar (SKPDLB)',
        'skpdn' => 'SKPD Nihil (SKPDN)',
    ];
@endphp

<div class="page-head">
    <div>
        <h1>{{ $titles[$jenis] }}</h1>
        <p class="page-sub">Server-side DataTable (`{{ $jenis }}`) untuk penetapan hasil pemeriksaan pajak daerah.</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            @foreach($titles as $k => $lbl)
                <a href="{{ route('penagihan.ketetapan.index', $k) }}" class="seg-pill {{ $jenis === $k ? 'is-active' : '' }}">{{ strtoupper($k) }}</a>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('kb-modal')">+ Terbitkan {{ strtoupper($jenis) }}</button>
    </div>
</div>

<div class="card">
    <div id="dt-ketetapan"></div>
</div>

<div id="kb-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan {{ strtoupper($jenis) }}</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('kb-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.ketetapan.store', $jenis) }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Wajib Pajak (NPWPD)</label>
                <select name="npwpd" class="input" required>
                    @foreach($companies as $c)<option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal Terbit</label><input name="tgl" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Jatuh Tempo</label><input name="tgl_tempo" type="date" class="input" required value="{{ date('Y-m-d', strtotime('+30 days')) }}"></div>
            <div class="field"><label>Pajak Seharusnya / Terutang (Rp)</label><input name="dasar_pengenaan" type="number" class="input" required value="0"></div>
            <div class="field"><label>Setoran Telah Dibayar (Rp)</label><input name="setoran" type="number" class="input" value="0"></div>
            <div class="field"><label>Kenaikan / Sanksi (Rp)</label><input name="kenaikan" type="number" class="input" value="0"></div>
            <div class="field"><label>Denda / Bunga (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('kb-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan {{ strtoupper($jenis) }}</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-ketetapan', {
    url: @json(route('datatable.query', $jenis)),
    defaultSort: { col: 'id', dir: 'desc' },
    searchPlaceholder: 'Cari Nomor Dokumen / NPWPD…',
    columns: [
        { label: 'Nomor Dokumen', sort: 'no_doc', render: r => `<strong>${ClarvoDataTable.esc(r.no_doc)}</strong>` },
        { label: 'NPWPD', field: 'npwpd' },
        { label: 'Tanggal', sort: 'tgl_doc', field: 'tgl_doc' },
        { label: 'Dasar / Pajak', align: 'right', field: 'dp_fmt' },
        { label: 'Setoran', align: 'right', field: 'set_fmt' },
        { label: 'Nilai Ketetapan', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.ket_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus dokumen ini?') }
    ]
});
</script>
@endpush
