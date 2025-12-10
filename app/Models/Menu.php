<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use HasFactory;

    // Matikan proteksi agar data bisa masuk
    protected $guarded = [];

    // Relasi: Satu menu pasti milik satu kantin
    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }
}