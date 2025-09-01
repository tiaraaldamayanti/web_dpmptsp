<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
{
    $admins = [
        [
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ],
        [
            'name' => 'Nindita',
            'email' => 'admin2@example.com',
            'password' => Hash::make('rahasia456'),
        ],
    ];

    foreach ($admins as $data) {
        \App\Models\Admin::updateOrCreate(
            ['email' => $data['email']], // cek email
            $data // kalau ada, update; kalau belum ada, create
        );
    }
}

}
