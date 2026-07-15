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
                    <h4 class="card-title">Form Ubah Pasien</h4>
                    <a class="btn btn-success" href="{{ route('form.foto.pasien', ['id' => $pasien[0]->id]) }}">Ambil Foto</a>
                </div>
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
                    @foreach($pasien as $pas)
                    <form action="{{ route('ubahpasien') }}" method="post" class="row">
                        @csrf
                        <input type="hidden" name="id" value="{{$pas->id}}">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">NRM</label>
                                <input type="text" class="form-control" value="{{$pas->nrm}}" name="nrm" placeholder="Masukkan NRM" readonly >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">NIK</label>
                                <input type="number"  required="form-control" value="{{$pas->ktp}}" name="ktp" placeholder="Masukkan nomor induk KTP" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Sebutan</label>
                                <select name="sebutan" id="" class="form-control" >
                                    <option value="">--Select Here--</option>
                                    <option value="Tuan" @if($pas->sebutan == "Tuan"){{'selected'}}@endif>Tuan</option>
                                    <option value="Nyonya" @if($pas->sebutan == "Nyonya"){{'selected'}}@endif>Nyonya</option>
                                    <option value="Sdr" @if($pas->sebutan == "Sdr"){{'selected'}}@endif>Sdr</option>
                                    <option value="Sdri" @if($pas->sebutan == "Sdri"){{'selected'}}@endif>Sdri</option>
                                    <option value="By" @if($pas->sebutan == "By"){{'selected'}}@endif>By</option>
                                    <option value="An" @if($pas->sebutan == "An"){{'selected'}}@endif>An</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Nama</label>
                                <input type="text" required class="form-control" value="{{$pas->nama}}" name="nama" placeholder="Masukkan nama pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Jenis Kelamin</label>
                                <select name="jk" id="" class="form-control" required>
                                    <option value="">--Select Here--</option>
                                    <option value="L" @if($pas->jk == "L"){{'selected'}}@endif>Laki-Laki</option>
                                    <option value="P" @if($pas->jk == "P"){{'selected'}}@endif>Perempuan</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Tempat Lahir</label>
                                <input type="text" class="form-control" value="{{$pas->tempat_lahir}}" name="tempat_lahir" placeholder="Masukkan tempat lahir" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Tanggal Lahir</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input type="text" required id="tgllahir" class="form-control tanggal" name="tanggal_lahir" value="{{ date('d-m-Y', strtotime($pas->tanggal_lahir)) }}" placeholder="Select Date" onchange="countage()">
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Umur</label>
                                <input type="number" id="usia" value="{{$pas->umur}}" min="0" class="form-control" name="umur" placeholder="Masukkan umur pasien"  readonly>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
                                <input type="text" required class="form-control" value="{{$pas->alamat}}" name="alamat" placeholder="Masukkan alamat pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Provinsi</label>
                                <select name="prov" id="prov" style="width: 100%;" onchange="getCity(this.value)" class="form-control js-example-basic-single" >
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Kota</label>
                                <select name="kota" id="kota" style="width: 100%;" onchange="getKec(this.value)" class="form-control js-example-basic-single" >
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Kecamatan</label>
                                <select name="kec" id="kec" style="width: 100%;" onchange="getKel(this.value)" class="form-control js-example-basic-single" >
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Kelurahan</label>
                                <select name="kel" id="kel" style="width: 100%;" class="form-control js-example-basic-single" >
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Telepon</label>
                                <input type="number" class="form-control" value="{{$pas->telp}}" name="telp" min="0" placeholder="Masukkan nomor telepon pasien">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">No. HP</label>
                                <input type="number" class="form-control" value="{{$pas->hp}}" name="hp" min="0" placeholder="Masukkan nomor hp pasien">
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Email</label>
                                <input type="email" class="form-control" value="{{$pas->email}}" name="email" placeholder="Masukkan email pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Pekerjaan</label>
                                <input type="text" class="form-control" value="{{$pas->pekerjaan}}" name="pekerjaan" placeholder="Masukkan pekerjaan pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Pendidikan</label>
                                <select name="pendidikan" id="" style="width: 100%;" class="form-control js-example-basic-single" >
                                    <option value="">--Select Here--</option>
                                    <option value="Tidak Sekolah" @if($pas->pendidikan == "Tidak Sekolah"){{'selected'}}@endif>Tidak Sekolah</option>
                                    <option value="SD" @if($pas->pendidikan == "SD"){{'selected'}}@endif>SD</option>
                                    <option value="SMP" @if($pas->pendidikan == "SMP"){{'selected'}}@endif>SMP</option>
                                    <option value="SMA" @if($pas->pendidikan == "SMA"){{'selected'}}@endif>SMA</option>
                                    <option value="D3" @if($pas->pendidikan == "D3"){{'selected'}}@endif>D3</option>
                                    <option value="S1" @if($pas->pendidikan == "S1"){{'selected'}}@endif>S1</option>
                                    <option value="S2" @if($pas->pendidikan == "S2"){{'selected'}}@endif>S2</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Agama</label>
                                <select name="agama" id="" style="width: 100%;" class="form-control js-example-basic-single">
                                    <option value="">--Select Here--</option>
                                    <option value="Hindu" @if($pas->agama == "Hindu"){{'selected'}}@endif>Hindu</option>
                                    <option value="Katolik" @if($pas->agama == "Katolik"){{'selected'}}@endif>Katolik</option>
                                    <option value="Islam" @if($pas->agama == "Islam"){{'selected'}}@endif>Islam</option>
                                    <option value="Budha" @if($pas->agama == "Budha"){{'selected'}}@endif>Budha</option>
                                    <option value="Protestan" @if($pas->agama == "Budha"){{'Protestan'}}@endif>Protestan</option>
                                    <option value="Konghucu" @if($pas->agama == "Budha"){{'Konghucu'}}@endif>Konghucu</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Istri</label>
                                <input type="text" class="form-control" value="{{$pas->istri}}" name="istri" placeholder="Masukkan nama istri pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Suami</label>
                                <input type="text" class="form-control" value="{{$pas->suami}}" name="suami" placeholder="Masukkan nama suami pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Ayah</label>
                                <input type="text" class="form-control" value="{{$pas->ayah}}" name="ayah" placeholder="Masukkan nama ayah pasien" >
                            </div>
                            <div class="form-group">
                                <label class="text-bold-600" for="exampleInputEmail1">Ibu</label>
                                <input type="text" class="form-control" value="{{$pas->ibu}}" name="ibu" placeholder="Masukkan nama ibu pasien" >
                            </div>
                            <div class="form-group" style="text-align: center; padding-top:25px;">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                    </form>
                    @endforeach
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
    var opt = '<option value="">--Select Here--</option>';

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

                $('#kota').html(ins);
            }
        });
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

                $('#kec').html(ins);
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

                $('#kel').html(ins);
            }
        });
    }

    function countage() {
        var tgl = new Date();
        var birth = new Date(document.getElementById('tgllahir').value);
        var diff = tgl.getTime() - birth.getTime();
        var usia = Math.floor(diff / (1000 * 60 * 60 * 24 * 365.25));
        console.log(usia);
        document.getElementById('usia').value = usia;
    }

    $(document).ready(function() {

        $('#kota').html(opt);
        $('#kec').html(opt);
        $('#kel').html(opt);

        $.ajax({
            url: "https://dev.farizdotid.com/api/daerahindonesia/provinsi",
            success: function(result) {
                var hasil = result.provinsi;
                var ins = '';
                ins += opt;
                for (let i = 0; i < hasil.length; i++) {
                    ins += '<option value="' + hasil[i].id + '-' + hasil[i].nama + '">' + hasil[i].nama + '</option>'
                }

                $('#prov').html(ins);
            }
        });

        $('#tgllahir').pickadate({
            format: 'dd-mm-yyyy',
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });

    });
</script>
@endsection