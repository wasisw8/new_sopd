@extends('layouts.clarvo')

@section('title', 'Tambah Register WP')
@section('breadcrumb', 'Pendaftaran / Register Baru')

@section('content')
<div class="page-head">
    <div>
        <h1>Formulir Register Wajib Pajak Baru</h1>
        <p class="page-sub">Catat permohonan pendaftaran usaha baru sebelum penerbitan NPWPD resmi.</p>
    </div>
    <a href="{{ route('pendaftaran.register.index') }}" class="btn">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('pendaftaran.register.store') }}" class="form-grid">
        @csrf
        <div class="field"><label>Nama Perusahaan / Usaha</label><input name="nama_perusahaan" class="input" required value="{{ old('nama_perusahaan') }}"></div>
        <div class="field"><label>Jenis Pajak Daerah</label>
            <select name="jenis_pajak" class="input" required>
                @foreach($masterSptpd as $ms)
                    <option value="{{ $ms->id }}">{{ $ms->kode_sptpd }} — {{ $ms->nama_sptpd }}</option>
                @endforeach
            </select>
        </div>
        <div class="field col-span-2"><label>Alamat Usaha</label><input name="alamat_perusahaan" class="input" required value="{{ old('alamat_perusahaan') }}"></div>
        <div class="field"><label>Kecamatan</label>
            <select name="kecamatan" id="reg_kec" class="input" required>
                @foreach($kecamatan as $k)
                    <option value="{{ $k->kode_kecamatan }}">{{ $k->kode_kecamatan }} — {{ $k->nama_kecamatan }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Kelurahan / Desa</label>
            <select name="kelurahan" id="reg_kel" class="input" required>
                @foreach($kelurahan as $kel)
                    <option value="{{ $kel->kode_kelurahan }}" data-kec="{{ $kel->kode_kecamatan }}">{{ $kel->kode_kelurahan }} — {{ $kel->nama_kelurahan }}</option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Nama Pemilik / Penanggung Jawab</label><input name="nama_pemilik" class="input" required value="{{ old('nama_pemilik') }}"></div>
        <div class="field"><label>No. Telepon / HP</label><input name="telp_pemilik" class="input" value="{{ old('telp_pemilik') }}"></div>
        <div class="field col-span-2"><label>Alamat Pemilik</label><input name="alamat_pemilik" class="input" required value="{{ old('alamat_pemilik') }}"></div>
        <div class="field"><label>Perkiraan Omset Bulanan (Rp)</label><input name="perkiraan_omset" type="number" class="input" value="{{ old('perkiraan_omset', 0) }}"></div>
        <div class="field"><label>Jenis Usaha</label>
            <select name="jenis_usaha" class="input">
                @foreach($jenisUsaha as $ju)
                    <option value="{{ $ju->id_usaha }}">{{ $ju->nm_usaha }}</option>
                @endforeach
            </select>
        </div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <a href="{{ route('pendaftaran.register.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Register</button>
        </div>
    </form>
</div>
@endsection
