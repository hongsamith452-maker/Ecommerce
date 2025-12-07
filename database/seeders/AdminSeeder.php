<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;     // <--- MUST BE HERE
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            'Name' => 'Super Admin',
            'Username' => 'admin@samith123',
            'Password' => Hash::make('admin123'),
            'Type' => 'admin',
        ]);
    }
}
