<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\ProfilMahasiswa;
use Illuminate\Database\Seeder;

class ProfilMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '2112001' => [
                'tempat_lahir' => 'Cimahi',
                'tgl_lahir' => '2003-04-12',
                'no_telepon' => '081234567801',
                'nama_wali' => 'Bapak Prikitiw',
            ],
            '2112002' => [
                'tempat_lahir' => 'Bandung',
                'tgl_lahir' => '2003-08-21',
                'no_telepon' => '081234567802',
                'nama_wali' => 'Bapak Nurhalim',
            ],
            '2550081109' => [
                'tempat_lahir' => 'Bandung',
                'tgl_lahir' => '2005-01-16',
                'no_telepon' => '081234567809',
                'nama_wali' => 'Bapak Prayoga',
            ],
        ];

        foreach ($data as $nim => $profil) {
            $mahasiswa = Mahasiswa::where('nim', $nim)->first();

            if ($mahasiswa) {
                ProfilMahasiswa::updateOrCreate(
                    ['mahasiswa_id' => $mahasiswa->id],
                    $profil
                );
            }
        }
    }
}
