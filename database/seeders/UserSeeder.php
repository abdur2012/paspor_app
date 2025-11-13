<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi',
                'nik' => '1234567890123456',
                'password' => Hash::make('password'),
            ]
        );
    }
}
