<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Turnover;
use App\Services\DashboardDataService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardDataServiceTest extends TestCase
{
    use RefreshDatabase;

    private DashboardDataService $service;

    private Divisi $operasional;

    private Divisi $keuangan;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(DashboardDataService::class);
        $this->operasional = Divisi::create(['kode' => 'D001', 'nama' => 'Operasional']);
        $this->keuangan = Divisi::create(['kode' => 'D002', 'nama' => 'Keuangan']);
        $jabatan = Jabatan::create(['kode' => 'J001', 'nama' => 'Staff', 'level' => 1]);

        $employees = collect([
            ['kode' => 'K001', 'nama' => 'Andi', 'divisi_id' => $this->operasional->id, 'nilai' => 95, 'hadir' => 18, 'terlambat' => 2, 'status' => 'aktif'],
            ['kode' => 'K002', 'nama' => 'Siti', 'divisi_id' => $this->operasional->id, 'nilai' => 85, 'hadir' => 16, 'terlambat' => 1, 'status' => 'resign'],
            ['kode' => 'K003', 'nama' => 'Budi', 'divisi_id' => $this->keuangan->id, 'nilai' => 92, 'hadir' => 20, 'terlambat' => 0, 'status' => 'aktif'],
        ]);

        $employees->each(function (array $data) use ($jabatan): void {
            $employee = Karyawan::create([
                'kode' => $data['kode'],
                'nama' => $data['nama'],
                'jenis_kelamin' => 'L',
                'umur' => 30,
                'tanggal_masuk' => '2020-01-01',
                'status' => $data['status'],
                'status_kerja' => 'tetap',
                'divisi_id' => $data['divisi_id'],
                'jabatan_id' => $jabatan->id,
            ]);

            Absensi::create([
                'karyawan_id' => $employee->id,
                'periode' => '2026-05-01',
                'hari_kerja' => 20,
                'hadir' => $data['hadir'],
                'terlambat' => $data['terlambat'],
            ]);

            PenilaianKinerja::create([
                'karyawan_id' => $employee->id,
                'periode' => '2026-05-01',
                'nilai_kinerja' => $data['nilai'],
            ]);

            Turnover::create([
                'karyawan_id' => $employee->id,
                'status_kerja' => $data['status'],
                'tanggal_resign' => $data['status'] === 'resign' ? '2026-05-15' : null,
            ]);
        });
    }

    public function test_calculates_attendance_absence_and_lateness_per_division(): void
    {
        $period = Carbon::parse('2026-05-01');
        $operational = $this->service->departmentCards($period)->firstWhere('kode', 'D001');
        $finance = $this->service->departmentCards($period)->firstWhere('kode', 'D002');

        $this->assertSame(85.0, $operational['persentase_kehadiran']);
        $this->assertSame(15.0, $operational['persentase_ketidakhadiran']);
        $this->assertSame(7.5, $operational['persentase_keterlambatan']);
        $this->assertSame(100.0, $finance['persentase_kehadiran']);
        $this->assertSame(0.0, $finance['persentase_ketidakhadiran']);
    }

    public function test_calculates_performance_turnover_and_total_lateness(): void
    {
        $period = Carbon::parse('2026-05-01');
        $performance = $this->service->averagePerformanceByDivision($period)->firstWhere('kode', 'D001');

        $this->assertSame(90.0, $performance['rata_rata_kinerja']);
        $this->assertSame(2, $this->service->highPerformanceEmployeeCount($period));
        $this->assertSame(3, $this->service->totalLateness($period));
        $this->assertSame(1, $this->service->resignedEmployeeCount());
        $this->assertSame(33.33, $this->service->turnoverPercentage());
    }

    public function test_returns_top_performers_in_descending_order(): void
    {
        $top = $this->service->topPerformers(5, Carbon::parse('2026-05-01'));

        $this->assertSame(['K001', 'K003', 'K002'], $top->pluck('kode')->all());
        $this->assertSame([95.0, 92.0, 85.0], $top->pluck('nilai_kinerja')->all());
    }

    public function test_manager_scope_only_returns_selected_division(): void
    {
        $dashboard = $this->service->getDashboardData($this->operasional->id, Carbon::parse('2026-05-01'));

        $this->assertCount(1, $dashboard['department_cards']);
        $this->assertSame('Operasional', $dashboard['department_cards']->first()['nama']);
        $this->assertSame(1, $dashboard['insight_cards']['jumlah_kinerja_tinggi']);
        $this->assertSame(50.0, $dashboard['insight_cards']['persentase_turnover']);
        $this->assertSame(['K001', 'K002'], $dashboard['top_performers']->pluck('kode')->all());
    }

    public function test_returns_zero_when_division_has_no_calculation_data(): void
    {
        Divisi::create(['kode' => 'D003', 'nama' => 'Kosong']);

        $empty = $this->service->departmentCards(Carbon::parse('2026-05-01'))->firstWhere('kode', 'D003');

        $this->assertSame(0.0, $empty['persentase_kehadiran']);
        $this->assertSame(0.0, $empty['persentase_ketidakhadiran']);
        $this->assertSame(0.0, $empty['persentase_keterlambatan']);
        $this->assertSame(0.0, $empty['rata_rata_kinerja']);
    }

    public function test_builds_twelve_month_executive_charts_for_2025(): void
    {
        $employees = Karyawan::query()->orderBy('kode')->get();

        Absensi::create([
            'karyawan_id' => $employees[0]->id,
            'periode' => '2025-01-01',
            'hari_kerja' => 20,
            'hadir' => 19,
            'terlambat' => 2,
        ]);
        Absensi::create([
            'karyawan_id' => $employees[1]->id,
            'periode' => '2025-01-01',
            'hari_kerja' => 20,
            'hadir' => 17,
            'terlambat' => 1,
        ]);
        PenilaianKinerja::create([
            'karyawan_id' => $employees[0]->id,
            'periode' => '2025-01-01',
            'nilai_kinerja' => 96,
        ]);
        PenilaianKinerja::create([
            'karyawan_id' => $employees[2]->id,
            'periode' => '2025-03-01',
            'nilai_kinerja' => 88,
        ]);
        Turnover::query()->where('status_kerja', 'resign')->update(['tanggal_resign' => '2025-05-15']);

        $dashboard = $this->service->getExecutiveDashboardData(2025);

        $this->assertCount(12, $dashboard['attendance_chart']['labels']);
        $this->assertSame(90.0, $dashboard['attendance_chart']['hadir'][0]);
        $this->assertSame(7.5, $dashboard['attendance_chart']['terlambat'][0]);
        $this->assertSame(0.0, $dashboard['attendance_chart']['hadir'][1]);
        $this->assertCount(12, $dashboard['turnover_chart']['labels']);
        $this->assertSame([1, 0, 1, 1, 0, 1, 0, 0, 0, 0, 0, 0], $dashboard['turnover_chart']['datasets'][0]['data']);
        $this->assertSame(1, $dashboard['turnover_chart']['datasets'][2]['data'][4]);
        $this->assertSame(1, $dashboard['turnover_chart']['total_database_year']);
        $this->assertSame(96.0, $dashboard['performance_chart']['datasets'][0]['data'][0]);
        $this->assertSame(0.0, $dashboard['performance_chart']['datasets'][0]['data'][1]);
    }
}
