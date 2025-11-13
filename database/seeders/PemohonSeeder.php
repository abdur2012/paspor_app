<?php

namespace Database\Seeders;

use App\Models\Pemohon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PemohonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        for ($i = 1; $i <= 10; $i++) {
            $nomor = 'PMH-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            Pemohon::updateOrCreate(
                ['nomor_pemohonan' => $nomor],
                [
                    'nik' => $faker->unique()->numerify('###############'),
                    'nama_lengkap' => $faker->name(),
                    'tempat_lahir' => $faker->city(),
                    'tanggal_lahir' => $faker->date('Y-m-d', '-18 years'),
                    'jenis_kelamin' => $faker->randomElement(['L','P']),
                    'provinsi' => $faker->randomElement(['DKI Jakarta','Jawa Barat','Jawa Tengah','Jawa Timur','Banten','Bali','Sumatera Utara']),
                    'kota_kabupaten' => $faker->city(),
                    'kecamatan' => $faker->word(),
                    'nomor_telepon' => $faker->phoneNumber(),
                    'alamat' => $faker->address(),
                    'agama' => $faker->randomElement(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu']),
                    'status_perkawinan' => $faker->randomElement(['Belum Kawin','Kawin','Cerai Hidup','Cerai Mati']),
                    'pekerjaan' => $faker->jobTitle(),
                    'nama_ibu_kandung' => $faker->name('female'),
                ]
            );
        }
    }
}
