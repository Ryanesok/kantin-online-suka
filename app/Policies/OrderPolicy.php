<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * OrderPolicy - RBAC untuk Manajemen Order
 * 
 * ADMIN:
 * ✅ Melihat semua order (viewAny, view) - F-ADM-01 monitoring
 * ❌ TIDAK bisa membuat order (create) - bukan pembeli
 * ❌ TIDAK bisa mengubah status (update) - hanya monitoring
 * ❌ TIDAK bisa menghapus order (delete) - data keuangan
 * 
 * CANTEEN (Mitra):
 * ✅ Melihat order masuk ke kantin sendiri (view)
 * ✅ Mengubah status (update) - pending → cooking → delivery (F-KNT-05)
 * ✅ Assign kurir (update courier_id) - F-KNT-04
 * ❌ TIDAK bisa membuat order palsu
 * ❌ TIDAK bisa hapus order
 * ❌ TIDAK bisa melihat order kantin lain
 * 
 * COURIER (Kurir):
 * ✅ Melihat order yang DITUGASKAN ke dia (view) - courier_id match
 * ✅ Mengubah status (update) - delivery → completed (F-KUR-03)
 * ❌ TIDAK bisa melihat order yang bukan tugasnya
 * ❌ TIDAK bisa membuat/hapus order
 * ❌ TIDAK bisa mengubah courier assignment
 * 
 * USER (Mahasiswa):
 * ❌ TIDAK ada akses ke OrderResource (Filament)
 * ℹ️ User membuat order via OrderController->store()
 * ℹ️ User melihat order via DashboardController
 */
class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        // Semua pihak internal butuh melihat order
        return in_array($user->role, ['admin', 'canteen', 'courier']);
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->role === 'admin') return true;
        
        // Kantin hanya lihat orderan dia
        if ($user->role === 'canteen') {
            return $order->canteen_id === $user->canteen?->id;
        }

        // Kurir HANYA lihat orderan yang sudah DITUGASKAN ke dia
        if ($user->role === 'courier') {
            return $order->courier_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        // DILARANG. Order dibuat oleh Mahasiswa di halaman depan (Home).
        // Admin/Kantin tidak boleh membuat order palsu.
        return false;
    }

    public function update(User $user, Order $order): bool
    {
        // Admin hanya Monitoring (F-ADM-01). Tidak boleh ubah status.
        if ($user->role === 'admin') return false;

        // Kantin ubah status: Pending -> Cooking -> Ready 
        if ($user->role === 'canteen') {
            return $order->canteen_id === $user->canteen?->id;
        }

        // Kurir HANYA bisa ubah order yang DITUGASKAN ke dia (F-KUR-03)
        if ($user->role === 'courier') {
            return $order->courier_id === $user->id;
        }

        return false;
    }

    public function delete(User $user, Order $order): bool
    {
        // Order adalah data Keuangan/Riwayat.
        // TIDAK BOLEH ADA YANG MENGHAPUSNYA (Soft delete disarankan jika perlu).
        return false;
    }
}