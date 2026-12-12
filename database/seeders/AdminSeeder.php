<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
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