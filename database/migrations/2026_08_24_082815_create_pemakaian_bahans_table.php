<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemakaian_bahans', function (Blueprint $table) {
            $table->id();

            // Penanda tahap apa barang ini dipakai (Cutting / Jahit / Finishing)
            $table->string('tahap_produksi');

            // ID antrean dari tabel masing-masing
            $table->unsignedBigInteger('produksi_id');

            // Relasi ke tabel gudang stok
            $table->foreignId('stok_id')->constrained('stoks')->onDelete('cascade');

            $table->decimal('jumlah', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemakaian_bahans');
    }
};
