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
                <div class="alert lert-danger text-center">{{Session::get('gagal')}}</div>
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
                        <input type="hidden" name="pemeriksaan" id="pemeriksaan">
                        <input type="hidden" name="pembayaran" id="pembayaran">
                        <input type="hidden" name="id_pendaftaran" id="id_pendaftaran" value="{{$pendaftaran->id}}">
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
                                <input type="text" id="telp" value="{{$pendaftaran->telp}}" name="telp" class="form-control" required readonly>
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
                                    <input type="text" value="{{$pendaftaran->norm}}" class="form-control" id="nrm" name="norm" placeholder="No. RM" readonly>
                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#search"><i class="fa fa-user"></i></button>
                                        <button class="btn btn-primary" style="border-bottom-right-radius: 5px; border-top-right-radius: 5px;" type="button" data-toggle="modal" data-target="#add"><i class="fa fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Kelamin</label>
                                <input name="jk" id="jk" value="@if($pendaftaran->jk == 'L'){{'Laki-Laki'}}@elseif($pendaftaran->jk == 'P'){{'Perempuan'}}@endif" class="form-control" required readonly />
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input type="text" value="{{$pendaftaran->alamat}}" id="alamat" required name="alamat" class="form-control" readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Nama Pasien</label>
                                <input type="text" value="{{$pendaftaran->pasien}}" id="nama" name="nama" class="form-control" required readonly>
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
                                    <option value="{{$p->id}}" <?php if ($p->id == $pendaftaran->id_perujuk) {
                                                                    echo 'selected';
                                                                } ?>>{{$p->nama}}</option>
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
                                <input type="text" value="{{ $pendaftaran->subtotal }}" name="subtotal" id="subtotal" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Bayar</label>
                                <input type="text" value="{{ $pendaftaran->bayar }}" name="bayar" id="bayar" readonly class="form-control" required>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Diskon</label>
                                <input type="text" value="{{$pendaftaran->diskon}}" name="diskon" id="diskon" class="form-control" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Sisa</label>
                                <input type="text" value="{{$pendaftaran->sisa}}" name="sisa" id="sisa" class="form-control" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="">Total</label>
                                <input type="text" value="{{$pendaftaran->total}}" name="total" id="total" class="form-control" required readonly>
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
                                        <div class="paket mb-2">
                                            <input type="checkbox" name="a" id="paket" onchange="paketOrNot()"> Paket
                                        </div>
                                        <!-- <p>Form Pemeriksaan</p> -->
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div id="formpaket">
                                                    <div class="form-group">
                                                        <label for="">Jenis Layanan</label>
                                                        <select id="jenis" name="b" class="form-control js-example-basic-single">
                                                            <option value="">--Select Here--</option>
                                                            <option value="Laboratorium">Laboratorium</option>
                                                            <option value="Radiologi">Radiologi</option>
                                                            <option value="Elektromedis">Elektromedis</option>
                                                            <option value="Fisik">Fisik</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Nama Layanan</label>
                                                        <select id="layanan" name="c" class="form-control js-example-basic-single">
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Tarif</label>
                                                        <input class="form-control" name="d" readonly type="text" id="tarif" placeholder="Masukkan tarif layanan">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Diskon (%)</label>
                                                        <input class="form-control" oninput="validate(this)" max="100" step="0.01" min="0" value="0" name="e" onkeyup="setDiscRp()" type="number" id="disper" placeholder="Masukkan diskon">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Diskon (Rp)</label>
                                                        <input class="form-control" min="0" value="0" name="f" onkeyup="setDiscPer()" type="text" id="disrp" placeholder="Masukkan diskon">
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">Sub Total</label>
                                                        <input class="form-control" name="g" type="text" id="sub" readonly>
                                                    </div>
                                                    <div class="form-group" style="text-align: center;">
                                                        <button type="button" class="btn btn-success" onclick="addItemPemeriksaan()">Tambah</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-9">
                                                <div class="table-responsive">
                                                    <table class="table table-striped" style="text-align: center;">
                                                        <thead id="headshow">
                                                            <th>No</th>
                                                            <th>Jenis Layanan</th>
                                                            <th>Nama Layanan</th>
                                                            <th>Tarif</th>
                                                            <th>Diskon (%)</th>
                                                            <th>Diskon (Rp)</th>
                                                            <th>Sub Total</th>
                                                            <th>Action</th>
                                                        </thead>
                                                        <tbody id="show"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                        <div class="row">
                                            <div class="col-lg-4" id="formpembayaran">
                                                <h6>Pembayaran</h6>
                                                <!-- <div class="form-group">
                                                <label for="">No. Kwitansi</label>
                                                <input type="number" class="form-control" id="kwitansi" placeholder="Masukkan nomor kwitansi">
                                            </div> -->
                                                <div class="form-group">
                                                    <label for="">Tanggal Pembayaran</label>
                                                    <!-- <input type="text" class="form-control tanggal" id="tglbayar" placeholder="Pilih tanggal pembayaran"> -->
                                                    <fieldset class="form-group position-relative has-icon-left">
                                                        <input type="text" name="h" class="form-control tanggal" id="tglbayar" value="{{ date('d-m-Y', strtotime(now())) }}" placeholder="Pilih tanggal pembayaran" required>
                                                        <div class="form-control-position">
                                                            <i class='bx bx-calendar'></i>
                                                        </div>
                                                    </fieldset>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Jenis Bayar</label>
                                                    <br>
                                                    <select id="jenisbayar" name="i" onchange="setjb(this.value)" class="form-control" style="width: 100%;">
                                                        <option value="">--Select Here--</option>
                                                        <option value="Tunai">Tunai</option>
                                                        <option value="Transfer">Transfer Bank</option>
                                                        <option value="Piutang">Piutang</option>
                                                        <option value="Debit">Kartu Debit</option>
                                                        <option value="Credit">Kartu Credit</option>
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Bank/Rekanan</label>
                                                    <select id="bank" name="j" style="width: 100%;" class="form-control js-example-basic-single" disabled>
                                                        <option value="">--Select Here--</option>
                                                        @foreach($bank as $b)
                                                        <option value="{{$b->nama}}">{{$b->nama}}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">No. Referensi</label>
                                                    <input type="number" name="k" placeholder="Masukkan nomor referensi" id="referensi" class="form-control" disabled>
                                                </div>
                                                <div class="form-group">
                                                    <label for="">Nilai</label>
                                                    <input type="text" name="l" placeholder="Masukkan nilai bayar" class="form-control" id="nilai">
                                                </div>
                                                <div class="form-group" style="text-align: center;">
                                                    <button type="button" onclick="addBayar()" class="btn btn-success">Tambah</button>
                                                </div>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="table-responsive">
                                                    <table class="table table-striped">
                                                        <thead>
                                                            <!-- <th>No. Kwitansi</th> -->
                                                            <th>Tanggal Bayar</th>
                                                            <th>Jenis Bayar</th>
                                                            <th>Bank</th>
                                                            <th>No. Referensi</th>
                                                            <th>Nilai</th>
                                                            <th>Action</th>
                                                        </thead>
                                                        <tbody id="showbayar"></tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 pt-2" style="text-align: right;" onclick="setpp()">
                                <button type="submit" onclick="return confirm('Sudah yakin data yang dimasukkan benar ? ')" class="btn btn-primary btn-lg" style="width: 200px;">Simpan</button>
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

    var cleave = new Cleave('#diskon', {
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

    function setjb(param) {
        if (param == "Tunai" || param == "" || param == "Piutang") {
            document.getElementById('bank').setAttribute('disabled', true);
            document.getElementById('referensi').setAttribute('disabled', true);
            $("#bank").select2("val", "0");
            document.getElementById('referensi').value = "";
        } else {
            document.getElementById('bank').removeAttribute('disabled');
            document.getElementById('referensi').removeAttribute('disabled');
            document.getElementById('bank').options[0].selected = 'selected';
            document.getElementById('referensi').value = "";
        }
    }

    function addBayar() {
        if ($('#total').val() == "" || $('#total').val() == 0) {
            alert('Tagihan anda masih kosong, silahkan tambah pemeriksaan');
        } else {
            if ($('#tglbayar').val() == "") {
                alert('Pilih tanggal bayar terlebih dahulu');
            } else if ($('#jenisbayar').val() == "") {
                alert('Pilih jenis bayar terlebih dahulu');
            } else {
                var bank = '';
                if ($('#bank').val() != null) {
                    bank = $('#bank').val();
                }
                var tgl = $('#tglbayar').val().split('-');
                pembayaran.push({
                    'id': 0,
                    'id_pendaftaran': '{{$pendaftaran->id}}',
                    'kwitansi': '{{$pendaftaran->id}}',
                    'tanggal_bayar': tgl[2] + '-' + tgl[1] + '-' + tgl[0],
                    'jenis_bayar': $('#jenisbayar').val(),
                    'bank': bank,
                    'referensi': $('#referensi').val(),
                    'nilai': $('#nilai').val().replaceAll(',', ''),
                    'created_at': '',
                    'updated_at': ''
                });

                showbayar();
            }
        }
    }

    function showbayar() {
        var ins = '';
        var bayar = 0;
        for (let i = 0; i < pembayaran.length; i++) {
            var tgl = pembayaran[i].tanggal_bayar.split('-');
            ins += '<tr>' +
                '<td>' + tgl[2] + '-' + tgl[1] + '-' + tgl[0] + '</td>' +
                '<td>' + pembayaran[i].jenis_bayar + '</td>' +
                '<td>' + pembayaran[i].bank + '</td>' +
                '<td>' + pembayaran[i].referensi + '</td>' +
                '<td>' + pembayaran[i].nilai.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td><button class="btn btn-danger" type="button" onclick="hapusbayar(' + i + ')">Hapus</button></td>' +
                '</tr>';
            bayar += parseFloat(pembayaran[i].nilai);
        }
        console.log(pembayaran);
        $('#bayar').val(bayar.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
        $('#sisa').val($('#total').val().replaceAll(',','') - bayar).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        if($('#sisa').val() == 0){
            $('#status').val('Lunas');
        }else{
            $('#status').val('Belum Lunas');
        }
        $('#showbayar').html(ins);
    }

    function setDiscRp() {
        var jml = $('#tarif').val().replaceAll(",", "");
        if (jml == "" || jml == 0) {
            alert('Masukkan tarif layanan terlebih dahulu');
            document.getElementById('disper').value = "";
        } else {
            var disc = jml * ($('#disper').val() / 100);
            document.getElementById('disrp').value = disc.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            document.getElementById('sub').value = (jml - disc).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
    }

    function setDiscPer() {
        var jml = $('#tarif').val().replaceAll(",", "");
        if (jml == "" || jml == 0) {
            alert('Masukkan tarif layanan terlebih dahulu');
            document.getElementById('disrp').value = "";
        } else {
            var disc = document.getElementById('disrp').value.replaceAll(",", "");
            document.getElementById('disper').value = ((disc / jml) * 100).toFixed(2);
            document.getElementById('sub').value = (jml - disc).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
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

    function addItemPemeriksaan() {
        if ($('#jenis').val() == "") {
            alert("Pilih jenis layanan terlebih dahulu");
        } else if ($('#layanan').val() == "") {
            alert("Pilih nama layanan terlebih dahulu");
        } else if ($('#tarif').val() == "") {
            alert("Masukkan tarif layanan terlebih dahulu");
        } else if ($('#disper').val() == "") {
            alert("Masukkan diskon persen terlebih dahulu");
        } else if ($('#disrp').val() == "") {
            alert("Masukkan diskon rupiah layanan terlebih dahulu");
        } else if ($('#sub').val() == "") {
            alert("Masukkan sub total layanan terlebih dahulu");
        } else {
            pemeriksaan.push({
                'id': 0,
                'id_pendaftaran': '{{ $pendaftaran->id }}',
                'jenis': $('#jenis').val(),
                'id_layanan': $('#layanan').val(),
                'layanan': $('#layanan').find(":selected").text(),
                'tarif': $('#tarif').val().replaceAll(",", ""),
                'sub': $('#sub').val().replaceAll(",", ""),
                'created_at': '',
                'updated_at': ''
            });
            if ($('#bayar').val() != 0 || $('#bayar').val() != "") {
                var byr = document.getElementById('bayar').value.replaceAll(",", "");
                var sub = 0;
                for (let i = 0; i < pemeriksaan.length; i++) {
                    sub += parseFloat(pemeriksaan[i].sub);
                }
                var sisa = parseFloat(sub) - parseFloat(byr);
                document.getElementById('sisa').value = sisa.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                if (document.getElementById('sisa').value.replaceAll(",", "") > 0) {
                    document.getElementById('status').value = "Belum Lunas";
                } else {
                    document.getElementById('status').value = "Lunas";
                }
            } else {
                var sub = 0;
                for (let i = 0; i < pemeriksaan.length; i++) {
                    sub += parseFloat(pemeriksaan[i].sub);
                }
                var sisa = parseFloat(sub);
                document.getElementById('sisa').value = sisa.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                // console.log('sisa : '+$('#sisa').val());
                if (document.getElementById('sisa').value.replaceAll(",", "") > 0) {
                    document.getElementById('status').value = "Belum Lunas";
                } else {
                    document.getElementById('status').value = "Lunas";
                }
            }
        }

        show();
    }

    function addPaketPemeriksaan() {
        if ($('#paketan').val() == "") {
            alert("Pilih paket terlebih dahulu");
        } else {
            $('show').html = spin;
            $.ajax({
                url: "../../paket/by/id/" + $('#paketan').val(),
                success: function(result) {
                    var hasil = JSON.parse(result).detail;
                    var head = JSON.parse(result).head;
                    console.log(JSON.parse(result));
                    for (let i = 0; i < hasil.length; i++) {
                        pemeriksaan.push({
                            'id': 0,
                            'id_pendaftaran': '{{$pendaftaran->id}}',
                            'id_layanan': hasil[i].id_layanan,
                            'jenis': hasil[i].jenis_layanan,
                            'layanan': hasil[i].nama_layanan,
                            'tarif': hasil[i].tarif,
                            'sub': hasil[i].tarif,
                            'created_at': '',
                            'updated_at': ''
                        });
                    }
                    document.getElementById('subtotal').value = head.tarif_total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    document.getElementById('diskon').value = head.diskon.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    document.getElementById('total').value = head.tarif_akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    document.getElementById('sisa').value = head.tarif_akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                    document.getElementById('nilai').value = head.tarif_akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    if ($('#sisa').val() == 0) {
                        document.getElementById('status').value = 'Lunas';
                    } else {
                        document.getElementById('status').value = 'Belum Lunas';
                    }
                    $("#perujuk").val(head.id_perujuk);
                    $('#perujuk').trigger('change.select2');
                    showPaket();
                }
            });
        }
    }

    function showPaket() {
        var ins = '';
        var tot = 0;
        for (let i = 0; i < pemeriksaan.length; i++) {
            ins += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + pemeriksaan[i].jenis + '</td>' +
                '<td>' + pemeriksaan[i].layanan + '</td>' +
                '<td>Rp. ' + pemeriksaan[i].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '</tr>';
            tot += parseFloat(pemeriksaan[i].tarif);
        }

        if (tot != 0 || tot != "") {
            ins += '<tr>' +
                '<td colspan="3">Total</td>' +
                '<td>Rp. ' + tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '</tr>';
        }
        $('#show').html(ins);
    }

    function show() {
        var ins = '';
        var tot = 0;
        var akhir = 0;
        var diskon = 0;
        var count = 0;
        for (let i = 0; i < pemeriksaan.length; i++) {
            ins += '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + pemeriksaan[i].jenis + '</td>' +
                '<td>' + pemeriksaan[i].layanan + '</td>' +
                '<td>' + pemeriksaan[i].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td>' + (100 - ((pemeriksaan[i].sub / pemeriksaan[i].tarif) * 100)) + ' %</td>' +
                '<td>' + (pemeriksaan[i].tarif - pemeriksaan[i].sub).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td>' + pemeriksaan[i].sub.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td><button type="button" class="btn btn-danger" onclick="hapusdetail(' + i + ')">Hapus</button></td>' +
                '</tr>';
            tot += parseFloat(pemeriksaan[i].tarif);
            akhir += parseFloat(pemeriksaan[i].sub);
            diskon += parseFloat(pemeriksaan[i].tarif - pemeriksaan[i].sub);
            count++;
        }

        if (akhir != 0 || akhir != "") {
            ins += '<tr>' +
                '<td colspan="6">Total</td>' +
                '<td>Rp. ' + akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td></td>' +
                '</tr>';
        }

        document.getElementById('subtotal').value = tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        document.getElementById('diskon').value = diskon.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        document.getElementById('total').value = akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        document.getElementById('nilai').value = akhir.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        document.getElementById('sisa').value = ($('#bayar').val().replace(',', '') - akhir).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        $('#show').html(ins);
    }

    function hapusdetail(index) {
        if (pemeriksaan[index].id == 0) {
            pemeriksaan.splice(index, 1);
            show();
        } else {
            var deta = {
                id: pemeriksaan[index].id,
                pendaftaran: pemeriksaan[index].id_pendaftaran
            }
            $.ajax({
                url: '{{ route("hapus.pemeriksaan.pendaftaran") }}',
                data: deta,
                success: function(result) {
                    if (result) {
                        pemeriksaan.splice(index, 1);
                        show();
                    } else {
                        alert('Terjadi kesalahan');
                    }
                }
            })
        }
    }

    function hapusbayar(index) {
        if (pembayaran[index].id == 0) {
            pembayaran.splice(index, 1);
            showbayar();
        } else {
            var deta = {
                id: pembayaran[index].id
            }
            $.ajax({
                url: '{{ route("hapus.pembayaran.pendaftaran") }}',
                data: deta,
                success: function(result) {
                    if (result) {
                        pembayaran.splice(index, 1);
                        showbayar();
                    } else {
                        alert('Terjadi kesalahan');
                    }
                }
            })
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

    function paketOrNot() {
        if (document.getElementById('paket').checked == true) {
            document.getElementById('formpaket').innerHTML = '<div class="form-group">' +
                '<label>Tahun</label>' +
                '<input class="form-control" id="tahunpaket" onkeyup="getEvent(this.value)" placeholder="Masukkan tahun">' +
                '</div>' +
                '<div class="form-group">' +
                '<label>Pilih Event</label>' +
                '<select onchange="getPaket()" id="event" class="form-control">' +
                '<option value="">--Select Here--</option>' +
                '</select>' +
                '</div>' +
                '<div class="form-group">' +
                '<label>Pilih paket</label>' +
                '<select class="form-control" id="paketan">' +
                '<option value="">--Select Here--</option>' +
                '</select>' +
                '</div>' +
                '<div class="form-group" style="text-align: center;">' +
                '<button type="button" onclick="addPaketPemeriksaan()" class="btn btn-success">Tambah</button>' +
                '</div>';
            document.getElementById('headshow').innerHTML = '<th>No</th>' +
                '<th>Jenis Layanan</th>' +
                '<th>Nama Layanan</th>' +
                '<th>Tarif</th>';
            document.getElementById('subtotal').value = "";
            document.getElementById('diskon').value = "";
            document.getElementById('total').value = "";
            document.getElementById('sisa').value = "";
            document.getElementById('bayar').value = "";
            document.getElementById('status').value = "";
            $('#paketan').select2();
            pemeriksaan = [];
            var deta = {
                id: '{{ $pendaftaran->id }}'
            }
            $.ajax({
                url: '{{ route("hapus.detail.pendaftaran.by.idpendaftaran") }}',
                data: deta,
                success: function(result) {
                    if (result) {
                        show();   
                    }else{
                        alert('Terjadi kesalahan');
                    }
                }
            })
        } else {
            document.getElementById('formpaket').innerHTML = '<div class="form-group">' +
                '<label for="">Jenis Layanan</label>' +
                '<select id="jenis" onchange="getLayanan(this.value)" class="form-control">' +
                '<option value="">--Select Here--</option>' +
                '<option value="Laboratorium">Laboratorium</option>' +
                '<option value="Radiologi">Radiologi</option>' +
                '<option value="Elektromedis">Elektromedis</option>' +
                '<option value="Fisik">Fisik</option>' +
                '</select>' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="">Nama Layanan</label>' +
                '<select id="layanan" onchange="getTarif(this.value)" class="form-control js-example-basic-single">' +
                '</select>' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="">Tarif</label>' +
                '<input class="form-control" type="text" id="tarif" readonly placeholder="Masukkan tarif layanan">' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="">Diskon (%)</label>' +
                '<input class="form-control" oninput="validate(this)" max="100" step="0.01" type="number" value="0" min="0" onkeyup="setDiscRp()" id="disper" placeholder="Masukkan diskon">' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="">Diskon (Rp)</label>' +
                '<input class="form-control" type="text" value="0" min="0" onkeyup="setDiscPer()" id="disrp" placeholder="Masukkan diskon">' +
                '</div>' +
                '<div class="form-group">' +
                '<label for="">Sub Total</label>' +
                '<input class="form-control" type="text" id="sub" readonly>' +
                '</div>' +
                '<div class="form-group" style="text-align: center;">' +
                '<button type="button" onclick="addItemPemeriksaan()" class="btn btn-success">Tambah</button>' +
                '</div>';
            document.getElementById('headshow').innerHTML = '<th>No</th>' +
                '<th>Jenis Layanan</th>' +
                '<th>Nama Layanan</th>' +
                '<th>Tarif</th>' +
                '<th>Diskon (%)</th>' +
                '<th>Diskon (Rp)</th>' +
                '<th>Sub Total</th>' +
                '<th>Action</th>';
            $('#jenis').select2();
            $('#layanan').select2();
            var cleave = new Cleave('#tarif', {
                numeral: true,
                numeralThousandsGroupStyle: 'thousand'
            });
            document.getElementById('subtotal').value = "";
            document.getElementById('diskon').value = "";
            document.getElementById('total').value = "";
            document.getElementById('sisa').value = "";
            document.getElementById('bayar').value = "";
            document.getElementById('status').value = "";
            pemeriksaan = [];
            show();
        }
        // document.getElementById('kwitansi').value = "";
        document.getElementById('tglbayar').value = '<?php echo date('d-m-Y', strtotime(now())) ?>';
        // $('#jenisbayar').val("val", "");
        // $('#bank').val("val", "");
        document.getElementById('referensi').value = "";
        document.getElementById('nilai').value = "";
        document.getElementById('showbayar').innerHTML = "";
        pembayaran = [];
    }

    function getEvent(param) {
        if (param != "" && $('#perujuk').val() != '') {
            var send = {
                tahun: param,
                perujuk: $('#perujuk').val()
            }
            $.ajax({
                url: '../../ajax/event/paket',
                data: send,
                success: function(result) {
                    console.log(result);
                    var htmllayanan = '<option value="">--Select Here--</option>';
                    for (let i = 0; i < result.length; i++) {
                        htmllayanan += '<option value="' + result[i].event + '">' + result[i].event + '</option>';
                    }
                    $('#event').html(htmllayanan);
                }
            })
        } else {
            alert("Pilih perujuk terlebih dahulu");
            var htmllayanan = '<option value="">--Select Here--</option>';
            $('#event').html(htmllayanan);
            $('#paketan').html(htmllayanan);
        }
    }

    function getPaket() {
        if ($('#perujuk').val() != '') {
            var send = {
                event: $('#event').val()
            }
            console.log(send);
            $.ajax({
                url: "../../ajax/paket/by/event",
                data: send,
                success: function(result) {
                    console.log(result);
                    var inp = '<option value="">--Select Here--</option>';
                    for (let i = 0; i < result.length; i++) {
                        inp += '<option value="' + result[i].id + '">' + result[i].nama_paket + '</option>';
                    }
                    $('#paketan').html(inp);
                }
            });
        } else {
            alert('Pilih perujuk terlebih dahulu');
            var inp = '<option value="">--Select Here--</option>';
            $('#paketan').html(inp);
        }
    }

    function getLayanan(param) {
        if (param != "") {
            $.ajax({
                url: "../../data/layanan/" + param,
                success: function(result) {
                    var hasil = JSON.parse(result);
                    var htmllayanan = '<option value="">--Select Here--</option>';
                    for (let i = 0; i < hasil.length; i++) {
                        htmllayanan += '<option value="' + hasil[i].id + '">' + hasil[i].nama + '</option>';
                    }
                    $('#layanan').html(htmllayanan);
                }
            });
        } else {
            var htmllayanan = '<option value="">--Select Here--</option>';
            $('#layanan').html(htmllayanan);
        }
    }

    $('#jenis').change(function() {
        if ($('#jenis').val() != "") {
            $.ajax({
                url: "../../data/layanan/" + $('#jenis').val(),
                success: function(result) {
                    var hasil = JSON.parse(result);
                    var htmllayanan = '<option value="">--Select Here--</option>';
                    for (let i = 0; i < hasil.length; i++) {
                        htmllayanan += '<option value="' + hasil[i].id + '">' + hasil[i].nama + '</option>';
                    }
                    $('#layanan').html(htmllayanan);
                }
            });
        } else {
            var htmllayanan = '<option value="">--Select Here--</option>';
            $('#layanan').html(htmllayanan);
        }

    });

    $('#layanan').change(function() {
        if ($('#layanan').val() != "") {
            $.ajax({
                url: "../../tarif/layanan/" + $('#jenis').val() + "/" + $('#layanan').val(),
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

    });

    function getTarif(param) {
        if ($('#layanan').val() != "") {
            $.ajax({
                url: "../../tarif/layanan/" + $('#jenis').val() + "/" + param,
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
        console.log(pemeriksaan);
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