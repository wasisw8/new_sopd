@extends('layouts.print')

@section('title', 'STPD ' . $stpd->no_stpd)

@section('content')
<div class="doc-title">
    <h4>Surat Tagihan Pajak Daerah (STPD)</h4>
    <span>Nomor: {{ $stpd->no_stpd }} · Kohir: {{ $stpd->no_kohir }}</span>
</div>

<table class="meta">
    <tr><td width="160">NPWPD</td><td>: <strong>{{ $stpd->npwpd }}</strong></td><td width="140">Tanggal</td><td>: {{ $stpd->tanggal }}</td></tr>
    <tr><td>Nama Wajib Pajak</td><td>: {{ $stpd->nama }}</td><td>Ref. SKPD</td><td>: {{ $stpd->no_skpd }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $stpd->alamat }}</td><td>Jatuh Tempo</td><td>: <strong>{{ $stpd->tanggal_tempo }}</strong></td></tr>
</table>

<table class="grid">
    <thead>
        <tr><th>Kode Rekening</th><th>Uraian Sanksi / Tagihan</th><th class="num">Pokok SKPD</th><th class="num">Tarif Sanksi</th><th class="num">Jumlah (Rp)</th></tr>
    </thead>
    <tbody>
        @foreach($stpd->children as $ch)
            <tr>
                <td>{{ $ch->kd_rek }}</td>
                <td>{{ $ch->nm_rek }}</td>
                <td class="num">{{ number_format((float)$ch->dp, 0, ',', '.') }}</td>
                <td class="num">{{ $ch->tarif }}%</td>
                <td class="num"><strong>{{ number_format((float)$ch->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="4" class="num">TOTAL TAGIHAN STPD</th><th class="num">Rp {{ number_format((float)$stpd->jumlah, 0, ',', '.') }}</th></tr>
    </tfoot>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $stpd->tanggal }}</div>
        <div><strong>{{ $ttd?->jabatan_ttd ?? 'Kepala Badan Pendapatan Daerah' }}</strong></div>
        <br><br><br>
        <div><u>{{ $ttd?->nama_ttd ?? 'Wellem Suherman, S.H.' }}</u></div>
        <div>NIP. {{ $ttd?->nip_ttd ?? '-' }}</div>
    </div>
</div>
@endsection
