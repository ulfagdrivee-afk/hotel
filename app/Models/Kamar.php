<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
     use HasFactory;

    protected $fillable = [
        'no_kamar',
        'tipe_id',
        'status_kamar',
    ];

    public function tipe()
    {
        return $this->belongsTo(Tipe::class, 'tipe_id');
    }

    public function kamar()
    {
        return $this->hasMany(Kamar::class, 'kamar_id');
    }
}
