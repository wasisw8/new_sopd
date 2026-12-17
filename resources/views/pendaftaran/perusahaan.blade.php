@extends('layouts.clarvo')

@section('title', 'Wajib Pajak (Usaha)')
@section('breadcrumb', 'Pendaftaran / Usaha & NPWPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Daftar Wajib Pajak Daerah (NPWPD)</h1>
        <p class="page-sub">Server-side DataTable (`identitas_perusahaan`) — cepat untuk puluhan ribu hingga jutaan wajib pajak.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('wp-create-modal')">+ Tambah WP</button>
    </div>
</div>

<div class="card">
    <div id="dt-perusahaan"></div>
</div>

<div id="wp-create-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Tambah Wajib Pajak</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('wp-create-modal')">✕</button></div>
        <form method="POST" action="{{ route('pendaftaran.perusahaan.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Nama Perusahaan / Usaha</label><input name="nama_perusahaan" class="input" required></div>
            <div class="field"><label>Pemilik</label>
                <select name="npwpd_pemilik" class="input" required>
                    @foreach($pemilikList as $p)
                        <option value="{{ $p->npwpd_pemilik }}">{{ $p->nama_pemilik }} ({{ $p->npwpd_pemilik }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Jenis Pajak</label>
                <select name="jenis_pajak" class="input" required>
                    @foreach($masterSptpd as $ms)
                        <option value="{{ $ms->id }}">{{ $ms->kode_sptpd }} — {{ $ms->nama_sptpd }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field col-span-2"><label>Alamat Usaha</label><input name="alamat_perusahaan" class="input" required></div>
            <div class="field"><label>Kecamatan</label><select name="kecamatan" class="input" required>@foreach($kecamatan as $k)<option value="{{ $k->kode_kecamatan }}">{{ $k->nama_kecamatan }}</option>@endforeach</select></div>
            <div class="field"><label>Kelurahan / Desa</label><select name="kelurahan" class="input" required>@foreach($kelurahan as $kel)<option value="{{ $kel->kode_kelurahan }}">{{ $kel->nama_kelurahan }}</option>@endforeach</select></div>
            <div class="field"><label>No. Telepon</label><input name="telp" class="input"></div>
            <div class="field"><label>No. Surat Izin</label><input name="no_surat" class="input"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('wp-create-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan NPWPD</button>
            </div>
        </form>
    </div>
</div>

<div id="wp-edit-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Edit Wajib Pajak</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('wp-edit-modal')">✕</button></div>
        <form id="wp-edit-form" method="POST" class="form-grid">
            @csrf @method('PUT')
            <div class="field col-span-2"><label>Nama Perusahaan</label><input id="we_nama" name="nama_perusahaan" class="input" required></div>
            <div class="field col-span-2"><label>Alamat</label><input id="we_alamat" name="alamat_perusahaan" class="input" required></div>
            <div class="field"><label>Telepon</label><input id="we_telp" name="telp" class="input"></div>
            <div class="field"><label>Status</label>
                <select id="we_status" name="status_aktip" class="input">
                    <option value="AKTIF">AKTIF</option>
                    <option value="NONAKTIF">NONAKTIF</option>
                </select>
            </div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('wp-edit-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const wpRowsMap = {};
function openWpEditById(id) {
    const r = wpRowsMap[id];
    if (!r) return;
    document.getElementById('wp-edit-form').action = @json(url('pendaftaran/perusahaan')) + '/' + r.id;
    document.getElementById('we_nama').value = r.nama_perusahaan ?? '';
    document.getElementById('we_alamat').value = r.alamat_perusahaan ?? '';
    document.getElementById('we_telp').value = r.telp === '-' ? '' : (r.telp ?? '');
    document.getElementById('we_status').value = r.status_aktip ?? 'AKTIF';
    ClarvoUI.openModal('wp-edit-modal');
}

ClarvoDataTable.mount('#dt-perusahaan', {
    url: @json(route('datatable.query', 'perusahaan')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari NPWPD / Nama Perusahaan / Pemilik…',
    filterPills: {
        key: 'status',
        items: [
            { value: '', label: 'Semua' },
            { value: 'AKTIF', label: 'Aktif' },
            { value: 'NONAKTIF', label: 'Nonaktif' }
        ]
    },
    columns: [
        { label: 'NPWPD', sort: 'npwpd_perusahaan', render: r => { wpRowsMap[r.id] = r; return `<strong>${ClarvoDataTable.esc(r.npwpd_perusahaan)}</strong>`; } },
        { label: 'Nama Usaha / Perusahaan', sort: 'nama_perusahaan', render: r => `${ClarvoDataTable.esc(r.nama_perusahaan)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.telp)}</div>` },
        { label: 'Pemilik', render: r => `${ClarvoDataTable.esc(r.nama_pemilik)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.npwpd_pemilik)}</div>` },
        { label: 'Alamat', render: r => ClarvoDataTable.esc(r.alamat_perusahaan) },
        { label: 'Status', render: r => `<span class="badge ${String(r.status_aktip).toUpperCase() === 'AKTIF' ? 'badge-good' : 'badge-muted'}">${ClarvoDataTable.esc(r.status_aktip)}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<button type="button" class="btn btn-sm" onclick="openWpEditById(${r.id})">Edit</button> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus WP ini?') }
    ]
});
</script>
@endpush
