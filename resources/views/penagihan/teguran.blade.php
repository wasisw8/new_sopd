@extends('layouts.clarvo')

@section('title', 'Surat Teguran')
@section('breadcrumb', 'Penagihan / Surat Teguran')

@section('content')
@php
    $labels = [0 => 'Pemberitahuan', 1 => 'Teguran I', 2 => 'Teguran II', 3 => 'Teguran III'];
@endphp

<div class="page-head">
    <div>
        <h1>Penagihan — {{ $labels[$level] }}</h1>
        <p class="page-sub">Penerbitan dan cetak surat pemberitahuan serta surat teguran bertahap (Teguran I, II, dan III).</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            @foreach($labels as $lv => $lbl)
                <a href="{{ route('penagihan.teguran.index', ['level' => $lv]) }}" class="seg-pill {{ $level === $lv ? 'is-active' : '' }}">{{ $lbl }}</a>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('teg-modal')">+ Terbitkan {{ $labels[$level] }}</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. Surat</th>
                    <th>Tanggal</th>
                    <th>NPWPD</th>
                    <th>Ref. SKPD / Jenis</th>
                    <th style="text-align:right;">Total Tunggakan</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_teguran }}</strong></td>
                        <td>{{ $row->tgl_surat }}</td>
                        <td>{{ $row->npwpd }}<div style="font-size:11px; color:var(--muted);">{{ $row->pemilik_pimpinan ?? '-' }}</div></td>
                        <td>{{ $row->no_skpd ?? ($row->jenis_pajak ?? '-') }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->total ?? 0) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('penagihan.teguran.print', [$level, $row->id_surat_tegur]) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('penagihan.teguran.destroy', [$level, $row->id_surat_tegur]) }}" style="display:inline;" onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada {{ $labels[$level] }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="teg-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan {{ $labels[$level] }}</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('teg-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.teguran.store', $level) }}" class="form-grid">
            @csrf
            @if($level === 0)
                <div class="field col-span-2"><label>Wajib Pajak (NPWPD)</label>
                    <select name="npwpd" class="input" required>
                        @foreach($companies as $c)<option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Jenis Pajak</label><input name="jenis_pajak" class="input" value="Pajak Daerah"></div>
            @else
                <div class="field col-span-2"><label>Pilih SKPD Tunggakan</label>
                    <select name="no_skpd" class="input" required>
                        @foreach($unpaidSkpd as $sk)<option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }} ({{ \App\Support\FormatHelper::rupiah($sk->jumlah) }})</option>@endforeach
                    </select>
                </div>
                <div class="field"><label>Denda Tambahan (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            @endif
            <div class="field"><label>Tanggal Surat</label><input name="tgl_surat" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field col-span-2"><label>Kewajiban / Instruksi</label><textarea name="kewajiban" class="input" rows="2">Harap segera melunasi kewajiban pajak daerah dalam 7 hari kerja.</textarea></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('teg-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan Surat</button>
            </div>
        </form>
    </div>
</div>
@endsection
