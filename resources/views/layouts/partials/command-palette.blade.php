<div id="clarvo-cmd-modal" class="modal-backdrop">
    <div class="modal-box" style="max-width: 580px;">
        <div class="modal-head">
            <h2>Navigasi Cepat (⌘K)</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('clarvo-cmd-modal')">✕</button>
        </div>
        <input id="clarvo-cmd-input" type="text" class="input" placeholder="Ketik nama modul, SPTPD, SKPD, SSPD, Master…" autocomplete="off">
        <div id="clarvo-cmd-results" style="margin-top: 12px; display: flex; flex-direction: column; gap: 4px; max-height: 340px; overflow-y: auto;">
            <a href="{{ route('dashboard') }}" data-cmd-item class="popover-item"><span>Overview Dashboard PAD</span><span class="badge badge-muted">Home</span></a>
            <a href="{{ route('pendaftaran.register.index') }}" data-cmd-item class="popover-item"><span>Pendaftaran — Data Register WP</span><span class="badge badge-info">C1</span></a>
            <a href="{{ route('pendaftaran.pemilik.index') }}" data-cmd-item class="popover-item"><span>Pendaftaran — Identitas Pemilik</span><span class="badge badge-info">C2</span></a>
            <a href="{{ route('pendaftaran.perusahaan.index') }}" data-cmd-item class="popover-item"><span>Pendaftaran — Usaha / NPWPD</span><span class="badge badge-info">C3</span></a>
            <a href="{{ route('pendaftaran.pengukuhan.index') }}" data-cmd-item class="popover-item"><span>Pendaftaran — Surat Pengukuhan</span><span class="badge badge-info">C4</span></a>
            <a href="{{ route('pendataan.sptpd.all') }}" data-cmd-item class="popover-item"><span>Pendataan — Semua SPTPD (9 Pajak)</span><span class="badge badge-good">D</span></a>
            @foreach(\App\Services\SptpdRegistry::all() as $kode => $meta)
                <a href="{{ route('pendataan.sptpd.index', $kode) }}" data-cmd-item class="popover-item"><span>SPTPD {{ $meta['label'] }}</span><span class="badge badge-muted">{{ $kode }}</span></a>
            @endforeach
            <a href="{{ route('penetapan.nota.index') }}" data-cmd-item class="popover-item"><span>Penetapan — Nota Hitung Pajak (NHP)</span><span class="badge badge-warn">E1</span></a>
            <a href="{{ route('penetapan.skpd.index') }}" data-cmd-item class="popover-item"><span>Penetapan — SKPD &amp; ID Billing</span><span class="badge badge-warn">E2</span></a>
            <a href="{{ route('pembayaran.sspd.index') }}" data-cmd-item class="popover-item"><span>Pembayaran — Surat Setoran Pajak (SSPD)</span><span class="badge badge-good">F1</span></a>
            <a href="{{ route('penagihan.stpd.index') }}" data-cmd-item class="popover-item"><span>Penagihan — Surat Tagihan Pajak (STPD)</span><span class="badge badge-warn">H2</span></a>
            <a href="{{ route('penagihan.ketetapan.index', 'skpdkb') }}" data-cmd-item class="popover-item"><span>Penagihan — SKPDKB / KBT / LB / N</span><span class="badge badge-warn">H3</span></a>
            <a href="{{ route('penagihan.teguran.index') }}" data-cmd-item class="popover-item"><span>Penagihan — Surat Teguran I–III</span><span class="badge badge-bad">H1</span></a>
            <a href="{{ route('penagihan.paksa.index') }}" data-cmd-item class="popover-item"><span>Penagihan — Surat Paksa</span><span class="badge badge-bad">H5</span></a>
            <a href="{{ route('penagihan.fiskal.index') }}" data-cmd-item class="popover-item"><span>Fiskal Pajak Reklame</span><span class="badge badge-info">F7</span></a>
            <a href="{{ route('retribusi.ssrd.index') }}" data-cmd-item class="popover-item"><span>Retribusi — SPTRD / SKRD / SSRD</span><span class="badge badge-good">F6</span></a>
            <a href="{{ route('realisasi.sts.index') }}" data-cmd-item class="popover-item"><span>Realisasi — STS / Bend-17 &amp; RKA</span><span class="badge badge-info">Y2</span></a>
            <a href="{{ route('laporan.index') }}" data-cmd-item class="popover-item"><span>Laporan &amp; Ekspor Excel / Cetak PDF</span><span class="badge badge-good">I</span></a>
            <a href="{{ route('master.resource', 'rekening') }}" data-cmd-item class="popover-item"><span>Master — Kode Rekening &amp; Tarif</span><span class="badge badge-muted">B10</span></a>
            <a href="{{ route('master.resource', 'target-pajak') }}" data-cmd-item class="popover-item"><span>Master — Target Pajak Daerah</span><span class="badge badge-muted">B18</span></a>
            <a href="{{ route('master.groups.index') }}" data-cmd-item class="popover-item"><span>Master — User Group &amp; Hak Akses</span><span class="badge badge-muted">B3</span></a>
            <a href="{{ route('master.users.index') }}" data-cmd-item class="popover-item"><span>Master — User Account</span><span class="badge badge-muted">B7</span></a>
            <a href="{{ route('settings.appearance') }}" data-cmd-item class="popover-item"><span>Pengaturan — Tampilan Clarvo (Dark/Glass/Palette)</span><span class="badge badge-muted">UI</span></a>
            <a href="{{ route('settings.api-docs') }}" data-cmd-item class="popover-item"><span>Pengaturan — Dokumentasi REST API &amp; Sanctum Token</span><span class="badge badge-muted">API</span></a>
        </div>
    </div>
</div>
