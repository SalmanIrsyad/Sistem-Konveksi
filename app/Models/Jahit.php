<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jahit extends Model
{
    use HasFactory;

    protected $table = 'jahits';

    protected $fillable = [
        'order_id',
        'produksi_cutting_id',
        'nama_operator',
        'tanggal_produksi',
        'target_pcs',
        'hasil_pcs',
        'keterangan',
    ];

    // Relasi ke PreOrder
    public function preorder()
    {
        return $this->belongsTo(PreOrder::class, 'order_id');
    }

    // Relasi ke Cutting
    public function cutting()
    {
        return $this->belongsTo(Cutting::class, 'produksi_cutting_id');
    }

    public function pemakaianBahans()
    {
        return $this->hasMany(PemakaianBahan::class, 'produksi_id')->where('tahap_produksi', 'Jahit');
    }
}
