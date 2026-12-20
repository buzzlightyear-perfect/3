<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class RelasiSeeder extends Seeder
{
    public function run(): void
    {
        // Hubungkan mahasiswa ke jurusan (relasi One-to-Many)
        $map = [
            '2112001' => 'Informatika',
            '2112002' => 'Informatika',
            '2550081109' => 'Informatika',
        ];

        foreach ($map as $nim => $namaJurusan) {
            $jurusan = Jurusan::where('nama_jurusan', $namaJurusan)->first();
            $mahasiswa = Mahasiswa::where('nim', $nim)->first();

            if ($jurusan && $mahasiswa) {
                $mahasiswa->update(['jurusan_id' => $jurusan->id]);
            }
        }
    }
}
