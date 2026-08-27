<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finishing extends Model
{
    use HasFactory;

    protected $table = 'finishings';

    protected $fillable = [
        'order_id',
        'produksi_jahit_id',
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

    public function jahit()
    {
        return $this->belongsTo(Jahit::class, 'produksi_jahit_id');
    }

    public function pemakaianBahans()
    {
        return $this->hasMany(PemakaianBahan::class, 'produksi_id')->where('tahap_produksi', 'Finishing');
    }
}
