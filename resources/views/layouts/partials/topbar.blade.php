@php
    $user = $clarvoShell['user'] ?? auth()->user();
    $roleName = $clarvoShell['roleName'] ?? 'Operator';
    $notifCount = $clarvoShell['notifCount'] ?? 0;
    $pendingReg = $clarvoShell['pendingRegisterCount'] ?? 0;
    $unpaidSkpd = $clarvoShell['unpaidSkpdCount'] ?? 0;
    $initials = collect(explode(' ', trim($user->nama ?? $user->username ?? 'AD')))->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
@endphp

<header class="top">
    <div class="crumb">
        <span class="crumb-root">SIMPATDA Sanggau</span>
        <span>›</span>
        <span class="crumb-current">@yield('breadcrumb', 'Overview')</span>
    </div>

    <div class="top-actions">
        <button type="button" class="search-trigger" data-open-cmd>
            <span>Cari NPWPD, SKPD, menu…</span>
            <span class="kbd">⌘K</span>
        </button>

        <div class="dropdown-wrap">
            <button type="button" class="btn btn-primary btn-sm" data-popover-btn="pop-quick-create">
                + Baru
            </button>
            <div id="pop-quick-create" class="popover">
                <a href="{{ route('pendaftaran.register.create') }}" class="popover-item">Pendaftaran WP Baru <span>→</span></a>
                <a href="{{ route('pendataan.sptpd.create', 'HTL') }}" class="popover-item">Input SPTPD Hotel <span>→</span></a>
                <a href="{{ route('pendataan.sptpd.create', 'RES') }}" class="popover-item">Input SPTPD Restoran <span>→</span></a>
                <a href="{{ route('penetapan.nota.create') }}" class="popover-item">Buat Nota Hitung (NHP) <span>→</span></a>
                <a href="{{ route('penetapan.skpd.create') }}" class="popover-item">Terbitkan SKPD <span>→</span></a>
                <a href="{{ route('pembayaran.sspd.create') }}" class="popover-item">Terima Pembayaran SSPD <span>→</span></a>
            </div>
        </div>

        <div class="util-pill">
            <div class="dropdown-wrap">
                <button type="button" class="icon-btn" data-popover-btn="pop-notif" title="Notifikasi Tugas">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    @if($notifCount > 0)<span class="unread-dot"></span>@endif
                </button>
                <div id="pop-notif" class="popover">
                    <div style="padding: 6px 10px; font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase;">Menunggu Tindak Lanjut</div>
                    <a href="{{ route('pendaftaran.register.index') }}" class="popover-item">
                        <span>Register WP Pending</span>
                        <span class="badge badge-warn">{{ $pendingReg }}</span>
                    </a>
                    <a href="{{ route('penetapan.skpd.index') }}" class="popover-item">
                        <span>SKPD Belum Bayar</span>
                        <span class="badge badge-info">{{ $unpaidSkpd }}</span>
                    </a>
                </div>
            </div>

            <button type="button" class="icon-btn" data-theme-toggle title="Ubah Mode Gelap / Terang">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
            </button>

            <a href="{{ route('settings.appearance') }}" class="icon-btn" title="Tampilan Clarvo">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            </a>

            <div class="dropdown-wrap">
                <button type="button" class="user-chip" data-popover-btn="pop-user">
                    <span class="avatar">{{ $initials }}</span>
                    <span>{{ $user->nama ?? $user->username ?? 'Admin' }}</span>
                </button>
                <div id="pop-user" class="popover">
                    <div style="padding: 8px 10px; border-bottom: 1px solid var(--line); margin-bottom: 6px;">
                        <div style="font-weight: 700; font-size: 13px;">{{ $user->nama ?? $user->username }}</div>
                        <div style="font-size: 11px; color: var(--muted);">{{ $roleName }} · {{ $user->username }}</div>
                    </div>
                    <a href="{{ route('settings.appearance') }}" class="popover-item">Tampilan Clarvo</a>
                    <a href="{{ route('settings.api-docs') }}" class="popover-item">REST API &amp; Token</a>
                    <form method="POST" action="{{ route('logout') }}" style="margin-top: 4px;">
                        @csrf
                        <button type="submit" class="popover-item" style="color: var(--bad);">Keluar (Sign out)</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
