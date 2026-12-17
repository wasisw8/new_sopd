<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MasterTandaTangan;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Services\PaymentService;
use App\Services\SopdCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService
    ) {
    }

    public function index(Request $request): View
    {
        return view('pembayaran.sspd-index', [
            'search' => trim((string) $request->get('q', '')),
            'channel' => (string) $request->get('channel', ''),
        ]);
    }

    public function create(Request $request): View
    {
        $unpaidSkpd = Skpd::with('children')->where('status', 0)->orderByDesc('id')->limit(30)->get();
        $prefill = null;
        if ($request->filled('q')) {
            $results = $this->paymentService->lookupTagihan((string) $request->get('q'));
            $prefill = $results[0] ?? null;
        }

        return view('pembayaran.sspd-create', [
            'unpaidSkpd' => $unpaidSkpd,
            'prefill' => $prefill,
            'ttds' => SopdCache::tandaTangan(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor' => ['required', 'string'],
            'pembayaran' => ['required', 'in:1,2'],
            'tanggal' => ['required', 'date'],
            'ketetapan' => ['required', 'numeric', 'min:0'],
            'denda' => ['nullable', 'numeric', 'min:0'],
            'setoran' => ['nullable', 'numeric', 'min:0'],
            'kode_bank' => ['nullable', 'string'],
            'no_transaksi' => ['nullable', 'string'],
            'keterangan' => ['nullable', 'string'],
            'ttd_sspd' => ['nullable', 'integer'],
        ]);

        $sspd = $this->paymentService->recordSspd($data, $request->user()->username);

        return redirect()->route('pembayaran.sspd.index')
            ->with('success', "SSPD {$sspd->no_sspd} berhasil dicatat (Status Tagihan: LUNAS).");
    }

    public function print(int $id): View
    {
        $sspd = Sspd::with('details')->findOrFail($id);
        $ttd = MasterTandaTangan::find($sspd->ttd_sspd) ?? MasterTandaTangan::first();

        return view('pembayaran.sspd-print', compact('sspd', 'ttd'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->paymentService->voidSspd($id);

        return redirect()->route('pembayaran.sspd.index')->with('success', 'SSPD dibatalkan dan status tagihan dikembalikan ke Belum Bayar.');
    }
}
