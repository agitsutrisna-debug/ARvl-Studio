<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'RevalDinihari',
            'email' => 'reval@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('reval123'),
        ]);
    }
}