@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')
@section('content')
<!-- Basic Inputs start -->
<!-- <style>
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
        left:260px;
        background-color: #ffffff !important;
    }

    .fourth-col {
        width: 170px;
        min-width: 170px;
        max-width: 170px;
        left:510px;
        background-color: #ffffff !important;
    }
</style> -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tabel Laporan Pemeriksaan</h4>
                </div>
                <div class="row" style="width: 100%; margin-left:0; border:1px solid transparent">
                    <div class="col-md-4 form-group" style="padding-left: 25px;">
                        <label for="">Tanggal Dari : </label>
                        <div style="padding-left: 0;" class="col-md-12">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="from" class="form-control tanggal" placeholder="Select Month">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="">Tanggal Sampai : </label>
                        <div style="padding-left: 0;" class="col-md-12">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="to" class="form-control tanggal" placeholder="Select Month">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="">Pengirim : </label>
                        <div style="padding-left: 0;" class="col-md-12">
                            <select id="pengirim" class="form-control">
                                <option value="">-- Select Here --</option>
                                <option value="semua">Semua</option>
                                @foreach($perujuk as $p)
                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12 form-group" style="padding-left: 25px; text-align: center;">
                        <div style="display: inline-flex;">
                            <button class="btn btn-primary" id="terap" onclick="filter()" style="margin-right: 5px;">Terapkan</button>
                            <form action="{{ route('export.laporan.pemeriksaan') }}" method="post">
                                @csrf
                                <input type="hidden" id="hidefrom" name="from">
                                <input type="hidden" id="hideto" name="to">
                                <input type="hidden" id="hidepengirim" name="pengirim">
                                <button type="submit" class="btn btn-success" id="excel" disabled>Excel</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 table-responsive">
                            <table class="table table-striped" style="width:100%;text-align: center; font-size: 13px;" id="tabelku">
                                <thead>
                                    <tr class="text-center">
                                        <th>No</th>
                                        <th>No. Lab</th>
                                        <th>Tanggal</th>
                                        <th>Nama Pasien</th>
                                        <th>Pengirim</th>
                                        <th>Jenis Pemeriksaan</th>
                                        <th>Pemeriksaan</th>
                                        <th>Cara Bayar</th>
                                        <th>Debt</th>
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
        $('.tanggal').pickadate({
            format: 'dd-mm-yyyy',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });
    });

    function filter() {
        var from = document.getElementById("from").value;
        var to = document.getElementById("to").value;
        var pengirim = $('#pengirim').val();
        if (from == "") {
            alert('Pilih tanggal dari terlebih dahulu');
        } else if (to == '') {
            alert('Pilih tanggal sampai terlebih dahulu');
        } else if (pengirim == '') {
            alert('Pilih pengirim terlebih dahulu');
        } else {
            $('#hidefrom').val(from);
            $('#hideto').val(to);
            $('#hidepengirim').val(pengirim);
            $('#excel').removeAttr('disabled');

            var ins = '';
            var formdata = {
                'from': from,
                'to': to,
                'pengirim': pengirim
            };

            $.ajax({
                url: '{{ route("ajax.laporan.pemeriksaan") }}',
                data: formdata,
                success: function(result) {
                    if (result == null) {
                        return
                    }
                    console.log(result);
                    var jenisperiksa = '';
                    for (let i = 0; i < result.length; i++) {
                        for (let j = 0; j < result[i].order_pemeriksaan.length; j++) {
                            var byr = ''; var jmlbyr='';
                            if (j == 0) {
                                if (result[i].pembayaran.length > 0) {
                                    byr = result[i].pembayaran[j].jenis_bayar;
                                    jmlbyr = result[i].pembayaran[j].nilai.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                }
                                ins += '<tr>' +
                                    '<td>' + (i + 1) + '</td>' +
                                    '<td>' + result[i].noreg + '</td>' +
                                    '<td>' + result[i].tanggal + '</td>' +
                                    '<td>' + result[i].pasien + '</td>' +
                                    '<td>' + result[i].perujuk + '</td>' +
                                    '<td>' + result[i].order_pemeriksaan[j].jenis + '</td>' +
                                    '<td>' + result[i].order_pemeriksaan[j].layanan + '</td>' +
                                    '<td>' + byr + '</td>' +
                                    '<td>' + jmlbyr + '</td>' +
                                    '</tr>';
                            } else {
                                var jns = '';
                                if (jenisperiksa != result[i].order_pemeriksaan[j].jenis) {
                                    jns = result[i].order_pemeriksaan[j].jenis;
                                };
                                ins += '<tr>' +
                                    '<td></td>' +
                                    '<td></td>' +
                                    '<td></td>' +
                                    '<td></td>' +
                                    '<td></td>' +
                                    '<td>' + jns + '</td>' +
                                    '<td>' + result[i].order_pemeriksaan[j].layanan + '</td>' +
                                    '<td></td>' +
                                    '<td></td>' +
                                    '</tr>';
                            }
                            jenisperiksa = result[i].order_pemeriksaan[j].jenis;
                        }
                    }

                    var tot = 0;

                    for (let i = 0; i < result.length; i++) {
                        for (let j = 0; j < result[i].pembayaran.length; j++) {
                            tot += parseInt(result[i].pembayaran[j].nilai);
                        }
                    }

                    ins += '<tr>' +
                        '<td colspan="8" style="text-align:right">TOTAL</td>' +
                        '<td>' + tot.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                        '</tr>';

                    $('#tabelrekap').html(ins);
                }
            });
        }
    }
</script>
@endsection