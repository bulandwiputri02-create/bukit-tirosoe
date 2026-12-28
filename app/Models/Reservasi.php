<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'kode_reservasi',
        'nama_pengunjung',
        'no_hp',
        'tanggal_checkin',
        'tanggal_checkout',
        'jumlah_pengunjung',
        'jumlah_tenda',
        'tenda_id',
        'jumlah_tenda_sewa',
        'total_biaya',
        'catatan',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenda(): BelongsTo
    {
        return $this->belongsTo(Tenda::class, 'tenda_id');
    }
}
