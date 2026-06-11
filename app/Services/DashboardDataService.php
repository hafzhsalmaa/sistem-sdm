<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Turnover;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DashboardDataService
{
    private const MONTH_LABELS = [
        'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    public function attendancePercentageByDivision(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->departmentMetrics($period, $divisiId)->map(
            fn (array $item): array => $this->onlyDivisionMetric($item, 'persentase_kehadiran')
        );
    }

    public function absencePercentageByDivision(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->departmentMetrics($period, $divisiId)->map(
            fn (array $item): array => $this->onlyDivisionMetric($item, 'persentase_ketidakhadiran')
        );
    }

    public function latenessPercentageByDivision(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->departmentMetrics($period, $divisiId)->map(
            fn (array $item): array => $this->onlyDivisionMetric($item, 'persentase_keterlambatan')
        );
    }

    public function totalLateness(?CarbonInterface $period = null, ?int $divisiId = null): int
    {
        $period ??= $this->latestAttendancePeriod();

        return (int) $this->attendanceQuery($period, $divisiId)->sum('terlambat');
    }

    public function averagePerformanceByDivision(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->departmentMetrics($period, $divisiId)->map(
            fn (array $item): array => $this->onlyDivisionMetric($item, 'rata_rata_kinerja')
        );
    }

    public function highPerformanceEmployeeCount(?CarbonInterface $period = null, ?int $divisiId = null): int
    {
        $period ??= $this->latestPerformancePeriod();

        return PenilaianKinerja::query()
            ->whereBetween('periode', $this->monthRange($period))
            ->where('nilai_kinerja', '>=', 90)
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->distinct('karyawan_id')
            ->count('karyawan_id');
    }

    public function turnoverPercentage(?int $divisiId = null): float
    {
        $total = Karyawan::query()
            ->when($divisiId, fn (Builder $query) => $query->where('divisi_id', $divisiId))
            ->count();

        return $this->percentage($this->resignedEmployeeCount($divisiId), $total);
    }

    public function resignedEmployeeCount(?int $divisiId = null): int
    {
        return Turnover::query()
            ->where('status_kerja', 'resign')
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->count();
    }

    public function topPerformers(
        int $limit = 5,
        ?CarbonInterface $period = null,
        ?int $divisiId = null
    ): Collection {
        $period ??= $this->latestPerformancePeriod();

        return PenilaianKinerja::query()
            ->with('karyawan.divisi')
            ->whereBetween('periode', $this->monthRange($period))
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->orderByDesc('nilai_kinerja')
            ->orderBy('karyawan_id')
            ->limit($limit)
            ->get()
            ->map(fn (PenilaianKinerja $item): array => [
                'kode' => $item->karyawan->kode,
                'nama' => $item->karyawan->nama,
                'divisi' => $item->karyawan->divisi->nama,
                'nilai_kinerja' => (float) $item->nilai_kinerja,
                'periode' => $item->periode,
            ]);
    }

    public function insightCards(?CarbonInterface $period = null, ?int $divisiId = null): array
    {
        $departments = $this->departmentMetrics($period, $divisiId);
        $highestAttendance = $departments->sortByDesc('persentase_kehadiran')->first();
        $highestPerformance = $this->highPerformanceByDivision($period, $divisiId)
            ->sortByDesc('jumlah_kinerja_tinggi')
            ->first();

        return [
            'kehadiran_tertinggi' => [
                'divisi' => $highestAttendance['nama'] ?? '-',
                'nilai' => $highestAttendance['persentase_kehadiran'] ?? 0,
            ],
            'jumlah_kinerja_tinggi' => $this->highPerformanceEmployeeCount($period, $divisiId),
            'kinerja_tinggi_terbanyak' => [
                'divisi' => $highestPerformance['divisi'] ?? '-',
                'jumlah' => $highestPerformance['jumlah_kinerja_tinggi'] ?? 0,
            ],
            'persentase_turnover' => $this->turnoverPercentage($divisiId),
            'jumlah_resign' => $this->resignedEmployeeCount($divisiId),
            'jumlah_keterlambatan' => $this->totalLateness($period, $divisiId),
        ];
    }

    public function highPerformanceByDivision(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        $period ??= $this->latestPerformancePeriod();
        $counts = PenilaianKinerja::query()
            ->selectRaw('karyawans.divisi_id, COUNT(DISTINCT penilaian_kinerjas.karyawan_id) as total')
            ->join('karyawans', 'karyawans.id', '=', 'penilaian_kinerjas.karyawan_id')
            ->whereBetween('penilaian_kinerjas.periode', $this->monthRange($period))
            ->where('penilaian_kinerjas.nilai_kinerja', '>=', 90)
            ->when($divisiId, fn (Builder $query) => $query->where('karyawans.divisi_id', $divisiId))
            ->groupBy('karyawans.divisi_id')
            ->pluck('total', 'karyawans.divisi_id');

        return Divisi::query()
            ->when($divisiId, fn (Builder $query) => $query->whereKey($divisiId))
            ->orderBy('kode')
            ->get()
            ->map(fn (Divisi $divisi): array => [
                'divisi_id' => $divisi->id,
                'kode' => $divisi->kode,
                'divisi' => $divisi->nama,
                'jumlah_kinerja_tinggi' => (int) ($counts[$divisi->id] ?? 0),
            ]);
    }

    public function monthlyAttendanceChart(int $year = 2025, ?int $divisiId = null): array
    {
        $rows = Absensi::query()
            ->whereYear('periode', $year)
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->get()
            ->groupBy(fn (Absensi $item): int => $item->periode->month);

        return [
            'labels' => self::MONTH_LABELS,
            'hadir' => collect(range(1, 12))->map(function (int $month) use ($rows): float {
                $monthRows = $rows->get($month, collect());

                return $this->percentage($monthRows->sum('hadir'), $monthRows->sum('hari_kerja'));
            })->all(),
            'terlambat' => collect(range(1, 12))->map(function (int $month) use ($rows): float {
                $monthRows = $rows->get($month, collect());

                return $this->percentage($monthRows->sum('terlambat'), $monthRows->sum('hari_kerja'));
            })->all(),
        ];
    }

    public function yearlyTurnoverChart(int $databaseYear = 2025, ?int $divisiId = null): array
    {
        $turnovers = Turnover::query()
            ->where('status_kerja', 'resign')
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->get();
        $latestDataMonth = (int) Carbon::parse(
            Absensi::query()
                ->whereYear('periode', $databaseYear)
                ->max('periode') ?? Carbon::create($databaseYear, 12, 1)
        )->month;
        $databaseValues = array_fill(0, 12, 0);

        foreach ($turnovers as $turnover) {
            if ($turnover->tanggal_resign && $turnover->tanggal_resign->year !== $databaseYear) {
                continue;
            }

            $month = $turnover->tanggal_resign?->month ?? $latestDataMonth;
            $databaseValues[$month - 1]++;
        }

        return [
            'labels' => [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
            ],
            'datasets' => [
                ['label' => '2023', 'data' => [1, 0, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0]],
                ['label' => '2024', 'data' => [0, 2, 2, 0, 2, 1, 0, 0, 0, 0, 0, 0]],
                ['label' => (string) $databaseYear, 'data' => $databaseValues],
            ],
            'total_database_year' => array_sum($databaseValues),
        ];
    }

    public function monthlyPerformanceByDivision(int $year = 2025, ?int $divisiId = null): array
    {
        $divisions = Divisi::query()
            ->when($divisiId, fn (Builder $query) => $query->whereKey($divisiId))
            ->orderBy('kode')
            ->get();
        $rows = PenilaianKinerja::query()
            ->with('karyawan:id,divisi_id')
            ->whereYear('periode', $year)
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ))
            ->get()
            ->groupBy(fn (PenilaianKinerja $item): int => $item->karyawan->divisi_id);

        return [
            'labels' => self::MONTH_LABELS,
            'datasets' => $divisions->map(function (Divisi $divisi) use ($rows): array {
                $divisionRows = $rows->get($divisi->id, collect())
                    ->groupBy(fn (PenilaianKinerja $item): int => $item->periode->month);

                return [
                    'label' => $divisi->nama,
                    'data' => collect(range(1, 12))->map(
                        fn (int $month): float => round((float) $divisionRows->get($month, collect())->avg('nilai_kinerja'), 2)
                    )->all(),
                ];
            })->values()->all(),
        ];
    }

    public function getExecutiveDashboardData(int $year = 2025): array
    {
        $referencePeriod = Carbon::create($year, 12, 1);
        $departmentPeriod = Absensi::query()->whereYear('periode', $year)->max('periode');
        $performancePeriod = PenilaianKinerja::query()->whereYear('periode', $year)->max('periode');

        return [
            'insight_cards' => $this->insightCards(
                $departmentPeriod ? Carbon::parse($departmentPeriod) : $this->latestAttendancePeriod()
            ),
            'department_cards' => $this->departmentCards(
                $departmentPeriod ? Carbon::parse($departmentPeriod) : $this->latestAttendancePeriod()
            ),
            'attendance_chart' => $this->monthlyAttendanceChart($year),
            'turnover_chart' => $this->yearlyTurnoverChart($year),
            'performance_chart' => $this->monthlyPerformanceByDivision($year),
            'top_performers' => $this->topPerformers(
                5,
                $performancePeriod ? Carbon::parse($performancePeriod) : $this->latestPerformancePeriod()
            ),
            'year' => $referencePeriod->year,
        ];
    }

    public function getManagerDashboardData(int $divisiId): array
    {
        $latestPeriod = PenilaianKinerja::query()
            ->whereHas('karyawan', fn (Builder $query) => $query->where('divisi_id', $divisiId))
            ->max('periode');
        $period = Carbon::parse($latestPeriod ?? now()->startOfMonth());
        $employees = Karyawan::query()
            ->with(['jabatan', 'penilaianKinerjas' => fn ($query) => $query
                ->whereBetween('periode', $this->monthRange($period))
                ->latest('periode')])
            ->where('divisi_id', $divisiId)
            ->orderBy('kode')
            ->get();
        $scores = $employees
            ->map(fn (Karyawan $employee): float => (float) ($employee->penilaianKinerjas->first()?->nilai_kinerja ?? 0));

        return [
            'periode' => $period,
            'jumlah_karyawan' => $employees->count(),
            'rata_rata_kinerja' => $employees->isNotEmpty()
                ? round($scores->sum() / $employees->count(), 2)
                : 0.0,
            'jumlah_kinerja_tinggi' => $scores->filter(fn (float $score): bool => $score >= 90)->count(),
            'karyawans' => $employees,
            'grafik' => [
                'labels' => $employees->pluck('nama')->all(),
                'values' => $scores->all(),
            ],
        ];
    }

    public function chartData(?CarbonInterface $period = null, ?int $divisiId = null): array
    {
        $departments = $this->departmentMetrics($period, $divisiId);

        return [
            'labels' => $departments->pluck('nama')->values(),
            'kehadiran' => $departments->pluck('persentase_kehadiran')->values(),
            'ketidakhadiran' => $departments->pluck('persentase_ketidakhadiran')->values(),
            'keterlambatan' => $departments->pluck('persentase_keterlambatan')->values(),
            'kinerja' => $departments->pluck('rata_rata_kinerja')->values(),
        ];
    }

    public function departmentCards(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->departmentMetrics($period, $divisiId);
    }

    public function tableData(?CarbonInterface $period = null, ?int $divisiId = null): Collection
    {
        return $this->topPerformers(5, $period, $divisiId);
    }

    public function getDashboardData(?int $divisiId = null, ?CarbonInterface $period = null): array
    {
        $attendancePeriod = $period ?? $this->latestAttendancePeriod();
        $performancePeriod = $period ?? $this->latestPerformancePeriod();

        return [
            'periode_absensi' => $attendancePeriod,
            'periode_kinerja' => $performancePeriod,
            'insight_cards' => $this->insightCards($period, $divisiId),
            'grafik' => $this->chartData($period, $divisiId),
            'department_cards' => $this->departmentCards($period, $divisiId),
            'top_performers' => $this->tableData($performancePeriod, $divisiId),
        ];
    }

    private function departmentMetrics(?CarbonInterface $period, ?int $divisiId): Collection
    {
        $attendancePeriod = $period ?? $this->latestAttendancePeriod();
        $performancePeriod = $period ?? $this->latestPerformancePeriod();

        return Divisi::query()
            ->when($divisiId, fn (Builder $query) => $query->whereKey($divisiId))
            ->withCount('karyawans')
            ->withSum([
                'karyawans as total_hari_kerja' => fn (Builder $query) => $query->join('absensis', 'absensis.karyawan_id', '=', 'karyawans.id')
                    ->whereBetween('absensis.periode', $this->monthRange($attendancePeriod)),
            ], 'absensis.hari_kerja')
            ->withSum([
                'karyawans as total_hadir' => fn (Builder $query) => $query->join('absensis', 'absensis.karyawan_id', '=', 'karyawans.id')
                    ->whereBetween('absensis.periode', $this->monthRange($attendancePeriod)),
            ], 'absensis.hadir')
            ->withSum([
                'karyawans as total_terlambat' => fn (Builder $query) => $query->join('absensis', 'absensis.karyawan_id', '=', 'karyawans.id')
                    ->whereBetween('absensis.periode', $this->monthRange($attendancePeriod)),
            ], 'absensis.terlambat')
            ->withSum([
                'karyawans as total_nilai_kinerja' => fn (Builder $query) => $query->join('penilaian_kinerjas', 'penilaian_kinerjas.karyawan_id', '=', 'karyawans.id')
                    ->whereBetween('penilaian_kinerjas.periode', $this->monthRange($performancePeriod)),
            ], 'penilaian_kinerjas.nilai_kinerja')
            ->orderBy('kode')
            ->get()
            ->map(function (Divisi $divisi): array {
                $workingDays = (int) ($divisi->total_hari_kerja ?? 0);
                $present = (int) ($divisi->total_hadir ?? 0);
                $late = (int) ($divisi->total_terlambat ?? 0);
                $employees = (int) $divisi->karyawans_count;
                $performanceTotal = (float) ($divisi->total_nilai_kinerja ?? 0);

                return [
                    'id' => $divisi->id,
                    'kode' => $divisi->kode,
                    'nama' => $divisi->nama,
                    'jumlah_karyawan' => $employees,
                    'total_hari_kerja' => $workingDays,
                    'total_hadir' => $present,
                    'total_tidak_hadir' => max($workingDays - $present, 0),
                    'total_terlambat' => $late,
                    'persentase_kehadiran' => $this->percentage($present, $workingDays),
                    'persentase_ketidakhadiran' => $this->percentage(max($workingDays - $present, 0), $workingDays),
                    'persentase_keterlambatan' => $this->percentage($late, $workingDays),
                    'total_nilai_kinerja' => round($performanceTotal, 2),
                    'rata_rata_kinerja' => $employees > 0 ? round($performanceTotal / $employees, 2) : 0.0,
                ];
            });
    }

    private function attendanceQuery(CarbonInterface $period, ?int $divisiId): Builder
    {
        return Absensi::query()
            ->whereBetween('periode', $this->monthRange($period))
            ->whereHas('karyawan', fn (Builder $query) => $query->when(
                $divisiId,
                fn (Builder $query) => $query->where('divisi_id', $divisiId)
            ));
    }

    private function latestAttendancePeriod(): CarbonInterface
    {
        return Carbon::parse(Absensi::query()->max('periode') ?? now()->startOfMonth());
    }

    private function latestPerformancePeriod(): CarbonInterface
    {
        return Carbon::parse(PenilaianKinerja::query()->max('periode') ?? now()->startOfMonth());
    }

    private function monthRange(CarbonInterface $period): array
    {
        return [$period->copy()->startOfMonth(), $period->copy()->endOfMonth()];
    }

    private function percentage(int|float $numerator, int|float $denominator): float
    {
        return $denominator > 0 ? round($numerator / $denominator * 100, 2) : 0.0;
    }

    private function onlyDivisionMetric(array $item, string $metric): array
    {
        return [
            'divisi_id' => $item['id'],
            'kode' => $item['kode'],
            'divisi' => $item['nama'],
            $metric => $item[$metric],
        ];
    }
}
