@extends('layouts.clarvo')

@section('title', $cfg['title'])
@section('breadcrumb', 'Master / ' . $cfg['title'])

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $cfg['title'] }}</h1>
        <p class="page-sub">Server-side DataTable untuk referensi {{ strtolower($cfg['title']) }} SIMPATDA Kabupaten Sanggau.</p>
    </div>
    <div class="head-actions">
        <button type="button" class="btn btn-primary" onclick="openMasterCreate()">+ Tambah Data</button>
    </div>
</div>

<div class="card">
    <div id="dt-master"></div>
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
const colsMeta = @json($cfg['columns']);
const cols = Object.keys(colsMeta);
const masterMap = {};

function openMasterCreate() {
    document.getElementById('master-modal-title').textContent = 'Tambah {{ $cfg['title'] }}';
    document.getElementById('master-modal-form').action = storeUrl;
    document.getElementById('master-method').value = 'POST';
    cols.forEach(c => document.getElementById('m_' + c).value = '');
    ClarvoUI.openModal('master-modal');
}

function openMasterEditById(pk) {
    const row = masterMap[pk];
    if (!row) return;
    document.getElementById('master-modal-title').textContent = 'Edit {{ $cfg['title'] }}';
    document.getElementById('master-modal-form').action = updateBase + '/' + pk;
    document.getElementById('master-method').value = 'PUT';
    cols.forEach(c => document.getElementById('m_' + c).value = row[c] ?? '');
    ClarvoUI.openModal('master-modal');
}

const dtCols = cols.map((c, idx) => ({
    label: colsMeta[c].label,
    sort: c,
    render: r => {
        if (idx === 0) masterMap[r._pk] = r;
        return ClarvoDataTable.esc(r[c] ?? '');
    }
}));
dtCols.push({
    label: 'Aksi',
    align: 'right',
    nowrap: true,
    render: r => `<button type="button" class="btn btn-sm" onclick="openMasterEditById(${JSON.stringify(r._pk)})">Edit</button> ` + ClarvoDataTable.deleteBtn(r.delete_url, 'Hapus data ini?')
});

ClarvoDataTable.mount('#dt-master', {
    url: @json(route('datatable.query', 'master-' . $resource)),
    initialQuery: @json($search),
    searchPlaceholder: 'Cari {{ strtolower($cfg['title']) }}…',
    columns: dtCols
});
</script>
@endpush
