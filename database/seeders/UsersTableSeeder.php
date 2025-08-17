<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin',
                'username' => 'admin',
                'email' => 'admin@email.com',
                'password' => Hash::make('111'),
                'role' => 'admin',
                'status' => 'active'
            ],
            [
                'name' => 'User',
                'username' => 'user',
                'email' => 'user@email.com',
                'password' => Hash::make('111'),
                'role' => 'user',
                'status' => 'active'
            ],
            [
                'name' => 'Agent',
                'username' => 'agent',
                'email' => 'agent@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
            [
                'name' => 'Nibir Hossain',
                'username' => 'nibir',
                'email' => 'nibir@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
            [
                'name' => 'Afsar',
                'username' => 'afsar',
                'email' => 'afsar@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
            [
                'name' => 'Saim',
                'username' => 'saim',
                'email' => 'saim@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
            [
                'name' => 'Esrat',
                'username' => 'esrat',
                'email' => 'esrat@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
            [
                'name' => 'Romman',
                'username' => 'romman',
                'email' => 'romman@email.com',
                'password' => Hash::make('111'),
                'role' => 'agent',
                'status' => 'active'
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']], // check by unique email
                $user // if not exists, insert; if exists, update
            );
        }
    }
}
