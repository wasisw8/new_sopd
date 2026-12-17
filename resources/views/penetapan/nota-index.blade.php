@extends('layouts.clarvo')

@section('title', 'Nota Hitung Pajak')
@section('breadcrumb', 'Penetapan / Nota Hitung (NHP)')

@section('content')
<div class="page-head">
    <div>
        <h1>Nota Hitung Pajak (NHP)</h1>
        <p class="page-sub">Verifikasi dasar pengenaan, tarif, denda, dan bunga dari SPTPD sebelum menerbitkan SKPD.</p>
    </div>
    <div class="head-actions">
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. Nota / SPTPD / NPWPD…" style="width:240px;">
            <button type="submit" class="btn">Cari</button>
        </form>
        <a href="{{ route('penetapan.nota.create') }}" class="btn btn-primary">+ Buat Nota Hitung</a>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. Nota Hitung</th>
                    <th>No. SPTPD</th>
                    <th>Wajib Pajak</th>
                    <th>Jenis</th>
                    <th style="text-align:right;">Total Ketetapan</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_nota }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tgl }}</div></td>
                        <td>{{ $row->sptpd }}</td>
                        <td>{{ $row->nama_perusahaan }}<div style="font-size:11px; color:var(--muted);">{{ $row->npwpd }}</div></td>
                        <td><span class="badge badge-info">{{ $row->nama_sptpd }}</span></td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td>
                            @if((int)$row->status === 1)
                                <span class="badge badge-good">Sudah SKPD</span>
                            @else
                                <span class="badge badge-warn">Menunggu SKPD</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            @if((int)$row->status === 0)
                                <a href="{{ route('penetapan.skpd.create', ['nota' => $row->no_nota]) }}" class="btn btn-sm btn-good">Terbitkan SKPD →</a>
                            @endif
                            <form method="POST" action="{{ route('penetapan.nota.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus Nota Hitung ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">Belum ada Nota Hitung.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
