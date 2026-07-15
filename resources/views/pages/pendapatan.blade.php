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
                    <h4 class="card-title">Tabel Pendapatan</h4>
                </div>
                <div class="row" style="width: 100%; margin-left:0; border:1px solid transparent">
                    <div class="col-md-12" style="display: inline-flex; align-items:center; padding-left: 25px;">
                        <label for="">Tanggal : </label>
                        <div style="margin-top: 15px;" class="col-md-4">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="from" class="form-control tanggal" placeholder="Select Date">
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                        <label for="">Jam : </label>
                        <div style="margin-top: 15px;" class="col-md-2">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="jamfrom" class="form-control jam" placeholder="Select Hour">
                                <div class="form-control-position">
                                    <i class='bx bx-time'></i>
                                </div>
                            </fieldset>
                        </div>
                        <label for="">s/d</label>
                        <div style="margin-top: 15px;" class="col-md-2">
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="jamto" class="form-control jam" placeholder="Select Hour">
                                <div class="form-control-position">
                                    <i class='bx bx-time'></i>
                                </div>
                            </fieldset>
                        </div>
                        <button class="btn btn-primary" id="terap" onclick="filter()" style="margin-right: 5px;">Terapkan</button>
                        <form action="{{ route('exportpendapatan') }}" method="post">
                            @csrf
                            <input type="hidden" id="infrom" name="from">
                            <input type="hidden" id="injfrom" name="jfrom">
                            <input type="hidden" id="injto" name="jto">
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
                                        <th>No. Lab</th>
                                        <th>Nama Pasien</th>
                                        <th>Nama Pengirim</th>
                                        <th>Cara Bayar</th>
                                        <th>Debt</th>                                        
                                    </tr>
                                </thead>
                                <tbody id="tabeldaftar">
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-7"></div>
                        <div class="col-lg-5 table-responsive">
                            <table class="table table-striped" style="text-align: center; font-size: 13px;">
                                <thead>
                                    <tr>
                                        <th style="width: 100px;">Cara Bayar</th>
                                        <th style="width: 10px;">Qty</th>
                                        <th style="width: 300px;">Total</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelkecil">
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
    $(document).ready(function() {

        $('.tanggal').pickadate({
            format: 'dd-mm-yyyy',
            editable: true,
            selectMonths: true,
            selectYears: true,
            min: [1945, 1, 1],
            max: [2030, 12, 31]
        });

        $('.jam').pickatime({
            format: 'HH:i',
            editable: true,
        })
    });

    function filter() {
        var from = document.getElementById("from").value;
        // var to = document.getElementById("to").value;
        var jfrom = document.getElementById("jamfrom").value;
        var jto = document.getElementById("jamto").value;
        if (from == "") {
            alert('Pilih tanggal terlebih dahulu');
        } else if (jfrom == "" || jto == "") {
            alert('Pilih jam terlebih dahulu');
        } else {
            document.getElementById("infrom").value = from;
            document.getElementById("injfrom").value = jfrom;
            document.getElementById("injto").value = jto;

            $('#excel').removeAttr('disabled');

            $.ajax({
                url: './data/pendapatan/' + from + '/' + jfrom + '/' + jto,
                success: function(result) {
                    var hasil = JSON.parse(result);
                    console.log(hasil);
                    var besar = ''; var kecil = ''; var totb = 0; var totk = 0;
                    for (let i = 0; i < hasil.besar.length; i++) {
                        besar += '<tr>'+
                        '<td>'+hasil.besar[i].norm+'</td>'+
                        '<td>'+hasil.besar[i].pasien+'</td>'+
                        '<td>'+hasil.besar[i].perujuk+'</td>'+
                        '<td>'+hasil.besar[i].jenis_bayar+'</td>'+
                        '<td>Rp. '+hasil.besar[i].nilai.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+'</td>'+
                        '</tr>';
                        totb+=parseFloat(hasil.besar[i].nilai);
                    }
                    besar+= '<tr>'+
                    '<td colspan="4" style="text-align:right">Total</td>'+
                    '<td>Rp. '+totb.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+'</td>'+
                    '</tr>';

                    for (let j = 0; j < hasil.kecil.length; j++) {
                        kecil += '<tr>'+
                        '<td>'+hasil.kecil[j].jenis+'</td>'+
                        '<td>'+hasil.kecil[j].jumlah+'</td>'+
                        '<td>Rp. '+hasil.kecil[j].total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+'</td>'+
                        '</tr>';
                        totk+=parseFloat(hasil.kecil[j].total);
                    }
                    kecil+= '<tr>'+
                    '<td colspan="2" style="text-align:right">Total</td>'+
                    '<td>Rp. '+totk.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")+'</td>'+
                    '</tr>';

                    $('#tabeldaftar').html(besar);
                    $('#tabelkecil').html(kecil);
                }
            });
        }
    }
</script>
@endsection