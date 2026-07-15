<?php

namespace App\Http\Controllers;

use App\Models\M_Dokter;
use App\Models\M_Elektro;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AjaxRequestController extends Controller
{
    function datatable_dokter(Request $req){
        $data = M_Dokter::select('*');
        return DataTables::of($data)->addIndexColumn()->make(true);
    }

    function update_dokter_elektromedis(Request $req){
        $elektromedis = M_Elektro::where('id', $req->id)->first();
        if (is_null($elektromedis)) {
            return response()->json([
                'status' => false,
                'message' => 'Master pemeriksaan tidak valid'
            ]);
        }

        try {
            M_Elektro::where('id', $req->id)->update([
                'dokter' => $req->dokter
            ]);
            return response()->json([
                'status' => true,
                'message' => 'Dokter berhasil ditentukan',
                'data' => M_Elektro::with('data_dokter')->where('id', $req->id)->first()
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => false,
                'message' => $th->getMessage()
            ]);
        }
    }
}
