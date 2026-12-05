<?php
namespace Database\Seeders;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        User::create(['name' => 'Admin Sistem', 'email' => 'admin@unpam.ac.id', 'password' => Hash::make('password123'), 'role' => 'admin']);
        User::create(['name' => 'Faturohman', 'email' => 'faturohman@unpam.ac.id', 'password' => Hash::make('password123'), 'role' => 'mahasiswa']);
        Mahasiswa::create(['nim' => '251011700893', 'nama' => 'Faturohman', 'komentar' => 'Uji keamanan Laravel (SQLi, Validasi, XSS, CSRF, Auth).']);
    }
}