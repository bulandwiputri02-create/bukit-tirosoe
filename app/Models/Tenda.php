<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenda extends Model
{
    protected $table = 'tenda';

    protected $fillable = [
        'nama_tenda',
        'deskripsi',
        'harga_sewa',
        'jumlah_stok',
        'gambar',
        'status',
    ];

    // Relasi dengan detail penyewaan
    public function detailSewaTenda()
    {
        return $this->hasMany(DetailSewaTenda::class, 'tenda_id');
    }
}
