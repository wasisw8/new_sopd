@extends('layouts.clarvo')

@section('title', 'Buat Nota Hitung')
@section('breadcrumb', 'Penetapan / Buat Nota Hitung')

@section('content')
<div class="page-head">
    <div>
        <h1>Buat Nota Hitung Pajak (NHP)</h1>
        <p class="page-sub">Pilih SPTPD yang belum ditetapkan dan lengkapi rincian perhitungan pajak.</p>
    </div>
    <a href="{{ route('penetapan.nota.index') }}" class="btn">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('penetapan.nota.store') }}" class="form-grid">
        @csrf
        <div class="field col-span-2">
            <label>Pilih Nomor SPTPD (Belum Ditetapkan)</label>
            <select id="nhp_sptpd" name="sptpd" class="input" required onchange="fillFromSptpd(this)">
                <option value="">-- Pilih SPTPD --</option>
                @foreach($sptpds as $sp)
                    @php $ch = $sp->children->first(); @endphp
                    <option value="{{ $sp->no_sptpd }}"
                        data-wp="{{ $sp->perusahaan?->nama_perusahaan ?? $sp->npwpd }}"
                        data-dp="{{ $ch?->dp ?? 0 }}"
                        data-tarif="{{ $ch?->tarif ?? 10 }}"
                        data-jml="{{ $sp->jumlah }}"
                        {{ ($selected['no_sptpd'] ?? old('sptpd')) === $sp->no_sptpd ? 'selected' : '' }}>
                        {{ $sp->no_sptpd }} — {{ $sp->perusahaan?->nama_perusahaan ?? $sp->npwpd }} ({{ \App\Support\FormatHelper::rupiah($sp->jumlah) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field"><label>Tanggal Nota Hitung</label><input name="tgl" type="date" class="input" required value="{{ old('tgl', date('Y-m-d')) }}"></div>
        <div class="field"><label>Tanggal Jatuh Tempo</label><input name="tgl_tempo" type="date" class="input" required value="{{ old('tgl_tempo', date('Y-m-d', strtotime('+30 days'))) }}"></div>

        <div class="field"><label>Dasar Pengenaan / Omset (Rp)</label><input id="nhp_dp" name="dp" type="number" class="input" required value="{{ old('dp', $selected['dp'] ?? 0) }}" oninput="calcNhp()"></div>
        <div class="field"><label>Tarif (%)</label><input id="nhp_tarif" name="tarif" type="number" step="0.1" class="input" required value="{{ old('tarif', $selected['tarif'] ?? 10) }}" oninput="calcNhp()"></div>

        <div class="field"><label>Denda (Rp)</label><input id="nhp_denda" name="denda" type="number" class="input" value="{{ old('denda', 0) }}" oninput="calcNhp()"></div>
        <div class="field"><label>Kenaikan (Rp)</label><input id="nhp_kenaikan" name="kenaikan" type="number" class="input" value="{{ old('kenaikan', 0) }}" oninput="calcNhp()"></div>
        <div class="field"><label>Bunga (Rp)</label><input id="nhp_bunga" name="bunga" type="number" class="input" value="{{ old('bunga', 0) }}" oninput="calcNhp()"></div>
        <div class="field"><label>Kompensasi / Pengurang (Rp)</label><input id="nhp_komp" name="kompensasi" type="number" class="input" value="{{ old('kompensasi', 0) }}" oninput="calcNhp()"></div>

        <div class="field col-span-2">
            <label>Estimasi Total Ketetapan (Rp)</label>
            <input id="nhp_total" type="text" class="input" readonly value="{{ \App\Support\FormatHelper::rupiah($selected['jumlah'] ?? 0) }}" style="font-size:18px; font-weight:800; color:var(--accent);">
        </div>
        <div class="field col-span-2"><label>Keterangan Nota Hitung</label><textarea name="ket_nhp" class="input" rows="2">{{ old('ket_nhp') }}</textarea></div>

        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <a href="{{ route('penetapan.nota.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Nota Hitung</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function fillFromSptpd(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('nhp_dp').value = opt.dataset.dp || 0;
    document.getElementById('nhp_tarif').value = opt.dataset.tarif || 10;
    calcNhp();
}
function calcNhp() {
    const dp = parseFloat(document.getElementById('nhp_dp').value || 0);
    const tarif = parseFloat(document.getElementById('nhp_tarif').value || 0);
    const denda = parseFloat(document.getElementById('nhp_denda').value || 0);
    const kenaikan = parseFloat(document.getElementById('nhp_kenaikan').value || 0);
    const bunga = parseFloat(document.getElementById('nhp_bunga').value || 0);
    const komp = parseFloat(document.getElementById('nhp_komp').value || 0);
    const total = Math.max(0, Math.round((dp * tarif / 100) + denda + kenaikan + bunga - komp));
    document.getElementById('nhp_total').value = 'Rp ' + total.toLocaleString('id-ID');
}
</script>
@endpush
