@extends('layouts.print')

@section('title', 'Surat Paksa ' . $surat->nomor)

@section('content')
<div class="doc-title">
    <h4>Surat Paksa Penagihan Pajak Daerah</h4>
    <span>Nomor: {{ $surat->nomor }}</span>
</div>

<table class="meta">
    <tr><td width="180">Tanggal Penerbitan</td><td>: {{ $surat->tanggal }}</td></tr>
    <tr><td>Ref. Nomor SKPD</td><td>: {{ $surat->no_sk }}</td></tr>
    <tr><td>Ref. Surat Teguran</td><td>: {{ $surat->no_surat_tegur }}</td></tr>
    <tr><td>Nama Penerima / WP</td><td>: <strong>{{ $surat->penerima }}</strong></td></tr>
    <tr><td>Alamat</td><td>: {{ $surat->alamat_penerima }}</td></tr>
    <tr><td>Biaya Pelaksanaan</td><td>: Harian Rp {{ number_format((float)$surat->biaya_harian, 0, ',', '.') }} · Perjalanan Rp {{ number_format((float)$surat->biaya_perjalanan, 0, ',', '.') }}</td></tr>
</table>

<p>{{ $surat->keterangan }}</p>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $surat->tanggal }}</div>
        <div><strong>{{ $ttd?->jabatan_ttd ?? 'Kepala Badan Pendapatan Daerah' }}</strong></div>
        <br><br><br>
        <div><u>{{ $ttd?->nama_ttd ?? 'Wellem Suherman, S.H.' }}</u></div>
        <div>NIP. {{ $ttd?->nip_ttd ?? '-' }}</div>
    </div>
</div>
@endsection
