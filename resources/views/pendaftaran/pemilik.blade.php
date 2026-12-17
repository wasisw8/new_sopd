@extends('layouts.clarvo')

@section('title', 'Identitas Pemilik')
@section('breadcrumb', 'Pendaftaran / Identitas Pemilik')

@section('content')
<div class="page-head">
    <div>
        <h1>Identitas Pemilik Usaha</h1>
        <p class="page-sub">Master data pemilik / penanggung jawab Wajib Pajak (`identitas_pemilik`).</p>
    </div>
    <div class="head-actions">
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari NPWPD / Nama / NIK…" style="width:230px;">
            <button type="submit" class="btn">Cari</button>
        </form>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('pemilik-create-modal')">+ Tambah Pemilik</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>NPWPD Pemilik</th>
                    <th>Nama Pemilik</th>
                    <th>Identitas (NIK)</th>
                    <th>Alamat</th>
                    <th>HP</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->npwpd_pemilik }}</strong></td>
                        <td>{{ $row->nama_pemilik }}</td>
                        <td>{{ $row->jns_identitas }} · {{ $row->no_identitas }}</td>
                        <td>{{ $row->alamat_pemilik }}</td>
                        <td>{{ $row->hp ?? '-' }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <button type="button" class="btn btn-sm" onclick='openPemilikEdit(@json($row))'>Edit</button>
                            <form method="POST" action="{{ route('pendaftaran.pemilik.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus pemilik ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data pemilik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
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
function openPemilikEdit(r) {
    document.getElementById('pemilik-edit-form').action = @json(url('pendaftaran/pemilik')) + '/' + r.id;
    document.getElementById('pe_nik').value = r.no_identitas ?? '';
    document.getElementById('pe_nama').value = r.nama_pemilik ?? '';
    document.getElementById('pe_alamat').value = r.alamat_pemilik ?? '';
    document.getElementById('pe_hp').value = r.hp ?? '';
    document.getElementById('pe_email').value = r.email ?? '';
    ClarvoUI.openModal('pemilik-edit-modal');
}
</script>
@endpush
