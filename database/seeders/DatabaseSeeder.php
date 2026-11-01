<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Administrator',
            'username' => 'admin',
            'email' => null,
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'PSWDO Personnel',
            'username' => 'personnel',
            'email' => null,
            'password' => Hash::make('password'),
            'role' => 'personnel',
        ]);
    }
}
