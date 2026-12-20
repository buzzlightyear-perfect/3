<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    protected $fillable = ['kode_jurusan', 'nama_jurusan'];

    // Satu Jurusan memiliki banyak Mahasiswa
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'jurusan_id', 'id');
    }
}
