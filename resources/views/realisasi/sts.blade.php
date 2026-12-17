@extends('layouts.clarvo')

@section('title', 'STS / Bend-17')
@section('breadcrumb', 'Realisasi / STS & Bend-17')

@section('content')
<div class="page-head">
    <div>
        <h1>Surat Tanda Setoran (STS / Bend-17)</h1>
        <p class="page-sub">Penyetoran akumulasi SSPD ke Rekening Kas Umum Daerah (`hsts`, `dsts`, `trhkasin_pkd`).</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('sts-modal')">+ Buat STS / Bend-17</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr><th>No. STS</th><th>Tanggal</th><th>Bank / Rek. Kasda</th><th>Rincian SSPD</th><th style="text-align:right;">Total Setor</th><th style="text-align:right;">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td><strong>{{ $row->nosts }}</strong></td>
                        <td>{{ $row->tglsts }}</td>
                        <td>{{ $row->bank }}<div style="font-size:11px; color:var(--muted);">{{ $row->norek }}</div></td>
                        <td><span class="badge badge-info">{{ $row->details->count() }} item</span></td>
                        <td style="text-align:right; font-weight:800;">{{ \App\Support\FormatHelper::rupiah($row->jumlah) }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('realisasi.sts.print', ['nosts' => $row->nosts]) }}" target="_blank" class="btn btn-sm">Cetak Bend-17</a>
                            <form method="POST" action="{{ route('realisasi.sts.destroy') }}" style="display:inline;" onsubmit="return confirm('Hapus STS ini?')">
                                @csrf @method('DELETE')
                                <input type="hidden" name="nosts" value="{{ $row->nosts }}">
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:var(--muted); padding:24px;">Belum ada STS.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="sts-modal" class="modal-backdrop"><div class="modal-box" style="max-width:640px;"><div class="modal-head"><h2>Buat STS / Bend-17 Baru</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('sts-modal')">✕</button></div>
    <form method="POST" action="{{ route('realisasi.sts.store') }}" class="form-grid">@csrf
        <div class="field"><label>Tanggal STS</label><input name="tglsts" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
        <div class="field"><label>Bank Tujuan</label><input name="bank" class="input" required value="BPD KALBAR"></div>
        <div class="field col-span-2"><label>No. Rekening Kas Daerah</label><input name="norek" class="input" required value="1001.002345.01"></div>
        <div class="field col-span-2"><label>Pilih SSPD yang Disetorkan (opsional, pilih satu atau lebih)</label>
            <div style="max-height:170px; overflow-y:auto; border:1px solid var(--line); border-radius:12px; padding:8px; display:flex; flex-direction:column; gap:5px;">
                @foreach($recentSspd as $sp)
                    <label style="display:flex; align-items:center; justify-content:space-between; font-size:12.5px;">
                        <span><input type="checkbox" name="sspd_ids[]" value="{{ $sp->id }}"> <strong>{{ $sp->no_sspd }}</strong> — {{ $sp->nama_perusahaan }}</span>
                        <span>{{ \App\Support\FormatHelper::rupiah($sp->total_setoran) }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="field"><label>Atau Nominal Manual (jika tidak centang SSPD)</label><input name="jumlah" type="number" class="input" value="0"></div>
        <div class="field"><label>Uraian</label><input name="uraian" class="input" value="Penyetoran Pendapatan Daerah"></div>
        <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
            <button type="button" class="btn" onclick="ClarvoUI.closeModal('sts-modal')">Batal</button>
            <button type="submit" class="btn btn-primary">Terbitkan STS</button>
        </div>
    </form>
</div></div>
@endsection
