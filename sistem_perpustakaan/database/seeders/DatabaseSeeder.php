<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'petugas']);
        Role::firstOrCreate(['name' => 'mahasiswa']);

        foreach (['Novel', 'Komik', 'Pelajaran', 'Ensiklopedia', 'Biografi'] as $kategori) {
            Category::firstOrCreate(['nama_kategori' => $kategori]);
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@perpustakaan.test'],
            ['name' => 'Admin Perpustakaan', 'password' => Hash::make('password')]
        );
        $admin->assignRole('admin');

    }
}
