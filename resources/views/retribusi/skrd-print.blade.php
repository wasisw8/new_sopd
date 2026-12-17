@extends('layouts.print')

@section('title', 'SKRD ' . $skrd->no_skrd)

@section('content')
<div class="doc-title">
    <h4>Surat Ketetapan Retribusi Daerah (SKRD)</h4>
    <span>Nomor: {{ $skrd->no_skrd }} · Kohir: {{ $skrd->no_kohir }}</span>
</div>

<table class="meta">
    <tr><td width="160">NPWPD / NPWRD</td><td>: <strong>{{ $skrd->npwpd }}</strong></td><td width="140">Tanggal</td><td>: {{ $skrd->tgl }}</td></tr>
    <tr><td>Nama</td><td>: {{ $skrd->nama }}</td><td>Jatuh Tempo</td><td>: {{ $skrd->tgl_jth_tempo }}</td></tr>
    <tr><td>Alamat</td><td>: {{ $skrd->alamat }}</td><td>Lokasi Pasar</td><td>: {{ $skrd->lokasi_pasar ?? '-' }}</td></tr>
</table>

<table class="grid">
    <thead>
        <tr><th>Kode Rekening</th><th>Uraian Retribusi</th><th class="num">Tarif</th><th class="num">Jumlah (Rp)</th></tr>
    </thead>
    <tbody>
        @foreach($skrd->children as $ch)
            <tr>
                <td>{{ $ch->kd_rek }}</td>
                <td>{{ $ch->nm_rek }}</td>
                <td class="num">{{ $ch->tarif }}%</td>
                <td class="num"><strong>{{ number_format((float)$ch->jumlah, 0, ',', '.') }}</strong></td>
            </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr><th colspan="3" class="num">TOTAL KETETAPAN RETRIBUSI</th><th class="num">Rp {{ number_format((float)$skrd->jumlah, 0, ',', '.') }}</th></tr>
    </tfoot>
</table>
@endsection
