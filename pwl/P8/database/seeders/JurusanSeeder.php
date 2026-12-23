<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('jurusan')->insert([
            ['kode_jurusan' => 'IF', 'nama_jurusan' => 'Informatika', 'created_at' => $now, 'updated_at' => $now],
            ['kode_jurusan' => 'SI', 'nama_jurusan' => 'Sistem Informasi', 'created_at' => $now, 'updated_at' => $now],
            ['kode_jurusan' => 'TE', 'nama_jurusan' => 'Teknik Elektro', 'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
