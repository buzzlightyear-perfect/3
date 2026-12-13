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
        'jurusan',
        'alamat',
    ];
}