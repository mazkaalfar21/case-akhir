<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserDemoController extends Controller
{
    public function createDemoUsers()
    {
        User::where('email', 'admin@example.com')->delete();
        User::where('email', 'petugas@example.com')->delete();
        User::where('email', 'user@example.com')->delete();

        User::create([
            'nama' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        User::create([
            'nama' => 'Petugas Sosial',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Buat user biasa - PASTIKAN ADA 'nama'
        User::create([
            'nama' => 'User Biasa',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return "✅ User demo berhasil dibuat!<br><br>
               📧 Admin: admin@example.com / password123<br>
               📧 Petugas: petugas@example.com / password123<br>
               📧 User: user@example.com / password123";
    }
}
