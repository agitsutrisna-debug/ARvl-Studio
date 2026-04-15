<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'RenalDinhior',
            'email' => 'renal@gmail.com',
            'role' => 'user',
            'password' => bcrypt('renal123'),
        ]);
    }
}