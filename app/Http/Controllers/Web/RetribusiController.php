<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\IdentitasPerusahaan;
use App\Models\LokasiPasar;
use App\Models\Skrd;
use App\Models\Sptrd;
use App\Models\Ssrd;
use App\Models\TarifRetribusi;
use App\Services\RetribusiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RetribusiController extends Controller
{
    public function __construct(
        private readonly RetribusiService $retribusi
    ) {
    }

    public function sptrdIndex(): View
    {
        return view('retribusi.sptrd', [
            'rows' => Sptrd::with('children')->orderByDesc('id')->paginate(15),
            'companies' => IdentitasPerusahaan::orderBy('nama_perusahaan')->limit(100)->get(),
        ]);
    }

    public function sptrdStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'kd_rek' => ['nullable', 'string'],
            'nm_rek' => ['nullable', 'string'],
        ]);
        $item = $this->retribusi->createSptrd($data, $request->user()->username);

        return redirect()->route('retribusi.sptrd.index')->with('success', "SPTRD {$item->no_sptrd} tersimpan.");
    }

    public function sptrdDestroy(int $id): RedirectResponse
    {
        $item = Sptrd::findOrFail($id);
        $item->children()->delete();
        $item->delete();

        return redirect()->route('retribusi.sptrd.index')->with('success', 'SPTRD dihapus.');
    }

    public function skrdIndex(): View
    {
        return view('retribusi.skrd', [
            'rows' => Skrd::with('children')->orderByDesc('id')->paginate(15),
            'pendingSptrd' => Sptrd::where('status', 0)->orderByDesc('id')->get(),
            'lokasiPasar' => LokasiPasar::orderBy('kode')->get(),
            'companies' => IdentitasPerusahaan::orderBy('nama_perusahaan')->limit(100)->get(),
        ]);
    }

    public function skrdStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_sptrd' => ['nullable', 'string'],
            'npwpd' => ['nullable', 'string'],
            'tgl' => ['required', 'date'],
            'tgl_jth_tempo' => ['required', 'date'],
            'lokasi_pasar' => ['nullable', 'string'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'keperluan' => ['nullable', 'string'],
        ]);
        $skrd = $this->retribusi->createSkrd($data, $request->user()->username);

        return redirect()->route('retribusi.skrd.index')->with('success', "SKRD {$skrd->no_skrd} diterbitkan.");
    }

    public function skrdPrint(int $id): View
    {
        $skrd = Skrd::with('children')->findOrFail($id);

        return view('retribusi.skrd-print', compact('skrd'));
    }

    public function skrdDestroy(int $id): RedirectResponse
    {
        $skrd = Skrd::findOrFail($id);
        $skrd->children()->delete();
        $skrd->delete();

        return redirect()->route('retribusi.skrd.index')->with('success', 'SKRD dihapus.');
    }

    public function ssrdIndex(): View
    {
        return view('retribusi.ssrd', [
            'rows' => Ssrd::with('details')->orderByDesc('id')->paginate(15),
            'unpaidSkrd' => Skrd::where('status', 0)->orderByDesc('id')->get(),
        ]);
    }

    public function ssrdStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'string', 'exists:skrd,no_skrd'],
            'pembayaran' => ['required', 'in:1,2'],
            'tanggal' => ['required', 'date'],
            'ketetapan' => ['required', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'setoran' => ['nullable', 'numeric', 'min:0'],
            'kode_bank' => ['nullable', 'string'],
        ]);
        $ssrd = $this->retribusi->recordSsrd($data, $request->user()->username);

        return redirect()->route('retribusi.ssrd.index')->with('success', "SSRD {$ssrd->no_ssrd} dicatat (LUNAS).");
    }

    public function ssrdPrint(int $id): View
    {
        $ssrd = Ssrd::with('details')->findOrFail($id);

        return view('retribusi.ssrd-print', compact('ssrd'));
    }

    public function ssrdDestroy(int $id): RedirectResponse
    {
        $this->retribusi->voidSsrd($id);

        return redirect()->route('retribusi.ssrd.index')->with('success', 'SSRD dibatalkan.');
    }

    public function masterIndex(): View
    {
        return view('retribusi.master', [
            'lokasi' => LokasiPasar::orderBy('kode')->get(),
            'tarif' => TarifRetribusi::orderBy('id_luas')->get(),
        ]);
    }

    public function storeLokasi(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:30'],
            'nm_lokasi' => ['required', 'string', 'max:200'],
            'tarif' => ['required', 'numeric', 'min:0'],
        ]);
        LokasiPasar::create($data);

        return redirect()->route('retribusi.master.index')->with('success', 'Lokasi pasar ditambahkan.');
    }

    public function storeTarif(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_luas' => ['required', 'string', 'max:10'],
            'nm_luas' => ['required', 'string', 'max:60'],
            'luas1' => ['required', 'numeric'],
            'luas2' => ['required', 'numeric'],
            'tarif' => ['required', 'numeric', 'min:0'],
        ]);
        TarifRetribusi::create($data);

        return redirect()->route('retribusi.master.index')->with('success', 'Tarif retribusi ditambahkan.');
    }
}
