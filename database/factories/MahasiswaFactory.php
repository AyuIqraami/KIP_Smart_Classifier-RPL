<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MahasiswaFactory extends Factory
{
    protected $model = \App\Models\Mahasiswa::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'nim' => $this->faker->unique()->numerify('20########'),
            'fakultas' => 'Fasilkom',
            'prodi' => 'TI',
            'jenis_kelamin' => $this->faker->randomElement(['laki-laki', 'perempuan']),
            'no_telepon' => $this->faker->numerify('08##########'),
            'semester' => $this->faker->numberBetween(1, 8),
            'angkatan' => '2022',
        ];
    }
}
