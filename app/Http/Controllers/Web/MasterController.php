<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\JenisUsaha;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\MasterRekening;
use App\Models\MasterSptpd;
use App\Models\MasterTandaTangan;
use App\Models\MenuByModul;
use App\Models\MenuModul;
use App\Models\TargetPajak;
use App\Models\TarifReklame;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class MasterController extends Controller
{
    private function resourceConfig(string $resource): array
    {
        $configs = [
            'kecamatan' => [
                'title' => 'Master Kecamatan',
                'model' => Kecamatan::class,
                'pk' => 'id',
                'orderBy' => 'kode_kecamatan',
                'searchCols' => ['kode_kecamatan', 'nama_kecamatan'],
                'columns' => [
                    'kode_kecamatan' => ['label' => 'Kode Kecamatan', 'type' => 'text', 'required' => true],
                    'nama_kecamatan' => ['label' => 'Nama Kecamatan', 'type' => 'text', 'required' => true],
                ],
            ],
            'kelurahan' => [
                'title' => 'Master Kelurahan / Desa',
                'model' => Kelurahan::class,
                'pk' => 'id',
                'orderBy' => 'kode_kelurahan',
                'searchCols' => ['kode_kelurahan', 'nama_kelurahan', 'kode_kecamatan'],
                'columns' => [
                    'kode_kecamatan' => ['label' => 'Kode Kecamatan', 'type' => 'text', 'required' => true],
                    'kode_kelurahan' => ['label' => 'Kode Kelurahan', 'type' => 'text', 'required' => true],
                    'nama_kelurahan' => ['label' => 'Nama Kelurahan / Desa', 'type' => 'text', 'required' => true],
                ],
            ],
            'rekening' => [
                'title' => 'Master Rekening & Tarif Pajak',
                'model' => MasterRekening::class,
                'pk' => 'id',
                'orderBy' => 'kd_rek',
                'searchCols' => ['kd_rek', 'nm_rek', 'jns_pajak'],
                'columns' => [
                    'kd_rek' => ['label' => 'Kode Rekening', 'type' => 'text', 'required' => true],
                    'nm_rek' => ['label' => 'Nama Rekening', 'type' => 'text', 'required' => true],
                    'jns_pajak' => ['label' => 'Kode Jenis (01..09)', 'type' => 'text', 'required' => true],
                    'tarif_pajak' => ['label' => 'Tarif Pajak (%)', 'type' => 'number', 'required' => true],
                    'status_aktif' => ['label' => 'Aktif (1/0)', 'type' => 'number', 'required' => false],
                ],
            ],
            'sptpd' => [
                'title' => 'Master Jenis SPTPD',
                'model' => MasterSptpd::class,
                'pk' => 'id',
                'orderBy' => 'id',
                'searchCols' => ['kode_sptpd', 'nama_sptpd', 'kode_tbp'],
                'columns' => [
                    'kode_sptpd' => ['label' => 'Kode SPTPD', 'type' => 'text', 'required' => true],
                    'nama_sptpd' => ['label' => 'Nama Jenis Pajak', 'type' => 'text', 'required' => true],
                    'kode_tbp' => ['label' => 'Kode TBP', 'type' => 'text', 'required' => false],
                    'kode_pajak' => ['label' => 'Kode Pajak', 'type' => 'text', 'required' => false],
                ],
            ],
            'jenis-usaha' => [
                'title' => 'Master Jenis Usaha',
                'model' => JenisUsaha::class,
                'pk' => 'id_usaha',
                'orderBy' => 'kd_jns',
                'searchCols' => ['kd_jns', 'nm_usaha'],
                'columns' => [
                    'kd_jns' => ['label' => 'Kode Jenis', 'type' => 'text', 'required' => true],
                    'nm_usaha' => ['label' => 'Nama Jenis Usaha', 'type' => 'text', 'required' => true],
                ],
            ],
            'tarif-reklame' => [
                'title' => 'Master Tarif Reklame',
                'model' => TarifReklame::class,
                'pk' => 'id',
                'orderBy' => 'id',
                'searchCols' => ['kd_rek_reklame', 'lokasi', 'waktu'],
                'columns' => [
                    'kd_rek_reklame' => ['label' => 'Kode Rekening', 'type' => 'text', 'required' => true],
                    'lokasi' => ['label' => 'Kawasan / Kelas Jalan', 'type' => 'text', 'required' => true],
                    'waktu' => ['label' => 'Masa (Tahunan/Bulanan)', 'type' => 'text', 'required' => true],
                    'tarif' => ['label' => 'Tarif Dasar (Rp)', 'type' => 'number', 'required' => true],
                    'nsl' => ['label' => 'NSL', 'type' => 'number', 'required' => false],
                ],
            ],
            'target-pajak' => [
                'title' => 'Master Target Pajak Daerah',
                'model' => TargetPajak::class,
                'pk' => 'id',
                'orderBy' => 'tahun',
                'searchCols' => ['jenis_pajak', 'nama_pajak'],
                'columns' => [
                    'jenis_pajak' => ['label' => 'Kode Pajak (HTL..WLT)', 'type' => 'text', 'required' => true],
                    'nama_pajak' => ['label' => 'Nama Pajak', 'type' => 'text', 'required' => true],
                    'tahun' => ['label' => 'Tahun Anggaran', 'type' => 'number', 'required' => true],
                    'target' => ['label' => 'Target APBD (Rp)', 'type' => 'number', 'required' => true],
                    'jml_wp' => ['label' => 'Jumlah WP', 'type' => 'number', 'required' => false],
                ],
            ],
            'tanda-tangan' => [
                'title' => 'Master Pejabat Tanda Tangan',
                'model' => MasterTandaTangan::class,
                'pk' => 'id',
                'orderBy' => 'status_jabatan',
                'searchCols' => ['nama_ttd', 'nip_ttd', 'jabatan_ttd'],
                'columns' => [
                    'nama_ttd' => ['label' => 'Nama Pejabat', 'type' => 'text', 'required' => true],
                    'nip_ttd' => ['label' => 'NIP', 'type' => 'text', 'required' => true],
                    'jabatan_ttd' => ['label' => 'Jabatan', 'type' => 'text', 'required' => true],
                    'status_jabatan' => ['label' => 'Level Jabatan (1..4)', 'type' => 'number', 'required' => false],
                ],
            ],
        ];

        abort_unless(isset($configs[$resource]), 404);

        return $configs[$resource];
    }

    public function index(Request $request, string $resource): View
    {
        $cfg = $this->resourceConfig($resource);
        $modelClass = $cfg['model'];
        $search = trim((string) $request->get('q', ''));

        $query = $modelClass::query()->orderBy($cfg['orderBy']);
        if ($search !== '') {
            $query->where(function ($w) use ($cfg, $search) {
                foreach ($cfg['searchCols'] as $col) {
                    $w->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        return view('master.resource', [
            'resource' => $resource,
            'cfg' => $cfg,
            'rows' => $query->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $cfg = $this->resourceConfig($resource);
        $rules = [];
        foreach ($cfg['columns'] as $col => $meta) {
            $rules[$col] = ($meta['required'] ?? false) ? ['required'] : ['nullable'];
        }
        $validated = $request->validate($rules);

        if ($resource === 'rekening') {
            $validated['author'] = $request->user()->username;
            $validated['created'] = now();
        } elseif ($resource === 'target-pajak') {
            $validated['apbd'] = $validated['target'];
            $validated['tgl_input'] = now()->toDateString();
        }

        $modelClass = $cfg['model'];
        $modelClass::create($validated);

        return redirect()->route('master.resource', $resource)->with('success', $cfg['title'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $cfg = $this->resourceConfig($resource);
        $rules = [];
        foreach ($cfg['columns'] as $col => $meta) {
            $rules[$col] = ($meta['required'] ?? false) ? ['required'] : ['nullable'];
        }
        $validated = $request->validate($rules);

        $modelClass = $cfg['model'];
        $record = $modelClass::findOrFail($id);
        $record->update($validated);

        return redirect()->route('master.resource', $resource)->with('success', $cfg['title'] . ' berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $cfg = $this->resourceConfig($resource);
        $modelClass = $cfg['model'];
        $modelClass::findOrFail($id)->delete();

        return redirect()->route('master.resource', $resource)->with('success', 'Data berhasil dihapus.');
    }

    // === User Groups (RBAC) ===
    public function groups(): View
    {
        return view('master.groups', [
            'groups' => MenuModul::orderBy('id_modul')->get(),
            'menus' => MenuByModul::where('display', 1)->orderBy('kode')->get(),
        ]);
    }

    public function storeGroup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nm_modul' => ['required', 'string', 'max:50'],
            'menus' => ['nullable', 'array'],
        ]);

        MenuModul::create([
            'nm_modul' => strtoupper($data['nm_modul']),
            'menu' => implode('|', $data['menus'] ?? ['A']),
            'author' => $request->user()->username,
        ]);

        return redirect()->route('master.groups.index')->with('success', 'User Group berhasil ditambahkan.');
    }

    public function updateGroup(Request $request, int $id): RedirectResponse
    {
        $data = $request->validate([
            'nm_modul' => ['required', 'string', 'max:50'],
            'menus' => ['nullable', 'array'],
        ]);

        $group = MenuModul::findOrFail($id);
        $group->update([
            'nm_modul' => strtoupper($data['nm_modul']),
            'menu' => implode('|', $data['menus'] ?? ['A']),
        ]);

        return redirect()->route('master.groups.index')->with('success', 'Hak akses group diperbarui.');
    }

    public function destroyGroup(int $id): RedirectResponse
    {
        MenuModul::findOrFail($id)->delete();

        return redirect()->route('master.groups.index')->with('success', 'User Group dihapus.');
    }

    // === User Accounts ===
    public function users(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = Admin::with('modul')->orderBy('id');
        if ($search !== '') {
            $query->where('username', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%");
        }

        return view('master.users', [
            'users' => $query->paginate(15)->withQueryString(),
            'groups' => MenuModul::orderBy('id_modul')->get(),
            'search' => $search,
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:admin,username'],
            'nama' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'telp' => ['nullable', 'string', 'max:20'],
            'nip' => ['nullable', 'string', 'max:25'],
            'bagian' => ['nullable', 'string', 'max:50'],
            'id_modul' => ['required'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        Admin::create([
            'username' => $data['username'],
            'nama' => $data['nama'],
            'email' => $data['email'] ?? null,
            'telp' => $data['telp'] ?? null,
            'nip' => $data['nip'] ?? null,
            'bagian' => $data['bagian'] ?? null,
            'id_modul' => (string) $data['id_modul'],
            'password' => Hash::make($data['password']),
            'app' => 1,
            'author' => $request->user()->username,
        ]);

        return redirect()->route('master.users.index')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function updateUser(Request $request, int $id): RedirectResponse
    {
        $admin = Admin::findOrFail($id);
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'telp' => ['nullable', 'string', 'max:20'],
            'nip' => ['nullable', 'string', 'max:25'],
            'bagian' => ['nullable', 'string', 'max:50'],
            'id_modul' => ['required'],
            'app' => ['required', 'integer'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $payload = [
            'nama' => $data['nama'],
            'email' => $data['email'] ?? null,
            'telp' => $data['telp'] ?? null,
            'nip' => $data['nip'] ?? null,
            'bagian' => $data['bagian'] ?? null,
            'id_modul' => (string) $data['id_modul'],
            'app' => $data['app'],
        ];
        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $admin->update($payload);

        return redirect()->route('master.users.index')->with('success', 'Akun pengguna diperbarui.');
    }

    public function destroyUser(int $id): RedirectResponse
    {
        if (auth()->id() === $id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang aktif digunakan.');
        }
        Admin::findOrFail($id)->delete();

        return redirect()->route('master.users.index')->with('success', 'Akun pengguna dihapus.');
    }
}
