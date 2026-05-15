<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lengkap',
        'alamat',
        'no_telepon',
        'email',
        'no_identitas',
    ];

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class, 'tamu_id');
    }
}
