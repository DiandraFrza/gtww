<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MPerusahaanTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_perusahaan')->delete();
        
        \DB::table('m_perusahaan')->insert(array (
            0 => 
            array (
                'id' => 2,
                'logo' => '1617065011.png',
                'nama' => 'Ideplex',
                'alamat' => 'Sidoarjo',
                'telp' => '081334744293',
                'email' => 'ideplex@gmail.com',
                'website' => 'ideplex.com',
                'direktur' => 'Jaka Abdillah',
                'status' => '0',
                'created_at' => '2021-03-27 05:32:10',
                'updated_at' => '2021-03-30 00:43:41',
            ),
        ));
        
        
    }
}