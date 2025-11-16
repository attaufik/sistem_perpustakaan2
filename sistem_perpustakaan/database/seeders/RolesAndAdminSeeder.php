<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class RolesAndAdminSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'petugas']);
        Role::firstOrCreate(['name' => 'mahasiswa']);

        if (!User::where('email', 'admin@perpustakaan.test')->exists()) {
            $admin = User::create([
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@perpustakaan.test',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]);
            $admin->assignRole('admin');
        }


        
    }
}
