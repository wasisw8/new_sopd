@extends('layouts.print')

@section('title', $report['title'])

@section('content')
<div class="doc-title">
    <h4>{{ $report['title'] }}</h4>
    <span>Periode: {{ $report['filters']['from'] }} s/d {{ $report['filters']['to'] }}</span>
</div>

<table class="grid">
    <thead>
        <tr>
            @foreach($report['columns'] as $col)
                <th>{{ $col }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($report['rows'] as $row)
            <tr>
                @foreach($row as $cell)
                    <td class="{{ is_numeric($cell) ? 'num' : '' }}">
                        {{ is_float($cell) ? number_format($cell, 0, ',', '.') : $cell }}
                    </td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($report['columns']) }}" style="text-align:center;">Tidak ada data.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="sign-row">
    <div class="sign-box">
        <div>Sanggau, {{ date('d/m/Y') }}</div>
        <div><strong>Mengetahui, Kepala Bapenda</strong></div>
        <br><br><br>
        <div><u>Wellem Suherman, S.H.</u></div>
        <div>NIP. 19740923 200312 1 002</div>
    </div>
</div>
@endsection
