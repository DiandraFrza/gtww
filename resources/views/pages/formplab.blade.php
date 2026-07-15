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
                    <h4 class="card-title">Form Hasil Penunjang Laboratorium</h4>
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
                    <form class="row" method="post" action="{{ route('post.hp.lab') }}" onsubmit="setHasil()">
                        @csrf
                        <input type="hidden" name="noreg" value="{{ $id }}">
                        <input type="hidden" name="hasil" id="result">
                        <input type="hidden" name="ket" id="keterangan">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Tanggal</label>
                                <fieldset class="form-group position-relative has-icon-left">
                                    <input class="form-control" readonly name="tanggal" type="text" value="{{date('d-m-Y', strtotime($pendaftaran->tanggal))}}" />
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
                        <div class="col-lg-12" style="padding-right: 0;">
                            <!-- <button class="btn btn-primary pull-right">Cetak</button> -->
                            <input type="submit" class="btn btn-primary mr-1 pull-right" value="Simpan" />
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
    var data = [];
    var result = [];
    var html = '';
    var namagrup = '';
    var tabel = [];
    var keterangan = [];
    var tabelins = '';
    var ksh = <?php if($pendaftaran->kesimpulanSaranHematologi != null){ echo $pendaftaran->kesimpulanSaranHematologi; } else { ?>[]<?php } ?>;
    var ksk = <?php if($pendaftaran->kesimpulanSaranKimia != null){ echo $pendaftaran->kesimpulanSaranKimia; } else { ?>[]<?php } ?>;
    var ksn = <?php if($pendaftaran->kesimpulanSaranNarkoba != null){ echo $pendaftaran->kesimpulanSaranNarkoba; } else { ?>[]<?php } ?>;
    var ksu = <?php if($pendaftaran->kesimpulanSaranUrine != null){ echo $pendaftaran->kesimpulanSaranUrine; } else { ?>[]<?php } ?>;
    var n = '';
    var spin = '<div class="spinner-border" role="status">' +
        '<span class="sr-only">Loading...</span>' +
        '</div>';
    var globalhasil = [];
    $(document).ready(function() {
        $('#show').html(spin);
        var kei = <?php echo $keterangan; ?>;
        $.ajax({
            url: "../../../data/penunjang/lab/" + <?php echo $id ?>,
            success: function(result) {
                var h = JSON.parse(result);
                var hasil = h.master;
                var hp = h.hasil;
                globalhasil = h.master;
                for (let a = 0; a < hasil.length; a++) {
                    if (hasil[a].nama_grup != namagrup) {
                        tabel.push(hasil[a].nama_grup);
                    }
                    namagrup = hasil[a].nama_grup;
                }
                //maketabel

                for (let t = 0; t < tabel.length; t++) {
                    var masuk = '';
                    var valkei = '';
                    var kshema = '';

                    for (let x = 0; x < kei.length; x++) {
                        if (kei[x].nama_grup == tabel[t]) {
                            valkei = kei[x].keterangan;
                        }
                    }
                    // if (tabel[t] == 'Hematologi') {
                    //     console.log(tabel);
                    //     if (ksh != null) {
                    //         kshema += '<tr>' +
                    //             '<td>Kesimpulan</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksh.kesimpulan ? ksh.kesimpulan : '' + '</td>' +
                    //             '</tr>' +
                    //             '<tr>' +
                    //             '<td>Saran</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksh.saran ? ksh.saran : '' + '</td>' +
                    //             '</tr>';
                    //     }
                    // }else if (tabel[t] == 'Fungsi Ginjal' || tabel[t] == "Fungsi Hati" || tabel[t] == 'Lemak' || tabel[t] == 'Gula Darah') {
                    //     if (ksk != null) {
                    //         kshema += '<tr>' +
                    //             '<td>Kesimpulan</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksk.kesimpulan ? ksk.kesimpulan : '' + '</td>' +
                    //             '</tr>' +
                    //             '<tr>' +
                    //             '<td>Saran</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksk.saran ? ksk.saran : '' + '</td>' +
                    //             '</tr>';
                    //     }
                    // }else if (tabel[t] == 'Narkoba') {
                    //     if (ksn != null) {
                    //         kshema += '<tr>' +
                    //             '<td>Kesimpulan</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksn.kesimpulan ? ksn.kesimpulan : '' + '</td>' +
                    //             '</tr>' +
                    //             '<tr>' +
                    //             '<td>Saran</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksn.saran ? ksn.saran : '' + '</td>' +
                    //             '</tr>';
                    //     }
                    // }else if (tabel[t] == 'Urin Lengkap') {
                    //     if (ksu != null) {
                    //         kshema += '<tr>' +
                    //             '<td>Kesimpulan</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksu.kesimpulan ? ksu.kesimpulan : '' + '</td>' +
                    //             '</tr>' +
                    //             '<tr>' +
                    //             '<td>Saran</td>' +
                    //             '<td colspan="3" style="text-align:left">' + ksu.saran ? ksu.saran : '' + '</td>' +
                    //             '</tr>';
                    //     }
                    // }

                    var ket = '<tr>' +
                        '<td >Keterangan </td>' +
                        '<td colspan="3"><input type="text" value="' + valkei + '" id="ket' + t + '" class="form-control"/></td>' +
                        '</tr>';

                    for (let m = 0; m < hasil.length; m++) {
                        if (hasil[m].nama_grup == tabel[t]) {
                            n = '';
                            var field = '';
                            if (hp[0] != null) {
                                for (let z = 0; z < hp.length; z++) {
                                    if (hp[z].id_pemeriksaan == hasil[m].id && hp[z].id_hasil == hasil[m].idhasil) {
                                        n = hp[z].nilai_hasil;
                                        break;
                                    }
                                }
                            }
                            if (hasil[m].jenishasil == "Reaktif Non Reaktif" || hasil[m].jenishasil == "Negatif Positif" || hasil[m].jenishasil == "Text") {
                                field = '<input class="form-control" value="' + n + '" id="nilai' + hasil[m].idhasil + '" type="text" />'
                            } else {
                                field = '<input class="form-control" value="' + n + '" step="0.01" id="nilai' + hasil[m].idhasil + '" type="number" min="0"/>';
                            }
                            masuk += '<tr style="text-align:center">' +
                                '<td width="20%">' + hasil[m].nama_hasil + '</td>' +
                                '<td width="20%">' + field + '</td>' +
                                '<td width="35%">' + hasil[m].nilai_rujukan + '</td>' +
                                '<td width="25%">' + hasil[m].metode + '</td></tr>';
                        }
                    }

                    tabelins += '<table class="table table-striped" style="margin-top:25px; margin-bottom:25px">' +
                        '<thead>' +
                        '<tr>' +
                        '<th style="text-align:center" colspan="4">' + tabel[t] + '</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tbody>' +
                        masuk +
                        kshema +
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
            result.push({
                'id_pemeriksaan': globalhasil[i].id,
                'id_hasil': globalhasil[i].idhasil,
                'grup_hasil': globalhasil[i].nama_grup,
                'nama_hasil': globalhasil[i].nama_hasil,
                'nilai_rujukan': globalhasil[i].nilai_rujukan,
                'nilai_hasil': $('#nilai' + globalhasil[i].idhasil).val(),
                'metode': globalhasil[i].metode
            });
        }

        for (let j = 0; j < tabel.length; j++) {
            keterangan.push({
                'id': <?php echo $id; ?>,
                'grup': tabel[j],
                'keterangan': $('#ket' + j).val()
            });
        }
        $('#result').val(JSON.stringify(result));
        $('#keterangan').val(JSON.stringify(keterangan));
    }
</script>
@endsection