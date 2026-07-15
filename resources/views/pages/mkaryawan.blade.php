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
						<h4 class="card-title">Master Karyawan</h4>
					</div>
					<form method="get" action="{{ route('carimkaryawan') }}">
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
									<h5 class="modal-title" id="exampleModalLabel">Form Master Pegawai</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<form method="post" action="{{ route('savemkaryawan') }}">
									@csrf
									<div class="modal-body">
										<input type="hidden" name="nama_unit" id="nama_unit" required>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">NIP Pegawai</label>
											<input type="number" class="form-control" name="nip" placeholder="Masukkan nip pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">NIK Pegawai</label>
											<input type="number" class="form-control" name="nik" placeholder="Masukkan nik pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">SIP Pegawai</label>
											<input type="text" class="form-control" name="sip" placeholder="Masukkan sip pegawai" required>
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
											<label class="text-bold-600" for="id_unit">Unit</label>
											<select name="id_unit" id="id_unit" class="form-control">
												<option value="" disabled selected>Pilih Unit</option>
												@if (count($unit) > 0)
												@foreach ($unit as $u)
												<option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
												@endforeach
												@endif
											</select>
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
										<th scope="col">NIK</th>
										<th scope="col">NIP</th>
										<th scope="col">SIP</th>
										<th scope="col">Nama</th>
										<th scope="col">Alamat</th>
										<th scope="col">Telepon</th>
										<th scope="col">Email</th>
										<th scope="col">Jabatan</th>
										<th scope="col">Unit</th>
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
										<td scope="row">{{ $d->nik }}</td>
										<td scope="row">{{ $d->nip }}</td>
										<td scope="row">{{ $d->sip }}</td>
										<td scope="row">{{ $d->nama }}</td>
										<td scope="row">{{ $d->alamat }}</td>
										<td scope="row">{{ $d->telp }}</td>
										<td scope="row">{{ $d->email }}</td>
										<td scope="row">{{ $d->jabatan }}</td>
										<td scope="row">{{ $d->nama_unit }}</td>
										@if ($d->status == 0)
										<td scope="row"><span style='color:red'>Tidak Aktif</span></td>
										@else
										<td scope="row"><span style='color:green'>Aktif</span></td>
										@endif
										<td scope="row">{{ date_format(date_create($d->tanggal_update), 'd-m-Y, H:i') }}</td>
										<td scope="row">{{ $d->user_update }}</td>
										<td scope="row">
											<div style="display:flex; flex-direction:row; justify-content:center">
												<button class="btn btn-primary mr-1 btn_edit" style="font-size:13px;width: 110px;display:flex; flex-direction:row;" onclick="editKaryawan('{{ $d->id }}')"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i> Ubah</button>
												@if( $d->status == 0 )
												<a href="../hapus/umum/karyawan/{{ $d->id }}/1" class="btn btn-success" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i> Aktifkan</a>
												@else
												<a href="../hapus/umum/karyawan/{{ $d->id }}/0" class="btn btn-danger" style="font-size:13px;width: 110px;display:flex; flex-direction:row; justify-content:center;"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i> Hapus</a>
												@endif
											</div>
										</td>
									</tr>
									@endforeach
									@else
									<tr>
										<td colspan="12" scope="row">
											<center>Data tidak ditemukan.</center>
										</td>
									</tr>
									@endif
								</tbody>
								<tfoot>
									@if(count($data) > 0)
									<tr>
										<td colspan='4'>
											Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} entries @if(strlen($keyword) > 0) (filtered) @endif
										</td>
										<td colspan='8'>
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
									<h5 class="modal-title" id="exampleModalLabel">Form Ubah Data Pegawai</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#modaledit').modal('hide')">
										<span aria-hidden="true">&times;</span>
									</button>
								</div>
								<form method="post" action="{{ route('ubahmkaryawan') }}">
									@csrf
									<div class="modal-body" style="text-align: left;">
										<input type="hidden" name="edit_id" value="" id="edit_id">
										<input type="hidden" name="edit_nama_unit" id="edit_nama_unit" required>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">NIP Pegawai</label>
											<input type="number" class="form-control" value="" name="edit_nip" id="edit_nip" placeholder="Masukkan nip pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">NIK Pegawai</label>
											<input type="number" class="form-control" value="" name="edit_nik" id="edit_nik" placeholder="Masukkan nik pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">SIP Pegawai</label>
											<input type="text" class="form-control" value="" name="edit_sip" id="edit_sip" placeholder="Masukkan sip pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Nama Pegawai</label>
											<input type="text" class="form-control" value="" name="edit_nama" id="edit_nama" placeholder="Masukkan nama pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
											<input type="text" class="form-control" value="" name="edit_alamat" id="edit_alamat" placeholder="Masukkan alamat pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">No.Telepon Pegawai</label>
											<input type="number" class="form-control" value="" name="edit_telp" id="edit_telp" placeholder="Masukkan nomor telepon pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Email Pegawai</label>
											<input type="email" class="form-control" value="" name="edit_email" id="edit_email" placeholder="Masukkan email pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Jabatan Pegawai</label>
											<input type="text" class="form-control" value="" name="edit_jabatan" id="edit_jabatan" placeholder="Masukkan jabatan pegawai" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="id_unit">Unit</label>
											<select name="edit_id_unit" id="edit_id_unit" class="form-control">
												<option value="" disabled selected>Pilih Unit</option>
												@if (count($unit) > 0)
												@foreach ($unit as $u)
												<option value="{{ $u->id }}">{{ $u->nama_unit }}</option>
												@endforeach
												@endif
											</select>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Username</label>
											<input type="text" class="form-control" readonly value="" name="edit_username" id="edit_username" placeholder="Masukkan username" required>
										</div>
										<div class="form-group">
											<label class="text-bold-600" for="exampleInputEmail1">Password</label>
											<input type="password" class="form-control" value="" name="edit_pass" id="edit_pass" placeholder="Masukkan password" required>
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
	function editKaryawan(id) {
		var pegawai = {
			'id': id
		};
		$.ajax({
			url: "{{ route('ajax.request.karyawan') }}",
			type: "GET",
			data: pegawai,
			success: function(json) {
				if (json == null) {
					return;
				}
				console.log(json);
				$("#edit_id").val(id);
				$("#edit_id_unit").val(json.id_unit);
				$("#edit_nama_unit").val(json.nama_unit);
				$("#edit_nip").val(json.nip);
				$("#edit_nik").val(json.nik);
				$("#edit_sip").val(json.sip);
				$("#edit_nama").val(json.nama);
				$("#edit_alamat").val(json.alamat);
				$("#edit_telp").val(json.telp);
				$("#edit_email").val(json.email);
				$("#edit_jabatan").val(json.jabatan);
				$("#edit_username").val(json.username);
				$("#edit_pass").val(json.password);
				$("#modaledit").modal("show");
			}
		});
	}

	$(document).ready(function() {
		$("#id_unit").on("change", function() {
			var selected_text = $("#id_unit option:selected").text();
			$("#nama_unit").val(selected_text);
		});

		$("#edit_id_unit").on("change", function() {
			var selected_text = $("#edit_id_unit option:selected").text();
			$("#edit_nama_unit").val(selected_text);
		});
	});
</script>
@endsection