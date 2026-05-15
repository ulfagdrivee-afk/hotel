<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
      use HasFactory;
     
    protected $fillable = [
        'tamu_id',
        'kamar_id',
        'tanggal_checkin',
        'tanggal_checkout',
        'status_pemesana',
    ];
    public function tamu()
    {
        return $this->belongsTo(Tamu::class, 'tamu_id');
    }
    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }

     public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'reservasi_id');
    }
}
