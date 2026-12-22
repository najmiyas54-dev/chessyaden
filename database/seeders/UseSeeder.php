<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['name' => 'chessy'], [
            'email' => 'chessy@blog.com',
            'password' => Hash::make('chessy123'),
        ]);

        User::firstOrCreate(['name' => 'raden'], [
            'email' => 'raden@blog.com',
            'password' => Hash::make('raden123'),
        ]);
    }
}
