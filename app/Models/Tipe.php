<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipe extends Model
{
     use HasFactory;

    protected $fillable = [
        'nama_tipe',
        'harga_per_malam',
        'kapasitas',
    ];

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'tipe_id');
    }
}
