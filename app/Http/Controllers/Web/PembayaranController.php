<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\MasterTandaTangan;
use App\Models\Skpd;
use App\Models\Sspd;
use App\Services\PaymentService;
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
        $search = trim((string) $request->get('q', ''));
        $channel = $request->get('channel', '');

        $query = Sspd::with('details')->orderByDesc('id');
        if ($channel === '2') {
            $query->whereIn(\Illuminate\Support\Facades\DB::raw('UPPER(pembayaran)'), ['2', 'BANK']);
        } elseif ($channel === '1') {
            $query->whereIn(\Illuminate\Support\Facades\DB::raw('UPPER(pembayaran)'), ['1', 'BKP', 'LOKET']);
        }
        if ($search !== '') {
            $query->where(function ($w) use ($search) {
                $w->where('no_sspd', 'like', "%{$search}%")
                    ->orWhere('nomor', 'like', "%{$search}%")
                    ->orWhere('npwpd', 'like', "%{$search}%")
                    ->orWhere('nama_perusahaan', 'like', "%{$search}%")
                    ->orWhere('id_billing', 'like', "%{$search}%");
            });
        }

        return view('pembayaran.sspd-index', [
            'rows' => $query->paginate(15)->withQueryString(),
            'search' => $search,
            'channel' => $channel,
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
            'ttds' => MasterTandaTangan::orderBy('status_jabatan')->get(),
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
