<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'مدير النظام',
                'username' => 'admin',
                'email' => 'admin@lab.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ],
            [
                'name' => 'موظف الاستقبال',
                'username' => 'reception',
                'email' => 'reception@lab.com',
                'password' => Hash::make('password'),
                'role' => 'reception',
                'is_active' => true,
            ],
            [
                'name' => 'فني المعمل',
                'username' => 'technician',
                'email' => 'technician@lab.com',
                'password' => Hash::make('password'),
                'role' => 'technician',
                'is_active' => true,
            ],
            [
                'name' => 'دكتور أحمد',
                'username' => 'doctor',
                'email' => 'doctor@lab.com',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'is_active' => true,
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}

