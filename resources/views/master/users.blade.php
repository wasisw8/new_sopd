@extends('layouts.clarvo')

@section('title', 'User Account')
@section('breadcrumb', 'Master / User Account')

@section('content')
<div class="page-head">
    <div>
        <h1>User Account (`admin`)</h1>
        <p class="page-sub">Server-side DataTable untuk manajemen akun petugas Bapenda.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('user-create-modal')">+ Tambah Akun</button>
    </div>
</div>

<div class="card">
    <div id="dt-users"></div>
</div>

<div id="user-create-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head"><h2>Tambah Akun Petugas</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('user-create-modal')">✕</button></div>
        <form method="POST" action="{{ route('master.users.store') }}" class="form-grid">
            @csrf
            <div class="field"><label>Username</label><input name="username" class="input" required></div>
            <div class="field"><label>Nama Lengkap</label><input name="nama" class="input" required></div>
            <div class="field"><label>NIP</label><input name="nip" class="input"></div>
            <div class="field"><label>Bagian</label><input name="bagian" class="input"></div>
            <div class="field"><label>Group Modul</label>
                <select name="id_modul" class="input" required>
                    @foreach($groups as $g)<option value="{{ $g->id_modul }}">{{ $g->nm_modul }}</option>@endforeach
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
        <div class="modal-head"><h2>Edit Akun Petugas</h2><button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('user-edit-modal')">✕</button></div>
        <form id="user-edit-form" method="POST" class="form-grid">
            @csrf @method('PUT')
            <div class="field"><label>Nama Lengkap</label><input id="ue_nama" name="nama" class="input" required></div>
            <div class="field"><label>NIP</label><input id="ue_nip" name="nip" class="input"></div>
            <div class="field"><label>Bagian</label><input id="ue_bagian" name="bagian" class="input"></div>
            <div class="field"><label>Group Modul</label>
                <select id="ue_modul" name="id_modul" class="input" required>
                    @foreach($groups as $g)<option value="{{ $g->id_modul }}">{{ $g->nm_modul }}</option>@endforeach
                </select>
            </div>
            <div class="field"><label>Status</label>
                <select id="ue_app" name="app" class="input"><option value="1">Aktif</option><option value="0">Nonaktif</option></select>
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
const userMap = {};
const currentUserId = @json(auth()->id());
function openUserEditById(id) {
    const u = userMap[id];
    if (!u) return;
    document.getElementById('user-edit-form').action = @json(url('master/users')) + '/' + u.id;
    document.getElementById('ue_nama').value = u.nama ?? '';
    document.getElementById('ue_nip').value = u.nip === '-' ? '' : (u.nip ?? '');
    document.getElementById('ue_bagian').value = u.bagian === '-' ? '' : (u.bagian ?? '');
    document.getElementById('ue_modul').value = u.id_modul ?? '1';
    document.getElementById('ue_app').value = u.app ?? '1';
    ClarvoUI.openModal('user-edit-modal');
}

ClarvoDataTable.mount('#dt-users', {
    url: @json(route('datatable.query', 'users')),
    defaultSort: { col: 'id', dir: 'asc' },
    initialQuery: @json($search),
    searchPlaceholder: 'Cari username / nama / NIP…',
    columns: [
        { label: 'Username', sort: 'username', render: r => { userMap[r.id] = r; return `<strong>${ClarvoDataTable.esc(r.username)}</strong>`; } },
        { label: 'Nama / NIP', sort: 'nama', render: r => `${ClarvoDataTable.esc(r.nama)}<div style="font-size:11px; color:var(--muted);">${ClarvoDataTable.esc(r.nip)}</div>` },
        { label: 'Group', render: r => `<span class="badge badge-info">${ClarvoDataTable.esc(r.role)}</span>` },
        { label: 'Bagian', field: 'bagian' },
        { label: 'Status', render: r => `<span class="badge ${r.app === 1 ? 'badge-good' : 'badge-bad'}">${r.app === 1 ? 'Aktif' : 'Nonaktif'}</span>` },
        { label: 'Aksi', align: 'right', nowrap: true, render: r => `<button type="button" class="btn btn-sm" onclick="openUserEditById(${r.id})">Edit</button> ` + (r.id !== currentUserId ? ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus akun ini?') : '') }
    ]
});
</script>
@endpush
