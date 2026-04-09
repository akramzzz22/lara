<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Siswa;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class; // ✅ wajib

    public function definition(): array
    {
        return [
            'nis' => $this->faker->unique()->numerify('10##'),
            'nama' => $this->faker->name(),
            'jenis_kelamin' => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'golongan_darah' => $this->faker->randomElement(['A', 'B', 'AB', 'O']),
        ];
    }
}
