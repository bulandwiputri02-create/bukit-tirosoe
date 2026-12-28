<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriWisata extends Model
{
    protected $table = 'galeri_wisata';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
    ];
}
