<?php

namespace Tests\Feature;

use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $manager;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->manager = User::where('email', 'manajer.produksi@triosukses.co.id')->firstOrFail();
    }

    public function test_dashboard_only_displays_manager_division_employees_and_metrics(): void
    {
        $ownEmployee = Karyawan::where('divisi_id', $this->manager->divisi_id)->firstOrFail();
        $otherEmployee = Karyawan::where('divisi_id', '!=', $this->manager->divisi_id)->firstOrFail();

        $this->actingAs($this->manager)
            ->get(route('manajer.dashboard'))
            ->assertOk()
            ->assertSee('Kinerja Divisi Produksi')
            ->assertSee('Jumlah Karyawan')
            ->assertSee('Rata-rata Nilai Kinerja')
            ->assertSee('Kinerja Tinggi')
            ->assertSee('managerPerformanceChart')
            ->assertSee($ownEmployee->nama)
            ->assertDontSee($otherEmployee->nama);
    }

    public function test_manager_can_create_and_update_performance_with_month_and_year(): void
    {
        $employee = Karyawan::where('divisi_id', $this->manager->divisi_id)->firstOrFail();

        $this->actingAs($this->manager)
            ->post(route('manajer.penilaian-kinerja.store'), [
                'karyawan_id' => $employee->id,
                'periode_bulan' => 6,
                'tahun' => 2026,
                'nilai_kinerja' => 94,
                'catatan' => 'Mencapai target divisi.',
            ])->assertRedirect(route('manajer.penilaian-kinerja.index'));

        $performance = PenilaianKinerja::where('karyawan_id', $employee->id)
            ->whereDate('periode', '2026-06-01')
            ->firstOrFail();

        $this->actingAs($this->manager)
            ->put(route('manajer.penilaian-kinerja.update', $performance), [
                'karyawan_id' => $employee->id,
                'periode_bulan' => 6,
                'tahun' => 2026,
                'nilai_kinerja' => 97,
                'catatan' => 'Kinerja sangat baik.',
            ])->assertRedirect(route('manajer.penilaian-kinerja.index'));

        $this->assertDatabaseHas('penilaian_kinerjas', [
            'id' => $performance->id,
            'nilai_kinerja' => 97,
            'catatan' => 'Kinerja sangat baik.',
        ]);
    }

    public function test_manager_performance_form_validates_fields_and_duplicate_period(): void
    {
        $employee = Karyawan::where('divisi_id', $this->manager->divisi_id)->firstOrFail();

        $this->actingAs($this->manager)
            ->post(route('manajer.penilaian-kinerja.store'), [])
            ->assertSessionHasErrors(['karyawan_id', 'periode_bulan', 'tahun', 'nilai_kinerja']);

        $existing = PenilaianKinerja::where('karyawan_id', $employee->id)->firstOrFail();
        $this->actingAs($this->manager)
            ->post(route('manajer.penilaian-kinerja.store'), [
                'karyawan_id' => $employee->id,
                'periode_bulan' => $existing->periode->month,
                'tahun' => $existing->periode->year,
                'nilai_kinerja' => 90,
            ])->assertSessionHasErrors('periode_bulan');
    }

    public function test_manager_cannot_access_or_submit_other_division_performance(): void
    {
        $otherEmployee = Karyawan::where('divisi_id', '!=', $this->manager->divisi_id)->firstOrFail();
        $otherPerformance = PenilaianKinerja::where('karyawan_id', $otherEmployee->id)->firstOrFail();

        $this->actingAs($this->manager)
            ->get(route('manajer.penilaian-kinerja.edit', $otherPerformance))
            ->assertForbidden();

        $this->actingAs($this->manager)
            ->post(route('manajer.penilaian-kinerja.store'), [
                'karyawan_id' => $otherEmployee->id,
                'periode_bulan' => 7,
                'tahun' => 2026,
                'nilai_kinerja' => 99,
            ])->assertForbidden();
    }
}
