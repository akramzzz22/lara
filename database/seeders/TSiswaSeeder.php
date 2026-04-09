<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class TSiswaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $golongan_darah = ['A', 'B', 'AB', 'O'];

        for ($i = 1; $i <= 30; $i++) {
            DB::table('t_siswa')->insert([
                'nis' => 'NIS' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_lengkap' => $faker->name,
                'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                'golongan_darah' => $faker->randomElement($golongan_darah),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
