<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('t_percobaan', function (Blueprint $table) {
            $table->id(); 
            $table->string('nama', 100);
            $table->text('deskripsi'); 
            $table->integer('jumlah');
            $table->bigInteger('nomor_besar');
            $table->float('nilai_float', 8, 2); 
            $table->decimal('nilai_decimal', 10, 2); 
            $table->boolean('is_active')->default(true); 
            $table->date('tanggal_lahir');
            $table->time('jam_mulai'); 
            $table->dateTime('waktu_event');
           $table->string('status')->default('draft');
            $table->json('data_json');
            $table->binary('file_biner')->nullable(); 
            $table->uuid('kode_unik');
            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_percobaan');
    }
};
