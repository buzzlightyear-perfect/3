<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilMahasiswa extends Model
{
    protected $table = 'profil_mahasiswa';

    protected $fillable = [
        'mahasiswa_id', 'tempat_lahir', 'tgl_lahir',
        'no_telepon', 'nama_wali',
    ];

    protected $casts = ['tgl_lahir' => 'date'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id', 'id');
    }
}
