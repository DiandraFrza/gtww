<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Alert;
use App\Models\M_Karyawan;
use App\Models\M_Perusahaan;
use Hash;
use Session;

class AuthenticationController extends Controller
{
  //Login page
  public function loginPage()
  {
    $perusahaan = M_Perusahaan::where('status', '1')->first();
    Session::put('perusahaan', $perusahaan);
    $pageConfigs = ['bodyCustomClass' => 'bg-full-screen-image'];
    return view('pages.loginpage', ['pageConfigs' => $pageConfigs]);
  }
  //Register page
  public function registerPage()
  {
    $pageConfigs = ['bodyCustomClass' => 'bg-full-screen-image'];
    return view('pages.registerpage', ['pageConfigs' => $pageConfigs]);
  }

  public function doLogin(Request $req)
  {
    $req->validate([
      'uname' => 'required|max:20',
      'pass' => 'required'
    ], [
      'uname.required' => 'Username tidak boleh kosong',
      'uname.max' => 'Username tidak boleh melebihi 20 karakter',
      'pass.required' => 'Password tidak boleh kosong',
    ]);

    try {
      if (Auth::attempt(['username' => $req->uname, 'password' => $req->pass])) {        
        $pegawai = M_Karyawan::where('id', Auth::user()->id_karyawan)->first();
        Session::put('pegawai', $pegawai);
        Alert::success('Login Berhasil', 'selamat datang ' . Auth::user()->nama);
        return redirect()->intended('/dashboard');
      } else {
        Alert::error('Gagal', 'username / password salah');
        return redirect('/login');
      }
    } catch (Exception $e) {
      Alert::error('Gagal', $e->getMessage());
      return redirect('/login');
    }
  }

  public function doRegis(Request $req)
  {
    $req->validate([
      'nama' => 'required',
      'uname' => 'required|max:20',
      'pass' => 'required'
    ], [
      'nama.required' => 'Nama tidak boleh kosong',
      'uname.required' => 'Username tidak boleh kosong',
      'uname.max' => 'Username tidak boleh melebihi 20 karakter',
      'pass.required' => 'Password tidak boleh kosong',
    ]);

    try {
      User::create([
        'nama' => $req->nama,
        'username' => $req->uname,
        'password' => Hash::make($req->pass)
      ]);
      Alert::success('Berhasil', 'akun baru berhasil dibuat');
      return redirect('/login');
    } catch (Exception $e) {
      Alert::error('Gagal', $e->getMessage());
      return redirect('/register');
    }
  }

  function logout()
  {
    try {
      Auth::logout();
      Alert::success('Berhasil', 'anda berhasil keluar');
      return redirect('/login');
    } catch (Exception $e) {
      Alert::error('Gagal', 'logout gagal');
      return redirect()->back();
    }
  }

  function cekpass(Request $req)
  {
    $user = User::find($req->uid);
    if (Hash::check($req->password, $user->password)) {
      return response()->json(true);
    } else {
      return response()->json(false);
    }
  }

  function ubahpass(Request $req)
  {
    $user = Auth::user();
    if (Hash::check($req->oldpass, $user->password)) {
      User::where('id', $req->uid)->update([
        'password' => Hash::make($req->pass)
      ]);
      Alert::success('Berhasil', 'Password berhasil diubah, silahkan keluar dan login kembali')
        ->showConfirmButton(
          $btnText = '<a href="'.url('logout').'" style="color:#fff; font-weight:bold; text-decoration:none">Logout</a>', // here is class for link
          $btnColor = 'red',
        )->autoClose(false);
      return redirect()->back();
    } else {
      Alert::error('Gagal', 'Password Gagal diubah');
      return redirect()->back();
    }
  }

  function resetpass($param){
    $user = User::findOrFail($param);
    try {
      User::where('id', $param)->update([
        'password' => Hash::make('default')
      ]);
      Alert::success('Berhasil', 'Password user '.$user->nama.' berhasil direset');
      return redirect('/akses/menu');
    } catch (\Throwable $th) {
      Alert::error('Gagal', 'Password user '.$user->nama.' gagal direset');
      return redirect()->back();
    }
  }

  // //forget Password page
  // public function forgetPasswordPage(){
  //   $pageConfigs = ['bodyCustomClass'=> 'bg-full-screen-image'];
  //   return view('pages.auth-forgot-password',['pageConfigs' => $pageConfigs]);
  // }
  // //reset Password page
  // public function resetPasswordPage(){
  //   $pageConfigs = ['bodyCustomClass'=> 'bg-full-screen-image'];
  //   return view('pages.auth-reset-password',['pageConfigs' => $pageConfigs]);
  // }
  // //auth lock page
  // public function authLockPage(){
  //   $pageConfigs = ['bodyCustomClass'=> 'bg-full-screen-image'];
  //   return view('pages.auth-lock-screen',['pageConfigs' => $pageConfigs]);
  // }
}
