<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Shop::create([
            'name' => 'admin',
            'address' => 'Test User',
            'account' => 'admin',
            'email' => 'test@example.com',
            'password' => Hash::make("gorin"),
        ]);
    }
}
