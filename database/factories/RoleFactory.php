<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->jobTitle();

        return [
            'kode' => 'R'.fake()->unique()->numberBetween(100, 999),
            'nama' => $name,
            'slug' => Str::slug($name),
            'deskripsi' => fake()->sentence(),
        ];
    }
}
