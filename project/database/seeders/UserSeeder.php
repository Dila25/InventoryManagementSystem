<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
       User::updateOrCreate(
            [
                // Find the user using this email
                'email' => 'admin@example.com',
            ],
            [
                // Create or update these values
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ]
        );
    }
}
