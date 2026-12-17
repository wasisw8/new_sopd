@extends('layouts.clarvo')

@section('title', 'Master Pasar & Tarif Retribusi')
@section('breadcrumb', 'Retribusi / Master Pasar & Tarif')

@section('content')
<div class="page-head">
    <div>
        <h1>Master Lokasi Pasar &amp; Tarif Retribusi</h1>
        <p class="page-sub">Pengaturan lokasi pasar (`lokasi_pasar`) dan kelas tarif retribusi (`tarif_retribusi`).</p>
    </div>
</div>

<div class="orow2">
    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Lokasi Pasar</h2>
            <button type="button" class="btn btn-sm btn-primary" onclick="ClarvoUI.openModal('lp-modal')">+ Lokasi</button>
        </div>
        <div class="table-wrap">
            <table class="ctable">
                <thead><tr><th>Kode</th><th>Nama Lokasi</th><th style="text-align:right;">Tarif</th></tr></thead>
                <tbody>
                    @foreach($lokasi as $l)
                        <tr><td><strong>{{ $l->kode }}</strong></td><td>{{ $l->nm_lokasi }}</td><td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($l->tarif) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h2 class="card-title">Tarif Luas Retribusi</h2>
            <button type="button" class="btn btn-sm btn-primary" onclick="ClarvoUI.openModal('tr-modal')">+ Tarif</button>
        </div>
        <div class="table-wrap">
            <table class="ctable">
                <thead><tr><th>ID</th><th>Kategori Luas</th><th>Range (m²)</th><th style="text-align:right;">Tarif</th></tr></thead>
                <tbody>
                    @foreach($tarif as $t)
                        <tr><td><strong>{{ $t->id_luas }}</strong></td><td>{{ $t->nm_luas }}</td><td>{{ $t->luas1 }}–{{ $t->luas2 }}</td><td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($t->tarif) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="lp-modal" class="modal-backdrop"><div class="modal-box"><div class="modal-head"><h2>Tambah Lokasi Pasar</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('lp-modal')">✕</button></div>
    <form method="POST" action="{{ route('retribusi.master.lokasi') }}" class="form-grid">@csrf
        <div class="field"><label>Kode</label><input name="kode" class="input" required></div>
        <div class="field"><label>Tarif (Rp)</label><input name="tarif" type="number" class="input" required></div>
        <div class="field col-span-2"><label>Nama Lokasi Pasar</label><input name="nm_lokasi" class="input" required></div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end;"><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</div></div>

<div id="tr-modal" class="modal-backdrop"><div class="modal-box"><div class="modal-head"><h2>Tambah Tarif Retribusi</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('tr-modal')">✕</button></div>
    <form method="POST" action="{{ route('retribusi.master.tarif') }}" class="form-grid">@csrf
        <div class="field"><label>ID Luas</label><input name="id_luas" class="input" required></div>
        <div class="field"><label>Nama Kategori</label><input name="nm_luas" class="input" required></div>
        <div class="field"><label>Luas Min (m²)</label><input name="luas1" type="number" class="input" required></div>
        <div class="field"><label>Luas Max (m²)</label><input name="luas2" type="number" class="input" required></div>
        <div class="field col-span-2"><label>Tarif (Rp)</label><input name="tarif" type="number" class="input" required></div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end;"><button type="submit" class="btn btn-primary">Simpan</button></div>
    </form>
</div></div>
@endsection
