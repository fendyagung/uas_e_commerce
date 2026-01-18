<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;

class ComputerToolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ensure we have a user to assign to
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin Temp',
                'email' => 'admin@temp.com',
                'password' => bcrypt('password'),
                'phone' => '08123456789',
                'role' => 'admin',
            ]);
        }

        // Create Category "Alat-alat Komputer"
        $kategori = Kategori::firstOrCreate(
            ['slug_kategori' => 'alat-alat-komputer'],
            [
                'kode_kategori' => 'KAT-KOMP',
                'nama_kategori' => 'Alat-alat Komputer',
                'deskripsi_kategori' => 'Berbagai macam peralatan komputer berkualitas',
                'status' => 'publish',
                'user_id' => $user->id,
            ]
        );

        // Create Products
        $products = [
            [
                'kode_produk' => 'PROD-MOUSE-001',
                'nama_produk' => 'Mouse Gaming Logitech',
                'slug_produk' => 'mouse-gaming-logitech',
                'deskripsi_produk' => 'Mouse gaming dengan sensor presisi tinggi dan RGB lighting.',
                'harga' => 350000,
                'qty' => 50,
                'satuan' => 'pcs',
                'status' => 'publish',
            ],
            [
                'kode_produk' => 'PROD-KEYB-002',
                'nama_produk' => 'Keyboard Mechanical Rexus',
                'slug_produk' => 'keyboard-mechanical-rexus',
                'deskripsi_produk' => 'Keyboard mechanical dengan switch blue yang clicky dan nyaman.',
                'harga' => 450000,
                'qty' => 30,
                'satuan' => 'pcs',
                'status' => 'publish',
            ],
            [
                'kode_produk' => 'PROD-MON-003',
                'nama_produk' => 'Monitor Samsung 24 Inch',
                'slug_produk' => 'monitor-samsung-24-inch',
                'deskripsi_produk' => 'Monitor Full HD dengan panel IPS untuk warna yang tajam.',
                'harga' => 1500000,
                'qty' => 10,
                'satuan' => 'unit',
                'status' => 'publish',
            ],
        ];

        foreach ($products as $prod) {
            Produk::firstOrCreate(
                ['slug_produk' => $prod['slug_produk']],
                array_merge($prod, [
                    'kategori_id' => $kategori->id,
                    'user_id' => $user->id,
                ])
            );
        }
    }
}
