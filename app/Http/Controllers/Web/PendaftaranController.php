<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPemilik;
use App\Models\IdentitasPerusahaan;
use App\Models\JenisUsaha;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\MasterSptpd;
use App\Models\Pengukuhan;
use App\Models\Register;
use App\Services\SopdNumberingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        private readonly SopdNumberingService $numbering
    ) {
    }

    // === 1. Register Calon WP ===
    public function registerIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $status = strtoupper((string) $request->get('status', ''));

        $query = Register::orderByDesc('id');
        if ($status !== '') {
            $query->where('status_laporan', $status);
        }
        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('no_daftar', 'like', "%{$search}%")
                    ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%");
            });
        }

        return view('pendaftaran.register', [
            'rows' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function registerCreate(): View
    {
        return view('pendaftaran.register-form', [
            'kecamatan' => Kecamatan::orderBy('kode_kecamatan')->get(),
            'kelurahan' => Kelurahan::orderBy('kode_kelurahan')->get(),
            'jenisUsaha' => JenisUsaha::orderBy('kd_jns')->get(),
            'masterSptpd' => MasterSptpd::orderBy('id')->get(),
        ]);
    }

    public function registerStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:100'],
            'alamat_perusahaan' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kelurahan' => ['required', 'string'],
            'telp' => ['nullable', 'string', 'max:30'],
            'nama_pemilik' => ['required', 'string', 'max:60'],
            'alamat_pemilik' => ['required', 'string'],
            'telp_pemilik' => ['nullable', 'string', 'max:30'],
            'jenis_usaha' => ['nullable', 'integer'],
            'jenis_pajak' => ['required', 'integer'],
            'perkiraan_omset' => ['nullable', 'numeric'],
        ]);

        $noDaftar = $this->numbering->generateNoDaftar();
        Register::create(array_merge($data, [
            'no_daftar' => $noDaftar,
            'kabupaten' => 'Sanggau',
            'kabupaten_pemilik' => 'Sanggau',
            'kecamatan_pemilik' => $data['kecamatan'],
            'kelurahan_pemilik' => $data['kelurahan'],
            'tgl_daftar' => now()->toDateString(),
            'status_laporan' => 'PENDING',
            'author' => $request->user()->username,
        ]));

        return redirect()->route('pendaftaran.register.index')->with('success', "Register {$noDaftar} berhasil disimpan.");
    }

    public function registerApprove(Request $request, int $id): RedirectResponse
    {
        $reg = Register::findOrFail($id);
        if ($reg->status_laporan === 'APPROVED') {
            return back()->with('error', 'Data register ini sudah disetujui sebelumnya.');
        }

        $result = DB::transaction(function () use ($reg, $request) {
            $npwpdPemilik = $reg->npwpd_pemilik ?: $this->numbering->generateNpwpdPemilik($reg->kecamatan, $reg->kelurahan);
            $pemilik = IdentitasPemilik::firstOrCreate(
                ['npwpd_pemilik' => $npwpdPemilik],
                [
                    'jns_identitas' => 'KTP',
                    'kewarganegaraan' => 'WNI',
                    'nama_pemilik' => $reg->nama_pemilik,
                    'alamat_pemilik' => $reg->alamat_pemilik,
                    'desa_kel2' => $reg->kelurahan_pemilik ?? $reg->kelurahan,
                    'kecamatan' => $reg->kecamatan_pemilik ?? $reg->kecamatan,
                    'kabupaten' => $reg->kabupaten_pemilik ?? 'Sanggau',
                    'hp' => $reg->telp_pemilik ?? $reg->telp,
                    'author' => $request->user()->username,
                    'status' => 1,
                ]
            );

            $npwpdPerusahaan = $this->numbering->generateNpwpdPerusahaan(
                (string) ($reg->jenis_pajak ?? '1'),
                $reg->kecamatan,
                $reg->kelurahan
            );

            $perusahaan = IdentitasPerusahaan::create([
                'npwpd_perusahaan' => $npwpdPerusahaan,
                'nama_perusahaan' => $reg->nama_perusahaan,
                'alamat_perusahaan' => $reg->alamat_perusahaan,
                'kelurahan' => $reg->kelurahan,
                'kecamatan' => $reg->kecamatan,
                'kabupaten' => $reg->kabupaten ?? 'Sanggau',
                'telp' => $reg->telp,
                'npwpd_pemilik' => $pemilik->npwpd_pemilik,
                'nama_pemilik' => $pemilik->nama_pemilik,
                'alamat_pemilik' => $pemilik->alamat_pemilik,
                'jenis_usaha' => $reg->jenis_usaha ?? $reg->jenis_pajak,
                'jenis_pajak' => $reg->jenis_pajak,
                'tgl_daftar' => now(),
                'terdaftar' => now()->toDateString(),
                'kode_kelurahan' => $reg->kelurahan,
                'kode_kecamatan' => $reg->kecamatan,
                'status_aktip' => 'AKTIF',
                'author' => $request->user()->username,
            ]);

            $reg->update([
                'npwpd_pemilik' => $pemilik->npwpd_pemilik,
                'status_laporan' => 'APPROVED',
            ]);

            return $perusahaan;
        });

        return redirect()->route('pendaftaran.perusahaan.index')
            ->with('success', "Register disetujui! NPWPD Perusahaan diterbitkan: {$result->npwpd_perusahaan}");
    }

    public function registerDestroy(int $id): RedirectResponse
    {
        Register::findOrFail($id)->delete();

        return redirect()->route('pendaftaran.register.index')->with('success', 'Data register dihapus.');
    }

    // === 2. Identitas Pemilik ===
    public function pemilikIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = IdentitasPemilik::orderByDesc('id');
        if ($search !== '') {
            $query->where('npwpd_pemilik', 'like', "%{$search}%")
                ->orWhere('nama_pemilik', 'like', "%{$search}%")
                ->orWhere('no_identitas', 'like', "%{$search}%");
        }

        return view('pendaftaran.pemilik', [
            'rows' => $query->paginate(15)->withQueryString(),
            'kecamatan' => Kecamatan::orderBy('kode_kecamatan')->get(),
            'kelurahan' => Kelurahan::orderBy('kode_kelurahan')->get(),
            'search' => $search,
        ]);
    }

    public function pemilikStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'jns_identitas' => ['required', 'string', 'max:20'],
            'no_identitas' => ['required', 'string', 'max:30'],
            'nama_pemilik' => ['required', 'string', 'max:60'],
            'alamat_pemilik' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'desa_kel2' => ['required', 'string'],
            'hp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:60'],
        ]);

        $npwpd = $this->numbering->generateNpwpdPemilik($data['kecamatan'], $data['desa_kel2']);
        IdentitasPemilik::create(array_merge($data, [
            'npwpd_pemilik' => $npwpd,
            'kewarganegaraan' => 'WNI',
            'kabupaten' => 'Sanggau',
            'status' => 1,
            'author' => $request->user()->username,
        ]));

        return redirect()->route('pendaftaran.pemilik.index')->with('success', "Pemilik terdaftar dengan NPWPD {$npwpd}.");
    }

    public function pemilikUpdate(Request $request, int $id): RedirectResponse
    {
        $pemilik = IdentitasPemilik::findOrFail($id);
        $data = $request->validate([
            'no_identitas' => ['required', 'string', 'max:30'],
            'nama_pemilik' => ['required', 'string', 'max:60'],
            'alamat_pemilik' => ['required', 'string'],
            'hp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:60'],
        ]);
        $pemilik->update($data);

        return redirect()->route('pendaftaran.pemilik.index')->with('success', 'Identitas pemilik diperbarui.');
    }

    public function pemilikDestroy(int $id): RedirectResponse
    {
        IdentitasPemilik::findOrFail($id)->delete();

        return redirect()->route('pendaftaran.pemilik.index')->with('success', 'Data pemilik dihapus.');
    }

    // === 3. Identitas Perusahaan (Wajib Pajak) ===
    public function perusahaanIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = IdentitasPerusahaan::orderByDesc('id');
        if ($search !== '') {
            $query->where('npwpd_perusahaan', 'like', "%{$search}%")
                ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                ->orWhere('nama_pemilik', 'like', "%{$search}%");
        }

        return view('pendaftaran.perusahaan', [
            'rows' => $query->paginate(15)->withQueryString(),
            'pemilikList' => IdentitasPemilik::orderByDesc('id')->limit(100)->get(),
            'kecamatan' => Kecamatan::orderBy('kode_kecamatan')->get(),
            'kelurahan' => Kelurahan::orderBy('kode_kelurahan')->get(),
            'masterSptpd' => MasterSptpd::orderBy('id')->get(),
            'search' => $search,
        ]);
    }

    public function perusahaanStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:100'],
            'alamat_perusahaan' => ['required', 'string'],
            'npwpd_pemilik' => ['required', 'string'],
            'kecamatan' => ['required', 'string'],
            'kelurahan' => ['required', 'string'],
            'jenis_pajak' => ['required', 'integer'],
            'telp' => ['nullable', 'string', 'max:30'],
            'surat_izin' => ['nullable', 'string', 'max:50'],
            'no_surat' => ['nullable', 'string', 'max:50'],
        ]);

        $pemilik = IdentitasPemilik::where('npwpd_pemilik', $data['npwpd_pemilik'])->first();
        $npwpd = $this->numbering->generateNpwpdPerusahaan(
            (string) $data['jenis_pajak'],
            $data['kecamatan'],
            $data['kelurahan']
        );

        IdentitasPerusahaan::create([
            'npwpd_perusahaan' => $npwpd,
            'nama_perusahaan' => $data['nama_perusahaan'],
            'alamat_perusahaan' => $data['alamat_perusahaan'],
            'kecamatan' => $data['kecamatan'],
            'kelurahan' => $data['kelurahan'],
            'kode_kecamatan' => $data['kecamatan'],
            'kode_kelurahan' => $data['kelurahan'],
            'kabupaten' => 'Sanggau',
            'telp' => $data['telp'] ?? null,
            'npwpd_pemilik' => $data['npwpd_pemilik'],
            'nama_pemilik' => $pemilik?->nama_pemilik,
            'alamat_pemilik' => $pemilik?->alamat_pemilik,
            'jenis_usaha' => $data['jenis_pajak'],
            'jenis_pajak' => $data['jenis_pajak'],
            'surat_izin' => $data['surat_izin'] ?? null,
            'no_surat' => $data['no_surat'] ?? null,
            'tgl_daftar' => now(),
            'terdaftar' => now()->toDateString(),
            'status_aktip' => 'AKTIF',
            'author' => $request->user()->username,
        ]);

        return redirect()->route('pendaftaran.perusahaan.index')->with('success', "Wajib Pajak baru diterbitkan: {$npwpd}.");
    }

    public function perusahaanUpdate(Request $request, int $id): RedirectResponse
    {
        $wp = IdentitasPerusahaan::findOrFail($id);
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:100'],
            'alamat_perusahaan' => ['required', 'string'],
            'telp' => ['nullable', 'string', 'max:30'],
            'status_aktip' => ['required', 'string'],
        ]);
        $wp->update($data);

        return redirect()->route('pendaftaran.perusahaan.index')->with('success', 'Data Wajib Pajak diperbarui.');
    }

    public function perusahaanDestroy(int $id): RedirectResponse
    {
        IdentitasPerusahaan::findOrFail($id)->delete();

        return redirect()->route('pendaftaran.perusahaan.index')->with('success', 'Data Wajib Pajak dihapus.');
    }

    // === 4. Surat Pengukuhan ===
    public function pengukuhanIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = Pengukuhan::orderByDesc('id');
        if ($search !== '') {
            $query->where('npwpd', 'like', "%{$search}%")
                ->orWhere('nama', 'like', "%{$search}%")
                ->orWhere('no_ukuh', 'like', "%{$search}%");
        }

        return view('pendaftaran.pengukuhan', [
            'rows' => $query->paginate(15)->withQueryString(),
            'companies' => IdentitasPerusahaan::orderByDesc('id')->limit(100)->get(),
            'search' => $search,
        ]);
    }

    public function pengukuhanStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'kewajiban' => ['required', 'string'],
        ]);

        $wp = IdentitasPerusahaan::where('npwpd_perusahaan', $data['npwpd'])->firstOrFail();
        $noUkuh = $this->numbering->generateNoUkuh();

        Pengukuhan::create([
            'npwpd' => $wp->npwpd_perusahaan,
            'nama' => $wp->nama_perusahaan,
            'alamat' => $wp->alamat_perusahaan,
            'jenis_usaha' => $wp->jenis_usaha,
            'kewajiban' => $data['kewajiban'],
            'no_ukuh' => $noUkuh,
            'author' => $request->user()->username,
        ]);

        return redirect()->route('pendaftaran.pengukuhan.index')->with('success', "Surat Pengukuhan No. {$noUkuh} diterbitkan.");
    }

    public function pengukuhanPrint(int $id): View
    {
        $ukuh = Pengukuhan::findOrFail($id);

        return view('pendaftaran.pengukuhan-print', compact('ukuh'));
    }

    public function pengukuhanDestroy(int $id): RedirectResponse
    {
        Pengukuhan::findOrFail($id)->delete();

        return redirect()->route('pendaftaran.pengukuhan.index')->with('success', 'Surat Pengukuhan dihapus.');
    }
}
