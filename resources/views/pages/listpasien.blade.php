@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','SIMLAB')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/3.3.3/css/fixedColumns.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/jquery.dataTables.min.css">
<!-- Basic Inputs start -->
<section id="basic-input">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h4 class="card-title">Tabel Daftar Pasien</h4>
					<a class="btn btn-success" href="{{ route('form.tambah.pasien') }}">Tambah Data</a>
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
							<table class="striped row-border order-column" style="width:1500px;text-align: center; font-size: 13px;" id="tabelpasien">
								<thead>
									<tr>
										<th>NRM</th>
										<th>KTP</th>
										<th style="width: 200px;">Nama</th>
										<th>Jenis Kelamin</th>
										<th style="width: 800px;">Alamat</th>
										<th>Telepon</th>
										<th>Email</th>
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
		$('#tabelpasien').DataTable({
			processing: true,
			serverSide: true,
			deferRender: true,
			scrollX: true,
			scrollY: "300px",
			orderable: false,
			scrollCollapse: false,
			responsive: true,
			fixedColumns: {
				leftColumns: 3
			},
			ajax: '{{ route("data.pasien") }}',
			columns: [{
					data: 'nrm',
					name: 'nrm'
				},
				{
					data: 'ktp',
					name: 'ktp'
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
					data: 'alamat',
					name: 'alamat',
				},
				{
					data: 'telp',
					name: 'telp',
				},
				{
					data: 'email',
					name: 'email',
				},
				{
					data: 'id',
					name: 'id',
				}
			],
			columnDefs: [{
					"targets": 0,
					"orderable": false,
				},
				{
					"targets": 3,
					"orderable": false,
					"render": function(data, type, row) {
						if (data == "L") {
							return "Laki-Laki";
						} else if (data == "P") {
							return "Perempuan";
						} else {
							return ""
						}
					}
				},
				{
					"targets": 4,
					"orderable": false,
					"render": function(data, type, row) {
						if (data != "") {
							return data + ', ' + row.kelurahan + ', ' + row.kecamatan + ', ' + row.kota + ', ' + row.provinsi
						} else {
							return "";
						}
					}
				}, {
					"targets": 7,
					"orderable": false,
					"render": function(data, type, row) {
						return '<a href="../form/ubah/pasien/' + data + '" class="btn btn-primary mr-1 d-flex justify-content-center" style="font-size:13px;width:100%"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i>Ubah</a>';
					}
				}
			],
		});
	});
</script>
@endsection