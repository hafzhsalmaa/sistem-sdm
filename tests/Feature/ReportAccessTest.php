<?php

namespace Tests\Feature;

use App\Models\Divisi;
use App\Models\Karyawan;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_hrd_report_contains_all_detail_sections_and_applies_filters(): void
    {
        $this->seed(DatabaseSeeder::class);

        $hrd = User::query()->where('email', 'hrd@triosukses.co.id')->firstOrFail();
        $division = Divisi::query()->firstOrFail();
        $ownEmployee = Karyawan::query()->where('divisi_id', $division->id)->firstOrFail();
        $otherEmployee = Karyawan::query()->where('divisi_id', '!=', $division->id)->firstOrFail();

        $this->actingAs($hrd)
            ->get(route('hrd.laporan', [
                'divisi_id' => $division->id,
                'bulan' => 5,
                'tahun' => 2025,
            ]))
            ->assertOk()
            ->assertSee('Laporan Karyawan')
            ->assertSee('Laporan Absensi')
            ->assertSee('Laporan Kinerja')
            ->assertSee('Laporan Turnover')
            ->assertSee($ownEmployee->nama)
            ->assertDontSee($otherEmployee->nama);
    }

    public function test_report_period_filter_is_applied_to_periodic_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $hrd = User::query()->where('email', 'hrd@triosukses.co.id')->firstOrFail();

        $this->actingAs($hrd)
            ->get(route('hrd.laporan', ['bulan' => 6, 'tahun' => 2025]))
            ->assertOk()
            ->assertSee('0 catatan absensi sesuai periode.')
            ->assertSee('0 penilaian kinerja sesuai periode.');
    }

    public function test_manager_report_is_locked_to_own_division_and_only_shows_allowed_sections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manager = User::query()->where('email', 'manajer.produksi@triosukses.co.id')->firstOrFail();
        $otherDivision = Divisi::query()->whereKeyNot($manager->divisi_id)->firstOrFail();
        $ownEmployee = Karyawan::query()->where('divisi_id', $manager->divisi_id)->firstOrFail();
        $otherEmployee = Karyawan::query()->where('divisi_id', $otherDivision->id)->firstOrFail();

        $this->actingAs($manager)
            ->get(route('manajer.laporan', ['divisi_id' => $otherDivision->id]))
            ->assertOk()
            ->assertSee('Laporan Divisi '.$manager->divisi->nama)
            ->assertSee('Laporan Karyawan')
            ->assertSee('Laporan Kinerja')
            ->assertDontSee('Laporan Absensi')
            ->assertDontSee('Laporan Turnover')
            ->assertSee($ownEmployee->nama)
            ->assertDontSee($otherEmployee->nama);
    }

    public function test_executive_report_contains_company_recaps_without_detail_tables(): void
    {
        $this->seed(DatabaseSeeder::class);

        $executive = User::query()->where('email', 'pimpinan@triosukses.co.id')->firstOrFail();

        $response = $this->actingAs($executive)->get(route('pimpinan.laporan'));

        $response->assertOk()
            ->assertSee('Rekap SDM per Divisi')
            ->assertSee('Kehadiran')
            ->assertSee('Rata-rata Kinerja')
            ->assertSee('Turnover')
            ->assertDontSee('Laporan Karyawan');

        foreach (Divisi::query()->pluck('nama') as $divisionName) {
            $response->assertSee($divisionName);
        }
    }

    public function test_each_role_can_export_its_report_as_pdf(): void
    {
        $this->seed(DatabaseSeeder::class);

        $routes = [
            'hrd@triosukses.co.id' => 'hrd.laporan.pdf',
            'manajer.produksi@triosukses.co.id' => 'manajer.laporan.pdf',
            'pimpinan@triosukses.co.id' => 'pimpinan.laporan.pdf',
        ];

        foreach ($routes as $email => $routeName) {
            $user = User::query()->where('email', $email)->firstOrFail();
            $response = $this->actingAs($user)->get(route($routeName, [
                'bulan' => 5,
                'tahun' => 2025,
            ]));

            $response->assertOk()
                ->assertHeader('content-type', 'application/pdf')
                ->assertDownload();

            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }

    public function test_report_pdf_routes_follow_role_middleware(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manager = User::query()->where('email', 'manajer.produksi@triosukses.co.id')->firstOrFail();

        $this->actingAs($manager)
            ->get(route('hrd.laporan.pdf'))
            ->assertForbidden();

        $this->actingAs($manager)
            ->get(route('pimpinan.laporan.pdf'))
            ->assertForbidden();
    }
}
