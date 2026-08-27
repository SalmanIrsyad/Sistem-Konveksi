<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cuttings', function (Blueprint $table) {
            // Menambahkan relasi ke tabel stoks dan jumlah bahan yang dipakai
            $table->foreignId('stok_id')->nullable()->constrained('stoks')->onDelete('set null');
            $table->decimal('bahan_terpakai', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('cuttings', function (Blueprint $table) {
            $table->dropForeign(['stok_id']);
            $table->dropColumn(['stok_id', 'bahan_terpakai']);
        });
    }
};
