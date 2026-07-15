@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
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
                    <h4 class="card-title">Tabel Hasil MCU</h4>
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
                            <table class="table table-striped" style="text-align: center; font-size: 13px; width:100%" id="tabelbank">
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

    $(document).ready(function() {
        $('#tabelbank').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            orderable: false,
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
                "width" : '18%',
                "render": function(data, type, row) {
                    return '<a class="btn btn-danger" href="../list/pasien/mcu?id='+data+'" style="display:flex; justify-content:center; align-items:center"><i class="fa fa-arrow-up" style="padding-right: 5px; font-size:15px"></i>List Pasien</a>';
                }
            }],
        });
    });
</script>
@endsection