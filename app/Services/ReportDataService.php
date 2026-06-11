<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Turnover;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportDataService
{
    /**
     * @param  array{divisi_id?: int|null, bulan?: int|null, tahun?: int|null, status?: string|null}  $filters
     * @return array<string, mixed>
     */
    public function build(string $role, array $filters, ?int $managerDivisionId = null): array
    {
        $divisionId = $managerDivisionId ?? ($filters['divisi_id'] ?? null);
        $filters['divisi_id'] = $divisionId;

        $employees = Karyawan::query()
            ->with(['divisi', 'jabatan'])
            ->when($divisionId, fn (Builder $query) => $query->where('divisi_id', $divisionId))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->orderBy('kode')
            ->get();

        $employeeIds = $employees->pluck('id');

        $attendances = Absensi::query()
            ->with('karyawan.divisi')
            ->whereIn('karyawan_id', $employeeIds)
            ->when($filters['bulan'] ?? null, fn (Builder $query, int $month) => $query->whereMonth('periode', $month))
            ->when($filters['tahun'] ?? null, fn (Builder $query, int $year) => $query->whereYear('periode', $year))
            ->orderByDesc('periode')
            ->orderBy('karyawan_id')
            ->get();

        $performances = PenilaianKinerja::query()
            ->with('karyawan.divisi')
            ->whereIn('karyawan_id', $employeeIds)
            ->when($filters['bulan'] ?? null, fn (Builder $query, int $month) => $query->whereMonth('periode', $month))
            ->when($filters['tahun'] ?? null, fn (Builder $query, int $year) => $query->whereYear('periode', $year))
            ->orderByDesc('periode')
            ->orderByDesc('nilai_kinerja')
            ->get();

        $turnovers = Turnover::query()
            ->with('karyawan.divisi')
            ->whereIn('karyawan_id', $employeeIds)
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status_kerja', $status))
            ->when(
                ($filters['bulan'] ?? null) || ($filters['tahun'] ?? null),
                function (Builder $query) use ($filters): void {
                    $query->where('status_kerja', 'resign')
                        ->when($filters['bulan'] ?? null, fn (Builder $query, int $month) => $query->whereMonth('tanggal_resign', $month))
                        ->when($filters['tahun'] ?? null, fn (Builder $query, int $year) => $query->whereYear('tanggal_resign', $year));
                }
            )
            ->orderByDesc('tanggal_resign')
            ->get();

        $divisionRecaps = $this->divisionRecaps(
            $employees,
            $attendances,
            $performances,
            $turnovers,
            $divisionId
        );

        $workingDays = $attendances->sum('hari_kerja');
        $presentDays = $attendances->sum('hadir');
        $resigned = $turnovers->where('status_kerja', 'resign')->count();

        return [
            'role' => $role,
            'filters' => $filters,
            'employees' => $employees,
            'attendances' => $attendances,
            'performances' => $performances,
            'turnovers' => $turnovers,
            'division_recaps' => $divisionRecaps,
            'summary' => [
                'total' => $employees->count(),
                'aktif' => $employees->where('status', 'aktif')->count(),
                'resign' => $resigned,
                'kehadiran' => $workingDays > 0 ? round($presentDays / $workingDays * 100, 1) : 0,
                'terlambat' => $attendances->sum('terlambat'),
                'kinerja' => round((float) $performances->avg('nilai_kinerja'), 1),
                'turnover' => $employees->isNotEmpty() ? round($resigned / $employees->count() * 100, 1) : 0,
            ],
            'divisions' => $managerDivisionId
                ? Divisi::query()->whereKey($managerDivisionId)->get()
                : Divisi::query()->orderBy('nama')->get(),
        ];
    }

    /**
     * @param  Collection<int, Karyawan>  $employees
     * @param  Collection<int, Absensi>  $attendances
     * @param  Collection<int, PenilaianKinerja>  $performances
     * @param  Collection<int, Turnover>  $turnovers
     * @return Collection<int, array<string, int|float|string>>
     */
    private function divisionRecaps(
        Collection $employees,
        Collection $attendances,
        Collection $performances,
        Collection $turnovers,
        ?int $divisionId
    ): Collection {
        return Divisi::query()
            ->when($divisionId, fn (Builder $query) => $query->whereKey($divisionId))
            ->orderBy('nama')
            ->get()
            ->map(function (Divisi $division) use ($employees, $attendances, $performances, $turnovers): array {
                $divisionEmployees = $employees->where('divisi_id', $division->id);
                $ids = $divisionEmployees->pluck('id');
                $divisionAttendances = $attendances->whereIn('karyawan_id', $ids);
                $divisionPerformances = $performances->whereIn('karyawan_id', $ids);
                $workingDays = $divisionAttendances->sum('hari_kerja');
                $resigned = $turnovers
                    ->whereIn('karyawan_id', $ids)
                    ->where('status_kerja', 'resign')
                    ->count();

                return [
                    'kode' => $division->kode,
                    'nama' => $division->nama,
                    'jumlah_karyawan' => $divisionEmployees->count(),
                    'kehadiran' => $workingDays > 0
                        ? round($divisionAttendances->sum('hadir') / $workingDays * 100, 1)
                        : 0,
                    'rata_rata_kinerja' => round((float) $divisionPerformances->avg('nilai_kinerja'), 1),
                    'resign' => $resigned,
                    'turnover' => $divisionEmployees->isNotEmpty()
                        ? round($resigned / $divisionEmployees->count() * 100, 1)
                        : 0,
                ];
            });
    }
}
