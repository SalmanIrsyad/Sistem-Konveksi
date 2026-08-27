<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    use HasFactory;

    protected $table = 'pemakaian_bahans';

    protected $fillable = [
        'tahap_produksi',
        'produksi_id',
        'stok_id',
        'jumlah',
    ];

    public function stok()
    {
        return $this->belongsTo(Stok::class, 'stok_id');
    }
}
