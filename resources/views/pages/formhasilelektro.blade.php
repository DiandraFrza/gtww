@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title', 'SIMLAB')
<div class="modal fade" id="modal_dokter" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Dokter</h5>
                <button type="button" onclick="close_modal_dokter()" class="close" data-dismiss="modal"
                    aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table class="table table-striped" style="width: 100%" id="tabel_dokter">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Dokter</th>
                            <th>Jenis Dokter</th>
                            <th>TTD</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>
@section('content')
    <!-- Basic Inputs start -->
    <section id="basic-input">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Master Hasil Pemeriksaan Elektromedis</h4>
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
                        <form class="row" method="post" action="{{ route('post.hasil.melektro') }}"
                            onsubmit="setHasil()">
                            @csrf
                            <input type="hidden" name="hasil" id="hidehasil">
                            <input type="hidden" name="id" value="{{ $elektro->id }}">
                            <div class="col-lg-12">
                                <h6>Master {{ $elektro->nama }}</h6>
                                <div class="form-group">
                                    <label for="">Keterangan</label>
                                    <textarea rows="2" name="ket" class="form-control">{{ $elektro->keterangan }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Nama Hasil</label>
                                    <input type="text" id="nh" placeholder="Masukkan nama hasil"
                                        class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="">Nomor Urut</label>
                                    <input type="number" id="nu" placeholder="Masukkan nomor urut" min="1"
                                        class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="">Default Teks</label>
                                    <textarea id="default" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <input type="checkbox" id="kesimpulan_saran">
                                    <label for="">Kesimpulan / Saran</label>
                                </div>
                                <div class="from-group text-center">
                                    <button class="btn btn-success" id="tambah" type="button"
                                        onclick="addItem()">Tambah</button>
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <table class="table table-striped">
                                    <thead>
                                        <tr style="text-align: center;">
                                            <th>Nama Hasil</th>
                                            <th>No. Urut</th>
                                            <th>Default Teks</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="result"></tbody>
                                </table>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr class="text-center">
                                                <th>No.</th>
                                                <th>Nama Dokter</th>
                                                <th>Jenis Dokter</th>
                                                <th>TTD</th>
                                                <th class="text-center" id="label_action_dokter">
                                                    @if ($elektro->dokter == 0)
                                                        <button class="btn btn-success" type="button"
                                                            onclick="open_modal_dokter()" style="display: inline-flex;"><i
                                                                class="fa fa-plus"
                                                                style="color: #fff; margin-right: 5px;"></i>
                                                            Tambah</button>
                                                    @else
                                                        Action
                                                    @endif
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody id="body_dokter">
                                            @if ($elektro->dokter == 0)
                                                <tr class="text-center">
                                                    <td colspan="5">Data tidak ditemukan</td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td>1.</td>
                                                    <td>{{ $elektro->data_dokter->nama_dokter }}</td>
                                                    <td>{{ $elektro->data_dokter->jenis_dokter }}</td>
                                                    <td>
                                                        <img style="width: 100px; height:100px;"
                                                            src="{{ str_replace('index.php/', '',asset('ttd_dokter/' . $elektro->data_dokter->ttd)) }}"
                                                            alt="">
                                                    </td>
                                                    <td>
                                                        <div
                                                            style="display: flex; justify-content: center; flex-direction: row">
                                                            <button class="btn btn-primary mr-1" type="button"
                                                                onclick="open_modal_dokter()"
                                                                style="display: inline-flex;"><i class="fa fa-plus"
                                                                    style="color: #fff; margin-right: 5px;"></i>
                                                                Ubah</button>
                                                            <button class="btn btn-danger" type="button"
                                                                onclick="set_dokter('0')"
                                                                style="display: inline-flex;"><i class="fa fa-trash"
                                                                    style="color: #fff; margin-right: 5px;"></i>
                                                                Hapus</button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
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
    <script src="{{ asset('js/scripts/forms/form-tooltip-valid.js') }}"></script>
    <script src="{{ asset('js/cleave.min.js') }}"></script>
    <script>
        var hasil = [];

        function loading(tipe, msg) {
            return '<div class="spinner-border spinner-border-' + tipe + '" role="status">' +
                '<span class="sr-only">Loading...</span>' +
                '</div> ' + msg;
        }

        $(document).ready(function() {
            $.ajax({
                url: "../../../data/hasil/elektro/" + <?php echo $elektro->id; ?>,
                success: function(result) {
                    var res = JSON.parse(result);
                    console.log(res);
                    for (let j = 0; j < res.length; j++) {
                        hasil.push({
                            'id': res[j].id,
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
            if ($('#nh').val() == "") {
                alert("Masukkan nama hasil dahulu");
            } else if ($('#nu').val() == "") {
                alert("Masukkan nomor urut dahulu");
            } else if ($('#default').val() == "") {
                alert("Masukkan default teks dahulu");
            } else {
                var ks = 0;
                if ($('#kesimpulan_saran').val() == 'on') {
                    ks = 1;
                }
                hasil.push({
                    'id': '0',
                    'nh': $('#nh').val(),
                    'nu': $('#nu').val(),
                    'default': $('#default').val(),
                    'kesimpulan_saran': ks
                });
                console.log(hasil);
            }
            $('#nh').val('');
            $('#nu').val('');
            $('#default').val('');
            show();
        }

        function hapusItem(index) {
            if (hasil[index].id != "0") {
                $.ajax({
                    url: "../../../hapus/hasil/elektro/" + hasil[index].id,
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
                        '<td>' + hasil[i].nh + '</td>' +
                        '<td>' + hasil[i].nu + '</td>' +
                        '<td>' + hasil[i].default+'</td>' +
                        '<td><button type="button" class="btn btn-danger" style="display:inline-flex" onclick="hapusItem(' +
                        i + ')"><i class="fa fa-trash mr-1"></i> Hapus</button></td>' +
                        '</tr>';
                }
            } else {
                ins = '<tr class="text-center">' +
                    '<td colspan="4">Tidak ada data hasil</td>' +
                    '</tr>';
            }
            $('#result').html(ins);
        }

        function open_modal_dokter() {
            if ($.fn.DataTable.isDataTable("#tabel_dokter")) {
                $('#tabel_dokter').DataTable().clear().destroy();
            }

            $('#tabel_dokter').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ url('ajax_request/datatable_dokter') }}",
                columns: [{
                        data: 'id',
                        name: 'id',
                        "render": function(data, type, full, meta) {
                            return '<div class="text-center">' + (meta.row + 1) + '</div>';
                        }
                    },
                    {
                        data: 'nama_dokter',
                        name: 'nama_dokter'
                    },
                    {
                        data: 'jenis_dokter',
                        name: 'jenis_dokter'
                    },
                    {
                        data: 'ttd',
                        name: 'ttd',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return '<div class="text-center">' +
                                '<img style="width:100px; height:100px;" src="../../../../ttd_dokter/' + data +
                                '" />' +
                                '</div>';
                        }
                    },
                    {
                        data: 'id',
                        name: 'id',
                        render: function(data, type, row) {
                            return '<div class="text-center">' +
                                '<button class="btn btn-dark" onclick="set_dokter(' + data +
                                ')"><i class="fa fa-check"></i></button>' +
                                '</div>';
                        }
                    },
                ]
            });

            $('#modal_dokter').modal('show');
        }

        function close_modal_dokter() {
            $('#modal_dokter').modal('hide');
        }

        function set_dokter(param) {
            $('#modal_dokter').modal('hide');
            $('#body_dokter').html('<tr class="text-center"><td colspan="5">' + loading('sm',
                'Sedang menyimpan dokter, harap tunggu...') + '</td></tr>');
            $.ajax({
                url: "{{ url('ajax_request/update_dokter_elektromedis') }}",
                data: {
                    id: '{{ $elektro->id }}',
                    dokter: param
                },
                success: function(response) {
                    console.log(response);
                    if (response.data.data_dokter != null) {
                        var ins = '';
                        ins += '<tr>' +
                            '<td>1.</td>' +
                            '<td>' + response.data.data_dokter.nama_dokter + '</td>' +
                            '<td>' + response.data.data_dokter.jenis_dokter + '</td>' +
                            '<td><img style="width:100px; height:100px;" src="../../../../ttd_dokter/' + response
                            .data.data_dokter.ttd +
                            '" /></td>' +
                            '<td>' +
                            '<div style="display:flex; flex-direction:row; justify-content:center;">' +
                            '<button type="button" style="display: inline-flex;" onclick="open_modal_dokter()" class="btn btn-primary mr-1"><i class="fa fa-pencil" style="color: #fff; margin-right: 5px;"></i> Ubah</button>' +
                            '<button type="button" style="display: inline-flex;" onclick="set_dokter(0)" class="btn btn-danger"><i class="fa fa-trash" style="color: #fff; margin-right: 5px;"></i> Hapus</button>' +
                            '</td>' +
                            '</tr>';
                        $('#label_action_dokter').html('Action');
                        $('#body_dokter').html(ins);
                    } else {
                        $('#label_action_dokter').html(
                            '<button type="button" style="display:flex; flex-direction:row; justify-content:center;" onclick="open_modal_dokter()" class="btn btn-success"><i class="fa fa-plus" style="color: #fff; margin-right: 5px;"></i> Tambah</button>'
                            );
                        $('#body_dokter').html(
                            '<tr class="text-center"><td colspan="5">Data tidak ditemukan</td></tr>');
                    }
                }
            })
        }
    </script>
@endsection
