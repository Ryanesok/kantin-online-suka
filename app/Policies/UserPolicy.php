<?php

namespace App\Policies;

use App\Models\User;

/**
 * UserPolicy - RBAC untuk Manajemen User
 * 
 * ADMIN:
 * ✅ Melihat semua user (viewAny, view)
 * ✅ Membuat user baru (create) - F-ADM untuk registrasi mitra/kurir
 * ✅ Mengedit data user (update) - ganti nama, reset password
 * ✅ Menghapus user (delete) - KECUALI diri sendiri dan admin lain
 * 
 * CANTEEN/COURIER/USER:
 * ❌ Tidak ada akses ke UserResource di Filament
 * ❌ Tidak bisa melihat/edit user lain
 */
class UserPolicy
{
    // Melihat daftar user (Halaman Index)
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Melihat detail satu user (Halaman Detail)
    public function view(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    // Membuat user baru (Mitra/Kurir)
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Mengedit data user (Reset password/Ganti nama)
    public function update(User $user, User $model): bool
    {
        return $user->role === 'admin';
    }

    // Menghapus user
    public function delete(User $user, User $model): bool
    {
        // ATURAN 1: Dilarang menghapus DIRI SENDIRI (Mencegah Lockout)
        if ($user->id === $model->id) {
            return false;
        }

        // ATURAN 2: Dilarang menghapus Admin Utama (Biasanya ID 1)
        if ($model->id === 1) {
            return false;
        }

        // ATURAN 3: Admin tidak boleh menghapus sesama Admin (Jika konsepnya Admin Tunggal)
        if ($model->role === 'admin') {
            return false;
        }

        // Selain itu (hapus user/kurir/kantin), boleh.
        return $user->role === 'admin';
    }
}