<?php

namespace Database\Factories;

use App\Models\Divisi;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Divisi>
 */
class DivisiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'D'.fake()->unique()->numberBetween(100, 999),
            'nama' => fake()->unique()->randomElement(['Human Resources Development', 'Keuangan', 'Produksi', 'Gudang']),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
