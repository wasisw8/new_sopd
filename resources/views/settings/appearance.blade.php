@extends('layouts.clarvo')

@section('title', 'Tampilan Clarvo')
@section('breadcrumb', 'Pengaturan / Tampilan Clarvo')

@section('content')
<div class="page-head">
    <div>
        <h1>Kustomisasi Tampilan Clarvo</h1>
        <p class="page-sub">Sesuaikan tema terang/gelap, efek glassmorphism, kepadatan tabel, dan palet warna secara langsung.</p>
    </div>
</div>

<div class="orow2">
    <div class="card" style="display:flex; flex-direction:column; gap:18px;">
        <div>
            <div style="font-weight:700; margin-bottom:8px;">Mode Tema</div>
            <div class="seg-pills">
                <button type="button" class="seg-pill" data-set-theme="light" onclick="ClarvoUI.setTheme('light')">Light Mode</button>
                <button type="button" class="seg-pill" data-set-theme="dark" onclick="ClarvoUI.setTheme('dark')">Dark Mode</button>
            </div>
        </div>

        <div>
            <div style="font-weight:700; margin-bottom:8px;">Permukaan Kartu (Surface)</div>
            <div class="seg-pills">
                <button type="button" class="seg-pill" data-set-surface="glass" onclick="ClarvoUI.setSurface('glass')">Frosted Glass</button>
                <button type="button" class="seg-pill" data-set-surface="solid" onclick="ClarvoUI.setSurface('solid')">Solid Matte</button>
            </div>
        </div>

        <div>
            <div style="font-weight:700; margin-bottom:8px;">Kepadatan Baris &amp; Padding</div>
            <div class="seg-pills">
                <button type="button" class="seg-pill" data-set-density="normal" onclick="ClarvoUI.setDensity('normal')">Nyaman</button>
                <button type="button" class="seg-pill" data-set-density="compact" onclick="ClarvoUI.setDensity('compact')">Compact</button>
            </div>
        </div>

        <div>
            <div style="font-weight:700; margin-bottom:8px;">Palet Warna Aksen Clarvo</div>
            <div class="seg-pills">
                <button type="button" class="seg-pill" data-set-palette="glacier" onclick="ClarvoUI.setPalette('glacier')">Glacier</button>
                <button type="button" class="seg-pill" data-set-palette="harbor" onclick="ClarvoUI.setPalette('harbor')">Harbor</button>
                <button type="button" class="seg-pill" data-set-palette="fjord" onclick="ClarvoUI.setPalette('fjord')">Fjord</button>
                <button type="button" class="seg-pill" data-set-palette="ember" onclick="ClarvoUI.setPalette('ember')">Ember</button>
                <button type="button" class="seg-pill" data-set-palette="graphite" onclick="ClarvoUI.setPalette('graphite')">Graphite</button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2 class="card-title">Pratinjau Langsung</h2>
                <div class="card-sub">Perubahan tersimpan otomatis di browser Anda</div>
            </div>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div class="otile otile--cobalt" style="min-height:110px;">
                <div class="otile-top"><span class="otile-label">Aksen Utama</span><span class="delta">Aktif</span></div>
                <div class="otile-val" style="font-size:20px;">SIMPATDA</div>
            </div>
            <div class="otile otile--navy" style="min-height:110px;">
                <div class="otile-top"><span class="otile-label">Surface Navy</span><span class="delta">Clarvo</span></div>
                <div class="otile-val" style="font-size:20px;">Sanggau</div>
            </div>
        </div>
    </div>
</div>
@endsection
