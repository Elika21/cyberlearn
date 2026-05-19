<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Menggunakan updateOrCreate agar tidak eror jika dijalankan berulang kali
    \App\Models\User::updateOrCreate(
        ['email' => 'admin@cyberlearn.com'], // Cek berdasarkan email ini
        [
            'name' => 'Super Admin CyberLearn',
            'password' => \Illuminate\Support\Facades\Hash::make('AdmiN1945'),
            'role' => 'admin',
        ]
    );

    \App\Models\User::updateOrCreate(
        ['email' => 'mentor@cyberlearn.com'], // Cek berdasarkan email ini
        [
            'name' => 'Dosen Mentor Cyber',
            'password' => \Illuminate\Support\Facades\Hash::make('MentoR1945'),
            'role' => 'mentor',
        ]
    );
}
}