<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    public function run()
    {
        // SUPERADMIN
        User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => bcrypt('password'),
            'role' => 'superadmin',
            'instansi' => 'Pusat',
        ]);

        // DOSEN 1
        User::create([
            'name' => 'Dosen Satu',
            'email' => 'dosen1@funbionic.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'instansi' => 'Universitas A',
        ]);

        // DOSEN 2
        User::create([
            'name' => 'Dosen Dua',
            'email' => 'dosen2@funbionic.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'instansi' => 'Universitas B',
        ]);

        // DOSEN 3 (opsional)
        User::create([
            'name' => 'Dosen Tiga',
            'email' => 'dosen3@funbionic.com',
            'password' => bcrypt('password'),
            'role' => 'dosen',
            'instansi' => 'Universitas C',
        ]);
    }
}
