<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat ADMIN
        User::create([
            'name' => 'admin',
            'email' => 'admin@kantin.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Buat MITRA KANTIN & TOKONYA
        $mitra = User::create([
            'name' => 'admin kantin fst',
            'email' => 'adminfst@kantin.com',
            'password' => Hash::make('adminfst123'),
            'role' => 'canteen',
        ]);

        $kantin = Canteen::create([
            'user_id' => $mitra->id,
            'name' => 'Kantin FST',
            'location' => 'Fakultas Sains dan Teknologi',
            'is_open' => true,
        ]);

        // 3. Buat MENU MAKANAN
        Menu::create([
            'canteen_id' => $kantin->id,
            'name' => 'Nasi Goreng',
            'description' => 'Nasi goreng maknyus',
            'price' => 12000,
            'stock_quantity' => 20,
            'image_path' => null, // Biarkan kosong dulu atau isi path dummy
        ]);

        Menu::create([
            'canteen_id' => $kantin->id,
            'name' => 'Es Teh manis',
            'description' => 'Es teh segar',
            'price' => 3000,
            'stock_quantity' => 50,
            'image_path' => null,
        ]);

        // 4. Buat KURIR
        User::create([
            'name' => 'Budi setiawan',
            'email' => 'budikurir@kantin.com',
            'password' => Hash::make('budikurir123'),
            'role' => 'courier',
        ]);

        // 5. Buat MAHASISWA
        User::create([
            'name' => 'Bella setia',
            'email' => 'bellafst@kantin.com',
            'password' => Hash::make('bella123'),
            'role' => 'user',
            'nim' => '1902122',
        ]);
    }
}