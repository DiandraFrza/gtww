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
          <h4 class="card-title">Tabel Master Unit</h4>
          <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
          <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Unit</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savemunit') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" >Kode</label>
                      <input type="number" class="form-control" name="kode" placeholder="Masukkan Kode unit" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" >Nama Unit</label>
                      <input type="text" class="form-control" name="nama_unit" placeholder="Masukkan nama unit" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" >Status</label>
                      <select class="form-control" name="status" >
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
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
            <div class="col-lg-12 table-responsive">
              <table class="table table-striped" style="text-align: center; width:2000px; font-size: 13px;" id="tabelunit">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Kode</th>
                    <th>Nama Unit</th>
                    <th>Status</th>
                    <th>Waktu Update</th>
                    <th>User Update</th>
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
    $('#tabelunit').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{ route("data.master.unit") }}',
      columns: [{
          data: 'id',
          name: 'id',
        },
        {
          data: 'kode',
          name: 'kode'
        },
        {
          data: 'nama_unit',
          name: 'nama_unit'
        },
        {
          data: 'status',
          name: 'status',
        },
        {
          data: 'last_update',
          name: 'last_update',
        },
        {
          data: 'user_update',
          name: 'user_update',
        },
        {
          data: 'id',
          name: 'id',
        }
      ],
      columnDefs: [{
          "targets": 0,
          "orderable": true,
        },
        {
          "targets": 1,
          "orderable": true,
        },
        {
          "targets": 2,
          "orderable": true,
        },
        {
          "targets": 3,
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
          "targets": 4,
          "orderable": false,
          "render": function(data, type, row) {
            var d = new Date(data);
            return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear() + " " + 
            (d.getHours() + 1 < 10 ? '0' : '') + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes();
          }
        }, {
          "targets": 6,
          "orderable": false,
          "render": function(data, type, row) {
            return '<div style="display:flex; flex-direction:row; justify-content:center">' +
              '<a class="btn btn-danger ml-1" style="font-size:13px;display:flex; flex-direction:row;" href="../umum/hapusmunit/' + data + '/0"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i>Hapus</a>'+
              ' <button class="btn btn-primary" style="font-size:13px;display:flex; flex-direction:row;" data-toggle="modal" data-target="#modaledit' + data + '"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i>Ubah</button>' +
              '<div class="modal fade" id="modaledit' + data + '" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">' +
              '<div class="modal-dialog" role="document">' +
              '<div class="modal-content">' +
              '<div class="modal-header">' +
              '<h5 class="modal-title" id="exampleModalLabel">Form Unit</h5>' +
              '<button type="button" class="close" data-dismiss="modal" aria-label="Close">' +
              '<span aria-hidden="true">&times;</span>' +
              '</button>' +
              '</div>' +
              '<form method="post" action="{{ route("ubahmunit") }}">' +
              '@csrf' +
              '<div class="modal-body" style="text-align: left;">' +
              '<input type="hidden" name="id" value="' + row.id + '">' +
              
              '<div class="form-group">' +
              '<label class="text-bold-600" for="exampleInputEmail1">Kode</label>' +
              '<input type="number" class="form-control" value="' + row.kode + '" name="kode" placeholder="Masukkan kode unit" required>' +
              '</div>' +

              '<div class="form-group">' +
              '<label class="text-bold-600" for="exampleInputEmail1">Nama Unit</label>' +
              '<input type="text" class="form-control" value="' + row.nama_unit + '" name="nama_unit" placeholder="Masukkan nama unit" required>' +
              '</div>' +
              
              '<div class="form-group">' +
              '<label class="text-bold-600" for="exampleInputEmail1">Status</label>' +
              '<select class="form-control" name="status" >' +
                '<option value="1" '+(row.status==1?"selected":"")+' >Aktif</status>'+
                '<option value="0" '+(row.status==0?"selected":"")+' >Tidak Aktif</status>'+
              '</select>'+
              '</div>' +
              

              '<div class="modal-footer">' +
              '<button type="submit" class="btn btn-primary">Simpan</button>' +
              '</div>' +
              '</form>' +
              '</div>' +
              '</div>' +
              '</div>' +
              '</div>';
          }
        }
      ],
    });
  });
</script>
@endsection