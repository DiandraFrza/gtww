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
                    <h4 class="card-title">Form Ubah Tarif Paket</h4>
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
                    @foreach($head as $h)
                    <form class="row" method="post" action="{{ route('ubahmtpaket') }}">
                        @csrf
                        <input type="hidden" name="id" value="{{$h->id}}">
                        <input type="hidden" name="detail[]" id="detail">
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Perujuk</label>
                                <select name="perujuk" class="form-control js-example-basic-single" required>
                                    <option value="">--Select Here--</option>
                                    @foreach($perujuk as $key)
                                    <option value="{{$key->id}}" @if($h->id_perujuk == $key->id) {{'selected'}} @endif>{{$key->nama}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Tarif Total</label>
                                <input class="form-control" readonly value="{{$h->tarif_total}}" type="text" id="total" placeholder="Masukkan tarif total" name="tariftotal" required>
                            </div>
                            <div class="form-group">
                                <label for="">Tarif Akhir</label>
                                <input class="form-control" id="akhir" value="{{$h->tarif_akhir}}" type="text" placeholder="Masukkan tarif akhir" name="tarifakhir" required readonly>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Tahun</label>
                                <div class="input-group date">
                                    <input type="text" class="form-control" value="{{$h->tahun}}" name="tahun" id="tahun" placeholder="Pilih tahun" required>
                                    <div class="input-group-addon">
                                        <span class="glyphicon glyphicon-th"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Diskon (Rp)</label>
                                <input class="form-control" id="diskon" value="{{$h->diskon}}" type="text" placeholder="Masukkan diskon" name="diskon" required>
                            </div>
                            <div class="form-group pt-1" style="display: flex; justify-content: center; align-items: center;">
                                <button type="submit" onclick="setdetail()" class="btn btn-primary">Simpan</button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Event</label>
                                <input type="text" class="form-control" value="{{$h->event}}" placeholder="Masukkan event" name="event" required>
                            </div>
                            <div class="form-group">
                                <label for="">Nama Paket</label>
                                <input type="text" value="{{$h->nama_paket}}" class="form-control" placeholder="Masukkan nama paket" name="nama" required>
                            </div>
                        </div>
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
                                <button type="button" class="btn btn-success" onclick="tambahdetail()">Tambah</button>
                            </div>
                        </div>
                        <div class="col-lg-8 table-responsive">
                            <table class="table table-striped" style="font-size: 13px; text-align:center">
                                <thead>
                                    <th>No</th>
                                    <th>Jenis Layanan</th>
                                    <th>Nama Layanan</th>
                                    <th>Tarif</th>
                                    <th>Action</th>
                                </thead>
                                <tbody id="preview">

                                </tbody>
                            </table>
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
<script src="{{ asset('js/cleave.min.js') }}"></script>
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

    function setdetail() {
        document.getElementById('detail').value = JSON.stringify(detail);
    }

    $('#layanan').change(function() {
        if ($('#layanan').val() != "") {
            $.ajax({
                url: "../../../../tarif/layanan/" + $('#jenis').find(":selected").text() + '/' + $('#layanan').val(),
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
                url: "../../../../data/layanan/" + $('#jenis').val(),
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
                'id': '0',
                'jenis_layanan': $('#jenis').val(),
                'nama_layanan': $('#layanan').find(":selected").text(),
                'id_layanan': $('#layanan').val(),
                'id_head': <?php echo $head[0]->id ?>,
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

    $(document).ready(function() {
        detail = <?php echo $h->detailtp ?>;
        console.log(detail);

        $('#tahun').datepicker({
            'dateFormat': 'yy'
        });

        show(detail);

        $('#diskon').on('keyup', function() {
            if ($('#total').val() == "" || $('#total').val() == 0) {
                alert("Detail paket belum valid");
                document.getElementById('diskon').value = '';
            } else {
                document.getElementById('akhir').value = (document.getElementById('total').value.replaceAll(",", "") - document.getElementById('diskon').value.replaceAll(",", "")).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
        })

        $('#total').on('keyup', function() {
            if ($('#diskon').val() == "" || $('#total').val() == 0) {
                document.getElementById('akhir').value = document.getElementById('total').value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } else {
                document.getElementById('akhir').value = (document.getElementById('total').value.replaceAll(",", "") - document.getElementById('diskon').value.replaceAll(",", "")).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }
        })
    });

    function show(data) {
        var preview = '';
        var total = 0;
        if (data.length > 0) {

            for (let i = 0; i < data.length; i++) {
                preview += '<tr>' +
                    '<td>' + (i + 1) + '</td>' +
                    '<td>' + data[i].jenis_layanan + '</td>' +
                    '<td>' + data[i].nama_layanan + '</td>' +
                    '<td>Rp. ' + data[i].tarif.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                    '<td><button type="button" class="btn btn-danger" onclick="hapusdetail(' + i + ')">Hapus</button></td>' +
                    '</tr>';
                total += parseFloat(data[i].tarif);
            }

            preview += '<tr>' +
                '<td colspan="3">Total</td>' +
                '<td>Rp. ' + total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".") + '</td>' +
                '<td></td>' +
                '</tr>';

            if ($('#diskon').val() != '' || $('#diskon').val() != 0) {
                document.getElementById('akhir').value = (total - document.getElementById('diskon').value.replaceAll(",", "")).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",")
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
        $.ajax({
            url: "../../../delete/detail/" + detail[index].id,
            success: function(result) {
                var hasil = JSON.parse(result);
                console.log(hasil);
                if (hasil.status) {
                    detail.splice(index, 1);
                } else {
                    alert("Hapus detail gagal");
                }
                show(detail);
            }
        });
    }
</script>
@endsection