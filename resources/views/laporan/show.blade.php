@extends('layouts.clarvo')

@section('title', $report['title'])
@section('breadcrumb', 'Laporan / ' . $report['code'])

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $report['title'] }}</h1>
        <p class="page-sub">{{ $report['desc'] }}</p>
    </div>
    <div class="head-actions">
        <a href="{{ route('laporan.index') }}" class="btn">← Semua Laporan</a>
        <a href="{{ route('laporan.print', array_merge(['slug' => $report['slug']], request()->query())) }}" target="_blank" class="btn">Cetak / PDF</a>
        <a href="{{ route('laporan.export', array_merge(['slug' => $report['slug']], request()->query())) }}" class="btn btn-primary">Ekspor Excel (CSV)</a>
    </div>
</div>

<div class="card">
    <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:flex-end; margin-bottom:16px;">
        <div class="field"><label>Dari Tanggal</label><input name="from" type="date" class="input" value="{{ $report['filters']['from'] }}"></div>
        <div class="field"><label>Sampai Tanggal</label><input name="to" type="date" class="input" value="{{ $report['filters']['to'] }}"></div>
        <div class="field"><label>Jenis Pajak</label>
            <select name="kode" class="input">
                <option value="">Semua Jenis</option>
                @foreach($types as $k => $t)
                    <option value="{{ $k }}" {{ $report['filters']['kode'] === $k ? 'selected' : '' }}>{{ $k }} — {{ $t['short'] }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Terapkan Filter</button>
    </form>

    <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
        @foreach($report['summary'] as $lbl => $val)
            <div style="padding:10px 16px; border-radius:14px; background:var(--card-2);">
                <div style="font-size:11px; color:var(--muted); font-weight:700;">{{ $lbl }}</div>
                <div style="font-size:18px; font-weight:800;">
                    {{ is_float($val) && $val > 1000 ? \App\Support\FormatHelper::rupiah($val) : number_format((float)$val, 0, ',', '.') }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="table-wrap">
        <table class="ctable">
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
                            <td>{{ is_float($cell) ? number_format($cell, 0, ',', '.') : $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="{{ count($report['columns']) }}" style="text-align:center; color:var(--muted); padding:24px;">Tidak ada data pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
