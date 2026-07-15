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
          <h4 class="card-title">Tabel Master Tarif Paket</h4>
          <a href="{{ route('formmtpaket') }}" class="btn btn-success">Tambah Data</a>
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
              <table class="table table-striped" style="text-align: center;font-size: 13px; width:1700px" id="tabelbank">
                <thead>
                  <tr>
                    <th>Nama Perujuk</th>
                    <th>Tahun</th>
                    <th>Event</th>
                    <th>Nama Paket</th>
                    <th>Tarif Total</th>
                    <th>Diskon</th>
                    <th>Tarif Akhir</th>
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
    $('#tabelbank').DataTable({
      processing: true,
      serverSide: true,
      ajax: '{{ route("data.master.paket") }}',
      columns: [{
          data: 'nama',
          name: 'nama'
        },
        {
          data: 'tahun',
          name: 'tahun'
        },
        {
          data: 'event',
          name: 'event'
        },
        {
          data: 'nama_paket',
          name: 'nama_paket'
        },
        {
          data: 'tarif_total',
          name: 'tarif_total'
        },
        {
          data: 'diskon',
          name: 'diskon'
        },
        {
          data: 'tarif_akhir',
          name: 'tarif_akhir'
        },
        {
          data: 'status',
          name: 'status'
        },
        {
          data: 'tanggal_update',
          name: 'tanggal_update'
        },
        {
          data: 'user_update',
          name: 'user_update'
        },
        {
          data: 'id',
          name: 'id',
        }
      ],
      columnDefs: [{
        "targets": 0,
        "orderable": true,
        "width": "20%",
      }, {
        "targets": 4,
        "orderable": false,
        "render": function(data, type, row) {
          return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
      }, {
        "targets": 5,
        "orderable": false,
        "render": function(data, type, row) {
          return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
      }, {
        "targets": 6,
        "orderable": false,
        "render": function(data, type, row) {
          return "Rp. " + data.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
      },
        {
          "targets": 7,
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
          "targets": 8,
          "orderable": false,
          "render": function(data, type, row) {
            var d = new Date(data);
            return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear() + " " +
              (d.getHours() + 1 < 10 ? '0' : '') + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes();
          }
        }, {
        "targets": 10,
        "orderable": false,
        "render": function(data, type, row) {
          var btn = '';
          if (row.status == 0) {
            btn = '<a class="btn btn-success ml-1" style="font-size:13px; display:flex; flex-direction:row" href="../../hapus/master/paket/tarif/' + data + '/1"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i>Aktifkan</a>'
          } else {
            btn = '<a class="btn btn-danger ml-1" style="font-size:13px; display:flex; flex-direction:row; padding-left:31px; padding-right:30px" href="../../hapus/master/paket/tarif/' + data + '/0"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i>Hapus</a>'
          }
          return '<div style="display:flex; flex-direction:row; justify-content:center">' +
            '<a href="./tarif/edit/'+data+'" class="btn btn-primary" style="display:flex; flex-direction:row; font-size:13px"><i class="fa fa-edit" style="font-size:15px; margin-right:5px"></i>Ubah</a>' +
            btn +
            '</div>';
        }
      }],
    });
  });
</script>
@endsection