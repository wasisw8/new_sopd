@extends('layouts.clarvo')

@section('title', 'Fiskal Reklame')
@section('breadcrumb', 'Penagihan / Fiskal Reklame')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Keterangan Fiskal Pajak Reklame</h1>
        <p class="page-sub">Penerbitan surat keterangan lunas pajak reklame sebagai syarat perizinan pemasangan.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('fsk-modal')">+ Terbitkan Fiskal</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. Fiskal</th><th>No. SSPD</th><th>No. SKPD</th><th>NPWPD</th><th style="text-align:right;">Nominal Lunas</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_fiskal }}</strong></td>
                        <td>{{ $row->no_sspd }}</td>
                        <td>{{ $row->no_skpd }}</td>
                        <td>{{ $row->npwpd }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('penagihan.fiskal.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('penagihan.fiskal.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus Fiskal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada surat fiskal reklame.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="fsk-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Fiskal Reklame</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('fsk-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.fiskal.store') }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Pilih SSPD Pajak Reklame (Lunas)</label>
                <select name="no_sspd" class="input" required>
                    @foreach($paidReklameSspd as $sp)
                        <option value="{{ $sp->no_sspd }}">{{ $sp->no_sspd }} — {{ $sp->nama_perusahaan }} ({{ \App\Support\FormatHelper::rupiah($sp->total_setoran) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field col-span-2"><label>Penandatangan</label><input name="ttd" class="input" value="Wellem Suherman, S.H."></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('fsk-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan Fiskal</button>
            </div>
        </form>
    </div>
</div>
@endsection
