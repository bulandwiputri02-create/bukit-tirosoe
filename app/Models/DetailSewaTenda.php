<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailSewaTenda extends Model
{
    protected $table = 'detail_sewa_tenda';

    protected $fillable = [
        'reservasi_id',
        'tenda_id',
        'jumlah',
        'harga_satuan',
        'subtotal',
    ];

    public function reservasi()
    {
        return $this->belongsTo(Reservasi::class);
    }

    public function tenda()
    {
        return $this->belongsTo(Tenda::class);
    }
}
