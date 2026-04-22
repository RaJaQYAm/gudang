<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Users
        User::create([
            'username' => 'admin',
            'password' => bcrypt('123'),
            'role' => 'admin',
        ]);

        User::create([
            'username' => 'user',
            'password' => bcrypt('123'),
            'role' => 'user',
        ]);

        // Database kosong, user bisa tambah data sendiri
    }
}
