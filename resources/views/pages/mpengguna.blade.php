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
          <h4 class="card-title">Tabel Master Pengguna</h4>
          <!-- <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
          <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Pegawai</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savemkaryawan') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">NIP Pegawai</label>
                      <input type="number" class="form-control" name="nip" placeholder="Masukkan nip pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">NIK Pegawai</label>
                      <input type="number" class="form-control" name="nik" placeholder="Masukkan nik pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Nama Pegawai</label>
                      <input type="text" class="form-control" name="nama" placeholder="Masukkan nama pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
                      <input type="text" class="form-control" name="alamat" placeholder="Masukkan alamat pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">No.Telepon Pegawai</label>
                      <input type="number" class="form-control" name="telp" placeholder="Masukkan nomor telepon pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Email Pegawai</label>
                      <input type="email" class="form-control" name="email" placeholder="Masukkan email pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Jabatan Pegawai</label>
                      <input type="text" class="form-control" name="jabatan" placeholder="Masukkan jabatan pegawai" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Username</label>
                      <input type="text" class="form-control" name="username" placeholder="Masukkan username" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="exampleInputEmail1">Password</label>
                      <input type="password" class="form-control" name="pass" placeholder="Masukkan password" required>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
                </form>
              </div>
            </div>
          </div> -->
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
              <table class="table table-striped" style="text-align: center; font-size: 13px;" id="tabelpegawai">
                <thead>
                  <tr>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Status</th>
                    <th>Waktu Update</th>
                    <th>User Update</th>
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
    $('#tabelpegawai').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{ route("data.master.pengguna") }}',
      columns: [
        {
          data: 'nama',
          name: 'nama'
        },
        {
          data: 'username',
          name: 'username',
        },
        {
          data: 'status',
          name: 'status',
        },
        {
          data: 'tanggal_update',
          name: 'tanggal_update',
        },
        {
          data: 'user_update',
          name: 'user_update',
        }
      ],
      columnDefs:[
        {
          "targets": 2,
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
          "render": function(data, type, row) {
            var d = new Date(data);
            return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear() + " " + 
            (d.getHours() + 1 < 10 ? '0' : '') + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes();
          }
        }
      ],
    });
  });
</script>
@endsection