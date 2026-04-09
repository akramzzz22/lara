<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('t_siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 10)->unique();
            $table->string('nama_lengkap', 100);
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('golongan_darah', 3);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('t_siswa');
    }
};
