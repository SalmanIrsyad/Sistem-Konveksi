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
        Schema::create('cuttings', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel pre_orders tetap dipertahankan
            $table->foreignId('order_id')->constrained('pre_orders')->onDelete('cascade');

            // Mengganti operator_id menjadi inputan string biasa
            $table->string('nama_operator');

            $table->date('tanggal_produksi');
            $table->integer('target_pcs');
            $table->integer('hasil_pcs')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuttings');
    }
};
