@extends('layouts.clarvo')

@section('title', 'Surat Teguran')
@section('breadcrumb', 'Penagihan / Surat Teguran')

@section('content')
@php
    $labels = [0 => 'Pemberitahuan', 1 => 'Teguran I', 2 => 'Teguran II', 3 => 'Teguran III'];
@endphp

<div class="page-head">
    <div>
        <h1>Penagihan — {{ $labels[$level] }}</h1>
        <p class="page-sub">Server-side DataTable untuk surat pemberitahuan dan teguran I–III.</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            @foreach($labels as $lv => $lbl)
                <a href="{{ route('penagihan.teguran.index', ['level' => $lv]) }}" class="seg-pill {{ $level === $lv ? 'is-active' : '' }}">{{ $lbl }}</a>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('teg-modal')">+ Terbitkan {{ $labels[$level] }}</button>
    </div>
</div>

<div class="card">
    <div id="dt-teguran"></div>
</div>

<div id="teg-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan {{ $labels[$level] }}</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('teg-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.teguran.store', $level) }}" class="form-grid">
            @csrf
            @if($level === 0)
                <div class="field col-span-2"><label>Wajib Pajak (NPWPD)</label>
                    <select name="npwpd" class="input" required>
                        @foreach($companies as $c)<option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Jenis Pajak</label><input name="jenis_pajak" class="input" value="Pajak Daerah"></div>
            @else
                <div class="field col-span-2"><label>Pilih SKPD Tunggakan</label>
                    <select name="no_skpd" class="input" required>
                        @foreach($unpaidSkpd as $sk)<option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Denda Tambahan (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            @endif
            <div class="field"><label>Tanggal Surat</label><input name="tgl_surat" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field col-span-2"><label>Kewajiban / Instruksi</label><textarea name="kewajiban" class="input" rows="2">Harap segera melunasi kewajiban pajak daerah dalam 7 hari kerja.</textarea></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('teg-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan Surat</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-teguran', {
    url: @json(route('datatable.query', 'teguran')),
    defaultSort: { col: 'id', dir: 'desc' },
    filters: { level: @json($level) },
    searchPlaceholder: 'Cari No. Surat / NPWPD / SKPD…',
    columns: [
        { label: 'No. Surat', sort: 'no_teguran', render: r => `<strong>${ClarvoDataTable.esc(r.no_teguran)}</strong>` },
        { label: 'Tanggal', sort: 'tgl_surat', field: 'tgl_surat' },
        { label: 'NPWPD', render: r => `${ClarvoDataTable.esc(r.npwpd)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.pemilik)}</div>` },
        { label: 'Ref. SKPD / Jenis', field: 'ref_col' },
        { label: 'Total Tunggakan', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.total_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus surat ini?') }
    ]
});
</script>
@endpush
