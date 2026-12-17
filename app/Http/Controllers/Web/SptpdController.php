<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPerusahaan;
use App\Models\Kecamatan;
use App\Models\MasterRekening;
use App\Services\SptpdRegistry;
use App\Services\SptpdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SptpdController extends Controller
{
    public function __construct(
        private readonly SptpdService $sptpdService
    ) {
    }

    public function all(Request $request): View
    {
        $kode = strtoupper((string) $request->get('kode', ''));
        $search = trim((string) $request->get('q', ''));

        return view('pendataan.all', [
            'rows' => $this->sptpdService->listAll($kode ?: null, $search ?: null),
            'types' => SptpdRegistry::all(),
            'activeKode' => $kode,
            'search' => $search,
        ]);
    }

    public function index(Request $request, string $kode): View
    {
        $kode = strtoupper($kode);
        $meta = SptpdRegistry::get($kode);
        $search = trim((string) $request->get('q', ''));

        return view('pendataan.index', [
            'kode' => $kode,
            'meta' => $meta,
            'types' => SptpdRegistry::all(),
            'rows' => $this->sptpdService->listByKode($kode, $search ?: null),
            'search' => $search,
        ]);
    }

    public function create(string $kode): View
    {
        $kode = strtoupper($kode);
        $meta = SptpdRegistry::get($kode);

        return view('pendataan.form', [
            'kode' => $kode,
            'meta' => $meta,
            'record' => null,
            'companies' => IdentitasPerusahaan::orderByDesc('id')->limit(100)->get(),
            'rekenings' => MasterRekening::where('jns_pajak', $meta['kode_pajak'])->orderBy('kd_rek')->get(),
            'kecamatan' => Kecamatan::orderBy('kode_kecamatan')->get(),
        ]);
    }

    public function store(Request $request, string $kode): RedirectResponse
    {
        $kode = strtoupper($kode);
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'nama_perusahaan' => ['required', 'string'],
            'alamat' => ['nullable', 'string'],
            'kd_rek' => ['nullable', 'string'],
            'tgl_diterima' => ['required', 'date'],
            'masa_pajak1' => ['required', 'date'],
            'masa_pajak2' => ['required', 'date'],
            'omset' => ['nullable', 'numeric', 'min:0'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'jml_bayar' => ['nullable', 'numeric', 'min:0'],
            'cara_hitung' => ['nullable', 'integer'],
            'kls_kamar' => ['nullable', 'string'],
            'jml_kamar' => ['nullable', 'string'],
            'tarif_kamar' => ['nullable', 'numeric'],
            'meja' => ['nullable', 'integer'],
            'kursi' => ['nullable', 'integer'],
            'judul' => ['nullable', 'string'],
            'panjang' => ['nullable', 'numeric'],
            'lebar' => ['nullable', 'numeric'],
            'sisi' => ['nullable', 'integer'],
            'unit' => ['nullable', 'integer'],
            'nsl' => ['nullable', 'numeric'],
            'tarif_satuan' => ['nullable', 'numeric'],
            'lokasi' => ['nullable', 'string'],
            'daya_listrik' => ['nullable', 'string'],
            'pemakaian' => ['nullable', 'numeric'],
            'tarif_kwh' => ['nullable', 'numeric'],
            'volume' => ['nullable', 'numeric'],
            'harga_pasar' => ['nullable', 'numeric'],
            'harga_dasar' => ['nullable', 'numeric'],
            'tarif_minerba' => ['nullable', 'numeric'],
            'kecamatan' => ['nullable', 'string'],
            'vol' => ['nullable', 'numeric'],
            'harga_jual' => ['nullable', 'numeric'],
            'hrg_mobil' => ['nullable', 'numeric'],
            'hrg_motor' => ['nullable', 'numeric'],
            'luas_area' => ['nullable', 'numeric'],
            'jml_ruangan' => ['nullable', 'integer'],
            'jml_biasa' => ['nullable', 'integer'],
        ]);

        $record = $this->sptpdService->create($kode, $data, $request->user()->username);

        return redirect()->route('pendataan.sptpd.index', $kode)
            ->with('success', "SPTPD {$record->no_sptpd} berhasil disimpan.");
    }

    public function edit(string $kode, int $id): View
    {
        $kode = strtoupper($kode);
        $meta = SptpdRegistry::get($kode);
        $record = $this->sptpdService->findById($kode, $id);

        return view('pendataan.form', [
            'kode' => $kode,
            'meta' => $meta,
            'record' => $record,
            'companies' => IdentitasPerusahaan::orderByDesc('id')->limit(100)->get(),
            'rekenings' => MasterRekening::where('jns_pajak', $meta['kode_pajak'])->orderBy('kd_rek')->get(),
            'kecamatan' => Kecamatan::orderBy('kode_kecamatan')->get(),
        ]);
    }

    public function update(Request $request, string $kode, int $id): RedirectResponse
    {
        $kode = strtoupper($kode);
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'nama_perusahaan' => ['required', 'string'],
            'alamat' => ['nullable', 'string'],
            'kd_rek' => ['nullable', 'string'],
            'tgl_diterima' => ['required', 'date'],
            'masa_pajak1' => ['required', 'date'],
            'masa_pajak2' => ['required', 'date'],
            'omset' => ['nullable', 'numeric', 'min:0'],
            'tarif' => ['nullable', 'numeric', 'min:0'],
            'jml_bayar' => ['nullable', 'numeric', 'min:0'],
            'cara_hitung' => ['nullable', 'integer'],
        ]);

        $record = $this->sptpdService->update($kode, $id, $data, $request->user()->username);

        return redirect()->route('pendataan.sptpd.index', $kode)
            ->with('success', "SPTPD {$record->no_sptpd} berhasil diperbarui.");
    }

    public function destroy(string $kode, int $id): RedirectResponse
    {
        $kode = strtoupper($kode);
        $this->sptpdService->delete($kode, $id);

        return redirect()->route('pendataan.sptpd.index', $kode)
            ->with('success', 'Data SPTPD berhasil dihapus.');
    }
}
