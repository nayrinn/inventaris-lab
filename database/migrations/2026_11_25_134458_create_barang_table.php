<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->text('spesifikasi')->nullable();
            $table->foreignId('lokasi_id')->constrained('lokasi')->restrictOnDelete();
            $table->foreignId('kondisi_id')->constrained('kondisi')->restrictOnDelete();
            $table->integer('jumlah')->default(0);
            $table->decimal('harga_satuan', 15, 2)->nullable();
            $table->date('tanggal_perolehan')->nullable();
            $table->string('sumber_dana')->nullable();
            $table->string('foto')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};