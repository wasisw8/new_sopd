@extends('layouts.print')

@section('title', 'Surat Pengukuhan ' . $ukuh->no_ukuh)

@section('content')
<div class="doc-title">
    <h4>Surat Pengukuhan Wajib Pajak Daerah</h4>
    <span>Nomor: {{ $ukuh->no_ukuh }}</span>
</div>

<p>Berdasarkan Peraturan Daerah Kabupaten Sanggau tentang Pajak Daerah dan Retribusi Daerah, Kepala Badan Pendapatan Daerah Kabupaten Sanggau dengan ini mengukuhkan Wajib Pajak Daerah berikut:</p>

<table class="meta">
    <tr><td width="190">NPWPD</td><td>: <strong>{{ $ukuh->npwpd }}</strong></td></tr>
    <tr><td>Nama Usaha / Badan</td><td>: {{ $ukuh->nama }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $ukuh->alamat }}</td></tr>
    <tr><td>Kewajiban Perpajakan</td><td>: {{ $ukuh->kewajiban }}</td></tr>
    <tr><td>Tanggal Pengukuhan</td><td>: {{ $ukuh->created ? \Carbon\Carbon::parse($ukuh->created)->format('d/m/Y') : date('d/m/Y') }}</td></tr>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ date('d/m/Y') }}</div>
        <div><strong>Kepala Badan Pendapatan Daerah</strong></div>
        <br><br><br>
        <div><u>Wellem Suherman, S.H.</u></div>
        <div>NIP. 19740923 200312 1 002</div>
    </div>
</div>
@endsection
