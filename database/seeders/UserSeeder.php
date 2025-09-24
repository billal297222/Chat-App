<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Example: 5 users
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => "user{$i}",
                'email' => "user{$i}@example.com",
                'password' => Hash::make('12345678'), 
            ]);
        }
    }
}
