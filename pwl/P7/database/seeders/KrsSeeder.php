<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '2112001' => ['IF01' => 'A', 'IF03' => 'B+', 'IF04' => 'A-'],
            '2112002' => ['IF02' => 'B', 'IF04' => 'B+'],
            '2550081109' => ['IF03' => 'A', 'IF04' => 'A', 'IF05' => 'A-'],
        ];

        foreach ($data as $nim => $nilai) {
            $mahasiswa = Mahasiswa::where('nim', $nim)->first();
            if (! $mahasiswa) {
                continue;
            }

            $pivot = [];
            foreach ($nilai as $kode => $huruf) {
                $mk = MataKuliah::where('kode_mk', $kode)->first();
                if ($mk) {
                    $pivot[$mk->id] = ['nilai_huruf' => $huruf];
                }
            }

            $mahasiswa->mataKuliah()->sync($pivot);
        }
    }
}
