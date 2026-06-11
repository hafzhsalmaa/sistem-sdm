<?php

namespace Database\Factories;

use App\Models\Divisi;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Karyawan>
 */
class KaryawanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'K'.fake()->unique()->numerify('###'),
            'nama' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'umur' => fake()->numberBetween(20, 55),
            'tanggal_masuk' => fake()->dateTimeBetween('-10 years', '-1 month'),
            'status' => 'aktif',
            'status_kerja' => fake()->randomElement(['tetap', 'kontrak', 'percobaan']),
            'divisi_id' => Divisi::factory(),
            'jabatan_id' => Jabatan::factory(),
        ];
    }
}
