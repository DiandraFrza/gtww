<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MLabTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_lab')->delete();
        
        \DB::table('m_lab')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'Pemeriksaan Alat Lab',
                'tarif' => '1000000',
                'status' => '1',
                'tanggal_update' => '2021-03-26 12:05:18',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 03:12:27',
                'updated_at' => '2021-03-26 12:05:18',
            ),
            1 => 
            array (
                'id' => 2,
                'nama' => 'Pemeriksaan Alat',
                'tarif' => '400000',
                'status' => '0',
                'tanggal_update' => '2021-03-26 11:36:23',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 03:22:11',
                'updated_at' => '2021-03-29 08:09:12',
            ),
            2 => 
            array (
                'id' => 3,
                'nama' => 'Tes Thousand Separator',
                'tarif' => '5000000',
                'status' => '1',
                'tanggal_update' => '2021-03-30 10:09:30',
                'user_update' => 'Admin',
                'created_at' => '2021-03-30 10:09:30',
                'updated_at' => '2021-03-30 10:09:30',
            ),
        ));
        
        
    }
}