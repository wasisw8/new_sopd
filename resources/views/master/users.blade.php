@extends('layouts.clarvo')

@section('title', 'User Account')
@section('breadcrumb', 'Master / User Account')

@section('content')
<div class="page-head">
    <div>
        <h1>User Account (`admin`)</h1>
        <p class="page-sub">Kelola akun petugas Bapenda beserta group otoritas dan status aktif.</p>
    </div>
    <div class="head-actions">
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari username / nama…" style="width:210px;">
            <button type="submit" class="btn">Cari</button>
        </form>
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('user-create-modal')">+ Tambah Akun</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Nama / NIP</th>
                    <th>Group</th>
                    <th>Bagian</th>
                    <th>Status</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td><strong>{{ $u->username }}</strong></td>
                        <td>{{ $u->nama }}<div style="font-size:11px; color:var(--muted);">{{ $u->nip ?? '-' }}</div></td>
                        <td><span class="badge badge-info">{{ $u->modul?->nm_modul ?? $u->id_modul }}</span></td>
                        <td>{{ $u->bagian ?? '-' }}</td>
                        <td>
                            @if((int)$u->app === 1)
                                <span class="badge badge-good">Aktif</span>
                            @else
                                <span class="badge badge-bad">Nonaktif</span>
                            @endif
                        </td>
                        <td style="text-align:right; white-space:nowrap;">
                            <button type="button" class="btn btn-sm" onclick='openUserEdit(@json($u))'>Edit</button>
                            @if(auth()->id() !== $u->id)
                            <form method="POST" action="{{ route('master.users.destroy', $u->id) }}" style="display:inline;" onsubmit="return confirm('Hapus akun ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links('layouts.partials.pagination') }}
</div>

<div id="user-create-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Tambah Akun Petugas</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('user-create-modal')">✕</button>
        </div>
        <form method="POST" action="{{ route('master.users.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>Username</label><input name="username" class="input" required></div>
            <div class="field"><label>Nama Lengkap</label><input name="nama" class="input" required></div>
            <div class="field"><label>NIP</label><input name="nip" class="input"></div>
            <div class="field"><label>Bagian</label><input name="bagian" class="input"></div>
            <div class="field"><label>Group Modul</label>
                <select name="id_modul" class="input" required>
                    @foreach($groups as $g)
                        <option value="{{ $g->id_modul }}">{{ $g->nm_modul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Password (min. 6)</label><input name="password" type="password" class="input" required></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('user-create-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Akun</button>
            </div>
        </form>
    </div>
</div>

<div id="user-edit-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head">
            <h2>Edit Akun Petugas</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('user-edit-modal')">✕</button>
        </div>
        <form id="user-edit-form" method="POST" class="form-grid">
            @csrf @method('PUT')
            <div class="field"><label>Nama Lengkap</label><input id="ue_nama" name="nama" class="input" required></div>
            <div class="field"><label>NIP</label><input id="ue_nip" name="nip" class="input"></div>
            <div class="field"><label>Bagian</label><input id="ue_bagian" name="bagian" class="input"></div>
            <div class="field"><label>Group Modul</label>
                <select id="ue_modul" name="id_modul" class="input" required>
                    @foreach($groups as $g)
                        <option value="{{ $g->id_modul }}">{{ $g->nm_modul }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field"><label>Status</label>
                <select id="ue_app" name="app" class="input">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="field"><label>Password Baru (opsional)</label><input name="password" type="password" class="input" placeholder="Kosongkan jika tetap"></div>
            <div class="field col-span-2" style="flex-direction:row; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('user-edit-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openUserEdit(u) {
    document.getElementById('user-edit-form').action = @json(url('master/users')) + '/' + u.id;
    document.getElementById('ue_nama').value = u.nama ?? '';
    document.getElementById('ue_nip').value = u.nip ?? '';
    document.getElementById('ue_bagian').value = u.bagian ?? '';
    document.getElementById('ue_modul').value = u.id_modul ?? '1';
    document.getElementById('ue_app').value = u.app ?? '1';
    ClarvoUI.openModal('user-edit-modal');
}
</script>
@endpush
