<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('barang_id')->constrained('barang')->restrictOnDelete();
            $table->foreignId('lokasi_asal_id')->constrained('lokasi')->restrictOnDelete();
            $table->foreignId('lokasi_tujuan_id')->constrained('lokasi')->restrictOnDelete();
            $table->foreignId('kondisi_lama_id')->constrained('kondisi')->restrictOnDelete();
            $table->foreignId('kondisi_baru_id')->constrained('kondisi')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('pengguna')->restrictOnDelete();
            $table->date('tanggal');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi');
    }
};
