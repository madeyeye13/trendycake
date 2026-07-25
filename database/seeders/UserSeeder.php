<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@trendycakeaffairs.com'], // change to your real email if you prefer
            [
                'name' => 'Bezalel Koncept',
                'password' => Hash::make('Qwertyuiop123*!'), // change this before going live
                'email_verified_at' => now(),
            ]
        );

        $superAdmin->assignRole('super-admin');
    }
}