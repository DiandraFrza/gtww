<?php

namespace App\Http\Controllers;

use App\Models\M_Perujuk;
use App\Models\H_tarif_paket;
use Illuminate\Http\Request;
use App\Models\Mcu;
use App\Models\Pasien;
use Yajra\DataTables\DataTables;
use App\Imports\PasienImport;
use Maatwebsite\Excel\Facades\Excel;
use Response;
use Illuminate\Http\Response as Respon;
use Alert;
use App\Models\Keterangan;
use App\Models\Hp_Fisik;
use App\Models\Hp_Lab;
use App\Exports\PasienMcuExport;
use App\Models\Dokter_pj;
use App\Models\Hasil_Melektro;
use App\Models\Hasil_Mfisik;
use App\Models\Hasil_Mlab;
use App\Models\Hasil_Mradio;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Models\Pemeriksaan;
use App\Models\Pendaftaran;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use App\Models\HasilMcu;
use App\Models\M_Dokter;
use App\Models\M_Karyawan;
use App\Models\KesimpulanHasil;
use App\Models\Pembayaran;
use Auth;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as WriterXlsx;
use DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use ZipArchive;
use PDF;
use iio\libmergepdf\Merger;

class McuController extends Controller
{
    function index()
    {
        $data['dokter'] = M_Dokter::all();
        $data['perujuk'] = M_Perujuk::where('status', 1)->get();
        $data['pegawai'] = M_Karyawan::where('status', 1)->get();
        return view('pages.listmcu', $data);
    }

    function listHasilMcu()
    {
        $data['perujuk'] = M_Perujuk::where('status', 1)->get();
        return view('pages.listhasilmcu', $data);
    }

    function ajaxDokterMcu(Request $req)
    {
        $data = H_tarif_paket::where('id_perujuk', $req->perujuk)
            ->where('event', $req->event)
            ->where('nama_paket', $req->paket)
            ->where('tahun', $req->tahun)->first();

        if ($data) {
            $resp['dokter_pj'] = M_Dokter::where('id', $data->id_pj)->select('nama_dokter')->first();
            $resp['dokter_anamnese'] = M_Dokter::where('id', $data->id_dokter_anamnese)->select('nama_dokter')->first();
            $resp['dokter_laboratorium'] = M_Dokter::where('id', $data->id_dokter_laboratorium)->select('nama_dokter')->first();
            $resp['dokter_radiologi'] = M_Dokter::where('id', $data->id_dokter_radiologi)->select('nama_dokter')->first();
            $resp['dokter_elektromedis'] = M_Dokter::where('id', $data->id_dokter_elektromedis)->select('nama_dokter')->first();
            return response()->json($resp);
        } else {
            $resp = [
                'status' => false,
                'messsage' => 'Terjadi kesalahan'
            ];
            return response()->json($resp);
        }
    }

    function datamcu()
    {
        return Datatables::of(Mcu::join('m_perujuk', 'm_perujuk.id', 'mcu.id_perujuk')->select('mcu.*', 'm_perujuk.nama as perujuk')->get())->make(true);
    }

    function datadetailmcu(Request $req)
    {
        $query = Pasien::leftJoin('pendaftaran', function ($join) {
            $join->on('pendaftaran.norm', 'pasien.nrm');
            $join->on('pendaftaran.id_mcu', 'pasien.id_mcu');
        })
            ->select('pasien.telp', 'pendaftaran.noreg', 'pendaftaran.id as id_pendaftaran', 'pasien.nrm', 'pasien.nip', 'pasien.paket', 'pasien.perusahaan', 'pasien.tanggal_lahir', 'pasien.nama', 'pasien.bagian', 'pasien.jk', 'pasien.umur', 'pasien.id', 'pendaftaran.tanggal as tanggal_daftar')
            ->where('pasien.id_mcu', $req->id);
        // $query = DB::select(DB::raw('SELECT pasien.nrm,pasien.nip,pasien.perusahaan,pasien.tanggal_lahir, pasien.nama, pasien.bagian, pasien.jk, pasien.umur, pasien.id, pendaftaran.tanggal as tanggal_daftar, pendaftaran.id as id_pendaftaran, pendaftaran.paket, pendaftaran.telp from pasien left join pendaftaran on pasien.nrm = pendaftaran.norm  where pasien.id_mcu = ' . $req->id));
        //Pasien::leftJoin('pendaftaran', 'pendaftaran.norm', 'pasien.nrm')->select('pasien.*', 'pendaftaran.tanggal as tanggal_daftar', 'pendaftaran.paket as paket', 'pendaftaran.id as id_pendaftaran')->where('pasien.id_mcu', $req->id)->where('pendaftaran.id_mcu', $req->id)->get()
        return Datatables::of($query)->make(true);
    }

    function pdfHasilMcu(Request $req)
    {
        $data['pendaftaran'] = Pendaftaran::join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
            ->join('pasien', function ($join) {
                $join->on('pendaftaran.norm', 'pasien.nrm');
                $join->on('pendaftaran.id_mcu', 'pasien.id_mcu');
            })
            ->select('pendaftaran.*', 'm_perujuk.nama as perujuk', 'pasien.kesimpulan_fitnes', 'pasien.saran_fitnes', 'pasien.perusahaan')->where('pendaftaran.id', $req->pasien)->first();
        $pemeriksaan = Pemeriksaan::where('id_pendaftaran', $data['pendaftaran']->id)->get();
        $arr = [];
        foreach ($pemeriksaan as $pe) {
            if ($pe->jenis == 'Laboratorium') {
                array_push($arr, Pemeriksaan::with('hplab')->where('id', $pe->id)->first());
            } else if ($pe->jenis == 'Radiologi') {
                array_push($arr, Pemeriksaan::with('hpradio')->where('id', $pe->id)->first());
            } else if ($pe->jenis == 'Elektromedis') {
                array_push($arr, Pemeriksaan::with('hpelektro')->where('id', $pe->id)->first());
            } else if ($pe->jenis == 'Fisik') {
                array_push($arr, Pemeriksaan::with('hpfisik')->where('id', $pe->id)->first());
            }
        }
        $data['data_pemeriksaan'] = $arr;
        // dd($arr[0]->hpfisik[0]->nama_grup);
        // dd(strpos($arr[0]->hpfisik[0]->nama_grup, 'Riwayat Penyakit Terdahulu'));
        // $data['radiologi'] = Pemeriksaan::with('hpradio')->where('jenis', 'Radiologi')->where('id_pendaftaran', $req->pasien)->get();
        // $data['elektromedis'] = Pemeriksaan::with('hpelektro')->where('jenis', 'Elektromedis')->where('id_pendaftaran', $req->pasien)->get();
        // $data['fisik'] = Pemeriksaan::with('hpfisik')->where('jenis', 'Fisik')->where('id_pendaftaran', $req->pasien)->get();
        $mcu = Mcu::where('id', $data['pendaftaran']->id_mcu)->first();
        $data['kesimpulan_saran'] = HasilMcu::where('no_lab', $data['pendaftaran']->norm)->where('id_mcu', $mcu->id)->get();
        $data['ks_hasil'] = KesimpulanHasil::where('id_mcu', $mcu->id)->where('no_lab', $data['pendaftaran']->norm)->get();
        $data['printed_by'] = M_Karyawan::where('id', $mcu->printed_by)->select('nama')->first();
        $data['validation'] = M_Karyawan::where('id', $mcu->validation)->select('nama')->first();
        $data['qc'] = M_Karyawan::where('id', $mcu->qc)->select('nama')->first();
        $data['mcu'] = $mcu;
        $data['ttd_lab'] = M_Dokter::where('id', $mcu->dokter_laboratorium)->first();
        $data['ttd_radio'] = M_Dokter::where('id', $mcu->dokter_radiologi)->first();
        $data['ttd_elektro'] = M_Dokter::where('id', $mcu->dokter_elektromedis)->first();
        $data['ttd_fisik'] = M_Dokter::where('id', $mcu->dokter_anamnese)->first();
        $data['ttd_ekg'] = M_Dokter::where('id', $mcu->dokter_ekg)->first();
        $data['ttd_audiometri'] = M_Dokter::where('id', $mcu->dokter_audiometri)->first();
        $data['ttd_pj'] = M_Dokter::where('id', $mcu->dokter_laboratorium)->first();
        $data['pj_lab'] = Dokter_pj::first();
        // dd($cek->pemeriksaan_mcu[5]->hpfisik);
        $pdf_one = PDF::loadView('pages.printhasilmcu', $data)->setPaper('A4');
        $m = new Merger();
        $m->addRaw($pdf_one->output());
        $contents = $m->merge();
        return new Respon($contents, 200, array('Content-Type' => 'application/pdf'));

        // return view('pages.printhasilmcu', $data);
    }

    function listPasienMcu(Request $req)
    {
        $data['mcu'] = Mcu::findOrFail($req->id);
        return view('pages.listpasienmcu', $data);
    }

    function selectMcuPasien(Request $req)
    {
        $data['mcu'] = Mcu::findOrFail($req->id);
        $data['pasien'] = Pasien::findOrFail($req->idpas);
        $data['paket'] = H_tarif_paket::where('id_perujuk', $data['mcu']->id_perujuk)
            ->where('tahun', $data['mcu']->tahun)
            ->where('event', $data['mcu']->event)
            ->get();
        return response()->json($data);
    }

    function selectmcu(Request $req)
    {
        $mcu = Mcu::findOrFail($req->id);
        $paket = H_tarif_paket::where('id_perujuk', $mcu->id_perujuk)
            ->where('event', $mcu->event)
            ->where('nama_paket', $mcu->paket)
            ->where('tahun', $mcu->tahun)->first();
        $resp['mcu'] = $mcu;
        return response()->json($resp);
    }

    function savemcu(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'perujuk' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required',
            'dokter_pj' => 'required',
            'dokter_anamnese' => 'required',
            'dokter_laboratorium' => 'required',
            'dokter_radiologi' => 'required',
            'dokter_elektromedis' => 'required',
            'dokter_ekg' => 'required',
            'dokter_audiometri' => 'required',
            'printed_by' => 'required',
            'validation' => 'required',
            'qc' => 'required',
            'kota' => 'required'
        ], [
            'nama.required' => 'Nama MCU harus diisi',
            'perujuk.required' => 'Pilih perujuk terlebih dahulu',
            'tahun.required' => 'Tahun harus diisi',
            'jumlah.required' => 'Jumlah Peserta harus diisi',
            'dokter_pj.required' => 'Pilih penanggung jawab MCU terlebih dahulu',
            'dokter_anamnese.required' => "Pilih dokter Anamnese dan Visit terlebih dahulu",
            'dokter_laboratorium.required' => "Pilih dokter laboratorium terlebih dahulu",
            'dokter_radiologi.required' => "Pilih dokter radiologi terlebih dahulu",
            'dokter_ekg.required' => "Pilih dokter ekg terlebih dahulu",
            'dokter_elektromedis.required' => "Pilih dokter elektromedis terlebih dahulu",
            'dokter_audiometri.required' => "Pilih dokter audiometri terlebih dahulu",
            'printed_by' => 'Pilih printed by terlebih dahulu',
            'validation' => 'Pilih validation terlebih dahulu',
            'qc' => 'Pilih QC terlebih dahulu',
            'kota' => 'Kota harus diisi',
        ]);

        try {
            Mcu::create([
                'id_perujuk' => $req->perujuk,
                'dokter_pj' => $req->dokter_pj,
                'dokter_anamnese' => $req->dokter_anamnese,
                'dokter_laboratorium' => $req->dokter_laboratorium,
                'dokter_radiologi' => $req->dokter_radiologi,
                'dokter_elektromedis' => $req->dokter_elektromedis,
                'dokter_ekg' => $req->dokter_ekg,
                'dokter_audiometri' => $req->dokter_audiometri,
                'event' => $req->nama,
                'tahun' => $req->tahun,
                'jumlah_peserta' => $req->jumlah,
                'printed_by' => $req->printed_by,
                'validation' => $req->validation,
                'qc' => $req->qc,
                'kota' => $req->kota
            ]);

            return redirect('/mcu')->with('sukses', 'Data MCU berhasil ditambahkan');
        } catch (\Throwable $th) {
            return redirect('/mcu')->with('gagal', $th->getMessage());
        }
    }

    function getBetween($string, $start = "", $end = "")
    {
        if (strpos($string, $start)) { // required if $start not exist in $string
            $startCharCount = strpos($string, $start) + strlen($start);
            $firstSubStr = substr($string, $startCharCount, strlen($string));
            $endCharCount = strpos($firstSubStr, $end);
            if ($endCharCount == 0) {
                $endCharCount = strlen($firstSubStr);
            }
            return substr($firstSubStr, 0, $endCharCount);
        } else {
            return '';
        }
    }

    function saveKesimpulanSaranHasil($data, $idmcu)
    {
        for ($i = 2; $i < sizeof($data); $i++) {
            if ($data[$i][1] != null) {
                for ($j = 6; $j < sizeof($data[$i]) - 2; $j++) {
                    if (strpos($data[1][$j], 'Kesimpulan (') !== false) {
                        HasilMcu::updateOrCreate([
                            'id_mcu' => $idmcu,
                            'no_lab' => $data[$i][2],
                            'jenis_layanan' => $this->getBetween($data[1][$j], '(', ')')
                        ], [
                            'kesimpulan' => $data[$i][$j] ? $data[$i][$j] : '',
                            'saran' => $data[$i][$j + 1] ? $data[$i][$j + 1] : ''
                        ]);
                        $j++;
                    }
                }
                Pasien::where('nrm', $data[$i][2])->where('id_mcu', $idmcu)->update([
                    'kesimpulan_fitnes' => $data[$i][sizeof($data[$i]) - 2],
                    'saran_fitnes' => $data[$i][sizeof($data[$i]) - 1],
                ]);
            }
        }
    }

    function iterasiSaveHasilMcu($data, $idmcu)
    {
        for ($i = 2; $i < sizeof($data); $i++) {
            if ($data[$i][1] != null) {
                for ($j = 7; $j < sizeof($data[$i]); $j++) {
                    if (strpos($data[1][$j], 'Kesimpulan (') !== false) {
                        KesimpulanHasil::updateOrCreate([
                            'id_mcu' => $idmcu,
                            'no_lab' => $data[$i][2],
                            'nama_hasil' => $this->getBetween($data[1][$j], '(', ')')
                        ], [
                            'kesimpulan' => $data[$i][$j] ? $data[$i][$j] : '',
                            'saran' => $data[$i][$j + 1] ? $data[$i][$j + 1] : ''
                        ]);
                        $j++;
                    }
                }
            }
        }
    }

    function importHasilMcu(Request $req)
    {
        try {
            $file = $req->file('file');
            $reader = IOFactory::load($file);

            $jml_sheet = $reader->getSheetCount();

            if ($jml_sheet > 2) {
                for ($i = 1; $i < $jml_sheet - 1; $i++) {
                    $layanan = $reader->getSheet($i);
                    $data_layanan = $layanan->toArray();
                    $this->iterasiSaveHasilMcu($data_layanan, $req->id_mcu);
                }
            }

            $kesimpulan = $reader->getSheetByName('Kesimpulan Saran');
            $data_kesimpulan = $kesimpulan->toArray();
            $this->saveKesimpulanSaranHasil($data_kesimpulan, $req->id_mcu);
            Alert::success('Selamat', 'Import hasil mcu berhasil');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('mcu');
    }

    function daftar($tanggal, $pasien, $paket, $mcu, $foto)
    {
        try {
            $id = Pendaftaran::create([
                'foto' => $foto,
                'id_mcu' => $mcu,
                'paket' => $paket->nama_paket,
                'noreg' => '',
                'tanggal' => date('Y-m-d', strtotime($tanggal)),
                'norm' => $pasien->nrm,
                'pasien' => $pasien->nama,
                'bagian' => $pasien->bagian,
                'jk' => $pasien->jk,
                'tanggal_lahir' => $pasien->tanggal_lahir,
                'usia' => $pasien->umur,
                'telp' => $pasien->telp,
                'alamat' => $pasien->alamat,
                'id_perujuk' => $paket->id_perujuk,
                'subtotal' => $paket->tarif_total,
                'diskon' => $paket->diskon,
                'total' => $paket->tarif_akhir,
                'bayar' => 0,
                'sisa' => $paket->tarif_akhir,
                'status' => 'Belum Lunas',
                'batal' => 0,
                'user' => Auth::user()->nama,
                'waktu_pendaftaran' => date('Y-m-d H:i:s')
            ])->id;
            Pasien::where('id_mcu', $mcu)->where('nrm',$pasien->nrm)->update(['paket' => $paket->nama_paket]);
            Pendaftaran::where('id', $id)->update([
                'noreg' => $id
            ]);
            foreach ($paket->detailtp as $det) {
                Pemeriksaan::create([
                    'id_pendaftaran' => $id,
                    'id_layanan' => $det->id_layanan,
                    'jenis' => $det->jenis_layanan,
                    'layanan' => $det->nama_layanan,
                    'tarif' => $det->tarif,
                    'sub' => $det->tarif
                ]);
            }
            return ['id' => $id, 'status' => true];
        } catch (\Throwable $th) {
            return ['status' => false];
        }
    }

    function postPendaftaran(Request $req)
    {
        $req->validate([
            'tanggal' => 'required',
            'paket' => 'required',
        ], [
            'tanggal.required' => 'Pilih tanggal terlebih dahulu',
            'paket.required' => 'Pilih paket terlebih dahulu'
        ]);
        try {
            $pasien = Pasien::findOrFail($req->pasien);
            $paket = H_tarif_paket::with('detailtp')->where('event', $req->event)->where('nama_paket', $req->paket)->first();
            if ($req->foto != null) {
                if ($pasien->foto != null) {
                    unlink('fotopasien/' . $pasien->id . '.jpg');
                }
                $binary_data = base64_decode($req->foto);
                $namafile = $pasien->id . '.jpg';
                $result = file_put_contents('fotopasien/' . $namafile, $binary_data);
                if ($result) {
                    Pasien::where('id', $req->pasien)->update([
                        'foto' => $namafile
                    ]);
                    $hasil = $this->daftar($req->tanggal, $pasien, $paket, $req->mcu, $namafile);
                    if ($hasil['status']) {
                        $last = Pembayaran::orderBy('id', 'desc')->first();
                        if ($last) {
                            Pembayaran::create([
                                'id_pendaftaran' => $hasil['id'],
                                'kwitansi' => $last->id + 1,
                                'tanggal_bayar' => date('Y-m-d'),
                                'jenis_bayar' => 'Piutang',
                                'bank' => '',
                                'referensi' => '',
                                'nilai' => $paket->tarif_akhir
                            ]);
                        } else {
                            Pembayaran::create([
                                'id_pendaftaran' => $hasil['id'],
                                'kwitansi' => 1,
                                'tanggal_bayar' => date('Y-m-d'),
                                'jenis_bayar' => 'Piutang',
                                'bank' => '',
                                'referensi' => '',
                                'nilai' => $paket->tarif_akhir
                            ]);
                        }
                        Alert::success('Selamat', 'Pendaftaran Berhasil');
                    } else {
                        Alert::error('Gagal', 'Pendaftaran Gagal');
                    }
                }
            } else {
                $hasil = $this->daftar($req->tanggal, $pasien, $paket, $req->mcu, null);
                if ($hasil['status']) {
                    $last = Pembayaran::orderBy('id', 'desc')->first();
                    if ($last) {
                        Pembayaran::create([
                            'id_pendaftaran' => $hasil['id'],
                            'kwitansi' => $last->id + 1,
                            'tanggal_bayar' => date('Y-m-d'),
                            'jenis_bayar' => 'Piutang',
                            'bank' => '',
                            'referensi' => '',
                            'nilai' => $paket->tarif_akhir
                        ]);
                    } else {
                        Pembayaran::create([
                            'id_pendaftaran' => $hasil['id'],
                            'kwitansi' => 1,
                            'tanggal_bayar' => date('Y-m-d'),
                            'jenis_bayar' => 'Piutang',
                            'bank' => '',
                            'referensi' => '',
                            'nilai' => $paket->tarif_akhir
                        ]);
                    }
                    Alert::success('Selamat', 'Pendaftaran Berhasil');
                } else {
                    Alert::error('Gagal', 'Pendaftaran Gagal');
                }
            }
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Terjadi Kesalahan');
        }

        return redirect('/detail/mcu?id=' . $req->mcu);
    }

    function ubahmcu(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'perujuk' => 'required',
            'tahun' => 'required',
            'jumlah' => 'required',
            'dokter_pj' => 'required',
            'dokter_anamnese' => 'required',
            'dokter_laboratorium' => 'required',
            'dokter_radiologi' => 'required',
            'dokter_elektromedis' => 'required',
            'dokter_ekg' => 'required',
            'dokter_audiometri' => 'required',
            'dokter_audiometri' => 'required',
            'printed_by' => 'required',
            'validation' => 'required',
            'qc' => 'required',
            'kota' => 'required',
        ], [
            'nama.required' => 'Nama MCU harus diisi',
            'perujuk.required' => 'Pilih perujuk terlebih dahulu',
            'tahun.required' => 'Tahun harus diisi',
            'paket.required' => 'Pilih paket terlebih dahulu',
            'jumlah.required' => 'Jumlah Peserta harus diisi',
            'dokter_pj.required' => 'Pilih penanggung jawab MCU terlebih dahulu',
            'dokter_anamnese.required' => "Pilih dokter Anamnese dan Visit terlebih dahulu",
            'dokter_laboratorium.required' => "Pilih dokter laboratorium terlebih dahulu",
            'dokter_radiologi.required' => "Pilih dokter radiologi terlebih dahulu",
            'dokter_ekg.required' => "Pilih dokter ekg terlebih dahulu",
            'dokter_elektromedis.required' => "Pilih dokter elektromedis terlebih dahulu",
            'dokter_audiometri.required' => "Pilih dokter audiometri terlebih dahulu",
            'printed_by' => 'Pilih printed by terlebih dahulu',
            'validation' => 'Pilih validation terlebih dahulu',
            'qc' => 'Pilih QC terlebih dahulu',
            'kota' => 'Kota harus diisi',
        ]);

        try {
            Mcu::where('id', $req->id)->update([
                'id_perujuk' => $req->perujuk,
                'dokter_pj' => $req->dokter_pj,
                'dokter_anamnese' => $req->dokter_anamnese,
                'dokter_laboratorium' => $req->dokter_laboratorium,
                'dokter_radiologi' => $req->dokter_radiologi,
                'dokter_elektromedis' => $req->dokter_elektromedis,
                'dokter_ekg' => $req->dokter_ekg,
                'dokter_audiometri' => $req->dokter_audiometri,
                'event' => $req->nama,
                'tahun' => $req->tahun,
                'jumlah_peserta' => $req->jumlah,
                'printed_by' => $req->printed_by,
                'validation' => $req->validation,
                'qc' => $req->qc,
                'kota' => $req->kota
            ]);

            return redirect('/mcu')->with('sukses', 'Data MCU berhasil diubah');
        } catch (\Throwable $th) {
            return redirect('/mcu')->with('gagal', $th->getMessage());
        }
    }

    function detailmcu(Request $req)
    {
        $data['mcu'] = Mcu::findOrFail($req->id);
        return view('pages.detailmcu', $data);
    }

    function paketByMcu(Request $req)
    {
        $mcu = Mcu::findOrFail($req->id);
        $data = H_tarif_paket::where('tahun', $mcu->tahun)->where('id_perujuk', $mcu->id_perujuk)
            ->where('event', $mcu->paket)->where('status', '1')->get();

        return response()->json($data);
    }

    function formpasien(Request $req)
    {
        $data['mcu'] = Mcu::findOrFail($req->id);
        return view('pages.formpasienmcu', $data);
    }

    function formeditpasien(Request $req)
    {
        $data['pasien'] = Pasien::findOrFail($req->id);
        $data['mcu'] = Mcu::findOrFail($req->mcu);
        return view('pages.formeditpasienmcu', $data);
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
        $mcu = Mcu::findOrFail($req->mcu);
        try {
            $id = Pasien::create([
                'nrm' => '', 'id_mcu' => $req->mcu, 'paket' => $mcu->paket, 'bagian' => $req->bagian ? $req->bagian : "", 'ktp' => $req->nik ? $req->nik : "", 'nip' => $req->nip ? $req->nip : "", 'perusahaan' => $req->perusahaan ? $req->perusahaan : "", 'sebutan' => $req->sebutan ? $req->sebutan : "", 'nama' => $req->nama ? $req->nama : "",
                'jk' => $req->jk ? $req->jk : "", 'tempat_lahir' => $req->tempat_lahir ? $req->tempat_lahir : "", 'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'umur' => $req->umur ? $req->umur : "", 'alamat' => $req->alamat ? $req->alamat : "", 'provinsi' => $prov, 'kota' => $kota,
                'kecamatan' => $kec, 'kelurahan' => $kel, 'telp' => $req->telp ? $req->telp : "", 'hp' => $req->hp ? $req->hp : "",
                'email' => $req->email ? $req->email : "", 'pekerjaan' => $req->pekerjaan ? $req->pekerjaan : "", 'pendidikan' => $req->pendidikan ? $req->pendidikan : "",
                'agama' => $req->agama ? $req->agama : "", 'istri' => $req->istri ? $req->istri : "", 'suami' => $req->suami ? $req->suami : "", 'ayah' => $req->ayah ? $req->ayah : "",
                'ibu' => $req->ibu ? $req->ibu : "", 'kesimpulan_fitnes' => '', 'saran_fitnes' => ''
            ])->id;
            Pasien::where('id', $id)->update([
                'nrm' => 'A' . $id
            ]);
            if ($req->foto != '') {
                $binary_data = base64_decode($req->foto);
                $namafile = $id . '.jpg';
                $result = file_put_contents('fotopasien/' . $namafile, $binary_data);
                if ($result) {
                    Pasien::where('id', $id)->update([
                        'foto' => $namafile
                    ]);
                }
            }
            Alert::success('Berhasil', 'Pasien berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/detail/mcu?id=' . $req->mcu);
    }

    function ubahpasien(Request $req)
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
            Pasien::where('id', $req->id)->update([
                'bagian' => $req->bagian ? $req->bagian : "", 'ktp' => $req->nik ? $req->nik : "", 'nip' => $req->nip ? $req->nip : "", 'perusahaan' => $req->perusahaan ? $req->perusahaan : "", 'sebutan' => $req->sebutan ? $req->sebutan : "", 'nama' => $req->nama ? $req->nama : "",
                'jk' => $req->jk ? $req->jk : "", 'tempat_lahir' => $req->tempat_lahir ? $req->tempat_lahir : "", 'tanggal_lahir' => date('Y-m-d', strtotime($req->tanggal_lahir)),
                'umur' => $req->umur ? $req->umur : "", 'alamat' => $req->alamat ? $req->alamat : "", 'provinsi' => $prov, 'kota' => $kota,
                'kecamatan' => $kec, 'kelurahan' => $kel, 'telp' => $req->telp ? $req->telp : "", 'hp' => $req->hp ? $req->hp : "",
                'email' => $req->email ? $req->email : "", 'pekerjaan' => $req->pekerjaan ? $req->pekerjaan : "", 'pendidikan' => $req->pendidikan ? $req->pendidikan : "",
                'agama' => $req->agama ? $req->agama : "", 'istri' => $req->istri ? $req->istri : "", 'suami' => $req->suami ? $req->suami : "", 'ayah' => $req->ayah ? $req->ayah : "",
                'ibu' => $req->ibu ? $req->ibu : ""
            ]);
            Alert::success('Berhasil', 'Pasien berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/detail/mcu?id=' . $req->mcu);
    }

    function hapuspasien(Request $req)
    {
        Pasien::findOrFail($req->id);

        try {
            Pasien::where('id', $req->id)->delete();
            Alert::success('Berhasil', 'Pasien berhasil dihapus');
        } catch (\Throwable $th) {
            Alert::error('Gagal', 'Terjadi kesalahan');
        }

        return redirect('/detail/mcu?id=' . $req->mcu);
    }

    function downloadtemplate()
    {
        return Response::download('template/importpasien.xlsx');
    }

    function importpasien(Request $req)
    {
        $req->validate([
            'file' => 'required|mimes:csv,xls,xlsx'
        ]);

        try {
            if ($req->hasFile('file')) {
                $file = $req->file('file');

                // membuat nama file unik
                $nama_file = rand() . $file->getClientOriginalName();

                // upload ke folder file_siswa di dalam folder public
                $file->move('file_pasien', $nama_file);

                // import data
                Excel::import(new PasienImport($req->mcu), public_path('/file_pasien/' . $nama_file));

                Alert::success('Sukses', 'Import data pasien berhasil');
            } else {
                Alert::error('Gagal', 'Terjadi kesalahan');
            }

            return redirect('/detail/mcu?id=' . $req->mcu);
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage())->autoClose(false);
            return redirect()->back();
        }
    }

    function dataPendaftaran(Request $req)
    {
        $data = Pendaftaran::join('m_perujuk', 'pendaftaran.id_perujuk', 'm_perujuk.id')
            ->select('norm', 'pasien', 'bagian', 'paket', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk')
            ->where('id_mcu', $req->id)->get();
        return response()->json($data);
    }

    function prepareXlsFilePendaftaranMCU(Request $req)
    {
        $filename = 'Pendaftaran MCU_' . time() . '_' . $req->username . '.xlsx';
        $filepath = public_path('filejadi/' . $filename);
        $spreadsheet = IOFactory::load(public_path('template/pasienmcu.xlsx'));
        $worksheet = $spreadsheet->setActiveSheetIndexByName('Database');
        $writer = new WriterXlsx($spreadsheet);
        $writer->save($filepath);
        return response()->json([
            'filename' => $filename,
            'row_num' => 3
        ]);
    }

    function writeXlsFilePendaftaranMCU(Request $req)
    {
        $filename = $req->filename;
        $filepath = public_path('filejadi/' . $filename);
        $spreadsheet = IOFactory::load($filepath);
        $worksheet = $spreadsheet->setActiveSheetIndexByName('Database');
        $rowNum = $req->row_num;
        $colNum = 2;
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $rowNum - 2);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['norm']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['pasien']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['bagian']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['perujuk']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['paket']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['usia']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['jk']);
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, date('d-m-Y', strtotime($req->pendaftaran['tanggal'])));
        $worksheet->setCellValueByColumnAndRow($colNum++, $rowNum, $req->pendaftaran['norm']);
        $writer = new WriterXlsx($spreadsheet);
        $writer->save($filepath);
        return response()->json([
            'filename' => $filename,
            'row_num' => $rowNum + 1
        ]);
    }

    function downloadXlsFilePendaftaranMCU(Request $req)
    {
        $mcu = Mcu::findOrFail($req->mcu);
        $writefilename = 'Pendaftaran MCU - ' . $mcu->nama;
        $readFileName = $req->filename;
        $filepath = public_path('filejadi/' . $readFileName);
        $spreadsheet = IOFactory::load($filepath);
        $writer = new WriterXlsx($spreadsheet);
        header('Content-Type: application/x-www-form-urlencoded');
        header('Content-Transfer-Encoding: Binary');
        header("Content-disposition: attachment; filename=\"" . $writefilename . "\"");
        $writer->save("php://output");
    }

    function downloadPesertaMcu(Request $req)
    {
        $mcu = Mcu::findOrFail($req->id);
        $pasien = Pendaftaran::with('pemeriksaan')->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')
            ->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')
            ->join('pasien', function ($join) {
                $join->on('pendaftaran.norm', 'pasien.nrm');
                $join->on('pendaftaran.id_mcu', 'pasien.id_mcu');
            })
            ->select('pasien.paket','pendaftaran.id', 'norm', 'pasien', 'pendaftaran.bagian', 'mcu.event as mcu', 'usia', 'pendaftaran.jk', 'tanggal', 'm_perujuk.nama as perujuk', 'pendaftaran.foto', 'pasien.perusahaan')
            ->where('pendaftaran.id_mcu', $req->id)
            ->get();

        $excel = new Spreadsheet();
        $sheet = $excel->getActiveSheet();
        $sheet->setTitle('Database');

        $sheet->setCellValue('B2', 'NO URUT');
        $sheet->setCellValue('C2', 'NO LAB');
        $sheet->setCellValue('D2', 'NAMA');
        $sheet->setCellValue('E2', 'BAGIAN');
        $sheet->setCellValue('F2', 'PERUSAHAAN');
        $sheet->setCellValue('G2', 'PAKET');
        $sheet->setCellValue('H2', 'UMUR');
        $sheet->setCellValue('I2', 'JK');
        $sheet->setCellValue('J2', 'KEHADIRAN');
        $sheet->setCellValue('K2', 'FOTO');

        $excel->getActiveSheet()->getStyle("B2:K2")->getFont()->setBold(true);
        $excel->getActiveSheet()->getStyle("B2:K2")->getAlignment()->setHorizontal('center');

        $start_row = 3;
        $no = 1;
        foreach ($pasien as $p) {
            $sheet->setCellValue('B' . $start_row, $no++);
            $sheet->setCellValue('C' . $start_row, $p->norm);
            $sheet->setCellValue('D' . $start_row, $p->pasien);
            $sheet->setCellValue('E' . $start_row, $p->bagian);
            $sheet->setCellValue('F' . $start_row, $p->perusahaan);
            $sheet->setCellValue('G' . $start_row, $p->paket);
            $sheet->setCellValue('H' . $start_row, $p->usia);
            $sheet->setCellValue('I' . $start_row, $p->jk);
            $sheet->setCellValue('J' . $start_row, date('d-m-Y', strtotime($p->tanggal)));
            $sheet->setCellValue('K' . $start_row, $p->foto);
            $start_row++;
        }

        $start_row = 3;

        $header = [];

        $all_header = H_tarif_paket::with('detailtp')
            ->where('event', $mcu->event)
            ->where('id_perujuk', $mcu->id_perujuk)
            ->where('tahun', $mcu->tahun)->get()->pluck('detailtp');

        for ($i = 0; $i < sizeof($all_header); $i++) {
            for ($j = 0; $j < sizeof($all_header[$i]); $j++) {
                $ada = false;
                if (sizeof($header) > 0) {
                    for ($k = 0; $k < sizeof($header); $k++) {
                        if ($all_header[$i][$j]->nama_layanan == $header[$k]->nama_layanan) {
                            $ada = true;
                        }
                    }
                }
                if ($ada == false) {
                    array_push($header, $all_header[$i][$j]);
                }
            }
        }

        if (sizeof($header) == 0) {
            Alert::error('Gagal', 'Tarif paket tidak ditemukan');
            return redirect()->back();
        }

        $pemeriksaan = $header;
        $master_hasil = [];

        foreach ($pemeriksaan as $pe) {
            if ($pe->jenis_layanan == 'Laboratorium') {
                array_push($master_hasil, Hasil_Mlab::where('id_lab', $pe->id_layanan)->orderBy('nomor_urut')->get());
            } else if ($pe->jenis_layanan == 'Radiologi') {
                array_push($master_hasil, Hasil_Mradio::where('id_radio', $pe->id_layanan)->get());
            } else if ($pe->jenis_layanan == 'Elektromedis') {
                array_push($master_hasil, Hasil_Melektro::where('id_elektro', $pe->id_layanan)->get());
            } else if ($pe->jenis_layanan == 'Fisik') {
                array_push($master_hasil, Hasil_Mfisik::where('id_fisik', $pe->id_layanan)->get());
            }
        }

        $jml_sheet = 1;

        $label = [];

        $label = [
            'A', 'B', 'C', 'D', 'E', 'F', 'G',
            'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z',
            'AA', 'AB', 'AC', 'AD', 'AE', 'AF', 'AG', 'AH', 'AI', 'AJ', 'AK', 'AL', 'AM', 'AN', 'AO', 'AP', 'AQ',
            'AR', 'AS', 'AT', 'AU', 'AV', 'AW', 'AX', 'AY', 'AZ', 'BA', 'BB', 'BC', 'BD', 'BE', 'BF', 'BG', 'BH', 'BI',
            'BJ', 'BK', 'BL', 'BM', 'BN', 'BO', 'BP', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BX', 'BY', 'BZ',
            'CA', 'CB', 'CC', 'CD', 'CE', 'CF', 'CG', 'CH', 'CI','CJ', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CQ', 
            'CR', 'CS', 'CT', 'CU', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DA', 'DB', 'DC', 'DD', 'DE', 'DF', 'DG', 'DH', 'DI',
            'DJ', 'DK', 'DL', 'DM', 'DN', 'DO', 'DP', 'DQ', 'DR', 'DS', 'DT', 'DU', 'DV', 'DW', 'DX', 'DY', 'DZ', 'EA', 'EB', 'EC', 'DE', 'EE', 'EF', 'EG', 'EH', 'EI',
            'EJ', 'EK', 'EL', 'EM', 'EN', 'EO', 'EP', 'EQ', 'ER', 'ES', 'ET', 'EU', 'EV', 'EW', 'EX', 'EY', 'EZ'
        ];

        $hasil = Pendaftaran::with(['pemeriksaan.hplab', 'pemeriksaan.hpradio', 'pemeriksaan.hpelektro', 'pemeriksaan.hpfisik'])->join('mcu', 'mcu.id', 'pendaftaran.id_mcu')
            ->join('m_perujuk', 'mcu.id_perujuk', 'm_perujuk.id')
            ->select('pendaftaran.id', 'norm', 'pasien', 'bagian', 'mcu.event as mcu', 'usia', 'jk', 'tanggal', 'm_perujuk.nama as perujuk', 'foto')
            ->where('id_mcu', $req->id)
            ->get();

        // dd($hasil[85]->pemeriksaan[1]->hpfisik);

        for ($i = 0; $i < sizeof($master_hasil); $i++) {
            $excel->createSheet();
            $sheet = $excel->setActiveSheetIndex($jml_sheet);
            $length = sizeof($master_hasil[$i]);
            if ($length == 0) {
                Alert::error('Gagal', 'Pemeriksaan ' . $pemeriksaan[$i]->nama_layanan . ' belum ada master hasil');
                return redirect()->back();
            }
            $start_col = 6;
            
            for ($j = 0; $j < $length; $j++) {
                // if($pemeriksaan[$i]->nama_layanan == 'Urine Lengkap'){
                //     dd($master_hasil[$i]);
                // }
                $sheet->setTitle($pemeriksaan[$i]->nama_layanan);
                $sheet->setCellValue('B2', 'NO URUT');
                $sheet->setCellValue('C2', 'NO LAB');
                $sheet->setCellValue('D2', 'NAMA');
                $sheet->setCellValue('E2', 'UMUR');
                $sheet->setCellValue('F2', 'JK');
                if ($master_hasil[$i][$j]->has_kesimpulan_saran == 1) {
                    // dd($j);
                    $sheet->setCellValue($label[$start_col] . '2', $master_hasil[$i][$j]->nama_hasil);
                    $sheet->setCellValue($label[$start_col + 1] . '2', 'Kesimpulan (' . $master_hasil[$i][$j]->nama_hasil . ')');
                    $sheet->setCellValue($label[$start_col + 2] . '2', 'Saran (' . $master_hasil[$i][$j]->nama_hasil . ')');
                    $start_col = $start_col + 3;
                } else {
                    $sheet->setCellValue($label[$start_col] . '2', $master_hasil[$i][$j]->nama_hasil);
                    $start_col = $start_col + 1;
                }
            }
            $no = 1;
            $jml_sheet++;
        }
        $start_row = array();
        $number = array();
        for ($x = 0; $x < sizeof($header); $x++) {
            $number[$x] = 1;
            $start_row[$x] = 3;
        }

        for ($i = 0; $i < sizeof($hasil); $i++) {
            for ($j = 0; $j < sizeof($hasil[$i]->pemeriksaan); $j++) {

                // if($hasil[$i]->pemeriksaan[$j]->layanan == 'Urine Lengkap'){
                //     dd($hasil[$i]->pemeriksaan[$j]);
                // }

                for ($k = 0; $k < sizeof($header); $k++) {
                    if ($header[$k]->nama_layanan == $hasil[$i]->pemeriksaan[$j]->layanan) {
                        $sheet = $excel->setActiveSheetIndex($k + 1);
                        $sheet->setCellValue('B' . $start_row[$k], $number[$k]);
                        $sheet->setCellValue('C' . $start_row[$k], $hasil[$i]->norm);
                        $sheet->setCellValue('D' . $start_row[$k], $hasil[$i]->pasien);
                        $sheet->setCellValue('E' . $start_row[$k], $hasil[$i]->usia);
                        $sheet->setCellValue('F' . $start_row[$k], $hasil[$i]->jk);

                        $start_col_isi = 6;

                        if ($hasil[$i]->pemeriksaan[$j]->jenis == 'Laboratorium') {
                            for ($l = 0; $l < sizeof($hasil[$i]->pemeriksaan[$j]->hplab); $l++) {
                                if ($hasil[$i]->pemeriksaan[$j]->hplab[$l]->has_kesimpulan_saran == 1) {
                                    $ks = KesimpulanHasil::where('no_lab', $hasil[$i]->norm)
                                        ->where('nama_hasil', $hasil[$i]->pemeriksaan[$j]->hplab[$l]->nama_hasil)
                                        ->where('id_mcu', $mcu->id)->first();
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hplab[$l]->nilai_hasil);
                                    if ($ks) {
                                        $sheet->setCellValue($label[$start_col_isi + 1] . $start_row[$k], $ks->kesimpulan);
                                        $sheet->setCellValue($label[$start_col_isi + 2] . $start_row[$k], $ks->saran);
                                    }
                                    $start_col_isi = $start_col_isi + 3;
                                } else {
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hplab[$l]->nilai_hasil);
                                    $start_col_isi++;
                                }
                            }
                        } else if ($hasil[$i]->pemeriksaan[$j]->jenis == 'Radiologi') {
                            for ($l = 0; $l < sizeof($hasil[$i]->pemeriksaan[$j]->hpradio); $l++) {
                                if ($hasil[$i]->pemeriksaan[$j]->hpradio[$l]->has_kesimpulan_saran == 1) {
                                    $ks = KesimpulanHasil::where('no_lab', $hasil[$i]->norm)
                                        ->where('nama_hasil', $hasil[$i]->pemeriksaan[$j]->hpradio[$l]->nama_hasil)
                                        ->where('id_mcu', $mcu->id)->first();
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpradio[$l]->nilai_hasil);
                                    if ($ks) {
                                        $sheet->setCellValue($label[$start_col_isi + 1] . $start_row[$k], $ks->kesimpulan);
                                        $sheet->setCellValue($label[$start_col_isi + 2] . $start_row[$k], $ks->saran);
                                    }
                                    $start_col_isi = $start_col_isi + 3;
                                } else {
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpradio[$l]->nilai_hasil);
                                    $start_col_isi++;
                                }
                            }
                        } else if ($hasil[$i]->pemeriksaan[$j]->jenis == 'Elektromedis') {
                            for ($l = 0; $l < sizeof($hasil[$i]->pemeriksaan[$j]->hpelektro); $l++) {
                                if ($hasil[$i]->pemeriksaan[$j]->hpelektro[$l]->has_kesimpulan_saran == 1) {
                                    $ks = KesimpulanHasil::where('no_lab', $hasil[$i]->norm)
                                        ->where('nama_hasil', $hasil[$i]->pemeriksaan[$j]->hpelektro[$l]->nama_hasil)
                                        ->where('id_mcu', $mcu->id)->first();
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpelektro[$l]->nilai_hasil);
                                    if ($ks) {
                                        $sheet->setCellValue($label[$start_col_isi + 1] . $start_row[$k], $ks->kesimpulan);
                                        $sheet->setCellValue($label[$start_col_isi + 2] . $start_row[$k], $ks->saran);
                                    }
                                    $start_col_isi = $start_col_isi + 3;
                                } else {
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpelektro[$l]->nilai_hasil);
                                    $start_col_isi++;
                                }
                            }
                        } else if ($hasil[$i]->pemeriksaan[$j]->jenis == 'Fisik') {
                            for ($l = 0; $l < sizeof($hasil[$i]->pemeriksaan[$j]->hpfisik); $l++) {
                                if ($hasil[$i]->pemeriksaan[$j]->hpfisik[$l]->has_kesimpulan_saran == 1) {
                                    $ks = KesimpulanHasil::where('no_lab', $hasil[$i]->norm)
                                        ->where('nama_hasil', $hasil[$i]->pemeriksaan[$j]->hpfisik[$l]->nama_hasil)
                                        ->where('id_mcu', $mcu->id)->first();
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpfisik[$l]->nilai_hasil);
                                    if ($ks) {
                                        $sheet->setCellValue($label[$start_col_isi + 1] . $start_row[$k], $ks->kesimpulan);
                                        $sheet->setCellValue($label[$start_col_isi + 2] . $start_row[$k], $ks->saran);
                                    }
                                    $start_col_isi = $start_col_isi + 3;
                                } else {
                                    $sheet->setCellValue($label[$start_col_isi] . $start_row[$k], $hasil[$i]->pemeriksaan[$j]->hpfisik[$l]->nilai_hasil);
                                    $start_col_isi++;
                                }
                            }
                        }

                        $start_row[$k]++;
                        $number[$k]++;
                    }
                }
                // dd($hasil[$i]->pemeriksaan[$j]);
            }
        }

        $excel->createSheet();
        $sheet = $excel->setActiveSheetIndex(sizeof($pemeriksaan) + 1);
        $sheet->setTitle('Kesimpulan Saran');
        $sheet->setCellValue('B2', 'NO URUT');
        $sheet->setCellValue('C2', 'NO LAB');
        $sheet->setCellValue('D2', 'NAMA');
        $sheet->setCellValue('E2', 'USIA');
        $sheet->setCellValue('F2', 'JK');
        $idx = 0;
        for ($i = 0; $i < sizeof($pemeriksaan); $i++) {
            $sheet->setCellValue($label[$idx + 6] . '2', 'Kesimpulan (' . $pemeriksaan[$i]->nama_layanan . ')');
            $sheet->setCellValue($label[$idx + 7] . '2', 'Saran (' . $pemeriksaan[$i]->nama_layanan . ')');
            $idx += 2;
        }
        $sheet->setCellValue($label[$idx + 6] . '2', 'Kesimpulan (FITNESS STATUS)');
        $sheet->setCellValue($label[$idx + 7] . '2', 'Saran (FITNESS STATUS)');
        $kesimpulan_saran = HasilMcu::where('id_mcu', $req->id)->get();
        $start_row_ks = 3;
        $no = 1;
        // dd($pemeriksaan);
        foreach ($hasil as $h) {
            $sheet->setCellValue('B' . $start_row_ks, $no++);
            $sheet->setCellValue('C' . $start_row_ks, $h->norm);
            $sheet->setCellValue('D' . $start_row_ks, $h->pasien);
            $sheet->setCellValue('E' . $start_row_ks, $h->usia);
            $sheet->setCellValue('F' . $start_row_ks, $h->jk);
            $idex = 0;
            for ($i = 0; $i < sizeof($pemeriksaan); $i++) {
                foreach ($h->pemeriksaan as $hpe) {
                    if ($pemeriksaan[$i]->nama_layanan == $hpe->layanan) {
                        // dd(true);
                        foreach ($kesimpulan_saran as $kesar) {
                            if ($kesar->no_lab == $h->norm && $kesar->jenis_layanan == $hpe->layanan) {
                                $sheet->setCellValue($label[$idex + 6] . $start_row_ks, $kesar->kesimpulan);
                                $sheet->setCellValue($label[$idex + 7] . $start_row_ks, $kesar->saran);
                                $idex += 2;
                            }
                        }
                    }
                }
            }
            $start_row_ks++;
        }

        $sheet = $excel->setActiveSheetIndexByName('Database');

        $writer = new WriterXlsx($excel);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Data pendaftaran pasien MCU ' . $mcu->event . '.xlsx"');
        $writer->save('php://output');
        // $writer->save('hello world.xlsx');

        // return Excel::download(new PasienMcuExport($req->id), 'Data pendaftaran pasien MCU ' . $mcu->event . '.xlsx');
    }
}
