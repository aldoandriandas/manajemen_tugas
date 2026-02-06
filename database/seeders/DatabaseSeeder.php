<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Aldo Andriandas',
            'email' => 'admin@gmail.com',
            'jabatan' => 'admin',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,

        ]);
        User::create([
            'nama' => 'Tini',
            'email' => 'tini@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,

        ]);
        User::create([
            'nama' => 'Tono',
            'email' => 'tono@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,

        ]);
        User::create([
            'nama' => 'Budi',
            'email' => 'budi@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('123123123'),
            'is_tugas' => false,

        ]);
    }
}
