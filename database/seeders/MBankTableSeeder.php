<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MBankTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_bank')->delete();
        
        \DB::table('m_bank')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nama' => 'Tes Bank',
                'status' => '0',
                'tanggal_update' => '2021-03-26 13:21:07',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 07:24:42',
                'updated_at' => '2021-03-26 13:21:07',
            ),
        ));
        
        
    }
}