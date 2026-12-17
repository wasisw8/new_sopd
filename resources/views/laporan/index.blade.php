@extends('layouts.clarvo')

@section('title', 'Laporan & Ekspor')
@section('breadcrumb', 'Laporan & Ekspor')

@section('content')
<div class="page-head">
    <div>
        <h1>Pusat Laporan &amp; Ekspor SIMPATDA</h1>
        <p class="page-sub">Pilih jenis laporan pajak, retribusi, piutang, atau rekonsiliasi untuk pratinjau, cetak PDF, atau ekspor Excel (CSV).</p>
    </div>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(290px, 1fr)); gap:14px;">
    @foreach($catalog as $slug => $meta)
        <article class="card" style="display:flex; flex-direction:column; justify-content:space-between; gap:14px;">
            <div>
                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                    <span class="badge badge-info">{{ $meta['code'] }}</span>
                    <span style="font-size:11px; color:var(--muted); font-weight:700;">Siap Ekspor</span>
                </div>
                <h2 class="card-title" style="font-size:16px; margin-bottom:6px;">{{ $meta['title'] }}</h2>
                <p style="margin:0; font-size:13px; color:var(--muted);">{{ $meta['desc'] }}</p>
            </div>
            <div style="display:flex; gap:8px;">
                <a href="{{ route('laporan.show', $slug) }}" class="btn btn-primary btn-sm" style="flex:1;">Buka Laporan</a>
                <a href="{{ route('laporan.export', $slug) }}" class="btn btn-sm">CSV</a>
            </div>
        </article>
    @endforeach
</div>
@endsection
