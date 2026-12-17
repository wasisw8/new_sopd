@extends('layouts.clarvo')

@section('title', 'Catat Pembayaran SSPD')
@section('breadcrumb', 'Pembayaran / Catat SSPD')

@section('content')
<div class="page-head">
    <div>
        <h1>Penerimaan Setoran Pajak (SSPD)</h1>
        <p class="page-sub">Pilih SKPD / Billing yang masih aktif untuk mencatat pelunasan pajak daerah.</p>
    </div>
    <a href="{{ route('pembayaran.sspd.index') }}" class="btn">← Kembali</a>
</div>

<div class="card">
    <form method="POST" action="{{ route('pembayaran.sspd.store') }}" class="form-grid">
        @csrf
        <div class="field col-span-2">
            <label>Pilih Tagihan SKPD Belum Bayar</label>
            <select id="sspd_skpd_sel" class="input" onchange="fillTagihan(this)">
                <option value="">-- Pilih SKPD atau isi manual di bawah --</option>
                @foreach($unpaidSkpd as $sk)
                    <option value="{{ $sk->no_skpd }}"
                        data-billing="{{ $sk->id_billing }}"
                        data-wp="{{ $sk->nama }} ({{ $sk->npwpd }})"
                        data-jumlah="{{ (int) $sk->jumlah }}"
                        {{ ($prefill['nomor'] ?? '') === $sk->no_skpd ? 'selected' : '' }}>
                        {{ $sk->no_skpd }} — {{ $sk->nama }} (Billing: {{ $sk->id_billing }}) · {{ \App\Support\FormatHelper::rupiah($sk->jumlah) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field"><label>Nomor SKPD / SPTPD</label><input id="sspd_nomor" name="nomor" class="input" required value="{{ old('nomor', $prefill['nomor'] ?? '') }}"></div>
        <div class="field"><label>Tanggal Setoran</label><input name="tanggal" type="date" class="input" required value="{{ old('tanggal', date('Y-m-d')) }}"></div>

        <div class="field"><label>Kanal Pembayaran</label>
            <select name="pembayaran" class="input" required>
                <option value="1">1 — Loket Bapenda</option>
                <option value="2">2 — Bank / Host-to-Host</option>
            </select>
        </div>
        <div class="field"><label>Kode Bank / No. Referensi (Opsional)</label><div style="display:flex; gap:8px;"><input name="kode_bank" class="input" placeholder="BPD KALBAR"><input name="no_transaksi" class="input" placeholder="No. Ref"></div></div>

        <div class="field"><label>Pokok Ketetapan (Rp)</label><input id="sspd_ketetapan" name="ketetapan" type="number" class="input" required value="{{ old('ketetapan', $prefill['ketetapan'] ?? 0) }}" oninput="calcSspd()"></div>
        <div class="field"><label>Denda Keterlambatan (Rp)</label><input id="sspd_denda" name="denda" type="number" class="input" value="{{ old('denda', $prefill['denda'] ?? 0) }}" oninput="calcSspd()"></div>

        <div class="field"><label>Total Setoran Diterima (Rp)</label><input id="sspd_setoran" name="setoran" type="number" class="input" required value="{{ old('setoran', ($prefill['ketetapan'] ?? 0) + ($prefill['denda'] ?? 0)) }}" style="font-size:18px; font-weight:800; color:var(--good);"></div>
        <div class="field"><label>Pejabat TTD</label>
            <select name="ttd_sspd" class="input">
                @foreach($ttds as $t)
                    <option value="{{ $t->id }}">{{ $t->nama_ttd }}</option>
                @endforeach
            </select>
        </div>

        <div class="field col-span-2"><label>Keterangan Setoran</label><textarea name="keterangan" class="input" rows="2">{{ old('keterangan') }}</textarea></div>

        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <a href="{{ route('pembayaran.sspd.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan &amp; Tandai Lunas</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function fillTagihan(sel) {
    const opt = sel.options[sel.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('sspd_nomor').value = opt.value;
    document.getElementById('sspd_ketetapan').value = opt.dataset.jumlah || 0;
    document.getElementById('sspd_denda').value = 0;
    calcSspd();
}
function calcSspd() {
    const p = parseFloat(document.getElementById('sspd_ketetapan').value || 0);
    const d = parseFloat(document.getElementById('sspd_denda').value || 0);
    document.getElementById('sspd_setoran').value = Math.round(p + d);
}
</script>
@endpush
