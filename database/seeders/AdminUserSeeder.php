<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Guru (Admin)
        User::updateOrCreate(
            ['email' => 'guru@example.com'], // unik
            [
                'name' => 'Guru Rapaka',
                'password' => Hash::make('password'),
                'role' => 'guru',
            ]
        );

        // Siswa 1
        User::updateOrCreate(
            ['email' => 'siswa1@example.com'],
            [
                'name' => 'Rapaka Siswa',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );

        // Siswa 2
        User::updateOrCreate(
            ['email' => 'siswa2@example.com'],
            [
                'name' => 'Aurel Siswa',
                'password' => Hash::make('password'),
                'role' => 'siswa',
            ]
        );
    }
}
