<?php

namespace Database\Factories;

use App\Models\Alumni;
use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Alumni>
 */
class AlumniFactory extends Factory
{
    protected $model = Alumni::class;

    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'angkatan' => fake()->numberBetween(2018, 2026),
            'email' => fake()->unique()->safeEmail(),
            'pekerjaan' => fake()->jobTitle(),
            'fakultas_id' => Fakultas::factory(),
            'status' => fake()->randomElement([
                'Bekerja',
                'Wirausaha',
                'Melanjutkan Studi',
                'Belum Bekerja',
            ]),
            'perusahaan' => fake()->company(),
            'jabatan' => fake()->jobTitle(),
            'bidang_pekerjaan' => fake()->randomElement([
    'Software Development',
    'Teknologi Informasi',
    'Administrasi',
    'Keuangan',
    'Pendidikan',
]),
        ];
    }
}