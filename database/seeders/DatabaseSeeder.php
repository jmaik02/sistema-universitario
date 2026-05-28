<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Usuario 1',
            'email' => 'user1@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'usuario'
        ]);

        User::create([
            'name' => 'Usuario 2',
            'email' => 'user2@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'usuario'
        ]);

        User::create([
            'name' => 'Usuario 3',
            'email' => 'user3@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'usuario'
        ]);

        User::create([
            'name' => 'omarqm',
            'email' => 'omarqm@gmail.com',
            'password' => Hash::make('Omar411*'),
            'role' => 'admin'
        ]);
    }
}