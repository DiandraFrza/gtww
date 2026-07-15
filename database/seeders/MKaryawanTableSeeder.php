<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MKaryawanTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('m_karyawan')->delete();
        
        \DB::table('m_karyawan')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nip' => '155150407111052',
                'nik' => '155150407111052',
                'nama' => 'Mohammad Alfan Iqbal Aknaf',
                'alamat' => 'Jurangpelen 02/16 Bulusari Gempol Pasuruan',
                'telp' => '081334744293',
                'email' => 'mohalfan8@gmail.com',
                'jabatan' => 'Staff IT',
                'status' => '0',
                'tanggal_update' => '2021-03-30 03:01:18',
                'user_update' => 'Admin',
                'created_at' => '2021-03-27 06:37:32',
                'updated_at' => '2021-03-30 03:01:18',
            ),
        ));
        
        
    }
}