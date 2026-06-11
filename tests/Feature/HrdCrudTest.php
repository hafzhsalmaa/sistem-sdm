<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Turnover;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrdCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $hrd;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->hrd = User::where('email', 'hrd@triosukses.co.id')->firstOrFail();
    }

    public function test_hrd_can_create_view_update_and_delete_employee(): void
    {
        $divisi = Divisi::firstOrFail();
        $jabatan = Jabatan::firstOrFail();

        $this->actingAs($this->hrd)->post(route('hrd.karyawan.store'), [
            'kode' => 'K099',
            'nama' => 'Karyawan Baru',
            'divisi_id' => $divisi->id,
            'jabatan_id' => $jabatan->id,
            'jenis_kelamin' => 'P',
            'umur' => 27,
            'tanggal_masuk' => '2025-01-10',
            'status' => 'aktif',
            'status_kerja' => 'kontrak',
        ])->assertRedirect(route('hrd.karyawan.index'));

        $employee = Karyawan::where('kode', 'K099')->firstOrFail();
        $this->assertDatabaseHas('turnovers', ['karyawan_id' => $employee->id, 'status_kerja' => 'aktif']);

        $this->actingAs($this->hrd)->get(route('hrd.karyawan.show', $employee))
            ->assertOk()
            ->assertSee('Karyawan Baru')
            ->assertSee('K099');

        $this->actingAs($this->hrd)->put(route('hrd.karyawan.update', $employee), [
            'kode' => 'K099',
            'nama' => 'Karyawan Diperbarui',
            'divisi_id' => $divisi->id,
            'jabatan_id' => $jabatan->id,
            'jenis_kelamin' => 'P',
            'umur' => 28,
            'tanggal_masuk' => '2025-01-10',
            'status' => 'resign',
            'status_kerja' => 'kontrak',
        ])->assertRedirect(route('hrd.karyawan.index'));

        $this->assertDatabaseHas('karyawans', ['id' => $employee->id, 'nama' => 'Karyawan Diperbarui', 'status' => 'resign']);
        $this->assertDatabaseHas('turnovers', ['karyawan_id' => $employee->id, 'status_kerja' => 'resign']);

        $this->actingAs($this->hrd)->delete(route('hrd.karyawan.destroy', $employee))
            ->assertRedirect(route('hrd.karyawan.index'));
        $this->assertDatabaseMissing('karyawans', ['id' => $employee->id]);
    }

    public function test_employee_form_uses_laravel_validation(): void
    {
        $this->actingAs($this->hrd)->post(route('hrd.karyawan.store'), [])
            ->assertSessionHasErrors([
                'kode', 'nama', 'divisi_id', 'jabatan_id', 'jenis_kelamin',
                'umur', 'tanggal_masuk', 'status', 'status_kerja',
            ]);
    }

    public function test_employee_search_and_division_status_filters_work(): void
    {
        $production = Divisi::where('kode', 'D003')->firstOrFail();

        $this->actingAs($this->hrd)->get(route('hrd.karyawan.index', ['search' => 'K001']))
            ->assertOk()
            ->assertSee('K001')
            ->assertDontSee('K002');

        $this->actingAs($this->hrd)->get(route('hrd.karyawan.index', ['divisi' => $production->id]))
            ->assertOk()
            ->assertSee('K001')
            ->assertDontSee('K002');

        $this->actingAs($this->hrd)->get(route('hrd.karyawan.index', ['status' => 'resign']))
            ->assertOk()
            ->assertSee('K023')
            ->assertDontSee('K001');
    }

    public function test_hrd_can_manage_division_and_position_master_data(): void
    {
        $this->actingAs($this->hrd)->post(route('hrd.divisi.store'), [
            'kode' => 'D099',
            'nama' => 'Teknologi Informasi',
            'deskripsi' => 'Pengelolaan sistem informasi.',
        ])->assertRedirect(route('hrd.divisi.index'));

        $this->actingAs($this->hrd)->post(route('hrd.jabatan.store'), [
            'kode' => 'J099',
            'nama' => 'System Analyst',
            'level' => 3,
        ])->assertRedirect(route('hrd.jabatan.index'));

        $this->assertDatabaseHas('divisis', ['kode' => 'D099', 'nama' => 'Teknologi Informasi']);
        $this->assertDatabaseHas('jabatans', ['kode' => 'J099', 'nama' => 'System Analyst']);
    }

    public function test_hrd_can_store_monthly_attendance_and_filter_it(): void
    {
        $employee = Karyawan::where('kode', 'K001')->firstOrFail();

        $this->actingAs($this->hrd)->post(route('hrd.absensi.store'), [
            'karyawan_id' => $employee->id,
            'bulan' => 6,
            'tahun' => 2025,
            'hari_kerja' => 20,
            'hadir' => 19,
            'terlambat' => 1,
        ])->assertRedirect(route('hrd.absensi.index'));

        $attendance = Absensi::where('karyawan_id', $employee->id)->whereDate('periode', '2025-06-01')->firstOrFail();
        $this->actingAs($this->hrd)->get(route('hrd.absensi.show', $attendance))
            ->assertOk()
            ->assertSee('Juni 2025');

        $this->actingAs($this->hrd)->get(route('hrd.absensi.index', [
            'search' => 'K001',
            'bulan' => 6,
            'tahun' => 2025,
        ]))->assertOk()->assertSee('K001');
    }

    public function test_turnover_input_updates_employee_status_and_supports_filters(): void
    {
        $employee = Karyawan::where('kode', 'K001')->firstOrFail();

        $this->actingAs($this->hrd)->post(route('hrd.turnover.store'), [
            'karyawan_id' => $employee->id,
            'status_kerja' => 'resign',
            'tanggal_resign' => '2025-08-01',
            'keterangan' => 'Mengundurkan diri.',
        ])->assertRedirect(route('hrd.turnover.index'));

        $this->assertDatabaseHas('karyawans', ['id' => $employee->id, 'status' => 'resign']);
        $this->assertDatabaseHas('turnovers', [
            'karyawan_id' => $employee->id,
            'status_kerja' => 'resign',
            'keterangan' => 'Mengundurkan diri.',
        ]);

        $turnover = Turnover::where('karyawan_id', $employee->id)->firstOrFail();
        $this->actingAs($this->hrd)->get(route('hrd.turnover.show', $turnover))
            ->assertOk()
            ->assertSee('Mengundurkan diri.');

        $this->actingAs($this->hrd)->get(route('hrd.turnover.index', ['status' => 'resign', 'search' => 'K001']))
            ->assertOk()
            ->assertSee('K001')
            ->assertDontSee('K002');
    }
}
