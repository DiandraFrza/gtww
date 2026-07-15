<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Laboratorium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        @media print {
            @page {
                margin-top: 30px;
                margin-bottom: 30px;
            }

            .pagebreak {
                page-break-after: always;
            }

            thead {
                display: table-row-group;
            }

            .col-lg-1,
            .col-lg-2,
            .col-lg-3,
            .col-lg-4,
            .col-lg-5,
            .col-lg-6,
            .col-lg-7,
            .col-lg-8,
            .col-lg-9,
            .col-lg-10,
            .col-lg-11,
            .col-lg-12 {
                float: left;
            }

            .col-lg-12 {
                width: 100%;
            }

            .col-lg-11 {
                width: 91.66666667%;
            }

            .col-lg-10 {
                width: 83.33333333%;
            }

            .col-lg-9 {
                width: 75%;
            }

            .col-lg-8 {
                width: 66.66666667%;
            }

            .col-lg-7 {
                width: 58.33333333%;
            }

            .col-lg-6 {
                width: 50%;
            }

            .col-lg-5 {
                width: 41.66666667%;
            }

            .col-lg-4 {
                width: 33.33333333%;
            }

            .col-lg-3 {
                width: 25%;
            }

            .col-lg-2 {
                width: 16.66666667%;
            }

            .col-lg-1 {
                width: 8.33333333%;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="row" style="margin-left: 0;">
        @foreach ($data as $pasien)
            <div class="col-lg-6">
                <table>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Nama</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ $pasien->pasien }}</td>
                    </tr>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Usia</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ $pasien->usia }} Tahun</td>
                    </tr>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Jenis Kelamin</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ $pasien->jk }}</td>
                    </tr>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Jabatan</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td></td>
                    </tr>
                </table>
            </div>
            <div class="col-lg-6" style="display: flex; justify-content:flex-end">
                <table>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>No. Lab</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ $pasien->noreg }}</td>
                    </tr>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Tanggal MCU</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ date('d-M-Y', strtotime($pasien->tanggal)) }}</td>
                    </tr>
                    <tr style="font-weight: bold; line-height:18px">
                        <td>Perusahaan</td>
                        <td class="pe-2 ps-2"> : </td>
                        <td>{{ $pasien->perujuk[0]->nama }}</td>
                    </tr>
                </table>
            </div>
        @endforeach
        {{-- <h6 style="font-style: italic; text-decoration:underline; text-align:right">PJ Laboratorium : </h6> --}}
        @foreach ($data as $d)
            <div class="col-lg-12 mt-3">
                @foreach ($d->hasilelektro as $h)
                    @if (strtolower($h->layanan) == 'audiometri')
                        <?php
                        $ac_kanan_250 = '';
                        $ac_kanan_500 = '';
                        $ac_kanan_1000 = '';
                        $ac_kanan_2000 = '';
                        $ac_kanan_4000 = '';
                        $ac_kanan_6000 = '';
                        $ac_kanan_8000 = '';
                        
                        $bc_kanan_250 = '';
                        $bc_kanan_500 = '';
                        $bc_kanan_1000 = '';
                        $bc_kanan_2000 = '';
                        $bc_kanan_4000 = '';
                        $bc_kanan_6000 = '';
                        $bc_kanan_8000 = '';
                        
                        $ac_kiri_250 = '';
                        $ac_kiri_500 = '';
                        $ac_kiri_1000 = '';
                        $ac_kiri_2000 = '';
                        $ac_kiri_4000 = '';
                        $ac_kiri_6000 = '';
                        $ac_kiri_8000 = '';
                        
                        $bc_kiri_250 = '';
                        $bc_kiri_500 = '';
                        $bc_kiri_1000 = '';
                        $bc_kiri_2000 = '';
                        $bc_kiri_4000 = '';
                        $bc_kiri_6000 = '';
                        $bc_kiri_8000 = '';
                        
                        $avg_ac_kanan = '';
                        $avg_bc_kanan = '';
                        $avg_ac_kiri = '';
                        $avg_bc_kiri = '';
                        
                        foreach ($h->hpelektro as $result) {
                            if (strtolower($result->nama_hasil) == 'ac kanan 250') {
                                $ac_kanan_250 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 500') {
                                $ac_kanan_500 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 1000') {
                                $ac_kanan_1000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 2000') {
                                $ac_kanan_2000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 4000') {
                                $ac_kanan_4000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 6000') {
                                $ac_kanan_6000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kanan 8000') {
                                $ac_kanan_8000 = $result->nilai_hasil;
                            }
                        
                            if (strtolower($result->nama_hasil) == 'bc kanan 250') {
                                $bc_kanan_250 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 500') {
                                $bc_kanan_500 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 1000') {
                                $bc_kanan_1000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 2000') {
                                $bc_kanan_2000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 4000') {
                                $bc_kanan_4000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 6000') {
                                $bc_kanan_6000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kanan 8000') {
                                $bc_kanan_8000 = $result->nilai_hasil;
                            }
                        
                            if (strtolower($result->nama_hasil) == 'ac kiri 250') {
                                $ac_kiri_250 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 500') {
                                $ac_kiri_500 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 1000') {
                                $ac_kiri_1000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 2000') {
                                $ac_kiri_2000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 4000') {
                                $ac_kiri_4000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 6000') {
                                $ac_kiri_6000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'ac kiri 8000') {
                                $ac_kiri_8000 = $result->nilai_hasil;
                            }
                        
                            if (strtolower($result->nama_hasil) == 'bc kiri 250') {
                                $bc_kiri_250 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 500') {
                                $bc_kiri_500 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 1000') {
                                $bc_kiri_1000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 2000') {
                                $bc_kiri_2000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 4000') {
                                $bc_kiri_4000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 6000') {
                                $bc_kiri_6000 = $result->nilai_hasil;
                            }
                            if (strtolower($result->nama_hasil) == 'bc kiri 8000') {
                                $bc_kiri_8000 = $result->nilai_hasil;
                            }
                        
                            if (strpos(strtolower($result->nama_hasil), 'ac kanan average') !== false) {
                                $avg_ac_kanan = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'ac kiri average') !== false) {
                                $avg_ac_kiri = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'bc kanan average') !== false) {
                                $avg_bc_kanan = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'bc kiri average') !== false) {
                                $avg_bc_kiri = $result->nilai_hasil;
                            }
                        }
                        ?>
                        <table class="table">
                            <thead>
                                <tr style="text-align: center;">
                                    <th colspan="2" style="border:1px solid; font-weight: bold;">{{ $h->layanan }}
                                    </th>
                                </tr>
                            </thead>
                        </table>
                        <table class="table table-bordered">
                            <thead>
                                <tr style="text-align:center">
                                    <th>Hertz</th>
                                    <th>250</th>
                                    <th>500</th>
                                    <th>1000</th>
                                    <th>2000</th>
                                    <th>4000</th>
                                    <th>6000</th>
                                    <th>8000</th>
                                    <th>Average (Desibel)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="text-align:center;">
                                    <td>AC Kanan</td>
                                    <td>{{ $ac_kanan_250 }}</td>
                                    <td>{{ $ac_kanan_500 }}</td>
                                    <td>{{ $ac_kanan_1000 }}</td>
                                    <td>{{ $ac_kanan_2000 }}</td>
                                    <td>{{ $ac_kanan_4000 }}</td>
                                    <td>{{ $ac_kanan_6000 }}</td>
                                    <td>{{ $ac_kanan_8000 }}</td>
                                    <td>{{ $avg_ac_kanan }}</td>
                                </tr>
                                <tr style="text-align:center;">
                                    <td>BC Kanan</td>
                                    <td>{{ $bc_kanan_250 }}</td>
                                    <td>{{ $bc_kanan_500 }}</td>
                                    <td>{{ $bc_kanan_1000 }}</td>
                                    <td>{{ $bc_kanan_2000 }}</td>
                                    <td>{{ $bc_kanan_4000 }}</td>
                                    <td>{{ $bc_kanan_6000 }}</td>
                                    <td>{{ $bc_kanan_8000 }}</td>
                                    <td>{{ $avg_bc_kanan }}</td>
                                </tr>
                                <tr style="text-align:center;">
                                    <td>AC Kiri</td>
                                    <td>{{ $ac_kiri_250 }}</td>
                                    <td>{{ $ac_kiri_500 }}</td>
                                    <td>{{ $ac_kiri_1000 }}</td>
                                    <td>{{ $ac_kiri_2000 }}</td>
                                    <td>{{ $ac_kiri_4000 }}</td>
                                    <td>{{ $ac_kiri_6000 }}</td>
                                    <td>{{ $ac_kiri_8000 }}</td>
                                    <td>{{ $avg_ac_kiri }}</td>
                                </tr>
                                <tr style="text-align:center;">
                                    <td>BC Kiri</td>
                                    <td>{{ $bc_kiri_250 }}</td>
                                    <td>{{ $bc_kiri_500 }}</td>
                                    <td>{{ $bc_kiri_1000 }}</td>
                                    <td>{{ $bc_kiri_2000 }}</td>
                                    <td>{{ $bc_kiri_4000 }}</td>
                                    <td>{{ $bc_kiri_6000 }}</td>
                                    <td>{{ $bc_kiri_8000 }}</td>
                                    <td>{{ $avg_bc_kiri }}</td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table">
                            <tbody>
                                <?php $grupname = ''; ?>
                                @foreach ($h->hpelektro as $result)
                                    @if (strpos(strtolower($result->nama_hasil), 'ac kanan') === false &&
                                            strpos(strtolower($result->nama_hasil), 'ac kiri') === false &&
                                            strpos(strtolower($result->nama_hasil), 'bc kanan') === false &&
                                            strpos(strtolower($result->nama_hasil), 'bc kiri') === false &&
                                            strpos(strtolower($result->nama_hasil), 'ac kanan average') === false &&
                                            strpos(strtolower($result->nama_hasil), 'ac kiri average') === false &&
                                            strpos(strtolower($result->nama_hasil), 'bc kanan average') === false &&
                                            strpos(strtolower($result->nama_hasil), 'bc kiri average') === false)
                                        <tr style="line-height:15px">
                                            <td style="width: 40%; text-align:right">{{ $result->nama_hasil }} : </td>
                                            <td>
                                                {{ $result->nilai_hasil }}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row mb-4">
                            <div class="col-lg-8"></div>
                            <div class="col-lg-4" style="text-align: right">
                                <span
                                    style="text-transform: capitalize">{{ $perusahaan ? $perusahaan->kota . ', ' . date('d/m/Y', strtotime($data[0]->tanggal)) : '' }}</span>
                                <img src="{{ asset('ttd_dokter/' . $h->ttd) }}" alt=""
                                    style="width: 3cm; height: 3cm;"><br>
                                <span
                                    style="text-decoration: underline; font-weight: bold;">{{ $h->nama_dokter }}</span>
                            </div>
                        </div>
                    @elseif (strpos(strtolower($h->layanan), 'visus mata') !== false)
                        <?php
                        $spheris_dextra = '';
                        $silindris_dextra = '';
                        $axis_dextra = '';
                        $add_dextra = '';
                        $spheris_sinistra = '';
                        $silindris_sinistra = '';
                        $axis_sinistra = '';
                        $add_sinistra = '';
                        $kesimpulan_visus = '';
                        
                        foreach ($h->hpelektro as $result) {
                            if (strpos(strtolower($result->nama_hasil), 'spheris dextra') !== false) {
                                $spheris_dextra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'silindris dextra') !== false) {
                                $silindris_dextra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'axis dextra') !== false) {
                                $axis_dextra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'add dextra') !== false) {
                                $add_dextra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'spheris sinistra') !== false) {
                                $spheris_sinistra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'silindris sinistra') !== false) {
                                $silindris_sinistra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'axis sinistra') !== false) {
                                $axis_sinistra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'add sinistra') !== false) {
                                $add_sinistra = $result->nilai_hasil;
                            }
                            if (strpos(strtolower($result->nama_hasil), 'kesimpulan') !== false) {
                                $kesimpulan_visus = $result->nilai_hasil;
                            }
                        }
                        ?>

                        <table class="table">
                            <thead>
                                <tr style="text-align: center;">
                                    <th colspan="2" style="border:1px solid; font-weight: bold;">{{ $h->layanan }}
                                    </th>
                                </tr>
                            </thead>
                        </table>
                        <table style="width: 100%; border-collapse: collapse">
                            <thead>
                                <tr style="text-align:center">
                                    <th colspan="2" style="padding-bottom: 15px;">DEXTRA (OD)</th>
                                    <th colspan="2" style="padding-bottom: 15px;">SINISTRA (OS)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Spheris</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $spheris_dextra }}</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Spheris</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $spheris_sinistra }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Silindris</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $silindris_dextra }}</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Silindris</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $silindris_sinistra }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Axis</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $axis_dextra }}</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Axis</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $axis_sinistra }}</td>
                                </tr>
                                <tr>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Add</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $add_dextra }}</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">Add</td>
                                    <td style="width: 25%; vertical-align: top; padding-bottom: 15px">: {{ $add_sinistra }}</td>
                                </tr>
                                <tr>
                                    <td style="vertical-align: top">Kesimpulan</td>
                                    <td style="vertical-align: top" colspan="3">: {{ $kesimpulan_visus }}</td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <table class="table">
                            <thead>
                                <tr style="text-align: center;">
                                    <th colspan="2" style="border:1px solid; font-weight: bold;">{{ $h->layanan }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $grupname = ''; ?>
                                @foreach ($h->hpelektro as $result)
                                    <tr style="line-height:15px">
                                        <td style="width: 40%; text-align:right">{{ $result->nama_hasil }} : </td>
                                        <td>
                                            {{ $result->nilai_hasil }}
                                        </td>
                                    </tr>
                                @endforeach
                                {{-- <tr style="font-weight: bold; line-height:15px">
                        <td>Keterangan</td>
                        <td>{{$h->keterangan}}</td>
                    </tr> --}}
                            </tbody>
                        </table>
                        <div class="row mb-4">
                            <div class="col-lg-7"></div>
                            <div class="col-lg-5" style="text-align: right">
                                <span
                                    style="text-transform: capitalize">{{ $perusahaan ? $perusahaan->kota . ', ' . date('d/m/Y', strtotime($data[0]->tanggal)) : '' }}</span>
                                <img src="{{ asset('ttd_dokter/' . $h->ttd) }}" alt=""
                                    style="width: 5cm; height: 3cm;"><br>
                                <span
                                    style="text-decoration: underline; font-weight: bold;">{{ $h->nama_dokter }}</span>
                            </div>
                        </div>
                    @endif
                    <div class="pagebreak"></div>
                @endforeach
            </div>
        @endforeach
    </div>
</body>

</html>
