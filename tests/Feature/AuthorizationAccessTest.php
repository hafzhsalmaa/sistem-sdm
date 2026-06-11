<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_hrd_can_access_management_routes_and_sees_all_employees(): void
    {
        $this->seed(DatabaseSeeder::class);
        $hrd = User::where('email', 'hrd@triosukses.co.id')->firstOrFail();

        $this->actingAs($hrd)->get(route('hrd.karyawan.index'))
            ->assertOk()
            ->assertSee('K001')
            ->assertSee('Tambah Karyawan');

        $this->actingAs($hrd)->get(route('hrd.divisi.index'))->assertOk();
        $this->actingAs($hrd)->get(route('hrd.absensi.index'))->assertOk();
        $this->actingAs($hrd)->get(route('hrd.turnover.index'))->assertOk();
    }

    public function test_each_manager_only_sees_employees_from_own_division(): void
    {
        $this->seed(DatabaseSeeder::class);
        $managers = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', User::ROLE_MANAJER))
            ->get();

        foreach ($managers as $manager) {
            $ownEmployee = Karyawan::where('divisi_id', $manager->divisi_id)->firstOrFail();
            $otherEmployee = Karyawan::where('divisi_id', '!=', $manager->divisi_id)->firstOrFail();

            $this->actingAs($manager)->get(route('manajer.karyawan.index'))
                ->assertOk()
                ->assertSee($ownEmployee->kode)
                ->assertDontSee($otherEmployee->kode);
        }
    }

    public function test_manager_cannot_edit_performance_from_another_division(): void
    {
        $this->seed(DatabaseSeeder::class);
        $manager = User::where('email', 'manajer.produksi@triosukses.co.id')->firstOrFail();
        $otherPerformance = PenilaianKinerja::whereHas('karyawan', fn ($query) => $query->where('divisi_id', '!=', $manager->divisi_id))->firstOrFail();

        $this->actingAs($manager)
            ->get(route('manajer.penilaian-kinerja.edit', $otherPerformance))
            ->assertForbidden();

        $this->actingAs($manager)
            ->put(route('manajer.penilaian-kinerja.update', $otherPerformance), [
                'karyawan_id' => $otherPerformance->karyawan_id,
                'periode_bulan' => $otherPerformance->periode->month,
                'tahun' => $otherPerformance->periode->year,
                'nilai_kinerja' => 100,
            ])->assertForbidden();
    }

    public function test_manager_cannot_submit_performance_for_other_division_employee(): void
    {
        $this->seed(DatabaseSeeder::class);
        $manager = User::where('email', 'manajer.produksi@triosukses.co.id')->firstOrFail();
        $otherEmployee = Karyawan::where('divisi_id', '!=', $manager->divisi_id)->firstOrFail();

        $this->actingAs($manager)
            ->post(route('manajer.penilaian-kinerja.store'), [
                'karyawan_id' => $otherEmployee->id,
                'periode_bulan' => 6,
                'tahun' => 2026,
                'nilai_kinerja' => 90,
            ])->assertForbidden();
    }

    public function test_executive_has_read_only_routes_and_cannot_access_hrd_or_manager_pages(): void
    {
        $this->seed(DatabaseSeeder::class);
        $executive = User::where('email', 'pimpinan@triosukses.co.id')->firstOrFail();

        $this->actingAs($executive)->get(route('pimpinan.dashboard'))->assertOk();
        $this->actingAs($executive)->get(route('pimpinan.dashboard'))
            ->assertSee('Kehadiran Karyawan Tahun 2025')
            ->assertSee('attendanceChart')
            ->assertSee('Daftar Karyawan dengan Kinerja Tertinggi');
        $this->actingAs($executive)->get(route('pimpinan.laporan'))->assertOk();
        $this->actingAs($executive)->get(route('hrd.karyawan.index'))->assertForbidden();
        $this->actingAs($executive)->get(route('manajer.karyawan.index'))->assertForbidden();
    }

    public function test_four_manager_accounts_are_assigned_to_distinct_divisions(): void
    {
        $this->seed(DatabaseSeeder::class);
        $managerRole = Role::where('slug', User::ROLE_MANAJER)->firstOrFail();
        $managers = User::where('role_id', $managerRole->id)->get();

        $this->assertCount(4, $managers);
        $this->assertSame(4, $managers->pluck('divisi_id')->unique()->count());
        $this->assertSame(Divisi::count(), $managers->pluck('divisi_id')->unique()->count());
    }
}
