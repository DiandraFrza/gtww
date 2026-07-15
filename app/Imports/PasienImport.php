<?php

namespace App\Imports;

use App\Models\Pasien;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use DB;

class PasienImport implements ToModel, WithStartRow
{
    private $mcu;

    function __construct($param)
    {
        $this->mcu = $param;
    }

    public function startRow(): int
    {
        return 2;
    }

    public function transformDate($value, $format = 'Y-m-d')
    {
        try {
            return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
        } catch (\ErrorException $e) {
            return \Carbon\Carbon::createFromFormat($format, $value);
        }
    }

    public function model(array $row)
    {
        
        return new Pasien([
            'id_mcu' => $this->mcu,
            'paket' => $row[9] ? $row[9] : '',
            'bagian' => $row[5] ? $row[5] : '',
            'nrm' => $row[1] ? $row[1] : '',
            'ktp' => '',
            'nip' => $row[2] ? $row[2] : '',
            'perusahaan' => $row[4] ? $row[4] : '',
            'sebutan' => '',
            'nama' => $row[3] ? $row[3] : '',
            'jk' => $row[8] ? $row[8] : '',
            'tempat_lahir' => '',
            'tanggal_lahir' => $row[6] ? $this->transformDate($row[6]) :  date('Y-m-d', strtotime('1970-01-01')),
            'umur' => $row[7] ? $row[7] : '',
            'alamat' => '',
            'provinsi' => '',
            'kota' => '',
            'kecamatan' => '',
            'kelurahan' => '',
            'telp' => '',
            'hp' => '',
            'email' => '',
            'pekerjaan' => '',
            'pendidikan' => '',
            'agama' => '',
            'istri' => '',
            'suami' => '',
            'ayah' => '',
            'ibu' => '', 
            'kesimpulan_fitnes' => '', 
            'saran_fitnes' => ''
        ]);
    }
}
