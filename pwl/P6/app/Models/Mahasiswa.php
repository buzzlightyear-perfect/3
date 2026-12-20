<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Nama tabel yang terkait dengan model
    protected $table = 'mahasiswa';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'nim',
        'nama',
        'email',
        'jurusan_id',
        'alamat',
    ];

    // Mahasiswa milik satu jurusan
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id', 'id');
    }
}
