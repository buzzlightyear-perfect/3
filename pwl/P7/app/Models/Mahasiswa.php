<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jurusan_id',
        'alamat',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id', 'id');
    }

    public function profil()
    {
        return $this->hasOne(ProfilMahasiswa::class, 'mahasiswa_id', 'id');
    }

    public function mataKuliah()
    {
        return $this->belongsToMany(MataKuliah::class, 'mahasiswa_mata_kuliah')
            ->withPivot('nilai_huruf')
            ->withTimestamps();
    }
}
