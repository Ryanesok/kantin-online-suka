<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session()->get('cart');
        
        if (!$cart || count($cart) == 0) {
            return redirect()->route('home')->with('error', 'Keranjang Anda kosong.');
        }

        $total = 0;
        foreach($cart as $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'delivery_location' => 'required|string|max:255',
            // Rule 'current_password' otomatis mengecek kecocokan dengan password user login
            'password' => ['required', 'current_password'], 
        ], [
            // Pesan Error Custom (Opsional, agar lebih ramah)
            'password.required' => 'Demi keamanan, mohon masukkan password Anda.',
            'password.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $cart = session()->get('cart');
        $user = Auth::user();

        if (!$cart) {
            return redirect()->route('home');
        }

        // --- LOGIKA PENGELOMPOKAN MANUAL (ANTI ERROR) ---
        // Kita kelompokkan sendiri agar Key ID Menu tidak hilang
        $groupedOrders = [];
        
        foreach ($cart as $menuId => $item) {
            // Cek apakah item ini punya menu_id? Jika tidak (data lama), ambil dari Key array ($menuId)
            if (!isset($item['menu_id'])) {
                $item['menu_id'] = $menuId;
            }
            
            $canteenId = $item['canteen_id'];
            $groupedOrders[$canteenId][] = $item;
        }

        // --- MULAI TRANSAKSI ---
        DB::transaction(function () use ($groupedOrders, $request, $user) {
            
            foreach ($groupedOrders as $canteenId => $items) {
                
                // Hitung total per kantin
                $subtotal = 0;
                foreach ($items as $item) {
                    $subtotal += $item['price'] * $item['quantity'];
                }

                // Buat Order
                $order = Order::create([
                    'user_id' => $user->id,
                    'canteen_id' => $canteenId,
                    'courier_id' => null,
                    'status' => 'pending',
                    'total_amount' => $subtotal,
                    'delivery_location' => $request->delivery_location,
                ]);

                // Buat Order Items
                foreach ($items as $details) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'menu_id' => $details['menu_id'], // Sekarang dijamin pasti ada
                        'quantity' => $details['quantity'],
                        'price' => $details['price'],
                    ]);
                }
            }
        });

        session()->forget('cart');

        return redirect()->route('dashboard')->with('success', 'Pesanan berhasil dibuat! Mohon tunggu konfirmasi kantin.');
    }
}