<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@sekolah.sch.id'], [
            'name' => 'Admin Sekolah',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'guru@sekolah.sch.id'], [
            'name' => 'Guru PKN',
            'password' => bcrypt('password'),
            'role' => 'guru',
        ]);

        User::updateOrCreate(['email' => 'siswa@sekolah.sch.id'], [
            'name' => 'Siswa XII RPL',
            'password' => bcrypt('password'),
            'role' => 'siswa',
        ]);
    }
}