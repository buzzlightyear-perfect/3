<?php

namespace Tests\Feature;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_relasi_one_to_many_jurusan_mahasiswa(): void
    {
        $jurusan = Jurusan::create(['kode_jurusan' => 'IF', 'nama_jurusan' => 'Informatika']);
        $mhs = Mahasiswa::create([
            'nim' => '2550081109', 'nama' => 'Bhaskoro',
            'email' => 'bhaskoro@unjani.com', 'jurusan_id' => $jurusan->id,
        ]);

        $this->assertSame('Informatika', $mhs->fresh()->jurusan->nama_jurusan);
        $this->assertSame(1, $jurusan->mahasiswas()->count());
    }
}
