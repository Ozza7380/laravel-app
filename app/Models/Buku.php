<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $fillable = ['judul', 'penulis', 'selesai'];

    protected $casts = [
        'selesai' => 'boolean',
    ];
}
