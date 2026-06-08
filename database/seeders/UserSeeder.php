<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = 
            [
                'name' => 'John Doe',
                'email' => 'anton@gmail.com',
                'password' => bcrypt('password1'),
                'created_at' => now(),
                'updated_at' => now()
            ];

        DB::table('users')->insert($users);
    }
}
