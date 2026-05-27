<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => '研修ユーザー',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}