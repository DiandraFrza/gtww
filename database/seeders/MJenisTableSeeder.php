<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MJenisTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_jenis')->delete();
        
        \DB::table('m_jenis')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'DUMMY ZZZ',
                'status' => '1',
                'tanggal_update' => '2021-03-30 02:24:36',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 05:57:11',
                'updated_at' => '2021-03-30 02:24:36',
            ),
        ));
        
        
    }
}