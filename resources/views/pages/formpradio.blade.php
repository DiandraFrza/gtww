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
                    <h4 class="card-title">Form Hasil Penunjang Radiologi</h4>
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
                    <form class="row" method="post" action="{{ route('post.hp.radio') }}" onsubmit="setHasil()">
                        @csrf
                        <input type="hidden" id="result" name="hasil">
                        <input type="hidden" id="keterangan" name="ket">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Tanggal</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input class="form-control" name="tanggal" readonly type="text" value="{{date('d-m-Y', strtotime($pendaftaran->tanggal))}}" />
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                            <div class="form-group">
                                <label for="">No. Telepon</label>
                                <input class="form-control" type="text" value="{{$pendaftaran->telp}}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Usia</label>
                                <input class="form-control" type="text" value="{{$pendaftaran->usia}}" readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">No. RM</label>
                                <input class="form-control" type="text" value="{{$pendaftaran->norm}}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Kelamin</label>
                                <input class="form-control" type="text" value="@if($pendaftaran->jk=='L'){{'Laki-Laki'}}@else{{'Perempuan'}}@endif" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Alamat</label>
                                <input class="form-control" type="text" value="{{$pendaftaran->alamat}}" readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Pasien</label>
                                <input class="form-control" type="text" value="{{$pendaftaran->pasien}}" readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Tanggal Lahir</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input class="form-control" readonly type="text" value="{{date('d-m-Y', strtotime($pendaftaran->tanggal_lahir))}}" />
                                    <div class="form-control-position">
                                        <i class='bx bx-calendar'></i>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="">Catatan</label>
                                <textarea type="text" rows="5" class="form-control" name="catatan" readonly>{{$pendaftaran->catatan}}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-12" id="show">
                        </div>
                        <div class="col-lg-12">
                            <!-- <button class="btn btn-primary pull-right">Cetak</button> -->
                            <input type="submit" value="Simpan" class="btn btn-primary mr-1 pull-right" />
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
    var tabelins = '';
    var globalhasil = [];
    var result = [];
    var keterangan = [];
    var ksr = [];
    $(document).ready(function() {
        $.ajax({
            url: "../../../data/penunjang/radio/" + <?php echo $id ?>,
            success: function(result) {
                var hasil = JSON.parse(result);
                var has = hasil.hasil;
                console.log(hasil);
                globalhasil = hasil.pemeriksaan;
                // var ksrs = '<tr>'+
                // '<td style="text-align:right">Kesimpulan : </td>'+
                // '<td>'+ksr.kesimpulan+'</td>'+
                // '</tr>'+
                // '<tr>'+
                // '<td style="text-align:right">Saran : </td>'+
                // '<td>'+ksr.saran+'</td>'+
                // '</tr>';
                for (let i = 0; i < hasil.pemeriksaan.length; i++) {
                    var masuk = '';
                    var ket = '<tr>' +
                        '<td >Keterangan </td>' +
                        '<td ><input type="text" class="form-control" id="keterangan' + hasil.pemeriksaan[i].idmaster + '" value="' + hasil.pemeriksaan[i].keterangan + '"/></td>' +
                        '</tr>';
                    for (let j = 0; j < hasil.pemeriksaan[i].hasilradio.length; j++) {
                        var a = hasil.pemeriksaan[i].hasilradio[j].default_teks;
                        if (has[0] != null) {
                            for (let k = 0; k < has.length; k++) {
                                if (hasil.pemeriksaan[i].hasilradio[j].id == has[k].id_hasil) {
                                    a = has[k].nilai_hasil;
                                    break;
                                }
                            }
                        }
                        masuk += '<tr>' +
                            '<td width="25%" style="text-align:right">' + hasil.pemeriksaan[i].hasilradio[j].nama_hasil + ' : </td>' +
                            '<td width="75%" style="text-align:center"><textarea rows="4" class="form-control" id="nilai' + hasil.pemeriksaan[i].hasilradio[j].id + '">' + a + '</textarea></td>' +
                            '</tr>';
                    }
                    tabelins += '<table class="table table-striped" style="margin-top:25px; margin-bottom:25px">' +
                        '<thead>' +
                        '<tr>' +
                        '<th style="text-align:center" colspan="2">' + hasil.pemeriksaan[i].layanan + '</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>' +
                        masuk +
                        // ksrs+
                        ket +
                        '</tbody>' +
                        '</table>';
                }
                $('#show').html(tabelins);
            }
        });
    });

    function setHasil() {
        for (let i = 0; i < globalhasil.length; i++) {
            for (let j = 0; j < globalhasil[i].hasilradio.length; j++) {
                result.push({
                    'id_pemeriksaan': globalhasil[i].id,
                    'id_hasil': globalhasil[i].hasilradio[j].id,
                    'nama_hasil': globalhasil[i].hasilradio[j].nama_hasil,
                    'nilai_hasil': $('#nilai' + globalhasil[i].hasilradio[j].id).val()
                });
            }
            keterangan.push({
                'id': globalhasil[i].idmaster,
                'keterangan': $('#keterangan' + globalhasil[i].idmaster).val()
            });
        }
        $('#result').val(JSON.stringify(result));
        $('#keterangan').val(JSON.stringify(keterangan));
    }
</script>
@endsection