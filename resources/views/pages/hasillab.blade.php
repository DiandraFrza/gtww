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
					<h4 class="card-title">Tabel Hasil Laboratorium</h4>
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
						<div class="col-lg-12" style="display: inline-flex; align-items: center;">
							<label for="">Tanggal : </label>
							<div style="margin-top: 15px; margin-left: 5px; margin-right: 5px;">
								<fieldset class="form-group has-icon-left">
									<input type="text" value="{{$tanggal}}" id="tgl" class="form-control tanggal" placeholder="Select Date">
									<div class="form-control-position" style="margin-top: 15px;">
										<i class='bx bx-calendar'></i>
									</div>
								</fieldset>
							</div>
							<button class="btn btn-primary" onclick="filter()">Terapkan</button>
						</div>
						<div style="overflow-x: auto;">
							<table class="table table-striped" style="width:100%;text-align: center; font-size: 13px;" id="tabellab">
								<thead>
									<tr>
										<th>Tanggal</th>
										<th>No Registrasi</th>
										<th>Pasien</th>
										<th>Jenis Kelamin</th>
										<th>Usia</th>
										<th>Telepon</th>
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
<script src="{{ asset('js/cleave.min.js') }}"></script>
<script>
	var cleave = new Cleave('#tarif', {
		numeral: true,
		numeralThousandsGroupStyle: 'thousand'
	});
</script>
<script>
	$(document).ready(function() {
		$('#tabellab').DataTable({
			processing: true,
			serverSide: true,
			deferRender: true,
			ajax: '{{ route("data.hp.lab", ["tangggal" => $tanggal]) }}',
			columns: [{
					data: 'tanggal',
					name: 'tanggal'
				},
				{
					data: 'noreg',
					name: 'noreg'
				},
				{
					data: 'pasien',
					name: 'pasien'
				},
				{
					data: 'jk',
					name: 'jk'
				},
				{
					data: 'usia',
					name: 'usia'
				},
				{
					data: 'telp',
					name: 'telp',
				},
				{
					data: 'id',
					name: 'id',
				}
			],
			columnDefs: [{
				"targets": 0,
				"render": function(data, type, row) {
					var d = new Date(data);
					return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear();
				}
			}, {
				"targets": 3,
				"orderable": false,
				"render": function(data, type, row) {
					if (data == "L") {
						return "Laki-Laki";
					} else {
						return "Perempuan";
					}
				}
			}, {
				"targets": 4,
				"render": function(data, type, row) {
					return data + " tahun";
				}
			}, {
				"targets": 6,
				"render": function(data, type, row) {
					var narkoba = '';
					var antigen = '';
					var pcr = '';
					for (let i = 0; i < row.hasillab.length; i++) {
						console.log(row.hasillab[i]);
						if (row.hasillab[i].layanan.toLowerCase().includes('antigen')) {
							antigen = '<a class="btn btn-info ml-1" target="_blank" href="../cetak/hasil/antigen/' + data + '" data-toggle="tooltip" title="Cetak Antigen"><i class="fa fa-print"></i></a>';
						}
						if (row.hasillab[i].layanan.toLowerCase().includes('pcr')) {
							pcr = '<a class="btn btn-warning ml-1" target="_blank" href="../cetak/hasil/pcr/' + data + '" data-toggle="tooltip" title="Cetak PCR"><i class="fa fa-print"></i></a>';
						}
						if (row.hasillab[i].layanan.toLowerCase().includes('narkoba')) {
							narkoba = '<a class="btn btn-danger ml-1" target="_blank" href="../cetak/hasil/narkoba/' + data + '" data-toggle="tooltip" title="Cetak Hasil Pemeriksaan Narkoba"><i class="fa fa-print"></i></a>';
						}
					}
					return '<div style="display:flex; flex-direction:row">' +
						'<a class="btn btn-success mr-1" href="../form/penunjang/lab/' + data + '" data-toggle="tooltip" title="Lihat"><i class="fa fa-desktop"></i></a>' +
						'<a class="btn btn-primary" target="_blank" href="../cetak/hasil/penunjang/lab/' + data + '" data-toggle="tooltip" title="Cetak Laboratorium"><i class="fa fa-print"></i></a>' +
						antigen +
						pcr +
						narkoba +
						'</div>';
				}
			}],
		});

		$('.tanggal').pickadate({
			format: 'dd-mm-yyyy',
			editable: true,
			selectMonths: true,
			selectYears: true,
			min: [1945, 1, 1],
			max: [2030, 12, 31]
		});
	});

	function filter() {
		var tgl = document.getElementById("tgl").value;
		if (tgl == "") {
			alert('Pilih tanggal terlebih dahulu');
		} else {
			$('#tabellab').dataTable().fnClearTable();
			$('#tabellab').dataTable().fnDestroy();
			$('#tabellab').DataTable({
				processing: true,
				serverSide: true,
				deferRender: true,
				ajax: '../data/penunjang/lab?tanggal=' + tgl,
				columns: [{
						data: 'tanggal',
						name: 'tanggal'
					},
					{
						data: 'noreg',
						name: 'noreg'
					},
					{
						data: 'pasien',
						name: 'pasien'
					},
					{
						data: 'jk',
						name: 'jk'
					},
					{
						data: 'usia',
						name: 'usia'
					},
					{
						data: 'telp',
						name: 'telp',
					},
					{
						data: 'id',
						name: 'id',
					}
				],
				columnDefs: [{
					"targets": 0,
					"render": function(data, type, row) {
						var d = new Date(data);
						return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear();
					}
				}, {
					"targets": 3,
					"orderable": false,
					"render": function(data, type, row) {
						if (data == "L") {
							return "Laki-Laki";
						} else {
							return "Perempuan";
						}
					}
				}, {
					"targets": 4,
					"render": function(data, type, row) {
						return data + " tahun";
					}
				}, {
					"targets": 6,
					"render": function(data, type, row) {
						var narkoba = '';
						var antigen = '';
						var pcr = '';
						for (let i = 0; i < row.hasillab.length; i++) {
							console.log(row.hasillab[i]);
							if (row.hasillab[i].layanan.toLowerCase().includes('antigen')) {
								antigen = '<a class="btn btn-info ml-1" target="_blank" href="../cetak/hasil/antigen/' + data + '" data-toggle="tooltip" title="Cetak Antigen"><i class="fa fa-print"></i></a>';
							}
							if (row.hasillab[i].layanan.toLowerCase().includes('pcr')) {
								pcr = '<a class="btn btn-warning ml-1" target="_blank" href="../cetak/hasil/pcr/' + data + '" data-toggle="tooltip" title="Cetak PCR"><i class="fa fa-print"></i></a>';
							}
							if (row.hasillab[i].layanan.toLowerCase().includes('narkoba')) {
								narkoba = '<a class="btn btn-danger ml-1" target="_blank" href="../cetak/hasil/narkoba/' + data + '" data-toggle="tooltip" title="Cetak Hasil Pemeriksaan Narkoba"><i class="fa fa-print"></i></a>';
							}
						}
						return '<div style="display:flex; flex-direction:row">' +
							'<a class="btn btn-success mr-1" href="../form/penunjang/lab/' + data + '" data-toggle="tooltip" title="Lihat"><i class="fa fa-desktop"></i></a>' +
							'<a class="btn btn-primary" target="_blank" href="../cetak/hasil/penunjang/lab/' + data + '" data-toggle="tooltip" title="Cetak Laboratorium"><i class="fa fa-print"></i></a>' +
							antigen +
							pcr +
							narkoba +
							'</div>';
					}
				}],
			});
		}
	}
</script>
@endsection