@extends('layouts.clarvo')

@section('title', 'Data Register WP')
@section('breadcrumb', 'Pendaftaran / Data Register')

@section('content')
<div class="page-head">
    <div>
        <h1>Pendaftaran Calon Wajib Pajak</h1>
        <p class="page-sub">Verifikasi permohonan pendaftaran WP baru dan terbitkan NPWPD secara otomatis.</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            <a href="{{ route('pendaftaran.register.index') }}" class="seg-pill {{ $status === '' ? 'is-active' : '' }}">Semua</a>
            <a href="{{ route('pendaftaran.register.index', ['status' => 'PENDING']) }}" class="seg-pill {{ $status === 'PENDING' ? 'is-active' : '' }}">Pending</a>
            <a href="{{ route('pendaftaran.register.index', ['status' => 'APPROVED']) }}" class="seg-pill {{ $status === 'APPROVED' ? 'is-active' : '' }}">Disetujui</a>
        </div>
        <a href="{{ route('pendaftaran.register.create') }}" class="btn btn-primary">+ Register Baru</a>
    </div>
</div>

<div class="card">
    <div class="card-head">
        <form method="GET" style="display:flex; gap:8px; flex-wrap:wrap;">
            @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari No. Daftar / Usaha / Pemilik…" style="width:260px;">
            <button type="submit" class="btn">Cari</button>
        </form>
    </div>

    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. Daftar</th>
                    <th>Nama Usaha</th>
                    <th>Pemilik</th>
                    <th>Perkiraan Omset</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_daftar }}</strong><div style="font-size:11px; color:var(--muted);">{{ $row->tgl_daftar }}</div></td>
                        <td>{{ $row->nama_perusahaan }}<div style="font-size:11px; color:var(--muted);">{{ $row->alamat_perusahaan }}</div></td>
                        <td>{{ $row->nama_pemilik }}<div style="font-size:11px; color:var(--muted);">{{ $row->telp_pemilik ?? '-' }}</div></td>
                        <td>{{ \App\Support\FormatHelper::rupiah($row->perkiraan_omset) }}</td>
                        <td>
                            @if($row->status_laporan === 'APPROVED')
                                <span class="badge badge-good">APPROVED</span>
                            @else
                                <span class="badge badge-warn">PENDING</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            @if($row->status_laporan !== 'APPROVED')
                                <form method="POST" action="{{ route('pendaftaran.register.approve', $row->id) }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-good">Setujui &amp; Terbitkan NPWPD</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('pendaftaran.register.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus register ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data register.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>
@endsection
