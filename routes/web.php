<?php

use App\Http\Controllers\AjaxRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterPemeriksaanController;
use App\Http\Controllers\MasterPendaftaranController;
use App\Http\Controllers\MasterUmumController;
use App\Http\Controllers\MasterDokterController;
use App\Http\Controllers\McuController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PendapatanController;
use App\Http\Controllers\HasilPenunjangController;
use App\Http\Middleware\Authenticate;
use App\Models\Pendaftaran;

Route::group(['middleware' => 'guest'], function () {
    Route::get('/', [AuthenticationController::class, 'loginpage']);
    Route::get('/login', [AuthenticationController::class, 'loginpage'])->name('loginpage');
    Route::get('/register', [AuthenticationController::class, 'registerpage'])->name('registerpage');
    Route::post('/do/login', [AuthenticationController::class, 'doLogin'])->name('dologin');
    Route::post('/do/regis', [AuthenticationController::class, 'doRegis'])->name('doregis');
});

Route::get('ajax_request/datatable_dokter', [AjaxRequestController::class, 'datatable_dokter']);
Route::get('ajax_request/update_dokter_elektromedis', [AjaxRequestController::class, 'update_dokter_elektromedis']);
Route::get('ajax/request/paket', [MasterPemeriksaanController::class, 'ajax_request_paket']);
Route::get('ajax/dokter/mcu', [McuController::class, 'ajaxDokterMcu'])->name('ajax.dokter.mcu');
Route::get('ajax/tabel/master/dokter', [MasterDokterController::class ,'tabelMasterDokter'])->name('ajax.tabel.master.dokter');
Route::get('ajax/data/karyawan', [MasterUmumController::class, 'ajaxDataKaryawan'])->name('ajax.data.karyawan');
Route::get('ajax/pendaftaran/mcu', [McuController::class, 'dataPendaftaran'])->name('pendaftaran.by.mcu');
Route::get('ajax/paket/by/event', [MasterPemeriksaanController::class, 'dataPaketByEvent']);
Route::get('ajax/event/paket', [MasterPemeriksaanController::class, 'dataEventPaket'])->name('event.by.tahun.perujuk');
Route::get('/hapus/pemeriksaan/pendaftaran', [PendaftaranController::class, 'hapusDetail'])->name('hapus.pemeriksaan.pendaftaran');
Route::get('/hapus/pembayaran/pendaftaran', [PendaftaranController::class, 'hapusBayar'])->name('hapus.pembayaran.pendaftaran');
Route::get('/hapus/detail/pendaftaran/by/idpendaftaran', [PendaftaranController::class, 'hapusDetailByIdPendaftaran'])->name('hapus.detail.pendaftaran.by.idpendaftaran');
Route::get('/ajax/cek/password', [AuthenticationController::class, 'cekpass'])->name('ajax.cek.pass');
Route::get('/data/penunjang/lab', [HasilPenunjangController::class, 'datahplab'])->name('data.hp.lab');
Route::get('/data/penunjang/radio', [HasilPenunjangController::class, 'datahpradio'])->name('data.hp.radio');
Route::get('/data/penunjang/elektro', [HasilPenunjangController::class, 'datahpelektro'])->name('data.hp.elektro');
Route::get('/data/penunjang/fisik', [HasilPenunjangController::class, 'datahpfisik'])->name('data.hp.fisik');
Route::get('/data/radio', [MasterPemeriksaanController::class, 'dataradio'])->name('data.master.radio');
// Route::get('/data/pendaftaran', [PendaftaranController::class, 'datapendaftaran'])->name('data.pendaftaran');
Route::get('/data/pendaftaran/{tanggal}', [PendaftaranController::class, 'filterpendaftaran']);
Route::get('/data/lab', [MasterPemeriksaanController::class, 'datalab'])->name('data.master.lab');
Route::get('/data/elektro', [MasterPemeriksaanController::class, 'dataelektro'])->name('data.master.elektro');
Route::get('/data/fisik', [MasterPemeriksaanController::class, 'datafisik'])->name('data.master.fisik');
Route::get('/data/paket', [MasterPemeriksaanController::class, 'datapaket'])->name('data.master.paket');
Route::get('/pemeriksaan/delete/detail/{id}', [MasterPemeriksaanController::class, 'hapusdetail']);
Route::get('/data/layanan/{jenis}', [MasterPemeriksaanController::class, 'datalayanan']);
Route::get('/tarif/layanan/{jenis}/{id}', [MasterPemeriksaanController::class, 'tariflayanan']);
Route::get('/data/paket/{tahun}/{perujuk}', [PendaftaranController::class, 'datapaket']);
Route::get('/ajax/paket/by/mcu', [McuController::class, 'paketByMcu'])->name('ajax.paketby.mcu');
Route::get('/paket/by/id/{id}', [PendaftaranController::class, 'paketbyid']);
Route::get('/data/perujuk', [MasterPendaftaranController::class, 'dataperujuk'])->name('data.master.perujuk');
Route::get('/data/jenis', [MasterPendaftaranController::class, 'datajenis'])->name('data.master.jenis');
Route::get('/data/bank', [MasterPendaftaranController::class, 'databank'])->name('data.master.bank');
Route::get('/get/bank', [MasterPendaftaranController::class, 'getdatabank']);
Route::get('/data/karyawan', [MasterUmumController::class, 'datakaryawan'])->name('data.master.karyawan');
Route::get('/data/unit', [MasterUmumController::class, 'dataunit'])->name('data.master.unit');
Route::get('/data/pengguna', [MasterUmumController::class, 'datapengguna'])->name('data.master.pengguna');
Route::get('/data/barang', [MasterUmumController::class, 'databarang'])->name('data.master.barang');
Route::get('ajax/request/mcu', [McuController::class, 'datamcu'])->name("ajax.request.mcu");
Route::get('ajax/request/detail/mcu', [McuController::class, 'datadetailmcu'])->name("ajax.request.detail.mcu");
Route::get('ajax/select/mcu', [McuController::class, 'selectmcu'])->name("ajax.select.mcu");
Route::get('ajax/select/mcu/pasien', [McuController::class, 'selectMcuPasien'])->name("ajax.select.mcu.pasien");
Route::get('ajax/request/barang', [MasterUmumController::class, 'editbarang'])->name("ajax.request.barang");
Route::get('ajax/request/jenis/barang', [MasterUmumController::class, 'editjenisbarang'])->name("ajax.request.jenis.barang");
Route::get('ajax/request/kakryawan', [MasterUmumController::class, 'editkaryawan'])->name("ajax.request.karyawan");
Route::get('ajax/request/jenis/perujuk', [MasterPendaftaranController::class, 'editjenisperujuk'])->name("ajax.request.jenis.perujuk");
Route::get('ajax/request/perujuk', [MasterPendaftaranController::class, 'editperujuk'])->name("ajax.request.perujuk");
Route::get('ajax/request/bank', [MasterPendaftaranController::class, 'editbank'])->name("ajax.request.bank");
Route::get('ajax/request/laboratorium', [MasterPemeriksaanController::class, 'editlab'])->name("ajax.request.master.lab");
Route::get('ajax/request/radiologi', [MasterPemeriksaanController::class, 'editradio'])->name("ajax.request.master.radio");
Route::get('ajax/request/elektromedis', [MasterPemeriksaanController::class, 'editelektro'])->name("ajax.request.master.elektro");
Route::get('ajax/request/fisik', [MasterPemeriksaanController::class, 'editfisik'])->name("ajax.request.master.fisik");
Route::get('/data/jenisbarang', [MasterUmumController::class, 'datajenisbarang'])->name('data.master.jenisbarang');
Route::get('/data/vendor', [MasterUmumController::class, 'datavendor'])->name('data.master.vendor');
Route::get('ajax/request/vendor', [MasterUmumController::class, 'editvendor'])->name("ajax.request.vendor");
Route::get('ajax/request/menu', [MasterUmumController::class, 'datamenu'])->name("ajax.request.menu");
Route::get('/data/pasien', [PendaftaranController::class, 'datapasien'])->name('data.pasien');
Route::get('/pasien/by/id/{param}', [PendaftaranController::class, 'pasienbyid'])->name('pasienbyid');
Route::post('/add/pasien', [PendaftaranController::class, 'addpasien'])->name('addpasien');
Route::get('/data/rekap/pemeriksaan', [PendapatanController::class, 'datarekappemeriksaan'])->name('ajax.rekap.pemeriksaan');
Route::get('/data/laporan/pemeriksaan', [PendapatanController::class, 'datalaporanpemeriksaan'])->name('ajax.laporan.pemeriksaan');
// Route::get('/data/jenis/bayar', [PendapatanController::class, 'datajenisbayar'])->name('data.jenis.bayar');
// Route::get('/data/jenis/bayar/{from}/{jf}/{jt}', [PendapatanController::class, 'filterjenisbayar']);
Route::get('/data/pendapatan/{from}/{jf}/{jt}', [PendapatanController::class, 'filterpendapatan']);
Route::get('/data/rekap/pendapatan/{bulan}/{tahun}', [PendapatanController::class, 'filterrekappendapatan']);
Route::get('/data/hasil/lab/{id}', [MasterPemeriksaanController::class, 'datahasillab']);
Route::get('/hapus/hasil/lab/{id}', [MasterPemeriksaanController::class, 'hapushasillab']);
Route::get('/data/hasil/radio/{id}', [MasterPemeriksaanController::class, 'datahasilradio']);
Route::get('/hapus/hasil/radio/{id}', [MasterPemeriksaanController::class, 'hapushasilradio']);
Route::get('/data/hasil/elektro/{id}', [MasterPemeriksaanController::class, 'datahasilelektro']);
Route::get('/hapus/hasil/elektro/{id}', [MasterPemeriksaanController::class, 'hapushasilelektro']);
Route::get('/data/hasil/fisik/{id}', [MasterPemeriksaanController::class, 'datahasilfisik']);
Route::get('/hapus/hasil/fisik/{id}', [MasterPemeriksaanController::class, 'hapushasilfisik']);
Route::get('/data/detail/pendaftaran/{id}', [PendaftaranController::class, 'datadetailpendaftaran']);
Route::get('/data/penunjang/lab/{id}', [HasilPenunjangController::class, 'datapenunjanglab']);
Route::get('/data/penunjang/radio/{id}', [HasilPenunjangController::class, 'datapenunjangradio']);
Route::get('/data/penunjang/elektro/{id}', [HasilPenunjangController::class, 'datapenunjangelektro']);
Route::get('/data/penunjang/fisik/{id}', [HasilPenunjangController::class, 'datapenunjangfisik']);
Route::get('ajax/select/master/dokter', [MasterDokterController::class, 'ajaxSelectMasterDokter'])->name('ajax.select.master.dokter');

Route::group(['middleware' => 'auth'], function () {
    Route::get('admin_pendaftaran', [PendaftaranController::class, 'admin_pendaftaran'])->name('admin_pendaftaran');

    Route::get('master/dokter', [MasterDokterController::class, 'index'])->name('master.dokter');
    Route::post('post/master/dokter', [MasterDokterController::class, 'postMasterDokter'])->name('post.master.dokter');
    Route::post('ubah/master/dokter', [MasterDokterController::class, 'ubahMasterDokter'])->name('ubah.master.dokter');
    Route::get('hapus/master/dokter', [MasterDokterController::class, 'hapusMasterDokter'])->name('hapus.master.dokter');

    Route::get('/dashboard', [DashboardController::class, 'dashboardpage'])->name('dashboard-ecommerce');
    Route::get('/hasil/lab', [HasilPenunjangController::class, 'hasillab'])->name('hasil.lab');
    Route::get('/hasil/radio', [HasilPenunjangController::class, 'hasilradio'])->name('hasil.radio');
    Route::get('/hasil/elektro', [HasilPenunjangController::class, 'hasilelektro'])->name('hasil.elektro');
    Route::get('/hasil/fisik', [HasilPenunjangController::class, 'hasilfisik'])->name('hasil.fisik');

    Route::post('/post/hasil/penunjang/lab', [HasilPenunjangController::class, 'savehplab'])->name('post.hp.lab');
    Route::post('/post/hasil/penunjang/radio', [HasilPenunjangController::class, 'savehpradio'])->name('post.hp.radio');
    Route::post('/post/hasil/penunjang/elektro', [HasilPenunjangController::class, 'savehpelektro'])->name('post.hp.elektro');
    Route::post('/post/hasil/penunjang/fisik', [HasilPenunjangController::class, 'savehpfisik'])->name('post.hp.fisik');

    Route::get('/cetak/hasil/penunjang/lab/{id}', [HasilPenunjangController::class, 'cetakhplab']);
    Route::get('/cetak/hasil/narkoba/{id}', [HasilPenunjangController::class, 'cetakNarkoba']);
    Route::get('/cetak/hasil/antigen/{id}', [HasilPenunjangController::class, 'cetakantigen']);
    Route::get('/cetak/hasil/pcr/{id}', [HasilPenunjangController::class, 'cetakpcr']);
    Route::get('/cetak/hasil/penunjang/radio/{id}', [HasilPenunjangController::class, 'cetakhpradio']);
    Route::get('/cetak/hasil/penunjang/elektro/{id}', [HasilPenunjangController::class, 'cetakhpelektro']);
    Route::get('/cetak/hasil/penunjang/fisik/{id}', [HasilPenunjangController::class, 'cetakhpfisik']);

    Route::get('/form/penunjang/lab/{id}', [HasilPenunjangController::class, 'formplab']);
    Route::get('/form/penunjang/radio/{id}', [HasilPenunjangController::class, 'formpradio']);
    Route::get('/form/penunjang/elektro/{id}', [HasilPenunjangController::class, 'formpelektro']);
    Route::get('/form/penunjang/fisik/{id}', [HasilPenunjangController::class, 'formpfisik']);

    Route::get('/lihat/pendaftaran/{id}', [PendaftaranController::class, 'detailpendaftaran']);
    Route::get('/batal/pendaftaran/{id}', [PendaftaranController::class, 'batalpendaftaran']);

    Route::get('/form/hasil/lab/{id}', [MasterPemeriksaanController::class, 'formhasillab']);
    Route::post('/post/hasil/lab', [MasterPemeriksaanController::class, 'posthasilmlab'])->name('post.hasil.mlab');

    Route::get('/form/hasil/radio/{id}', [MasterPemeriksaanController::class, 'formhasilradio']);
    Route::post('/post/hasil/radio', [MasterPemeriksaanController::class, 'posthasilmradio'])->name('post.hasil.mradio');

    Route::get('/form/hasil/elektro/{id}', [MasterPemeriksaanController::class, 'formhasilelektro']);
    Route::post('/post/hasil/elektro', [MasterPemeriksaanController::class, 'posthasilmelektro'])->name('post.hasil.melektro');

    Route::get('/form/hasil/fisik/{id}', [MasterPemeriksaanController::class, 'formhasilfisik']);
    Route::post('/post/hasil/fisik', [MasterPemeriksaanController::class, 'posthasilmfisik'])->name('post.hasil.mfisik');

    Route::get('/pemeriksaan/laboratorium', [MasterPemeriksaanController::class, 'mlab'])->name('mlab');
    Route::post('/save/pemeriksaan/laboratorium', [MasterPemeriksaanController::class, 'savemlab'])->name('savemlab');
    Route::post('/ubah/pemeriksaan/laboratorium', [MasterPemeriksaanController::class, 'ubahmlab'])->name('ubahmlab');
    Route::get('/hapus/master/laboratorium/{id}/{status}', [MasterPemeriksaanController::class, 'hapusmlab'])->name('hapusmlab');

    Route::get('/pemeriksaan/radiologi', [MasterPemeriksaanController::class, 'mradio'])->name('mradio');
    Route::post('/save/pemeriksaan/radiologi', [MasterPemeriksaanController::class, 'savemradio'])->name('savemradio');
    Route::post('/ubah/pemeriksaan/radiologi', [MasterPemeriksaanController::class, 'ubahmradio'])->name('ubahmradio');
    Route::get('/hapus/master/radiologi/{id}/{status}', [MasterPemeriksaanController::class, 'hapusmradio'])->name('hapusmradio');

    Route::get('/pemeriksaan/elektromedis', [MasterPemeriksaanController::class, 'melektro'])->name('melektro');
    Route::post('/save/pemeriksaan/elektromedis', [MasterPemeriksaanController::class, 'savemelektro'])->name('savemelektro');
    Route::post('/ubah/pemeriksaan/elektromedis', [MasterPemeriksaanController::class, 'ubahmelektro'])->name('ubahmelektro');
    Route::get('/hapus/master/elektromedis/{id}/{status}', [MasterPemeriksaanController::class, 'hapusmelektro'])->name('hapusmelektro');

    Route::get('/pemeriksaan/fisik', [MasterPemeriksaanController::class, 'mfisik'])->name('mfisik');
    Route::post('/save/pemeriksaan/fisik', [MasterPemeriksaanController::class, 'savemfisik'])->name('savemfisik');
    Route::post('/ubah/pemeriksaan/fisik', [MasterPemeriksaanController::class, 'ubahmfisik'])->name('ubahmfisik');
    Route::get('/hapus/master/fisik/{id}/{status}', [MasterPemeriksaanController::class, 'hapusmfisik'])->name('hapusmfisik');

    Route::get('/pemeriksaan/paket/tarif', [MasterPemeriksaanController::class, 'mtpaket'])->name('mtpaket');
    Route::get('/pemeriksaan/paket/tarif/form', [MasterPemeriksaanController::class, 'formmtpaket'])->name('formmtpaket');
    Route::post('/save/pemeriksaan/paket/tarif', [MasterPemeriksaanController::class, 'savemtpaket'])->name('savemtpaket');
    Route::get('/pemeriksaan/paket/tarif/edit/{id}', [MasterPemeriksaanController::class, 'editmtpaket']);
    Route::post('ubah/pemeriksaan/paket/tarif', [MasterPemeriksaanController::class, 'ubahmtpaket'])->name('ubahmtpaket');
    Route::get('/hapus/master/paket/tarif/{id}/{status}', [MasterPemeriksaanController::class, 'hapusmtpaket'])->name('hapusmtpaket');

    Route::get('/pendaftaran/jenis', [MasterPendaftaranController::class, 'mjenis'])->name('mjenis');
    Route::post('/save/pendaftaran/jenis', [MasterPendaftaranController::class, 'savemjenis'])->name('savemjenis');
    Route::post('/ubah/pendaftaran/jenis', [MasterPendaftaranController::class, 'ubahmjenis'])->name('ubahmjenis');
    Route::get('/hapus/pendaftaran/jenis/{id}/{status}', [MasterPendaftaranController::class, 'hapusmjenis'])->name('hapusmjenis');

    Route::get('/pendaftaran/perujuk', [MasterPendaftaranController::class, 'mperujuk'])->name('mperujuk');
    Route::post('/save/pendaftaran/perujuk', [MasterPendaftaranController::class, 'savemperujuk'])->name('savemperujuk');
    Route::post('/ubah/pendaftaran/perujuk', [MasterPendaftaranController::class, 'ubahmperujuk'])->name('ubahmperujuk');
    Route::get('/hapus/pendaftaran/perujuk/{id}/{status}', [MasterPendaftaranController::class, 'hapusmperujuk'])->name('hapusmperujuk');

    Route::get('/pendaftaran/bank', [MasterPendaftaranController::class, 'mbank'])->name('mbank');
    Route::post('/save/pendaftaran/bank', [MasterPendaftaranController::class, 'savembank'])->name('savembank');
    Route::post('/ubah/pendaftaran/bank', [MasterPendaftaranController::class, 'ubahmbank'])->name('ubahmbank');
    Route::get('/hapus/pendaftaran/bank/{id}/{status}', [MasterPendaftaranController::class, 'hapusmbank'])->name('hapusmbank');

    Route::get('/umum/perusahaan', [MasterUmumController::class, 'mperusahaan'])->name('mperusahaan');
    Route::post('/save/umum/perusahaan', [MasterUmumController::class, 'savemperusahaan'])->name('savemperusahaan');
    Route::post('/ubah/umum/perusahaan', [MasterUmumController::class, 'ubahmperusahaan'])->name('ubahmperusahaan');
    Route::get('/hapus/umum/perusahaan', [MasterUmumController::class, 'hapusmperusahaan'])->name('hapusmperusahaan');

    Route::get('/umum/unit', [MasterUmumController::class, 'munit'])->name('munit');
    Route::get('/umum/hapusmunit/{id}/{status}', [MasterUmumController::class, 'hapusmunit'])->name('hapusmunit');
    Route::post('/save/umum/unit', [MasterUmumController::class, 'savemunit'])->name('savemunit');
    Route::post('/ubah/umum/unit', [MasterUmumController::class, 'ubahmunit'])->name('ubahmunit');

    Route::get('/umum/karyawan', [MasterUmumController::class, 'mkaryawan'])->name('mkaryawan');
    Route::post('/save/umum/karyawan', [MasterUmumController::class, 'savemkaryawan'])->name('savemkaryawan');
    Route::post('/ubah/umum/karyawan', [MasterUmumController::class, 'ubahmkaryawan'])->name('ubahmkaryawan');
    Route::get('/hapus/umum/karyawan/{id}/{status}', [MasterUmumController::class, 'hapusmkaryawan'])->name('hapusmkaryawan');
    Route::get('/cari/umum/karyawan', [MasterUmumController::class, 'carimkaryawan'])->name('carimkaryawan');

    Route::get('/umum/pengguna', [MasterUmumController::class, 'mpengguna'])->name('mpengguna');

    Route::get('/umum/barang', [MasterUmumController::class, 'mbarang'])->name('mbarang');
    Route::post('/save/umum/barang', [MasterUmumController::class, 'savembarang'])->name('savembarang');
    Route::post('/ubah/umum/barang', [MasterUmumController::class, 'ubahmbarang'])->name('ubahmbarang');
    Route::get('/hapus/umum/barang/{id}/{status}', [MasterUmumController::class, 'hapusmbarang'])->name('hapusmbarang');
    Route::get('/cari/umum/barang', [MasterUmumController::class, 'carimbarang'])->name('carimbarang');

    Route::get('/umum/jenisbarang', [MasterUmumController::class, 'mjenisbarang'])->name('mjenisbarang');
    Route::post('/save/umum/jenisbarang', [MasterUmumController::class, 'savemjenisbarang'])->name('savemjenisbarang');
    Route::post('/ubah/umum/jenisbarang', [MasterUmumController::class, 'ubahmjenisbarang'])->name('ubahmjenisbarang');
    Route::get('/hapus/umum/jenisbarang/{id}/{status}', [MasterUmumController::class, 'hapusmjenisbarang'])->name('hapusmjenisbarang');
    Route::get('/cari/umum/jenisbarang', [MasterUmumController::class, 'carimjenisbarang'])->name('carimjenisbarang');

    Route::get('/umum/vendor', [MasterUmumController::class, 'mvendor'])->name('mvendor');
    Route::post('/save/umum/vendor', [MasterUmumController::class, 'savemvendor'])->name('savemvendor');
    Route::post('/ubah/umum/vendor', [MasterUmumController::class, 'ubahmvendor'])->name('ubahmvendor');
    Route::get('/hapus/umum/vendor/{id}/{status}', [MasterUmumController::class, 'hapusmvendor'])->name('hapusmvendor');
    Route::get('/cari/umum/vendor', [MasterUmumController::class, 'carimvendor'])->name('carimvendor');

    Route::get('/pendaftaran/pasien', [PendaftaranController::class, 'listpasien'])->name('listpasien');
    Route::get('/form/tambah/pasien', [PendaftaranController::class, 'formpasien'])->name('form.tambah.pasien');
    Route::post('/save/pendaftaran/pasien', [PendaftaranController::class, 'savepasien'])->name('savepasien');
    Route::get('/form/ubah/pasien/{id}', [PendaftaranController::class, 'formubahpasien']);
    Route::post('/ubah/pasien', [PendaftaranController::class, 'ubahpasien'])->name('ubahpasien');

    Route::get('/form/foto/pasien', [PendaftaranController::class, 'formFoto'])->name('form.foto.pasien');
    Route::post('/save/foto/pasien', [PendaftaranController::class, 'savefoto'])->name('save.foto.pasien');

    Route::get('/pendaftaran/form', [PendaftaranController::class, 'formpendaftaran'])->name('pendaftaran');
    Route::get('/edit/pendaftaran/{id}', [PendaftaranController::class, 'formeditpendaftaran']);
    Route::post('/post/edit/pendaftaran', [PendaftaranController::class, 'posteditpendaftaran'])->name('post.edit.pendaftaran');
    Route::post('/save/pendaftaran', [PendaftaranController::class, 'savependaftaran'])->name('savependaftaran');

    Route::get('/cetak/kwitansi/{id}', [PendaftaranController::class, 'cetakkwitansi'])->name('cetakkwitansi');
    Route::get('/cetak/kartu/kontrol/{id}', [PendaftaranController::class, 'cetakkk'])->name('cetakkk');

    Route::get('/pendaftaran', [PendaftaranController::class, 'listpendaftaran'])->name('listpendaftaran');

    Route::get('/pendapatan', [PendapatanController::class, 'index'])->name('pendapatan');
    Route::post('/export/pendapatan', [PendapatanController::class, 'export'])->name('exportpendapatan');

    Route::get('/rekap/pendapatan', [PendapatanController::class, 'rekappendapatan'])->name('rekap.pendapatan');
    Route::post('/export/rekap/pendapatan', [PendapatanController::class, 'exportrekap'])->name('export.rekap.pendapatan');
    
    Route::get('/rekap/pemeriksaan', [PendapatanController::class, 'rekappemeriksaan'])->name('rekap.pemeriksaan');
    Route::post('/export/rekap/pemeriksaan', [PendapatanController::class, 'exportrekappemeriksaan'])->name('export.rekap.pemeriksaan');

    Route::get('/laporan/pemeriksaan', [PendapatanController::class, 'laporanpemeriksaan'])->name('laporan.pemeriksaan');
    Route::post('/export/laporan/pemeriksaan', [PendapatanController::class, 'exportlaporanpemeriksaan'])->name('export.laporan.pemeriksaan');

    Route::get('/akses/menu', [MasterUmumController::class, 'aksesmenu'])->name('aksesmenu');
    Route::post('/save/akses/menu', [MasterUmumController::class, 'saveaksesmenu'])->name('save.aksesmenu');

    Route::post('/post/ubah/pass', [AuthenticationController::class, 'ubahpass'])->name('post.ubah.pass');
    Route::get('/reset/pass/{id}', [AuthenticationController::class, 'resetpass']);

    Route::get('/banner/home', [MasterUmumController::class, 'bannerhome'])->name('banner.home');
    Route::post('/post/banner', [MasterUmumController::class, 'savebanner'])->name('post.banner');
    Route::post('/post/ubah/banner', [MasterUmumController::class, 'ubahbanner'])->name('post.ubah.banner');

    Route::get('/cetak/label/lab/{id}', [PendaftaranController::class, 'cetaklabellab']);
    Route::get('/cetak/label/non/lab/{id}', [PendaftaranController::class, 'cetaklabelnonlab']);

    Route::get('/mcu', [McuController::class, 'index'])->name('list.mcu');
    Route::get('/hasil/mcu', [McuController::class, 'listHasilMcu'])->name('list.hasil.mcu');
    Route::post('/save/mcu', [McuController::class, 'savemcu'])->name('save.mcu');
    Route::post('/ubah/mcu', [McuController::class, 'ubahmcu'])->name('ubah.mcu');
    Route::get('/detail/mcu', [McuController::class, 'detailmcu'])->name('detail.mcu');
    Route::get('/list/pasien/mcu', [McuController::class, 'listPasienMcu'])->name('list.pasien.mcu');
    Route::get('/form/pasien/mcu', [McuController::class, 'formpasien'])->name('form.pasien.mcu');
    Route::get('/edit/pasien/mcu', [McuController::class, 'formeditpasien'])->name('edit.pasien.mcu');
    Route::post('/save/pasien/mcu', [McuController::class, 'savepasien'])->name('save.pasien.mcu');
    Route::post('/ubah/pasien/mcu', [McuController::class, 'ubahpasien'])->name('ubah.pasien.mcu');
    Route::get('/hapus/pasien/mcu', [McuController::class, 'hapuspasien'])->name('hapus.pasien.mcu');
    Route::post('/pasien/mcu/daftar', [McuController::class, 'postPendaftaran'])->name('pasien.mcu.daftar');
    Route::post('import/hasil/mcu', [McuController::class,'importHasilMcu'])->name('import.hasil.mcu');
    Route::get('save/pdf/hasil/mcu', [McuController::class, 'pdfHasilMcu'])->name('pdf.hasil.mcu');

    Route::post('/import/pasien', [McuController::class, 'importpasien'])->name('import.pasien');
    Route::get('download/template/import/pasien/mcu', [McuController::class, 'downloadtemplate']);
    Route::get('/download/peserta/mcu', [McuController::class, 'downloadPesertaMcu'])->name('download.xls.laporan.pasien.mcu');
    Route::post('prepare/xls/file/pendaftaran/mcu', [McuController::class, 'prepareXlsFilePendaftaranMCU'])->name('prepare.xls.file.pendaftaran.mcu');
    Route::post('write/xls/file/pendaftaran/mcu', [McuController::class, 'writeXlsFilePendaftaranMCU'])->name('write.xls.file.pendaftaran.mcu');
    Route::get('download/xls/file/pendaftaran/mcu', [McuController::class, 'downloadXlsFilePendaftaranMCU'])->name('download.xls.file.pendaftaran.mcu');

    Route::get('setting/ttd', [MasterUmumController::class, 'settingTTD'])->name('setting.ttd');
    Route::get('/cari/setting/ttd', [MasterUmumController::class, 'cariSettingTTD'])->name('carittdkaryawan');
    Route::post('post/dokter/pj', [MasterUmumController::class, 'postDokterPJ'])->name('post.dokterpj');

    Route::get('/logout', [AuthenticationController::class, 'logout'])->name('logout');
});
