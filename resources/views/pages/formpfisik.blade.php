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
                    <h4 class="card-title">Form Hasil Penunjang Fisik</h4>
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
                    <form class="row" method="post" action="{{ route('post.hp.fisik') }}" onsubmit="setHasil()">
                        @csrf
                        <input type="hidden" name="hasil" id="result">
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
                        <div class="col-lg-12 text-center" id="show">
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
    var result = [];
    var tabel = [];
    var keterangan = [];
    var namagrup = '';
    var ksf = [];
    var spin = '<div class="spinner-border" role="status">' +
        '<span class="sr-only">Loading...</span>' +
        '</div>';
    var globalhasil = [];
    $(document).ready(function() {
        $('#show').html(spin);
        var kete = <?php echo $keterangan; ?>;
        $.ajax({
            url: "../../../data/penunjang/fisik/" + <?php echo $id ?>,
            success: function(result) {
                var hasil = JSON.parse(result);
                globalhasil = hasil.pemeriksaan;
                tabel = hasil.grup;
                console.log(hasil);
                var ins = '';
                var ket = '';
                for (let k = 0; k < hasil.grup.length; k++) {
                    var masuk = '';
                    var kei = '';
                    var ksfd = '';
                    for (let u = 0; u < kete.length; u++) {
                        if (hasil.grup[k].nama_grup == kete[u].nama_grup) {
                            kei = kete[u].keterangan;
                            break;
                        }
                    }
                    if (ksf != null) {
                        ksfd += '<tr>' +
                            '<td>Kesimpulan</td>' +
                            '<td>'+ksf.kesimpulan+'</td>' +
                            '</tr>'+
                            '<tr>' +
                            '<td>Saran</td>' +
                            '<td>'+ksf.saran+'</td>' +
                            '</tr>';
                    }
                    ket = '<table class="table table-striped">' +
                        '<tr>' +
                        '<td style="width:26%">Keterangan</td>' +
                        '<td><input class="form-control" id="ket' + k + '" value="' + kei + '"/></td>' +
                        '</tr></table>';
                    for (let l = 0; l < hasil.pemeriksaan.length; l++) {
                        if (hasil.grup[k].nama_grup == hasil.pemeriksaan[l].nama_grup) {
                            var ni = '';
                            if (hasil.hasilfisik[0] != null) {
                                for (let z = 0; z < hasil.hasilfisik.length; z++) {
                                    if (hasil.hasilfisik[z].id_hasil == hasil.pemeriksaan[l].id) {
                                        ni = hasil.hasilfisik[z].nilai_hasil;
                                        break;
                                    }
                                }
                            }
                            var inp = '';
                            if (ni == '') {
                                inp = hasil.pemeriksaan[l].default_teks;
                            } else {
                                inp = ni;
                            }
                            masuk += '<tr>' +
                                '<td>' + hasil.pemeriksaan[l].nama_hasil + '</td>' +
                                '<td><input class="form-control" id="nilai' + hasil.pemeriksaan[l].id + '" value="' + inp + '"/></td>' +
                                '</tr>';
                        }
                    }
                    ins += '<table class="table table-striped">' +
                        '<thead>' +
                        '<tr>' +
                        '<th colspan="2">' + hasil.grup[k].nama_grup + '</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>' +
                        masuk +
                        ksfd +
                        ket +
                        '</tbody>' +
                        '</table>';
                }

                $('#show').html(ins);
            }
        });
    });

    function setHasil() {
        for (let i = 0; i < globalhasil.length; i++) {
            result.push({
                'id_pemeriksaan': globalhasil[i].idpemeriksaan,
                'id_hasil': globalhasil[i].id,
                'grup_hasil': globalhasil[i].nama_grup,
                'nama_hasil': globalhasil[i].nama_hasil,
                'nilai_hasil': $('#nilai' + globalhasil[i].id).val(),
            });
        }

        for (let j = 0; j < tabel.length; j++) {
            keterangan.push({
                'id': <?php echo $id; ?>,
                'grup': tabel[j].nama_grup,
                'keterangan': $('#ket' + j).val()
            });
        }

        $('#result').val(JSON.stringify(result));
        $('#keterangan').val(JSON.stringify(keterangan));
    }
</script>
@endsection