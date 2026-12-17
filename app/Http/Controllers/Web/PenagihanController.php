<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\FiskalReklame;
use App\Models\IdentitasPerusahaan;
use App\Models\MasterTandaTangan;
use App\Models\Skpd;
use App\Models\Skpdkb;
use App\Models\Skpdkbt;
use App\Models\Skpdlb;
use App\Models\Skpdn;
use App\Models\Sspd;
use App\Models\Stpd;
use App\Models\SuratPaksa;
use App\Models\SuratTegur;
use App\Models\SuratTegur2;
use App\Models\SuratTegur3;
use App\Models\SuratTegur4;
use App\Services\PenagihanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenagihanController extends Controller
{
    public function __construct(
        private readonly PenagihanService $penagihan
    ) {
    }

    // === STPD ===
    public function stpdIndex(Request $request): View
    {
        return view('penagihan.stpd', [
            'unpaidSkpd' => Skpd::select('id', 'no_skpd', 'nama', 'jumlah')->where('status', 0)->orderByDesc('id')->limit(50)->get(),
            'search' => trim((string) $request->get('q', '')),
        ]);
    }

    public function stpdStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_skpd' => ['required', 'string', 'exists:skpd,no_skpd'],
            'tanggal' => ['required', 'date'],
            'tanggal_tempo' => ['required', 'date'],
            'jumlah' => ['nullable', 'numeric', 'min:0'],
            'ket' => ['nullable', 'string'],
        ]);
        $stpd = $this->penagihan->createStpd($data, $request->user()->username);

        return redirect()->route('penagihan.stpd.index')->with('success', "STPD {$stpd->no_stpd} berhasil diterbitkan.");
    }

    public function stpdPrint(int $id): View
    {
        $stpd = Stpd::with('children')->findOrFail($id);
        $ttd = MasterTandaTangan::first();

        return view('penagihan.stpd-print', compact('stpd', 'ttd'));
    }

    public function stpdDestroy(int $id): RedirectResponse
    {
        $stpd = Stpd::findOrFail($id);
        $stpd->children()->delete();
        $stpd->delete();

        return redirect()->route('penagihan.stpd.index')->with('success', 'STPD dihapus.');
    }

    // === Ketetapan Lanjutan (SKPDKB, SKPDKBT, SKPDLB, SKPDN) ===
    public function ketetapanIndex(Request $request, string $jenis = 'skpdkb'): View
    {
        $jenis = strtolower($jenis);
        abort_unless(in_array($jenis, ['skpdkb', 'skpdkbt', 'skpdlb', 'skpdn'], true), 404);

        return view('penagihan.ketetapan-lanjutan', [
            'jenis' => $jenis,
            'companies' => IdentitasPerusahaan::select('npwpd_perusahaan', 'nama_perusahaan')->orderByDesc('id')->limit(100)->get(),
        ]);
    }

    public function ketetapanStore(Request $request, string $jenis): RedirectResponse
    {
        $data = $request->validate([
            'npwpd' => ['required', 'string'],
            'tgl' => ['required', 'date'],
            'tgl_tempo' => ['required', 'date'],
            'kode_sptpd' => ['nullable', 'string'],
            'dasar_pengenaan' => ['required', 'numeric', 'min:0'],
            'setoran' => ['nullable', 'numeric', 'min:0'],
            'kenaikan' => ['nullable', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'bunga' => ['nullable', 'numeric', 'min:0'],
            'kompensasi' => ['nullable', 'numeric', 'min:0'],
            'no_skpd' => ['nullable', 'string'],
            'no_sspd' => ['nullable', 'string'],
            'sk_bupati' => ['nullable', 'string'],
        ]);

        $this->penagihan->createKetetapanLanjutan($jenis, $data, $request->user()->username);

        return redirect()->route('penagihan.ketetapan.index', $jenis)->with('success', strtoupper($jenis) . ' berhasil diterbitkan.');
    }

    public function ketetapanDestroy(string $jenis, int $id): RedirectResponse
    {
        match (strtolower($jenis)) {
            'skpdkb' => Skpdkb::findOrFail($id)->delete(),
            'skpdkbt' => Skpdkbt::findOrFail($id)->delete(),
            'skpdlb' => Skpdlb::findOrFail($id)->delete(),
            'skpdn' => Skpdn::findOrFail($id)->delete(),
            default => abort(404),
        };

        return redirect()->route('penagihan.ketetapan.index', $jenis)->with('success', 'Data ketetapan dihapus.');
    }

    // === Surat Pemberitahuan & Teguran I–III ===
    public function teguranIndex(Request $request): View
    {
        $level = (int) $request->get('level', 1);
        abort_unless(in_array($level, [0, 1, 2, 3], true), 404);

        return view('penagihan.teguran', [
            'level' => $level,
            'unpaidSkpd' => Skpd::select('id', 'no_skpd', 'nama', 'jumlah')->where('status', 0)->orderByDesc('id')->limit(50)->get(),
            'companies' => IdentitasPerusahaan::select('npwpd_perusahaan', 'nama_perusahaan')->orderByDesc('id')->limit(100)->get(),
        ]);
    }

    public function teguranStore(Request $request, int $level): RedirectResponse
    {
        $rules = ['tgl_surat' => ['required', 'date'], 'kewajiban' => ['nullable', 'string']];
        if ($level === 0) {
            $rules['npwpd'] = ['required', 'string'];
            $rules['jenis_pajak'] = ['nullable', 'string'];
        } else {
            $rules['no_skpd'] = ['required', 'string', 'exists:skpd,no_skpd'];
            $rules['denda'] = ['nullable', 'numeric', 'min:0'];
        }
        $data = $request->validate($rules);
        $teg = $this->penagihan->createTeguran($level, array_merge($request->all(), $data), $request->user()->username);

        return redirect()->route('penagihan.teguran.index', ['level' => $level])
            ->with('success', "Surat {$teg->no_teguran} berhasil diterbitkan.");
    }

    public function teguranPrint(int $level, int $id): View
    {
        $surat = match ($level) {
            0 => SuratTegur::findOrFail($id),
            1 => SuratTegur2::findOrFail($id),
            2 => SuratTegur3::findOrFail($id),
            3 => SuratTegur4::findOrFail($id),
            default => abort(404),
        };
        $ttd = MasterTandaTangan::first();

        return view('penagihan.teguran-print', compact('surat', 'level', 'ttd'));
    }

    public function teguranDestroy(int $level, int $id): RedirectResponse
    {
        match ($level) {
            0 => SuratTegur::findOrFail($id)->delete(),
            1 => SuratTegur2::findOrFail($id)->delete(),
            2 => SuratTegur3::findOrFail($id)->delete(),
            3 => SuratTegur4::findOrFail($id)->delete(),
            default => abort(404),
        };

        return redirect()->route('penagihan.teguran.index', ['level' => $level])->with('success', 'Surat teguran dihapus.');
    }

    // === Surat Paksa ===
    public function paksaIndex(): View
    {
        return view('penagihan.surat-paksa', [
            'unpaidSkpd' => Skpd::select('id', 'no_skpd', 'nama', 'jumlah')->where('status', 0)->orderByDesc('id')->limit(50)->get(),
            'tegurans' => SuratTegur2::select('id_surat_tegur', 'no_teguran', 'nama_wp')->orderByDesc('id_surat_tegur')->limit(50)->get(),
        ]);
    }

    public function paksaStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'no_sk' => ['required', 'string'],
            'no_surat_tegur' => ['required', 'string'],
            'penerima' => ['required', 'string'],
            'alamat_penerima' => ['required', 'string'],
            'biaya_harian' => ['nullable', 'numeric'],
            'biaya_perjalanan' => ['nullable', 'numeric'],
            'keterangan' => ['nullable', 'string'],
        ]);
        $sp = $this->penagihan->createSuratPaksa($data, $request->user()->username);

        return redirect()->route('penagihan.paksa.index')->with('success', "Surat Paksa {$sp->nomor} diterbitkan.");
    }

    public function paksaPrint(int $id): View
    {
        $surat = SuratPaksa::findOrFail($id);
        $ttd = MasterTandaTangan::first();

        return view('penagihan.surat-paksa-print', compact('surat', 'ttd'));
    }

    public function paksaDestroy(int $id): RedirectResponse
    {
        SuratPaksa::findOrFail($id)->delete();

        return redirect()->route('penagihan.paksa.index')->with('success', 'Surat Paksa dihapus.');
    }

    // === Fiskal Reklame ===
    public function fiskalIndex(): View
    {
        return view('penagihan.fiskal-reklame', [
            'paidReklameSspd' => Sspd::select('id', 'no_sspd', 'nama_perusahaan', 'setoran')->where('kode_pajak', 'REK')->orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function fiskalStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'no_sspd' => ['required', 'string', 'exists:sspd,no_sspd'],
            'ttd' => ['nullable', 'string'],
        ]);
        $f = $this->penagihan->createFiskalReklame($data, $request->user()->username);

        return redirect()->route('penagihan.fiskal.index')->with('success', "Fiskal Reklame {$f->no_fiskal} diterbitkan.");
    }

    public function fiskalPrint(int $id): View
    {
        $fiskal = FiskalReklame::findOrFail($id);

        return view('penagihan.fiskal-reklame-print', compact('fiskal'));
    }

    public function fiskalDestroy(int $id): RedirectResponse
    {
        FiskalReklame::findOrFail($id)->delete();

        return redirect()->route('penagihan.fiskal.index')->with('success', 'Fiskal Reklame dihapus.');
    }
}
