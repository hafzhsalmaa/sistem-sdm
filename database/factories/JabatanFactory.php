<?php

namespace Database\Factories;

use App\Models\Jabatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jabatan>
 */
class JabatanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode' => 'J'.fake()->unique()->numberBetween(100, 999),
            'nama' => fake()->jobTitle(),
            'level' => fake()->numberBetween(1, 5),
        ];
    }
}
