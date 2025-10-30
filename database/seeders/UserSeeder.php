<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',  
            ],
            [
                'name' =>'gusti',
                'email' => 'gusti@gmail.com',
                'password' => Hash::make('anjing'),
                'role' => 'admin',
            ]
        ];

        foreach ($user as $key => $value) {
            User::create($value);
        }
    }
}
