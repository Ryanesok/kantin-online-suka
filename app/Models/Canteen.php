<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // <--- JANGAN LUPA INI

class Canteen extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Relasi ke Pemilik (User)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // --- TAMBAHKAN BAGIAN INI ---
    // Relasi: Satu Kantin punya Banyak Menu
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
}