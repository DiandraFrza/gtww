<?php

namespace App\Http\Controllers;

use App\Models\H_tarif_paket;
use App\Models\D_tarif_paket;
use App\Models\M_Perujuk;
use App\Models\M_Bank;
use App\Models\M_Perusahaan;
use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Pendaftaran;
use App\Models\Pemeriksaan;
use App\Models\Pembayaran;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use DB;
use DNS1D;

class PendaftaranController extends Controller
{
    function datapasien()
    {
        return Datatables::of(Pasien::select('*'))->addIndexColumn()->make(true);
    }

    function admin_pendaftaran()
    {
        $data['tanggal'] = $_GET['tanggal'];
        return view('pages.admin_pendaftaran', $data);
    }

    function pasienbyid($id)
    {
        Pasien::findOrFail($id);

        $data = Pasien::where('id', $id)->select('nrm', 'nama', 'jk', 'tanggal_lahir', 'umur', 'telp', 'alamat')->first();

        echo json_encode($data);
    }

    function listpasien()
    {
        return view('pages.listpasien');
    }

    function formpendaftaran()
    {
        $data['bank'] = M_Bank::where('status', '1')->select('id', 'nama')->get();
        $data['perujuk'] = M_Perujuk::where('status', '1')->get();
        return view('pages.formpendaftaran', $data);
    }

    function formeditpendaftaran($id)
    {
        $data['pendaftaran'] = Pendaftaran::with(['pemeriksaan', 'pembayaran'])->where('id', $id)->first();
        $data['perujuk'] = M_Perujuk::where('status', 1)->get();
        $data['bank'] = M_Bank::where('status', 1)->get();
        return view('pages.formeditpendaftaran', $data);
    }

    function posteditpendaftaran(Request $req)
    {
        try {
            $pemeriksaan = json_decode($req->pemeriksaan);
            $pembayaran = json_decode($req->pembayaran);

            if ($req->jk == "Laki-Laki") {
                $jk = 'L';
            } else if ($req->jk == "Perempuan") {
                $jk = 'P';
            } else {
                $jk = '';
            }

            Pendaftaran::where('id', $req->id_pendaftaran)->update([
                'tanggal' => date('Y-m-d', strtotime($req->tanggal)),
                'norm' => $req->norm,
                'pasien' => $req->nama,
                'jk' => $jk,
                'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'usia' => $req->usia ? $req->usia : "",
                'telp' => $req->telp ? $req->telp : "",
                'alamat' => $req->alamat ? $req->alamat : "",
                'id_perujuk' => $req->perujuk,
                'subtotal' => str_replace(',', '', $req->subtotal),
                'diskon' => str_replace(',', '', $req->diskon),
                'total' => str_replace(',', '', $req->total),
                'bayar' => str_replace(',', '', $req->bayar),
                'sisa' => str_replace(',', '', $req->sisa),
                'status' => $req->status,
                'user' => Auth::user()->nama,
                'waktu_pendaftaran' => date('Y-m-d H:i:s')
            ]);

            for ($i = 0; $i < sizeof($pemeriksaan); $i++) {
                if ($pemeriksaan[$i]->id == 0) {
                    Pemeriksaan::create([
                        'id_pendaftaran' => $pemeriksaan[$i]->id_pendaftaran,
                        'id_layanan' => $pemeriksaan[$i]->id_layanan,
                        'jenis' => $pemeriksaan[$i]->jenis,
                        'layanan' => $pemeriksaan[$i]->layanan,
                        'tarif' => $pemeriksaan[$i]->tarif,
                        'sub' => $pemeriksaan[$i]->sub
                    ]);
                } else {
                    Pemeriksaan::where('id', $pemeriksaan[$i]->id)->update([
                        'id_pendaftaran' => $pemeriksaan[$i]->id_pendaftaran,
                        'id_layanan' => $pemeriksaan[$i]->id_layanan,
                        'jenis' => $pemeriksaan[$i]->jenis,
                        'layanan' => $pemeriksaan[$i]->layanan,
                        'tarif' => $pemeriksaan[$i]->tarif,
                        'sub' => $pemeriksaan[$i]->sub
                    ]);
                }
            }

            for ($i = 0; $i < sizeof($pembayaran); $i++) {
                if ($pembayaran[$i]->id == 0) {
                    $id = Pembayaran::create([
                        'id_pendaftaran' => $pembayaran[$i]->id_pendaftaran,
                        'kwitansi' => 0,
                        'tanggal_bayar' => date('Y-m-d', strtotime($pembayaran[$i]->tanggal_bayar)),
                        'jenis_bayar' => $pembayaran[$i]->jenis_bayar,
                        'bank' => $pembayaran[$i]->bank,
                        'referensi' => $pembayaran[$i]->referensi,
                        'nilai' => $pembayaran[$i]->nilai
                    ])->id;
                    Pembayaran::where('id', $id)->update([
                        'kwitansi' => $id
                    ]);
                } else {
                    Pembayaran::where('id', $pembayaran[$i]->id)->update([
                        'id_pendaftaran' => $pembayaran[$i]->id_pendaftaran,
                        'tanggal_bayar' => date('Y-m-d', strtotime($pembayaran[$i]->tanggal_bayar)),
                        'jenis_bayar' => $pembayaran[$i]->jenis_bayar,
                        'bank' => $pembayaran[$i]->bank,
                        'referensi' => $pembayaran[$i]->referensi,
                        'nilai' => $pembayaran[$i]->nilai
                    ]);
                }
            }

            $all_bayar = Pembayaran::where('id_pendaftaran', $req->id_pendaftaran)->get();
            $tot = 0;

            foreach ($all_bayar as $ab) {
                $tot += $ab->nilai;
            }

            $pendaftaran = Pendaftaran::where('id', $req->id_pendaftaran)->first();

            Pendaftaran::where('id', $req->id_pendaftaran)->update([
                'bayar' => $tot,
                'sisa' => $pendaftaran->total - $tot,
                'status' => ($pendaftaran->total - $tot) <= 0 ? 'Lunas' : 'Belum Lunas',
            ]);

            return redirect('/pendaftaran?tanggal=' . date('d-m-Y', strtotime(now())))->with('sukses', 'Pendaftaran berhasil diubah');
        } catch (\Throwable $th) {
            return redirect()->back()->with('gagal', $th->getMessage());
        }
    }

    function datapaket($thn, $perujuk)
    {
        $data = H_tarif_paket::where('tahun', $thn)->where('id_perujuk', $perujuk)->select('id', 'event')->where('status', '1')->get();

        echo json_encode($data);
    }

    function paketbyid($id)
    {
        $data['head'] = H_tarif_paket::where('id', $id)->select('tarif_total', 'id_perujuk', 'diskon', 'tarif_akhir')->first();
        $data['detail'] = D_tarif_paket::where('id_head', $id)->select('id_layanan', 'jenis_layanan', 'nama_layanan', 'tarif')->get();
        echo json_encode($data);
    }

    function formubahpasien($id)
    {
        Pasien::findOrFail($id);

        $data['pasien'] = Pasien::where('id', $id)->get();

        return view('pages.editpasien', $data);
    }

    function formFoto(Request $req)
    {
        $data['pasien'] = Pasien::findOrFail($req->id);

        return view('pages.formfoto', $data);
    }

    function savefoto(Request $req)
    {
        $pasien = Pasien::findOrFail($req->id);
        try {
            if ($pasien->foto != null) {
                unlink('fotopasien/' . $pasien->id . '.jpg');
            }
            $binary_data = base64_decode($req->foto);
            $namafile = $pasien->id . '.jpg';
            $result = file_put_contents('fotopasien/' . $namafile, $binary_data);
            if ($result) {
                Pasien::where('id', $req->id)->update([
                    'foto' => $namafile
                ]);
            }
            Alert::success('Selamat', 'Foto pasien berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('form/ubah/pasien/' . $req->id);
    }

    function formpasien()
    {
        return view('pages.addpasien');
    }

    function addpasien()
    {
        if ($_POST['prov'] == "") {
            $prov = "";
        } else {
            $exprov = explode('-', $_POST['prov']);
            $prov = $exprov[1];
        }
        if ($_POST['kota'] == "") {
            $kota = "";
        } else {
            $exkota = explode('-', $_POST['kota']);
            $kota = $exkota[1];
        }
        if ($_POST['kec'] == "") {
            $kec = "";
        } else {
            $exkec = explode('-', $_POST['kec']);
            $kec = $exkec[1];
        }
        if ($_POST['kel'] == "") {
            $kel = "";
        } else {
            $exkel = explode('-', $_POST['kel']);
            $kel = $exkel[1];
        }
        try {
            // $prov = explode('-', $_POST['prov']);
            // $kota = explode('-', $_POST['kota']);
            // $kec = explode('-', $_POST['kec']);
            // $kel = explode('-', $_POST['kel']);
            $id = Pasien::create([
                'nrm' => '', 'ktp' => $_POST['ktp'] ? $_POST['ktp'] : "", 'sebutan' => $_POST['sebutan'] ? $_POST['sebutan'] : "", 'nama' => $_POST['nama'],
                'jk' => $_POST['jk'] ? $_POST['jk'] : "", 'tempat_lahir' => $_POST['tempat_lahir'] ? $_POST['tempat_lahir'] : "", 'tanggal_lahir' => date('Y-m-d', strtotime($_POST['tgllahir'])),
                'umur' => $_POST['usia'] ? $_POST['usia'] : "", 'alamat' => $_POST['alamat'] ? $_POST['alamat'] : "", 'provinsi' => $prov, 'kota' => $kota,
                'kecamatan' => $kec, 'kelurahan' => $kel, 'telp' => $_POST['telp'] ? $_POST['telp'] : "", 'hp' => $_POST['hp'] ? $_POST['hp'] : "",
                'email' => $_POST['email'] ? $_POST['email'] : "", 'pekerjaan' => $_POST['pekerjaan'] ? $_POST['pekerjaan'] : "", 'pendidikan' => $_POST['pendidikan'] ? $_POST['pendidikan'] : "",
                'agama' => $_POST['agama'] ? $_POST['agama'] : "", 'istri' => $_POST['istri'] ? $_POST['istri'] : "", 'suami' => $_POST['suami'] ? $_POST['suami'] : "", 'ayah' => $_POST['ayah'] ? $_POST['ayah'] : "",
                'ibu' => $_POST['ibu'] ? $_POST['ibu'] : "", 'kesimpulan_fitnes' => '', 'id_mcu' => '0', 'bagian' => '', 'paket' => '0', 'saran_fitnes' => ''
            ])->id;
            $nrm = 'A' . $id;
            Pasien::where('id', $id)->update([
                'nrm' => $nrm
            ]);
            $_POST['nrm'] = $nrm;
            echo json_encode($_POST);
        } catch (\Throwable $th) {
            echo json_encode($th->getMessage());
        }
    }

    function savepasien(Request $req)
    {
        if ($req->prov == "") {
            $prov = "";
        } else {
            $exprov = explode('-', $req->prov);
            $prov = $exprov[1];
        }
        if ($req->kota == "") {
            $kota = "";
        } else {
            $exkota = explode('-', $req->kota);
            $kota = $exkota[1];
        }
        if ($req->kec == "") {
            $kec = "";
        } else {
            $exkec = explode('-', $req->kec);
            $kec = $exkec[1];
        }
        if ($req->kel == "") {
            $kel = "";
        } else {
            $exkel = explode('-', $req->kel);
            $kel = $exkel[1];
        }
        try {
            $id = Pasien::create([
                'nrm' => '', 'ktp' => $req->ktp ? $req->ktp : "", 'sebutan' => $req->sebutan ? $req->sebutan : "", 'nama' => $req->nama ? $req->nama : "",
                'jk' => $req->jk ? $req->jk : "", 'tempat_lahir' => $req->tempat_lahir ? $req->tempat_lahir : "", 'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'umur' => $req->umur ? $req->umur : "", 'alamat' => $req->alamat ? $req->alamat : "", 'provinsi' => $prov, 'kota' => $kota,
                'kecamatan' => $kec, 'kelurahan' => $kel, 'telp' => $req->telp ? $req->telp : "", 'hp' => $req->hp ? $req->hp : "",
                'email' => $req->email ? $req->email : "", 'pekerjaan' => $req->pekerjaan ? $req->pekerjaan : "", 'pendidikan' => $req->pendidikan ? $req->pendidikan : "",
                'agama' => $req->agama ? $req->agama : "", 'istri' => $req->istri ? $req->istri : "", 'suami' => $req->suami ? $req->suami : "", 'ayah' => $req->ayah ? $req->ayah : "",
                'ibu' => $req->ibu ? $req->ibu : ""
            ])->id;
            Pasien::where('id', $id)->update([
                'nrm' => 'A' . $id
            ]);
            Alert::success('Berhasil', 'Pasien berhasil didaftarkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/pasien');
    }

    function savependaftaran(Request $req)
    {
        try {
            $pemeriksaan = json_decode($req->pemeriksaan[0]);
            $pembayaran = json_decode($req->pembayaran[0]);
            if ($req->jk == "Laki-Laki") {
                $jk = 'L';
            } else if ($req->jk == "Perempuan") {
                $jk = 'P';
            } else {
                $jk = '';
            }

            $id = Pendaftaran::create([
                'noreg' => "",
                'tanggal' => date('Y-m-d', strtotime($req->tanggal)),
                'norm' => $req->norm,
                'pasien' => $req->nama,
                'jk' => $jk,
                'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'usia' => $req->usia ? $req->usia : "",
                'telp' => $req->telp ? $req->telp : "",
                'alamat' => $req->alamat ? $req->alamat : "",
                'id_perujuk' => $req->perujuk,
                'subtotal' => str_replace(',', '', $req->subtotal),
                'diskon' => str_replace(',', '', $req->diskon),
                'total' => str_replace(',', '', $req->total),
                'bayar' => str_replace(',', '', $req->bayar),
                'sisa' => str_replace(',', '', $req->sisa),
                'status' => $req->status,
                'catatan' => $req->catatan,
                'user' => Auth::user()->nama,
                'waktu_pendaftaran' => date('Y-m-d H:i:s')
            ])->id;
            Pendaftaran::where('id', $id)->update([
                'noreg' => $id
            ]);

            for ($i = 0; $i < sizeof($pemeriksaan); $i++) {
                Pemeriksaan::create([
                    'id_pendaftaran' => $id,
                    'id_layanan' => $pemeriksaan[$i]->id_layanan,
                    'jenis' => $pemeriksaan[$i]->jenis,
                    'layanan' => $pemeriksaan[$i]->layanan,
                    'tarif' => $pemeriksaan[$i]->tarif,
                    'sub' => $pemeriksaan[$i]->sub
                ]);
            }

            for ($j = 0; $j < sizeof($pembayaran); $j++) {
                $idb = Pembayaran::create([
                    'id_pendaftaran' => $id,
                    'kwitansi' => "",
                    'tanggal_bayar' => date('Y-m-d', strtotime($pembayaran[$j]->tglbayar)),
                    'jenis_bayar' => $pembayaran[$j]->jenisbayar,
                    'bank' => $pembayaran[$j]->bank,
                    'referensi' => $pembayaran[$j]->referensi,
                    'nilai' => str_replace(',', '', $pembayaran[$j]->nilai),
                ])->id;
                Pembayaran::where('id', $idb)->update([
                    'kwitansi' => $idb
                ]);
            }
            Alert::success("Berhasil", "Pendaftaran berhasil dilakukan")->showCancelButton($btnText = '<a href="./cetak/kartu/kontrol/' . $id . '" style="color:#fff; font-weight:bold; text-decoration:none">Cetak Kartu Kontrol</a>', $btnColor = 'lightblue')
                ->showConfirmButton(
                    $btnText = '<a href="./cetak/kwitansi/' . $id . '" style="color:#fff; font-weight:bold; text-decoration:none">Cetak Kwitansi</a>', // here is class for link
                    $btnColor = '#38c177',
                )->showCloseButton(
                    $btnText = 'Close', // here is class for link
                    $btnColor = 'red',
                )->autoClose(false);
        } catch (\Throwable $th) {
            Alert::error("Gagal", $th->getMessage());
        }

        return redirect('/pendaftaran?tanggal=' . date('d-m-Y', strtotime(now())));
    }

    function cetaklabellab($id)
    {
        $data['data'] = Pendaftaran::with('perujuk')->where('id', $id)->first();
        // echo '<img src="data:image/png,' .  . '" alt="barcode"   />';
        $data['barcode'] = DNS1D::getBarcodeHTML('4445645656', 'PHARMA2T');
        // dd($data['data']);
        return view('pages.labellab', $data);
    }

    function cetaklabelnonlab($id)
    {
        $data['data'] = Pendaftaran::with('perujuk')->where('id', $id)->first();
        // dd($data['data']);
        // exit();
        return view('pages.labelnonlab', $data);
    }

    function ubahpasien(Request $req)
    {
        // $req->validate([
        //     'nrm' => 'required', 'ktp' => 'required', 'sebutan' => 'required', 'nama' => 'required', 'jk' => 'required',
        //     'tempat_lahir' => 'required', 'tanggal_lahir' => 'required', 'umur' => 'required', 'alamat' => 'required',
        //     'prov' => 'required', 'kota' => 'required', 'kec' => 'required', 'kel' => 'required', 'email' => 'required', 'pekerjaan' => 'required', 'pendidikan' => 'required',
        //     'agama' => 'required', 'istri' => 'required', 'suami' => 'required', 'ayah' => 'required', 'ibu' => 'required'
        // ], [
        //     'nrm.required' => 'NRM harus diisi', 'ktp.required' => 'Nomor induk ktp harus diisi',
        //     'sebutan.required' => 'Pilih sebutan terlebih dahulu', 'nama.required' => 'Nama harus diisi',
        //     'jk.required' => 'Pilih jenis kelamin terlebih dahulu', 'tempat_lahir.required' => 'Tempat lahir harus diisi',
        //     'tanggal_lahir.required' => 'Tanggal lahir harus diisi', 'umur.required' => 'Umur harus diisi',
        //     'alamat.required' => 'Alamat harus diisi', 'prov.required' => 'Pilih provinsi terlebih dahulu',
        //     'kota.required' => 'Pilih kota / kabupaten terlebih dahulu', 'kec.required' => 'Pilih kecamatan terlebih dahulu',
        //     'kel.required' => 'Pilih kelurahan terlebih dahulu', 'email.required' => 'Email harus diisi',
        //     'pekerjaan.required' => 'Pekerjaan harus diisi', 'pendidikan.required' => 'Pilih pendidikan terlebih dahulu',
        //     'agama.required' => 'Pilih agama terlebih dahulu', 'istri.required' => 'Nama istri harus diisi',
        //     'suami.required' => 'Nama suami harus diisi', 'ayah.required' => 'Nama ayah harus diisi',
        //     'ibu.required' => 'Nama ibu harus diisi'
        // ]);
        if ($req->prov == "") {
            $prov = "";
        } else {
            $exprov = explode('-', $req->prov);
            $prov = $exprov[1];
        }
        if ($req->kota == "") {
            $kota = "";
        } else {
            $exkota = explode('-', $req->kota);
            $kota = $exkota[1];
        }
        if ($req->kec == "") {
            $kec = "";
        } else {
            $exkec = explode('-', $req->kec);
            $kec = $exkec[1];
        }
        if ($req->kel == "") {
            $kel = "";
        } else {
            $exkel = explode('-', $req->kel);
            $kel = $exkel[1];
        }

        try {
            $prov = explode('-', $req->prov);
            $kota = explode('-', $req->kota);
            $kec = explode('-', $req->kec);
            $kel = explode('-', $req->kel);
            Pasien::where('id', $req->id)->update([
                'ktp' => $req->ktp ? $req->ktp : "", 'sebutan' => $req->sebutan ? $req->sebutan : "", 'nama' => $req->nama ? $req->nama : "",
                'jk' => $req->jk ? $req->jk : "", 'tempat_lahir' => $req->tempat_lahir ? $req->tempat_lahir : "", 'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'umur' => $req->umur ? $req->umur : "", 'alamat' => $req->alamat ? $req->alamat : "", 'provinsi' => $prov, 'kota' => $kota,
                'kecamatan' => $kec, 'kelurahan' => $kel, 'telp' => $req->telp ? $req->telp : "", 'hp' => $req->hp ? $req->hp : "",
                'email' => $req->email ? $req->email : "", 'pekerjaan' => $req->pekerjaan ? $req->pekerjaan : "", 'pendidikan' => $req->pendidikan ? $req->pendidikan : "",
                'agama' => $req->agama ? $req->agama : "", 'istri' => $req->istri ? $req->istri : "", 'suami' => $req->suami ? $req->suami : "", 'ayah' => $req->ayah ? $req->ayah : "",
                'ibu' => $req->ibu ? $req->ibu : ""
            ]);
            Alert::success('Berhasil', 'Ubah pasien berhasil dilakukan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/pendaftaran/pasien');
    }

    // function datapendaftaran()
    // {
    //     return Datatables::of(Pendaftaran::join('m_perujuk', 'id_perujuk', 'm_perujuk.id')->select('pendaftaran.*', 'm_perujuk.nama')->where('pendaftaran.tanggal', date('Y-m-d', strtotime($_GET['tanggal'])))->get())->make(true);
    // }

    function filterpendaftaran($param)
    {
        $query = Pendaftaran::join('m_perujuk', 'id_perujuk', 'm_perujuk.id')
        ->leftJoin('pembayaran', 'pembayaran.id_pendaftaran', 'pendaftaran.id')
        ->where('pendaftaran.batal', '0')->where('pendaftaran.tanggal', date('Y-m-d', strtotime($param)))
        ->select(
            'pendaftaran.id', 
            'pendaftaran.noreg', 
            'm_perujuk.nama', 
            DB::raw('SUM("pembayaran.nilai") as total_bayar'),
            'pendaftaran.tanggal',
            'pendaftaran.pasien',
            'pendaftaran.telp',
            'pendaftaran.total',
            'pendaftaran.bayar',
            'pendaftaran.sisa',
            'pendaftaran.waktu_pendaftaran',
            'pendaftaran.status',
            'pendaftaran.user',
        )
        ->groupBy(
            'pendaftaran.id', 
            'pendaftaran.noreg', 
            'm_perujuk.nama', 
            'pendaftaran.tanggal',
            'pendaftaran.pasien',
            'pendaftaran.telp',
            'pendaftaran.total',
            'pendaftaran.bayar',
            'pendaftaran.sisa',
            'pendaftaran.waktu_pendaftaran',
            'pendaftaran.status',
            'pendaftaran.user',
        );
        return Datatables::of($query)->make(true);
    }

    function listpendaftaran()
    {
        $data['tanggal'] = $_GET['tanggal'];
        return view('pages.pendaftaran', $data);
    }

    function cetakkwitansi($id)
    {
        Pendaftaran::findOrFail($id);
        $data['header'] = M_Perusahaan::where('status', 1)->first();
        $data['data'] = Pendaftaran::with(['pemeriksaan', 'pembayaran', 'perujuk'])->where('id', $id)->get();
        // dd($data['data']);
        // exit();

        return view('pages.kwitansi', $data);
    }

    function cetakkk($id)
    {
        Pendaftaran::findOrFail($id);
        $data['master'] = M_Perusahaan::where('status', 1)->first();
        $data['data'] = Pendaftaran::with(['pemeriksaan', 'pembayaran'])->where('id', $id)->get();
        // dd($data['data']);
        // exit();

        return view('pages.kartukontrol', $data);
    }

    function detailpendaftaran($id)
    {
        $data['id'] = $id;
        return view('pages.detailpendaftaran', $data);
    }

    function datadetailpendaftaran($id)
    {
        $data = Pendaftaran::with(['pemeriksaan', 'pembayaran', 'perujuk'])->where('id', $id)->first();
        echo json_encode($data);
    }

    function batalpendaftaran($id)
    {
        Pendaftaran::where('id', $id)->update([
            'batal' => '1'
        ]);

        Alert::success('Berhasil', 'Hapus pendaftaran berhasil dilakukan');
        return redirect('/pendaftaran?tanggal=' . date('d-m-Y', strtotime(now())));
    }

    function hapusDetail(Request $req)
    {
        Pemeriksaan::findOrFail($req->id);
        try {
            Pemeriksaan::where('id', $req->id)->delete();
            return response()->json(true);
        } catch (\Throwable $th) {
            return response()->json(false);
        }
    }

    function hapusBayar(Request $req)
    {
        $tot = 0;
        $data = Pembayaran::findOrFail($req->id);
        $pendaftaran = Pendaftaran::where('id', $data->id_pendaftaran)->first();

        try {
            Pembayaran::where('id', $req->id)->delete();

            $all_bayar = Pembayaran::where('id_pendaftaran', $data->id_pendaftaran)->get();

            foreach ($all_bayar as $ab) {
                $tot += $ab->nilai;
            }

            Pendaftaran::where('id', $data->id_pendaftaran)->update([
                'bayar' => $tot,
                'sisa' => $pendaftaran->total - $tot
            ]);
            return response()->json(true);
        } catch (\Throwable $th) {
            return response()->json(false);
        }
    }

    function hapusDetailByIdPendaftaran(Request $req)
    {
        try {
            Pemeriksaan::where('id_pendaftaran', $req->id)->delete();
            Pembayaran::where('id_pendaftaran', $req->id)->delete();
            return response()->json(true);
        } catch (\Throwable $th) {
            return response()->json(false);
        }
    }
}
