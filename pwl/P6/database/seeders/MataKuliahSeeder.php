<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('mata_kuliah')->insert([
            [
                'kode_mk' => 'IF01',
                'nama_mk' => 'Pemrograman Objek',
                'sks' => 2,
                'semester' => 3,
                'deskripsi' => 'Dasar logika pemrograman Java',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk' => 'IF02',
                'nama_mk' => 'Komunikasi data dan jaringan komputer',
                'sks' => 2,
                'semester' => 3,
                'deskripsi' => 'Mempelajari prinsip transmisi data, media transmisi, topologi dan protokol jaringan.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk' => 'IF03',
                'nama_mk' => 'Basis Data',
                'sks' => 2,
                'semester' => 3,
                'deskripsi' => 'Pemodelan ERD, normalisasi, bahasa SQL, dan pengelolaan basis data relasional.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk' => 'IF04',
                'nama_mk' => 'Pemrograman Web Lanjut',
                'sks' => 3,
                'semester' => 4,
                'deskripsi' => 'Pengembangan aplikasi web menggunakan teknologi frontend dan backend.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'kode_mk' => 'IF05',
                'nama_mk' => 'Sistem keamanan informasi',
                'sks' => 2,
                'semester' => 3,
                'deskripsi' => 'konsep perlindungan data dan sistem informasi dari ancaman, kerentanan.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}