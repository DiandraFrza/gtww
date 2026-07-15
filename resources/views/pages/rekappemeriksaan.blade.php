@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')
@section('content')
<!-- Basic Inputs start -->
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
        width: 160px;
        min-width: 160px;
        max-width: 160px;
        left: 100px;
        background-color: #ffffff !important;
    }

    .third-col {
        width: 250px;
        min-width: 250px;
        max-width: 250px;
        left: 260px;
        background-color: #ffffff !important;
    }

    .fourth-col {
        width: 170px;
        min-width: 170px;
        max-width: 170px;
        left: 510px;
        background-color: #ffffff !important;
    }
</style>
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tabel Rekap Pemeriksaan</h4>
                </div>
                <div class="row" style="width: 100%; margin-left:0; border:1px solid transparent">
                    <div class="col-md-6 form-group" style="padding-left: 25px;">
                        <div class="form-group">
                            <label for="">Bulan : </label>
                            <div style="padding-left: 0;" class="col-md-12">
                                <select name="bulan" id="bulan" class="form-control">
                                    <option value="">--Select Here--</option>
                                    <option value="01">Janiari</option>
                                    <option value="02">Februari</option>
                                    <option value="03">Maret</option>
                                    <option value="04">April</option>
                                    <option value="05">Mei</option>
                                    <option value="06">Juni</option>
                                    <option value="07">Juli</option>
                                    <option value="08">Agustus</option>
                                    <option value="09">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                                <!-- <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="bulan" class="form-control bulan" placeholder="Select Month">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset> -->
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Jenis : </label>
                            <div style="padding-left: 0;" class="col-md-12">
                                <select id="jenis" class="form-control">
                                    <option value="">-- Select Here --</option>
                                    <option value="Laboratorium">Laboratorium</option>
                                    <option value="Radiologi">Radiologi</option>
                                    <option value="Elektromedis">Elektromedis</option>
                                    <option value="Fisik">Fisik</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 form-group" style="padding-left: 25px;">
                        <label for="">Tahun : </label>
                        <div style="padding-left:0" class="col-md-12">
                            <input type="text" id="tahun" class="form-control yearpicker" placeholder="Pilih tahun">
                        </div>
                        <div style="display: inline-flex; padding-top: 40px;">
                            <button class="btn btn-primary" id="terap" onclick="filter()" style="margin-right: 5px;">Terapkan</button>
                            <form action="{{ route('export.rekap.pemeriksaan') }}" method="post">
                                @csrf
                                <input type="hidden" id="hidebulan" name="bulan">
                                <input type="hidden" id="hidetahun" name="tahun">
                                <input type="hidden" id="hidejenis" name="jenis">
                                <button type="button" onclick="exportExcel()" class="btn btn-success" id="excel" disabled>Excel</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 table-responsive">
                            <table class="table table-striped" style="width:100%;text-align: center; font-size: 13px;" id="tabel_rekap">
                                <thead>
                                    <tr>
                                        <th class="sticky-col first-col" rowspan="3">No</th>
                                        <th class="sticky-col second-col" rowspan="3">Jenis Pemeriksaan</th>
                                        <th class="sticky-col third-col" rowspan="3">Pemeriksaan</th>
                                        <th class="sticky-col fourth-col" style="text-align: right;">Tgl : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{$i}}">
                                            @if($i < 10) 0{{$i}} @else {{$i}} @endif </th>
                                                @endfor
                                    </tr>
                                    <tr>
                                        <th class="sticky-col fourth-col" style="text-align: right;">Jml Pemeriksaan : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{'pemeriksaan'.$i}}">0</th>
                                            @endfor
                                    </tr>
                                    <tr>
                                        <th class="sticky-col fourth-col" style="text-align: right;">Total Pemeriksaan : </th>
                                        @for($i=1; $i<=31; $i++) <th id="{{$i}}" style="text-align:center">Pemeriksaan</th>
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
<script src="{{ asset('js/yearpicker.js') }}"></script>
<script>
    var header = [];
    var spin = '<div class="spinner-border spinner-border-sm mr-3" role="status">' +
        '<span class="sr-only">Loading...</span>' +
        '</div>'+
        'Harap tunggu, sedang mengambil data...';

    $(document).ready(function() {

        // $('.bulan').pickadate({
        //     format: 'mm',
        //     editable: true,
        //     selectMonths: true,
        //     selectYears: true,
        //     min: [1945, 1, 1],
        //     max: [2030, 12, 31]
        // });

        $('.yearpicker').yearpicker();
    });

    function detail(param) {
        console.log(header);
        var ret = '';
        for (let j = 1; j <= 31; j++) {
            var tot = 0;
            for (let i = 0; i < header.length; i++) {
                var tanggal = header[i].tanggal.split('-');
                if (tanggal[2] == j && param == header[i].layanan) {
                    tot += header[i].jumlah;
                } else if (tanggal[2] == ('0' + j) && param == header[i].layanan) {
                    tot += header[i].total;
                }
            }
            if (tot == 0) {
                ret += '<td>0</td>';
            } else {
                ret += '<td>' + tot + '</td>';
            }
            tot = 0;
        }
        return ret;
    }

    function filter() {
        var bulan = document.getElementById("bulan").value;
        var tahun = document.getElementById("tahun").value;
        var jenis = $('#jenis').val();
        if (bulan == "") {
            alert('Pilih bulan terlebih dahulu');
        } else if (tahun == '') {
            alert('Pilih tahun terlebih dahulu');
        } else if (jenis == '') {
            alert('Pilih jenis pemeriksaan terlebih dahulu');
        } else {
            $('#hidebulan').val(bulan);
            $('#hidetahun').val(tahun);
            $('#hidejenis').val(jenis);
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
            var formdata = {
                'bulan': bulan,
                'tahun': tahun,
                'jenis': jenis
            };

            $('#tabelrekap').html('<tr style="text-align:left"><td colspan="35">'+spin+'</td></tr>');

            $.ajax({
                url: '{{ route("ajax.rekap.pemeriksaan") }}',
                data: formdata,
                success: function(result) {
                    if (result == null) {
                        return;
                    }
                    header = result.header;
                    console.log(result);
                    var itung = 0;
                    for (let i = 1; i <= 31; i++) {
                        for (let j = 0; j < result.header.length; j++) {
                            var tgl = result.header[j].tanggal.split('-');
                            if (tgl[2] == i) {
                                itung += result.header[j].jumlah;
                            }
                        }
                        $('#pemeriksaan' + i).html(itung);
                        itung = 0;
                    }

                    var inshtml = '';
                    for (let i = 0; i < result.side.length; i++) {
                        inshtml += '<tr>' +
                            '<td class="sticky-col first-col">' + (i + 1) + '</td>' +
                            '<td class="sticky-col second-col">' + result.side[i].jenis + '</td>' +
                            '<td class="sticky-col third-col">' + result.side[i].layanan + '</td>' +
                            '<td class="sticky-col fourth-col">' + result.side[i].jumlah + '</td>' +
                            detail(result.side[i].layanan) +
                            '</tr>';
                    }

                    $('#tabelrekap').html(inshtml);
                }
            });
        }
    }

    function exportExcel(filename = '') {
        var downloadLink;
        var dataType = 'application/vnd.ms-excel';
        var tableSelect = document.getElementById('tabel_rekap');
        var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

        // Specify file name
        filename = filename ? filename + '.xls' : 'Rekap Pemeriksaan.xls';

        // Create download link element
        downloadLink = document.createElement("a");

        document.body.appendChild(downloadLink);

        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['\ufeff', tableHTML], {
                type: dataType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // Create a link to the file
            downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

            // Setting the file name
            downloadLink.download = filename;

            //triggering the function
            downloadLink.click();
        }
    }
</script>
@endsection