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
            <h4 class="card-title">Master Vendor</h4>
          </div>
          <form method="get" action="{{ route('carimvendor') }}">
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
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Vendor</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savemvendor') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" for="kode">Kode</label>
                      <input type="text" class="form-control" name="kode" placeholder="Masukkan kode vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="nama_vendor">Nama</label>
                      <input type="text" class="form-control" name="nama_vendor" placeholder="Masukkan nama vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="npwp">NPWP</label>
                      <input type="text" class="form-control" name="npwp" placeholder="Masukkan npwp vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="alamat">Alamat</label>
                      <input type="text" class="form-control" name="alamat" placeholder="Masukkan alamat vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="no_telp">No. Telp.</label>
                      <input type="text" class="form-control" name="no_telp" placeholder="Masukkan no. telp. vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="email">Email</label>
                      <input type="text" class="form-control" name="email" placeholder="Masukkan email vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="website">Website</label>
                      <input type="text" class="form-control" name="website" placeholder="Masukkan no. telp. vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="nomor_kontrak">No. Kontrak</label>
                      <input type="text" class="form-control" name="nomor_kontrak" placeholder="Masukkan nomor kontrak vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="jenis_kontrak">Jenis Kontrak</label>
                      <input type="text" class="form-control" name="jenis_kontrak" placeholder="Masukkan jenis kontrak vendor" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="nama_pic">Nama PIC</label>
                      <input type="text" class="form-control" name="nama_pic" placeholder="Masukkan nama PIC" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="telp_pic">Telp. PIC</label>
                      <input type="text" class="form-control" name="telp_pic" placeholder="Masukkan telp PIC" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="email_pic">Email PIC</label>
                      <input type="text" class="form-control" name="email_pic" placeholder="Masukkan email PIC" required>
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
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Vendor</th>
                    <th scope="col">NPWP</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">No. Telp.</th>
                    <th scope="col">Email</th>
                    <th scope="col">Website</th>
                    <th scope="col">No. Kontrak</th>
                    <th scope="col">Jenis Kontrak</th>
                    <th scope="col">Nama PIC</th>
                    <th scope="col">Telp. PIC</th>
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
                    <td scope="row">{{ $d->kode }}</td>
                    <td scope="row">{{ $d->nama_vendor }}</td>
                    <td scope="row">{{ $d->npwp }}</td>
                    <td scope="row">{{ $d->alamat }}</td>
                    <td scope="row">{{ $d->no_telp }}</td>
                    <td scope="row">{{ $d->email }}</td>
                    <td scope="row">{{ $d->website }}</td>
                    <td scope="row">{{ $d->nomor_kontrak }}</td>
                    <td scope="row">{{ $d->jenis_kontrak }}</td>
                    <td scope="row">{{ $d->nama_pic }}</td>
                    <td scope="row">{{ $d->telp_pic }}</td>
                    @if ($d->status == 0)
                    <td scope="row"><span style='color:red'>Tidak Aktif</span></td>
                    @else
                    <td scope="row"><span style='color:green'>Aktif</span></td>
                    @endif
                    <td scope="row">{{ date_format(date_create($d->tanggal_update), 'd-m-Y, H:i') }}</td>
                    <td scope="row">{{ $d->user_update }}</td>
                    <td scope="row">
                      <div style="display:flex; flex-direction:row; justify-content:center">
                        <button class="btn btn-primary mr-1 btn_edit" style="font-size:13px;width: 110px;display:flex; flex-direction:row;" onclick="editVendor('{{ $d->id }}')"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i> Ubah</button>
                        @if( $d->status == 0 )
                        <a href="../hapus/umum/vendor/{{ $d->id }}/1" class="btn btn-success" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i> Aktifkan</a>
                        @else
                        <a href="../hapus/umum/vendor/{{ $d->id }}/0" class="btn btn-danger" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i> Hapus</a>
                        @endif
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  @else
                  <tr>
                    <td colspan="15" scope="row">
                      <center>Data tidak ditemukan.</center>
                    </td>
                  </tr>
                  @endif
                </tbody>
                <tfoot>
                  @if(count($data) > 0)
                  <tr>
                    <td colspan='5'>
                      Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries @if(strlen($keyword) > 0) (filtered) @endif
                    </td>
                    <td colspan='10'>
                      {{ $data->withQueryString()->links('partials.paginator') }}
                    </td>
                  </tr>
                  @endif
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="modaledit" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modaledit">Form Ubah Master Vendor</h5>
              <button type="button" class="close" aria-label="Close" onclick="$('#modaledit').modal('hide');">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" action="{{ route('ubahmvendor') }}">
              @csrf
              <div class="modal-body">
                <input type="hidden" name="edit_id" value="" required id="edit_id" />
                <div class="form-group">
                  <label class="text-bold-600" for="edit_kode">Kode</label>
                  <input type="text" class="form-control" name="edit_kode" id="edit_kode" placeholder="Masukkan kode vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_nama_vendor">Nama</label>
                  <input type="text" class="form-control" name="edit_nama_vendor" id="edit_nama_vendor" placeholder="Masukkan nama vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_npwp">NPWP</label>
                  <input type="text" class="form-control" name="edit_npwp" id="edit_npwp" placeholder="Masukkan npwp vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_alamat">Alamat</label>
                  <input type="text" class="form-control" name="edit_alamat" id="edit_alamat" placeholder="Masukkan alamat vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_no_telp">No. Telp.</label>
                  <input type="text" class="form-control" name="edit_no_telp" id="edit_no_telp" placeholder="Masukkan no. telp. vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_email">Email</label>
                  <input type="text" class="form-control" name="edit_email" id="edit_email" placeholder="Masukkan email vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_website">Website</label>
                  <input type="text" class="form-control" name="edit_website" id="edit_website" placeholder="Masukkan no. telp. vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_nomor_kontrak">No. Kontrak</label>
                  <input type="text" class="form-control" name="edit_nomor_kontrak" id="edit_nomor_kontrak" placeholder="Masukkan nomor kontrak vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_jenis_kontrak">Jenis Kontrak</label>
                  <input type="text" class="form-control" name="edit_jenis_kontrak" id="edit_jenis_kontrak" placeholder="Masukkan jenis kontrak vendor" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_nama_pic">Nama PIC</label>
                  <input type="text" class="form-control" name="edit_nama_pic" id="edit_nama_pic" placeholder="Masukkan nama PIC" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_telp_pic">Telp. PIC</label>
                  <input type="text" class="form-control" name="edit_telp_pic" id="edit_telp_pic" placeholder="Masukkan telp PIC" required>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="edit_email_pic">Email PIC</label>
                  <input type="text" class="form-control" name="edit_email_pic" id="edit_email_pic" placeholder="Masukkan email PIC" required>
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
</section>
<!-- Tooltip validations end -->
@endsection

{{-- page scripts --}}
@section('page-scripts')
<script src="{{asset('js/scripts/forms/form-tooltip-valid.js')}}"></script>
<script>
  function editVendor(id) {
    var journal = {
      'id': id
    };
    $.ajax({
      url: "{{ route('ajax.request.vendor') }}",
      type: "GET",
      data: journal,
      success: function(json) {
        if (json == null) {
          return;
        }
        $("#edit_id").val(id);
        $("#edit_kode").val(json.kode);
        $("#edit_nama_vendor").val(json.nama_vendor);
        $("#edit_npwp").val(json.npwp);
        $("#edit_alamat").val(json.alamat);
        $("#edit_no_telp").val(json.no_telp);
        $("#edit_email").val(json.email);
        $("#edit_website").val(json.website);
        $("#edit_nomor_kontrak").val(json.nomor_kontrak);
        $("#edit_jenis_kontrak").val(json.jenis_kontrak);
        $("#edit_nama_pic").val(json.nama_pic);
        $("#edit_telp_pic").val(json.telp_pic);
        $("#edit_email_pic").val(json.email_pic);
        $("#modaledit").modal("show");
      }
    });
  }
</script>
@endsection