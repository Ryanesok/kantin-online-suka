<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke Mahasiswa (User)
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Kantin
    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }
    
    // --- INI YANG HILANG DAN MENYEBABKAN ERROR ---
    // Relasi ke Kurir (User) - Sesuai SRS F-KNT-04
    public function courier(): BelongsTo
    {
        // Kita relasikan ke tabel users, tapi kuncinya courier_id
        return $this->belongsTo(User::class, 'courier_id');
    }

    // Tambahkan ini di dalam class Order
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}