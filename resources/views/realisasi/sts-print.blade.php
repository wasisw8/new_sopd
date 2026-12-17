@extends('layouts.print')

@section('title', 'STS Bend-17 ' . $sts->nosts)

@section('content')
<div class="doc-title">
    <h4>Surat Tanda Setoran (STS / BEND-17)</h4>
    <span>Nomor STS: {{ $sts->nosts }}</span>
</div>

<table class="meta">
    <tr><td width="180">Tanggal Setor</td><td>: {{ $sts->tglsts }}</td></tr>
    <tr><td>Bank Penerima</td><td>: {{ $sts->bank }}</td></tr>
    <tr><td>Rekening Kas Umum Daerah</td><td>: <strong>{{ $sts->norek }}</strong></td></tr>
</table>

<table class="grid">
    <thead>
        <tr><th>No. SSPD</th><th>Kode Rekening</th><th>Uraian Setoran</th><th class="num">Jumlah (Rp)</th></tr>
    </thead>
    <tbody>
        @foreach($sts->details as $d)
            <tr>
                <td>{{ $d->no_sspd }}</td>
                <td>{{ $d->kdrek }}</td>
                <td>{{ $d->uraian }}</td>
                <td class="num"><strong>{{ number_format((float)$d->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="num">TOTAL DISETOR KE KAS DAERAH</th><th class="num">Rp {{ number_format((float)$sts->jumlah, 0, ',', '.') }}</th></tr>
    </tfoot>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ $sts->tglsts }}</div>
        <div><strong>Bendahara Penerimaan Bapenda</strong></div>
        <br><br><br>
        <div><u>Bendahara Penerimaan</u></div>
    </div>
</div>
@endsection
