<nav class="mobile-nav" aria-label="Navigasi Mobile">
    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}">Overview</a>
    <a href="{{ route('pendaftaran.perusahaan.index') }}" class="{{ request()->is('pendaftaran*') ? 'is-active' : '' }}">WP</a>
    <a href="{{ route('pendataan.sptpd.all') }}" class="{{ request()->is('pendataan*') ? 'is-active' : '' }}">SPTPD</a>
    <a href="{{ route('penetapan.skpd.index') }}" class="{{ request()->is('penetapan*') ? 'is-active' : '' }}">SKPD</a>
    <a href="{{ route('pembayaran.sspd.index') }}" class="{{ request()->is('pembayaran*') ? 'is-active' : '' }}">SSPD</a>
</nav>
