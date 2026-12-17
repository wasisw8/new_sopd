@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
<div class="auth-shell">
    <div class="auth-split">
        <section class="auth-left">
            <div style="display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="brand-mark">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                    </span>
                    <div>
                        <div style="font-weight:800; font-size:17px;">Clarvo · SIMPATDA</div>
                        <div style="font-size:12px; opacity:0.75;">Kabupaten Sanggau</div>
                    </div>
                </div>
                <button type="button" class="icon-btn" data-theme-toggle style="color:#fff; border:1px solid rgba(255,255,255,0.2);">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
                </button>
            </div>

            <div>
                <div style="display:inline-flex; align-items:center; gap:7px; padding:5px 12px; border-radius:999px; background:rgba(255,255,255,0.12); font-size:12px; font-weight:700; margin-bottom:14px;">
                    <span class="ws-dot"></span> Bapenda Sanggau · Laravel 10 + REST API
                </div>
                <h1 style="margin:0; font-size:32px; font-weight:800; letter-spacing:-0.03em; line-height:1.15;">
                    Sistem Pengelolaan Pajak Daerah Terpadu
                </h1>
                <p style="margin:12px 0 0; opacity:0.8; font-size:14.5px; max-width:42ch;">
                    Kelola Pendaftaran Wajib Pajak, 9 jenis SPTPD, Nota Hitung, SKPD &amp; ID Billing, serta penerimaan SSPD secara real-time.
                </p>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; position:relative; z-index:1;">
                <div style="padding:14px; border-radius:16px; background:rgba(255,255,255,0.09); border:1px solid rgba(255,255,255,0.14);">
                    <div style="font-size:11.5px; opacity:0.75;">Jenis Pajak Aktif</div>
                    <div style="font-size:22px; font-weight:800; margin-top:4px;">9 Pajak Daerah</div>
                </div>
                <div style="padding:14px; border-radius:16px; background:rgba(255,255,255,0.09); border:1px solid rgba(255,255,255,0.14);">
                    <div style="font-size:11.5px; opacity:0.75;">Integrasi Bank &amp; POS</div>
                    <div style="font-size:22px; font-weight:800; margin-top:4px;">REST Sanctum</div>
                </div>
            </div>
        </section>

        <section class="auth-right">
            <h2 style="margin:0; font-size:26px; font-weight:800; letter-spacing:-0.02em;">Selamat datang kembali</h2>
            <p style="margin:6px 0 22px; color:var(--muted); font-size:14px;">
                Masuk menggunakan akun operator SIMPATDA Anda (mendukung hash modern &amp; akun legacy).
            </p>

            @if($errors->any())
                <div class="alert alert-bad" style="margin-bottom:16px;">
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-good" style="margin-bottom:16px;">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" style="display:flex; flex-direction:column; gap:14px;">
                @csrf
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" class="input" value="{{ old('username') }}" placeholder="contoh: admin" required autofocus>
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div style="position:relative;">
                        <input id="password" name="password" type="password" class="input" placeholder="••••••••" required style="padding-right:64px;">
                        <button type="button" onclick="const p=document.getElementById('password'); p.type=p.type==='password'?'text':'password'; this.textContent=p.type==='password'?'Lihat':'Tutup';"
                                style="position:absolute; right:8px; top:50%; transform:translateY(-50%); border:none; background:var(--card-2); padding:4px 10px; border-radius:999px; font-size:11.5px; font-weight:700; cursor:pointer;">
                            Lihat
                        </button>
                    </div>
                </div>

                <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:var(--muted); cursor:pointer;">
                    <input type="checkbox" name="remember" value="1"> Ingat sesi saya
                </label>

                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px; font-size:15px; margin-top:4px;">
                    Masuk ke Dashboard
                </button>
            </form>

            <div style="margin-top:20px; padding:12px 14px; border-radius:14px; background:var(--card-2); font-size:12px; color:var(--muted);">
                <strong>Akun Demo Seeder:</strong><br>
                Admin: <code>admin</code> / <code>admin123</code> · Pendataan: <code>operator</code> / <code>operator123</code> · Bendahara: <code>bendahara</code> / <code>bendahara123</code>
            </div>
        </section>
    </div>
</div>
@endsection
