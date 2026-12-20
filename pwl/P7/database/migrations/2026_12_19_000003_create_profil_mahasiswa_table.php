<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->unique()
                ->constrained('mahasiswa')->cascadeOnDelete();
            $table->string('tempat_lahir', 50);
            $table->date('tgl_lahir');
            $table->string('no_telepon', 20);
            $table->string('nama_wali', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_mahasiswa');
    }
};
