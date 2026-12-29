<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    // Simpan rincian sewa tenda setiap ada reservasi baru
    protected static function booted(): void
    {
        static::created(function (Reservasi $reservasi) {
            if (! $reservasi->tenda || $reservasi->jumlah_tenda_sewa < 1) {
                return;
            }

            $malam = (int) Carbon::parse($reservasi->tanggal_checkin)
                ->diffInDays(Carbon::parse($reservasi->tanggal_checkout));

            $reservasi->detailSewa()->create([
                'tenda_id' => $reservasi->tenda_id,
                'jumlah' => $reservasi->jumlah_tenda_sewa,
                'harga_satuan' => $reservasi->tenda->harga_sewa,
                'subtotal' => $reservasi->jumlah_tenda_sewa
                    * $reservasi->tenda->harga_sewa * $malam,
            ]);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tenda(): BelongsTo
    {
        return $this->belongsTo(Tenda::class, 'tenda_id');
    }

    public function detailSewa(): HasMany
    {
        return $this->hasMany(DetailSewaTenda::class, 'reservasi_id');
    }
}