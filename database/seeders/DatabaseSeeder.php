<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create a test user safely (generate unique NIK if necessary)
        $existing = \App\Models\User::where('email', 'test@example.com')->first();
        if (! $existing) {
            // generate unique 16-digit NIK
            do {
                $nik = str_pad((string) random_int(1000000000000000, 9999999999999999), 16, '0', STR_PAD_LEFT);
            } while (\App\Models\User::where('nik', $nik)->exists());

            \App\Models\User::create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'nik' => $nik,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
            ]);
        }

        // Seed 10 dummy pemohon
        $this->call([
            PemohonSeeder::class,
        ]);
    }
}
