<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Cetak Dokumen') — SIMPATDA Sanggau</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; color: #111; margin: 24px auto; max-width: 820px; padding: 0 18px; font-size: 13px; line-height: 1.45; }
        .kop { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 16px; }
        .kop-text { text-align: center; flex: 1; }
        .kop-text h2 { margin: 0; font-size: 16px; text-transform: uppercase; letter-spacing: 0.04em; }
        .kop-text h3 { margin: 2px 0; font-size: 15px; text-transform: uppercase; }
        .kop-text p { margin: 0; font-size: 11px; }
        .doc-title { text-align: center; margin: 12px 0 16px; }
        .doc-title h4 { margin: 0; font-size: 15px; text-transform: uppercase; text-decoration: underline; }
        .doc-title span { font-size: 12px; }
        table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.meta td { padding: 4px 6px; vertical-align: top; }
        table.grid { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.grid th, table.grid td { border: 1px solid #222; padding: 6px 8px; }
        table.grid th { background: #f2f4f8; text-align: left; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .sign-row { display: flex; justify-content: flex-end; margin-top: 28px; }
        .sign-box { width: 280px; text-align: center; }
        .toolbar { display: flex; gap: 10px; justify-content: flex-end; margin-bottom: 18px; font-family: system-ui, sans-serif; }
        .tbtn { padding: 8px 16px; border-radius: 999px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-weight: 600; text-decoration: none; color: #111; }
        .tbtn-primary { background: #2d4fe0; color: #fff; border-color: #2d4fe0; }
        @media print { .no-print { display: none !important; } body { margin: 0; max-width: none; } }
    </style>
</head>
<body>
    <div class="toolbar no-print">
        <a href="{{ url()->previous() }}" class="tbtn">Kembali</a>
        <button onclick="window.print()" class="tbtn tbtn-primary">Cetak / Simpan PDF</button>
    </div>

    <div class="kop">
        <div class="kop-text">
            <h2>Pemerintah Kabupaten Sanggau</h2>
            <h3>Badan Pendapatan Daerah (Bapenda)</h3>
            <p>Jl. Jenderal Sudirman No. 1, Beringin, Kec. Kapuas, Kab. Sanggau, Kalimantan Barat</p>
        </div>
    </div>

    @yield('content')
</body>
</html>
