<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 8 Role Utama Platform SATRIA
        $roles = [
            'super-admin',
            'admin-sekolah',
            'kepala-sekolah',
            'guru',
            'wali-kelas',
            'staff',
            'siswa',
            'orang-tua',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }
    }
}