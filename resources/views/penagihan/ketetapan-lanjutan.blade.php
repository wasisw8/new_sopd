@extends('layouts.clarvo')

@section('title', strtoupper($jenis))
@section('breadcrumb', 'Penagihan / ' . strtoupper($jenis))

@section('content')
@php
    $titles = [
        'skpdkb' => 'SKPD Kurang Bayar (SKPDKB)',
        'skpdkbt' => 'SKPD Kurang Bayar Tambahan (SKPDKBT)',
        'skpdlb' => 'SKPD Lebih Bayar (SKPDLB)',
        'skpdn' => 'SKPD Nihil (SKPDN)',
    ];
@endphp

<div class="page-head">
    <div>
        <h1>{{ $titles[$jenis] }}</h1>
        <p class="page-sub">Penetapan hasil pemeriksaan pajak daerah (kurang bayar, tambahan, lebih bayar, atau nihil).</p>
    </div>
    <div class="head-actions">
        <div class="seg-pills">
            @foreach($titles as $k => $lbl)
                <a href="{{ route('penagihan.ketetapan.index', $k) }}" class="seg-pill {{ $jenis === $k ? 'is-active' : '' }}">{{ strtoupper($k) }}</a>
            @endforeach
        </div>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('kb-modal')">+ Terbitkan {{ strtoupper($jenis) }}</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>Nomor Dokumen</th>
                    <th>NPWPD</th>
                    <th>Tanggal</th>
                    <th style="text-align:right;">Dasar / Pajak</th>
                    <th style="text-align:right;">Setoran</th>
                    <th style="text-align:right;">Nilai Ketetapan</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php
                        $noDoc = $row->no_skpdkb ?? $row->no_skpdkbt ?? $row->no_skpdlb ?? $row->no_skpdn;
                        $tglDoc = $row->tgl ?? $row->tanggal;
                        $dpDoc = $row->dasar_pengenaan ?? $row->dasar_pajak ?? $row->pajak_terhutang ?? 0;
                        $setDoc = $row->setoran ?? $row->jumlah_setoran ?? 0;
                        $valDoc = $row->total ?? $row->jumlah_lebih ?? $row->jumlah ?? $row->pokok ?? 0;
                    @endphp
                    <tr>
                        <td><strong>{{ $noDoc }}</strong></td>
                        <td>{{ $row->npwpd }}</td>
                        <td>{{ $tglDoc }}</td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($dpDoc) }}</td>
                        <td style="text-align:right;">{{ \App\Support\FormatHelper::rupiah($setDoc) }}</td>
                        <td style="text-align:right; font-weight:700;">{{ \App\Support\FormatHelper::rupiah($valDoc) }}</td>
                        <td style="text-align:right;">
                            <form method="POST" action="{{ route('penagihan.ketetapan.destroy', [$jenis, $row->id]) }}" style="display:inline;" onsubmit="return confirm('Hapus dokumen ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">Belum ada dokumen {{ strtoupper($jenis) }}.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="kb-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Terbitkan {{ strtoupper($jenis) }}</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('kb-modal')">✕</button></div>
        <form method="POST" action="{{ route('penagihan.ketetapan.store', $jenis) }}" class="form-grid">
            @csrf
            <div class="field col-span-2"><label>Wajib Pajak (NPWPD)</label>
                <select name="npwpd" class="input" required>
                    @foreach($companies as $c)
                        <option value="{{ $c->npwpd_perusahaan }}">{{ $c->npwpd_perusahaan }} — {{ $c->nama_perusahaan }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Tanggal Terbit</label><input name="tgl" type="date" class="input" required value="{{ date('Y-m-d') }}"></div>
            <div class="field"><label>Jatuh Tempo</label><input name="tgl_tempo" type="date" class="input" required value="{{ date('Y-m-d', strtotime('+30 days')) }}"></div>
            <div class="field"><label>Pajak Seharusnya / Terutang (Rp)</label><input name="dasar_pengenaan" type="number" class="input" required value="0"></div>
            <div class="field"><label>Setoran Telah Dibayar (Rp)</label><input name="setoran" type="number" class="input" value="0"></div>
            <div class="field"><label>Kenaikan / Sanksi (Rp)</label><input name="kenaikan" type="number" class="input" value="0"></div>
            <div class="field"><label>Denda / Bunga (Rp)</label><input name="denda" type="number" class="input" value="0"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('kb-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan {{ strtoupper($jenis) }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
