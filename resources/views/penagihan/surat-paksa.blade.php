@extends('layouts.clarvo')

@section('title', 'Surat Paksa')
@section('breadcrumb', 'Penagihan / Surat Paksa')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Paksa Penagihan Pajak</h1>
        <p class="page-sub">Tindakan penagihan lanjutan setelah Surat Teguran I–III tidak diindahkan (`surat_paksa`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('paksa-modal')">+ Terbitkan Surat Paksa</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. Surat Paksa</th><th>Ref. SKPD</th><th>Ref. Teguran</th><th>Penerima</th><th>Tanggal</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->nomor }}</strong></td>
                        <td>{{ $row->no_sk }}</td>
                        <td>{{ $row->no_surat_tegur }}</td>
                        <td>{{ $row->penerima }}<div style="font-size:11px; color:var(--muted);">{{ $row->alamat_penerima }}</div></td>
                        <td>{{ $row->tanggal }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('penagihan.paksa.print', $row->id_surat_paksa) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('penagihan.paksa.destroy', $row->id_surat_paksa) }}" style="display:inline;" onsubmit="return confirm('Hapus Surat Paksa ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada Surat Paksa.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="paksa-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Surat Paksa</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('paksa-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.paksa.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>SKPD Tunggakan</label>
                <select name="no_sk" class="input" required>
                    @foreach($unpaidSkpd as $sk)<option value="{{ $sk->no_skpd }}">{{ $sk->no_skpd }} — {{ $sk->nama }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>No. Surat Teguran</label><input name="no_surat_tegur" class="input" required value="{{ $tegurans->first()?->no_teguran ?? '-' }}"></div>
            <div class="field"><label>Tanggal Surat Paksa</label><input name="tanggal" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Nama Penerima</label><input name="penerima" class="input" required></div>
            <div class="field col-span-2"><label>Alamat Penerima</label><input name="alamat_penerima" class="input" required></div>
            <div class="field"><label>Biaya Harian (Rp)</label><input name="biaya_harian" type="number" class="input" value="50000"></div>
            <div class="field"><label>Biaya Perjalanan (Rp)</label><input name="biaya_perjalanan" type="number" class="input" value="100000"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('paksa-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection
