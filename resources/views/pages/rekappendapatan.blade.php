@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<style>
    .sticky-col {
        position: -webkit-sticky;
        position: sticky;
        background-color: white;
    }

    .first-col {
        width: 100px;
        min-width: 100px;
        max-width: 100px;
        left: 0px;
        background-color: #ffffff !important;
    }

    .second-col {
        width: 250px;
        min-width: 250px;
        max-width: 250px;
        left: 100px;
        background-color: #ffffff !important;
    }

    .third-col {
        width: 200px;
        min-width: 200px;
        max-width: 200px;
        left: 350px;
        background-color: #ffffff !important;
    }
</style>
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tabel Rekap Pendapatan</h4>
                </div>
                <div class="row" style="width: 100%; margin-left:0; border:1px solid transparent">
                    <div class="col-md-12" style="display: inline-flex; align-items:center; padding-left: 25px;">
                        <label for="">Bulan : </label>
                        <div style="margin-top: 15px;" class="col-md-4">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="bulan" class="form-control bulan" placeholder="Select Month">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                        <label for="">Tahun : </label>
                        <div style="margin-top: 15px;" class="col-md-4">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="tahun" class="form-control tahun" placeholder="Select Year">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>

                        <button class="btn btn-primary" id="terap" onclick="filter()" style="margin-right: 5px;">Terapkan</button>
                        <form action="{{ route('export.rekap.pendapatan') }}" method="post">
                            @csrf
                            <input type="hidden" id="hidebulan" name="bulan">
                            <input type="hidden" id="hidetahun" name="tahun">
                            <button type="submit" class="btn btn-success" id="excel" disabled>Excel</button>
                        </form>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 table-responsive">
                            <table class="table table-striped" style="width:100%;text-align: center; font-size: 13px;">
                                <thead>
                                    <tr>
                                        <th class="sticky-col first-col" rowspan="4">No</th>
                                        <th class="sticky-col second-col" rowspan="4">Pengirim</th>
                                        <th class="sticky-col third-col" style="text-align: right;">Tgl : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{$i}}">
                                            @if($i < 10) 0{{$i}} @else {{$i}} @endif </th>
                                                @endfor
                                    </tr>
                                    <tr>
                                        <th class="sticky-col third-col" style="text-align: right;">Jml Pendapatan : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{'pendapatan'.$i}}">Rp. - </th>
                                            @endfor
                                    </tr>
                                    <tr>
                                        <th class="sticky-col third-col" style="text-align: right;">Jml Pasien : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{'totpasien'.$i}}">0</th>
                                            @endfor
                                    </tr>
                                    <tr>
                                        <th class="sticky-col third-col" style="text-align: right;">Total Pendapatan : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{$i}}" style="text-align:center">PENDAPATAN</th>
                                            @endfor
                                    </tr>
                                </thead>
                                <tbody id="tabelrekap">
                                </tbody>
                            </table>
                        </div>
                    </div>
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
    var header = [];
    $(document).ready(function() {

        $('.bulan').pickadate({
            format: 'mm',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });

        $('.tahun').pickadate({
            format: 'yyyy',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });
    });

    function detail(param) {
        console.log(header);
        var ret = '';
        for (let j = 1; j <= 31; j++) {
            var tot = 0;
            for (let i = 0; i < header.length; i++) {
                var tanggal = header[i].tanggal.split('-');
                if (tanggal[2] == j && param == header[i].id_perujuk) {
                    tot = header[i].total;
                } else if (tanggal[2] == ('0' + j) && param == header[i].id_perujuk) {
                    tot = header[i].total;
                }
            }
            if (tot == 0) {
                ret += '<td>Rp. -</td>';
            } else {
                ret += '<td>Rp. ' + tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>';
            }
            tot = 0;
        }
        return ret;
    }

    function filter() {
        var bulan = document.getElementById("bulan").value;
        var tahun = document.getElementById("tahun").value;
        if (bulan == "") {
            alert('Pilih bulan terlebih dahulu');
        } else if (tahun == '') {
            alert('Pilih tahun terlebih dahulu');
        } else {
            $('#hidebulan').val(bulan);
            $('#hidetahun').val(tahun);
            $('#excel').removeAttr('disabled');
            for (let i = 1; i <= 31; i++) {
                if (i < 10) {
                    var tgl = '0' + i + '/' + bulan + '/' + tahun;
                } else {
                    var tgl = i + '/' + bulan + '/' + tahun;
                }
                $('#' + i).html(tgl)
            }

            var ins = '';

            $.ajax({
                url: '../data/rekap/pendapatan/' + bulan + '/' + tahun,
                success: function(result) {
                    if (result == null) {
                        return;
                    }
                    console.log(result);
                    var value = 0;
                    header = result.header;
                    for (let j = 1; j <= 31; j++) {
                        for (let i = 0; i < result.header.length; i++) {
                            var tanggal = result.header[i].tanggal.split('-');
                            if (j < 10) {
                                if ('0' + j == tanggal[2]) {
                                    value += result.header[i].total;
                                }
                            } else {
                                if (j == tanggal[2]) {
                                    value += result.header[i].total;
                                }
                            }
                        }
                        $('#pendapatan' + j).html('Rp. ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, "."));
                        value = 0;

                        var totpas = 0;
                        for (let k = 0; k < result.pasien.length; k++) {
                            var tglp = result.pasien[k].tanggal.split('-');
                            if (tglp[2] == j) {
                                totpas = result.pasien[k].totalpasien
                            }
                        }

                        $('#totpasien' + j).html(totpas);
                    }

                    for (let k = 0; k < result.side.length; k++) {
                        ins += '<tr>' +
                            '<td class="sticky-col first-col">' + (k + 1) + '</td>' +
                            '<td class="sticky-col second-col">' + result.side[k].perujuk[0].nama + '</td>' +
                            '<td class="sticky-col third-col">Rp. ' + result.side[k].total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                            detail(result.side[k].id_perujuk) +
                            '</tr>';
                    }
                    $('#tabelrekap').html(ins);
                }
            });
        }
    }
</script>
@endsection