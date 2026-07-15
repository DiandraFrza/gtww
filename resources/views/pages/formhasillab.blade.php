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
                    <h4 class="card-title">Form Master Hasil Pemeriksaan Laboratorium</h4>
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
                    <form class="row" method="post" action="{{ route('post.hasil.mlab') }}" onsubmit="setHasil()">
                        @csrf
                        <input type="hidden" name="hasil" id="hidehasil">
                        <input type="hidden" name="id" value="{{$lab->id}}">
                        <div class="col-lg-12">
                            <h6>Master {{$lab->nama}}</h6>
                            <div class="form-group">
                                <label for="">Keterangan</label>
                                <textarea rows="2" name="ket" class="form-control">{{$lab->keterangan}}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Nama Grup Hasil</label>
                                <input type="text" id="ngh" placeholder="Masukkan nama grup hasil" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Nama Hasil</label>
                                <input type="text" id="nh" placeholder="Masukkan nama hasil" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Nomor Urut</label>
                                <input type="number" id="nu" placeholder="Masukkan nomor urut" min="1" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Metode</label>
                                <input type="text" id="metod" placeholder="Masukkan metode" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Nilai Rujukan</label>
                                <input type="text" id="nr" placeholder="Masukkan nilai rujukan" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="">Jenis Nilai Hasil</label>
                                <select name="" id="jenis" class="form-control" onchange="addForm(this.value)">
                                    <option value="">--Select Here--</option>
                                    <option value="Text">Text</option>
                                    <option value="Kurang Dari">Kurang Dari</option>
                                    <option value="Lebih Dari">Lebih Dari</option>
                                    <option value="Sama Dengan">Sama Dengan</option>
                                    <option value="Diantara">Diantara</option>
                                    <option value="Reaktif Non Reaktif">Reaktif Non Reaktif</option>
                                    <option value="Negatif Positif">Negatif Positif</option>
                                    <option value="Laki Perempuan">Laki Perempuan</option>
                                    <option value="Normal">Normal</option>
                                </select>
                            </div>
                            <div id="addedform"></div>
                            <div class="form-group">
                                <input type="checkbox" name="kesimpulan_saran" id="kesimpulan_saran">
                                <label for="">Kesimpulan / Saran</label>
                            </div>
                            <div class="from-group text-center">
                                <button class="btn btn-success" id="tambah" type="button" onclick="addItem()" disabled>Tambah</button>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <table class="table table-striped">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th>Nama Grup Hasil</th>
                                        <th>Nama Hasil</th>
                                        <th>No. Urut</th>
                                        <th>Jenis Nilai Hasil</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="result"></tbody>
                            </table>
                            <div class="form-group" style="text-align: right; padding-top: 20px;">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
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
    var hasil = [];

    var kd = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="kd" />' +
        '</div>';

    var ld = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="ld" />' +
        '</div>';

    var sd = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="sd" />' +
        '</div>';

    var antara = '<div class="form-group">' +
        '<label>Nilai Min</label>' +
        '<input class="form-control" id="min" />' +
        '</div>' +
        '<div class="form-group">' +
        '<label>Nilai Max</label>' +
        '<input class="form-control" id="max" />' +
        '</div>';

    var rnr = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="rnr" />' +
        '</div>';

    var np = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="np" />' +
        '</div>';

    var lp = '<div class="form-group">' +
        '<label>Laki-Laki Min</label>' +
        '<input class="form-control" id="lmin" />' +
        '</div>' +
        '<div class="form-group">' +
        '<label>Laki-Laki Max</label>' +
        '<input class="form-control" id="lmax" />' +
        '</div>' +
        '<div class="form-group">' +
        '<label>Perempuan Min</label>' +
        '<input class="form-control" id="pmin" />' +
        '</div>' +
        '<div class="form-group">' +
        '<label>Perempuan Max</label>' +
        '<input class="form-control" id="pmax" />' +
        '</div>';

    var normal = '<div class="form-group">' +
        '<label>Nilai Normal</label>' +
        '<input class="form-control" id="normal" />' +
        '</div>';

    $(document).ready(function() {
        $('#jenis').select2();
        $.ajax({
            url: "../../../data/hasil/lab/" + <?php echo $lab->id ?>,
            success: function(result) {
                var res = JSON.parse(result);
                for (let j = 0; j < res.length; j++) {
                    hasil.push({
                        'id': res[j].id,
                        'ngh': res[j].nama_grup,
                        'nh': res[j].nama_hasil,
                        'nu': res[j].nomor_urut,
                        'metod': res[j].metode,
                        'nr': res[j].nilai_rujukan,
                        'jenis': res[j].jenis,
                        'kd': res[j].kd,
                        'ld': res[j].ld,
                        'sd': res[j].sd,
                        'min': res[j].min,
                        'max': res[j].max,
                        'rnr': res[j].rnr,
                        'np': res[j].np,
                        'lmin': res[j].lmin,
                        'lmax': res[j].lmax,
                        'pmin': res[j].pmin,
                        'pmax': res[j].pmax,
                        'normal': res[j].normal
                    });
                }
                show();
            }
        });
    });

    function setHasil() {
        $('#hidehasil').val(JSON.stringify(hasil));
    }

    function addItem() {
        if ($('#ngh').val() == "") {
            alert("Masukkan nama grup hasil dahulu");
        } else if ($('#nh').val() == "") {
            alert("Masukkan nama hasil dahulu");
        } else if ($('#nu').val() == "") {
            alert("Masukkan nomor urut dahulu");
        } else if ($('#metod').val() == "") {
            alert("Masukkan metode dahulu");
        } else if ($('#nr').val() == "") {
            alert("Masukkan nilai rujukan dahulu");
        } else if ($('#jenis').val() == "") {
            alert("Pilih jenis hasil dahulu");
        } else {
            var ks = 0;
            if ($('#kesimpulan_saran').val() == 'on') {
                ks = 1;
            }
            if ($('#jenis').val() == "Kurang Dari") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': $('#kd').val(),
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Lebih Dari") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': $('#ld').val(),
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Sama Dengan") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': $('#sd').val(),
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Diantara") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': $('#min').val(),
                    'max': $('#max').val(),
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Reaktif Non Reaktif") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': $('#rnr').val(),
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Negatif Positif") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': $('#np').val(),
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Laki Perempuan") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': $('#lmin').val(),
                    'lmax': $('#lmax').val(),
                    'pmin': $('#pmin').val(),
                    'pmax': $('#pmax').val(),
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Normal") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': $('#normal').val(),
                    'kesimpulan_saran' : ks
                });
            } else if ($('#jenis').val() == "Text") {
                hasil.push({
                    'id': 0,
                    'ngh': $('#ngh').val(),
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'metod': $('#metod').val(),
                    'nr': $('#nr').val(),
                    'jenis': $('#jenis').val(),
                    'kd': '',
                    'ld': '',
                    'sd': '',
                    'min': '',
                    'max': '',
                    'rnr': '',
                    'np': '',
                    'lmin': '',
                    'lmax': '',
                    'pmin': '',
                    'pmax': '',
                    'normal': '',
                    'kesimpulan_saran' : ks
                });
            }
            $('#ngh').val('');
            $('#nh').val('');
            $('#nu').val('');
            $('#metod').val('');
            $('#nr').val('');
            $("#jenis").select2("val", "0");
            $('#kesimpulan_saran').prop('checked', false);
            console.log(hasil);
            show();
        }
    }

    function hapusItem(index) {
        if (hasil[index].id != "0") {
            $.ajax({
                url: "../../../hapus/hasil/lab/" + hasil[index].id,
                success: function(result) {
                    console.log(result);
                    hasil.splice(index, 1);
                    show();
                }
            })
        } else {
            hasil.splice(index, 1);
            show();
        }
    }

    function show() {
        var ins = '';
        if (hasil.length > 0) {
            for (let i = 0; i < hasil.length; i++) {
                ins += '<tr class="text-center">' +
                    '<td>' + hasil[i].ngh + '</td>' +
                    '<td>' + hasil[i].nh + '</td>' +
                    '<td>' + hasil[i].nu + '</td>' +
                    '<td>' + hasil[i].jenis + '</td>' +
                    '<td><button type="button" class="btn btn-danger" style="display:inline-flex" onclick="hapusItem(' + i + ')"><i class="fa fa-trash mr-1"></i> Hapus</button></td>' +
                    '</tr>';
            }
        } else {
            ins = '<tr class="text-center">' +
                '<td colspan="5">Tidak ada data hasil</td>' +
                '</tr>';
        }
        $('#result').html(ins);
    }

    function addForm(param) {
        if (param == "Text") {
            $('#tambah').removeAttr('disabled');
        } else if (param == "Kurang Dari") {
            $('#addedform').html(kd);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Lebih Dari") {
            $('#addedform').html(ld);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Sama Dengan") {
            $('#addedform').html(sd);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Diantara") {
            $('#addedform').html(antara);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Reaktif Non Reaktif") {
            $('#addedform').html(rnr);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Negatif Positif") {
            $('#addedform').html(np);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Laki Perempuan") {
            $('#addedform').html(lp);
            $('#tambah').removeAttr('disabled');
        } else if (param == "Normal") {
            $('#addedform').html(normal);
            $('#tambah').removeAttr('disabled');
        } else {
            $('#addedform').html('');
            $('#tambah').attr('disabled', true);
        }
    }
</script>
@endsection