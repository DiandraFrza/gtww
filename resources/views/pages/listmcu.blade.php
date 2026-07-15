@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/3.3.3/css/fixedColumns.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<style>
    th,
    td {
        white-space: nowrap;
    }

    div.dataTables_wrapper {
        width: '100%';
    }
</style>
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="modal fade" id="modalImport" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Import Hasil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('import.hasil.mcu') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" id="import_id" name="id_mcu">
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="">File : </label>
                                <input type="file" name="file" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tabel Data MCU</h4>
                    <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
                    <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Form tambah MCU</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{ route('save.mcu') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-bold-600">Tahun</label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="tahun" id="tahun" placeholder="Pilih tahun" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Perujuk</label><br>
                                            <select name="perujuk" id="perujuk" class="form-control" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($perujuk as $p)
                                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Nama Event</label>
                                            <select name="nama" style="width: 100%;" id="event" class="form-control" required>
                                                <option value="">--Select Here--</option>
                                            </select>
                                        </div>
                                        <!-- <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Paket</label>
                                            <br>
                                            <select name="paket" style="width: 100%;" id="paket" class="form-control" required>
                                                <option value="">--Select Here--</option>
                                            </select>
                                        </div> -->
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Jumlah Peserta</label>
                                            <input type="number" min="0" name="jumlah" class="form-control" placeholder="Masukkan jumlah peserta">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Kota</label>
                                            <input type="text" name="kota" placeholder="Masukkan kota tempat diselenggarakan mcu" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Penanggung Jawab MCU</label>
                                            <br>
                                            <select name="dokter_pj" id="dokter_pj" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Anamese dan Visit</label>
                                            <br>
                                            <select name="dokter_anamnese" id="dokter_anamnese" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Laboratorium</label>
                                            <br>
                                            <select name="dokter_laboratorium" id="dokter_laboratorium" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Radiologi</label>
                                            <br>
                                            <select name="dokter_radiologi" id="dokter_radiologi" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Elektromedis</label>
                                            <br>
                                            <select name="dokter_elektromedis" id="dokter_elektromedis" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Ekg</label>
                                            <br>
                                            <select name="dokter_ekg" id="dokter_ekg" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Audiometri</label>
                                            <br>
                                            <select name="dokter_audiometri" id="dokter_audiometri" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Printed By</label><br>
                                            <select name="printed_by" id="printed_by" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Validation</label><br>
                                            <select name="validation" id="validation" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">QC</label><br>
                                            <select name="qc" id="qc" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-edit">
                    <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Form Ubah MCU</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#modaledit').modal('hide')">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{ route('ubah.mcu') }}">
                                    @csrf
                                    <div class="modal-body" style="text-align: left;">
                                        <input type="hidden" name="id" value="" id="edit_id">
                                        <div class="form-group">
                                            <label class="text-bold-600">Tahun</label>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="tahun" id="edit_tahun" placeholder="Pilih tahun" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Perujuk</label><br>
                                            <select name="perujuk" id="edit_perujuk" class="form-control" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($perujuk as $p)
                                                <option value="{{ $p->id }}">{{ $p->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Nama Event</label>
                                            <br>
                                            <select style="width: 100%;" name="nama" id="edit_event" class="form-control" required>
                                                <option value="">--Select Here--</option>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Kota</label>
                                            <input type="text" id="edit_kota" name="kota" placeholder="Masukkan kota tempat diselenggarakan mcu" class="form-control" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Jumlah Peserta</label>
                                            <input type="number" min="0" id="edit_jumlah" name="jumlah" class="form-control" placeholder="Masukkan jumlah peserta">
                                        </div>
                                        <div class="form-group">
                                            <label for="">Penanggung Jawab MCU</label>
                                            <br>
                                            <select name="dokter_pj" id="edit_dokter_pj" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Anamese dan Visit</label>
                                            <br>
                                            <select name="dokter_anamnese" id="edit_dokter_anamnese" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Laboratorium</label>
                                            <br>
                                            <select name="dokter_laboratorium" id="edit_dokter_laboratorium" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Radiologi</label>
                                            <br>
                                            <select name="dokter_radiologi" id="edit_dokter_radiologi" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Elektromedis</label>
                                            <br>
                                            <select name="dokter_elektromedis" id="edit_dokter_elektromedis" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Ekg</label>
                                            <br>
                                            <select name="dokter_ekg" id="edit_dokter_ekg" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Dokter Audiometri</label>
                                            <br>
                                            <select name="dokter_audiometri" id="edit_dokter_audiometri" class="form-control dokter" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($dokter as $d)
                                                <option value="{{$d->id}}">{{$d->nama_dokter}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Printed By</label><br>
                                            <select name="printed_by" id="edit_printed_by" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Validation</label><br>
                                            <select name="validation" id="edit_validation" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="">QC</label><br>
                                            <select name="qc" id="edit_qc" style="width: 100%;" class="form-control dokter" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($pegawai as $p)
                                                <option value="{{$p->id}}">{{$p->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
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
                        <div class="col-lg-12" id="loading">

                        </div>
                        <div class="col-lg-12 table-responsive">
                            <table class="striped row-border order-column" style="width:1500px;text-align: center; font-size: 13px;" id="tabelbank">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Event</th>
                                        <th>Perujuk</th>
                                        <th>Tahun</th>
                                        <th>Jumlah Peserta</th>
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
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script src="{{ asset('js/yearpicker.js') }}" async></script>
<script>
    var spin = '<div class="spinner-border" role="status">' +
        '<span class="sr-only">Loading...</span>' +
        '</div>';

    function showModalImport(param) {
        $('#import_id').val(param);
        $('#modalImport').modal({
            backdrop: 'static',
            keyboard: false
        })
        $('#modalImport').modal('show');
    }

    $(document).ready(function() {
        $('#tabelbank').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            orderable: false,
            scrollX: true,
            scrollCollapse: true,
            fixedColumns: {
                leftColumns: 5
            },
            ajax: '{{ route("ajax.request.mcu") }}',
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'event',
                    name: 'event'
                },
                {
                    data: 'perujuk',
                    name: 'perujuk'
                },
                {
                    data: 'tahun',
                    name: 'tahun'
                },
                {
                    data: 'jumlah_peserta',
                    name: 'jumlah_peserta'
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
            }, {
                "targets": 5,
                "orderable": false,
                "render": function(data, type, row) {
                    return '<div style="display:flex; flex-direction:row; justify-content:center">' +
                        '<button class="btn btn-danger mr-1" onclick="showModalImport(' + data + ')"><i class="fa fa-arrow-up" style="padding-right: 5px; font-size:15px"></i>Import Hasil</button>' +
                        // '<button id="btndonlot' + data + '" onclick="pendaftaranMCU(' + data + ')" style="font-size:13px; display:flex; flex-direction:row; justify-content:center" class="btn btn-secondary mr-1"><i class="fa fa-arrow-down" style="padding-right: 5px; font-size:15px"></i>Download</button>' +
                        '<a href="./download/peserta/mcu?id=' + data + '" style="font-size:13px; display:flex; flex-direction:row; justify-content:center" class="btn btn-secondary mr-1"><i class="fa fa-arrow-down" style="padding-right: 5px; font-size:15px"></i>Export Hasil</a>' +
                        '<a href="./detail/mcu?id=' + data + '" style="font-size:13px; display:flex; flex-direction:row; justify-content:center" class="btn btn-info mr-1"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px"></i>Import Pasien</a>' +
                        '<button style="font-size:13px; display:flex; flex-direction:row; justify-content:center" onclick="editMCU(' + data + ')" class="btn btn-primary mr-1"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px"></i>Ubah</button>' +
                        '</div>';
                }
            }],
        });

        $('#perujuk').select2();
        $('#event').select2();
        $('.dokter').select2();

        $('#tahun').yearpicker({
            year: <?php echo date('Y', strtotime(now())) ?>,
        });

        $('#edit_perujuk').select2();
        $('#edit_event').select2();

        $('#edit_tahun').yearpicker({
            year: <?php echo date('Y', strtotime(now())) ?>,
        });
    });

    $('#edit_event').on('change', function() {
        $.ajax({
            url: '{{ url("ajax/request/paket") }}',
            data: {
                tahun: $('#edit_tahun').val(),
                perujuk: $('#edit_perujuk').val(),
                event: $('#edit_event').select2('data')[0]['text']
            },
            success: function(response) {
                loadEditPaket(response);
            }
        })
    })

    $('#event').on('change', function() {
        $.ajax({
            url: '{{ url("ajax/request/paket") }}',
            data: {
                tahun: $('#tahun').val(),
                perujuk: $('#perujuk').val(),
                event: $('#event').select2('data')[0]['text']
            },
            success: function(response) {
                loadPaket(response);
            }
        })
    })

    $('#perujuk').on('change', function() {
        if ($('#tahun').val() == '') {
            alert('Pilih tahun terlebih dahulu');
        } else {
            var send = {
                tahun: $('#tahun').val(),
                perujuk: $('#perujuk').val()
            };

            $.ajax({
                url: '{{ route("event.by.tahun.perujuk") }}',
                data: send,
                success: function(result) {
                    console.log(result);
                    loadEvent(result);
                }
            })
        }
    })

    $('#tahun').on('change', function() {
        if ($('#tahun').val() == '') {
            alert('Pilih tahun terlebih dahulu');
        } else {
            var send = {
                tahun: $('#tahun').val(),
                perujuk: $('#perujuk').val()
            };

            $.ajax({
                url: '{{ route("event.by.tahun.perujuk") }}',
                data: send,
                success: function(result) {
                    loadEvent(result);
                }
            })
        }
    })

    $('#edit_perujuk').on('select2:close', function() {
        if ($('#edit_tahun').val() == '') {
            alert('Pilih tahun terlebih dahulu');
        } else {
            var send = {
                tahun: $('#edit_tahun').val(),
                perujuk: $('#edit_perujuk').val()
            };

            $.ajax({
                url: '{{ route("event.by.tahun.perujuk") }}',
                data: send,
                success: function(result) {
                    loadEditEvent(result);
                }
            })
        }
    });

    $('#edit_tahun').on('change', function() {
        if ($('#edit_tahun').val() == '') {
            alert('Pilih tahun terlebih dahulu');
        } else {
            var send = {
                tahun: $('#edit_tahun').val(),
                perujuk: $('#edit_perujuk').val()
            };

            $.ajax({
                url: '{{ route("event.by.tahun.perujuk") }}',
                data: send,
                success: function(result) {
                    loadEditEvent(result);
                }
            })
        }
    });

    function pendaftaranMCU(param) {
        $('#loading').html('<div class="alert alert-info" style="font-size:20px">' + spin + ' Harap tunggu, file sedang diproses...</div>');
        var send = {
            id: param
        }
        $.ajax({
            url: '{{ route("pendaftaran.by.mcu") }}',
            data: send,
            success: function(result) {
                if (result.length == 0) {
                    $('#loading').html('<div class="alert alert-danger" style="font-size:20px">Donwload tidak dilanjutkan, tidak ditemukan data pendaftaran.</div>')
                    return;
                }
                prepareXLS(result, param);
            }
        })
    }

    function prepareXLS(param, id) {
        var pendaftaran_length = param.length;
        if (pendaftaran_length == 0) {
            return;
        }

        var send = {
            'username': '{{ Auth::user()->username }}',
            'pendaftaran_length': pendaftaran_length
        };

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{ route("prepare.xls.file.pendaftaran.mcu") }}',
            method: 'POST',
            data: send,
            success: function(response) {
                if (response == null) {
                    return;
                }
                writeXLS(param, response.filename, response.row_num, 0, param.length, id);
            }
        })
    }

    function writeXLS(pendaftaran, filename, xls_row_num, index, limit, id) {
        if (index == limit) {
            downloadXLS(filename, id)
            return;
        }

        var send = {
            pendaftaran: pendaftaran[index],
            row_num: xls_row_num,
            filename: filename,
        }

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: '{{ route("write.xls.file.pendaftaran.mcu") }}',
            method: 'POST',
            data: send,
            success: function(response) {
                if (response == null) {
                    return;
                }
                writeXLS(pendaftaran, response.filename, response.row_num, index + 1, limit, id);
            }
        });
    }

    function downloadXLS(param, id) {
        var send = {
            filename: param,
            mcu: id
        };
        console.log(send);
        submitDownloadXLSRequest('{{ route("download.xls.file.pendaftaran.mcu") }}', send);
    }

    function submitDownloadXLSRequest(action, send) {
        if ($('#form_temp').length == 0) {
            $('body').append('<form action="' + action + '" id="form_temp" method="get" style="display:none"></form>');
        }

        var $form = $('#form_temp');
        $form.empty();
        $.each(send, function(i, val) {
            $('<input type="hidden">').attr('name', i).attr('value', val).appendTo($form);
        });
        $('#loading').html('');
        $form.submit();
    }

    function loadEvent(param) {
        console.log(param);
        var inp = '<option value="">--Select Here--</option>';
        for (let i = 0; i < param.length; i++) {
            inp += '<option value="' + param[i].event + '">' + param[i].event + '</option>';
        }
        $('#event').html(inp);
    }

    function loadPaket(param) {
        console.log(param);
        var inp = '<option value="">--Select Here--</option>';
        for (let i = 0; i < param.length; i++) {
            inp += '<option value="' + param[i].nama_paket + '">' + param[i].nama_paket + '</option>';
        }
        $('#paket').html(inp);
    }

    function loadEditEvent(param) {
        console.log(param);
        var inp = '<option value="">--Select Here--</option>';
        for (let i = 0; i < param.length; i++) {
            inp += '<option value="' + param[i].event + '">' + param[i].event + '</option>';
        }
        $('#edit_event').html(inp);
    }

    function loadEditPaket(param) {
        console.log(param);
        var inp = '<option value="">--Select Here--</option>';
        for (let i = 0; i < param.length; i++) {
            inp += '<option value="' + param[i].nama_paket + '">' + param[i].nama_paket + '</option>';
        }
        $('#edit_paket').html(inp);
    }

    function editMCU(params) {
        var deta = {
            id: params
        }
        $.ajax({
            url: '{{ route("ajax.select.mcu") }}',
            data: deta,
            success: function(result) {
                if (result == null) {
                    return
                }
                console.log(result);
                $('#edit_id').val(result.mcu.id);
                $('#edit_nama').val(result.mcu.event);
                $('#edit_kota').val(result.mcu.kota);
                $('#edit_perujuk').val(result.mcu.id_perujuk).trigger('change');
                $('#edit_tahun').val(result.mcu.tahun);
                $('#edit_jumlah').val(result.mcu.jumlah_peserta);
                $('#edit_event').html('<option value="' + result.mcu.event + '">' + result.mcu.event + '</option>');
                $('#edit_paket').html('<option value="' + result.mcu.paket + '">' + result.mcu.paket + '</option>');
                $('#edit_dokter_pj').val(result.mcu.dokter_pj).trigger('change');
                $('#edit_dokter_anamnese').val(result.mcu.dokter_anamnese).trigger('change');
                $('#edit_dokter_laboratorium').val(result.mcu.dokter_laboratorium).trigger('change');
                $('#edit_dokter_radiologi').val(result.mcu.dokter_radiologi).trigger('change');
                $('#edit_dokter_elektromedis').val(result.mcu.dokter_elektromedis).trigger('change');
                $('#edit_dokter_ekg').val(result.mcu.dokter_ekg).trigger('change');
                $('#edit_dokter_audiometri').val(result.mcu.dokter_audiometri).trigger('change');
                $('#edit_printed_by').val(result.mcu.printed_by).trigger('change');
                $('#edit_validation').val(result.mcu.validation).trigger('change');
                $('#edit_qc').val(result.mcu.qc).trigger('change');
                $('#modaledit').modal('show');
            }
        })
    }
</script>
@endsection