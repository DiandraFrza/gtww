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
                    <h4 class="card-title">Data Pasien</h4>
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
                                        <th>Tanggal</th>
                                        <th>No Registrasi</th>
                                        <th>Pasien</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Usia</th>
                                        <th>Telepon</th>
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
                    data: 'tanggal_daftar',
                    name: 'tanggal_daftar',
                    searchable:false
                },
                {
                    data: 'id_pendaftaran',
                    name: 'id_pendaftaran'
                },
                {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'jk',
                    name: 'jk'
                },
                {
                    data: 'umur',
                    name: 'umur'
                },
                {
                    data: 'telp',
                    name: 'telp'
                },
                {
                    data: 'id',
                    name: 'id',
                }
            ],
            columnDefs: [
                {
                    "targets": 3,
                    "render": function(data, type, row) {
                        if (data == "L") {
                            return "Laki-Laki";
                        } else if (data == "P") {
                            return "Perempuan";
                        } else {
                            return ""
                        }
                    }
                }, {
                    "targets": 6,
                    "orderable": false,
                    "render": function(data, type, row) {
                        var mcu = <?php echo $mcu->id ?>;
                        if (row.id_pendaftaran != null) {
                            return '<a target="_blank" href="../../save/pdf/hasil/mcu?pasien='+row.id_pendaftaran+'" class="btn btn-primary"><i class="fa fa-print"></i></a>';   
                        }else{
                            return '';
                        }
                    }
                }
            ],
        });
    });
</script>
@endsection