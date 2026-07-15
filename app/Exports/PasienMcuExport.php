<?php

namespace App\Exports;

use App\Exports\DatabaseExport;
use App\Exports\HematologiExport;
use App\Exports\UrineExport;
use App\Exports\KimiaExport;
use App\Exports\FaecesExport;
use App\Exports\EkgExport;
use App\Exports\AudiometriExport;
use App\Exports\RontgenExport;
use App\Exports\NarkobaExport;
use App\Exports\KesimpulanSaranExport;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PasienMcuExport implements WithMultipleSheets
{
    private $aidi;

    function __construct($aidi)
    {
        $this->aidi = $aidi;
    }

    public function sheets(): array 
    {   
        // dd($data);
        // exit();
        return [
            new DatabaseExport($this->aidi),
            new AnamnesaExport($this->aidi),
            new FisikDokterExport($this->aidi),
            new HematologiExport($this->aidi),
            new KimiaExport($this->aidi),
            new UrineExport($this->aidi),
            new FaecesExport($this->aidi),
            new NarkobaExport($this->aidi),
            new EkgExport($this->aidi),
            new AudiometriExport($this->aidi),
            new RontgenExport($this->aidi),
            new KesimpulanSaranExport($this->aidi)
        ];
    }
}
