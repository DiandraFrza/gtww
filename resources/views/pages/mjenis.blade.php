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
          <h4 class="card-title">Tabel Master Jenis Perujuk</h4>
          <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
          <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Jenis Perujuk</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savemjenis') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Nama Jenis</label>
                      <input type="text" class="form-control" name="nama" id="exampleInputEmail1" placeholder="Masukkan jenis perujuk" required>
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
        @if ($errors->any())
        <div class="alert alert-danger">
          <ul style="list-style-type: none;" class="pt-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif
        <div class="modal-edit">
          <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Ubah Jenis Perujuk</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#modaledit').modal('hide')">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('ubahmjenis') }}">
                  @csrf
                  <div class="modal-body" style="text-align: left;">
                    <input type="hidden" name="edit_id" id="edit_id" value="">
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Nama Jenis</label>
                      <input type="text" class="form-control" name="edit_nama" value="" id="edit_nama" placeholder="Masukkan jenis perujuk">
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
          <div class="row">
            <div class="col-lg-12 table-responsive">
              <table class="table table-striped" style="text-align: center; font-size: 13px;" id="tabeljenis">
                <thead>
                  <tr>
                    <th>Nama Layanan</th>
                    <th>Status</th>
                    <th>User Update</th>
                    <th>Waktu Update</th>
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
  function editJenis(id) {
    var jenis = {
      'id': id
    };
    $.ajax({
      url: "{{ route('ajax.request.jenis.perujuk') }}",
      type: "GET",
      data: jenis,
      success: function(json) {
        if (json == null) {
          return;
        }
        console.log(json);
        $("#edit_id").val(id);
        $("#edit_nama").val(json.nama);
        $("#modaledit").modal("show");
      }
    });
  }

  $(document).ready(function() {
    $('#tabeljenis').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{ route("data.master.jenis") }}',
      columns: [{
          data: 'nama',
          name: 'nama'
        },
        {
          data: 'status',
          name: 'status'
        },
        {
          data: 'user_update',
          name: 'user_update'
        },
        {
          data: 'tanggal_update',
          name: 'tanggal_update'
        },
        {
          data: 'id',
          name: 'id',
        }
      ],
      columnDefs: [{
          "targets": 0,
          "orderable": true,
          "width": "25%",
        },
        {
          "targets": 1,
          "orderable": false,
          "render": function(data, type, row) {
            if (data == 0) {
              return "<span style='color:red'>Tidak Aktif</span>"
            } else {
              return "<span style='color:green'>Aktif</span>"
            }
          }
        },
        {
          "targets": 3,
          "orderable": false,
          "width": "20%",
          "render": function(data, type, row) {
            var d = new Date(data);
            return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear() + " " +
              (d.getHours() + 1 < 10 ? '0' : '') + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes();
          }
        }, {
          "targets": 4,
          "orderable": false,
          "render": function(data, type, row) {
            if (row.status == 0) {
              btn = '<a class="btn btn-success ml-1" style="font-size:13px; display:flex; flex-direction:row;" href="../hapus/pendaftaran/jenis/' + data + '/1"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i>Aktifkan</a>'
            } else {
              btn = '<a class="btn btn-danger ml-1" style="font-size:13px; display:flex; flex-direction:row; width:100%" href="../hapus/pendaftaran/jenis/' + data + '/0"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i>Hapus</a>'
            }
            return '<div style="display:flex; flex-direction:row">' +
              '<button onclick="editJenis(' + data + ')" class="btn btn-primary" style="font-size:13px; display:flex; flex-direction:row"><i class="fa fa-edit" style="padding-right: 5px; font-size:15px;"></i>Ubah</button>' +
              btn +
              '</div>';
          }
        }
      ],
    });
  });
</script>
@endsection