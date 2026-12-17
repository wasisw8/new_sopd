<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use App\Services\SptpdRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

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

    public function export(Request $request, string $slug): Response
    {
        $report = $this->reports->build($slug, $request->all());
        $csv = $this->reports->toCsv($report);
        $filename = $slug . '-' . date('Ymd-His') . '.csv';

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
