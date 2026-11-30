<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Fakultas',
            'email' => 'admin@inventaris.test',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Petugas Gudang',
            'email' => 'petugas@inventaris.test',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);
    }
}
