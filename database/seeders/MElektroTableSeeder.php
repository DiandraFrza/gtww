<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MElektroTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_elektro')->delete();
        
        \DB::table('m_elektro')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'Layanan Elektro',
                'tarif' => '300000',
                'status' => '0',
                'tanggal_update' => '2021-03-30 02:18:54',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 04:15:11',
                'updated_at' => '2021-03-30 02:18:54',
            ),
        ));
        
        
    }
}