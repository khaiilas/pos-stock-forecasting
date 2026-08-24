<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'status' => 'approved',
            'role_id' => '1',
        ]);
        User::create([
            'name' => 'Kasir 1',
            'email' => 'kasir@gmail.com',
            'password' => bcrypt('123456'),
            'role' => 'kasir'
        ]);
    }
}
