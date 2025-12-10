<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

/**
 * MenuPolicy - RBAC untuk Manajemen Menu (F-KNT-02)
 * 
 * ADMIN:
 * ✅ Melihat semua menu (viewAny, view) - untuk monitoring
 * ❌ TIDAK bisa membuat menu (create) - bukan chef
 * ❌ TIDAK bisa mengedit menu (update) - bukan pemilik
 * ❌ TIDAK bisa menghapus menu (delete)
 * 
 * CANTEEN (Mitra):
 * ✅ Melihat menu milik sendiri (view)
 * ✅ Membuat menu baru (create) - F-KNT-02 CRUD
 * ✅ Mengedit menu (update) - harga, stok, foto (F-KNT-03)
 * ✅ Menghapus menu (delete) - produk discontinue
 * ❌ TIDAK bisa melihat/edit menu kantin lain
 * 
 * COURIER/USER:
 * ❌ Tidak ada akses ke MenuResource
 * ℹ️ User melihat menu via HomeController (public catalog)
 */
class MenuPolicy
{
    public function viewAny(User $user): bool
    {
        // Admin monitoring, Kantin kelola stok
        return in_array($user->role, ['admin', 'canteen']);
    }

    public function view(User $user, Menu $menu): bool
    {
        if ($user->role === 'admin') return true;
        // Kantin lihat menu sendiri
        return $user->role === 'canteen' && $menu->canteen->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        // Admin DILARANG masak. Hanya Kantin yang boleh buat menu.
        return $user->role === 'canteen';
    }

    public function update(User $user, Menu $menu): bool
    {
        // Admin DILARANG edit rasa/harga.
        if ($user->role === 'admin') return false;

        // Kantin edit menu sendiri
        return $user->role === 'canteen' && $menu->canteen->user_id === $user->id;
    }

    public function delete(User $user, Menu $menu): bool
    {
        if ($user->role === 'admin') return false;

        // Kantin hapus menu sendiri
        return $user->role === 'canteen' && $menu->canteen->user_id === $user->id;
    }
}