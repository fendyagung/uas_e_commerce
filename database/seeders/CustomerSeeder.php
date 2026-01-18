<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Customer::create([
            'nama_customer' => 'Albert Chandra',
            'email' => 'albert@gmail.com',
            'no_telp' => '085852527575',
            'alamat' => 'Jln. Jend Sudirman no.1, Yogyakarta',
            'status' => 'Aktif',
        ]);

        \App\Models\Customer::create([
            'nama_customer' => 'John Doe',
            'email' => 'john@example.com',
            'no_telp' => '081234567890',
            'alamat' => 'Jl. Malioboro, Yogyakarta',
            'status' => 'Aktif',
        ]);
    }
}
