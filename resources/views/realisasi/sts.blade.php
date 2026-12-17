@extends('layouts.clarvo')

@section('title', 'STS / Bend-17')
@section('breadcrumb', 'Realisasi / STS & Bend-17')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Tanda Setoran (STS / Bend-17)</h1>
        <p class="page-sub">Server-side DataTable (`hsts`, `dsts`) penyetoran SSPD ke Rekening Kas Umum Daerah.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('sts-modal')">+ Buat STS / Bend-17</button>
</div>

<div class="card">
    <div id="dt-sts"></div>
</div>

<div id="sts-modal" class="modal-backdrop"><div class="modal-box" style="max-width:640px;"><div class="modal-head"><h2>Buat STS / Bend-17 Baru</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('sts-modal')">✕</button></div>
    <form method="POST" action="{{ route('realisasi.sts.store') }}" class="form-grid">@csrf
        <div class="field"><label>Tanggal STS</label><input name="tglsts" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
        <div class="field"><label>Bank Tujuan</label><input name="bank" class="input" required value="BPD KALBAR"></div>
        <div class="field col-span-2"><label>No. Rekening Kas Daerah</label><input name="norek" class="input" required value="1001.002345.01"></div>
        <div class="field col-span-2"><label>Pilih SSPD yang Disetorkan (opsional)</label>
            <div style="max-height:170px; overflow-y:auto; border:1px solid var(--line); border-radius:12px; padding:8px; display:flex; flex-direction:column; gap:5px;">
                @foreach($recentSspd as $sp)
                    <label style="display:flex; align-items:center; justify-content:space-between; font-size:12.5px;">
                        <span><input type="checkbox" name="sspd_ids[]" value="{{ $sp->id }}"> <strong>{{ $sp->no_sspd }}</strong> — {{ $sp->nama_perusahaan }}</span>
                        <span>{{ \App\Support\FormatHelper::rupiah($sp->total_setoran) }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="field"><label>Atau Nominal Manual</label><input name="jumlah" type="number" class="input" value="0"></div>
        <div class="field"><label>Uraian</label><input name="uraian" class="input" value="Penyetoran Pendapatan Daerah"></div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <button type="button" class="btn" onclick="ClarvoUI.closeModal('sts-modal')">Batal</button>
            <button type="submit" class="btn btn-primary">Terbitkan STS</button>
        </div>
    </form>
</div></div>
@endsection

@push('scripts')
<script>
ClarvoDataTable.mount('#dt-sts', {
    url: @json(route('datatable.query', 'sts')),
    defaultSort: { col: 'tglsts', dir: 'desc' },
    searchPlaceholder: 'Cari No. STS / Bank / No. Rekening…',
    columns: [
        { label: 'No. STS', sort: 'nosts', render: r => `<strong>${ClarvoDataTable.esc(r.nosts)}</strong>` },
        { label: 'Tanggal', sort: 'tglsts', field: 'tglsts' },
        { label: 'Bank / Rek. Kasda', render: r => `${ClarvoDataTable.esc(r.bank)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.norek)}</div>` },
        { label: 'Total Setor', sort: 'jumlah', align: 'right', render: r => `<strong>${ClarvoDataTable.esc(r.jumlah_fmt)}</strong>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<a href="${ClarvoDataTable.esc(r.print_url)}" target="_blank" class="btn btn-sm">Cetak Bend-17</a> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus STS ini?', { nosts: r.nosts }) }
    ]
});
</script>
@endpush
