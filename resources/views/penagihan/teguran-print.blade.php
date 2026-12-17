@extends('layouts.print')

@section('title', 'Surat Teguran ' . $surat->no_teguran)

@section('content')
@php $titles = [0 => 'Surat Pemberitahuan Pajak Daerah', 1 => 'Surat Teguran I', 2 => 'Surat Teguran II', 3 => 'Surat Teguran III']; @endphp

<div class="doc-title">
    <h4>{{ $titles[$level] ?? 'Surat Teguran' }}</h4>
    <span>Nomor: {{ $surat->no_teguran }}</span>
</div>

<table class="meta">
    <tr><td width="170">Tanggal Surat</td><td>: {{ $surat->tgl_surat }}</td></tr>
    <tr><td>NPWPD</td><td>: <strong>{{ $surat->npwpd }}</strong></td></tr>
    <tr><td>Pimpinan / Pemilik</td><td>: {{ $surat->pemilik_pimpinan ?? '-' }}</td></tr>
    @if(isset($surat->no_skpd))
        <tr><td>Ref. No. SKPD</td><td>: {{ $surat->no_skpd }} (Jatuh Tempo: {{ $surat->tgl_jatuh_tempo }})</td></tr>
        <tr><td>Pokok + Denda</td><td>: <strong>Rp {{ number_format((float)($surat->total ?? $surat->jumlah ?? 0), 0, ',', '.') }}</strong></td></tr>
    @endif
</table>

<p>{{ $surat->kewajiban ?? 'Sehubungan dengan belum dilunasinya kewajiban pajak daerah tersebut di atas, diminta agar Saudara segera melakukan pembayaran ke Kas Daerah Kabupaten Sanggau melalui Bank Kalbar atau Loket Bapenda.' }}</p>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $surat->tgl_surat }}</div>
        <div><strong>{{ $ttd?->jabatan_ttd ?? 'Kepala Badan Pendapatan Daerah' }}</strong></div>
        <br><br><br>
        <div><u>{{ $ttd?->nama_ttd ?? 'Wellem Suherman, S.H.' }}</u></div>
        <div>NIP. {{ $ttd?->nip_ttd ?? '-' }}</div>
    </div>
</div>
@endsection
