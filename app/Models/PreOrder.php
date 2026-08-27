<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreOrder extends Model
{
    use HasFactory;

    // Memastikan tabel yang dibaca benar
    protected $table = 'pre_orders';

    // Kolom yang boleh diisi
    protected $fillable = [
        'kode_order',
        'nama_konsumen',
        'nama_barang',
        'jumlah_barang',
        'tanggal_terima',
        'deadline',
        'keterangan_size',
        'status_order',
    ];
}
