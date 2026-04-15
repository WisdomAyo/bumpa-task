<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bumpa.shop'],
            [
                'name'     => 'Bumpa Admin',
                'email'    => 'admin@bumpa.shop',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Seed a demo customer
        User::updateOrCreate(
            ['email' => 'customer@bumpa.shop'],
            [
                'name'     => 'Demo Customer',
                'email'    => 'customer@bumpa.shop',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );
    }
}
