<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;
use App\Models\Service;
use App\Models\User; // Tambahkan ini

class transaction extends Model
{
    protected $fillable = [
        'user_id',     // TAMBAHKAN INI: Agar pesanan user baru terlacak
        'customer_id', // Ini untuk pelanggan tetap (hasil input Admin)
        'service_id',
        'qty',
        'harga',
        'total',
        'diskon',
        'status',
        'tanggal'
    ];

    // Relasi ke tabel User (PENTING: Untuk menangkap pesanan customer baru)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke tabel customer
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi ke tabel service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
