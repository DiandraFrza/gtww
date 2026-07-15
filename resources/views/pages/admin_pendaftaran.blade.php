@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')
@section('content')
<style>
    @media (max-width: 767px) {
        .table-responsive .dropdown-menu {
            position: inherit !important;
        }
    }

    @media (min-width: 768px) {
        .table-responsive {
            overflow-x: auto;
        }

        .table-responsive .dropdown-menu {
            position: relative !important;
        }
    }
</style>
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Tabel Pendaftaran</h4>
                </div>
                <div class="row" style="width: 100%; margin-left:0">
                    <div class="col-md-9" style="display: inline-flex; align-items: center;">
                        <label for="">Tanggal : </label>
                        <div style="margin-top: 15px; margin-left: 5px; margin-right: 5px;">
                            <fieldset class="form-group has-icon-left">
                                <input type="text" value="{{$tanggal}}" id="tgl" class="form-control tanggal" placeholder="Select Date">
                                <div class="form-control-position" style="margin-top: 15px;">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                        <button class="btn btn-primary" id="terap" onclick="filter()">Terapkan</button>
                    </div>
                    <div class="col-md-3" style="display: inline-flex; align-items: center; justify-content: flex-end;">
                        <a class="btn btn-success pull-right" href="{{ route('pendaftaran') }}">Tambah Data</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(Session::has('sukses'))
                    <div class="alert alert-success text-center">{{Session::get('sukses')}}</div>
                    @endif
                    <div class="row">
                        <div class="col-lg-12 table-responsive">
                            <table class="table table-drop table-striped" style="width:1200px; text-align: center; font-size: 13px;" id="tabeldaftar">
                                <thead>
                                    <tr>
                                        <th>No. Registrasi</th>
                                        <th>Tanggal</th>
                                        <th>Pasien</th>
                                        <th>Telp</th>
                                        <th>Total</th>
                                        <th>Bayar</th>
                                        <th>Sisa</th>
                                        <th>Petugas</th>
                                        <th>Waktu Pendaftaran</th>
                                        <th>Status</th>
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
<script>
    $(document).ready(function() {
        var tgl = document.getElementById("tgl").value;
        $('#tabeldaftar').DataTable({
            processing: true,
            serverSide: true,
            ajax: './data/pendaftaran/' + tgl,
            columns: [{
                    data: 'noreg',
                    name: 'noreg'
                },
                {
                    data: 'tanggal',
                    name: 'tanggal'
                },
                {
                    data: 'pasien',
                    name: 'pasien'
                },
                {
                    data: 'telp',
                    name: 'telp'
                },
                {
                    data: 'total',
                    name: 'total'
                },
                {
                    data: 'bayar',
                    name: 'bayar'
                },
                {
                    data: 'sisa',
                    name: 'sisa'
                },
                {
                    data: 'user',
                    name: 'user'
                },
                {
                    data: 'waktu_pendaftaran',
                    name: 'waktu_pendaftaran'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'id',
                    name: 'id',
                }
            ],
            columnDefs: [{
                "targets": 0,
                "orderable": false,
                "width": "5%",
                "render": function(data, type, row) {
                    return data;
                }
            }, {
                "targets": 1,
                "orderable": false,
                "render": function(data, type, row) {
                    var d = new Date(data);
                    return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear();
                }
            }, {
                "targets": 3,
                "orderable": false,
                "render": function(data, type, row) {
                    return data;
                }
            }, {
                "targets": 4,
                "orderable": false,
                "render": function(data, type, row) {
                    return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }
            }, {
                "targets": 5,
                "orderable": false,
                "render": function(data, type, row) {
                    return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                }
            }, {
                "targets": 8,
                "orderable": false,
                "render": function(data, type, row) {
                    if (data != null) {
                        var x = data.split(' ');
                        var tgl = x[0].split('-');
                        return tgl[2] + '-' + tgl[1] + '-' + tgl[0] + ' ' + x[1];
                    } else {
                        return '';
                    }
                }
            }, {
                "targets": 6,
                "orderable": false,
                "render": function(data, type, row) {
                    if (data != '') {
                        return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    } else {
                        return "Rp. 0";
                    }
                }
            }, {
                "targets": 10,
                "orderable": false,
                "render": function(data, type, row) {
                    return '<div class="dropdown">' +
                        '<span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>' +
                        '<div class="dropdown-menu dropup">' +
                        '<a class="dropdown-item" href="./batal/pendaftaran/' + data + '"><i class="bx bx-trash mr-1"></i> Hapus</a>' +
                        '</div>' +
                        '</div>';
                }
            }],
        });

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
        var tgl = document.getElementById("tgl").value;
        if (tgl == "") {
            alert('Pilih tanggal terlebih dahulu');
        } else {
            $('#tabeldaftar').dataTable().fnClearTable();
            $('#tabeldaftar').dataTable().fnDestroy();

            $('#tabeldaftar').DataTable({
                processing: true,
                serverSide: true,
                ajax: './data/pendaftaran/' + tgl,
                columns: [{
                        data: 'noreg',
                        name: 'noreg'
                    },
                    {
                        data: 'tanggal',
                        name: 'tanggal'
                    },
                    {
                        data: 'pasien',
                        name: 'pasien'
                    },
                    {
                        data: 'telp',
                        name: 'telp'
                    },
                    {
                        data: 'total',
                        name: 'total'
                    },
                    {
                        data: 'bayar',
                        name: 'bayar'
                    },
                    {
                        data: 'sisa',
                        name: 'sisa'
                    },
                    {
                        data: 'user',
                        name: 'user'
                    },
                    {
                        data: 'waktu_pendaftaran',
                        name: 'waktu_pendaftaran'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'id',
                        name: 'id',
                    }
                ],
                columnDefs: [{
                    "targets": 0,
                    "orderable": false,
                    "width": "5%",
                    "render": function(data, type, row) {
                        return data;
                    }
                }, {
                    "targets": 1,
                    "orderable": false,
                    "render": function(data, type, row) {
                        var d = new Date(data);
                        return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear();
                    }
                }, {
                    "targets": 3,
                    "orderable": false,
                    "render": function(data, type, row) {
                        return data;
                    }
                }, {
                    "targets": 4,
                    "orderable": false,
                    "render": function(data, type, row) {
                        return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                    }
                }, {
                    "targets": 5,
                    "orderable": false,
                    "render": function(data, type, row) {
                        if (data != '') {
                            return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        } else {
                            return "Rp. 0";
                        }
                    }
                }, {
                    "targets": 6,
                    "orderable": false,
                    "render": function(data, type, row) {
                        if (data != '') {
                            return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        } else {
                            return "Rp. 0";
                        }
                    }
                }, {
                    "targets": 8,
                    "orderable": false,
                    "render": function(data, type, row) {
                        if (data != null) {
                            var x = data.split(' ');
                            var tgl = x[0].split('-');
                            return tgl[2] + '-' + tgl[1] + '-' + tgl[0] + ' ' + x[1];
                        } else {
                            return '';
                        }
                    }
                }, {
                    "targets": 10,
                    "orderable": false,
                    "render": function(data, type, row) {
                        return '<div class="dropdown">' +
                            '<span class="bx bx-dots-vertical-rounded font-medium-3 dropdown-toggle nav-hide-arrow cursor-pointer" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" role="menu"></span>' +
                            '<div class="dropdown-menu dropup">' +
                            '<a class="dropdown-item" href="./batal/pendaftaran/' + data + '"><i class="bx bx-trash mr-1"></i> Hapus</a>' +
                            '</div>' +
                            '</div>';
                    }
                }],
            });
        }
    }
</script>
@endsection