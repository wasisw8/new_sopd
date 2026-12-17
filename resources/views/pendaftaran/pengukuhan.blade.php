@extends('layouts.clarvo')

@section('title', 'Surat Pengukuhan')
@section('breadcrumb', 'Pendaftaran / Surat Pengukuhan')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Pengukuhan Wajib Pajak</h1>
        <p class="page-sub">Penerbitan dan cetak Surat Pengukuhan Wajib Pajak Daerah (`pengukuhan`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('ukuh-modal')">+ Terbitkan Pengukuhan</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>No. Pengukuhan</th>
                    <th>NPWPD</th>
                    <th>Nama Usaha</th>
                    <th>Kewajiban Pajak</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->no_ukuh }}</strong></td>
                        <td>{{ $row->npwpd }}</td>
                        <td>{{ $row->nama }}<div style="font-size:11px; color:var(--muted);">{{ $row->alamat }}</div></td>
                        <td>{{ $row->kewajiban }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('pendaftaran.pengukuhan.print', $row->id) }}" target="_blank" class="btn btn-sm">Cetak</a>
                            <form method="POST" action="{{ route('pendaftaran.pengukuhan.destroy', $row->id) }}" style="display:inline;" onsubmit="return confirm('Hapus surat pengukuhan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; color:var(--muted); padding:24px;">Belum ada surat pengukuhan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="ukuh-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan Surat Pengukuhan</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('ukuh-modal')">✕</button></div>
        <form method="POST" action="{{ route('pendaftaran.pengukuhan.store') }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="field"><label>Pilih Wajib Pajak (NPWPD)</label>
                <select name="npwpd" class="input" required>
                    @foreach($companies as $c)
                        <option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Kewajiban Perpajakan</label>
                <textarea name="kewajiban" class="input" rows="3" required>Wajib memungut, memperhitungkan, menyetor, dan melaporkan SPTPD pajak daerah setiap masa pajak.</textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('ukuh-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection
