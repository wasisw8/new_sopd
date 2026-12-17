@extends('layouts.clarvo')

@section('title', 'Terbitkan SKPD')
@section('breadcrumb', 'Penetapan / Terbitkan SKPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Terbitkan SKPD Baru</h1>
        <p class="page-sub">Konversi Nota Hitung Pajak (NHP) menjadi ketetapan resmi SKPD beserta kode ID Billing.</p>
    </div>
    <a href="{{ route('penetapan.skpd.index') }}" class="btn">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('penetapan.skpd.store') }}" class="form-grid">
        @csrf
        <div class="field col-span-2">
            <label>Pilih Nota Hitung Pajak (NHP)</label>
            <select name="nota_hitung" class="input" required>
                <option value="">-- Pilih Nota Hitung --</option>
                @foreach($notas as $n)
                    <option value="{{ $n->no_nota }}" {{ ($selectedNota?->no_nota ?? old('nota_hitung')) === $n->no_nota ? 'selected' : '' }}>
                        {{ $n->no_nota }} — {{ $n->nama_perusahaan }} ({{ \App\Support\FormatHelper::rupiah($n->jumlah) }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="field"><label>Tanggal SKPD</label><input name="tgl" type="date" class="input" required value="{{ old('tgl', date('Y-m-d')) }}"></div>
        <div class="field"><label>Tanggal Jatuh Tempo</label><input name="tgl_jth_tempo" type="date" class="input" required value="{{ old('tgl_jth_tempo', $selectedNota?->tgl_tempo ?? date('Y-m-d', strtotime('+30 days'))) }}"></div>
        <div class="field col-span-2"><label>Pejabat Penandatangan</label>
            <select name="id_ttd" class="input">
                @foreach($ttds as $t)
                    <option value="{{ $t->id }}">{{ $t->nama_ttd }} — {{ $t->jabatan_ttd }}</option>
                @endforeach
            </select>
        </div>
        <div class="field col-span-2"><label>Catatan SKPD</label><textarea name="ket_skpd" class="input" rows="2">{{ old('ket_skpd') }}</textarea></div>

        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <a href="{{ route('penetapan.skpd.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Terbitkan SKPD &amp; ID Billing</button>
        </div>
    </form>
</div>
@endsection
