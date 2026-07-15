<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MFisikTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_fisik')->delete();
        
        \DB::table('m_fisik')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'Fisik Tes',
                'tarif' => '600000',
                'status' => '0',
                'tanggal_update' => '2021-03-30 02:19:34',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 04:26:08',
                'updated_at' => '2021-03-30 02:19:34',
            ),
        ));
        
        
    }
}