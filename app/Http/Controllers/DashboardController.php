<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // 1. Ambil Pesanan yang SEDANG BERJALAN (Belum Selesai)
        // Status: pending, cooking, delivery
        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'cooking', 'delivery'])
            ->with(['canteen', 'courier']) // Load data kantin & kurir
            ->latest()
            ->get();

        // 2. Ambil Riwayat Pesanan (Sudah Selesai)
        // Status: completed
        $historyOrders = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->with('canteen')
            ->latest()
            ->limit(10) // Tampilkan 10 terakhir saja agar tidak berat
            ->get();

        return view('dashboard', compact('activeOrders', 'historyOrders'));
    }
}