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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->text('isi_laporan'); // Untuk menyimpan teks keluhan
            $table->string('foto')->nullable(); // nullable berarti boleh kosong (tidak wajib unggah foto)
            $table->string('kategori_ai')->nullable(); // Akan diisi oleh AI nanti
            $table->string('urgensi_ai')->nullable(); // Akan diisi oleh AI nanti
            $table->enum('status', ['menunggu', 'diproses', 'selesai'])->default('menunggu');
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
