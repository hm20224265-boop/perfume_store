<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Eslam naser',
            'email' => 'en20223287@sva.edu.eg',
            'password' => Hash::make('30405081702238'),
            'is_admin' => 1
        ]);

        User::create([
            'name' => 'walid',
            'email' => 'wudparfume@gmail.com',
            'password' => Hash::make('12345678'),
            'is_admin' => 1
        ]);
    }
}

