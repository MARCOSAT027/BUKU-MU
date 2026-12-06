<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate: aman dijalankan berulang kali (tidak dobel)
        User::updateOrCreate(
            ['email' => 'adminmu@admin.com'],
            [
                'name'     => 'Admin Perpustakaan
                ',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}