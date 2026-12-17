@extends('layouts.clarvo')

@section('title', 'User Group (RBAC)')
@section('breadcrumb', 'Master / User Group')

@section('content')
<div class="page-head">
    <div>
        <h1>User Group &amp; Hak Akses Menu</h1>
        <p class="page-sub">Kelola peran pengguna (`menu_modul`) yang kompatibel dengan struktur RBAC SIMPATDA.</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="ClarvoUI.openModal('group-create-modal')">+ Tambah Group</button>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Modul / Group</th>
                    <th>Jumlah Menu Aktif</th>
                    <th>Pembuat</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($groups as $g)
                    @php $codes = $g->codes(); @endphp
                    <tr>
                        <td>{{ $g->id_modul }}</td>
                        <td><strong>{{ $g->nm_modul }}</strong></td>
                        <td><span class="badge badge-info">{{ count($codes) }} menu</span></td>
                        <td>{{ $g->author ?? '-' }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <button type="button" class="btn btn-sm" onclick='openGroupEdit(@json($g->id_modul), @json($g->nm_modul), @json($codes))'>Atur Menu</button>
                            @if($g->id_modul > 1)
                            <form method="POST" action="{{ route('master.groups.destroy', $g->id_modul) }}" style="display:inline;" onsubmit="return confirm('Hapus group ini?')">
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
</div>

<div id="group-create-modal" class="modal-backdrop">
    <div class="modal-box" style="max-width:640px;">
        <div class="modal-head">
            <h2>Tambah User Group</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('group-create-modal')">✕</button>
        </div>
        <form method="POST" action="{{ route('master.groups.store') }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div class="field">
                <label>Nama Group</label>
                <input name="nm_modul" type="text" class="input" required placeholder="contoh: KASI PENETAPAN">
            </div>
            <div class="field">
                <label>Hak Akses Menu</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; max-height:260px; overflow-y:auto; padding:8px; border:1px solid var(--line); border-radius:12px;">
                    @foreach($menus as $m)
                        <label style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                            <input type="checkbox" name="menus[]" value="{{ $m->kode }}" {{ $m->kode === 'A' ? 'checked' : '' }}>
                            <span><strong>{{ $m->kode }}</strong> · {{ $m->menu }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('group-create-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="group-edit-modal" class="modal-backdrop">
    <div class="modal-box" style="max-width:640px;">
        <div class="modal-head">
            <h2>Atur Hak Akses Menu</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('group-edit-modal')">✕</button>
        </div>
        <form id="group-edit-form" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            @csrf @method('PUT')
            <div class="field">
                <label>Nama Group</label>
                <input id="ge_nm" name="nm_modul" type="text" class="input" required>
            </div>
            <div class="field">
                <label>Hak Akses Menu</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:6px; max-height:260px; overflow-y:auto; padding:8px; border:1px solid var(--line); border-radius:12px;">
                    @foreach($menus as $m)
                        <label style="display:flex; align-items:center; gap:6px; font-size:12.5px;">
                            <input type="checkbox" class="ge-cb" name="menus[]" value="{{ $m->kode }}">
                            <span><strong>{{ $m->kode }}</strong> · {{ $m->menu }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('group-edit-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openGroupEdit(id, name, codes) {
    document.getElementById('group-edit-form').action = @json(url('master/groups')) + '/' + id;
    document.getElementById('ge_nm').value = name;
    document.querySelectorAll('.ge-cb').forEach(cb => {
        cb.checked = codes.includes(cb.value);
    });
    ClarvoUI.openModal('group-edit-modal');
}
</script>
@endpush
