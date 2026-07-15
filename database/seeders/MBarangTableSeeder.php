<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MBarangTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_barang')->delete();
        
        \DB::table('m_barang')->insert(array (
            0 => 
            array (
                'id' => 1,
                'kode' => 'KOD001',
                'nama' => 'Tes Barang Edit',
                'status' => '1',
                'tanggal_update' => '2021-03-26 04:15:19',
                'user_update' => 'Admin',
                'created_at' => '2021-03-27 08:30:56',
                'updated_at' => '2021-03-27 08:35:13',
            ),
            1 => 
            array (
                'id' => 2,
                'kode' => 'KOD002',
                'nama' => 'Tes Entry Barang',
                'status' => '1',
                'tanggal_update' => '2021-03-26 04:15:19',
                'user_update' => 'Admin',
                'created_at' => '2021-03-27 08:35:06',
                'updated_at' => '2021-03-30 02:58:27',
            ),
        ));
        
        
    }
}