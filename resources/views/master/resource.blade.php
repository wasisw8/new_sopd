@extends('layouts.clarvo')

@section('title', $cfg['title'])
@section('breadcrumb', 'Master / ' . $cfg['title'])

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $cfg['title'] }}</h1>
        <p class="page-sub">Kelola referensi {{ strtolower($cfg['title']) }} untuk SIMPATDA Kabupaten Sanggau.</p>
    </div>
    <div class="head-actions">
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="{{ $search }}" class="input" placeholder="Cari data…" style="width:220px;">
            <button type="submit" class="btn">Cari</button>
        </form>
        <button type="button" class="btn btn-primary" onclick="openMasterCreate()">+ Tambah Data</button>
    </div>
</div>

<div class="card">
    <div class="table-wrap">
        <table class="ctable">
            <thead>
                <tr>
                    @foreach($cfg['columns'] as $col => $meta)
                        <th>{{ $meta['label'] }}</th>
                    @endforeach
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php $pkVal = $row->{$cfg['pk']}; @endphp
                    <tr>
                        @foreach($cfg['columns'] as $col => $meta)
                            <td>{{ $row->{$col} }}</td>
                        @endforeach
                        <td style="text-align:right; white-space:nowrap;">
                            <button type="button" class="btn btn-sm" onclick='openMasterEdit(@json($pkVal), @json($row))'>Edit</button>
                            <form method="POST" action="{{ route('master.resource.destroy', [$resource, $pkVal]) }}" style="display:inline;" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($cfg['columns']) + 1 }}" style="text-align:center; color:var(--muted); padding:24px;">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $rows->links('layouts.partials.pagination') }}
</div>

<div id="master-modal" class="modal-backdrop">
    <div class="modal-box">
        <div class="modal-head">
            <h2 id="master-modal-title">Tambah {{ $cfg['title'] }}</h2>
            <button type="button" class="icon-btn" onclick="ClarvoUI.closeModal('master-modal')">✕</button>
        </div>
        <form id="master-modal-form" method="POST" action="{{ route('master.resource.store', $resource) }}" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <input type="hidden" name="_method" id="master-method" value="POST">
            @foreach($cfg['columns'] as $col => $meta)
                <div class="field">
                    <label for="m_{{ $col }}">{{ $meta['label'] }}</label>
                    <input id="m_{{ $col }}" name="{{ $col }}" type="{{ $meta['type'] }}" class="input" {{ ($meta['required'] ?? false) ? 'required' : '' }}>
                </div>
            @endforeach
            <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:6px;">
                <button type="button" class="btn" onclick="ClarvoUI.closeModal('master-modal')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const storeUrl = @json(route('master.resource.store', $resource));
const updateBase = @json(url('master/' . $resource));
const cols = @json(array_keys($cfg['columns']));

function openMasterCreate() {
    document.getElementById('master-modal-title').textContent = 'Tambah {{ $cfg['title'] }}';
    document.getElementById('master-modal-form').action = storeUrl;
    document.getElementById('master-method').value = 'POST';
    cols.forEach(c => document.getElementById('m_' + c).value = '');
    ClarvoUI.openModal('master-modal');
}

function openMasterEdit(id, row) {
    document.getElementById('master-modal-title').textContent = 'Edit {{ $cfg['title'] }}';
    document.getElementById('master-modal-form').action = updateBase + '/' + id;
    document.getElementById('master-method').value = 'PUT';
    cols.forEach(c => document.getElementById('m_' + c).value = row[c] ?? '');
    ClarvoUI.openModal('master-modal');
}
</script>
@endpush
