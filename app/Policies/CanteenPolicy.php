<?php

namespace App\Policies;

use App\Models\Canteen;
use App\Models\User;

/**
 * CanteenPolicy - RBAC untuk Manajemen Kantin
 * 
 * ADMIN:
 * ✅ Melihat semua kantin (viewAny, view)
 * ✅ Membuat kantin baru (create) - F-ADM registrasi mitra
 * ✅ Mengedit data kantin (update) - info kontak, alamat
 * ✅ Menghapus kantin (delete) - jika kontrak berakhir
 * 
 * CANTEEN (Mitra):
 * ✅ Melihat kantin milik sendiri (view)
 * ✅ Update status operasional (update) - buka/tutup, jam operasi
 * ❌ TIDAK bisa membuat kantin baru (harus melalui admin)
 * ❌ TIDAK bisa menghapus kantin
 * ❌ TIDAK bisa melihat kantin lain
 * 
 * COURIER/USER:
 * ❌ Tidak ada akses ke CanteenResource
 */
class CanteenPolicy
{
    public function viewAny(User $user): bool
    {
        // Admin memantau semua, Mitra melihat punya sendiri
        return in_array($user->role, ['admin', 'canteen']);
    }

    public function view(User $user, Canteen $canteen): bool
    {
        if ($user->role === 'admin') return true;
        // Mitra hanya boleh lihat tokonya sendiri
        return $user->role === 'canteen' && $canteen->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // Hanya Admin yang mendaftarkan Kantin baru ke sistem
        return $user->role === 'admin';
    }

    public function update(User $user, Canteen $canteen): bool
    {
        if ($user->role === 'admin') return true;
        
        // Mitra Kantin BOLEH update (misal: ubah status Buka/Tutup)
        // Asalkan itu kantin miliknya sendiri
        return $user->role === 'canteen' && $canteen->user_id === $user->id;
    }

    public function delete(User $user, Canteen $canteen): bool
    {
        // Penghapusan Toko adalah hak Admin (Kontrak selesai/Pelanggaran)
        return $user->role === 'admin';
    }
    
    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Canteen $canteen): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Canteen $canteen): bool
    {
        return $user->role === 'admin';
    }
}