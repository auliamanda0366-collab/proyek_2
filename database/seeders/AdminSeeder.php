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
            ['email' => 'admin@tacfloristry.com'],
            [
                'name' => 'Admin TAC Floristry',
                'phone' => null,
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );
    }
}