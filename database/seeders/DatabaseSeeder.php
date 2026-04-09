<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // panggil factory dari model Siswa
        Siswa::factory(20)->create();
            $this->call(TSiswaSeeder::class);

    }
}
