@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')
<style>
    .ui-datepicker-calendar {
        display: none;
    }
</style>
@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Form Tarif Paket</h4>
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
                    <form class="row" method="post" action="{{ route('savemtpaket') }}">
                        @csrf
                        <input type="hidden" name="detail[]" id="detail">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Perujuk</label>
                                <select name="perujuk" class="form-control js-example-basic-single" required>
                                    <option value="">--Select Here--</option>
                                    @foreach($perujuk as $key)
                                    <option value="{{$key->id}}">{{$key->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Tarif Total</label>
                                <input class="form-control" type="text" id="total" placeholder="tarif total" name="tariftotal" required readonly>
                            </div>
                            <div class="form-group">
                                <label for="">Tarif Akhir</label>
                                <input class="form-control" id="akhir" type="text" placeholder="tarif akhir" name="tarifakhir" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Tahun</label>
                                <div class="form-group">
                                    <input type="text" class="form-control" name="tahun" id="tahun" placeholder="Pilih tahun" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Diskon (Rp)</label>
                                <input class="form-control" id="diskon" type="text" placeholder="Masukkan diskon" name="diskon" required>
                            </div>
                            <div class="form-group pt-1" style="display: flex; justify-content: center; align-items: center;">
                                <button type="submit" onclick="setdetail()" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Event</label>
                                <input type="text" class="form-control" placeholder="Masukkan event" name="event" required>
                            </div>
                            <div class="form-group">
                                <label for="">Nama Paket</label>
                                <input type="text" class="form-control" placeholder="Masukkan nama paket" name="nama" required>
                            </div>
                        </div>
                        <div class="col-lg-12 pb-1" style="text-align: center;">

                        </div>
                    </form>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="header">
                                <h5>Form Detail Paket</h5>
                            </div>
                            <div class="form-group">
                                <label for="">Layanan</label>
                                <select id="jenis" class="form-control js-example-basic-single">
                                    <option value="">--Select Here--</option>
                                    <option value="Laboratorium">Laboratorium</option>
                                    <option value="Radiologi">Radiologi</option>
                                    <option value="Elektromedis">Elektromedis</option>
                                    <option value="Fisik">Fisik</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Nama Layanan</label>
                                <select id="layanan" class="form-control js-example-basic-single">
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Tarif</label>
                                <input type="text" id="tarif" class="form-control" readonly>
                            </div>
                            <div class="form-group" style="text-align: center;">
                                <button class="btn btn-success" onclick="tambahdetail()">Tambah</button>
                            </div>
                        </div>
                        <div class="col-lg-8 table-responsive">
                            <table class="table table-striped" style="font-size: 13px; text-align:center">
                                <thead>
                                    <th>No.</th>
                                    <th>Jenis Layanan</th>
                                    <th>Nama Layanan</th>
                                    <th>Tarif</th>
                                    <th>Action</th>
                                </thead>
                                <tbody id="preview"></tbody>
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
<script src="{{ asset('js/cleave.min.js') }}"></script>
<script src="{{ asset('js/yearpicker.js') }}" async></script>
<script>
    var cleave = new Cleave('#tarif', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
    var cleave = new Cleave('#diskon', {
        numeral: true,
        numeralThousandsGroupStyle: 'thousand'
    });
</script>
<script>
    var detail = [];

    $(document).ready(function() {
        $('#tahun').yearpicker({
            year: <?php echo date('Y', strtotime(now())) ?>,
        });

        $('#diskon').on('keyup', function() {
            if ($('#total').val() == "" || $('#total').val() == 0) {
                alert("Detail paket belum valid");
                document.getElementById('diskon').value = '';
            } else {
                var disc = document.getElementById('diskon').value.replaceAll(",", "");
                console.log(disc);
                document.getElementById('akhir').value = (document.getElementById('total').value.replaceAll(",", "") - disc).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
        })
    });

    function setdetail() {
        document.getElementById('detail').value = JSON.stringify(detail);
    }

    $('#layanan').change(function() {
        if ($('#layanan').val() != "") {
            $.ajax({
                url: "../../../tarif/layanan/" + $('#jenis').find(":selected").text() + '/' + $('#layanan').val(),
                success: function(result) {
                    var hasil = JSON.parse(result);
                    $('#tarif').val(hasil[0].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ","));
                }
            });
        } else {
            $('#tarif').val('');
        }
    });

    $('#jenis').change(function() {

        if ($('#jenis').val() != "") {
            $.ajax({
                url: "../../../data/layanan/" + $('#jenis').val(),
                success: function(result) {
                    var hasil = JSON.parse(result);
                    var htmllayanan = '<option value="">--Select Here--</option>';
                    for (let i = 0; i < hasil.length; i++) {
                        htmllayanan += '<option value="' + hasil[i].id + '">' + hasil[i].nama + '</option>';
                    }
                    $('#layanan').html(htmllayanan);
                }
            });
        } else {
            var htmllayanan = '<option value="">--Select Here--</option>';
            $('#layanan').html(htmllayanan);
        }

    });

    function tambahdetail() {
        if ($('#jenis').val() == "") {
            alert("Pilih jenis layanan terlebih dahulu");
        } else if ($('#layanan').val() == "") {
            alert("Pilih nama layanan terlebih dahulu");
        } else if ($('#tarif').val() == "") {
            alert("Masukkan tarif layanan terlebih dahulu");
        } else {

            detail.push({
                'jenis': $('#jenis').val(),
                'namalayanan': $('#layanan').find(":selected").text(),
                'idlayanan': $('#layanan').val(),
                'tarif': $('#tarif').val().replaceAll(",", "")
            });

            $('#jenis').val('');
            $('#jenis').trigger('change.select2');
            $('#layanan').html('<option value="">--Select Here--</option>');
            $('#tarif').val('');
            // alert("Tambah detail berhasil");

            show(detail);

        }
    }

    function show(data) {
        var preview = '';
        var total = 0;
        if (data.length > 0) {

            for (let i = 0; i < data.length; i++) {
                preview += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + data[i].jenis + '</td>' +
                    '<td>' + data[i].namalayanan + '</td>' +
                    '<td>Rp. ' + data[i].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                    '<td><button class="btn btn-danger" onclick="hapusdetail(' + i + ')">Hapus</button></td>' +
                    '</tr>';
                total += parseFloat(data[i].tarif);
            }

            preview += '<tr>' +
                '<td colspan="3">Total</td>' +
                '<td>Rp. ' + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td></td>' +
                '</tr>';

            if ($('#diskon').val() != '' || $('#diskon').val() != 0) {
                document.getElementById('akhir').value = (total - document.getElementById('diskon').value.replaceAll(",", "")).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } else {
                document.getElementById('akhir').value = total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

        } else {
            total = '';
            document.getElementById('akhir').value = '';
            document.getElementById('diskon').value = '';
        }

        $('#preview').html(preview);
        document.getElementById('total').value = total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");

    }

    function hapusdetail(index) {
        detail.splice(index, 1);
        show(detail);
    }
</script>
@endsection