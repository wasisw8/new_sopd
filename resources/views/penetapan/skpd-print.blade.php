@extends('layouts.print')

@section('title', 'SKPD ' . $skpd->no_skpd)

@section('content')
<div class="doc-title">
    <h4>Surat Ketetapan Pajak Daerah (SKPD)</h4>
    <span>Nomor: {{ $skpd->no_skpd }} · Kohir: {{ $skpd->no_kohir }} · ID Billing: <strong>{{ $skpd->id_billing }}</strong></span>
</div>

<table class="meta">
    <tr><td width="160">NPWPD</td><td>: <strong>{{ $skpd->npwpd }}</strong></td><td width="140">Tahun Pajak</td><td>: {{ $skpd->tahun }}</td></tr>
    <tr><td>Nama Wajib Pajak</td><td>: {{ $skpd->nama }}</td><td>Masa Pajak</td><td>: {{ $skpd->masa_pajak1 }} s/d {{ $skpd->masa_pajak2 }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $skpd->alamat }}</td><td>Jatuh Tempo</td><td>: <strong>{{ $skpd->tgl_jth_tempo }}</strong></td></tr>
</table>

<table class="grid">
    <thead>
        <tr>
            <th>Kode Rekening</th>
            <th>Uraian Pajak Daerah</th>
            <th class="num">DPP / Omset</th>
            <th class="num">Tarif</th>
            <th class="num">Denda / Bunga</th>
            <th class="num">Jumlah (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($skpd->children as $ch)
            <tr>
                <td>{{ $ch->kd_rek }}</td>
                <td>{{ $ch->nm_rek }}</td>
                <td class="num">{{ number_format((float)$ch->dp, 0, ',', '.') }}</td>
                <td class="num">{{ $ch->tarif }}%</td>
                <td class="num">{{ number_format((float)$ch->denda + (float)$ch->bunga, 0, ',', '.') }}</td>
                <td class="num"><strong>{{ number_format((float)$ch->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" class="num">TOTAL KETETAPAN PAJAK DAERAH</th>
            <th class="num">Rp {{ number_format((float)$skpd->jumlah, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<p><strong>Perhatian:</strong> Harap melakukan penyetoran menggunakan kode <strong>ID Billing {{ $skpd->id_billing }}</strong> melalui Bank Kalbar atau Loket Bapenda sebelum tanggal jatuh tempo.</p>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $skpd->tgl ?? date('d/m/Y') }}</div>
        <div><strong>{{ $ttd?->jabatan_ttd ?? 'Kepala Badan Pendapatan Daerah' }}</strong></div>
        <br><br><br>
        <div><u>{{ $ttd?->nama_ttd ?? 'Wellem Suherman, S.H.' }}</u></div>
        <div>NIP. {{ $ttd?->nip_ttd ?? '-' }}</div>
    </div>
</div>
@endsection
