<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // <--- Import ini
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Tambahkan "implements FilamentUser"
class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canteen(): HasOne
    {
        return $this->hasOne(Canteen::class);
    }

    // --- FUNGSI PENJAGA PINTU ---
    public function canAccessPanel(Panel $panel): bool
    {
        // Hanya izinkan masuk jika role-nya BUKAN 'user' (mahasiswa)
        return in_array($this->role, ['admin', 'canteen', 'courier']);
    }
}