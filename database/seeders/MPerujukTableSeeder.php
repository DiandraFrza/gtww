<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MPerujukTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_perujuk')->delete();
        
        \DB::table('m_perujuk')->insert(array (
            0 => 
            array (
                'id' => 1,
                'id_jenis' => 1,
                'nama' => 'Tes',
                'pic' => 'Mohammad Alfan Iqbal Aknaf',
                'telp' => '08819072350',
                'email' => 'mohalfan8@gmail.com',
                'alamat' => 'Jurangpelen 02/16 Bulusari Gempol Pasuruan',
                'keterangan' => 'Tes Keterangan',
                'marketing' => 'Alfan',
                'persen_umum' => 50,
                'persen_khusus' => 30,
                'persen_marketing' => 20,
                'status' => '0',
                'tanggal_update' => '2021-03-30 02:29:17',
                'user_update' => 'Admin',
                'created_at' => '2021-03-26 06:53:04',
                'updated_at' => '2021-03-30 02:29:17',
            ),
        ));
        
        
    }
}