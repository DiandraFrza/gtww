<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\M_Barang;
use App\Models\M_JenisBarang;
use App\Models\M_Vendor;
use App\Models\M_Karyawan;
use App\Models\M_Perusahaan;
use App\Models\M_Unit;
use App\Models\User;
use App\Models\Banner;
use App\Models\Dokter_pj;
use Alert;
use Hash;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use Auth;
use Illuminate\Support\Facades\Http;

class MasterUmumController extends Controller
{

    function datakaryawan()
    {
        return Datatables::of(M_Karyawan::join('users', 'm_karyawan.id', 'users.id_karyawan')->select('m_karyawan.*', 'users.username', 'users.password')->get())->make(true);
    }

    function dataunit()
    {
        return Datatables::of(M_Unit::all())->make(true);
    }

    function datapengguna()
    {
        return Datatables::of(User::where('id_karyawan', '<>', '0')->select('id', 'username', 'nama', 'status', 'tanggal_update', 'user_update')->get())->make(true);
    }

    function editbarang(Request $req)
    {
        $data = DB::table('m_barang')
            ->leftJoin('m_jenisbarang', 'm_barang.id_jenis', '=', 'm_jenisbarang.id')
            ->where('m_barang.id', '=', $req->id)
            ->select('m_barang.*', 'm_jenisbarang.nama_jenis')
            ->first();
        return response()->json($data);
    }

    function datamenu(Request $req)
    {
        $data = User::where('id', $req->id)->select('id', 'menu')->first();
        return response()->json($data);
    }

    function editjenisbarang(Request $req)
    {
        $data = M_JenisBarang::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function editkaryawan(Request $req)
    {
        $data = DB::table('m_karyawan')
            ->leftJoin('users', 'm_karyawan.id', '=', 'users.id_karyawan')
            ->where('m_karyawan.id', '=', $req->id)
            ->select('m_karyawan.*', 'users.username', 'users.password')
            ->first();
        return response()->json($data);
    }

    function editvendor(Request $req)
    {
        $data = M_Vendor::where('id', '=', $req->id)->first();
        return response()->json($data);
    }

    function mperusahaan()
    {
        $data['data'] = M_Perusahaan::all();
        return view('pages.mperusahaan', $data);
    }

    function mkaryawan()
    {
        $data = M_Karyawan::join('users', 'm_karyawan.id', 'users.id_karyawan')
            ->select('m_karyawan.*', 'users.username', 'users.password')
            ->paginate(10);
        $unit = M_Unit::where('status', '=', '1')
            ->orderBy('nama_unit', 'asc')
            ->get();
        return view('pages.mkaryawan', [
            'unit' => $unit,
            'data' => $data,
            'keyword' => ''
        ]);
    }

    function ajaxDataKaryawan()
    {
        return response()->json(M_Karyawan::where('status', 1)->get());
    }

    function settingTTD()
    {
        $data['karyawan'] = M_Karyawan::where('status', 1)->get();
        $data['pj'] = Dokter_pj::select('id', 'id_karyawan', 'nama', 'jabatan', 'sip', 'ttd')->first();
        return view('pages.settingttd', $data);
    }

    function postDokterPJ(Request $req)
    {

        $karyawan = M_Karyawan::findOrFail($req->idkaryawan);

        if ($req->has('files_ttd')) {
            $file = $req->file('files_ttd');
            $namaFile = time() . '_' . $file->getClientOriginalName();

            try {
                $namafile = time().'_ttd.png';
                $result = Http::attach('attachment', file_get_contents($file->getRealPath()), $namafile)
                    ->post('http://cayalab.co.id/uploadttd.php', $req->all());
                if ($result) {
                    Dokter_pj::updateOrCreate([
                        'id' => $req->id
                    ], [
                        'id_karyawan' => $karyawan->id,
                        'nama' => $karyawan->nama,
                        'jabatan' => $karyawan->jabatan,
                        'sip' => $karyawan->sip ? $karyawan->sip : '',
                        'ttd' => $namafile
                    ]);
                } else {
                    return redirect('setting/ttd')->with('gagal', 'Dokter penanggung jawab gagal disetting');
                }
            } catch (\Throwable $th) {
                return redirect('setting/ttd')->with('gagal', 'Dokter penanggung jawab gagal disetting');
            }
        } else {
            Dokter_pj::updateOrCreate([
                'id' => $req->id
            ], [
                'id_karyawan' => $karyawan->id,
                'nama' => $karyawan->nama,
                'jabatan' => $karyawan->jabatan,
                'sip' => $karyawan->sip,
            ]);
        }

        return redirect('setting/ttd')->with('sukses', 'Dokter penanggung jawab berhasil disetting');
    }

    function carimkaryawan(Request $req)
    {
        $data = M_Karyawan::orderBy('nip', 'asc')
            ->where('nama_unit', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nip', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nik', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nama', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('alamat', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('telp', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('email', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('jabatan', 'LIKE', '%' . $req->keyword . '%')
            ->paginate(10);
        $unit = M_Unit::where('status', '=', '1')
            ->orderBy('nama_unit', 'asc')
            ->get();
        return view('pages.mkaryawan', [
            'unit' => $unit,
            'data' => $data,
            'keyword' => $req->keyword
        ]);
    }

    function mpengguna()
    {
        return view('pages.mpengguna');
    }

    function aksesmenu()
    {
        return view('pages.aksesmenu');
    }

    function mbarang()
    {
        $data = DB::table('m_barang')
            ->leftJoin('m_jenisbarang', 'm_barang.id_jenis', '=', 'm_jenisbarang.id')
            ->select('m_barang.*', 'm_jenisbarang.nama_jenis')
            ->paginate(10);
        $jenisbarang = M_JenisBarang::where('status', '1')->select('id', 'nama_jenis')->get();
        return view('pages.mbarang', [
            'jenisbarang' => $jenisbarang,
            'data' => $data,
            'keyword' => ''
        ]);
    }

    function carimbarang(Request $req)
    {
        $data = DB::table('m_barang')
            ->leftJoin('m_jenisbarang', 'm_barang.id_jenis', '=', 'm_jenisbarang.id')
            ->where('m_jenisbarang.nama_jenis', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('m_barang.kode', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('m_barang.nama_barang', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('m_barang.merk', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('m_barang.spesifikasi', 'LIKE', '%' . $req->keyword . '%')
            ->orderBy('kode', 'asc')
            ->paginate(10);
        $jenisbarang = M_JenisBarang::where('status', '1')->select('id', 'nama_jenis')->get();
        return view('pages.mbarang', [
            'jenisbarang' => $jenisbarang,
            'data' => $data,
            'keyword' => $req->keyword
        ]);
    }

    function mjenisbarang()
    {
        $data = M_JenisBarang::orderBy('nama_jenis', 'asc')->paginate(10);
        return view('pages.mjenisbarang', [
            'data' => $data,
            'keyword' => ''
        ]);
    }

    function carimjenisbarang(Request $req)
    {
        $data = M_JenisBarang::orderBy('nama_jenis', 'asc')
            ->where('nama_jenis', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('keterangan', 'LIKE', '%' . $req->keyword . '%')
            ->paginate(10);
        return view('pages.mjenisbarang', [
            'data' => $data,
            'keyword' => $req->keyword
        ]);
    }

    function mvendor()
    {
        $data = M_Vendor::orderBy('kode', 'asc')->paginate(10);
        return view('pages.mvendor', [
            'data' => $data,
            'keyword' => ""
        ]);
    }

    function carimvendor(Request $req)
    {
        $data = M_Vendor::where('kode', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nama_vendor', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('npwp', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('alamat', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('no_telp', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('email', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('website', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nomor_kontrak', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('jenis_kontrak', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('nama_pic', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('telp_pic', 'LIKE', '%' . $req->keyword . '%')
            ->orWhere('user_update', 'LIKE', '%' . $req->keyword . '%')
            ->orderBy('kode', 'asc')
            ->paginate(10);
        return view('pages.mvendor', [
            'data' => $data,
            'keyword' => $req->keyword
        ]);
    }

    function savemperusahaan(Request $req)
    {
        $req->validate([
            'logo' => 'required',
            'nama' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'kode_cabang' => 'required',
            'telp' => 'required',
            'email' => 'required',
            'website' => 'required',
            'direktur' => 'required',
        ], [
            'logo.required' => 'Pilih file logo terlebih dahulu',
            'nama.required' => 'Nama perusahaan tidak boleh kosong',
            'alamat.required' => 'Alamat perusahaan tidak boleh kosong',
            'kota.required' => 'Kota perusahaan tidak boleh kosong',
            'kode_cabang.required' => 'Kode cabang tidak boleh kosong',
            'telp.required' => 'Nomor telepon perusahaan tidak boleh kosong',
            'email.required' => 'Email perusahaan tidak boleh kosong',
            'website.required' => 'Website perusahaan tidak boleh kosong',
            'direktur.required' => 'Nama direktur perusahaan tidak boleh kosong',
        ]);

        if ($req->hasFile('logo')) {
            try {
                $image      = $req->file('logo');
                $fileName   = time() . '.' . $image->getClientOriginalExtension();
                $image->move('logo', $fileName);
                M_Perusahaan::create([
                    'logo' => $fileName,
                    'nama' => $req->nama,
                    'alamat' => $req->alamat,
                    'kota' => $req->kota,
                    'kode_cabang' => $req->kode_cabang,
                    'telp' => $req->telp,
                    'email' => $req->email,
                    'website' => $req->website,
                    'direktur' => $req->direktur,
                ]);
                Alert::success('Berhasil', 'Data perusahaan berhasil ditambahkan');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        }

        return redirect('/umum/perusahaan');
    }

    function savemkaryawan(Request $req)
    {
        $req->validate([
            'nama_unit' => 'required',
            'nip' => 'required|unique:m_karyawan',
            'nik' => 'required|unique:m_karyawan',
            'sip' => 'required|unique:m_karyawan',
            'nama' => 'required',
            'alamat' => 'required',
            'telp' => 'required|unique:m_karyawan',
            'email' => 'required|unique:m_karyawan',
            'jabatan' => 'required',
            'username' => 'required|unique:users',
            'pass' => 'required'
        ], [
            'nama_unit.required' => 'Unit tidak boleh kosong',
            'nip.required' => 'NIP tidak boleh kosong',
            'nip.unique' => 'NIP sudah digunakan',
            'nik.required' => 'NIK tidak boleh kosong',
            'nik.unique' => 'NIK sudah digunakan',
            'sip.required' => 'SIP tidak boleh kosong',
            'sip.unique' => 'SIP sudah digunakan',
            'nama.required' => 'Nama pegawai tidak boleh kosong',
            'alamat.required' => 'Alamat pegawai tidak boleh kosong',
            'telp.required' => 'Nomor telepon pegawai tidak boleh kosong',
            'telp.unique' => 'Nomor telepon telah digunakan',
            'email.required' => 'Email pegawai tidak boleh kosong',
            'email.unique' => 'Email telah digunakan',
            'jabatan.required' => 'Jabatan tidak boleh kosong',
            'username.required' => 'Username tidak boleh kosong',
            'username.unique' => 'Username telah digunakan',
            'pass.required' => 'Password tidak boleh kosong',
        ]);

        try {
            $id = M_Karyawan::create([
                'id_unit' => $req->id_unit,
                'nama_unit' => $req->nama_unit,
                'nip' => $req->nip,
                'sip' => $req->sip,
                'nik' => $req->nik,
                'nama' => $req->nama,
                'alamat' => $req->alamat,
                'telp' => $req->telp,
                'email' => $req->email,
                'jabatan' => $req->jabatan,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ])->id;

            User::create([
                'id_karyawan' => $id,
                'nama' => $req->nama,
                'username' => $req->username,
                'password' => Hash::make($req->pass),
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data karyawan berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/karyawan');
    }

    function savembarang(Request $req)
    {
        $req->validate([
            'id_jenis' => 'required',
            'kode' => 'required|unique:m_barang',
            'nama_barang' => 'required',
            'merk' => 'required',
            'spesifikasi' => 'required',
            'satuan_beli' => 'required',
            'konversi' => 'required',
            'satuan_pakai' => 'required',
            'harga_satuan' => 'required',
            'ppn' => 'required',
        ], [
            'id_jenis.required' => 'Jenis barang tidak boleh kosong',
            'kode.required' => 'Kode barang tidak boleh kosong',
            'kode.unique' => 'Kode barang sudah dipakai',
            'nama_barang.required' => 'Nama barang tidak boleh kosong',
            'merk.required' => 'Merk barang tidak boleh kosong',
            'spesifikasi.required' => 'Spesifikasi tidak boleh kosong',
            'satuan_beli.required' => 'Satuan beli tidak boleh kosong',
            'konversi.required' => 'Konversi tidak boleh kosong',
            'satuan_pakai.required' => 'Satuan pakai tidak boleh kosong',
            'harga_satuan.required' => 'Harga satuan tidak boleh kosong',
            'ppn.required' => 'PPn tidak boleh kosong',
        ]);

        try {
            M_Barang::create([
                'id_jenis' => $req->id_jenis,
                'kode' => $req->kode,
                'nama_barang' => $req->nama_barang,
                'merk' => $req->merk,
                'spesifikasi' => $req->spesifikasi,
                'satuan_beli' => $req->satuan_beli,
                'konversi' => $req->konversi,
                'satuan_pakai' => $req->satuan_pakai,
                'harga_satuan' => str_replace(',', '.', str_replace('.', '', $req->harga_satuan)),
                'ppn' => $req->ppn,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data barang berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/barang');
    }

    function savemjenisbarang(Request $req)
    {
        $req->validate([
            'nama_jenis' => 'required',
            'keterangan' => 'required',
        ], [
            'nama_jenis.required' => 'Nama tidak boleh kosong',
            'keterangan.required' => 'Keterangan tidak boleh kosong',
        ]);

        try {
            M_JenisBarang::create([
                'nama_jenis' => $req->nama_jenis,
                'keterangan' => $req->keterangan,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data jenis barang berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/jenisbarang');
    }

    function savemvendor(Request $req)
    {
        $req->validate([
            'kode' => 'required',
            'nama_vendor' => 'required',
            'npwp' => 'required',
            'alamat' => 'required',
            'no_telp' => 'required',
            'email' => 'required|email',
            'website' => 'required',
            'nomor_kontrak' => 'required',
            'jenis_kontrak' => 'required',
            'nama_pic' => 'required',
            'telp_pic' => 'required',
            'email_pic' => 'required|email',
        ], [
            'kode.required' => 'Kode tidak boleh kosong',
            'nama_vendor.required' => 'Nama vendor tidak boleh kosong',
            'npwp.required' => 'NPWP tidak boleh kosong',
            'alamat.required' => 'Alamat tidak boleh kosong',
            'no_telp.required' => 'No. telp tidak boleh kosong',
            'email.required' => 'Email tidak boleh kosong',
            'email.email' => 'Email tidak sesuai format (a@b.c)',
            'website.required' => 'Website tidak boleh kosong',
            'nomor_kontrak.required' => 'Nomor kontrak tidak boleh kosong',
            'jenis_kontrak.required' => 'Jenis kontrak tidak boleh kosong',
            'nama_pic.required' => 'Nama PIC tidak boleh kosong',
            'telp_pic.required' => 'Telp PIC tidak boleh kosong',
            'email_pic.required' => 'Email PIC tidak boleh kosong',
            'email_pic.email' => 'Email PIC tidak sesuai format (a@b.c)',
        ]);

        try {
            M_Vendor::create([
                'kode' => $req->kode,
                'nama_vendor' => $req->nama_vendor,
                'npwp' => $req->npwp,
                'alamat' => $req->alamat,
                'no_telp' => $req->no_telp,
                'email' => $req->email,
                'website' => $req->website,
                'nomor_kontrak' => $req->nomor_kontrak,
                'jenis_kontrak' => $req->jenis_kontrak,
                'nama_pic' => $req->nama_pic,
                'telp_pic' => $req->telp_pic,
                'email_pic' => $req->email_pic,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data vendor berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/vendor');
    }

    function saveaksesmenu(Request $req)
    {
        try {
            echo $req->edit_id;
            User::where('id', $req->edit_id)->update([
                'menu' => $req->menu
            ]);
            $user = User::where('id', $req->edit_id)->first();
            Alert::success('Berhasil', 'Akses menu ' . $user->nama . ' berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/akses/menu');
    }

    function ubahmperusahaan(Request $req)
    {
        $req->validate([
            'nama' => 'required',
            'alamat' => 'required',
            'kota' => 'required',
            'kode_cabang' => 'required',
            'telp' => 'required',
            'email' => 'required',
            'website' => 'required',
            'direktur' => 'required',
        ], [
            'nama.required' => 'Nama perusahaan tidak boleh kosong',
            'alamat.required' => 'Alamat perusahaan tidak boleh kosong',
            'kota.required' => 'Kota perusahaan tidak boleh kosong',
            'kode_cabang.required' => 'Kode cabang tidak boleh kosong',
            'telp.required' => 'Nomor telepon perusahaan tidak boleh kosong',
            'email.required' => 'Email perusahaan tidak boleh kosong',
            'website.required' => 'Website perusahaan tidak boleh kosong',
            'direktur.required' => 'Nama direktur perusahaan tidak boleh kosong',
        ]);
        M_Perusahaan::findOrFail($req->id);

        if ($req->hasFile('logo')) {
            try {
                $image      = $req->file('logo');
                $fileName   = time() . '.' . $image->getClientOriginalExtension();
                $image->move('logo', $fileName);
                M_Perusahaan::where('id', $req->id)->update([
                    'logo' => $fileName,
                    'nama' => $req->nama,
                    'alamat' => $req->alamat,
                    'kota' => $req->kota,
                    'kode_cabang' => $req->kode_cabang,
                    'telp' => $req->telp,
                    'email' => $req->email,
                    'website' => $req->website,
                    'direktur' => $req->direktur,
                    'status' => '1'
                ]);
                Alert::success('Berhasil', 'Data perusahaan berhasil diaktifkan');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        } else {
            try {
                M_Perusahaan::where('id', $req->id)->update([
                    'nama' => $req->nama,
                    'alamat' => $req->alamat,
                    'kota' => $req->kota,
                    'kode_cabang' => $req->kode_cabang,
                    'telp' => $req->telp,
                    'email' => $req->email,
                    'website' => $req->website,
                    'direktur' => $req->direktur,
                    'status' => '1'
                ]);
                Alert::success('Berhasil', 'Data perusahaan berhasil diaktifkan');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        }
        return redirect('/umum/perusahaan');
    }


    function ubahmkaryawan(Request $req)
    {
        $req->validate([
            'edit_nama_unit' => 'required',
            'edit_nip' => 'required',
            'edit_nik' => 'required',
            'edit_sip' => 'required',
            'edit_nama' => 'required',
            'edit_alamat' => 'required',
            'edit_telp' => 'required',
            'edit_email' => 'required',
            'edit_jabatan' => 'required',
            'edit_username' => 'required',
            'edit_pass' => 'required'
        ], [
            'edit_nama_unit.required' => 'Unit tidak boleh kosong',
            'edit_nip.required' => 'NIP tidak boleh kosong',
            'edit_nik.required' => 'NIK tidak boleh kosong',
            'edit_sip.required' => 'SIP tidak boleh kosong',
            'edit_nama.required' => 'Nama pegawai tidak boleh kosong',
            'edit_alamat.required' => 'Alamat pegawai tidak boleh kosong',
            'edit_telp.required' => 'Nomor telepon pegawai tidak boleh kosong',
            'edit_email.required' => 'Email pegawai tidak boleh kosong',
            'edit_jabatan.required' => 'Jabatan tidak boleh kosong',
            'edit_username.required' => 'Username tidak boleh kosong',
            'edit_pass.required' => 'Password tidak boleh kosong',
        ]);

        M_Karyawan::findOrFail($req->edit_id);

        try {
            M_Karyawan::where('id', $req->edit_id)->update([
                'id_unit' => $req->edit_id_unit,
                'nama_unit' => $req->edit_nama_unit,
                'nip' => $req->edit_nip,
                'nik' => $req->edit_nik,
                'sip' => $req->edit_sip,
                'nama' => $req->edit_nama,
                'alamat' => $req->edit_alamat,
                'telp' => $req->edit_telp,
                'email' => $req->edit_email,
                'jabatan' => $req->edit_jabatan,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);

            User::where('id_karyawan', $req->id)->update([
                'nama' => $req->edit_nama,
                'password' => Hash::make($req->edit_pass),
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data karyawan berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/karyawan');
    }

    function ubahmbarang(Request $req)
    {
        $req->validate([
            'edit_id_jenis' => 'required',
            'edit_kode' => 'required',
            'edit_nama_barang' => 'required',
            'edit_merk' => 'required',
            'edit_spesifikasi' => 'required',
            'edit_satuan_beli' => 'required',
            'edit_konversi' => 'required',
            'edit_satuan_pakai' => 'required',
            'edit_harga_satuan' => 'required',
            'edit_ppn' => 'required',
        ], [
            'edit_id_jenis.required' => 'Jenis barang tidak boleh kosong',
            'edit_kode.required' => 'Kode barang tidak boleh kosong',
            'edit_nama_barang.required' => 'Nama barang tidak boleh kosong',
            'edit_merk.required' => 'Merk barang tidak boleh kosong',
            'edit_spesifikasi.required' => 'Spesifikasi tidak boleh kosong',
            'edit_satuan_beli.required' => 'Satuan beli tidak boleh kosong',
            'edit_konversi.required' => 'Konversi tidak boleh kosong',
            'edit_satuan_pakai.required' => 'Satuan pakai tidak boleh kosong',
            'edit_harga_satuan.required' => 'Harga satuan tidak boleh kosong',
            'edit_ppn.required' => 'PPn tidak boleh kosong',
        ]);

        M_Barang::findOrFail($req->edit_id);

        try {
            M_Barang::where('id', $req->edit_id)->update([
                'id_jenis' => $req->edit_id_jenis,
                'kode' => $req->edit_kode,
                'nama_barang' => $req->edit_nama_barang,
                'merk' => $req->edit_merk,
                'spesifikasi' => $req->edit_spesifikasi,
                'satuan_beli' => $req->edit_satuan_beli,
                'konversi' => $req->edit_konversi,
                'satuan_pakai' => $req->edit_satuan_pakai,
                'harga_satuan' => str_replace(',', '.', str_replace('.', '', $req->edit_harga_satuan)),
                'ppn' => $req->edit_ppn,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data barang berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/barang');
    }

    function ubahmjenisbarang(Request $req)
    {
        $req->validate([
            'edit_nama_jenis' => 'required',
            'edit_keterangan' => 'required',
        ], [
            'edit_nama_jenis.required' => 'Nama tidak boleh kosong',
            'edit_keterangan.required' => 'Keterangan tidak boleh kosong',
        ]);

        M_Barang::findOrFail($req->edit_id);

        try {
            M_JenisBarang::where('id', $req->edit_id)->update([
                'nama_jenis' => $req->edit_nama_jenis,
                'keterangan' => $req->edit_keterangan,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data jenis barang berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/jenisbarang');
    }

    function ubahmvendor(Request $req)
    {
        $req->validate([
            'edit_kode' => 'required',
            'edit_nama_vendor' => 'required',
            'edit_npwp' => 'required',
            'edit_alamat' => 'required',
            'edit_no_telp' => 'required',
            'edit_email' => 'required|email',
            'edit_website' => 'required',
            'edit_nomor_kontrak' => 'required',
            'edit_jenis_kontrak' => 'required',
            'edit_nama_pic' => 'required',
            'edit_telp_pic' => 'required',
            'edit_email_pic' => 'required|email',
        ], [
            'edit_kode.required' => 'Kode tidak boleh kosong',
            'edit_nama_vendor.required' => 'Nama vendor tidak boleh kosong',
            'edit_npwp.required' => 'NPWP tidak boleh kosong',
            'edit_alamat.required' => 'Alamat tidak boleh kosong',
            'edit_no_telp.required' => 'No. telp tidak boleh kosong',
            'edit_email.required' => 'Email tidak boleh kosong',
            'edit_email.email' => 'Email tidak sesuai format (a@b.c)',
            'edit_website.required' => 'Website tidak boleh kosong',
            'edit_nomor_kontrak.required' => 'Nomor kontrak tidak boleh kosong',
            'edit_jenis_kontrak.required' => 'Jenis kontrak tidak boleh kosong',
            'edit_nama_pic.required' => 'Nama PIC tidak boleh kosong',
            'edit_telp_pic.required' => 'Telp PIC tidak boleh kosong',
            'edit_email_pic.required' => 'Email PIC tidak boleh kosong',
            'edit_email_pic.email' => 'Email PIC tidak sesuai format (a@b.c)',
        ]);

        M_Vendor::findOrFail($req->edit_id);

        try {
            M_Vendor::where('id', $req->edit_id)->update([
                'kode' => $req->edit_kode,
                'nama_vendor' => $req->edit_nama_vendor,
                'npwp' => $req->edit_npwp,
                'alamat' => $req->edit_alamat,
                'no_telp' => $req->edit_no_telp,
                'email' => $req->edit_email,
                'website' => $req->edit_website,
                'nomor_kontrak' => $req->edit_nomor_kontrak,
                'jenis_kontrak' => $req->edit_jenis_kontrak,
                'nama_pic' => $req->edit_nama_pic,
                'telp_pic' => $req->edit_telp_pic,
                'email_pic' => $req->edit_email_pic,
                'status' => '1',
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data vendor berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/vendor');
    }

    function hapusmperusahaan()
    {
        M_Perusahaan::findOrFail($_GET['id']);

        try {
            M_Perusahaan::where('id', $_GET['id'])->update([
                'status' => '0',
            ]);
            Alert::success('Berhasil', 'Data perusahaan berhasil dinonaktifkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/umum/perusahaan');
    }

    function hapusmkaryawan($id, $status)
    {
        M_Karyawan::findOrFail($id);

        try {
            M_Karyawan::where('id', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            User::where('id_karyawan', $id)->update([
                'status' => $status,
                'tanggal_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'status data pegawai berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/umum/karyawan');
    }

    function hapusmbarang($id, $status)
    {
        M_Barang::findOrFail($id);

        try {
            M_Barang::where('id', $id)->update([
                'status' => $status
            ]);
            Alert::success('Berhasil', 'Status data barang berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/barang');
    }

    function hapusmjenisbarang($id, $status)
    {
        M_JenisBarang::findOrFail($id);

        try {
            M_JenisBarang::where('id', $id)->update([
                'status' => $status
            ]);
            Alert::success('Berhasil', 'Status data jenis barang berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/jenisbarang');
    }

    function hapusmvendor($id, $status)
    {
        M_Vendor::findOrFail($id);

        try {
            M_Vendor::where('id', $id)->update([
                'status' => $status
            ]);
            Alert::success('Berhasil', 'Status data vendor berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/vendor');
    }


    /**ditambahi huda */

    function munit()
    {
        return view('pages.munit');
    }

    function hapusmunit($id, $status)
    {
        M_Unit::findOrFail($id);

        try {
            M_Unit::where('id', $id)->update([
                'status' => $status,
                'last_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);

            Alert::success('Berhasil', 'status unit pegawai berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }
        return redirect('/umum/unit');
    }

    function ubahmunit(Request $req)
    {
        $req->validate([
            'kode' => 'required',
            'nama_unit' => 'required',
        ], [
            'kode.required' => 'Kode tidak boleh kosong',
            'nama_unit.required' => 'Nama Unit tidak boleh kosong',
        ]);

        M_Unit::findOrFail($req->id);

        try {
            M_Unit::where('id', $req->id)->update([
                'kode' => $req->kode,
                'nama_unit' => $req->nama_unit,
                'status' => $req->status,
                'last_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ]);
            Alert::success('Berhasil', 'Data unit berhasil diubah');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/unit');
    }


    function savemunit(Request $req)
    {
        $req->validate([
            'kode' => 'required|unique:m_unit',
            'nama_unit' => 'required'
        ], [
            'kode.required' => 'Kode tidak boleh kosong',
            'kode.unique' => 'Kode sudah digunakan',
            'nama_unit.required' => 'Nama Unit tidak boleh kosong'
        ]);

        try {
            $id = M_Unit::create([
                'kode' => $req->kode,
                'nama_unit' => $req->nama_unit,
                'status' => $req->status,
                'last_update' => date('Y-m-d H:i:s', strtotime(now())),
                'user_update' => Auth::user()->nama,
            ])->id;
            Alert::success('Berhasil', 'Data Unit berhasil ditambahkan');
        } catch (\Throwable $th) {
            Alert::error('Gagal', $th->getMessage());
        }

        return redirect('/umum/unit');
    }

    function bannerhome()
    {
        $data['banner'] = Banner::first();
        return view('pages.bannerhome', $data);
    }

    function savebanner(Request $req)
    {
        $req->validate([
            'banner' => 'required',
            'fc' => 'required',
            'sc' => 'required',
        ], [
            'banner.required' => "Upload gambar banner telebih dahulu",
            'fc.required' => 'Konten pertama harus diisi',
            'sc.required' => 'Konten kedua harus diisi'
        ]);

        if ($req->hasFile('banner')) {
            try {
                $image      = $req->file('banner');
                $fileName   = time() . '.' . $image->getClientOriginalExtension();
                $image->move('logo', $fileName);
                Banner::create([
                    'image' => $fileName,
                    'first_content' => $req->fc,
                    'second_content' => $req->sc,
                ]);
                Alert::success('Berhasil', 'Data banner berhasil ditambahkan');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        }

        return redirect('/banner/home');
    }

    function ubahbanner(Request $req)
    {
        $req->validate([
            'fc' => 'required',
            'editsc' => 'required',
        ], [
            'fc.required' => 'Konten pertama harus diisi',
            'editsc.required' => 'Konten kedua harus diisi'
        ]);

        Banner::findOrFail($req->id);

        if ($req->hasFile('banner')) {
            try {
                $image      = $req->file('banner');
                $fileName   = time() . '.' . $image->getClientOriginalExtension();
                $image->move('logo', $fileName);
                Banner::where('id', $req->id)->update([
                    'image' => $fileName,
                    'first_content' => $req->fc,
                    'second_content' => $req->editsc,
                ]);
                Alert::success('Berhasil', 'Data banner berhasil diubah');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        } else {
            try {
                Banner::where('id', $req->id)->update([
                    'first_content' => $req->fc,
                    'second_content' => $req->editsc,
                ]);
                Alert::success('Berhasil', 'Data banner berhasil diubah');
            } catch (\Throwable $th) {
                Alert::error('Gagal', $th->getMessage());
            }
        }
        return redirect('/banner/home');
    }
}
