<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cutting extends Model
{
    use HasFactory;

    protected $table = 'cuttings';

    // Kolom kembali bersih seperti semula
    protected $fillable = [
        'order_id',
        'nama_operator',
        'tanggal_produksi',
        'target_pcs',
        'hasil_pcs',
        'keterangan',
    ];

    public function preorder()
    {
        return $this->belongsTo(PreOrder::class, 'order_id');
    }

    // Relasi baru ke tabel Pemakaian Bahan khusus untuk tahap Cutting
    public function pemakaianBahans()
    {
        return $this->hasMany(PemakaianBahan::class, 'produksi_id')->where('tahap_produksi', 'Cutting');
    }
}
