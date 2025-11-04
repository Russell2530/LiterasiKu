<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurnal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'ringkasan',
        'tanggal_baca',
        'gambar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

