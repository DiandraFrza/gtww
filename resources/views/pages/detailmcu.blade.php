@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="modal fade" id="modalcamera" tabindex="-1" style="z-index: 1070;" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Ambil Foto</h5>
                            <button type="button" class="close" onclick="$('#modalcamera').modal('hide')" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body" style="display: flex; justify-content: center; align-items: center;">
                            <div id="my_camera"></div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-success mr-auto ml-auto" onclick="take_snapshot()"><i class="fa fa-camera"></i> Take Snapshot</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="formDaftar" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="overflow-y: auto;">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Form Daftar</h5>
                            <button type="button" class="close" onclick="$('#formDaftar').modal('hide')" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form action="{{ route('pasien.mcu.daftar') }}" method="post">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="mcu" id="idmcu">
                                <input type="hidden" name="pasien" id="idpasien">
                                <input type="hidden" id="file" name="foto">
                                <div class="form-group">
                                    <label for="">Event MCU</label>
                                    <input type="text" class="form-control" name="event" id="event_mcu" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal</label>
                                    <fieldset class="form-group position-relative has-icon-left">
                                        <input type="text" id="tanggal" value="{{ date('d-m-Y', strtotime(now())) }}" class="form-control tanggal" name="tanggal" placeholder="Select Date" required>
                                        <div class="form-control-position">
                                            <i class='bx bx-calendar'></i>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="form-group">
                                    <label for="">Foto</label>
                                    <div onclick="showCamera()" id="my_result" style="border:1px solid; width:3cm; height:4cm; text-align: center; justify-content: center; align-items: center; display: flex;">
                                        <p>klik untuk ambil foto</p>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="">Paket</label>
                                    <!-- <input type="text" name="paket" class="form-control" id="paket_mcu" readonly> -->
                                    <select style="width: 100%;" name="paket" id="paketmcu" class="form-control" required>
                                        <option value="">--Select Here--</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Daftar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Data Pasien</h4>
                    <a class="btn btn-success" href="{{ route('form.pasien.mcu', ['id' => $mcu->id]) }}">Tambah Data</a>
                </div>
                <div class="card-header">
                    <button class="btn btn-success" data-toggle="modal" data-target="#modalImport">Import Pasien</button>
                    <div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Import Pasien</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('import.pasien') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="mcu" value="{{$mcu->id}}">
                                    <div class="modal-body">
                                        <p style="color:red">* Pastikan format file excel sama dengan template yang disediakan</p>
                                        <div class="form-group">
                                            <label for="">File</label>
                                            <input type="file" name="file" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <a href="{{ url('download/template/import/pasien/mcu') }}" type="button" class="btn btn-success">Download Template</a>
                                        <button type="submit" class="btn btn-primary">Import</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(Session::has('sukses'))
                    <div class="alert alert-success">{{Session::get('sukses')}}</div>
                    @endif
                    @if(Session::has('gagal'))
                    <div class="alert alert-danger">{{Session::get('gagal')}}</div>
                    @endif
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="list-style-type: none;" class="pt-1">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-lg-12 table-responsive">
                            <table class="table table-striped" style="text-align: center;font-size: 13px;" id="tabelbank">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>No. Lab</th>
                                        <th>NIP</th>
                                        <th>Nama</th>
                                        <th>Perusahaan</th>
                                        <th>Bagian</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Umur</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Tanggal Daftar</th>
                                        <th>Paket</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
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
<script src="{{ asset('js/webcam.js') }}"></script>
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script src="{{ asset('js/yearpicker.js') }}" async></script>
<script>
    $(document).ready(function() {
        var deta = {
            id: <?php echo $mcu->id; ?>
        }

        $('#tabelbank').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            ajax: {
                "url": '{{ route("ajax.request.detail.mcu") }}',
                "data": deta
            },
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'nrm',
                    name: 'nrm'
                },
                {
                    data: 'nip',
                    name: 'nip'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'perusahaan',
                    name: 'perusahaan'
                },
                {
                    data: 'bagian',
                    name: 'bagian'
                },
                {
                    data: 'tanggal_lahir',
                    name: 'tanggal_lahir'
                },
                {
                    data: 'umur',
                    name: 'umur'
                },
                {
                    data: 'jk',
                    name: 'jk'
                },
                {
                    data: 'tanggal_daftar',
                    name: 'tanggal_daftar',
                    searchable:false
                },
                {
                    data: 'paket',
                    name: 'paket'
                },
                {
                    data: 'id',
                    name: 'id',
                }
            ],
            columnDefs: [{
                    "targets": 0,
                    "orderable": false,
                    "render": function(data, type, row, meta) {
                        return meta.row + 1; // This contains the row index
                    }
                },
                {
                    "targets": 8,
                    "render": function(data, type, row) {
                        if (data == "L") {
                            return "Laki-Laki";
                        } else if (data == "P") {
                            return "Perempuan";
                        } else {
                            return ""
                        }
                    }
                },
                {
                    "targets": 6,
                    "render": function(data, type, row) {
                        if (data != null) {
                            var tgl = data.split('-');
                            return tgl[2] + '-' + tgl[1] + '-' + tgl[0];
                        } else {
                            return '';
                        }
                    }
                },
                {
                    "targets": 9,
                    "render": function(data, type, row) {
                        if (data != null) {
                            var tgl = data.split('-');
                            return tgl[2] + '-' + tgl[1] + '-' + tgl[0];
                        } else {
                            return '';
                        }
                    }
                }, {
                    "targets": 11,
                    "orderable": false,
                    "render": function(data, type, row) {
                        var mcu = <?php echo $mcu->id ?>;
                        // return '<div style="display:flex; flex-direction:row; justify-content:center">' +
                        //     '<button style="font-size:13px; display:flex; flex-direction:row; justify-content:center" class="btn btn-info mr-1"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px"></i>Daftar</button>' +
                        //     '<a href="../edit/pasien/mcu?id=' + data + '&mcu=' + mcu + '" style="font-size:13px; display:flex; flex-direction:row; justify-content:center" onclick="editMCU(' + data + ')" class="btn btn-primary mr-1"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px"></i>Ubah</a>' +
                        //     '<a href="../hapus/pasien/mcu?id=' + data + '&mcu=' + mcu + '" style="font-size:13px; display:flex; flex-direction:row; justify-content:center" onclick="editMCU(' + data + ')" class="btn btn-danger mr-1"><i class="fa fa-trash" style="padding-right: 5px; font-size:15px"></i>Hapus</a>' +
                        //     '</div>';
                        return '<div class="dropdown">' +
                        '<span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>' +
                            '<div class="dropdown-menu dropdown-menu-right" style="text-align:left">' +
                            '<a href="#" onclick="daftar(' + data + ',' + mcu + ')" style="font-size:13px; display:flex; flex-direction:row;" class="dropdown-item"><i class="fa fa-pencil" style="padding-right: 5px; font-size:15px"></i>Daftar</a>' +
                            '<a target="_blank" class="dropdown-item" href="../cetak/label/lab/' + row.id_pendaftaran + '"  style="font-size:13px; display:flex; flex-direction:row;"><i class="bx bx-printer mr-1"></i> Label Lab</a>' +
                            '<a target="_blank" class="dropdown-item" href="../cetak/label/non/lab/' + row.id_pendaftaran + '"  style="font-size:13px; display:flex; flex-direction:row;"><i class="bx bx-printer mr-1"></i> Label Non Lab</a>' +
                            '<a href="../edit/pasien/mcu?id=' + data + '&mcu=' + mcu + '" style="font-size:13px; display:flex; flex-direction:row;" class="dropdown-item"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px"></i>Ubah</a>' +
                            '<a href="../hapus/pasien/mcu?id=' + data + '&mcu=' + mcu + '" style="font-size:13px; display:flex; flex-direction:row;" class="dropdown-item"><i class="fa fa-trash" style="padding-right: 5px; font-size:15px"></i>Hapus</a>' +
                            '</div>' +
                            '</div>';
                    }
                }
            ],
        });

        $('#perujuk').select2();

        $('#tahun').yearpicker({
            year: <?php echo date('Y', strtotime(now())) ?>,
        });

        $('#edit_perujuk').select2();

        $('#edit_tahun').yearpicker({
            year: <?php echo date('Y', strtotime(now())) ?>,
        });
    });

    function loadPaket(param){
        var ins = '<option value="">--Select Here--</option>';
        for (let i = 0; i < param.length; i++) {
            ins += '<option value="'+param[i].nama_paket+'">'+param[i].nama_paket+'</option>'
        }
        $('#paketmcu').html(ins);
    }

    function daftar(pasien, mcu) {
        var deta = {
            id: mcu,
            idpas: pasien
        }
        $.ajax({
            url: '{{ route("ajax.select.mcu.pasien") }}',
            data: deta,
            success: function(result) {
                if (result == null) {
                    return
                }
                console.log(result);
                $('#idmcu').val(result.mcu.id);
                $('#idpasien').val(pasien);
                $('#event_mcu').val(result.mcu.event);
                if (result.pasien.foto != null) {
                    $('#my_result').html("<img src='./../fotopasien/" + result.pasien.foto + "' style='width:4cm; height:3cm; transform:rotate(90deg)'/>");
                }
                loadPaket(result.paket)
                $('#formDaftar').modal('show');
            }
        })
    }

    function showCamera() {
        $('#modalcamera').modal('show');
    }
</script>
<script language="JavaScript">
    Webcam.set({
        width: 354,
        height: 472,
        dest_width: 354,
        dest_height: 472,
        crop_width: 354,
        crop_height: 472,
        image_format: 'jpeg',
        jpeg_quality: 90,
    });
    Webcam.attach('#my_camera');

    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            var raw_image_data = data_uri.replace(/^data\:image\/\w+\;base64\,/, '');

            document.getElementById('file').value = raw_image_data;
            document.getElementById('my_result').innerHTML = '<img src="' + data_uri + '" style="width:3cm; height:4cm;"/>';
            $('#modalcamera').modal('hide');
        });
    }
</script>
@endsection