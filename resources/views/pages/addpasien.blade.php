@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Pasien</h4>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style-type: none;" class="pt-1">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <form class="row" action="{{ route('savepasien') }}" method="post">
                        @csrf
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">NIK</label>
                                <input type="number" min="0" required name="ktp" class="form-control" placeholder="Masukkan Nomor KTP">
                            </div>
                            <div class="form-group">
                                <label for="">Bagian</label>
                                <input type="text" name="bagian" placeholder="Masukkan bagian" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Lahir</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input required type="text" id="tgllahir" class="form-control" name="tanggal_lahir" placeholder="Select Date" onchange="countage()">
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label for="">Provinsi</label>
                                <select name="prov" id="prov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single">
                                    <option value="">Harap Tunggu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Kelurahan</label>
                                <select name="kel" id="kel" style="width: 100%;" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kecamatan Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Email</label>
                                <input type="email" name="email" placeholder="Masukkan email" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Agama</label>
                                <select name="agama" id="agama" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Budha">Budha</option>
                                    <option value="Protestan">Protestan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Ayah</label>
                                <input type="text" class="form-control" name="ayah" placeholder="Masukkan nama ayah">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Sebutan</label>
                                <select name="sebutan" id="sebutan" class="form-control">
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
                                <label for="">Jenis Kelamin</label>
                                <select name="jk" id="jk" required class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Umur</label>
                                <input type="text" placeholder="Pilih tanggal lahir" id="usia" name="umur" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Kota</label>
                                <select name="kota" id="kota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Provinsi Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Telepon</label>
                                <input type="number" min="0" placeholder="Masukkan nomor telepon" name="telepon" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pekerjaan</label>
                                <input type="text" placeholder="Masukkan pekerjaan" name="pekerjaan" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Istri</label>
                                <input type="text" class="form-control" name="istri" placeholder="Masukkan nama istri">
                            </div>
                            <div class="form-group">
                                <label for="">Ibu</label>
                                <input type="text" class="form-control" name="ibu" placeholder="Masukkan nama ibu">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Nama</label>
                                <input type="text" required name="nama" class="form-control" placeholder="Masukkan nama pasien">
                            </div>
                            <div class="form-group">
                                <label for="">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir">
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input type="text" required name="alamat" class="form-control" placeholder="Masukkan alamat">
                            </div>
                            <div class="form-group">
                                <label for="">Kecamatan</label>
                                <select name="kec" id="kec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kota Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">No. HP</label>
                                <input type="number" min="0" name="hp" placeholder="Masukkan nomor hp" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pendidikan</label>
                                <select name="pendidikan" id="pendidikan" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Tidak Sekolah">Tidak Sekolah</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="D3">D3</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Suami</label>
                                <input type="text" class="form-control" name="suami" placeholder="Masukkan nama suami">
                            </div>
                            <div class="form-group text-center">
                                <label for="">&nbsp</label>
                                <input type="submit" class="btn btn-primary mt-2" value="Simpan">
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
<script>
    function countage() {
        var tgl = new Date();
        var inp = document.getElementById('tgllahir').value.split('-');
        var newdate = inp[2] + '-' + inp[1] + '-' + inp[0];
        console.log(newdate);
        var birth = new Date(newdate);
        var diff = tgl.getTime() - birth.getTime();
        var usia = Math.floor(diff / (1000 * 60 * 60 * 24 * 365.25));
        document.getElementById('usia').value = usia;
    }

    function getCity(param) {
        $('#kota').html('<option value="">--Harap Tunggu--</option>');
        var prov = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kota?id_provinsi=" + prov[0],
            success: function(result) {
                var hasil = result.kota_kabupaten;
                var ins = '';
                ins += '<option value="">--Select Here--</option>';
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#kota').html(ins);
            }
        });
    }

    function getKec(param) {
        $('#kec').html('<option value="">--Harap Tunggu--</option>');
        var kota = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kecamatan?id_kota=" + kota[0],
            success: function(result) {
                var hasil = result.kecamatan;
                var ins = '';
                ins += '<option value="">--Select Here--</option>';
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#kec').html(ins);
            }
        });
    }

    function getKel(param) {
        $('#kel').html('<option value="">--Harap Tunggu--</option>');
        var kec = param.split('-');
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/kelurahan?id_kecamatan=" + kec[0],
            success: function(result) {
                var hasil = result.kelurahan;
                var ins = '';
                ins += '<option value="">--Select Here--</option>';
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#kel').html(ins);
            }
        });
    }

    $(document).ready(function() {
        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/provinsi",
            success: function(result) {
                console.log(result);
                var hasil = result.provinsi;
                var ins = '';
                ins += '<option value="">--Select Here--</option>';
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#prov').html(ins);
            }
        });

        $('#agama').select2();
        $('#pendidikan').select2();
        $('#sebutan').select2();

        $('#tgllahir').pickadate({
            format: 'dd-mm-yyyy',
            editable: 'true',
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });
    })
</script>
@endsection