<?php

namespace Database\Factories;

use App\Models\Karyawan;
use App\Models\PenilaianKinerja;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PenilaianKinerja>
 */
class PenilaianKinerjaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'karyawan_id' => Karyawan::factory(),
            'periode' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-01'),
            'nilai_kinerja' => fake()->randomFloat(2, 65, 100),
            'catatan' => fake()->optional()->sentence(),
        ];
    }
}
