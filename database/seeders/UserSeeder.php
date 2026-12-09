<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's default administrator.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'id' => 9999,
            'name' => 'Miguel Carmona',
            'username' => 'miguelcar18',
            'email' => 'miguelcar18@gmail.com',
            'password' => Hash::make('1234'),
            'path' => '2016-09-18 05:26:2225miguel.jpeg',
            'rol' => 1,
            'details' => 'Datos usuario administrador',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
