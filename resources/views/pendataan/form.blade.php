@extends('layouts.clarvo')

@section('title', ($record ? 'Edit' : 'Input') . ' SPTPD ' . $kode)
@section('breadcrumb', 'Pendataan / ' . $meta['short'] . ' / Form')

@section('content')
@php
    $isEdit = (bool) $record;
    $compVal = $record ? ($record->{$meta['company_col']} ?? '') : '';
    $selectedNpwpd = trim((string) old('npwpd', $record->npwpd ?? ''));
    $rekVal = trim((string) (($record && $meta['rekening_col']) ? ($record->{$meta['rekening_col']} ?? '') : ($rekenings->first()?->kd_rek ?? $meta['default_rek'])));
@endphp

<div class="page-head">
    <div>
        <h1>{{ $isEdit ? 'Edit' : 'Input' }} SPTPD — {{ $meta['label'] }}</h1>
        <p class="page-sub">Perhitungan pajak otomatis berdasarkan omset/DPP dan tarif Perda Kab. Sanggau.</p>
    </div>
    <a href="{{ route('pendataan.sptpd.index', $kode) }}" class="btn">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ $isEdit ? route('pendataan.sptpd.update', [$kode, $record->id]) : route('pendataan.sptpd.store', $kode) }}" class="form-grid">
        @csrf
        @if($isEdit) @method('PUT') @endif

        <div class="field">
            <label>Pilih Wajib Pajak (NPWPD)</label>
            <div style="display:flex; flex-direction:column; gap:6px;">
                <input id="sptpd_wp_search" type="search" class="input" placeholder="Cari NPWPD atau nama WP (server-side)..." autocomplete="off" oninput="searchWpServerSide(this.value)">
                <select id="sptpd_npwpd" name="npwpd" class="input" required onchange="fillCompanyFromWp(this)">
                    <option value="">-- Pilih WP --</option>
                    @foreach($companies as $c)
                        @php $cNpwpd = trim((string) $c->npwpd_perusahaan); @endphp
                        <option value="{{ $cNpwpd }}"
                            data-nama="{{ $c->nama_perusahaan }}"
                            data-alamat="{{ $c->alamat_perusahaan }}"
                            {{ $selectedNpwpd === $cNpwpd ? 'selected' : '' }}>
                            {{ $cNpwpd }} — {{ $c->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="field">
            <label>Kode Rekening Pajak</label>
            <select id="sptpd_rek" name="kd_rek" class="input" onchange="applyTarifFromRek(this)">
                @forelse($rekenings as $r)
                    <option value="{{ trim((string) $r->kd_rek) }}" data-tarif="{{ $r->tarif_pajak }}" {{ trim((string) old('kd_rek', $rekVal)) === trim((string) $r->kd_rek) ? 'selected' : '' }}>
                        {{ $r->kd_rek }} — {{ $r->nm_rek }} ({{ $r->tarif_pajak }}%)
                    </option>
                @empty
                    <option value="{{ $meta['default_rek'] }}" data-tarif="{{ $meta['default_tarif'] }}">{{ $meta['default_rek'] }} ({{ $meta['default_tarif'] }}%)</option>
                @endforelse
            </select>
        </div>

        <div class="field"><label>Nama Usaha / Perusahaan</label><input id="sptpd_nama" name="nama_perusahaan" class="input" required value="{{ old('nama_perusahaan', $compVal) }}"></div>
        <div class="field"><label>Tanggal Diterima</label><input name="tgl_diterima" type="date" class="input" required value="{{ old('tgl_diterima', $record->tgl_diterima ?? date('Y-m-d')) }}"></div>
        <div class="field col-span-2"><label>Alamat Usaha</label><input id="sptpd_alamat" name="alamat" class="input" value="{{ old('alamat', $record->alamat ?? '') }}"></div>

        <div class="field"><label>Masa Pajak Awal</label><input name="masa_pajak1" type="date" class="input" required value="{{ old('masa_pajak1', $record->masa_pajak1 ?? date('Y-m-01')) }}"></div>
        <div class="field"><label>Masa Pajak Akhir</label><input name="masa_pajak2" type="date" class="input" required value="{{ old('masa_pajak2', $record->masa_pajak2 ?? date('Y-m-t')) }}"></div>

        {{-- Tax-Specific Extra Fields --}}
        @if($kode === 'HTL')
            <div class="field"><label>Kelas Kamar</label><input name="kls_kamar" class="input" value="{{ old('kls_kamar', $record->kls_kamar ?? 'Standar') }}"></div>
            <div class="field"><label>Jumlah Kamar</label><input name="jml_kamar" class="input" value="{{ old('jml_kamar', $record->jml_kamar ?? '') }}"></div>
        @elseif($kode === 'RES')
            <div class="field"><label>Jumlah Meja</label><input name="meja" type="number" class="input" value="{{ old('meja', $record->meja ?? 0) }}"></div>
            <div class="field"><label>Jumlah Kursi</label><input name="kursi" type="number" class="input" value="{{ old('kursi', $record->kursi ?? 0) }}"></div>
        @elseif($kode === 'REK')
            <div class="field col-span-2"><label>Judul / Tema Reklame</label><input name="judul" class="input" value="{{ old('judul', $record->judul ?? '') }}"></div>
            <div class="field"><label>Panjang (m)</label><input id="rek_p" name="panjang" type="number" step="0.1" class="input" value="{{ old('panjang', 4) }}" oninput="calcReklame()"></div>
            <div class="field"><label>Lebar (m)</label><input id="rek_l" name="lebar" type="number" step="0.1" class="input" value="{{ old('lebar', 2) }}" oninput="calcReklame()"></div>
            <div class="field"><label>Sisi / Unit</label><div style="display:flex; gap:8px;"><input id="rek_sisi" name="sisi" type="number" class="input" value="{{ old('sisi', $record->sisi ?? 1) }}" oninput="calcReklame()"><input id="rek_unit" name="unit" type="number" class="input" value="{{ old('unit', $record->unit ?? 1) }}" oninput="calcReklame()"></div></div>
            <div class="field"><label>Tarif Satuan / m² (Rp) &amp; NSL</label><div style="display:flex; gap:8px;"><input id="rek_tarif_satuan" name="tarif_satuan" type="number" class="input" value="{{ old('tarif_satuan', 150000) }}" oninput="calcReklame()"><input id="rek_nsl" name="nsl" type="number" step="0.1" class="input" value="{{ old('nsl', $record->nsl ?? 1.5) }}" oninput="calcReklame()"></div></div>
        @elseif($kode === 'LIS')
            <div class="field"><label>Pemakaian (kWh)</label><input id="lis_kwh" name="pemakaian" type="number" class="input" value="{{ old('pemakaian', $record->pemakaian ?? 0) }}" oninput="calcMulti('lis_kwh','lis_rate')"></div>
            <div class="field"><label>Tarif Dasar / kWh (Rp)</label><input id="lis_rate" name="tarif_kwh" type="number" class="input" value="{{ old('tarif_kwh', $record->tarif_kwh ?? 1444) }}" oninput="calcMulti('lis_kwh','lis_rate')"></div>
        @elseif($kode === 'GAL')
            <div class="field"><label>Volume (m³ / Ton)</label><input id="gal_vol" name="volume" type="number" step="0.1" class="input" value="{{ old('volume', 0) }}" oninput="calcMulti('gal_vol','gal_hp')"></div>
            <div class="field"><label>Harga Pasar / Satuan (Rp)</label><input id="gal_hp" name="harga_pasar" type="number" class="input" value="{{ old('harga_pasar', 0) }}" oninput="calcMulti('gal_vol','gal_hp')"></div>
        @elseif($kode === 'AIR')
            <div class="field"><label>Volume Pengambilan (m³)</label><input id="air_vol" name="volume" type="number" step="0.1" class="input" value="{{ old('volume', $record->volume ?? 0) }}" oninput="calcMulti('air_vol','air_hd')"></div>
            <div class="field"><label>Harga Dasar Air (Rp)</label><input id="air_hd" name="harga_dasar" type="number" class="input" value="{{ old('harga_dasar', $record->harga_dasar ?? 15000) }}" oninput="calcMulti('air_vol','air_hd')"></div>
        @elseif($kode === 'WLT')
            <div class="field"><label>Volume Panen (Kg)</label><input id="wlt_vol" name="vol" type="number" step="0.1" class="input" value="{{ old('vol', $record->vol ?? 0) }}" oninput="calcMulti('wlt_vol','wlt_hj')"></div>
            <div class="field"><label>Harga Jual / Kg (Rp)</label><input id="wlt_hj" name="harga_jual" type="number" class="input" value="{{ old('harga_jual', $record->harga_jual ?? 8500000) }}" oninput="calcMulti('wlt_vol','wlt_hj')"></div>
        @elseif($kode === 'PKR')
            <div class="field"><label>Tarif Mobil (Rp)</label><input name="hrg_mobil" type="number" class="input" value="{{ old('hrg_mobil', $record->hrg_mobil ?? 3000) }}"></div>
            <div class="field"><label>Tarif Motor (Rp)</label><input name="hrg_motor" type="number" class="input" value="{{ old('hrg_motor', $record->hrg_motor ?? 2000) }}"></div>
        @endif

        <div class="field">
            <label>Dasar Pengenaan / Omset (Rp)</label>
            <input id="sptpd_omset" name="omset" type="number" class="input" required value="{{ old('omset', $record->omset ?? 0) }}" oninput="recalcTax()">
        </div>
        <div class="field">
            <label>Tarif Pajak (%)</label>
            <input id="sptpd_tarif" name="tarif" type="number" step="0.1" class="input" required value="{{ old('tarif', $record->tarif ?? $meta['default_tarif']) }}" oninput="recalcTax()">
        </div>
        <div class="field col-span-2">
            <label>Jumlah Pajak Terutang (Rp)</label>
            <input id="sptpd_bayar" name="jml_bayar" type="number" class="input" required value="{{ old('jml_bayar', $record->jml_bayar ?? 0) }}" style="font-size:18px; font-weight:800; color:var(--accent);">
        </div>

        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <a href="{{ route('pendataan.sptpd.index', $kode) }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Perbarui SPTPD' : 'Simpan SPTPD' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
let wpLookupTimer = null;
let wpLookupCtrl = null;
function searchWpServerSide(q) {
    clearTimeout(wpLookupTimer);
    const term = (q || '').trim();
    if (term.length < 2) return;
    wpLookupTimer = setTimeout(async () => {
        if (wpLookupCtrl) wpLookupCtrl.abort();
        wpLookupCtrl = new AbortController();
        try {
            const res = await fetch(`{{ route('datatable.lookup', 'wp') }}?q=${encodeURIComponent(term)}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                signal: wpLookupCtrl.signal,
            });
            if (!res.ok) return;
            const json = await res.json();
            const sel = document.getElementById('sptpd_npwpd');
            const currentVal = sel.value;
            const currentOpt = sel.options[sel.selectedIndex];
            const items = json.items || [];
            sel.innerHTML = '<option value="">-- Pilih WP (' + items.length + ' hasil) --</option>';
            let matchedCurrent = false;
            items.forEach(it => {
                const opt = document.createElement('option');
                opt.value = (it.value || '').trim();
                opt.textContent = it.label || it.value;
                opt.dataset.nama = it.meta?.nama || '';
                opt.dataset.alamat = it.meta?.alamat || '';
                if (opt.value === currentVal) {
                    opt.selected = true;
                    matchedCurrent = true;
                }
                sel.appendChild(opt);
            });
            if (currentVal && !matchedCurrent && currentOpt && currentOpt.value) {
                sel.insertBefore(currentOpt, sel.options[1] || null);
                sel.value = currentVal;
            }
            if (items.length === 1 && !currentVal) {
                sel.selectedIndex = 1;
                fillCompanyFromWp(sel);
            }
        } catch (e) { /* aborted */ }
    }, 280);
}
function fillCompanyFromWp(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('sptpd_nama').value = opt.dataset.nama || '';
    document.getElementById('sptpd_alamat').value = opt.dataset.alamat || '';
}
function applyTarifFromRek(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.tarif) {
        document.getElementById('sptpd_tarif').value = opt.dataset.tarif;
        recalcTax();
    }
}
function recalcTax() {
    const omset = parseFloat(document.getElementById('sptpd_omset').value || 0);
    const tarif = parseFloat(document.getElementById('sptpd_tarif').value || 0);
    document.getElementById('sptpd_bayar').value = Math.round(omset * (tarif / 100));
}
function calcMulti(idA, idB) {
    const a = parseFloat(document.getElementById(idA)?.value || 0);
    const b = parseFloat(document.getElementById(idB)?.value || 0);
    document.getElementById('sptpd_omset').value = Math.round(a * b);
    recalcTax();
}
function calcReklame() {
    const p = parseFloat(document.getElementById('rek_p')?.value || 1);
    const l = parseFloat(document.getElementById('rek_l')?.value || 1);
    const s = parseFloat(document.getElementById('rek_sisi')?.value || 1);
    const u = parseFloat(document.getElementById('rek_unit')?.value || 1);
    const t = parseFloat(document.getElementById('rek_tarif_satuan')?.value || 0);
    const nsl = parseFloat(document.getElementById('rek_nsl')?.value || 1);
    document.getElementById('sptpd_omset').value = Math.round(p * l * s * u * t * nsl);
    recalcTax();
}
</script>
@endpush
