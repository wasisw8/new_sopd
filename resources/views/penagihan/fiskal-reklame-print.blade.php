@extends('layouts.print')

@section('title', 'Fiskal Reklame ' . $fiskal->no_fiskal)

@section('content')
<div class="doc-title">
    <h4>Surat Keterangan Fiskal Pajak Reklame</h4>
    <span>Nomor: {{ $fiskal->no_fiskal }}</span>
</div>

<p>Kepala Badan Pendapatan Daerah Kabupaten Sanggau menerangkan bahwa Wajib Pajak di bawah ini telah melunasi kewajiban Pajak Reklame sesuai bukti setoran resmi:</p>

<table class="meta">
    <tr><td width="180">NPWPD</td><td>: <strong>{{ $fiskal->npwpd }}</strong></td></tr>
    <tr><td>Nomor SKPD</td><td>: {{ $fiskal->no_skpd }}</td></tr>
    <tr><td>Nomor SSPD (Lunas)</td><td>: {{ $fiskal->no_sspd }}</td></tr>
    <tr><td>Tanggal Pembayaran</td><td>: {{ $fiskal->tgl_bayar }}</td></tr>
    <tr><td>Jumlah Dibayar</td><td>: <strong>Rp {{ number_format((float)$fiskal->jumlah, 0, ',', '.') }}</strong></td></tr>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ date('d/m/Y') }}</div>
        <div><strong>Kepala Badan Pendapatan Daerah</strong></div>
        <br><br><br>
        <div><u>{{ $fiskal->ttd ?? 'Wellem Suherman, S.H.' }}</u></div>
    </div>
</div>
@endsection
