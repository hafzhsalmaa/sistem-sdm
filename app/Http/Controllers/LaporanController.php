<?php

namespace App\Http\Controllers;

use App\Services\ReportDataService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(private readonly ReportDataService $reportDataService) {}

    public function hrd(Request $request): View
    {
        return $this->report($request, 'hrd', 'Laporan Seluruh Data SDM');
    }

    public function manajer(Request $request): View
    {
        return $this->report(
            $request,
            'manajer',
            'Laporan Divisi '.$request->user()->divisi->nama,
            $request->user()->divisi_id
        );
    }

    public function pimpinan(Request $request): View
    {
        return $this->report($request, 'pimpinan', 'Laporan Ringkas SDM');
    }

    public function exportHrd(Request $request): Response
    {
        return $this->export($request, 'hrd', 'Laporan Seluruh Data SDM');
    }

    public function exportManajer(Request $request): Response
    {
        return $this->export(
            $request,
            'manajer',
            'Laporan Divisi '.$request->user()->divisi->nama,
            $request->user()->divisi_id
        );
    }

    public function exportPimpinan(Request $request): Response
    {
        return $this->export($request, 'pimpinan', 'Laporan Ringkas SDM');
    }

    private function report(
        Request $request,
        string $role,
        string $title,
        ?int $managerDivisionId = null
    ): View {
        $data = $this->reportDataService->build(
            $role,
            $this->validatedFilters($request),
            $managerDivisionId
        );

        return view('laporan.index', [...$data, 'title' => $title]);
    }

    private function export(
        Request $request,
        string $role,
        string $title,
        ?int $managerDivisionId = null
    ): Response {
        $data = $this->reportDataService->build(
            $role,
            $this->validatedFilters($request),
            $managerDivisionId
        );

        return Pdf::loadView('laporan.pdf', [...$data, 'title' => $title])
            ->setPaper('a4', 'landscape')
            ->download('laporan-sdm-'.now()->format('Ymd-His').'.pdf');
    }

    /**
     * @return array{divisi_id: int|null, bulan: int|null, tahun: int|null, status: string|null}
     */
    private function validatedFilters(Request $request): array
    {
        $validated = $request->validate([
            'divisi_id' => ['nullable', 'integer', 'exists:divisis,id'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
            'status' => ['nullable', 'in:aktif,resign'],
        ]);

        return [
            'divisi_id' => isset($validated['divisi_id']) ? (int) $validated['divisi_id'] : null,
            'bulan' => isset($validated['bulan']) ? (int) $validated['bulan'] : null,
            'tahun' => isset($validated['tahun']) ? (int) $validated['tahun'] : null,
            'status' => $validated['status'] ?? null,
        ];
    }
}
