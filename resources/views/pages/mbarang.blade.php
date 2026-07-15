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
            <h4 class="card-title">Master Barang</h4>
          </div>
          <form method="get" action="{{ route('carimbarang') }}">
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
                  <h5 class="modal-title" id="exampleModalLabel">Form Master Barang</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <form method="post" action="{{ route('savembarang') }}">
                  @csrf
                  <div class="modal-body">
                    <div class="form-group">
                      <label class="text-bold-600" for="id_jenis">Jenis</label>
                      <select name="id_jenis" class="form-control">
                        <option value="" disabled selected>Pilih Jenis Barang</option>
                        @if (count($jenisbarang) > 0)
                        @foreach ($jenisbarang as $jb)
                        <option value="{{ $jb->id }}">{{ $jb->nama_jenis }}</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="kode">Kode</label>
                      <input type="text" class="form-control" name="kode" placeholder="Masukkan kode barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="nama_barang">Nama</label>
                      <input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nama barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="merk">Merk</label>
                      <input type="text" class="form-control" name="merk" placeholder="Masukkan merk barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="spesifikasi">Spesifikasi</label>
                      <textarea rows='3' style='resize: none;' class="form-control" name="spesifikasi" placeholder="Masukkan spesifikasi barang" required></textarea>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="satuan_beli">Satuan Beli</label>
                      <input type="text" class="form-control" name="satuan_beli" placeholder="Masukkan satuan beli barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="konversi">Konversi</label>
                      <input type="text" class="form-control" name="konversi" placeholder="Masukkan konversi" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="satuan_pakai">Satuan Pakai</label>
                      <input type="text" class="form-control" name="satuan_pakai" placeholder="Masukkan satuan pakai barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="harga_satuan">Harga Satuan</label>
                      <input type="text" class="form-control money" name="harga_satuan" placeholder="Masukkan harga satuan barang" required>
                    </div>
                    <div class="form-group">
                      <label class="text-bold-600" for="ppn">PPn (%)</label>
                      <input type="text" class="form-control" name="ppn" placeholder="Masukkan persentase PPn barang" required>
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
                    <th scope="col">Nama Barang</th>
                    <th scope="col">Jenis Barang</th>
                    <th scope="col">Merk</th>
                    <th scope="col">Spesifikasi</th>
                    <th scope="col">Satuan Beli</th>
                    <th scope="col">Konversi</th>
                    <th scope="col">Satuan Pakai</th>
                    <th scope="col">Harga Satuan</th>
                    <th scope="col">PPn</th>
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
                    <td scope="row">{{ $d->nama_barang }}</td>
                    <td scope="row">{{ $d->nama_jenis }}</td>
                    <td scope="row">{{ $d->merk }}</td>
                    <td scope="row">{{ $d->spesifikasi }}</td>
                    <td scope="row">{{ $d->satuan_beli }}</td>
                    <td scope="row">{{ $d->konversi }}</td>
                    <td scope="row">{{ $d->satuan_pakai }}</td>
                    <td scope="row" class="text-right">{{ number_format($d->harga_satuan, 2, ".", ",") }}</td>
                    <td scope="row" class="text-right">{{ number_format($d->ppn, 0, ".", ",") }} %</td>
                    @if ($d->status == 0)
                    <td scope="row"><span style='color:red'>Tidak Aktif</span></td>
                    @else
                    <td scope="row"><span style='color:green'>Aktif</span></td>
                    @endif
                    <td scope="row">{{ date_format(date_create($d->tanggal_update), 'd-m-Y, H:i') }}</td>
                    <td scope="row">{{ $d->user_update }}</td>
                    <td scope="row">
                      <div style="display:flex; flex-direction:row; justify-content:center">
                        <button class="btn btn-primary mr-1 btn_edit" style="font-size:13px;width: 110px;display:flex; flex-direction:row;" onclick="editBarang('{{ $d->id }}')"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i> Ubah</button>
                        @if( $d->status == 0 )
                        <a href="../hapus/umum/barang/{{ $d->id }}/1" class="btn btn-success" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i> Aktifkan</a>
                        @else
                        <a href="../hapus/umum/barang/{{ $d->id }}/0" class="btn btn-danger" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i> Hapus</a>
                        @endif
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  @else
                  <tr>
                    <td colspan="14" scope="row">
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
                    <td colspan='9'>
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
      <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabel">Form Ubah Master Barang</h5>
              <button type="button" class="close" aria-label="Close" onclick="$('#modaledit').modal('hide');">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form method="post" action="{{ route('ubahmbarang') }}">
              @csrf
              <div class="modal-body">
                <input type="hidden" name="edit_id" value="" required id="edit_id" />
                <div class="form-group">
                  <label class="text-bold-600" for="id_jenis">Jenis</label>
                  <select name="edit_id_jenis" class="form-control" id="edit_id_jenis">
                    <option value="" disabled selected>Pilih Jenis Barang</option>
                    @if (count($jenisbarang) > 0)
                    @foreach ($jenisbarang as $jb)
                    <option value="{{ $jb->id }}">{{ $jb->nama_jenis }}</option>
                    @endforeach
                    @endif
                  </select>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="kode">Kode</label>
                  <input type="text" class="form-control" name="edit_kode" placeholder="Masukkan kode barang" required id="edit_kode">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="nama_barang">Nama</label>
                  <input type="text" class="form-control" name="edit_nama_barang" placeholder="Masukkan nama barang" required id="edit_nama_barang">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="merk">Merk</label>
                  <input type="text" class="form-control" name="edit_merk" placeholder="Masukkan merk barang" required id="edit_merk">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="spesifikasi">Spesifikasi</label>
                  <textarea rows='3' style='resize: none;' class="form-control" name="edit_spesifikasi" placeholder="Masukkan spesifikasi barang" required id="edit_spesifikasi"></textarea>
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="satuan_beli">Satuan Beli</label>
                  <input type="text" class="form-control" name="edit_satuan_beli" placeholder="Masukkan satuan beli barang" required id="edit_satuan_beli">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="konversi">Konversi</label>
                  <input type="text" class="form-control" name="edit_konversi" placeholder="Masukkan konversi" required id="edit_konversi">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="satuan_pakai">Satuan Pakai</label>
                  <input type="text" class="form-control" name="edit_satuan_pakai" placeholder="Masukkan satuan pakai barang" required id="edit_satuan_pakai">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="harga_satuan">Harga Satuan</label>
                  <input type="text" class="form-control money" name="edit_harga_satuan" placeholder="Masukkan harga satuan barang" required id="edit_harga_satuan">
                </div>
                <div class="form-group">
                  <label class="text-bold-600" for="ppn">PPn (%)</label>
                  <input type="text" class="form-control" name="edit_ppn" placeholder="Masukkan persentase PPn barang" require id="edit_ppn">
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
  function editBarang(id) {
    var journal = {
      'id': id
    };
    $.ajax({
      url: "{{ route('ajax.request.barang') }}",
      type: "GET",
      data: journal,
      success: function(json) {
        if (json == null) {
          return;
        }
        console.log(json);
        $("#edit_id").val(id);
        $("#edit_id_jenis").val(json.id_jenis);
        $("#edit_kode").val(json.kode);
        $("#edit_nama_barang").val(json.nama_barang);
        $("#edit_merk").val(json.merk);
        $("#edit_spesifikasi").val(json.spesifikasi);
        $("#edit_satuan_beli").val(json.satuan_beli);
        $("#edit_konversi").val(json.konversi);
        $("#edit_satuan_pakai").val(json.satuan_pakai);
        $("#edit_harga_satuan").val(accounting.formatMoney(json.harga_satuan, "", 2, ".", ","));
        $("#edit_ppn").val(json.ppn);
        $("#modaledit").modal("show");
      }
    });
  }
</script>
@endsection