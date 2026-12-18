<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $fillable = [
        'booking_id',
        'nama_penyewa',
        'kamar',
        'periode',
        'tahun',
        'bulan',
        'jumlah',
        'status',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
