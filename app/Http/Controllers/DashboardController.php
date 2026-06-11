<?php

namespace App\Http\Controllers;

use App\Services\DashboardDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardDataService $dashboardData) {}

    public function redirect(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->dashboardRoute());
    }

    public function pimpinan(): View
    {
        $dashboard = $this->dashboardData->getExecutiveDashboardData(2025);

        return view('dashboard.pimpinan', $dashboard);
    }

    public function manajer(Request $request): View
    {
        return view('dashboard.manajer', $this->dashboardData->getManagerDashboardData($request->user()->divisi_id));
    }

    public function hrd(): View
    {
        return $this->dashboard('hrd');
    }

    private function dashboard(string $role, ?int $divisiId = null): View
    {
        $dashboard = $this->dashboardData->getDashboardData($divisiId);
        $insights = $dashboard['insight_cards'];
        $departments = $dashboard['department_cards'];
        $totalEmployees = $departments->sum('jumlah_karyawan');
        $averagePerformance = $totalEmployees > 0
            ? round($departments->sum('total_nilai_kinerja') / $totalEmployees, 2)
            : 0;
        $attendanceDays = $departments->sum('total_hari_kerja');
        $attendanceRate = $attendanceDays > 0
            ? round($departments->sum('total_hadir') / $attendanceDays * 100, 2)
            : 0;
        $divisionName = auth()->user()->divisi?->nama;

        $content = [
            'pimpinan' => [
                'eyebrow' => 'Ringkasan Eksekutif',
                'title' => 'Kinerja SDM Perusahaan',
                'description' => 'Pantau indikator strategis tenaga kerja CV Trio Sukses Mandiri.',
                'stats' => [
                    ['label' => 'Kehadiran', 'value' => "{$attendanceRate}%", 'change' => 'Seluruh perusahaan', 'tone' => 'blue'],
                    ['label' => 'Kinerja Tinggi', 'value' => $insights['jumlah_kinerja_tinggi'], 'change' => 'Nilai minimal 90', 'tone' => 'pink'],
                    ['label' => 'Total Keterlambatan', 'value' => $insights['jumlah_keterlambatan'], 'change' => 'Periode terbaru', 'tone' => 'maroon'],
                    ['label' => 'Turnover', 'value' => "{$insights['persentase_turnover']}%", 'change' => "{$insights['jumlah_resign']} karyawan resign", 'tone' => 'gray'],
                ],
            ],
            'manajer' => [
                'eyebrow' => 'Dashboard Divisi',
                'title' => 'Performa Tim '.$divisionName,
                'description' => 'Pantau kedisiplinan dan kinerja karyawan dalam divisi Anda.',
                'stats' => [
                    ['label' => 'Anggota Tim', 'value' => $totalEmployees, 'change' => $divisionName, 'tone' => 'maroon'],
                    ['label' => 'Kehadiran', 'value' => "{$attendanceRate}%", 'change' => 'Khusus divisi Anda', 'tone' => 'blue'],
                    ['label' => 'Kinerja Rata-rata', 'value' => $averagePerformance, 'change' => 'Skala nilai 100', 'tone' => 'pink'],
                    ['label' => 'Keterlambatan', 'value' => $insights['jumlah_keterlambatan'], 'change' => 'Periode terbaru', 'tone' => 'gray'],
                ],
            ],
            'hrd' => [
                'eyebrow' => 'Administrasi SDM',
                'title' => 'Operasional HRD',
                'description' => 'Pantau hasil pengolahan data seluruh divisi perusahaan.',
                'stats' => [
                    ['label' => 'Total Karyawan', 'value' => $totalEmployees, 'change' => 'Seluruh divisi', 'tone' => 'maroon'],
                    ['label' => 'Kehadiran', 'value' => "{$attendanceRate}%", 'change' => 'Periode terbaru', 'tone' => 'blue'],
                    ['label' => 'Kinerja Rata-rata', 'value' => $averagePerformance, 'change' => 'Seluruh divisi', 'tone' => 'pink'],
                    ['label' => 'Turnover', 'value' => "{$insights['persentase_turnover']}%", 'change' => "{$insights['jumlah_resign']} karyawan resign", 'tone' => 'gray'],
                ],
            ],
        ][$role];

        return view('dashboard.index', [
            'content' => $content,
            'departmentCards' => $departments,
            'chartData' => $dashboard['grafik'],
            'insightCards' => $insights,
            'topPerformers' => $dashboard['top_performers'],
            'attendancePeriod' => $dashboard['periode_absensi'],
            'performancePeriod' => $dashboard['periode_kinerja'],
        ]);
    }
}
