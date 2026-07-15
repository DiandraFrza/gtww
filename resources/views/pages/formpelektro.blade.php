@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title', 'SIMLAB')
<style>
    #tabel_audiogram tr td {
        border: 1px solid;
    }

    #tabel_audiogram tr th {
        border: 1px solid;
    }
</style>
@section('content')
    <!-- Basic Inputs start -->
    <section id="basic-input">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Hasil Penunjang Elektromedis</h4>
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
                        <form class="row" method="post" action="{{ route('post.hp.elektro') }}" onsubmit="setHasil()">
                            @csrf
                            <input type="hidden" id="result" name="hasil">
                            <input type="hidden" id="keterangan" name="ket">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Tanggal</label>
                                    <fieldset class="form-group position-relative has-icon-left">
                                        <input class="form-control" name="tanggal" readonly type="text"
                                            value="{{ date('d-m-Y', strtotime($pendaftaran->tanggal)) }}" />
                                        <div class="form-control-position">
                                            <i class='bx bx-calendar'></i>
                                        </div>
                                    </fieldset>
                                </div>
                                <div class="form-group">
                                    <label for="">No. Telepon</label>
                                    <input class="form-control" type="text" value="{{ $pendaftaran->telp }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Usia</label>
                                    <input class="form-control" type="text" value="{{ $pendaftaran->usia }}" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">No. RM</label>
                                    <input class="form-control" type="text" value="{{ $pendaftaran->norm }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Jenis Kelamin</label>
                                    <input class="form-control" type="text"
                                        value="@if ($pendaftaran->jk == 'L') {{ 'Laki-Laki' }}@else{{ 'Perempuan' }} @endif"
                                        readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Alamat</label>
                                    <input class="form-control" type="text" value="{{ $pendaftaran->alamat }}" readonly>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="">Pasien</label>
                                    <input class="form-control" type="text" value="{{ $pendaftaran->pasien }}" readonly>
                                </div>
                                <div class="form-group">
                                    <label for="">Tanggal Lahir</label>
                                    <fieldset class="form-group position-relative has-icon-left">
                                        <input class="form-control" readonly type="text"
                                            value="{{ date('d-m-Y', strtotime($pendaftaran->tanggal_lahir)) }}" />
                                        <div class="form-control-position">
                                            <i class='bx bx-calendar'></i>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="">Catatan</label>
                                    <textarea type="text" rows="5" class="form-control" name="catatan" readonly>{{ $pendaftaran->catatan }}</textarea>
                                </div>
                            </div>
                            <div class="col-lg-12" id="show">
                            </div>
                            <div class="col-lg-12">
                                <!-- <button class="btn btn-primary pull-right">Cetak</button> -->
                                <input type="submit" value="Simpan" class="btn btn-primary mr-1 pull-right" />
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Tooltip validations end -->
@endsection

{{-- page scripts --}}
@section('page-scripts')
    <script src="{{ asset('js/scripts/forms/form-tooltip-valid.js') }}"></script>
    <script src="{{ asset('js/cleave.min.js') }}"></script>
    <script>
        var tabelins = '';
        var globalhasil = [];
        var keterangan = [];
        var result = [];
        $(document).ready(function() {
            $.ajax({
                url: "../../../data/penunjang/elektro/" + <?php echo $id; ?>,
                success: function(result) {
                    var hasil = JSON.parse(result);
                    var has = hasil.hasil;
                    console.log(hasil);
                    globalhasil = hasil.pemeriksaan;
                    for (let i = 0; i < hasil.pemeriksaan.length; i++) {
                        if (hasil.pemeriksaan[i].layanan.toLowerCase() == 'audiometri') {

                            var ac_kanan_250 = '';
                            var ac_kanan_500 = '';
                            var ac_kanan_1000 = '';
                            var ac_kanan_2000 = '';
                            var ac_kanan_4000 = '';
                            var ac_kanan_6000 = '';
                            var ac_kanan_8000 = '';

                            var bc_kanan_250 = '';
                            var bc_kanan_500 = '';
                            var bc_kanan_1000 = '';
                            var bc_kanan_2000 = '';
                            var bc_kanan_4000 = '';
                            var bc_kanan_6000 = '';
                            var bc_kanan_8000 = '';

                            var ac_kiri_250 = '';
                            var ac_kiri_500 = '';
                            var ac_kiri_1000 = '';
                            var ac_kiri_2000 = '';
                            var ac_kiri_4000 = '';
                            var ac_kiri_6000 = '';
                            var ac_kiri_8000 = '';

                            var bc_kiri_250 = '';
                            var bc_kiri_500 = '';
                            var bc_kiri_1000 = '';
                            var bc_kiri_2000 = '';
                            var bc_kiri_4000 = '';
                            var bc_kiri_6000 = '';
                            var bc_kiri_8000 = '';

                            var avg_ac_kanan = '';
                            var avg_bc_kanan = '';
                            var avg_ac_kiri = '';
                            var avg_bc_kiri = '';

                            var masuk = '';
                            var ket = '<tr>' +
                                '<td >Keterangan </td>' +
                                '<td ><input type="text" class="form-control" id="keterangan' + hasil
                                .pemeriksaan[i].idmaster + '" value="' + hasil.pemeriksaan[i]
                                .keterangan + '"/></td>' +
                                '</tr>';

                            for (let j = 0; j < hasil.pemeriksaan[i].hasilelektro.length; j++) {
                                var a = hasil.pemeriksaan[i].hasilelektro[j].default_teks;
                                if (has[0] != null) {
                                    for (let k = 0; k < has.length; k++) {
                                        if (hasil.pemeriksaan[i].hasilelektro[j].id == has[k]
                                            .id_hasil) {
                                            a = has[k].nilai_hasil;
                                            break;
                                        }
                                    }
                                }

                                if (!hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kanan') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kiri') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kanan') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kiri') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kanan average') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kiri average') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kanan average') &&
                                    !hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kiri average')) {
                                    masuk += '<tr>' +
                                        '<td width="25%" style="text-align:right">' + hasil.pemeriksaan[
                                            i]
                                        .hasilelektro[j].nama_hasil + ' : </td>' +
                                        '<td width="75%" style="text-align:center"><textarea rows="4" class="form-control" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '">' + a +
                                        '</textarea></td>' +
                                        '</tr>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 250') {
                                    ac_kanan_250 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 500') {
                                    ac_kanan_500 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 1000') {
                                    ac_kanan_1000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 2000') {
                                    ac_kanan_2000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 4000') {
                                    ac_kanan_4000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 6000') {
                                    ac_kanan_6000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kanan 8000') {
                                    ac_kanan_8000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 250') {
                                    bc_kanan_250 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 500') {
                                    bc_kanan_500 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 1000') {
                                    bc_kanan_1000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 2000') {
                                    bc_kanan_2000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 4000') {
                                    bc_kanan_4000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 6000') {
                                    bc_kanan_6000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kanan 8000') {
                                    bc_kanan_8000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 250') {
                                    ac_kiri_250 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 500') {
                                    ac_kiri_500 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 1000') {
                                    ac_kiri_1000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 2000') {
                                    ac_kiri_2000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 4000') {
                                    ac_kiri_4000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 6000') {
                                    ac_kiri_6000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'ac kiri 8000') {
                                    ac_kiri_8000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 250') {
                                    bc_kiri_250 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 500') {
                                    bc_kiri_500 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 1000') {
                                    bc_kiri_1000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 2000') {
                                    bc_kiri_2000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 4000') {
                                    bc_kiri_4000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 6000') {
                                    bc_kiri_6000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase() ==
                                    'bc kiri 8000') {
                                    bc_kiri_8000 +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kanan average')) {
                                    avg_ac_kanan +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kanan average')) {
                                    avg_bc_kanan +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('ac kiri average')) {
                                    avg_ac_kiri +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('bc kiri average')) {
                                    avg_bc_kiri +=
                                        '<center><input class="form-control" style="width:75px" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                            }

                            var audiogram =
                                '<table id="tabel_audiogram" style="width:100%; border-collapse:collapse; margin-top:25px; margin-bottom:25px">' +
                                '<thead>' +
                                '<tr style="text-align:center">' +
                                '<th>Hertz</th>' +
                                '<th>250</th>' +
                                '<th>500</th>' +
                                '<th>1000</th>' +
                                '<th>2000</th>' +
                                '<th>4000</th>' +
                                '<th>6000</th>' +
                                '<th>8000</th>' +
                                '<th>Average (Desibel)</th>' +
                                '</tr>' +
                                '</thead>' +
                                '<tbody>' +
                                '<tr style="text-align:center;">' +
                                '<td>AC Kanan</td>' +
                                '<td>' + ac_kanan_250 + '</td>' +
                                '<td>' + ac_kanan_500 + '</td>' +
                                '<td>' + ac_kanan_1000 + '</td>' +
                                '<td>' + ac_kanan_2000 + '</td>' +
                                '<td>' + ac_kanan_4000 + '</td>' +
                                '<td>' + ac_kanan_6000 + '</td>' +
                                '<td>' + ac_kanan_8000 + '</td>' +
                                '<td>' + avg_ac_kanan + '</td>' +
                                '</tr>' +
                                '<tr style="text-align:center;">' +
                                '<td>BC Kanan</td>' +
                                '<td>' + bc_kanan_250 + '</td>' +
                                '<td>' + bc_kanan_500 + '</td>' +
                                '<td>' + bc_kanan_1000 + '</td>' +
                                '<td>' + bc_kanan_2000 + '</td>' +
                                '<td>' + bc_kanan_4000 + '</td>' +
                                '<td>' + bc_kanan_6000 + '</td>' +
                                '<td>' + bc_kanan_8000 + '</td>' +
                                '<td>' + avg_bc_kanan + '</td>' +
                                '</tr>' +
                                '<tr style="text-align:center;">' +
                                '<td>AC Kiri</td>' +
                                '<td>' + ac_kiri_250 + '</td>' +
                                '<td>' + ac_kiri_500 + '</td>' +
                                '<td>' + ac_kiri_1000 + '</td>' +
                                '<td>' + ac_kiri_2000 + '</td>' +
                                '<td>' + ac_kiri_4000 + '</td>' +
                                '<td>' + ac_kiri_6000 + '</td>' +
                                '<td>' + ac_kiri_8000 + '</td>' +
                                '<td>' + avg_ac_kiri + '</td>' +
                                '</tr>' +
                                '<tr style="text-align:center;">' +
                                '<td>BC Kiri</td>' +
                                '<td>' + bc_kiri_250 + '</td>' +
                                '<td>' + bc_kiri_500 + '</td>' +
                                '<td>' + bc_kiri_1000 + '</td>' +
                                '<td>' + bc_kiri_2000 + '</td>' +
                                '<td>' + bc_kiri_4000 + '</td>' +
                                '<td>' + bc_kiri_6000 + '</td>' +
                                '<td>' + bc_kiri_8000 + '</td>' +
                                '<td>' + avg_bc_kiri + '</td>' +
                                '</tr>' +
                                '</tbody>' +
                                '</table>';

                            tabelins +=
                                '<table class="table table-striped" style="margin-top:25px; margin-bottom:25px">' +
                                '<thead>' +
                                '<tr>' +
                                '<th style="text-align:center" colspan="2">' + hasil.pemeriksaan[i]
                                .layanan + '</th>' +
                                '</tr>' +
                                '</thead>' +
                                '</table>';
                            tabelins += audiogram;
                            tabelins += '<table class="table table-striped">' +
                                '<tbody>' +
                                masuk +
                                ket +
                                '</tbody>' +
                                '</table>';
                        } else if (hasil.pemeriksaan[i].layanan.toLowerCase().includes('visus mata')) {
                            var spheris_dextra = '';
                            var silindris_dextra = '';
                            var axis_dextra = '';
                            var add_dextra = '';
                            var spheris_sinistra = '';
                            var silindris_sinistra = '';
                            var axis_sinistra = '';
                            var add_sinistra = '';
                            var kesimpulan_visus = '';

                            var masuk = '';
                            var ket = '<tr>' +
                                '<td >Keterangan </td>' +
                                '<td ><input type="text" class="form-control" id="keterangan' + hasil
                                .pemeriksaan[i].idmaster + '" value="' + hasil.pemeriksaan[i]
                                .keterangan + '"/></td>' +
                                '</tr>';

                            for (let j = 0; j < hasil.pemeriksaan[i].hasilelektro.length; j++) {
                                var a = hasil.pemeriksaan[i].hasilelektro[j].default_teks;
                                if (has[0] != null) {
                                    for (let k = 0; k < has.length; k++) {
                                        if (hasil.pemeriksaan[i].hasilelektro[j].id == has[k]
                                            .id_hasil) {
                                            a = has[k].nilai_hasil;
                                            break;
                                        }
                                    }
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('spheris dextra')) {
                                    spheris_dextra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('silindris dextra')) {
                                    silindris_dextra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('axis dextra')) {
                                    axis_dextra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('add dextra')) {
                                    add_dextra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('spheris sinistra')) {
                                    spheris_sinistra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('silindris sinistra')) {
                                    silindris_sinistra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('axis sinistra')) {
                                    axis_sinistra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('add sinistra')) {
                                    add_sinistra +=
                                        '<center><input class="form-control" style="width:50%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }

                                if (hasil.pemeriksaan[i].hasilelektro[j].nama_hasil.toLowerCase()
                                    .includes('kesimpulan')) {
                                    kesimpulan_visus +=
                                        '<center><input class="form-control" style="width:83.5%" id="nilai' +
                                        hasil.pemeriksaan[i].hasilelektro[j].id + '" value="' + a +
                                        '" /></center>';
                                }
                            }

                            var tabel_visus =
                                '<table id="tabel_visus" style="width:100%; border-collapse:collapse; margin-top:25px; margin-bottom:25px">' +
                                '<thead>' +
                                '<tr style="text-align:center">' +
                                '<th colspan="3" style="padding-bottom:15px;">DEXTRA (OD)</th>' +
                                '<th colspan="3" style="padding-bottom:15px;">SINISTRA (OS)</th>' +
                                '</tr>' +
                                '</thead>' +
                                '<tbody>' +
                                '<tr>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Spheris</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + spheris_dextra + '</td>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Spheris</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + spheris_sinistra + '</td>' +
                                '</tr>' +
                                '<tr>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Silindris</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + silindris_dextra + '</td>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Silindris</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + silindris_sinistra + '</td>' +
                                '</tr>' +
                                '<tr>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Axis</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + axis_dextra + '</td>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Axis</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + axis_sinistra + '</td>' +
                                '</tr>' +
                                '<tr>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Add</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + add_dextra + '</td>' +
                                '<td style="width:22%; vertical-align:top; padding-bottom:10px;">Add</td>' +
                                '<td style="width:3%; vertical-align:top; padding-bottom:10px;"> : </td>' +
                                '<td style="width:25%; vertical-align:top; padding-bottom:10px;">' + add_sinistra + '</td>' +
                                '</tr>' +
                                '<tr>' +
                                '<td style="width:22%; vertical-align:top;">Kesimpulan</td>' +
                                '<td style="width:3%; vertical-align:top;"> : </td>' +
                                '<td style="width:75%; vertical-align:top;" colspan="4">' + kesimpulan_visus + '</td>' +
                                '</tr>' +
                                // '<tr>' +
                                // '<td style="width:25%">Silindris</td>' +
                                // '<td style="width:25%">: ' + silindris_dextra + '</td>' +
                                // '<td style="width:25%">Silindris</td>' +
                                // '<td style="width:25%">: ' + silindris_sinistra + '</td>' +
                                // '</tr>' +
                                // '<tr>' +
                                // '<td style="width:25%">Axis</td>' +
                                // '<td style="width:25%">: ' + axis_dextra + '</td>' +
                                // '<td style="width:25%">Axis</td>' +
                                // '<td style="width:25%">: ' + axis_sinistra + '</td>' +
                                // '</tr>' +
                                // '<tr>' +
                                // '<td style="width:25%">Add</td>' +
                                // '<td style="width:25%">: ' + add_dextra + '</td>' +
                                // '<td style="width:25%">Add</td>' +
                                // '<td style="width:25%">: ' + add_sinistra + '</td>' +
                                // '</tr>' +
                                // '<tr>' +
                                // '<td style="width:25%">Kesimpulan</td>' +
                                // '<td colspan="3">: ' + kesimpulan_visus + '</td>' +
                                // '</tr>' +
                                '</tbody>' +
                                '</table>';

                            tabelins +=
                                '<table class="table table-striped" style="margin-top:25px; margin-bottom:25px">' +
                                '<thead>' +
                                '<tr>' +
                                '<th style="text-align:center" colspan="2">' + hasil.pemeriksaan[i]
                                .layanan + '</th>' +
                                '</tr>' +
                                '</thead>' +
                                '</table>';
                            tabelins += tabel_visus;
                            tabelins += '<table class="table table-striped">' +
                                '<tbody>' +
                                masuk +
                                ket +
                                '</tbody>' +
                                '</table>';

                        } else {
                            var masuk = '';
                            var ket = '<tr>' +
                                '<td >Keterangan </td>' +
                                '<td ><input type="text" class="form-control" id="keterangan' + hasil
                                .pemeriksaan[i].idmaster + '" value="' + hasil.pemeriksaan[i]
                                .keterangan + '"/></td>' +
                                '</tr>';
                            for (let j = 0; j < hasil.pemeriksaan[i].hasilelektro.length; j++) {
                                var a = hasil.pemeriksaan[i].hasilelektro[j].default_teks;
                                if (has[0] != null) {
                                    for (let k = 0; k < has.length; k++) {
                                        if (hasil.pemeriksaan[i].hasilelektro[j].id == has[k]
                                            .id_hasil) {
                                            a = has[k].nilai_hasil;
                                            break;
                                        }
                                    }
                                }
                                masuk += '<tr>' +
                                    '<td width="25%" style="text-align:right">' + hasil.pemeriksaan[i]
                                    .hasilelektro[j].nama_hasil + ' : </td>' +
                                    '<td width="75%" style="text-align:center"><textarea rows="4" class="form-control" id="nilai' +
                                    hasil.pemeriksaan[i].hasilelektro[j].id + '">' + a +
                                    '</textarea></td>' +
                                    '</tr>';
                            }
                            tabelins +=
                                '<table class="table table-striped" style="margin-top:25px; margin-bottom:25px">' +
                                '<thead>' +
                                '<tr>' +
                                '<th style="text-align:center" colspan="2">' + hasil.pemeriksaan[i]
                                .layanan + '</th>' +
                                '</tr>' +
                                '</thead>' +
                                '<tbody>' +
                                masuk +
                                ket +
                                '</tbody>' +
                                '</table>';
                        }
                    }
                    $('#show').html(tabelins);
                }
            });
        });

        function setHasil() {
            for (let i = 0; i < globalhasil.length; i++) {
                for (let j = 0; j < globalhasil[i].hasilelektro.length; j++) {
                    result.push({
                        'id_pemeriksaan': globalhasil[i].id,
                        'id_hasil': globalhasil[i].hasilelektro[j].id,
                        'nama_hasil': globalhasil[i].hasilelektro[j].nama_hasil,
                        'nilai_hasil': $('#nilai' + globalhasil[i].hasilelektro[j].id).val()
                    });
                }
                keterangan.push({
                    'id': globalhasil[i].idmaster,
                    'keterangan': $('#keterangan' + globalhasil[i].idmaster).val()
                });
            }
            $('#result').val(JSON.stringify(result));
            $('#keterangan').val(JSON.stringify(keterangan));
        }
    </script>
@endsection
