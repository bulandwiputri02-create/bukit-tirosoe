<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bukittirosoe.com'],
            [
                'name' => 'Admin Bukit Tirosoe',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );
    }
}
