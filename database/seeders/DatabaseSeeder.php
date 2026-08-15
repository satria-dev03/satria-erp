<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan Seeder Role & Permission Spatie
        $this->call([
            RoleAndPermissionSeeder::class,
        ]);

        // Buat User Super Admin Default
        $user = User::factory()->create([
            'name' => 'Super Admin SATRIA',
            'email' => 'admin@satria.com',
        ]);

        // Berikan role super-admin ke user ini
        $user->assignRole('super-admin');
    }
}