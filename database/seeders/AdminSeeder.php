<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('admin')->insert([
            'email' => 'admin@alfadigital.com',
            'password' => Hash::make('123456'), // sempre cifrar senha!
            'nome' => 'Administrador ',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
