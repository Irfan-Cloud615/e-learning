<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Administrator Sync',
            'email' => 'admin@sync.com',
            'password' => bcrypt('password'),
            'role' => 'administrator',
        ]);

        User::factory()->create([
            'name' => 'Guru Sync',
            'email' => 'guru@sync.com',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        User::factory()->create([
            'name' => 'Siswa Sync',
            'email' => 'siswa@sync.com',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);
    }
}
