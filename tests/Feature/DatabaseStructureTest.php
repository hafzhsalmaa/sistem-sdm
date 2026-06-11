<?php

namespace Tests\Feature;

use App\Models\Absensi;
use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use App\Models\Role;
use App\Models\Turnover;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseStructureTest extends TestCase
{
    use RefreshDatabase;

    public function test_required_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['role_id', 'divisi_id']));
        $this->assertTrue(Schema::hasColumns('roles', ['kode', 'nama', 'slug']));
        $this->assertTrue(Schema::hasColumns('divisis', ['kode', 'nama']));
        $this->assertTrue(Schema::hasColumns('jabatans', ['kode', 'nama', 'level']));
        $this->assertTrue(Schema::hasColumns('karyawans', ['kode', 'nama', 'jenis_kelamin', 'umur', 'tanggal_masuk', 'status', 'status_kerja', 'divisi_id', 'jabatan_id']));
        $this->assertTrue(Schema::hasColumns('absensis', ['karyawan_id', 'periode', 'hari_kerja', 'hadir', 'terlambat']));
        $this->assertTrue(Schema::hasColumns('penilaian_kinerjas', ['karyawan_id', 'periode', 'nilai_kinerja']));
        $this->assertTrue(Schema::hasColumns('turnovers', ['karyawan_id', 'status_kerja', 'tanggal_resign', 'keterangan']));
    }

    public function test_seeder_creates_complete_simulation_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, Role::query()->count());
        $this->assertSame(4, Divisi::query()->count());
        $this->assertSame(7, Jabatan::query()->count());
        $this->assertSame(40, Karyawan::query()->count());
        $this->assertSame(40, Absensi::query()->count());
        $this->assertSame(40, PenilaianKinerja::query()->count());
        $this->assertSame(40, Turnover::query()->count());
        $this->assertDatabaseHas('karyawans', ['kode' => 'K001']);
        $this->assertDatabaseHas('karyawans', ['kode' => 'K040']);
        $this->assertDatabaseCount('turnovers', 40);
        $this->assertSame(2, Turnover::query()->where('status_kerja', 'resign')->count());
        $this->assertTrue(Absensi::query()->where('terlambat', '>', 0)->exists());
        $this->assertSame([
            'D001' => 6,
            'D002' => 7,
            'D003' => 18,
            'D004' => 9,
        ], Divisi::query()
            ->withCount('karyawans')
            ->orderBy('kode')
            ->pluck('karyawans_count', 'kode')
            ->all());
    }

    public function test_seeded_raw_data_matches_chapter_3_1_source_table(): void
    {
        $this->seed(DatabaseSeeder::class);

        $expected = [
            'K001|Andi Pratama|D003|J005|L|28|2021-01-10|tetap|26|25|2|85|aktif',
            'K002|Siti Aminah|D001|J002|P|26|2022-03-15|kontrak|26|24|1|82|aktif',
            'K003|Budi Santoso|D004|J007|L|30|2020-06-20|tetap|26|23|4|78|aktif',
            'K004|Rina Lestari|D002|J003|P|27|2021-09-01|tetap|26|26|0|90|aktif',
            'K005|Dimas Saputra|D003|J005|L|25|2023-02-11|kontrak|26|22|5|75|aktif',
            'K006|Fitri Handayani|D003|J004|P|29|2020-12-05|tetap|26|25|1|88|aktif',
            'K007|Rudi Hartono|D003|J005|L|35|2019-04-18|tetap|26|26|0|92|aktif',
            'K008|Maya Sari|D003|J001|P|35|2018-07-08|tetap|26|26|0|90|aktif',
            'K009|Agus Wijaya|D004|J006|L|33|2018-11-22|tetap|26|25|1|89|aktif',
            'K010|Nurul Hidayah|D001|J002|P|25|2022-08-14|kontrak|26|23|3|79|aktif',
            'K011|Eko Prasetyo|D003|J005|L|31|2021-05-30|tetap|26|24|2|81|aktif',
            'K012|Wulan Permata|D002|J003|P|28|2020-02-19|tetap|26|26|0|87|aktif',
            'K013|Fajar Ramadhan|D003|J004|L|27|2022-10-10|kontrak|26|22|4|76|aktif',
            'K014|Dewi Anggraini|D004|J001|P|33|2021-12-01|tetap|26|25|1|90|aktif',
            'K015|Arif Setiawan|D003|J005|L|29|2023-01-21|kontrak|26|21|6|72|aktif',
            'K016|Lina Marlina|D001|J002|P|30|2019-08-07|tetap|26|26|0|91|aktif',
            'K017|Wahyu Nugroho|D004|J007|L|24|2023-04-12|kontrak|26|23|3|77|aktif',
            'K018|Tiara Putri|D002|J003|P|25|2022-01-17|tetap|26|25|1|86|aktif',
            'K019|Hendra Kusuma|D003|J005|L|32|2020-09-25|tetap|26|24|2|83|aktif',
            'K020|Nabila Zahra|D002|J001|P|34|2020-06-09|tetap|26|26|0|92|aktif',
            'K021|Yanto Firmansyah|D003|J005|L|34|2019-03-03|tetap|26|25|1|88|aktif',
            'K022|Sri Wahyuni|D003|J005|P|29|2021-07-16|tetap|26|24|2|82|aktif',
            'K023|Rizky Maulana|D004|J007|L|26|2022-11-23|kontrak|26|20|5|70|resign',
            'K024|Ayu Kartika|D001|J001|P|30|2020-05-05|tetap|26|26|0|93|aktif',
            'K025|Gilang Ramadhan|D003|J004|L|28|2021-10-13|tetap|26|23|3|78|aktif',
            'K026|Citra Dewi|D002|J003|P|31|2018-12-20|tetap|26|25|1|90|aktif',
            'K027|Bayu Saputra|D003|J005|L|24|2023-08-04|kontrak|26|21|6|73|aktif',
            'K028|Melati Sari|D001|J002|P|26|2022-04-29|kontrak|26|24|2|81|aktif',
            'K029|Teguh Prakoso|D004|J007|L|35|2019-01-12|tetap|26|25|0|86|aktif',
            'K030|Intan Permatasari|D003|J004|P|27|2021-06-15|tetap|26|23|2|80|aktif',
            'K031|Reza Fahlevi|D003|J005|L|30|2020-10-27|tetap|26|26|0|87|aktif',
            'K032|Yuni Astuti|D001|J002|P|25|2023-03-19|kontrak|26|22|4|76|aktif',
            'K033|Joko Susilo|D004|J007|L|33|2018-07-07|tetap|26|24|2|84|aktif',
            'K034|Putri Maharani|D002|J003|P|24|2022-09-30|kontrak|26|25|1|83|aktif',
            'K035|Farhan Akbar|D003|J005|L|28|2021-11-11|tetap|26|20|7|69|resign',
            'K036|Riska Amalia|D004|J007|P|29|2020-04-14|tetap|26|26|0|88|aktif',
            'K037|Doni Kurniawan|D003|J005|L|31|2019-09-09|tetap|26|24|3|82|aktif',
            'K038|Anita Safitri|D004|J007|P|26|2022-06-22|kontrak|26|23|2|79|aktif',
            'K039|Heru Setiawan|D003|J005|L|36|2017-02-01|tetap|26|26|0|93|aktif',
            'K040|Salsa Nadhira|D002|J003|P|25|2023-05-18|kontrak|26|21|5|74|aktif',
        ];

        $actual = Karyawan::query()
            ->with(['divisi', 'jabatan', 'absensis', 'penilaianKinerjas', 'turnover'])
            ->orderBy('kode')
            ->get()
            ->map(fn (Karyawan $employee): string => implode('|', [
                $employee->kode,
                $employee->nama,
                $employee->divisi->kode,
                $employee->jabatan->kode,
                $employee->jenis_kelamin,
                $employee->umur,
                $employee->tanggal_masuk->format('Y-m-d'),
                $employee->status_kerja,
                $employee->absensis->first()->hari_kerja,
                $employee->absensis->first()->hadir,
                $employee->absensis->first()->terlambat,
                number_format((float) $employee->penilaianKinerjas->first()->nilai_kinerja, 0, '.', ''),
                $employee->turnover->status_kerja,
            ]))
            ->all();

        $this->assertSame($expected, $actual);
    }

    public function test_manager_user_has_division_and_eloquent_relations_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $manager = User::query()->whereHas('role', fn ($query) => $query->where('slug', User::ROLE_MANAJER))->firstOrFail();
        $employee = Karyawan::query()->with(['divisi', 'jabatan', 'absensis', 'penilaianKinerjas', 'turnover'])->firstOrFail();

        $this->assertNotNull($manager->divisi);
        $this->assertNotNull($manager->role);
        $this->assertNotNull($employee->divisi);
        $this->assertNotNull($employee->jabatan);
        $this->assertCount(1, $employee->absensis);
        $this->assertCount(1, $employee->penilaianKinerjas);
        $this->assertNotNull($employee->turnover);
    }
}
