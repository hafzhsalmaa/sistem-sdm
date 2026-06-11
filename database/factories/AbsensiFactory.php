<?php

namespace Database\Factories;

use App\Models\Absensi;
use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Absensi>
 */
class AbsensiFactory extends Factory
{
    public function definition(): array
    {
        $hariKerja = fake()->numberBetween(20, 24);

        return [
            'karyawan_id' => Karyawan::factory(),
            'periode' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-01'),
            'hari_kerja' => $hariKerja,
            'hadir' => fake()->numberBetween($hariKerja - 4, $hariKerja),
            'terlambat' => fake()->numberBetween(0, 5),
        ];
    }
}
