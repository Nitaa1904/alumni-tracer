<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Teknik','Ekonomi','Hukum','Kedokteran'] as $nama) {
            Fakultas::firstOrCreate(['nama' => $nama]);
        }
    }
}