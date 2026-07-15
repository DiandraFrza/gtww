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
          <div class="float-left">
            <h4 class="card-title">Master Jenis Barang</h4>
          </div>
          <form method="get" action="{{ route('carimjenisbarang') }}">
            <div class="float-right">
              <div class="search input-group">
                <a class="btn btn-success mx-1 rounded-right" data-toggle="modal" data-target="#modaladd">Tambah Data</a>
                <input class="form-control search-input rounded-left" type="search" placeholder="Cari" autocomplete="off" name="keyword" value="{{ $keyword }}">
                <div class="input-group-append">
                  <button type="submit" class="input-group-text">
                    <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-search" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                      <path fill-rule="evenodd" d="M10.442 10.442a1 1 0 0 1 1.415 0l3.85 3.85a1 1 0 0 1-1.414 1.415l-3.85-3.85a1 1 0 0 1 0-1.415z" />
                      <path fill-rule="evenodd" d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11zM13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </form>
          <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Jenis Barang</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savemjenisbarang') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" for="nama_jenis">Nama</label>
                      <input type="text" class="form-control" name="nama_jenis" placeholder="Masukkan nama jenis barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="keterangan">Keterangan</label>
                      <input type="text" class="form-control" name="keterangan" placeholder="Masukkan keterangan" required>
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
              <table class="table table-hover table-striped" style="font-size: 13px;">
                <thead>
                  <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col">Status</th>
                    <th scope="col">Waktu Update</th>
                    <th scope="col">User Update</th>
                    <th scope="col">Action</th>
                  </tr>
                </thead>
                <tbody>
                  @if( count($data) > 0 )
                  @foreach( $data as $key => $d )
                  <tr>
                    <td scope="row">{{ $d->nama_jenis }}</td>
                    <td scope="row">{{ $d->keterangan }}</td>
                    @if ($d->status == 0)
                    <td scope="row"><span style='color:red'>Tidak Aktif</span></td>
                    @else
                    <td scope="row"><span style='color:green'>Aktif</span></td>
                    @endif
                    <td scope="row">{{ date_format(date_create($d->tanggal_update), 'd-m-Y, H:i') }}</td>
                    <td scope="row">{{ $d->user_update }}</td>
                    <td scope="row">
                      <div style="display:flex; flex-direction:row; justify-content:center">
                        <button class="btn btn-primary mr-1 btn_edit" style="font-size:13px;width: 110px;display:flex; flex-direction:row;" onclick="editJenisBarang('{{ $d->id }}')"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i> Ubah</button>
                        @if( $d->status == 0 )
                        <a href="../hapus/umum/jenisbarang/{{ $d->id }}/1" class="btn btn-success" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i> Aktifkan</a>
                        @else
                        <a href="../hapus/umum/jenisbarang/{{ $d->id }}/0" class="btn btn-danger" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i> Hapus</a>
                        @endif
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  @else
                  <tr>
                    <td colspan="6" scope="row">
                      <center>Data tidak ditemukan.</center>
                    </td>
                  </tr>
                  @endif
                </tbody>
                <tfoot>
                  @if(count($data) > 0)
                  <tr>
                    <td colspan='2'>
                      Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries @if(strlen($keyword) > 0) (filtered) @endif
                    </td>
                    <td colspan='4'>
                      {{ $data->withQueryString()->links('partials.paginator') }}
                    </td>
                  </tr>
                  @endif
                </tfoot>
              </table>
            </div>
          </div>
        </div>
        <div class="modal-edit">
          <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="exampleModalLabel">Form Ubah Master Jenis Barang</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#modaledit').modal('hide')">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('ubahmjenisbarang') }}">
                  @csrf
                  <div class="modal-body" style="text-align: left;">
                    <input type="hidden" name="edit_id" value="" id="edit_id" required>
                    <div class="form-group">
                      <label class="text-bold-600" for="nama_jenis">Nama</label>
                      <input type="text" class="form-control" name="edit_nama_jenis" value="" id="edit_nama_jenis" placeholder="Masukkan nama jenis barang" required>
                    </div>
                    <div class="form-group" style="text-align: left;">
                      <label class="text-bold-600" for="keterangan">Keterangan</label>
                      <input type="text" class="form-control" name="edit_keterangan" value="" id="edit_keterangan" placeholder="Masukkan keterangan" required>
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
  function editJenisBarang(id) {
    var jenis = {
      'id': id
    };
    $.ajax({
      url: "{{ route('ajax.request.jenis.barang') }}",
      type: "GET",
      data: jenis,
      success: function(json) {
        if (json == null) {
          return;
        }
        console.log(json);
        $("#edit_id").val(id);
        $("#edit_nama_jenis").val(json.nama_jenis);
        $("#edit_keterangan").val(json.keterangan);
        $("#modaledit").modal("show");
      }
    });
  }
</script>
@endsection