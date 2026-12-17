@extends('layouts.print')

@section('title', 'SSRD ' . $ssrd->no_ssrd)

@section('content')
<div class="doc-title">
    <h4>Surat Setoran Retribusi Daerah (SSRD)</h4>
    <span>Nomor: {{ $ssrd->no_ssrd }}</span>
</div>

<table class="meta">
    <tr><td width="160">NPWPD / NPWRD</td><td>: <strong>{{ $ssrd->npwpd }}</strong></td><td width="140">Tanggal Setor</td><td>: {{ $ssrd->tanggal }}</td></tr>
    <tr><td>Nama</td><td>: {{ $ssrd->nama_perusahaan }}</td><td>Ref. SKRD</td><td>: {{ $ssrd->nomor }}</td></tr>
</table>

<table class="grid">
    <thead>
        <tr><th>Kode Rekening</th><th>Nama Rekening</th><th class="num">Denda</th><th class="num">Jumlah Setoran (Rp)</th></tr>
    </thead>
    <tbody>
        @foreach($ssrd->details as $d)
            <tr>
                <td>{{ $d->kode_rekening }}</td>
                <td>{{ $d->nama_rekening }}</td>
                <td class="num">{{ number_format((float)$d->denda, 0, ',', '.') }}</td>
                <td class="num"><strong>{{ number_format((float)$d->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="num">TOTAL SETORAN RETRIBUSI (LUNAS)</th><th class="num">Rp {{ number_format((float)$ssrd->total_setoran, 0, ',', '.') }}</th></tr>
    </tfoot>
</table>
@endsection
