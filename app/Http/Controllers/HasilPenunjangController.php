<?php

namespace App\Http\Controllers;

use App\Models\Dokter_pj;
use App\Models\Hasil_Mfisik;
use App\Models\M_Lab;
use App\Models\M_Radio;
use App\Models\M_Elektro;
use App\Models\M_Fisik;
use App\Models\Hp_Elektro;
use App\Models\Hp_Lab;
use App\Models\Hp_Radio;
use App\Models\Hp_Fisik;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use App\Models\Keterangan;
use App\Models\M_Dokter;
use App\Models\M_Perusahaan;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Http;
use PDF;
use DB;
use QrCode;

class HasilPenunjangController extends Controller
{
    function hasillab(Request $req)
    {
        $data['tanggal'] = $req->tanggal;
        return view('pages.hasillab', $data);
    }

    function hasilradio(Request $req)
    {
        $data['tanggal'] = $req->tanggal;
        return view('pages.hasilradio', $data);
    }

    function hasilelektro(Request $req)
    {
        $data['tanggal'] = $req->tanggal;
        return view('pages.hasilelektro', $data);
    }

    function hasilfisik(Request $req)
    {
        $data['tanggal'] = $req->tanggal;
        return view('pages.hasilfisik', $data);
    }

    function datahplab(Request $req)
    {
        $data = Pendaftaran::with('hasillab')->has('hasillab')->where('tanggal', date('Y-m-d', strtotime($req->tanggal)));
        return DataTables::of($data)->make(true);
        // return response()->json($data);
    }

    function datahpradio(Request $req)
    {
        $data = Pendaftaran::with('hasilradio')->has('hasilradio')->where('tanggal', date('Y-m-d', strtotime($req->tanggal)));
        return DataTables::of($data)->make(true);
    }

    function datahpelektro(Request $req)
    {
        $data = Pendaftaran::with('hasilelektro')->has('hasilelektro')->where('tanggal', date('Y-m-d', strtotime($req->tanggal)));
        return DataTables::of($data)->make(true);
    }

    function datahpfisik(Request $req)
    {
        $data = Pendaftaran::with('hasilfisik')->has('hasilfisik')->where('tanggal', date('Y-m-d', strtotime($req->tanggal)));
        return DataTables::of($data)->make(true);
    }

    function formplab($id)
    {
        $data['id'] = $id;
        $data['keterangan'] = Keterangan::where('id_pendaftaran', $id)->get();
        $data['pendaftaran'] = Pendaftaran::with([
            'kesimpulanSaranHematologi',
            'kesimpulanSaranKimia',
            'kesimpulanSaranNarkoba',
            'kesimpulanSaranUrine'
        ])->where('id', $id)->first();
        $data['pemeriksaan'] = Pemeriksaan::with('hasillab')->where('id_pendaftaran', $id)->where('jenis', 'Laboratorium')->get()->pluck('hasillab');
        return view('pages.formplab', $data);
    }

    function formpradio($id)
    {
        $data['id'] = $id;
        $data['pendaftaran'] = Pendaftaran::with('kesimpulanSaranRontgen')->where('id', $id)->first();
        $data['pemeriksaan'] = Pemeriksaan::with('hasilradio')->where('id_pendaftaran', $id)->where('jenis', 'Radiologi')->get()->pluck('hasilradio');
        return view('pages.formpradio', $data);
    }

    function formpelektro($id)
    {
        $data['id'] = $id;
        $data['pendaftaran'] = Pendaftaran::where('id', $id)->first();
        $data['pemeriksaan'] = Pemeriksaan::with('hasilelektro')->where('id_pendaftaran', $id)->where('jenis', 'Radiologi')->get()->pluck('hasilelektro');
        return view('pages.formpelektro', $data);
    }

    function formpfisik($id)
    {
        $data['id'] = $id;
        $data['keterangan'] = Keterangan::where('id_pendaftaran', $id)->get();
        $data['pendaftaran'] = Pendaftaran::with('kesimpulanSaranFisikDokter')->where('id', $id)->first();
        $data['pemeriksaan'] = Pemeriksaan::with('hasilfisik')->where('id_pendaftaran', $id)->where('jenis', 'Fisik')->get()->pluck('hasillab');
        return view('pages.formpfisik', $data);
    }

    function datapenunjanglab($id)
    {
        $data['master'] = Pemeriksaan::join('m_lab', 'm_lab.id', 'pemeriksaan.id_layanan')
            ->join('hasil_mlab', 'id_lab', 'm_lab.id')
            ->select(
                'pemeriksaan.*',
                'hasil_mlab.id as idhasil',
                'hasil_mlab.jenis as jenishasil',
                'hasil_mlab.kd',
                'hasil_mlab.ld',
                'hasil_mlab.lmax',
                'hasil_mlab.lmin',
                'hasil_mlab.max',
                'hasil_mlab.min',
                'hasil_mlab.nama_grup',
                'hasil_mlab.nama_hasil',
                'hasil_mlab.nilai_rujukan',
                'hasil_mlab.normal',
                'hasil_mlab.np',
                'hasil_mlab.pmax',
                'hasil_mlab.pmin',
                'hasil_mlab.rnr',
                'hasil_mlab.sd',
                'hasil_mlab.metode',
                'hasil_mlab.nomor_urut'
            )
            ->where('id_pendaftaran', $id)->where('pemeriksaan.jenis', 'Laboratorium')->orderBy('hasil_mlab.nama_grup')->orderBy('hasil_mlab.nomor_urut')->get();
        $hasil = [];
        foreach ($data['master'] as $d) {
            array_push($hasil, Hp_Lab::where('id_pemeriksaan', $d->id)->where('id_hasil', $d->idhasil)->first());
        }
        $data['hasil'] = $hasil;
        echo json_encode($data);
    }

    function datapenunjangradio($id)
    {
        $hasil = [];
        $data['pemeriksaan'] = Pemeriksaan::join('m_radio', 'm_radio.id', 'pemeriksaan.id_layanan')->with('hasilradio')
            ->select('pemeriksaan.*', 'm_radio.keterangan', 'm_radio.id as idmaster')->where('id_pendaftaran', $id)->where('jenis', 'Radiologi')->get();
        foreach ($data['pemeriksaan'] as $p) {
            foreach ($p->hasilradio as $h) {
                $query = Hp_radio::where('id_pemeriksaan', $p->id)->where('id_hasil', $h->id)->first();
                if ($query != null) {
                    array_push($hasil, $query);
                }
            }
        }
        $data['hasil'] = $hasil;
        echo json_encode($data);
    }

    function datapenunjangelektro($id)
    {
        $hasil = [];
        $data['pemeriksaan'] = Pemeriksaan::join('m_elektro', 'm_elektro.id', 'pemeriksaan.id_layanan')->with('hasilelektro')
            ->select('pemeriksaan.*', 'm_elektro.keterangan', 'm_elektro.id as idmaster')->where('id_pendaftaran', $id)->where('jenis', 'Elektromedis')->get();
        foreach ($data['pemeriksaan'] as $p) {
            foreach ($p->hasilelektro as $h) {
                $query = DB::table('hp_elektro')->where('id_pemeriksaan', $p->id)->where('id_hasil', $h->id)->first();
                if ($query != null) {
                    array_push($hasil, $query);
                }
            }
        }
        $data['hasil'] = $hasil;
        echo json_encode($data);
    }

    function datapenunjangfisik($id)
    {
        $grup = [];
        $newgrup = [];
        $pemeriksaan = Hasil_Mfisik::join('pemeriksaan', 'pemeriksaan.id_layanan', 'hasil_mfisik.id_fisik')
            ->select('pemeriksaan.id as idpemeriksaan', 'hasil_mfisik.*')->where('pemeriksaan.id_pendaftaran', $id)->where('pemeriksaan.jenis', 'Fisik')->get();
        // $idpemeriksaan = Hasil_Mfisik::join('pemeriksaan', 'pemeriksaan.id_layanan', 'hasil_mfisik.id_fisik')
        //     ->select('id_fisik')->where('pemeriksaan.id_pendaftaran', $id)->where('pemeriksaan.jenis', 'Fisik')->groupBy('id_fisik')->get();
        $idp = 0;
        foreach ($pemeriksaan as $p) {
            if ($idp != $p->id_fisik) {
                $grub = Hasil_Mfisik::where('id_fisik', $p->id_fisik)
                    ->select('nama_grup')->groupBy('nama_grup')->get();
                if (sizeof($grub) > 0) {
                    array_push($grup, $grub);
                }
            }
            $idp = $p->id_fisik;
        }
        foreach ($grup as $g) {
            foreach ($g as $key) {
                $newgrup[] = $key;
            }
        }
        $hasil = [];
        foreach ($pemeriksaan as $d) {
            array_push($hasil, Hp_Fisik::where('id_pemeriksaan', $d->idpemeriksaan)->where('id_hasil', $d->id)->first());
        }
        $data['hasilfisik'] = $hasil;
        $data['pemeriksaan'] = $pemeriksaan;
        $data['grup'] = $newgrup;
        echo json_encode($data);
    }

    function savehplab(Request $req)
    {
        // dd(json_decode($req->ket));
        // exit();
        try {
            $hasil = json_decode($req->hasil);
            $ket = json_decode($req->ket);
            $n = '';
            for ($i = 0; $i < sizeof($hasil); $i++) {
                Hp_lab::updateOrCreate([
                    'id_pemeriksaan' => $hasil[$i]->id_pemeriksaan,
                    'id_hasil' => $hasil[$i]->id_hasil
                ], [
                    'grup_hasil' => $hasil[$i]->grup_hasil,
                    'nama_hasil' => $hasil[$i]->nama_hasil,
                    'nilai_rujukan' => $hasil[$i]->nilai_rujukan,
                    'nilai_hasil' => $hasil[$i]->nilai_hasil,
                    'metode' => $hasil[$i]->metode
                ]);
                $nama = strtolower($hasil[$i]->nama_hasil);

                if (strpos($nama, 'pcr') !== false) {
                    $n = 'pcr';
                } else if (strpos($nama, 'antigen') !== false) {
                    $n = 'antigen';
                }
            }
            $data['pj'] = Dokter_pj::first();
            if ($n == 'pcr') {
                $data['data'] = Pendaftaran::with(['pcr', 'pcr.hplab', 'perujuk'])->where('id', $req->noreg)->get();
                $data['qrcode'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['data'][0]->noreg . '.pdf'));
                $data['qrcodettd'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['pj']->ttd));
                $data['kota'] = M_Perusahaan::select('kota', 'kode_cabang')->where('status', 1)->first();
                $pdf = PDF::loadView('pages.filepcr', $data)->setOptions(['defaultFont' => 'sans-serif']);

                try {
                    $result = Http::attach('attachment', $pdf->output(), $data['data'][0]->noreg . '.pdf')
                        ->post('http://cayalab.co.id/upload.php', $req->all());
                } catch (\Throwable $th) {
                    dd($th->getMessage());
                }
            } else if ($n == 'antigen') {
                $data['data'] = Pendaftaran::with(['antigen', 'antigen.hplab', 'perujuk'])->where('id', $req->noreg)->get();
                $data['qrcode'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/simlabdoc/' . $data['data'][0]->noreg . '.pdf'));
                $data['qrcodettd'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['pj']->ttd));
                $data['kota'] = M_Perusahaan::select('kota', 'kode_cabang')->where('status', 1)->first();
                $pdf = PDF::loadView('pages.fileantigen', $data);
                try {
                    $result = Http::attach('attachment', $pdf->output(), $data['data'][0]->noreg . '.pdf')
                        ->post('http://cayalab.co.id/upload.php', $req->all());
                } catch (\Throwable $th) {
                    dd($th->getMessage());
                }
            }

            for ($j = 0; $j < sizeof($ket); $j++) {
                Keterangan::updateOrCreate([
                    'id_pendaftaran' => $ket[$j]->id,
                    'nama_grup' => $ket[$j]->grup,
                ], [
                    'keterangan' => $ket[$j]->keterangan
                ]);
            }

            Alert::success('Berhasil', 'Data hasil penunjang lab berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/hasil/lab?tanggal=' . $req->tanggal);
    }

    function savehpradio(Request $req)
    {
        try {
            $hasil = json_decode($req->hasil);
            $ket = json_decode($req->ket);
            for ($i = 0; $i < sizeof($hasil); $i++) {
                Hp_Radio::updateOrCreate([
                    'id_pemeriksaan' => $hasil[$i]->id_pemeriksaan,
                    'id_hasil' => $hasil[$i]->id_hasil,
                ], [
                    'nama_hasil' => $hasil[$i]->nama_hasil,
                    'nilai_hasil' => $hasil[$i]->nilai_hasil,
                ]);
            }
            for ($j = 0; $j < sizeof($ket); $j++) {
                M_Radio::where('id', $ket[$j]->id)->update([
                    'keterangan' => $ket[$j]->keterangan
                ]);
            }
            Alert::success('Berhasil', 'Data hasil penunjang radiologi berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/hasil/radio?tanggal=' . $req->tanggal);
    }

    function savehpelektro(Request $req)
    {
        try {
            $hasil = json_decode($req->hasil);
            $ket = json_decode($req->ket);
            for ($i = 0; $i < sizeof($hasil); $i++) {
                DB::table('hp_elektro')->updateOrInsert([
                    'id_pemeriksaan' => $hasil[$i]->id_pemeriksaan,
                    'id_hasil' => $hasil[$i]->id_hasil,
                ], [
                    'nama_hasil' => $hasil[$i]->nama_hasil,
                    'nilai_hasil' => $hasil[$i]->nilai_hasil,
                ]);
            }
            for ($j = 0; $j < sizeof($ket); $j++) {
                M_Elektro::where('id', $ket[$j]->id)->update([
                    'keterangan' => $ket[$j]->keterangan
                ]);
            }
            Alert::success('Berhasil', 'Data hasil penunjang elektromedis berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/hasil/elektro?tanggal=' . $req->tanggal);
    }

    function savehpfisik(Request $req)
    {
        try {
            $hasil = json_decode($req->hasil);
            $ket = json_decode($req->ket);
            for ($i = 0; $i < sizeof($hasil); $i++) {
                Hp_Fisik::updateOrCreate([
                    'id_pemeriksaan' => $hasil[$i]->id_pemeriksaan,
                    'id_hasil' => $hasil[$i]->id_hasil,
                ], [
                    'grup_hasil' => $hasil[$i]->grup_hasil,
                    'nama_hasil' => $hasil[$i]->nama_hasil,
                    'nilai_hasil' => $hasil[$i]->nilai_hasil,
                ]);
            }

            for ($j = 0; $j < sizeof($ket); $j++) {
                Keterangan::updateOrCreate([
                    'id_pendaftaran' => $ket[$j]->id,
                    'nama_grup' => $ket[$j]->grup,
                ], [
                    'keterangan' => $ket[$j]->keterangan
                ]);
            }
            Alert::success('Berhasil', 'Data hasil penunjang fisik berhasil disimpan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/hasil/fisik?tanggal=' . $req->tanggal);
    }

    function cetakNarkoba($id)
    {
        $hasil = [];
        $grup = [];
        $ket = [];
        $pendaftaran = Pendaftaran::with('hasil_narkoba')->where('id', $id)->get();
        foreach ($pendaftaran[0]->hasil_narkoba as $pemeriksaan) {
            $query = Pemeriksaan::join('hp_lab', 'pemeriksaan.id', 'hp_lab.id_pemeriksaan')
                ->join('hasil_mlab', 'hp_lab.id_hasil', 'hasil_mlab.id')
                ->where('id_pemeriksaan', $pemeriksaan->id)
                ->select('hasil_mlab.jenis', 'hasil_mlab.kd', 'hasil_mlab.ld', 'hasil_mlab.sd', 'min', 'hasil_mlab.max', 'hasil_mlab.rnr', 'hasil_mlab.np', 'hasil_mlab.lmin', 'hasil_mlab.lmax', 'hasil_mlab.pmin', 'hasil_mlab.pmax', 'hasil_mlab.normal', 'hp_lab.*', 'pemeriksaan.layanan as pemeriksaan')->get();
            $gr = Hp_Lab::where('id_pemeriksaan', $pemeriksaan->id)->select('grup_hasil')->get();
            if (sizeof($gr) > 0) {
                array_push($grup, $gr[0]);
            }
            if (sizeof($query) > 0) {
                foreach ($query as $que) {
                    array_push($hasil, $que);
                }
            }
        }
        $grup = array_unique($grup);

        foreach ($grup as $gru) {
            $query = Keterangan::where('id_pendaftaran', $id)->where('nama_grup', $gru->grup_hasil)->select('nama_grup', 'keterangan')->first();
            if ($query != null) {
                $query = $query->toArray();
                array_push($ket, $query);
            }
        }

        $data['hasil'] = $hasil;
        $data['grup'] = $grup;
        $data['keterangan'] = $ket;
        $data['data'] = Pendaftaran::with('perujuk')->where('id', $id)->get();
        // dd($pendaftaran);
        // exit();
        return view('pages.printhasillab', $data);
    }

    function cetakhplab($id)
    {
        $hasil = [];
        $grup = [];
        $ket = [];
        // $data['data'] = Pendaftaran::with(['hasillab', 'hasillab.hplab', 'perujuk'])->where('id', $id)->get();
        $pendaftaran = Pendaftaran::with('pemeriksaan')->where('id', $id)->get();
        foreach ($pendaftaran[0]->pemeriksaan as $pemeriksaan) {
            if (strtolower($pemeriksaan->jenis) == 'laboratorium') {
                $query = Pemeriksaan::join('hp_lab', 'pemeriksaan.id', 'hp_lab.id_pemeriksaan')
                    ->join('hasil_mlab', 'hp_lab.id_hasil', 'hasil_mlab.id')
                    ->where('id_pemeriksaan', $pemeriksaan->id)
                    ->select('hasil_mlab.jenis', 'hasil_mlab.kd', 'hasil_mlab.ld', 'hasil_mlab.sd', 'min', 'hasil_mlab.max', 'hasil_mlab.rnr', 'hasil_mlab.np', 'hasil_mlab.lmin', 'hasil_mlab.lmax', 'hasil_mlab.pmin', 'hasil_mlab.pmax', 'hasil_mlab.normal', 'hp_lab.*', 'pemeriksaan.layanan as pemeriksaan')->get();
                $gr = Hp_Lab::where('id_pemeriksaan', $pemeriksaan->id)->select('grup_hasil')->get();
                if (sizeof($gr) > 0) {
                    foreach ($gr as $g) {
                        array_push($grup, $g);
                    }
                }
                if (sizeof($query) > 0) {
                    foreach ($query as $que) {
                        array_push($hasil, $que);
                    }
                }
            }
        }
        $grup = array_unique($grup);
        foreach ($grup as $gru) {
            $query = Keterangan::where('id_pendaftaran', $id)->where('nama_grup', $gru->grup_hasil)->select('nama_grup', 'keterangan')->first();
            if ($query != null) {
                $query = $query->toArray();
                array_push($ket, $query);
            }
        }

        $data['hasil'] = $hasil;
        $data['grup'] = $grup;
        $data['keterangan'] = $ket;
        $data['data'] = Pendaftaran::with('perujuk')->where('id', $id)->get();
        $data['dokter_pj'] = Dokter_pj::first();
        $data['dokter'] = M_Dokter::where('jenis_dokter', 'like', '%laboratorium%')->first();
        $data['perusahaan'] = M_Perusahaan::first();
        // dd($data['hasil']);
        // exit();
        return view('pages.printhasillab', $data);
    }

    function cetakantigen($id)
    {
        $data['data'] = Pendaftaran::with(['antigen', 'antigen.hplab', 'perujuk'])->where('id', $id)->get();
        $data['pj'] = Dokter_pj::select('id', 'nama', 'jabatan', 'sip', 'ttd')->first();
        $data['perusahaan'] = M_Perusahaan::where('status', '1')->first();
        $data['qrcode'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['data'][0]->noreg . '.pdf'));
        $data['qrcodettd'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['pj']->ttd));
        $data['kota'] = M_Perusahaan::select('kota', 'kode_cabang')->where('status', 1)->first();

        if (sizeof($data['data'][0]->antigen[0]->hplab) < 1) {
            Alert::error('Gagal', 'Hasil antigen belum dimasukkan');
            return redirect()->back();
        }
        // dd($data['data']);
        // exit();
        return view('pages.printantigen', $data);
    }

    function cetakpcr($id)
    {
        $data['data'] = Pendaftaran::with(['pcr', 'pcr.hplab', 'perujuk'])->where('id', $id)->get();
        $data['pj'] = Dokter_pj::select('id', 'nama', 'jabatan', 'sip', 'ttd')->first();
        $data['perusahaan'] = M_Perusahaan::where('status', '1')->first();
        $data['qrcode'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['data'][0]->noreg . '.pdf'));
        $data['qrcodettd'] = base64_encode(QrCode::format('svg')->size(100)->errorCorrection('H')->generate('https://cayalab.co.id/ttdpj/' . $data['pj']->ttd));
        $data['kota'] = M_Perusahaan::select('kota', 'kode_cabang')->where('status', 1)->first();

        if (sizeof($data['data'][0]->pcr[0]->hplab) < 1) {
            Alert::error('Gagal', 'Hasil pcr belum dimasukkan');
            return redirect()->back();
        }
        // dd($data['data']);
        // exit();
        return view('pages.printpcr', $data);
    }

    function cetakhpradio($id)
    {
        $data['data'] = Pendaftaran::with(['hasilradio', 'hasilradio.hpradio', 'perujuk'])->where('id', $id)->get();
        $data['dokter'] = M_Dokter::where('jenis_dokter', 'like', '%radiologi%')->first();
        $data['perusahaan'] = M_Perusahaan::first();
        return view('pages.printhasilradio', $data);
    }

    function cetakhpelektro($id)
    {
        $data['data'] = Pendaftaran::with(['hasilelektro', 'hasilelektro.hpelektro', 'perujuk'])->where('id', $id)->get();
        // $data['dokter'] = M_Dokter::where('jenis_dokter', 'like', '%elektromedis%')->first();
        $data['perusahaan'] = M_Perusahaan::first();
        return view('pages.printhasilelektro', $data);
    }

    function cetakhpfisik($id)
    {
        $hasil = [];
        $grup = [];
        $ket = [];
        $pemeriksaan = Pemeriksaan::where('jenis', 'Fisik')->where('id_pendaftaran', $id)->get();

        foreach ($pemeriksaan as $p) {
            $query = Pemeriksaan::join('hasil_mfisik', 'hasil_mfisik.id_fisik', 'pemeriksaan.id_layanan')
                ->join('hp_fisik', 'hasil_mfisik.id', 'hp_fisik.id_hasil')->select('hp_fisik.*')->where('pemeriksaan.id', $p->id)->where('hp_fisik.id_pemeriksaan', $p->id)->get();
            $gr = Hp_Fisik::where('id_pemeriksaan', $p->id)->select('grup_hasil')->groupBy('grup_hasil')->get()->toArray();
            if (sizeof($gr) > 0) {
                foreach ($gr as $grub) {
                    array_push($grup, $grub);
                }
            }
            if (sizeof($query) > 0) {
                foreach ($query as $que) {
                    array_push($hasil, $que);
                }
            }
        }
        foreach ($grup as $gru) {
            $query = Keterangan::where('id_pendaftaran', $id)->where('nama_grup', $gru['grup_hasil'])->select('nama_grup', 'keterangan')->first();
            if ($query != null) {
                $query = $query->toArray();
                array_push($ket, $query);
            }
        }

        $data['hasil'] = $hasil;
        $data['grup'] = $grup;
        $data['keterangan'] = $ket;
        $data['data'] = Pendaftaran::with('perujuk')->where('id', $id)->get();
        $data['dokter'] = M_Dokter::where('jenis_dokter', 'like', '%fisik%')->first();
        $data['perusahaan'] = M_Perusahaan::first();
        // dd($data);
        // exit();
        return view('pages.printhasilfisik', $data);
    }
}
