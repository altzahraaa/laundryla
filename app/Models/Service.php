<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga',
        'satuan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'harga' => 'integer',
    ];
}
