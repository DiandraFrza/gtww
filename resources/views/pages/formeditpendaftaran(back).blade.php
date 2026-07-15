@extends('layouts.contentLayoutMaster')
{{-- title --}}
@if(Session::has('perusahaan'))
@section('title', Session::get('perusahaan')->nama)
@endif

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Ubah Pendaftaran</h4>
                </div>
                @if(Session::has('gagal'))
                <div class="alert alert-danger text-center">{{Session::get('gagal')}}</div>
                @endif
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="list-style-type: none;" class="pt-1">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                <div class="card-body">
                    <div class="modal fade" id="search" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-xl" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Data Pasien</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body table-responsive">
                                    <table id="pasien" class="table table-striped" style="text-align: center;">
                                        <thead>
                                            <th>No. RM</th>
                                            <th>KTP</th>
                                            <th>Nama</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Alamat</th>
                                            <th>Action</th>
                                        </thead>
                                    </table>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="add" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tambah Pasien</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" id="mform">
                                    <p style="color: red;">Note : jika tidak ada / kosong isi dengan (-)</p>
                                    <p style="color: red;">Khusus nomor telepon dan hp jika tidak ada / kosong tidak perlu diisi</p>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">NIK</label>
                                        <input type="number" class="form-control" id="mktp" placeholder="Masukkan nomor induk KTP">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Sebutan</label>
                                        <select id="msebutan" class="form-control" required>
                                            <option value="">--Select Here--</option>
                                            <option value="Tuan">Tuan</option>
                                            <option value="Nyonya">Nyonya</option>
                                            <option value="Sdr">Sdr</option>
                                            <option value="Sdri">Sdri</option>
                                            <option value="By">By</option>
                                            <option value="An">An</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Nama</label>
                                        <input type="text" class="form-control" id="mnama" placeholder="Masukkan nama pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Jenis Kelamin</label>
                                        <select id="mjk" class="form-control" required>
                                            <option value="">--Select Here--</option>
                                            <option value="L">Laki-Laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Tempat Lahir</label>
                                        <input type="text" class="form-control" id="mtempat_lahir" placeholder="Masukkan tempat lahir">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Tanggal Lahir</label>
                                        <!-- <input type="text" class="form-control" id="mtgllahir" onchange="countage()" placeholder="Pilih tanggal lahir"> -->
                                        <fieldset class="form-group position-relative has-icon-left">
                                            <input type="text" id="mtgllahir" class="form-control tanggal" placeholder="Select Date" onchange="countage()">
                                            <div class="form-control-position">
                                                <i class='bx bx-calendar'></i>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Umur</label>
                                        <input type="number" id="musia" min="0" class="form-control" placeholder="Masukkan umur pasien" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
                                        <input type="text" class="form-control" id="malamat" placeholder="Masukkan alamat pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Provinsi</label>
                                        <select id="mprov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Kota</label>
                                        <select id="mkota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Kecamatan</label>
                                        <select id="mkec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Kelurahan</label>
                                        <select id="mkel" style="width: 100%;" class="form-control js-example-basic-single">
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Telepon</label>
                                        <input type="number" class="form-control" id="mtelp" min="0" placeholder="Masukkan nomor telepon pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">No. HP</label>
                                        <input type="number" class="form-control" id="mhp" min="0" placeholder="Masukkan nomor hp pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Email</label>
                                        <input type="email" class="form-control" id="memail" placeholder="Masukkan email pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Pekerjaan</label>
                                        <input type="text" class="form-control" id="mpekerjaan" placeholder="Masukkan pekerjaan pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Pendidikan</label>
                                        <select id="mpendidikan" style="width: 100%;" class="form-control js-example-basic-single">
                                            <option value="">--Select Here--</option>
                                            <option value="SD">SD</option>
                                            <option value="SMP">SMP</option>
                                            <option value="SMA">SMA</option>
                                            <option value="S1">S1</option>
                                            <option value="S2">S2</option>
                                            <option value="S3">S3</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Agama</label>
                                        <select id="magama" style="width: 100%;" class="form-control js-example-basic-single">
                                            <option value="">--Select Here--</option>
                                            <option value="Hindu">Hindu</option>
                                            <option value="Katolik">Katolik</option>
                                            <option value="Islam">Islam</option>
                                            <option value="Budha">Budha</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Istri</label>
                                        <input type="text" class="form-control" id="mistri" placeholder="Masukkan nama istri pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Suami</label>
                                        <input type="text" class="form-control" id="msuami" placeholder="Masukkan nama suami pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Ayah</label>
                                        <input type="text" class="form-control" id="mayah" placeholder="Masukkan nama ayah pasien">
                                    </div>
                                    <div class="form-group">
                                        <label class="text-bold-600" for="exampleInputEmail1">Ibu</label>
                                        <input type="text" class="form-control" id="mibu" placeholder="Masukkan nama ibu pasien">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" id="msubmit" class="btn btn-primary" onclick="addPasien()">Save changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form class="row" action="{{ route('post.edit.pendaftaran') }}" method="post">
                        @csrf
                        <input type="hidden" name="id_pendaftaran" value="{{$pendaftaran->id}}">
                        <input type="hidden" name="pemeriksaan" id="pemeriksaan">
                        <input type="hidden" name="pembayaran" id="pembayaran">
                        <div class="col-lg-4">
                            <!-- <div class="form-group">
                                <label for="">No. Registrasi</label>
                                <input type="number" name="noregis" class="form-control" required>
                            </div> -->
                            <div class="form-group">
                                <label for="">Tanggal</label>
                                <!-- <input type="text" id="tanggal" name="tanggal" required class="form-control tanggal"> -->
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" id="tanggal" value="{{ date('d-m-Y', strtotime($pendaftaran->tanggal)) }}" class="form-control tanggal" name="tanggal" placeholder="Select Date" required>
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label for="">No. Telepon</label>
                                <input type="text" value="{{$pendaftaran->telp}}" id="telp" name="telp" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Usia</label>
                                <input type="number" value="{{$pendaftaran->usia}}" id="usia" name="usia" class="form-control" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">No. RM</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="{{$pendaftaran->norm}}" id="nrm" name="norm" placeholder="No. RM" readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#search"><i class="fa fa-user"></i></button>
                                        <button class="btn btn-primary" style="border-bottom-right-radius: 5px; border-top-right-radius: 5px;" type="button" data-toggle="modal" data-target="#add"><i class="fa fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Kelamin</label>
                                <input name="jk" id="jk" value="@if($pendaftaran->jk == 'L'){{'Laki-Laki'}}@else{{'Perempuan'}}@endif" class="form-control" required readonly />
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input type="text" id="alamat" value="{{$pendaftaran->alamat}}" required name="alamat" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Nama Pasien</label>
                                <input type="text" id="nama" name="nama" value="{{$pendaftaran->pasien}}" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <!-- <label for="">Operator</label> -->
                                <label for="">Tanggal Lahir</label>
                                <!-- <input type="date " id="tgllahir" required name="tanggal_lahir" class="form-control" readonly> -->
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" value="{{ date('d-m-Y', strtotime($pendaftaran->tanggal_lahir)) }}" readonly class="form-control" id="tanggallahir" name="tanggal_lahir" readonly placeholder="Select Date" required>
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                                <input type="hidden" name="operator" required value="{{Auth::user()->nama}}" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Perujuk</label>
                                <select name="perujuk" id="perujuk" required class="form-control js-example-basic-single">
                                    <option value="">--Select Here--</option>
                                    @foreach($perujuk as $p)
                                    <option value="{{$p->id}}" @if($pendaftaran->id_perujuk == $p->id){{'selected'}}@endif>{{$p->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <hr>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Sub Total</label>
                                <input type="text" value="{{number_format($pendaftaran->subtotal,0,'.',',')}}" name="subtotal" id="subtotal" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Bayar</label>
                                <input type="text" value="{{number_format($pendaftaran->bayar,0,'.',',')}}" name="bayar" id="bayar" class="form-control" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Diskon</label>
                                <input type="text" value="{{number_format($pendaftaran->diskon,0,'.',',')}}" name="diskon" id="diskon" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Sisa</label>
                                <input type="text" value="{{number_format($pendaftaran->sisa,0,'.',',')}}" name="sisa" id="sisa" class="form-control" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Total</label>
                                <input type="text" value="{{number_format($pendaftaran->total,0,'.',',')}}" name="total" id="total" class="form-control" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">status</label>
                                <input type="text" value="{{$pendaftaran->status}}" class="form-control" name="status" id="status" required readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <hr>
                            </div>
                            <div class="col-lg-12">
                                <nav>
                                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                        <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Input Pemeriksaan</button>
                                        <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Input Pembayaran</button>
                                    </div>
                                </nav>
                                <div class="tab-content" id="nav-tabContent">
                                    <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                        <!-- <p>Form Pemeriksaan</p> -->
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped" style="text-align: center;">
                                                        <thead id="headshow">
                                                            <th>No</th>
                                                            <th>Jenis Layanan</th>
                                                            <th>Nama Layanan</th>
                                                            <th>Tarif</th>
                                                            <th>Diskon</th>
                                                            <th>Sub Total</th>
                                                        </thead>
                                                        <tbody id="show"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead class="text-center">
                                                            <!-- <th>No. Kwitansi</th> -->
                                                            <th>Tanggal Bayar</th>
                                                            <th>Jenis Bayar</th>
                                                            <th>Bank</th>
                                                            <th>No. Referensi</th>
                                                            <th>Nilai</th>
                                                        </thead>
                                                        <tbody id="showbayar" class="text-center"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 pt-2" style="text-align: right;" onclick="setpp()">
                                <button type="submit" onclick="return confirm('Sudah yakin data sudah benar ?')" class="btn btn-primary btn-lg" style="width: 200px;">Simpan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Tooltip validations end -->
@endsection

{{-- page scripts --}}
@section('page-scripts')
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script src="{{ asset('js/cleave.min.js') }}"></script>
<script>
    var cleave = new Cleave('#tarif', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });

    var cleave = new Cleave('#disrp', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });

    var cleave = new Cleave('#sub', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });

    var cleave = new Cleave('#subtotal', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
    var cleave = new Cleave('#total', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });

    var cleave = new Cleave('#bayar', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
    var cleave = new Cleave('#sisa', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
    var cleave = new Cleave('#nilai', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
</script>
<script>
    var opt = '<option value="">--Select Here--</option>';
    var pemeriksaan = [];
    var pembayaran = [];

    function setpp() {
        document.getElementById('pemeriksaan').value = JSON.stringify(pemeriksaan);
        document.getElementById('pembayaran').value = JSON.stringify(pembayaran);
    }

    function ubahtgl(param) {
        var t = param.split('-');
        return t[2] + '-' + t[1] + '-' + t[0];
    }

    function opsiJB(param) {
        if (param == 'Tunai') {
            return '<option value="Tunai" selected>Tunai</option>' +
                '<option value="Transfer">Transfer Bank</option>' +
                '<option value="Piutang">Piutang</option>' +
                '<option value="Debit">Kartu Debit</option>' +
                '<option value="Credit">Kartu Credit</option>';
        } else if (param == "Transfer") {
            return '<option value="Tunai">Tunai</option>' +
                '<option value="Transfer" selected>Transfer Bank</option>' +
                '<option value="Piutang">Piutang</option>' +
                '<option value="Debit">Kartu Debit</option>' +
                '<option value="Credit">Kartu Credit</option>';
        } else if (param == "Piutang") {
            return '<option value="Tunai">Tunai</option>' +
                '<option value="Transfer">Transfer Bank</option>' +
                '<option value="Piutang" selected>Piutang</option>' +
                '<option value="Debit">Kartu Debit</option>' +
                '<option value="Credit">Kartu Credit</option>';
        } else if (param == 'Debit') {
            return '<option value="Tunai">Tunai</option>' +
                '<option value="Transfer">Transfer Bank</option>' +
                '<option value="Piutang">Piutang</option>' +
                '<option value="Debit" selected>Kartu Debit</option>' +
                '<option value="Credit">Kartu Credit</option>';
        } else if (param == 'Credit') {
            return '<option value="Tunai">Tunai</option>' +
                '<option value="Transfer">Transfer Bank</option>' +
                '<option value="Piutang">Piutang</option>' +
                '<option value="Debit">Kartu Debit</option>' +
                '<option value="Credit" selected>Kartu Credit</option>';
        }
    }

    function setBayar(param, index) {
        pembayaran[index].nilai = param;
        setHead();
    }

    function setRef(param, index) {
        pembayaran[index].referensi = param;
    }

    function setBank(param, index) {
        pembayaran[index].bank = param;
    }

    function setjb(param, index) {
        pembayaran[index].jenis_bayar = param;
    }

    function setTglByr(param, index) {
        pembayaran[index].tanggal_bayar = param;
    }

    function showbayar() {
        var ins = '';
        for (let i = 0; i < pembayaran.length; i++) {
            ins += '<tr>' +
                '<td><input onblur="setTglByr(this.value, ' + i + ')" type="date" class="form-control" value="' + pembayaran[i].tanggal_bayar + '"/></td>' +
                '<td><select onchange="setjb(this.value, ' + i + ')" style="width:150px" class="form-control">' + opsiJB(pembayaran[i].jenis_bayar) + '</select></td>' +
                '<td><input onblur="setBank(this.value, ' + i + ')" type="text" class="form-control" value="' + pembayaran[i].bank + '" /></td>' +
                '<td><input onblur="setRef(this.value, ' + i + ')" type="text" class="form-control" value="' + pembayaran[i].referensi + '" /></td>' +
                '<td><input onblur="setBayar(this.value, ' + i + ')" class="form-control" type="number" min="0" value="' + pembayaran[i].nilai + '"></td>' +
                '</tr>';
        }
        $('#showbayar').html(ins);
    }

    function setSisa(param) {
        if ($('#total').val() == 0 || $('#total').val() == "") {
            alert('Tagihan masih kosong');
            document.getElementById('bayar').value = "";
        } else {
            document.getElementById('bayar').value = param.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            var sisa = document.getElementById('total').value.replaceAll(",", "") - param;
            document.getElementById('sisa').value = sisa.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            if (sisa > 0) {
                document.getElementById('status').value = "Belum Lunas";
                document.getElementById('nilai').value = sisa.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } else {
                document.getElementById('status').value = "Lunas";
            }
        }
    }

    function cekSelect(param) {
        if (param == "Laboratorium") {
            return '<option value="Laboratorium" selected>Laboratorium</option>' +
                '<option value="Radiologi">Radiologi</option>' +
                '<option value="Elektromedis">Elektromedis</option>' +
                '<option value="Fisik">Fisik</option>';
        } else if (param == "Radiologi") {
            return '<option value="Laboratorium">Laboratorium</option>' +
                '<option value="Radiologi" selected>Radiologi</option>' +
                '<option value="Elektromedis">Elektromedis</option>' +
                '<option value="Fisik">Fisik</option>';
        } else if (param == "Elektromedis") {
            return '<option value="Laboratorium">Laboratorium</option>' +
                '<option value="Radiologi">Radiologi</option>' +
                '<option value="Elektromedis" selected>Elektromedis</option>' +
                '<option value="Fisik">Fisik</option>';
        } else if (param == "Fisik") {
            return '<option value="Laboratorium">Laboratorium</option>' +
                '<option value="Radiologi">Radiologi</option>' +
                '<option value="Elektromedis">Elektromedis</option>' +
                '<option value="Fisik" selected>Fisik</option>';
        }
    }

    function setLayanan(param, index) {
        pemeriksaan[index].layanan = $('#lay' + index + ' :selected').text();
        $.ajax({
            url: '../../tarif/layanan/' + $('#pem' + index).val() + '/' + param,
            success: function(result) {
                var hasil = JSON.parse(result);
                pemeriksaan[index].tarif = hasil[0].tarif;
                pemeriksaan[index].sub = hasil[0].tarif;
                console.log(hasil);
                console.log(pemeriksaan[index].tarif);
                $('#sub' + index).val(pemeriksaan[index].tarif);
                $('#trf' + index).html(pemeriksaan[index].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                $('#dsc' + index).html(0);
                setHead();
            }
        });
    }

    function ubahDsc(param, index) {
        pemeriksaan[index].diskon = param;
        pemeriksaan[index].sub = (pemeriksaan[index].tarif-pemeriksaan[index].diskon);
        $('#sub'+index).val(pemeriksaan[index].sub);
        setHead();
    }

    function show() {
        var tot = 0;
        var sub = 0;
        var ins = '';
        var diskon = 0;
        var count = 0;
        for (let i = 0; i < pemeriksaan.length; i++) {
            var jns = '<select class="form-control" id="pem' + i + '" onchange="getLayanan(this.value,' + i + ')">' +
                cekSelect(pemeriksaan[i].jenis);
            '</select>';

            var lay = '<select class="form-control" id="lay' + i + '" onchange="setLayanan(this.value,' + i + ')">' +
                '<option>' + pemeriksaan[i].layanan + '</option>' +
                '</select>';

            pemeriksaan[i].diskon = (pemeriksaan[i].tarif - pemeriksaan[i].sub);

            ins += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + jns + '</td>' +
                '<td>' + lay + '</td>' +
                '<td id="trf' + i + '">' + pemeriksaan[i].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td><input id="dsc' + i + '" type="number" min="0" onblur="ubahDsc(this.value,' + i + ')" value="' + (pemeriksaan[i].diskon) + '" class="money form-control"/></td>' +
                '<td><input id="sub' + i + '" type="number" min="0" onblur="ubahSub(this.value,' + i + ')" value="' + pemeriksaan[i].sub + '" class="money form-control"/></td>' +
                '</tr>';
            count++;
            diskon += parseInt(pemeriksaan[i].diskon);
            tot += parseInt(pemeriksaan[i].tarif);
            sub += parseInt(pemeriksaan[i].sub);
        }
        $('#subtotal').val(tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#diskon').val(diskon.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#total').val((tot - diskon).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#show').html(ins);
    }

    function ubahSub(param, index) {
        pemeriksaan[index].sub = param;
        pemeriksaan[index].diskon = (pemeriksaan[index].tarif-param);
        $('#dsc'+index).val(pemeriksaan[index].diskon);
        console.log(pemeriksaan);
        setHead();
    }

    function setHead() {
        var tot = 0;
        var sub = 0;
        var diskon = 0;
        var bayar = 0;
        for (let i = 0; i < pemeriksaan.length; i++) {
            tot += parseInt(pemeriksaan[i].tarif);
            sub += parseInt(pemeriksaan[i].sub);
            diskon += parseInt(pemeriksaan[i].diskon);
        }
        for (let j = 0; j < pembayaran.length; j++) {
            bayar += parseInt(pembayaran[j].nilai);
        }
        $('#subtotal').val(tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#diskon').val(diskon.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#total').val((tot - diskon).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#bayar').val(bayar.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#sisa').val(((tot - diskon) - bayar).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        if (((tot - diskon) - bayar) <= 0) {
            $('#status').val('Lunas');
        } else {
            $('#status').val('Belum Lunas');
        }
    }

    function getCity(param) {
        var prov = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kota?id_provinsi=" + prov[0],
            success: function(result) {
                var hasil = result.kota_kabupaten;
                var ins = '';
                ins += opt;
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#mkota').html(ins);
            }
        });
    }

    function getLayanan(param, index) {
        var htmllayanan = '';
        pemeriksaan[index].jenis = param;
        $.ajax({
            url: "../../data/layanan/" + param,
            success: function(result) {
                var hasil = JSON.parse(result);
                if (hasil.length < 1) {
                    pemeriksaan[index].tarif = 0;
                    pemeriksaan[index].sub = 0;
                    pemeriksaan[index].diskon = 0;
                    $('#dsc' + index).val(0);
                } else {
                    pemeriksaan[index].jenis = param;
                    pemeriksaan[index].tarif = hasil[0].tarif;
                    pemeriksaan[index].sub = hasil[0].tarif;
                    pemeriksaan[index].diskon = 0;
                    $('#dsc' + index).val(0);
                }
                console.log(hasil);
                for (let i = 0; i < hasil.length; i++) {
                    htmllayanan += '<option value="' + hasil[i].id + '">' + hasil[i].nama + '</option>';
                }
                $('#lay' + index).html(htmllayanan);
                $('#sub' + index).val(pemeriksaan[index].tarif);
                $('#trf' + index).html(pemeriksaan[index].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                setHead();
            }
        });
    }

    function getTarif(param) {
        if ($('#layanan').val() != "") {
            $.ajax({
                url: "../tarif/layanan/" + $('#jenis').val() + "/" + param,
                success: function(result) {
                    var hasil = JSON.parse(result);
                    console.log(hasil);
                    $('#tarif').val(hasil[0].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                    $('#sub').val(hasil[0].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                }
            });
        } else {
            $('#tarif').val('');
            $('#sub').val('');
        }
    }

    function getKec(param) {
        var kota = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kecamatan?id_kota=" + kota[0],
            success: function(result) {
                var hasil = result.kecamatan;
                var ins = '';
                ins += opt;
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#mkec').html(ins);
            }
        });
    }

    function getKel(param) {
        var kec = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kelurahan?id_kecamatan=" + kec[0],
            success: function(result) {
                var hasil = result.kelurahan;
                var ins = '';
                ins += opt;
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#mkel').html(ins);
            }
        });
    }

    function countage() {
        var tgl = new Date();
        var d = document.getElementById('mtgllahir').value;
        var ex = d.split("-");
        var mlahir = ex[2] + "/" + ex[1] + "/" + ex[0];
        console.log(mlahir);
        var birth = new Date(mlahir);
        var diff = tgl.getTime() - birth.getTime();
        var usia = Math.floor(diff / (1000 * 60 * 60 * 24 * 365.25));
        console.log(usia);
        document.getElementById('musia').value = usia;
    }

    $('#search').on('shown.bs.modal', function() {
        $('#pasien').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("data.pasien") }}',
            columns: [{
                    data: 'nrm',
                    name: 'nrm'
                },
                {
                    data: 'ktp',
                    name: 'ktp'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'jk',
                    name: 'jk'
                },
                {
                    data: 'alamat',
                    name: 'alamat'
                },
                {
                    data: 'id',
                    name: 'id',
                }
            ],
            columnDefs: [{
                "targets": 0,
                "orderable": true,
            }, {
                "targets": 5,
                "orderable": false,
                "render": function(data, type, row) {
                    return '<button class="btn btn-dark" data-dismiss="modal" onclick="setPasien(' + data + ')"><i class="fa fa-plus"></i></button>'
                }
            }],
        });
    });

    $('#search').on('hidden.bs.modal', function() {
        $('#pasien').dataTable().fnClearTable();
        $('#pasien').dataTable().fnDestroy();
    });

    $('#add').on('hidden.bs.modal', function() {

    });

    var spin = '<div class="spinner-border" style="text-align:center" role="status"> ' +
        '<span class = "sr-only" > Loading... < /span> ' +
        '</div>';

    var mform = '<p style="color: red;">Note : jika tidak ada / kosong isi dengan (-)</p>' +
        '<p style="color: red;">Khusus nomor telepon dan hp jika tidak ada / kosong tidak perlu diisi</p>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">NIK</label>' +
        '<input type="number" class="form-control" id="mktp" placeholder="Masukkan nomor induk KTP">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Sebutan</label>' +
        '<select id="msebutan" class="form-control">' +
        '<option value="">--Select Here--</option>' +
        '<option value="Tuan">Tuan</option>' +
        '<option value="Nyonya">Nyonya</option>' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Nama</label>' +
        '<input type="text" class="form-control" id="mnama" placeholder="Masukkan nama pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Jenis Kelamin</label>' +
        '<select id="mjk" class="form-control">' +
        '<option value="">--Select Here--</option>' +
        '<option value="L">Laki-Laki</option>' +
        '<option value="P">Perempuan</option>' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Tempat Lahir</label>' +
        '<input type="text" class="form-control" id="mtempat_lahir" placeholder="Masukkan tempat lahir">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Tanggal Lahir</label>' +
        '<fieldset class="form-group position-relative has-icon-left">' +
        '<input type="text" id="mtgllahir" class="form-control tanggal" placeholder="Select Date" onchange="countage()">' +
        '<div class="form-control-position">' +
        '<i class="bx bx - calendar"></i>' +
        '</div>' +
        '</fieldset>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Umur</label>' +
        '<input type="number" id="musia" min="0" class="form-control" placeholder="Masukkan umur pasien" readonly>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Alamat</label>' +
        '<input type="text" class="form-control" id="malamat" placeholder="Masukkan alamat pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Provinsi</label>' +
        '<select id="mprov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single">' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Kota</label>' +
        '<select id="mkota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single">' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Kecamatan</label>' +
        '<select id="mkec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single">' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Kelurahan</label>' +
        '<select id="mkel" style="width: 100%;" class="form-control js-example-basic-single">' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Telepon</label>' +
        '<input type="number" class="form-control" id="mtelp" min="0" placeholder="Masukkan nomor telepon pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">No. HP</label>' +
        '<input type="number" class="form-control" id="mhp" min="0" placeholder="Masukkan nomor hp pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Email</label>' +
        '<input type="email" class="form-control" id="memail" placeholder="Masukkan email pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Pekerjaan</label>' +
        '<input type="text" class="form-control" id="mpekerjaan" placeholder="Masukkan pekerjaan pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Pendidikan</label>' +
        '<select id="mpendidikan" style="width: 100%;" class="form-control js-example-basic-single">' +
        '<option value="">--Select Here--</option>' +
        '<option value="SD">SD</option>' +
        '<option value="SMP">SMP</option>' +
        '<option value="SMA">SMA</option>' +
        '<option value="Sarjana">Sarjana</option>' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Agama</label>' +
        '<select id="magama" style="width: 100%;" class="form-control js-example-basic-single">' +
        '<option value="">--Select Here--</option>' +
        '<option value="Hindu">Hindu</option>' +
        '<option value="Katolik">Katolik</option>' +
        '<option value="Islam">Islam</option>' +
        '<option value="Budha">Budha</option>' +
        '</select>' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Istri</label>' +
        '<input type="text" class="form-control" id="mistri" placeholder="Masukkan nama istri pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Suami</label>' +
        '<input type="text" class="form-control" id="msuami" placeholder="Masukkan nama suami pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Ayah</label>' +
        '<input type="text" class="form-control" id="mayah" placeholder="Masukkan nama ayah pasien">' +
        '</div>' +
        '<div class="form-group">' +
        '<label class="text-bold-600" for="exampleInputEmail1">Ibu</label>' +
        '<input type="text" class="form-control" id="mibu" placeholder="Masukkan nama ibu pasien">' +
        '</div>';


    function addPasien() {

        var ktp = $('#mktp').val();
        var sebutan = $('#msebutan').val();
        var nama = $('#mnama').val();
        var jk = $('#mjk').val();
        var tempat_lahir = $('#mtempat_lahir').val();
        var tgllahir = $('#mtgllahir').val();
        var usia = $('#musia').val();
        var alamat = $('#malamat').val();
        var prov = $('#mprov').val();
        var kota = $('#mkota').val();
        var kec = $('#mkec').val();
        var kel = $('#mkel').val();
        var telp = $('#mtelp').val();
        var hp = $('#mhp').val();
        var email = $('#memail').val();
        var pekerjaan = $('#mpekerjaan').val();
        var pendidikan = $('#mpendidikan').val();
        var agama = $('#magama').val();
        var istri = $('#mistri').val();
        var suami = $('#msuami').val();
        var ayah = $('#mayah').val();
        var ibu = $('#mibu').val();
        $('#mform').html(spin);
        document.getElementById('msubmit').setAttribute('disabled', true);

        $.ajax({
            url: "{{ route('addpasien') }}",
            data: {
                "_token": "{{ csrf_token() }}",
                'ktp': ktp,
                'sebutan': sebutan,
                'nama': nama,
                'jk': jk,
                'tempat_lahir': tempat_lahir,
                'tgllahir': tgllahir,
                'usia': usia,
                'alamat': alamat,
                'prov': prov,
                'kota': kota,
                'kec': kec,
                'kel': kel,
                'telp': telp,
                'hp': hp,
                'email': email,
                'pekerjaan': pekerjaan,
                'pendidikan': pendidikan,
                'agama': agama,
                'istri': istri,
                'suami': suami,
                'ayah': ayah,
                'ibu': ibu,
            },
            method: 'post',
            success: function(result) {
                var hasil = JSON.parse(result);
                console.log(hasil);
                document.getElementById('nama').value = hasil.nama;
                document.getElementById('tanggallahir').value = hasil.tgllahir;
                if (hasil.jk == "L") {
                    // document.getElementById('lanang').selected = true;
                    $("#jk").val("Laki-Laki");
                } else if (hasil.jk == "P") {
                    // document.getElementById('wadon').selected = true;
                    $("#jk").val("Perempuan");
                }
                document.getElementById('nrm').value = hasil.nrm;
                document.getElementById('usia').value = hasil.usia;
                document.getElementById('telp').value = hasil.telp;
                document.getElementById('alamat').value = hasil.alamat;

                $('#mform').html(mform);
                document.getElementById('msubmit').removeAttribute('disabled');
            }
        });
    }

    function setPasien(param) {
        $.ajax({
            url: "../../pasien/by/id/" + param,
            success: function(result) {
                var hasil = JSON.parse(result);
                var d = new Date(hasil.tanggal_lahir);
                var tgl = (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear();
                document.getElementById('nama').value = hasil.nama;
                document.getElementById('tanggallahir').value = tgl;
                if (hasil.jk == "L") {
                    // document.getElementById('lanang').selected = true;
                    $("#jk").val("Laki-Laki");
                } else if (hasil.jk == "P") {
                    // document.getElementById('wadon').selected = true;
                    $("#jk").val("Perempuan");
                }
                document.getElementById('nrm').value = hasil.nrm;
                document.getElementById('usia').value = hasil.umur;
                document.getElementById('telp').value = hasil.telp;
                document.getElementById('alamat').value = hasil.alamat;
                console.log(document.getElementById('jk').value);
            }
        });
    }

    var validate = function(e) {
        var t = e.value;
        e.value = (t.indexOf(".") >= 0) ? (t.substr(0, t.indexOf(".")) + t.substr(t.indexOf("."), 3)) : t;
    }

    $(document).ready(function() {
        pemeriksaan = <?php echo $pendaftaran->pemeriksaan ?>;
        pembayaran = <?php echo $pendaftaran->pembayaran ?>;
        console.log(pembayaran);
        show();
        showbayar();

        $('#mkota').html(opt);
        $('#mkec').html(opt);
        $('#mkel').html(opt);
        $('#jenisbayar').select2();

        var ktp = document.getElementById('mktp');
        ktp.onkeydown = function(e) {
            if (!((e.keyCode > 95 && e.keyCode < 106) ||
                    (e.keyCode > 47 && e.keyCode < 58) ||
                    e.keyCode == 8)) {
                return false;
            }
        }

        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/provinsi",
            success: function(result) {
                var hasil = result.provinsi;
                var ins = '';
                ins += opt;
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#mprov').html(ins);
            }
        });

        $('.tanggal').pickadate({
            format: 'dd-mm-yyyy',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });

        $('#mtgllahir').pickadate({
            format: 'dd-mm-yyyy',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31],
        });

        $('#tgllahir').pickadate({
            format: 'dd-mm-yyyy'
        });

        $('#jenisbayar').select2();
        $('#bank').select2();

    });
</script>
@endsection