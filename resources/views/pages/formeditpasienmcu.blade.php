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
                    <a class="btn btn-success" href="{{ route('form.foto.pasien', ['id' => $pasien->id]) }}">Ambil Foto</a>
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
                    <form class="row" action="{{ route('ubah.pasien.mcu') }}" method="post">
                        @csrf
                        <input type="hidden" name="id" value="{{$pasien->id}}">
                        <input type="hidden" name="mcu" value="{{$mcu->id}}">
                        <div class="col-12">
                            <label for="">Foto Pasien : </label>
                            @if($pasien->foto != null)
                            <img class="form-control" src="{{ asset('fotopasien/'.$pasien->foto) }}" style="width: 3cm; height:4cm; border:1px solid transparent; padding-left: 0;" />
                            @else
                            <p style="color: red;">* foto pasien belum diambil</p>
                            @endif
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">NIK</label>
                                <input type="number" tabindex="1" value="{{$pasien->ktp}}" min="0" name="nik" class="form-control" placeholder="Masukkan Nomor KTP">
                            </div>
                            <div class="form-group">
                                <label for="">Bagian</label>
                                <input type="text" tabindex="4" name="bagian" value="{{$pasien->bagian}}" placeholder="Masukkan bagian" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Lahir</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" tabindex="7" value="{{$pasien->tanggal_lahir}}" id="tgllahir" class="form-control" name="tanggal_lahir" placeholder="Select Date" onchange="countage()">
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Kelamin</label>
                                <select name="jk" tabindex="5" id="jk" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="L" @if($pasien->jk == "L"){{'selected'}}@endif>Laki-Laki</option>
                                    <option value="P" @if($pasien->jk == "P"){{'selected'}}@endif>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Kecamatan</label>
                                <select name="kec" tabindex="12" id="kec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kota Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Email</label>
                                <input type="email" tabindex="16" value="{{$pasien->email}}" name="email" placeholder="Masukkan email" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Agama</label>
                                <select name="agama" tabindex="19" id="agama" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Islam" @if($pasien->agama == "Islam"){{'selected'}}@endif>Islam</option>
                                    <option value="Katolik" @if($pasien->agama == "Katolik"){{'selected'}}@endif>Katolik</option>
                                    <option value="Hindu" @if($pasien->agama == "Hindu"){{'selected'}}@endif>Hindu</option>
                                    <option value="Budha" @if($pasien->agama == "Budha"){{'selected'}}@endif>Budha</option>
                                    <option value="Protestan" @if($pasien->agama == "Protestan"){{'selected'}}@endif>Protestan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Ayah</label>
                                <input type="text" tabindex="22" value="{{$pasien->ayah}}" class="form-control" name="ayah" placeholder="Masukkan nama ayah">
                            </div>
                            <div class="form-group">
                                <label for="">Istri</label>
                                <input type="text" tabindex="20" value="{{$pasien->istri}}" class="form-control" name="istri" placeholder="Masukkan nama istri">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">NIP</label>
                                <input tabindex="2" type="number" min="0" name="nip" value="{{$pasien->nip}}" class="form-control" placeholder="Masukkan NIP">
                            </div>
                            <div class="form-group">
                                <label for="">Sebutan</label>
                                <select name="sebutan" tabindex="2" id="sebutan" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Tuan" @if($pasien->sebutan == "Tuan"){{'selected'}}@endif>Tuan</option>
                                    <option value="Nyonya" @if($pasien->sebutan == "Nyonya"){{'selected'}}@endif>Nyonya</option>
                                    <option value="Sdr" @if($pasien->sebutan == "Sdr"){{'selected'}}@endif>Sdr</option>
                                    <option value="Sdri" @if($pasien->sebutan == "Sdri"){{'selected'}}@endif>Sdri</option>
                                    <option value="By" @if($pasien->sebutan == "By"){{'selected'}}@endif>By</option>
                                    <option value="An" @if($pasien->sebutan == "An"){{'selected'}}@endif>An</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Umur</label>
                                <input type="text" tabindex="8" value="{{ $pasien->umur }}" placeholder="Pilih tanggal lahir" id="usia" name="umur" class="form-control" readonly>
                            </div>                            
                            <div class="form-group">
                                <label for="">Provinsi</label>
                                <select name="prov" tabindex="10" id="prov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single">
                                    <option value="">Harap Tunggu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Kelurahan</label>
                                <select name="kel" id="kel" tabindex="13" style="width: 100%;" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Kecamatan Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Telepon</label>
                                <input type="number" tabindex="14" value="{{$pasien->telp}}" min="0" placeholder="Masukkan nomor telepon" name="telp" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pekerjaan</label>
                                <input type="text" tabindex="17" value="{{$pasien->pekerjaan}}" placeholder="Masukkan pekerjaan" name="pekerjaan" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Ibu</label>
                                <input type="text" tabindex="23" value="{{$pasien->ibu}}" class="form-control" name="ibu" placeholder="Masukkan nama ibu">
                            </div>
                            <div class="form-group text-center">
                                <label for="">&nbsp</label>
                                <input type="submit" class="btn btn-primary mt-2" value="Simpan">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Perusahaan</label>
                                <input tabindex="3" type="text" name="perusahaan" value="{{$pasien->perusahaan}}" class="form-control" placeholder="Masukkan nama perusahaan">
                            </div>
                            <div class="form-group">
                                <label for="">Nama</label>
                                <input type="text" tabindex="3" value="{{$pasien->nama}}" name="nama" class="form-control" placeholder="Masukkan nama pasien">
                            </div>
                            <div class="form-group">
                                <label for="">Tempat Lahir</label>
                                <input type="text" tabindex="6" value="{{$pasien->tempat_lahir}}" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir">
                            </div>
                            <div class="form-group">
                                <label for="">Kota</label>
                                <select name="kota" tabindex="11" id="kota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single">
                                    <option value="">--Pilih Provinsi Dahulu--</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input type="text" tabindex="9" value="{{$pasien->alamat}}" name="alamat" class="form-control" placeholder="Masukkan alamat">
                            </div>
                            <div class="form-group">
                                <label for="">No. HP</label>
                                <input type="number" tabindex="15" min="0" value="{{$pasien->hp}}" name="hp" placeholder="Masukkan nomor hp" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Pendidikan</label>
                                <select name="pendidikan" tabindex="18" id="pendidikan" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="Tidak Sekolah" @if($pasien->pendidikan == "Tidak Sekolah"){{'selected'}}@endif>Tidak Sekolah</option>
                                    <option value="SD" @if($pasien->pendidikan == "SD"){{'selected'}}@endif>SD</option>
                                    <option value="SMP" @if($pasien->pendidikan == "SMP"){{'selected'}}@endif>SMP</option>
                                    <option value="SMA" @if($pasien->pendidikan == "SMA"){{'selected'}}@endif>SMA</option>
                                    <option value="D3" @if($pasien->pendidikan == "D3"){{'selected'}}@endif>D3</option>
                                    <option value="S1" @if($pasien->pendidikan == "S1"){{'selected'}}@endif>S1</option>
                                    <option value="S2" @if($pasien->pendidikan == "S2"){{'selected'}}@endif>S2</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Suami</label>
                                <input type="text" tabindex="21" value="{{$pasien->suami}}" class="form-control" name="suami" placeholder="Masukkan nama suami">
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