<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaCamping extends Model
{
    protected $table = 'area_camping';

    protected $fillable = [
        'nama_area',
        'deskripsi',
        'harga_per_orang',
        'kapasitas',
        'gambar',
        'status',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}
