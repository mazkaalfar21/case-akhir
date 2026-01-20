<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::where('email', 'admin@example.com')->delete();
        User::where('email', 'petugas@example.com')->delete();
        User::where('email', 'user@example.com')->delete();

        User::create([
            'nama' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Petugas Sosial',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas'
        ]);

        User::create([
            'nama' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user'
        ]);

        $this->command->info('✅ User demo berhasil dibuat!');
        $this->command->info('📧 Admin: admin@example.com / password123');
        $this->command->info('📧 Petugas: petugas@example.com / password123');
        $this->command->info('📧 User: user@example.com / password123');
    }
}