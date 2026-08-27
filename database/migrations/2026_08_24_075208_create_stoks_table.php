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
        Schema::create('stoks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang')->unique(); // Unique agar tidak ada nama barang ganda
            $table->string('satuan');
            $table->decimal('stok_masuk', 10, 2)->default(0);
            $table->decimal('stok_terpakai', 10, 2)->default(0);
            $table->decimal('stok_akhir', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stoks');
    }
};
