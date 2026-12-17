@extends('layouts.clarvo')

@section('title', 'Identitas Pemilik')
@section('breadcrumb', 'Pendaftaran / Identitas Pemilik')

@section('content')
<div class="page-head">
    <div>
        <h1>Identitas Pemilik Usaha</h1>
        <p class="page-sub">Server-side DataTable (`identitas_pemilik`) untuk pengelolaan data pemilik usaha.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('pemilik-create-modal')">+ Tambah Pemilik</button>
    </div>
</div>

<div class="card">
    <div id="dt-pemilik"></div>
</div>

<div id="pemilik-create-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Tambah Pemilik</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('pemilik-create-modal')">✕</button></div>
        <form method="POST" action="{{ route('pendaftaran.pemilik.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>Jenis Identitas</label><select name="jns_identitas" class="input"><option value="KTP">KTP</option><option value="SIM">SIM</option><option value="PASPOR">PASPOR</option></select></div>
            <div class="field"><label>No. Identitas (NIK)</label><input name="no_identitas" class="input" required></div>
            <div class="field col-span-2"><label>Nama Pemilik</label><input name="nama_pemilik" class="input" required></div>
            <div class="field col-span-2"><label>Alamat Lengkap</label><input name="alamat_pemilik" class="input" required></div>
            <div class="field"><label>Kecamatan</label><select name="kecamatan" class="input" required>@foreach($kecamatan as $k)<option value="{{ $k->kode_kecamatan }}">{{ $k->nama_kecamatan }}</option>@endforeach</select></div>
            <div class="field"><label>Kelurahan / Desa</label><select name="desa_kel2" class="input" required>@foreach($kelurahan as $kel)<option value="{{ $kel->kode_kelurahan }}">{{ $kel->nama_kelurahan }}</option>@endforeach</select></div>
            <div class="field"><label>No. HP</label><input name="hp" class="input"></div>
            <div class="field"><label>Email</label><input name="email" type="email" class="input"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('pemilik-create-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="pemilik-edit-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Edit Pemilik</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('pemilik-edit-modal')">✕</button></div>
        <form id="pemilik-edit-form" method="POST" class="form-grid">
            @csrf @method('PUT')
            <div class="field"><label>No. Identitas</label><input id="pe_nik" name="no_identitas" class="input" required></div>
            <div class="field"><label>Nama Pemilik</label><input id="pe_nama" name="nama_pemilik" class="input" required></div>
            <div class="field col-span-2"><label>Alamat</label><input id="pe_alamat" name="alamat_pemilik" class="input" required></div>
            <div class="field"><label>No. HP</label><input id="pe_hp" name="hp" class="input"></div>
            <div class="field"><label>Email</label><input id="pe_email" name="email" type="email" class="input"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('pemilik-edit-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const pemilikMap = {};
function openPemilikEditById(id) {
    const r = pemilikMap[id];
    if (!r) return;
    document.getElementById('pemilik-edit-form').action = @json(url('pendaftaran/pemilik')) + '/' + r.id;
    document.getElementById('pe_nik').value = r.no_identitas === '-' ? '' : (r.no_identitas ?? '');
    document.getElementById('pe_nama').value = r.nama_pemilik ?? '';
    document.getElementById('pe_alamat').value = r.alamat_pemilik ?? '';
    document.getElementById('pe_hp').value = r.hp === '-' ? '' : (r.hp ?? '');
    document.getElementById('pe_email').value = r.email ?? '';
    ClarvoUI.openModal('pemilik-edit-modal');
}

ClarvoDataTable.mount('#dt-pemilik', {
    url: @json(route('datatable.query', 'pemilik')),
    defaultSort: { col: 'id', dir: 'desc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari NPWPD Pemilik / Nama / NIK…',
    columns: [
        { label: 'NPWPD Pemilik', sort: 'npwpd_pemilik', render: r => { pemilikMap[r.id] = r; return `<strong>${ClarvoDataTable.esc(r.npwpd_pemilik)}</strong>`; } },
        { label: 'Nama Pemilik', sort: 'nama_pemilik', field: 'nama_pemilik' },
        { label: 'Identitas (NIK)', render: r => `${ClarvoDataTable.esc(r.jns_identitas)} · ${ClarvoDataTable.esc(r.no_identitas)}` },
        { label: 'Alamat', field: 'alamat_pemilik' },
        { label: 'HP', field: 'hp' },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<button type="button" class="btn btn-sm" onclick="openPemilikEditById(${r.id})">Edit</button> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus pemilik ini?') }
    ]
});
</script>
@endpush
