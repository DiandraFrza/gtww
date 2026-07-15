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
                    <h4 class="card-title">Tabel Master Dokter</h4>
                    <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
                    <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLongTitle">Tambah Master Dokter</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('post.master.dokter') }}" enctype="multipart/form-data" method="post">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="">Nama Dokter</label>
                                            <input type="text" class="form-control" placeholder="Masukkan nama dokter" name="nama_dokter" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="">Jenis Dokter</label>
                                            <input type="text" class="form-control" name="jenis_dokter" placeholder="Masukkan jenis dokter" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="">TTD</label>
                                            <input type="file" name="ttd" class="form-control">
                                            <span style="color: red; font-weight: bold;">* Tipe file : png / jpg<br>Pastikan nama file tidak ada spasi</span>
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
                <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLongTitle">Ubah Master Dokter</h5>
                                <button type="button" class="close" onclick="closeModalEdit()">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="{{ route('ubah.master.dokter') }}" enctype="multipart/form-data" method="post">
                                @csrf
                                <div class="modal-body">
                                    <input type="hidden" name="id_dokter" id="edit_id_dokter">
                                    <div class="form-group">
                                        <label for="">Nama Dokter</label>
                                        <input type="text" id="edit_nama_dokter" class="form-control" placeholder="Masukkan nama dokter" name="nama_dokter" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Jenis Dokter</label>
                                        <input type="text" class="form-control" name="jenis_dokter" id="edit_jenis_dokter" required placeholder="Masukkan jenis dokter">
                                    </div>
                                    <div class="form-group">
                                        <label for="">TTD</label>
                                        <input type="file" name="ttd" class="form-control">
                                        <span style="color: red; font-weight: bold;">* Tipe file : png / jpg<br>Pastikan nama file tidak ada spasi</span>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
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
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-striped" id="tabel_master_dokter">
                                <thead>
                                    <tr class="text-center">
                                        <th>No.</th>
                                        <th>Nama Dokter</th>
                                        <th>Jenis Dokter</th>
                                        <th>TTD</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center"></tbody>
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
        $('#tabel_master_dokter').DataTable({
            processing: true,
            serverSide: true,
            deferRender: true,
            orderable: false,
            ajax: '{{ route("ajax.tabel.master.dokter") }}',
            columns: [{
                data: 'id',
                name: 'id'
            }, {
                data: 'nama_dokter',
                name: 'nama_dokter'
            }, {
                data: 'jenis_dokter',
                name: 'jenis_dokter'
            }, {
                data: 'ttd',
                name: 'ttd'
            }, {
                data: 'id',
                name: 'id'
            }],
            columnDefs: [{
                "targets": 0,
                "render": function(data, type, row, meta) {
                    return meta.row + 1; // This contains the row index
                }
            }, {
                "targets": 2,
                "render": function(data, type, row) {
                    return '<span style="text-transform:capitalize">' + data + '</span>';
                }
            }, {
                "targets": 3,
                "render": function(data, type, row) {
                    var pub = '{{ env("APP_URL") }}';
                    return '<a style="text-decoration:none; color:#111;" href="'+pub+'/ttd_dokter/' + data + '" target="_blank">' + data + '</span>';
                }
            }, {
                "targets": 4,
                "render": function(data, type, row) {
                    return '<div style="display:flex; flex-direction:row; justify-content:center">' +
                        '<a href="#" class="btn btn-primary mr-1" onclick="showFormEdit(' + data + ')">Ubah</a>' +
                        '<a class="btn btn-danger" href="../hapus/master/dokter?dokter=' + data + '">Hapus</a>' +
                        '</div>';
                }
            }]
        })
    })

    function closeModalEdit() {
        $('#modaledit').modal('hide');
    }

    function showFormEdit(param) {
        $.ajax({
            url: '{{ route("ajax.select.master.dokter") }}',
            data: {
                'id_dokter': param
            },
            success: function(response) {
                console.log(response);
                if (response == null) {
                    return
                }
                $('#edit_id_dokter').val(response.id);
                $('#edit_nama_dokter').val(response.nama_dokter);
                $('#edit_jenis_dokter').val(response.jenis_dokter);
                $('#modaledit').modal('show');
            }
        })
    }
</script>
@endsection