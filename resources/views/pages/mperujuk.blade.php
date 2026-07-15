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
                    <h4 class="card-title">Tabel Master Perujuk</h4>
                    <button class="btn btn-success" data-toggle="modal" data-target="#modaladd">Tambah Data</button>
                    <div class="modal fade" id="modaladd" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Form Master Perujuk</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{ route('savemperujuk') }}">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nama Perujuk</label>
                                            <input type="text" class="form-control" name="nama"  placeholder="Masukkan nama perujuk" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Jenis Perujuk</label>
                                            <br>
                                            <select name="jenis" class="form-control js-example-basic-single" style="width: 100%;" required>
                                                <option value="">--Select Here--</option>
                                                @foreach($jenis as $j)
                                                <option value="{{$j->id}}">{{$j->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nama Penanggung Jawab</label>
                                            <input type="text" class="form-control" name="pic"  placeholder="Masukkan nama penanggung jawab" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nomor Telepon</label>
                                            <input type="number" class="form-control" name="phone"  placeholder="Masukkan nomor telepon" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Email</label>
                                            <input type="email" class="form-control" name="email"  placeholder="Masukkan email" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
                                            <input type="text" class="form-control" name="alamat"  placeholder="Masukkan keterangan" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Marketing</label>
                                            <input type="text" class="form-control" name="marketing"  placeholder="Masukkan marketing" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Perujuk Umum</label>
                                            <input type="number" class="form-control" name="umum"  placeholder="Masukkan persen perujuk umum" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Perujuk Khusus</label>
                                            <input type="number" class="form-control" name="khusus"  placeholder="Masukkan persen perujuk khusus" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Marketing</label>
                                            <input type="number" class="form-control" name="persenmarket" placeholder="Masukkan persen marketing" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Keterangan</label>
                                            <input type="text" class="form-control" name="keterangan" placeholder="Masukkan nama perujuk" required>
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
                                    <h5 class="modal-title" id="exampleModalLabel">Form Ubah Perujuk</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('modaledit').modal('hide')">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form method="post" action="{{ route("ubahmperujuk") }}">
                                    @csrf
                                    <div class="modal-body" style="text-align: left;">
                                        <input type="hidden" name="edit_id" value="" id="edit_id" required>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nama Perujuk</label>
                                            <input type="text" value="" class="form-control" name="edit_nama" id="edit_nama" placeholder="Masukkan nama perujuk" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Jenis Perujuk</label>
                                            <br>
                                            <select name="edit_jenis" id="edit_jenis" class="form-control js-example-basic-single" style="width: 100%;" required>
                                                <option value="" disabled selected>--Select Here--</option>
                                                @foreach($jenis as $j)
                                                <option value="{{$j->id}}">{{$j->nama}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nama Penanggung Jawab</label>
                                            <input type="text" value="" class="form-control" name="edit_pic" id="edit_pic" placeholder="Masukkan nama penanggung jawab" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Nomor Telepon</label>
                                            <input type="number" value="" class="form-control" name="edit_phone" id="edit_phone" placeholder="Masukkan nomor telepon" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Email</label>
                                            <input type="email" value="" class="form-control" name="edit_email" id="edit_email" placeholder="Masukkan email" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Alamat</label>
                                            <input type="text" value="" class="form-control" name="edit_alamat" id="edit_alamat" placeholder="Masukkan keterangan" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Marketing</label>
                                            <input type="text" value="" class="form-control" name="edit_marketing" id="edit_marketing" placeholder="Masukkan marketing" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Perujuk Umum</label>
                                            <input type="number" value="" class="form-control" name="edit_umum" id="edit_umum" placeholder="Masukkan persen perujuk umum" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Perujuk Khusus</label>
                                            <input type="number" value="" class="form-control" name="edit_khusus" id="edit_khusus" placeholder="Masukkan persen perujuk khusus" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Persen Marketing</label>
                                            <input type="number" value="" class="form-control" name="edit_persenmarket" id="edit_persenmarket" placeholder="Masukkan persen marketing" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="text-bold-600" for="exampleInputEmail1">Keterangan</label>
                                            <input type="text" value="" class="form-control" name="edit_keterangan" id="edit_keterangan" placeholder="Masukkan nama perujuk" required>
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
                            <table class="table table-striped" style="text-align: center; font-size: 13px; width:3000px;" id="tabelperujuk">
                                <thead>
                                    <tr>
                                        <th style="width: 200px;">Jenis</th>
                                        <th style="width:100px">Nama Perujuk</th>
                                        <th>Penanggung Jawab</th>
                                        <th>Telepon</th>
                                        <th>Email</th>
                                        <th>Alamat</th>
                                        <th>Keterangan</th>
                                        <th>Marketing</th>
                                        <th style="width:50px;">Persen Umum</th>
                                        <th style="width:50px;">Persen Khusus</th>
                                        <th style="width:50px;">Persen Marketing</th>
                                        <th>Status</th>
                                        <th style="width:50px;">User Update</th>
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
    function editPerujuk(id) {
        var perujuk = {
            'id': id
        };
        $.ajax({
            url: "{{ route('ajax.request.perujuk') }}",
            type: "GET",
            data: perujuk,
            success: function(json) {
                if (json == null) {
                    return;
                }
                console.log(json);
                $("#edit_id").val(id);
                $("#edit_nama").val(json.nama);
                $("#edit_pic").val(json.pic);
                $("#edit_phone").val(json.telp);
                $("#edit_email").val(json.email);
                $("#edit_alamat").val(json.alamat);
                $("#edit_marketing").val(json.marketing);
                $("#edit_umum").val(json.persen_umum);
                $("#edit_khusus").val(json.persen_khusus);
                $("#edit_persenmarket").val(json.persen_marketing);
                $("#edit_keterangan").val(json.keterangan);
                $("#modaledit").modal("show");
            }
        });
    }

    $(document).ready(function() {
        $('#tabelperujuk').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("data.master.perujuk") }}',
            columns: [{
                    data: 'jenis',
                    name: 'jenis',
                }, {
                    data: 'nama',
                    name: 'nama'
                },
                {
                    data: 'pic',
                    name: 'pic'
                },
                {
                    data: 'telp',
                    name: 'telp'
                },
                {
                    data: 'email',
                    name: 'email',
                },
                {
                    data: 'alamat',
                    name: 'alamat',
                },
                {
                    data: 'keterangan',
                    name: 'keterangan',
                },
                {
                    data: 'marketing',
                    name: 'marketing',
                },
                {
                    data: 'persen_umum',
                    name: 'persen_umum',
                },
                {
                    data: 'persen_khusus',
                    name: 'persen_khusus',
                },
                {
                    data: 'persen_marketing',
                    name: 'persen_marketing',
                },
                {
                    data: 'status',
                    name: 'status',
                },
                {
                    data: 'user_update',
                    name: 'user_update',
                },
                {
                    data: 'tanggal_update',
                    name: 'tanggal_update',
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
                    "targets": 11,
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
                    "targets": 13,
                    "orderable": false,
                    "render": function(data, type, row) {
                        var d = new Date(data);
                        return (d.getDate() + 1 < 10 ? '0' : '') + d.getDate() + "-" + (d.getMonth() + 1 < 10 ? '0' : '') + (d.getMonth() + 1) + "-" + d.getFullYear() + " " +
                            (d.getHours() + 1 < 10 ? '0' : '') + d.getHours() + ":" + (d.getMinutes() < 10 ? '0' : '') + d.getMinutes();
                    }
                }, {
                    "targets": 14,
                    "orderable": false,
                    "render": function(data, type, row) {
                        if (row.status == 0) {
                            btn = '<a class="btn btn-success" style="font-size:13px;display:flex; flex-direction:row;" href="../hapus/pendaftaran/perujuk/' + data + '/1"><i class="fa fa-check" style="font-size:15px; margin-right:5px"></i>Aktifkan</a>'
                        } else {
                            btn = '<a class="btn btn-danger" style="font-size:13px;display:flex; flex-direction:row;" href="../hapus/pendaftaran/perujuk/' + data + '/0"><i class="fa fa-trash" style="font-size:15px; margin-right:5px"></i>Hapus</a>'
                        }
                        return '<div style="display:flex; flex-direction:row; justify-content:center">' +
                            '<button onclick="editPerujuk(' + data + ')" style="font-size:13px;display:flex; flex-direction:row; align-items:center;" class="btn btn-primary mr-1" style="display: flex; flex-direction: row;"><i class="fa fa-edit" style="font-size:15px;padding-right: 5px;"></i>Ubah</button>' +
                            btn + '</div>';
                    }
                }
            ],
        });
    });
</script>
@endsection