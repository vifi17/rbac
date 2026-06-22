<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Role
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleMahasiswa = Role::create(['name' => 'mahasiswa']);

        // 2. Buat Akun Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'), // passwordnya: password
        ]);
        $admin->assignRole($roleAdmin);

        // 3. Buat Akun Mahasiswa
        $mhs = User::create([
            'name' => 'Budi Mahasiswa',
            'email' => 'mhs@test.com',
            'password' => Hash::make('password'), // passwordnya: password
        ]);
        $mhs->assignRole($roleMahasiswa);
    }
}
