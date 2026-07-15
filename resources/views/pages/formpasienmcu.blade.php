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
                    <h4 class="card-title">Form Pasien MCU</h4>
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
                    <div class="modal fade" id="formfoto" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Ambil Foto</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <center>
                                        <div id="my_camera"></div>
                                    </center>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" onclick="take_snapshot()" class="btn btn-primary">Take Snapshot</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form class="row" action="{{ route('save.pasien.mcu') }}" method="post">
                        <div class="col-12 mb-3">
                            <button type="button" class="btn btn-success" style="display: flex; justify-content: center;" data-toggle="modal" data-target="#formfoto"><i class="fa fa-camera me-2"></i> Foto</button>
                            <div id="my_result" style="width: 3cm; height:4cm; border:1px solid" class="mt-1"></div>
                        </div>
                        @csrf
                        <input type="hidden" name="foto" id="file">
                        <input type="hidden" name="mcu" value="{{$mcu->id}}">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">NIK</label>
                                <input tabindex="1" type="number" min="0" name="nik" class="form-control" placeholder="Masukkan Nomor KTP">
                            </div>
                            <div class="form-group">
                                <label for="">Bagian</label>
                                <input tabindex="4" type="text" name="bagian" placeholder="Masukkan bagian" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Lahir</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input tabindex="7" type="text" id="tgllahir" class="form-control" name="tanggal_lahir" placeholder="Select Date" onchange="countage()">
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Kelamin</label>
                                <select tabindex="10" name="jk" id="jk" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="L">Laki-Laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Kecamatan</label>
                                <select tabindex="13" name="kec" id="kec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kota Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Email</label>
                                <input tabindex="16" type="email" name="email" placeholder="Masukkan email" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Agama</label>
                                <select tabindex="19" name="agama" id="agama" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Budha">Budha</option>
                                    <option value="Protestan">Protestan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Suami</label>
                                <input tabindex="22" type="text" class="form-control" name="suami" placeholder="Masukkan nama suami">
                            </div>
                            <div class="form-group">
                                <label for="">Ibu</label>
                                <input tabindex="26" type="text" class="form-control" name="ibu" placeholder="Masukkan nama ibu">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">NIP</label>
                                <input tabindex="2" type="number" min="0" name="nip" class="form-control" placeholder="Masukkan NIP">
                            </div>
                            <div class="form-group">
                                <label for="">Sebutan</label>
                                <select tabindex="5" name="sebutan" id="sebutan" class="form-control">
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
                                <label for="">Umur</label>
                                <input tabindex="8" type="text" placeholder="Pilih tanggal lahir" id="usia" name="umur" class="form-control" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Provinsi</label>
                                <select tabindex="11" name="prov" id="prov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single">
                                    <option value="">Harap Tunggu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Kelurahan</label>
                                <select tabindex="14" name="kel" id="kel" style="width: 100%;" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kecamatan Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Telepon</label>
                                <input tabindex="17" type="number" min="0" placeholder="Masukkan nomor telepon" name="telp" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pekerjaan</label>
                                <input tabindex="20" type="text" placeholder="Masukkan pekerjaan" name="pekerjaan" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Istri</label>
                                <input tabindex="23" type="text" class="form-control" name="istri" placeholder="Masukkan nama istri">
                            </div>
                            <div class="form-group text-center">
                                <label for="">&nbsp</label>
                                <input type="submit" class="btn btn-primary mt-2" value="Simpan">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Perusahaan</label>
                                <input tabindex="3" type="text" name="perusahaan" class="form-control" placeholder="Masukkan nama perusahaan">
                            </div>
                            <div class="form-group">
                                <label for="">Nama</label>
                                <input tabindex="6" type="text" name="nama" class="form-control" placeholder="Masukkan nama pasien">
                            </div>
                            <div class="form-group">
                                <label for="">Tempat Lahir</label>
                                <input tabindex="9" type="text" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir">
                            </div>
                            <div class="form-group">
                                <label for="">Kota</label>
                                <select tabindex="12" name="kota" id="kota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Provinsi Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input tabindex="12" type="text" name="alamat" class="form-control" placeholder="Masukkan alamat">
                            </div>
                            <div class="form-group">
                                <label for="">No. HP</label>
                                <input tabindex="18" type="number" min="0" name="hp" placeholder="Masukkan nomor hp" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pendidikan</label>
                                <select tabindex="21" name="pendidikan" id="pendidikan" class="form-control">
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
                                <label for="">Ayah</label>
                                <input tabindex="24" type="text" class="form-control" name="ayah" placeholder="Masukkan nama ayah">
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
<script src="{{asset('js/webcam.js')}}"></script>
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script language="JavaScript">
    Webcam.set({
        width: 354,
        height: 472,
        dest_width: 354,
        dest_height: 472,
        image_format: 'jpeg',
        jpeg_quality: 90,
    });
    Webcam.attach('#my_camera');

    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            var raw_image_data = data_uri.replace(/^data\:image\/\w+\;base64\,/, '');
            document.getElementById('file').value = raw_image_data;
            document.getElementById('my_result').innerHTML = '<img style="width:3cm; height:4cm;" src="' + data_uri + '"/>';
        });
    }
</script>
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