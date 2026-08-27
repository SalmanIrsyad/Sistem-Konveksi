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
        Schema::create('jahits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('pre_orders')->onDelete('cascade');
            $table->foreignId('produksi_cutting_id')->constrained('cuttings')->onDelete('cascade'); // Relasi ke hasil cutting
            $table->string('nama_operator'); // Sesuai pola praktis yang kita gunakan sebelumnya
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
        Schema::dropIfExists('jahits');
    }
};
