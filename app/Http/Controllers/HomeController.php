<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // RBAC: Cek apakah user sudah login
        if (Auth::check()) {
            $user = Auth::user();
            
            // Admin, Canteen, Courier TIDAK BOLEH akses homepage ordering
            // Mereka punya panel sendiri sesuai SRS
            if (in_array($user->role, ['admin', 'canteen', 'courier'])) {
                return redirect('/admin');
            }
        }
        
        // Hanya GUEST dan USER (mahasiswa) yang boleh lihat katalog menu
        $canteens = Canteen::where('is_open', true)
            ->with('menus') // Eager load menu agar tidak berat
            ->get();

        return view('home', compact('canteens'));
    }
}