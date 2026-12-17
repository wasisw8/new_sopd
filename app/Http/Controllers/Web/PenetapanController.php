<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MasterTandaTangan;
use App\Models\NotaHitung;
use App\Models\Skpd;
use App\Models\Sptpd;
use App\Services\AssessmentService;
use App\Services\SptpdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenetapanController extends Controller
{
    public function __construct(
        private readonly AssessmentService $assessment,
        private readonly SptpdService $sptpdService
    ) {
    }

    // === Nota Hitung Pajak (NHP) ===
    public function notaIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $query = NotaHitung::with('children')->orderByDesc('id');
        if ($search !== '') {
            $query->where('no_nota', 'like', "%{$search}%")
                ->orWhere('sptpd', 'like', "%{$search}%")
                ->orWhere('npwpd', 'like', "%{$search}%")
                ->orWhere('nama_perusahaan', 'like', "%{$search}%");
        }

        return view('penetapan.nota-index', [
            'rows' => $query->paginate(15)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function notaCreate(Request $request): View
    {
        $unassessedSptpd = Sptpd::with(['perusahaan', 'children'])
            ->where('status', 0)
            ->orderByDesc('created')
            ->limit(100)
            ->get();

        $selected = null;
        if ($request->filled('sptpd')) {
            $selected = $this->sptpdService->getDetailForNota((string) $request->get('sptpd'));
        }

        return view('penetapan.nota-create', [
            'sptpds' => $unassessedSptpd,
            'selected' => $selected,
        ]);
    }

    public function notaStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sptpd' => ['required', 'string', 'exists:sptpd,no_sptpd'],
            'tgl' => ['required', 'date'],
            'tgl_tempo' => ['required', 'date'],
            'dp' => ['required', 'numeric', 'min:0'],
            'tarif' => ['required', 'numeric', 'min:0'],
            'kenaikan' => ['nullable', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'kompensasi' => ['nullable', 'numeric', 'min:0'],
            'bunga' => ['nullable', 'numeric', 'min:0'],
            'ket_nhp' => ['nullable', 'string'],
        ]);

        $nota = $this->assessment->createNotaHitung($data, $request->user()->username);

        return redirect()->route('penetapan.nota.index')
            ->with('success', "Nota Hitung {$nota->no_nota} berhasil dibuat.");
    }

    public function notaDestroy(int $id): RedirectResponse
    {
        $this->assessment->deleteNotaHitung($id);

        return redirect()->route('penetapan.nota.index')->with('success', 'Nota Hitung dihapus.');
    }

    // === SKPD ===
    public function skpdIndex(Request $request): View
    {
        $search = trim((string) $request->get('q', ''));
        $status = $request->get('status', '');

        $query = Skpd::with('children')->orderByDesc('id');
        if ($status !== '' && in_array($status, ['0', '1'], true)) {
            $query->where('status', (int) $status);
        }
        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('no_skpd', 'like', "%{$search}%")
                    ->orWhere('nota_hitung', 'like', "%{$search}%")
                    ->orWhere('npwpd', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('id_billing', 'like', "%{$search}%");
            });
        }

        return view('penetapan.skpd-index', [
            'rows' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function skpdCreate(Request $request): View
    {
        $pendingNotas = NotaHitung::with('children')->where('status', 0)->orderByDesc('id')->limit(100)->get();
        $selectedNota = null;
        if ($request->filled('nota')) {
            $selectedNota = NotaHitung::with('children')->where('no_nota', $request->get('nota'))->first();
        }

        return view('penetapan.skpd-create', [
            'notas' => $pendingNotas,
            'selectedNota' => $selectedNota,
            'ttds' => MasterTandaTangan::orderBy('status_jabatan')->get(),
        ]);
    }

    public function skpdStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nota_hitung' => ['required', 'string', 'exists:nota_hitung,no_nota'],
            'tgl' => ['required', 'date'],
            'tgl_jth_tempo' => ['required', 'date'],
            'id_ttd' => ['nullable', 'string'],
            'ket_skpd' => ['nullable', 'string'],
        ]);

        $skpd = $this->assessment->createSkpd($data, $request->user()->username);

        return redirect()->route('penetapan.skpd.index')
            ->with('success', "SKPD {$skpd->no_skpd} diterbitkan (ID Billing: {$skpd->id_billing}).");
    }

    public function skpdPrint(int $id): View
    {
        $skpd = Skpd::with('children')->findOrFail($id);
        $ttd = MasterTandaTangan::find($skpd->id_ttd) ?? MasterTandaTangan::first();

        return view('penetapan.skpd-print', compact('skpd', 'ttd'));
    }

    public function skpdDestroy(int $id): RedirectResponse
    {
        $this->assessment->deleteSkpd($id);

        return redirect()->route('penetapan.skpd.index')->with('success', 'SKPD berhasil dihapus.');
    }
}
