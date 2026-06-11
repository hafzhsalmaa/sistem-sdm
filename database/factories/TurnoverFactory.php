<?php

namespace Database\Factories;

use App\Models\Karyawan;
use App\Models\Turnover;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Turnover>
 */
class TurnoverFactory extends Factory
{
    public function definition(): array
    {
        return [
            'karyawan_id' => Karyawan::factory(),
            'status_kerja' => 'aktif',
            'tanggal_resign' => null,
            'keterangan' => null,
        ];
    }

    public function resign(): static
    {
        return $this->state(fn () => [
            'status_kerja' => 'resign',
            'tanggal_resign' => fake()->dateTimeBetween('-1 year', 'now'),
            'keterangan' => fake()->randomElement(['Mengundurkan diri', 'Pindah domisili', 'Kontrak berakhir']),
        ]);
    }
}
