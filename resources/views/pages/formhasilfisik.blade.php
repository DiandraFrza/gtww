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
                    <h4 class="card-title">Form Master Hasil Pemeriksaan Fisik</h4>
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
                    <form class="row" method="post" action="{{ route('post.hasil.mfisik') }}" onsubmit="setHasil()">
                        @csrf
                        <input type="hidden" name="hasil" id="hidehasil">
                        <input type="hidden" name="id" value="{{$fisik->id}}">
                        <div class="col-lg-12">
                            <h6>Master {{$fisik->nama}}</h6>
                            <div class="form-group">
                                <label for="">Keterangan</label>
                                <textarea rows="2" name="ket" class="form-control">{{$fisik->keterangan}}</textarea>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="">Nama Grup Hasil</label>
                                <input type="text" id="ng" placeholder="Masukkan nama grup hasil" class="form-control">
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
                                <label for="">Default Texs</label>
                                <textarea id="default" rows="3" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="">Cetak Tebal</label>
                                <input type="checkbox" id="cetak" class="pull-right" style="width: 20px; height:20px;">
                            </div>
                            <div class="form-group">
                                <input type="checkbox" id="kesimpulan_saran">
                                <label for="">Kesimpulan / Saran</label>
                            </div>
                            <div class="from-group text-center">
                                <button class="btn btn-success" id="tambah" type="button" onclick="addItem()">Tambah</button>
                            </div>
                        </div>
                        <div class="col-lg-8" style="padding-left:0;">
                            <table class="table table-striped" style="width: 100%;">
                                <thead>
                                    <tr style="text-align: center;">
                                        <th>Grup Hasil</th>
                                        <th>Nama Hasil</th>
                                        <th>No. Urut</th>
                                        <th>Tebal?</th>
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

    $(document).ready(function() {
        $.ajax({
            url: "../../../data/hasil/fisik/" + <?php echo $fisik->id ?>,
            success: function(result) {
                var res = JSON.parse(result);
                console.log(res);
                for (let j = 0; j < res.length; j++) {
                    hasil.push({
                        'id': res[j].id,
                        'ng': res[j].nama_grup,
                        'nh': res[j].nama_hasil,
                        'nu': res[j].nomor_urut,
                        'default': res[j].default_teks,
                        'cetak': res[j].cetak_tebal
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
        if ($('#ng').val() == "") {
            alert("Masukkan nama grup hasil dahulu");
        } else if ($('#nh').val() == "") {
            alert("Masukkan nama hasil dahulu");
        } else if ($('#nu').val() == "") {
            alert("Masukkan nomor urut dahulu");
        } else if ($('#default').val() == "") {
            alert("Masukkan default teks dahulu");
        } else {
            console.log();
            var ctk = ''; var ks = 0;
            if($('#kesimpulan_saran').val() == 'on'){
                ks = 1;
            }
            if (document.getElementById('cetak').checked) {
                ctk = 'Ya';
            }else{
                ctk = 'Tidak';
            }
            hasil.push({
                'id': '0',
                'ng': $('#ng').val(),
                'nh': $('#nh').val(),
                'nu': $('#nu').val(),
                'default': $('#default').val(),
                'cetak': ctk,
                'kesimpulan_saran' : ks
            });
            console.log(hasil);
        }
        $('#ng').val('');
        $('#nh').val('');
        $('#nu').val('');
        $('#default').val('');
        $('#kesimpulan_saran').prop('checked', false);
        document.getElementById('cetak').checked = false;
        show();
    }

    function hapusItem(index) {
        if (hasil[index].id != "0") {
            $.ajax({
                url: "../../../hapus/hasil/fisik/" + hasil[index].id,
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
                    '<td>' + hasil[i].ng + '</td>' +
                    '<td>' + hasil[i].nh + '</td>' +
                    '<td>' + hasil[i].nu + '</td>' +
                    '<td>' + hasil[i].cetak + '</td>' +
                    '<td><button type="button" class="btn btn-danger" style="font-size:13px;display:inline-flex" onclick="hapusItem(' + i + ')"><i class="fa fa-trash mr-1"></i> Hapus</button></td>' +
                    '</tr>';
            }
        } else {
            ins = '<tr class="text-center">' +
                '<td colspan="5">Tidak ada data hasil</td>' +
                '</tr>';
        }
        $('#result').html(ins);
    }
</script>
@endsection