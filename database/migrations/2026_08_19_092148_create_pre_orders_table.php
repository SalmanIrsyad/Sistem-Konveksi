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
        Schema::create('pre_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order');
            $table->string('nama_konsumen');
            $table->string('nama_barang');
            $table->integer('jumlah_barang');
            $table->date('tanggal_terima');
            $table->date('deadline');
            $table->text('keterangan_size')->nullable();
            $table->enum('status_order', ['Pending', 'Proses', 'Selesai', 'Batal'])->default('Pending');
            // $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pre_orders');
    }
};
