<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        User::factory()->count(3)->create([
            'password' => Hash::make('password'),
        ])->each(fn ($user) => $user->assignRole('organisateur'));

        User::factory()->count(10)->create([
            'password' => Hash::make('password'),
        ])->each(fn ($user) => $user->assignRole('utilisateur'));

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ])->assignRole('admin');
    }
}
