<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Banner;
use PDF;
use App\Models\Pendaftaran;

class DashboardController extends Controller
{
    //ecommerce
    public function dashboardpage()
    {
        $data['banner'] = Banner::first();
        return view('pages.dashboard', $data);
    }

    function sendfile(Request $req)
    {
        if ($req->hasFile('file')) {
            // get Illuminate\Http\UploadedFile instance
            $image = $req->file('file');
            $data['data'] = Pendaftaran::with(['pcr', 'pcr.hplab', 'perujuk'])->where('id', $req->id)->get();
            $pdf = PDF::loadView('pages.printpcr', $data);
            $hasil = $pdf->output();
            $result = Http::attach('attachment', $hasil, $data['data'][0]->noreg . '.pdf')
                ->post('http://localhost/upload.php ', $req->all());

            // post request with attachment
            // $result = Http::attach('attachment', file_get_contents($image), 'image.pdf')
            //     ->post('http://localhost/upload.php ', $req->all());

            echo $result;
        }
    }
}
