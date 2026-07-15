@extends('layouts.contentLayoutMaster')
{{-- title --}}
@if(Session::has('perusahaan'))
@section('title', Session::get('perusahaan')->nama)
@endif

@section('content')
<!-- Basic Inputs start -->
<section id="basic-input">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Akses Menu</h4>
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
                    <div class="modal fade" id="modaledit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Form Akses Menu</h5>
                                    <button onclick="$('#modaledit').modal('hide')" type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <form action="{{ route('save.aksesmenu') }}" id="myform" method="post" onsubmit="setHasil()">
                                    @csrf
                                    <input type="hidden" name="menu" id="menu">
                                    <input type="hidden" id="edit_id" name="edit_id">
                                    <div class="modal-body" style="overflow-y: auto; height:400px;">
                                        <div class="form-group">
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="allin" />
                                                <label class="form-check-label" for="allin">Semua</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Master Pemeriksaan</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mlab" />
                                                <label class="form-check-label" for="edit_mlab">Laboratorium</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mradio" />
                                                <label class="form-check-label" for="edit_mradio">Radiologi</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_melektro" />
                                                <label class="form-check-label" for="edit_melektro">Elektromedis</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mfisik" />
                                                <label class="form-check-label" for="edit_mfisik">Fisik</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mtarifpaket" />
                                                <label class="form-check-label" for="edit_mtarifpaket">Tarif Paket</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Master Pendaftaran</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mjenisperujuk" />
                                                <label class="form-check-label" for="edit_mjenisperujuk">Jenis Perujuk</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mperujuk" />
                                                <label class="form-check-label" for="edit_mperujuk">Perujuk</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mbank" />
                                                <label class="form-check-label" for="edit_mbank">Bank</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Master Umum</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_munit" />
                                                <label class="form-check-label" for="edit_munit">Unit</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mperusahaan" />
                                                <label class="form-check-label" for="edit_mperusahaan">Perusahaan</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mpegawai" />
                                                <label class="form-check-label" for="edit_mpegawai">Pegawai</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mpengguna" />
                                                <label class="form-check-label" for="edit_mpengguna">Pengguna</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mjenisbarang" />
                                                <label class="form-check-label" for="edit_mjenisbarang">Jenis Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mbarang" />
                                                <label class="form-check-label" for="edit_mbarang">Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mvendor" />
                                                <label class="form-check-label" for="edit_mvendor">Vendor</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Administrator</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_admin_pendaftaran" />
                                                <label class="form-check-label" for="edit_admin_pendaftaran">Pendaftaran</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Pendaftaran</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_pasien" />
                                                <label class="form-check-label" for="edit_pasien">Pasien</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_pendaftaran" />
                                                <label class="form-check-label" for="edit_pendaftaran">Pendaftaran</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mcs" />
                                                <label class="form-check-label" for="edit_mcs">MCS Onsite</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_cetak_hasil" />
                                                <label class="form-check-label" for="edit_cetak_hasil">Cetak Hasil</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Data Hasil Penunjang</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_hplab" />
                                                <label class="form-check-label" for="edit_hplab">Laboratorium</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_hpradio" />
                                                <label class="form-check-label" for="edit_hpradio">Radiologi</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_hpelektro" />
                                                <label class="form-check-label" for="edit_hpelektro">Elektromedis</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_hpfisik" />
                                                <label class="form-check-label" for="edit_hpfisik">Fisik</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Manajemen Inventaris</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_psp" />
                                                <label class="form-check-label" for="edit_psp">Pembuatan Surat Pesanan</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_tb" />
                                                <label class="form-check-label" for="edit_tb">Penerimaan Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_mb" />
                                                <label class="form-check-label" for="edit_bb">Mutasi Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_pb" />
                                                <label class="form-check-label" for="edit_pb">Penggunaa Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_rb" />
                                                <label class="form-check-label" for="edit_rb">Retur Barang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_ks" />
                                                <label class="form-check-label" for="edit_ks">Kartu Stok</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_so" />
                                                <label class="form-check-label" for="edit_so">Stok Opname</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Keuangan</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_kk" />
                                                <label class="form-check-label" for="edit_kk">Kas Keluar</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_ph" />
                                                <label class="form-check-label" for="edit_ph">Pembayaran Hutang</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Laporan</label>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_kunjungan" />
                                                <label class="form-check-label" for="edit_kunjungan">Kunjungan</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_pendapatan" />
                                                <label class="form-check-label" for="edit_pendapatan">Pendapatan</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_bukukas" />
                                                <label class="form-check-label" for="edit_bukukas">Buku Kas</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_hutang" />
                                                <label class="form-check-label" for="edit_hutang">Hutang</label>
                                            </div>
                                            <div class="form-check form-switch ms-5">
                                                <input class="form-check-input" type="checkbox" id="edit_stok" />
                                                <label class="form-check-label" for="edit_stok">Stok</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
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
        $('.onoff').bootstrapToggle();

        $('.modal').on('hidden.bs.modal', function() {
            $('#myform').find('input[type="checkbox"]').attr('checked', false);
        });

        $('#allin').on('change', function(){
            if ($('#allin').is(':checked')) {
                $('#myform').find('input[type="checkbox"]').attr('checked', true);
            }else{
                $('#myform').find('input[type="checkbox"]').attr('checked', false);
            }
        })
    });
</script>
<script>
    function setHasil() {
        var menu = [];
        if ($("#edit_admin_pendaftaran").is(':checked')) {
            menu.push('admin_pendaftaran')
        }
        if ($("#edit_mlab").is(':checked')) {
            menu.push('mlab')
        }
        if ($("#edit_mradio").is(':checked')) {
            menu.push('mradio')
        }
        if ($("#edit_melektro").is(':checked')) {
            menu.push('melektro')
        }
        if ($("#edit_mfisik").is(':checked')) {
            menu.push('mfisik')
        }
        if ($("#edit_mtarifpaket").is(':checked')) {
            menu.push('mtarifpaket')
        }
        if ($("#edit_mjenisperujuk").is(':checked')) {
            menu.push('mjenisperujuk')
        }
        if ($("#edit_mperujuk").is(':checked')) {
            menu.push('mperujuk')
        }
        if ($("#edit_mbank").is(':checked')) {
            menu.push('mbank')
        }
        if ($("#edit_munit").is(':checked')) {
            menu.push('munit')
        }
        if ($("#edit_mperusahaan").is(':checked')) {
            menu.push('mperusahaan')
        }
        if ($("#edit_mpegawai").is(':checked')) {
            menu.push('mpegawai')
        }
        if ($("#edit_mpengguna").is(':checked')) {
            menu.push('mpengguna')
        }
        if ($("#edit_mjenisbarang").is(':checked')) {
            menu.push('mjenisbarang')
        }
        if ($("#edit_mbarang").is(':checked')) {
            menu.push('mbarang')
        }
        if ($("#edit_mvendor").is(':checked')) {
            menu.push('mvendor')
        }
        if ($("#edit_pasien").is(':checked')) {
            menu.push('pasien')
        }
        if ($("#edit_pendaftaran").is(':checked')) {
            menu.push('pendaftaran')
        }
        if ($("#edit_mcs").is(':checked')) {
            menu.push('mcs')
        }
        if ($("#edit_cetak_hasil").is(':checked')) {
            menu.push('cetakhasil')
        }
        if ($("#edit_hplab").is(':checked')) {
            menu.push('hplab')
        }
        if ($("#edit_hpradio").is(':checked')) {
            menu.push('hpradio')
        }
        if ($("#edit_hpelektro").is(':checked')) {
            menu.push('hpelektro')
        }
        if ($("#edit_hpfisik").is(':checked')) {
            menu.push('hpfisik')
        }
        if ($("#edit_psp").is(':checked')) {
            menu.push('psp')
        }
        if ($("#edit_tb").is(':checked')) {
            menu.push('tb')
        }
        if ($("#edit_mb").is(':checked')) {
            menu.push('mb')
        }
        if ($("#edit_pb").is(':checked')) {
            menu.push('pb')
        }
        if ($("#edit_rb").is(':checked')) {
            menu.push('rb')
        }
        if ($("#edit_ks").is(':checked')) {
            menu.push('ks')
        }
        if ($("#edit_so").is(':checked')) {
            menu.push('so')
        }
        if ($("#edit_kk").is(':checked')) {
            menu.push('kk')
        }
        if ($("#edit_ph").is(':checked')) {
            menu.push('ph')
        }
        if ($("#edit_kunjungan").is(':checked')) {
            menu.push('kunjungan')
        }
        if ($("#edit_pendapatan").is(':checked')) {
            menu.push('pendapatan')
        }
        if ($("#edit_bukukas").is(':checked')) {
            menu.push('bukukas')
        }
        if ($("#edit_hutang").is(':checked')) {
            menu.push('hutang')
        }
        if ($("#edit_stok").is(':checked')) {
            menu.push('stok')
        }
        console.log(menu);
        $('#menu').val(JSON.stringify(menu));
    }

    function formMenu(param) {
        var id = {
            'id': param
        };
        $.ajax({
            url: "{{ route('ajax.request.menu') }}",
            type: "GET",
            data: id,
            success: function(json) {
                if (json == null) {
                    return;
                }
                var hasil = JSON.parse(json.menu);
                console.log(JSON.parse(json.menu));
                if (hasil != null) {
                    if (hasil.includes('admin_pendaftaran')) {
                        $("#edit_admin_pendaftaran").attr('checked', true);
                    }
                    if (hasil.includes('mlab')) {
                        $("#edit_mlab").attr('checked', true);
                    }
                    if (hasil.includes('mradio')) {
                        $("#edit_mradio").attr('checked', true);
                    }
                    if (hasil.includes('melektro')) {
                        $("#edit_melektro").attr('checked', true);
                    }
                    if (hasil.includes('mfisik')) {
                        $("#edit_mfisik").attr('checked', true);
                    }
                    if (hasil.includes('mtarifpaket')) {
                        $("#edit_mtarifpaket").attr('checked', true);
                    }
                    if (hasil.includes('mjenisperujuk')) {
                        $("#edit_mjenisperujuk").attr('checked', true);
                    }
                    if (hasil.includes('mperujuk')) {
                        $("#edit_mperujuk").attr('checked', true);
                    }
                    if (hasil.includes('mbank')) {
                        $("#edit_mbank").attr('checked', true);
                    }
                    if (hasil.includes('munit')) {
                        $("#edit_munit").attr('checked', true);
                    }
                    if (hasil.includes('mperusahaan')) {
                        $("#edit_mperusahaan").attr('checked', true);
                    }
                    if (hasil.includes('mpegawai')) {
                        $("#edit_mpegawai").attr('checked', true);
                    }
                    if (hasil.includes('mpengguna')) {
                        $("#edit_mpengguna").attr('checked', true);
                    }
                    if (hasil.includes('mjenisbarang')) {
                        $("#edit_mjenisbarang").attr('checked', true);
                    }
                    if (hasil.includes('mbarang')) {
                        $("#edit_mbarang").attr('checked', true);
                    }
                    if (hasil.includes('mvendor')) {
                        $("#edit_mvendor").attr('checked', true);
                    }
                    if (hasil.includes('pasien')) {
                        $("#edit_pasien").attr('checked', true);
                    }
                    if (hasil.includes('pendaftaran')) {
                        $("#edit_pendaftaran").attr('checked', true);
                    }
                    if (hasil.includes('mcs')) {
                        $("#edit_mcs").attr('checked', true);
                    }
                    if (hasil.includes('cetakhasil')) {
                        $("#edit_cetak_hasil").attr('checked', true);
                    }
                    if (hasil.includes('hplab')) {
                        $("#edit_hplab").attr('checked', true);
                    }
                    if (hasil.includes('hpradio')) {
                        $("#edit_hpradio").attr('checked', true);
                    }
                    if (hasil.includes('hpelektro')) {
                        $("#edit_hpelektro").attr('checked', true);
                    }
                    if (hasil.includes('hpfisik')) {
                        $("#edit_hpfisik").attr('checked', true);
                    }
                    if (hasil.includes('psp')) {
                        $("#edit_psp").attr('checked', true);
                    }
                    if (hasil.includes('tb')) {
                        $("#edit_tb").attr('checked', true);
                    }
                    if (hasil.includes('mb')) {
                        $("#edit_mb").attr('checked', true);
                    }
                    if (hasil.includes('pb')) {
                        $("#edit_pb").attr('checked', true);
                    }
                    if (hasil.includes('rb')) {
                        $("#edit_rb").attr('checked', true);
                    }
                    if (hasil.includes('ks')) {
                        $("#edit_ks").attr('checked', true);
                    }
                    if (hasil.includes('so')) {
                        $("#edit_so").attr('checked', true);
                    }
                    if (hasil.includes('kk')) {
                        $("#edit_kk").attr('checked', true);
                    }
                    if (hasil.includes('ph')) {
                        $("#edit_ph").attr('checked', true);
                    }
                    if (hasil.includes('kunjungan')) {
                        $("#edit_kunjungan").attr('checked', true);
                    }
                    if (hasil.includes('pendapatan')) {
                        $("#edit_pendapatan").attr('checked', true);
                    }
                    if (hasil.includes('bukukas')) {
                        $("#edit_bukukas").attr('checked', true);
                    }
                    if (hasil.includes('hutang')) {
                        $("#edit_hutang").attr('checked', true);
                    }
                    if (hasil.includes('stok')) {
                        $("#edit_stok").attr('checked', true);
                    }
                }
                $("#edit_id").val(json.id);
                $("#modaledit").modal("show");
            }
        });
    }

    $(document).ready(function() {
        $('#tabelpegawai').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("data.master.pengguna") }}',
            columns: [{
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
                },
                {
                    data: 'id',
                    name: 'id',
                }

            ],
            columnDefs: [{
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
                },
                {
                    "targets": 5,
                    "orderable": false,
                    "render": function(data, type, row) {
                        return '<button class="btn btn-success mb-1" style="width:100%" onclick="formMenu(' + data + ')">Akses Menu</button>'+
                        '<a style="width:100%" class="btn btn-danger" href="../reset/pass/'+data+'">Reset Password</a>';
                    }
                }
            ],
        });
    });
</script>
@endsection