<?php

namespace Database\Seeders;

use App\Models\User2;
use Iluminate\Support\Facedes\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User2::factory()->create([
            'username' => 'admin',
            'password' => Hash::make('test@example.com'),
        ]);
    }
}
