<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class M_VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 500000; $i++) {
            DB::table('m_vendor')->insert([
                'kode' => 'VND.' . $i,
                'nama_vendor' => $faker->unique()->company,
                'npwp' => $faker->randomNumber(4),
                'alamat' => $faker->address,
                'no_telp' => $faker->phoneNumber,
                'email' => $faker->email,
                'website' => $faker->url,
                'nomor_kontrak' => 'KTK' . $faker->randomDigit(4) . "." . $faker->randomNumber(2),
                'jenis_kontrak' => $faker->randomDigit(1) % 2 == 1 ? "Kerja Sama Operasional (KSO)" : "Kerja Sama Lepas",
                'nama_pic' => $faker->name,
                'telp_pic' => $faker->phoneNumber,
                'email_pic' => $faker->email,
                'status' => $faker->randomDigit(1) % 2,
                'tanggal_update' => date("Y-m-d H:i:s"),
                'user_update' => "Generator",
            ]);
        }
    }
}
