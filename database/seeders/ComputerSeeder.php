<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;

class ComputerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat/Ambil User Admin (Required for Kategori & Produk)
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin default',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'phone' => '08123456789',
                'alamat' => 'Jl. Komputer No. 1'
            ]);
        }
        $userId = $user->id;

        // 2. Buat Kategori "Alat-alat Komputer"
        $kategoriHardware = Kategori::create([
            'kode_kategori' => 'KAT-HW',
            'nama_kategori' => 'Hardware Komputer',
            'slug_kategori' => 'hardware-komputer',
            'deskripsi_kategori' => 'Berbagai macam hardware komputer seperti Motherboard, VGA, RAM.',
            'status' => 'publish',
            'foto' => null,
            'user_id' => $userId
        ]);

        $kategoriAksesoris = Kategori::create([
            'kode_kategori' => 'KAT-ACC',
            'nama_kategori' => 'Aksesoris Komputer',
            'slug_kategori' => 'aksesoris-komputer',
            'deskripsi_kategori' => 'Aksesoris pelengkap komputer seperti Mouse, Keyboard, Headset.',
            'status' => 'publish',
            'foto' => null,
            'user_id' => $userId
        ]);

        $kategoriLaptop = Kategori::create([
            'kode_kategori' => 'KAT-LPT',
            'nama_kategori' => 'Laptop & Notebook',
            'slug_kategori' => 'laptop-notebook',
            'deskripsi_kategori' => 'Laptop untuk berbagai kebutuhan kerja dan gaming.',
            'status' => 'publish',
            'foto' => null,
            'user_id' => $userId
        ]);

        // 3. Buat Produk "Alat-alat Komputer"
        // Produk 1: Laptop
        Produk::create([
            'kategori_id' => $kategoriLaptop->id,
            'user_id' => $userId,
            'kode_produk' => 'PROD-ROG-001',
            'nama_produk' => 'ASUS ROG Zephyrus G14',
            'slug_produk' => 'asus-rog-zephyrus-g14',
            'deskripsi_produk' => 'Laptop gaming powerful dengan prosesor Ryzen 9 dan RTX 4060.',
            'foto' => null, // Nanti user bisa upload atau kita sediakan placeholder
            'qty' => 10,
            'satuan' => 'Unit',
            'harga' => 25000000,
            'status' => 'publish'
        ]);

        // Produk 2: Mouse
        Produk::create([
            'kategori_id' => $kategoriAksesoris->id,
            'user_id' => $userId,
            'kode_produk' => 'PROD-LOG-102',
            'nama_produk' => 'Logitech G102 Lightsync',
            'slug_produk' => 'logitech-g102-lightsync',
            'deskripsi_produk' => 'Mouse gaming dengan sensor berkualitas dan RGB lighting.',
            'foto' => null,
            'qty' => 50,
            'satuan' => 'Pcs',
            'harga' => 250000,
            'status' => 'publish'
        ]);

        // Produk 3: VGA
        Produk::create([
            'kategori_id' => $kategoriHardware->id,
            'user_id' => $userId,
            'kode_produk' => 'PROD-RTX-3060',
            'nama_produk' => 'NVIDIA RTX 3060 12GB',
            'slug_produk' => 'nvidia-rtx-3060-12gb',
            'deskripsi_produk' => 'Kartu grafis mumpuni untuk gaming 1080p dan editing video.',
            'foto' => null,
            'qty' => 5,
            'satuan' => 'Unit',
            'harga' => 4500000,
            'status' => 'publish'
        ]);

        // Produk 4: Keyboard
        Produk::create([
            'kategori_id' => $kategoriAksesoris->id,
            'user_id' => $userId,
            'kode_produk' => 'PROD-KEY-K2',
            'nama_produk' => 'Keychron K2 Wireless Mechanical',
            'slug_produk' => 'keychron-k2-wireless',
            'deskripsi_produk' => 'Keyboard mekanikal wireless compact 75% dengan switch Gateron.',
            'foto' => null,
            'qty' => 15,
            'satuan' => 'Pcs',
            'harga' => 1200000,
            'status' => 'publish'
        ]);

        // Produk 5: Monitor
        Produk::create([
            'kategori_id' => $kategoriHardware->id,
            'user_id' => $userId,
            'kode_produk' => 'PROD-MON-24',
            'nama_produk' => 'Samsung Odyssey G3 24"',
            'slug_produk' => 'samsung-odyssey-g3-24',
            'deskripsi_produk' => 'Monitor gaming 144Hz dengan response time 1ms.',
            'foto' => null,
            'qty' => 20,
            'satuan' => 'Unit',
            'harga' => 2100000,
            'status' => 'publish'
        ]);
    }
}
