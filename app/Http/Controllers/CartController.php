<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // 1. Tampilkan Halaman Keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        
        // Hitung total harga
        $total = 0;
        foreach($cart as $id => $details) {
            $total += $details['price'] * $details['quantity'];
        }

        return view('cart', compact('cart', 'total'));
    }

    // 2. Tambah Menu ke Keranjang
    public function addToCart($id)
    {
        $menu = Menu::findOrFail($id);
        $cart = session()->get('cart', []);

        // Cek: Apakah menu ini sudah ada di keranjang?
        if(isset($cart[$id])) {
            // Jika ada, tambah jumlahnya
            $cart[$id]['quantity']++;
        } else {
            // Jika belum, masukkan data baru
            $cart[$id] = [
                "menu_id" => $menu->id,
                "name" => $menu->name,
                "quantity" => 1,
                "price" => $menu->price,
                "image" => $menu->image_path,
                "canteen_id" => $menu->canteen_id, // Penting untuk grouping order nanti
                "canteen_name" => $menu->canteen->name
            ];
        }

        // Simpan kembali ke sesi
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Menu berhasil ditambahkan ke keranjang!');
    }

    // 3. Hapus Item dari Keranjang
    public function remove(Request $request)
    {
        if($request->id) {
            $cart = session()->get('cart');
            
            if(isset($cart[$request->id])) {
                unset($cart[$request->id]);
                session()->put('cart', $cart);
            }
            
            return redirect()->back()->with('success', 'Menu dihapus dari keranjang.');
        }
    }

    // 4. Update Jumlah Pesanan (TAMBAHAN BARU)
    public function update(Request $request)
    {
        if($request->id && $request->quantity) {
            $cart = session()->get('cart');
            
            // Validasi sederhana: quantity tidak boleh kurang dari 1
            if ($request->quantity < 1) {
                // Opsional: Bisa redirect error atau set jadi 1
                 $request->quantity = 1;
            }

            // Update session
            $cart[$request->id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            
            return redirect()->back()->with('success', 'Jumlah pesanan berhasil diperbarui!');
        }
    }
}