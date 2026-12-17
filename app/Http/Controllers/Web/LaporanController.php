<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Services\SptpdRegistry;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function __construct(
        private readonly ReportService $reports
    ) {
    }

    public function index(): View
    {
        return view('laporan.index', [
            'catalog' => ReportService::CATALOG,
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $report = $this->reports->build($slug, $request->all());

        return view('laporan.show', [
            'report' => $report,
            'types' => SptpdRegistry::all(),
        ]);
    }

    public function print(Request $request, string $slug): View
    {
        $report = $this->reports->build($slug, $request->all());

        return view('laporan.print', ['report' => $report]);
    }

    public function export(Request $request, string $slug): StreamedResponse
    {
        $report = $this->reports->build($slug, $request->all());
        $filename = $slug . '-' . date('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($report) {
            $out = fopen('php://output', 'w');
            $this->reports->writeCsvToStream($out, $report);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
