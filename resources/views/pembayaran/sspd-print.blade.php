@extends('layouts.print')

@section('title', 'SSPD ' . $sspd->no_sspd)

@section('content')
<div class="doc-title">
    <h4>Surat Setoran Pajak Daerah (SSPD)</h4>
    <span>Nomor: {{ $sspd->no_sspd }} · ID Billing: {{ $sspd->id_billing ?? '-' }}</span>
</div>

<table class="meta">
    <tr><td width="160">NPWPD</td><td>: <strong>{{ $sspd->npwpd }}</strong></td><td width="140">Tanggal Setor</td><td>: {{ $sspd->tanggal }}</td></tr>
    <tr><td>Nama Wajib Pajak</td><td>: {{ $sspd->nama_perusahaan }}</td><td>No. Ketetapan</td><td>: {{ $sspd->nomor }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $sspd->alamat_perusahaan }}</td><td>Kanal Bayar</td><td>: {{ $sspd->pembayaran === '2' ? 'Bank H2H (' . ($sspd->kode_bank ?? 'BPD') . ')' : 'Loket Bapenda' }}</td></tr>
</table>

<table class="grid">
    <thead>
        <tr>
            <th>Kode Rekening</th>
            <th>Nama Rekening Pajak</th>
            <th class="num">DPP / Omset</th>
            <th class="num">Denda</th>
            <th class="num">Jumlah Setoran (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sspd->details as $d)
            <tr>
                <td>{{ $d->kode_rekening }}</td>
                <td>{{ $d->nama_rekening }}</td>
                <td class="num">{{ number_format((float)$d->dp, 0, ',', '.') }}</td>
                <td class="num">{{ number_format((float)$d->denda, 0, ',', '.') }}</td>
                <td class="num"><strong>{{ number_format((float)$d->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" class="num">TOTAL SETORAN DITERIMA (LUNAS)</th>
            <th class="num">Rp {{ number_format((float)$sspd->total_setoran, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $sspd->tanggal ?? date('d/m/Y') }}</div>
        <div><strong>Bendahara Penerimaan / Petugas Loket</strong></div>
        <br><br><br>
        <div><u>{{ $ttd?->nama_ttd ?? ($sspd->user_created ?? 'Bendahara Penerimaan') }}</u></div>
        <div>{{ $ttd?->nip_ttd ?? '' }}</div>
    </div>
</div>
@endsection
