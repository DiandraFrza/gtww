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
                    <h4 class="card-title">Detail Pendaftaran</h4>
                </div>
                <div class="card-body row" id="main">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="">Tanggal</label>
                            <!-- <input type="text" id="tanggal" name="tanggal" required class="form-control tanggal"> -->
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" id="tanggal" class="form-control tanggal" name="tanggal" readonly>
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                        </div>
                        <div class="form-group">
                            <label for="">No. Telepon</label>
                            <input type="text" id="telp" name="telp" class="form-control" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="">Usia</label>
                            <input type="number" id="usia" name="usia" class="form-control" required readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="">No. RM</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="nrm" name="norm" placeholder="No. RM" readonly>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="">Jenis Kelamin</label>
                            <input name="jk" id="jk" class="form-control" required readonly />
                        </div>
                        <div class="form-group">
                            <label for="">Alamat</label>
                            <input type="text" id="alamat" required name="alamat" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label for="">Nama Pasien</label>
                            <input type="text" id="nama" name="nama" class="form-control" required readonly>
                        </div>
                        <div class="form-group">
                            <!-- <label for="">Operator</label> -->
                            <label for="">Tanggal Lahir</label>
                            <!-- <input type="date " id="tgllahir" required name="tanggal_lahir" class="form-control" readonly> -->
                            <fieldset class="form-group position-relative has-icon-left">
                                <input type="text" readonly class="form-control" id="tanggallahir" name="tanggal_lahir" readonly placeholder="Select Date" required>
                                <div class="form-control-position">
                                    <i class='bx bx-calendar'></i>
                                </div>
                            </fieldset>
                            <input type="hidden" name="operator" required value="{{Auth::user()->nama}}" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label for="">Perujuk</label>
                            <input type="text" id="perujuk" readonly class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <hr>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="">Sub Total</label>
                            <input type="text" name="subtotal" id="subtotal" class="form-control" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="">Bayar</label>
                            <input type="text" name="bayar" id="bayar" readonly class="form-control" required>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="">Diskon</label>
                            <input type="number" name="diskon" id="diskon" class="form-control" required readonly>
                        </div>
                        <div class="form-group">
                            <label for="">Sisa</label>
                            <input type="text" name="sisa" id="sisa" class="form-control" required readonly>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="">Total</label>
                            <input type="text" name="total" id="total" class="form-control" required readonly>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="form-group">
                            <label for="">status</label>
                            <input type="text" class="form-control" name="status" id="status" required readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <hr>
                        </div>
                        <div class="col-lg-12">
                            <nav>
                                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                    <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#nav-home" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Data Pemeriksaan</button>
                                    <button class="nav-link" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false">Data Pembayaran</button>
                                </div>
                            </nav>
                            <div class="tab-content" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                                    <!-- <p>Form Pemeriksaan</p> -->
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped" style="text-align: center;">
                                                    <thead id="headshow">
                                                        <th>No</th>
                                                        <th>Jenis Layanan</th>
                                                        <th>Nama Layanan</th>
                                                        <th>Tarif</th>
                                                        <th>Diskon (%)</th>
                                                        <th>Diskon (Rp)</th>
                                                        <th>Sub Total</th>
                                                    </thead>
                                                    <tbody id="show"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped">
                                                    <thead>
                                                    <tr class="text-center">
                                                        <!-- <th>No. Kwitansi</th> -->
                                                        <th>Tanggal Bayar</th>
                                                        <th>Jenis Bayar</th>
                                                        <th>Bank</th>
                                                        <th>No. Referensi</th>
                                                        <th>Nilai</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="showbayar"></tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 pt-2" style="text-align: right;" onclick="setpp()">
                            <a type="butoon" href="javascript:history.back()" class="btn btn-primary btn-lg" style="width: 200px;">Kembali</a>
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
    var spin = '<div class="spinner-border" style="text-align:center" role="status"> ' +
        '<span class = "sr-only" > Loading... < /span> ' +
        '</div>';

    function dmyTanggal(param) {
        var tgl = param.split('-');
        return tgl[2]+'-'+tgl[1]+'-'+tgl[0];
    }

    function rupiah(param){
        return param.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
    }

    $(document).ready(function() {
        $('.form').html(spin);
        $('#showbayar').html(spin);
        $('#show').html(spin);

        $.ajax({
            url: "../../data/detail/pendaftaran/" + <?php echo $id ?>,
            success: function(result) {
                var periksa = '', bayar='';
                var hasil = JSON.parse(result);
                console.log(hasil);
                $('#tanggal').val(dmyTanggal(hasil.tanggal));
                $('#nrm').val(hasil.norm);
                $('#nama').val(hasil.pasien);
                $('#telp').val(hasil.telp);
                if (hasil.jk == 'L') {
                    $('#jk').val('Laki-Laki');
                }else if (hasil.jk == 'P') {
                    $('#jk').val('Perempuan');
                }
                $('#tanggallahir').val(dmyTanggal(hasil.tanggal_lahir));
                $('#usia').val(hasil.usia);
                $('#alamat').val(hasil.alamat);
                $('#perujuk').val(hasil.perujuk[0].nama);
                $('#subtotal').val(rupiah(hasil.subtotal));
                $('#bayar').val(rupiah(hasil.bayar));
                $('#diskon').val(hasil.diskon);
                $('#total').val(rupiah(hasil.total));
                $('#status').val(hasil.status);
                $('#sisa').val(hasil.sisa);

                for (let i = 0; i < hasil.pemeriksaan.length; i++) {
                    periksa += '<tr>'+
                    '<td>'+(i+1)+'</td>'+
                    '<td>'+hasil.pemeriksaan[i].jenis+'</td>'+
                    '<td>'+hasil.pemeriksaan[i].layanan+'</td>'+
                    '<td>Rp. '+rupiah(hasil.pemeriksaan[i].tarif)+'</td>'+
                    '<td>'+((hasil.pemeriksaan[i].tarif-hasil.pemeriksaan[i].sub)/hasil.pemeriksaan[i].tarif)*100+'</td>'+
                    '<td>Rp. '+rupiah((hasil.pemeriksaan[i].tarif-hasil.pemeriksaan[i].sub))+'</td>'+
                    '<td>Rp. '+rupiah(hasil.pemeriksaan[i].sub)+'</td>'+
                    '</tr>';
                }

                for (let j = 0; j < hasil.pembayaran.length; j++) {
                    bayar += '<tr style="text-align:center">'+
                    '<td>'+dmyTanggal(hasil.pembayaran[j].tanggal_bayar)+'</td>'+
                    '<td>'+hasil.pembayaran[j].jenis_bayar+'</td>'+
                    '<td>'+hasil.pembayaran[j].bank+'</td>'+
                    '<td>'+hasil.pembayaran[j].referensi+'</td>'+
                    '<td>Rp. '+rupiah(hasil.pembayaran[j].nilai)+'</td>'+
                    '</tr>';
                }

                $('#show').html(periksa);
                $('#showbayar').html(bayar);
            }
        });
    });
</script>
@endsection