<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'albert.ch@mercubuana-yogya.ac.id'],
            [
                'name' => 'Albert Chandra',
                'password' => bcrypt('1234'),
                'phone' => '123456789',
                'alamat' => 'Yogyakarta',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'fendagung515@gmail.com'],
            [
                'name' => 'Fend Agung',
                'password' => bcrypt('1234'),
                'phone' => '081234567890',
                'alamat' => 'Yogyakarta',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'member@ecommerce.com'],
            [
                'name' => 'Member Test',
                'password' => bcrypt('1234'),
                'phone' => '08987654321',
                'alamat' => 'Jakarta',
                'role' => 'member',
            ]
        );
    }

    public function down()
    {
        \Illuminate\Support\Facades\Schema::dropIfExists('users');
    }
}
