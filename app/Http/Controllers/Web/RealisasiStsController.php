<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Hsts;
use App\Models\Sspd;
use App\Models\Trdrka;
use App\Services\RealisasiStsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RealisasiStsController extends Controller
{
    public function __construct(
        private readonly RealisasiStsService $stsService
    ) {
    }

    public function anggaranIndex(): View
    {
        return view('realisasi.anggaran', [
            'rows' => Trdrka::orderByDesc('id')->paginate(15),
        ]);
    }

    public function anggaranStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_trdrka' => ['required', 'string'],
            'kd_kegiatan' => ['required', 'string'],
            'nm_kegiatan' => ['required', 'string'],
            'kd_rek5' => ['required', 'string'],
            'nm_rek5' => ['required', 'string'],
            'nilai' => ['required', 'numeric', 'min:0'],
            'nilai_ubah' => ['nullable', 'numeric', 'min:0'],
            'sumber' => ['nullable', 'string'],
        ]);

        Trdrka::create(array_merge($data, [
            'kd_skpd' => '4.04.01',
            'nm_skpd' => 'Bapenda Kab. Sanggau',
            'nilai_ubah' => $data['nilai_ubah'] ?? $data['nilai'],
            'sumber' => $data['sumber'] ?? 'PAD',
            'input' => now()->toDateString(),
        ]));

        return redirect()->route('realisasi.anggaran.index')->with('success', 'Data RKA berhasil ditambahkan.');
    }

    public function anggaranDestroy(int $id): RedirectResponse
    {
        Trdrka::findOrFail($id)->delete();

        return redirect()->route('realisasi.anggaran.index')->with('success', 'Data RKA dihapus.');
    }

    public function stsIndex(): View
    {
        return view('realisasi.sts', [
            'rows' => Hsts::with('details')->orderByDesc('tglsts')->paginate(15),
            'recentSspd' => Sspd::orderByDesc('id')->limit(30)->get(),
        ]);
    }

    public function stsStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tglsts' => ['required', 'date'],
            'bank' => ['required', 'string'],
            'norek' => ['required', 'string'],
            'sspd_ids' => ['nullable', 'array'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
            'uraian' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $sts = $this->stsService->createSts($data);

        return redirect()->route('realisasi.sts.index')->with('success', "STS {$sts->nosts} berhasil dibuat.");
    }

    public function stsPrint(Request $request): View
    {
        $nosts = (string) $request->query('nosts', '');
        $sts = Hsts::with('details')->where('nosts', $nosts)->firstOrFail();

        return view('realisasi.sts-print', compact('sts'));
    }

    public function stsDestroy(Request $request): RedirectResponse
    {
        $this->stsService->deleteSts((string) $request->input('nosts', ''));

        return redirect()->route('realisasi.sts.index')->with('success', 'STS berhasil dihapus.');
    }
}
