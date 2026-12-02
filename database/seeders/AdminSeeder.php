<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Akun admin dibuat lewat seeder, BUKAN lewat register, karena kolom
     * 'role' sengaja tidak ada di $fillable model User.
     * firstOrNew + forceFill membuat seeder aman dijalankan berulang
     * (tidak error karena email duplikat).
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@gmail.com']);

        $admin->forceFill([
            'name' => 'Admin',
            'password' => '11223344', // otomatis di-hash oleh cast 'hashed' (akun dev saja)
            'role' => 'admin',
        ])->save();
    }
}
