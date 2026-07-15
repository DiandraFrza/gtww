<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(MLabTableSeeder::class);
        $this->call(MRadioTableSeeder::class);
        $this->call(MElektroTableSeeder::class);
        $this->call(MFisikTableSeeder::class);
        $this->call(MJenisTableSeeder::class);
        $this->call(MPerujukTableSeeder::class);
        $this->call(MBankTableSeeder::class);
        $this->call(MPerusahaanTableSeeder::class);
        $this->call(MKaryawanTableSeeder::class);
        $this->call(MBarangTableSeeder::class);
    }
}
