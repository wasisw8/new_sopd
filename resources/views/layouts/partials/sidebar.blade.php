@php
    $user = $clarvoShell['user'] ?? auth()->user();
    $goalPct = $clarvoShell['goalPct'] ?? 0;
    $realisasi = \App\Support\FormatHelper::rupiah($clarvoShell['realisasiTotal'] ?? 0, true);
    $target = \App\Support\FormatHelper::rupiah($clarvoShell['targetTotal'] ?? 0, true);
@endphp

<aside class="side">
    <div class="brand-row">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-mark" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5"/>
                    <path d="M2 12l10 5 10-5"/>
                </svg>
            </span>
            <span class="brand-text">
                <span class="brand-name">Clarvo</span>
                <span class="brand-sub">SIMPATDA Sanggau</span>
            </span>
        </a>
        <button id="clarvo-fold-btn" class="fold-btn" type="button" title="Lipat / Buka Sidebar">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 18l-6-6 6-6"/></svg>
        </button>
    </div>

    <div class="ws-pill">
        <span class="ws-dot"></span>
        <span class="ws-label">Bapenda · {{ date('Y') }}</span>
    </div>

    <div class="nav-section-label">Menu Utama</div>

    <nav class="nav-list" aria-label="Navigasi SIMPATDA">
        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="3" width="7" height="9" rx="2"/><rect x="14" y="3" width="7" height="5" rx="2"/><rect x="14" y="12" width="7" height="9" rx="2"/><rect x="3" y="16" width="7" height="5" rx="2"/></svg>
            <span class="nav-label">Overview</span>
        </a>

        @if($user && $user->hasMenuPermission('C'))
        <div class="nav-group {{ request()->is('pendaftaran*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('pendaftaran*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6M23 11h-6"/></svg>
                <span class="nav-label">Pendaftaran WP</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('pendaftaran.register.index') }}" class="nav-sub-link {{ request()->routeIs('pendaftaran.register.*') ? 'is-active' : '' }}">Data Register</a>
                <a href="{{ route('pendaftaran.pemilik.index') }}" class="nav-sub-link {{ request()->routeIs('pendaftaran.pemilik.*') ? 'is-active' : '' }}">Identitas Pemilik</a>
                <a href="{{ route('pendaftaran.perusahaan.index') }}" class="nav-sub-link {{ request()->routeIs('pendaftaran.perusahaan.*') ? 'is-active' : '' }}">Usaha / NPWPD</a>
                <a href="{{ route('pendaftaran.pengukuhan.index') }}" class="nav-sub-link {{ request()->routeIs('pendaftaran.pengukuhan.*') ? 'is-active' : '' }}">Surat Pengukuhan</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('D'))
        <div class="nav-group {{ request()->is('pendataan*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('pendataan*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                <span class="nav-label">Pendataan SPTPD</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('pendataan.sptpd.all') }}" class="nav-sub-link {{ request()->routeIs('pendataan.sptpd.all') ? 'is-active' : '' }}">Semua SPTPD</a>
                @foreach(\App\Services\SptpdRegistry::all() as $kode => $meta)
                    <a href="{{ route('pendataan.sptpd.index', $kode) }}" class="nav-sub-link {{ request()->is('pendataan/sptpd/' . $kode . '*') ? 'is-active' : '' }}">{{ $meta['short'] }}</a>
                @endforeach
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('E'))
        <div class="nav-group {{ request()->is('penetapan*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('penetapan*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span class="nav-label">Penetapan Pajak</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('penetapan.nota.index') }}" class="nav-sub-link {{ request()->routeIs('penetapan.nota.*') ? 'is-active' : '' }}">Nota Hitung (NHP)</a>
                <a href="{{ route('penetapan.skpd.index') }}" class="nav-sub-link {{ request()->routeIs('penetapan.skpd.*') ? 'is-active' : '' }}">SKPD &amp; Billing</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('F'))
        <div class="nav-group {{ request()->is('pembayaran*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('pembayaran*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                <span class="nav-label">Pembayaran SSPD</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('pembayaran.sspd.index') }}" class="nav-sub-link {{ request()->routeIs('pembayaran.sspd.index') ? 'is-active' : '' }}">Daftar Setoran</a>
                <a href="{{ route('pembayaran.sspd.create') }}" class="nav-sub-link {{ request()->routeIs('pembayaran.sspd.create') ? 'is-active' : '' }}">Catat Pembayaran</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('H'))
        <div class="nav-group {{ request()->is('penagihan*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('penagihan*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <span class="nav-label">Penagihan &amp; KB</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('penagihan.stpd.index') }}" class="nav-sub-link {{ request()->routeIs('penagihan.stpd.*') ? 'is-active' : '' }}">STPD</a>
                <a href="{{ route('penagihan.ketetapan.index', 'skpdkb') }}" class="nav-sub-link {{ request()->is('penagihan/ketetapan*') ? 'is-active' : '' }}">SKPDKB / KBT / LB / N</a>
                <a href="{{ route('penagihan.teguran.index') }}" class="nav-sub-link {{ request()->routeIs('penagihan.teguran.*') ? 'is-active' : '' }}">Surat Teguran I–III</a>
                <a href="{{ route('penagihan.paksa.index') }}" class="nav-sub-link {{ request()->routeIs('penagihan.paksa.*') ? 'is-active' : '' }}">Surat Paksa</a>
                <a href="{{ route('penagihan.fiskal.index') }}" class="nav-sub-link {{ request()->routeIs('penagihan.fiskal.*') ? 'is-active' : '' }}">Fiskal Reklame</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('F'))
        <div class="nav-group {{ request()->is('retribusi*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('retribusi*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span class="nav-label">Retribusi Daerah</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('retribusi.sptrd.index') }}" class="nav-sub-link {{ request()->routeIs('retribusi.sptrd.*') ? 'is-active' : '' }}">SPTRD</a>
                <a href="{{ route('retribusi.skrd.index') }}" class="nav-sub-link {{ request()->routeIs('retribusi.skrd.*') ? 'is-active' : '' }}">SKRD</a>
                <a href="{{ route('retribusi.ssrd.index') }}" class="nav-sub-link {{ request()->routeIs('retribusi.ssrd.*') ? 'is-active' : '' }}">SSRD</a>
                <a href="{{ route('retribusi.master.index') }}" class="nav-sub-link {{ request()->routeIs('retribusi.master.*') ? 'is-active' : '' }}">Pasar &amp; Tarif</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('Y'))
        <div class="nav-group {{ request()->is('realisasi*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('realisasi*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span class="nav-label">Realisasi &amp; STS</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('realisasi.anggaran.index') }}" class="nav-sub-link {{ request()->routeIs('realisasi.anggaran.*') ? 'is-active' : '' }}">Anggaran (RKA)</a>
                <a href="{{ route('realisasi.sts.index') }}" class="nav-sub-link {{ request()->routeIs('realisasi.sts.*') ? 'is-active' : '' }}">STS / Bend-17</a>
            </div>
        </div>
        @endif

        @if($user && $user->hasMenuPermission('I'))
        <a href="{{ route('laporan.index') }}" class="nav-item {{ request()->is('laporan*') ? 'is-active' : '' }}">
            <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            <span class="nav-label">Laporan &amp; Ekspor</span>
        </a>
        @endif

        @if($user && $user->hasMenuPermission('B'))
        <div class="nav-group {{ request()->is('master*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('master*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                <span class="nav-label">Master Data</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('master.resource', 'rekening') }}" class="nav-sub-link {{ request()->is('master/rekening*') ? 'is-active' : '' }}">Master Rekening</a>
                <a href="{{ route('master.resource', 'target-pajak') }}" class="nav-sub-link {{ request()->is('master/target-pajak*') ? 'is-active' : '' }}">Target Pajak</a>
                <a href="{{ route('master.resource', 'kecamatan') }}" class="nav-sub-link {{ request()->is('master/kecamatan*') ? 'is-active' : '' }}">Kecamatan</a>
                <a href="{{ route('master.resource', 'kelurahan') }}" class="nav-sub-link {{ request()->is('master/kelurahan*') ? 'is-active' : '' }}">Kelurahan / Desa</a>
                <a href="{{ route('master.resource', 'tanda-tangan') }}" class="nav-sub-link {{ request()->is('master/tanda-tangan*') ? 'is-active' : '' }}">Pejabat TTD</a>
                <a href="{{ route('master.groups.index') }}" class="nav-sub-link {{ request()->is('master/groups*') ? 'is-active' : '' }}">User Group (RBAC)</a>
                <a href="{{ route('master.users.index') }}" class="nav-sub-link {{ request()->is('master/users*') ? 'is-active' : '' }}">User Account</a>
            </div>
        </div>
        @endif

        <div class="nav-group {{ request()->is('settings*') ? 'is-open' : '' }}">
            <button type="button" data-nav-toggle class="nav-item {{ request()->is('settings*') ? 'is-active' : '' }}">
                <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span class="nav-label">Pengaturan &amp; API</span>
                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="nav-sub">
                <a href="{{ route('settings.appearance') }}" class="nav-sub-link {{ request()->routeIs('settings.appearance') ? 'is-active' : '' }}">Tampilan Clarvo</a>
                <a href="{{ route('settings.api-docs') }}" class="nav-sub-link {{ request()->routeIs('settings.api-docs') ? 'is-active' : '' }}">REST API &amp; Token</a>
            </div>
        </div>
    </nav>

    <div class="side-goal">
        <div class="side-goal-top">
            <span>Target PAD {{ date('Y') }}</span>
            <span>{{ $goalPct }}%</span>
        </div>
        <div class="side-goal-val">{{ $realisasi }} / {{ $target }}</div>
        <div class="side-goal-bar">
            <div class="side-goal-fill" style="width: {{ $goalPct }}%;"></div>
        </div>
    </div>
</aside>
