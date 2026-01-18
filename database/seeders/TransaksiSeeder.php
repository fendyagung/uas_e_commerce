<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $user = \App\Models\User::first();
        if (!$user) {
            $user = \App\Models\User::create([
                'name' => 'Admin Test',
                'email' => 'admin@gmail.com',
                'password' => bcrypt('1234'),
                'phone' => '123',
                'alamat' => 'Yogya',
                'role' => 'admin'
            ]);
        }

        \App\Models\Transaksi::create([
            'user_id' => $user->id,
            'invoice' => 'INV/20260111/001',
            'subtotal' => 200000,
            'diskon' => 0,
            'ongkir' => 27000,
            'total' => 227000,
            'status_pembayaran' => 'Belum dibayar',
            'status_pengiriman' => 'Checkout',
        ]);

        \App\Models\Transaksi::create([
            'user_id' => $user->id,
            'invoice' => 'INV/20260111/002',
            'subtotal' => 150000,
            'diskon' => 10000,
            'ongkir' => 12000,
            'total' => 152000,
            'status_pembayaran' => 'Sudah dibayar',
            'status_pengiriman' => 'Dikirim',
        ]);
    }
}
