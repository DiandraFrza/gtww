<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Laboratorium</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <style>
        @media print {
            @page {
                margin-top: 30px;
                margin-bottom: 30px;
            }

            #headwarna {
                background-color: #FFE599 !important;
            }

            .pagebreak {
                clear: both;
                page-break-after: always;
            }

            thead {
                display: table-row-group;
            }

            .col-1,
            .col-2,
            .col-3,
            .col-4,
            .col-5,
            .col-6,
            .col-7,
            .col-8,
            .col-9,
            .col-10,
            .col-11,
            .col-12 {
                float: left;
            }

            .col-12 {
                width: 100%;
            }

            .col-11 {
                width: 91.66666667%;
            }

            .col-10 {
                width: 83.33333333%;
            }

            .col-9 {
                width: 75%;
            }

            .col-8 {
                width: 66.66666667%;
            }

            .col-7 {
                width: 58.33333333%;
            }

            .col-6 {
                width: 50%;
            }

            .col-5 {
                width: 41.66666667%;
            }

            .col-4 {
                width: 33.33333333%;
            }

            .col-3 {
                width: 25%;
            }

            .col-2 {
                width: 16.66666667%;
            }

            .col-1 {
                width: 8.33333333%;
            }
        }

        body {
            -webkit-print-color-adjust: exact;
        }
    </style>
</head>

<body onload="window.print()">
    <!-- <div class="row" style="margin-left: 0;">
        <div class="judul" style="text-align: center;">
            <?php
            switch (date('m', strtotime($data[0]->tanggal))) {
                case '01':
                    $bulan = 'I';
                    break;
                case '02':
                    $bulan = 'II';
                    break;
                case '03':
                    $bulan = 'III';
                    break;
                case '04':
                    $bulan = 'IV';
                    break;
                case '05':
                    $bulan = 'V';
                    break;
                case '06':
                    $bulan = 'VI';
                    break;
                case '07':
                    $bulan = 'VII';
                    break;
                case '08':
                    $bulan = 'VIII';
                    break;
                case '09':
                    $bulan = 'IX';
                    break;
                case '10':
                    $bulan = 'X';
                    break;
                case '11':
                    $bulan = 'XI';
                    break;
                case '12':
                    $bulan = 'XII';
                    break;
                default:
                    # code...
                    break;
            }
            ?>
            <h5 style="font-weight:bold; text-decoration: underline;">SURAT KETERANGAN PEMERIKSAAN</h5>
            <p>Nomor : {{$data[0]->noreg}}/SKP-SWB/C-02/{{$bulan}}/{{ date('Y', strtotime($data[0]->tanggal))}}</p>
        </div>
        <div class="konten" style="padding-top: 50px;">
            <p>Yang bertanda tangan dibawah ini, kami pemeriksa menerangkan bahwa :</p>
            @foreach($data as $pasien)
            <table class="table" style="margin-left: 30px;">
                <tr>
                    <td style="border:none">Nama</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">{{$pasien->pasien}}</td>
                </tr>
                <tr>
                    <td style="border:none">Jenis Kelamin</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">@if($pasien->jk == 'L'){{'Laki-Laki'}}@else{{'Perempuan'}}@endif</td>
                </tr>
                <tr>
                    <td style="border:none">Umur</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">{{$pasien->usia}} Tahun</td>
                </tr>
                <tr>
                    <td style="border:none">Alamat</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">{{$pasien->alamat}}</td>
                </tr>
            </table>
            @endforeach
            <p style="text-align: justify;">
                Telah dilakukan Pemeriksaan dengan hasil : @if(sizeof($data[0]->pcr[0]->hplab) > 0) {{$data[0]->pcr[0]->hplab[0]->nama_hasil}} @else {{ 'Hasil belum dimasukkan' }} @endif
            </p>
            <p style="font-size: 100%;text-align: center; font-weight: bold; padding-top: 10px; padding-bottom: 10px;">{{$data[0]->pcr[0]->hplab[0]->nilai_hasil}}</p>
            <p style="text-align: justify;">
                Demikian Surat Keterangan Pemeriksaan ini dibuat dengan sebenarnya, serta dipergunakan
                sebagaimana mestinya.
            </p>
        </div>
        <div class="col-12" style="padding-top: 100px; display:flex; justify-content: flex-end;">
            <p style="text-align: left; width:277px;">
                Dikeluarkan di : Depok<br>Pada Tangggal : {{date('d M Y',strtotime($data[0]->tanggal))}}<br>
            </p>
        </div>
        <div class="col-6" style="text-align: center;">

        </div>
        <div class="col-6" style="text-align: center;">
            <p>Dokter Penanggung Jawab</p>
            <?php $url = 'https://cayalab.co.id/simlabdoc/' . $data[0]->noreg . '.pdf' ?>
            {!! QrCode::size(100)->backgroundColor(255,255,255)->generate($url) !!}
            @if($pj)
            <p><span style="text-decoration: underline;">({{$pj->nama}})</span><br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}</p>
            @endif
        </div>
    </div>
    <div class="pagebreak"></div> -->
    <div class="row" style="margin-left: 0; width:100%">
        <div class="col-12">
            <?php
            switch (date('m', strtotime($data[0]->tanggal))) {
                case '01':
                    $bulan = 'I';
                    break;
                case '02':
                    $bulan = 'II';
                    break;
                case '03':
                    $bulan = 'III';
                    break;
                case '04':
                    $bulan = 'IV';
                    break;
                case '05':
                    $bulan = 'V';
                    break;
                case '06':
                    $bulan = 'VI';
                    break;
                case '07':
                    $bulan = 'VII';
                    break;
                case '08':
                    $bulan = 'VIII';
                    break;
                case '09':
                    $bulan = 'IX';
                    break;
                case '10':
                    $bulan = 'X';
                    break;
                case '11':
                    $bulan = 'XI';
                    break;
                case '12':
                    $bulan = 'XII';
                    break;
                default:
                    # code...
                    break;
            }
            ?>
            <p style="text-align: center;">
                <span style="text-decoration: underline;font-weight: bold;">
                    LAPORAN HASIL PEMERIKSAAN
                </span><br>
                Nomor : {{$data[0]->noreg}}/SKP-SWB/@if($perusahaan != null){{$perusahaan->kode_cabang}}@endif/{{$bulan}}/{{ date('Y', strtotime($data[0]->tanggal))}}
            </p>
        </div>
        @foreach($data as $pasien)
        <div class="col-12">
            <table>
                <tr style="font-weight: normal;">
                    <td>Pengambilan Sampel</td>
                    <td class="pe-2 ps-5"> : </td>
                    <td>{{date('d M Y', strtotime($pasien->tanggal))}}</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Nama Lengkap</td>
                    <td class="pe-2 ps-5"> : </td>
                    <td>{{$pasien->pasien}}</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Umur</td>
                    <td class="pe-2 ps-5"> : </td>
                    <td>{{$pasien->usia}} Tahun</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Jenis Kelamin</td>
                    <td class="pe-2 ps-5"> : </td>
                    <td>@if($pasien->jk == 'L'){{'Laki-Laki'}}@else{{'Perempuan'}}@endif</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Jenis Sampel</td>
                    <td class="pe-2 ps-5"> : </td>
                    <td>{{$pasien->pcr[0]->hplab[0]->nama_hasil}}</td>
                </tr>

            </table>
        </div>
        @endforeach
        <div class="col-12 mt-3">
            <h5 style="font-weight: bold;">HASIL PENGUJIAN : </h5>
            <table class="table table-bordered">
                <thead>
                    <tr id="headwarna" class="text-center">
                        <th style="text-align: center;">Nama Lengkap</th>
                        <th style="text-align: center;">Kode Pemeriksaan</th>
                        <th style="text-align: center;">Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="text-align: center;">
                        <td rowspan="2" style="vertical-align : middle;text-align:center; font-weight: bold;">{{$data[0]->pasien}}</td>
                        <td rowspan="2" style="vertical-align : middle;text-align:center; font-weight: bold;">{{$data[0]->noreg}}</td>
                        <td style="font-weight: bold;">{{$data[0]->pcr[0]->hplab[0]->nilai_hasil}}</td>
                    </tr>
                    <tr>
                        <td>
                            CT VALUE :
                            <table>
                                <?php $cutoff = '';
                                $target = '';
                                $count = 0; ?>
                                @foreach($data as $d)
                                @foreach($d->pcr as $h)
                                @foreach($h->hplab as $result)
                                @if(strpos($result->nilai_hasil, 'Positif') === false && strpos($result->nilai_hasil, 'Negatif') === false)
                                <tr>
                                    <td>{{$result->nama_hasil}}</td>
                                    <td> : </td>
                                    <td>{{$result->nilai_hasil}} @if($result->nilai_hasil < $result->nilai_rujukan) Terdeteksi @endif</td>
                                </tr>
                                <?php
                                if ($count <= 0) {
                                    $cutoff = $result->nilai_rujukan;
                                } else {
                                    $target = $result->nilai_rujukan;
                                }
                                $count++;
                                ?>
                                @endif
                                @endforeach
                                @endforeach
                                @endforeach
                                <tr>
                                    <td>Cut Off</td>
                                    <td> : </td>
                                    <td>= {{$cutoff}}</td>
                                </tr>
                                <tr>
                                    <td>Target Gen</td>
                                    <td> : </td>
                                    <td>{{$target}}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="col-12" style="padding-top: 20px;">
                <p>Metode : {{$data[0]->pcr[0]->hplab[0]->metode}}</p>
                <p>Interpretasi Hasil : </p>
                <ul>
                    <li>Jika Positif &nbsp;&nbsp;: Material Genetik SARS COV-2 terdeteksi dalam specimen.</li>
                    <li>Jika Negatif : Material Genetik SARS COV-2 tidak terdeteksi dalam specimen.</li>
                </ul>
            </div>
            <div class="col-6" style="width: 50%;">
                <p style="margin-top: 50px;">
                    Surat Laporan Pemeriksaan ini<br>
                    dikeluarkan di :<br>
                    <span style="text-decoration: underline; font-weight: bold;">Caya Laboratorium Klinik</span><br>
                    Jl. KH. M. Yusuf Raya No.13<br>
                    Sukmajaya-Depok<br>
                    021 – 77829192<br>
                    021 – 77829190<br>
                </p>
                <p style="font-weight: bold;">{{$data[0]->pasien}}</p>
                <?php $url = 'https://cayalab.co.id/simlabdoc/' . $data[0]->noreg . '.pdf' ?>
                {!! QrCode::size(100)->backgroundColor(255,255,255)->generate($url) !!}
            </div>
            <div class="col-6 text-center" style="width: 50%;">
                <p style="margin-top: 50px;">
                    @if($kota != null){{$kota->kota}}@endif, {{date('d M Y',strtotime($data[0]->tanggal))}}
                </p>
                @if($pj)
                <?php $url = 'https://cayalab.co.id/ttdpj/' . $pj->ttd ?>
                {!! QrCode::size(100)->backgroundColor(255,255,255)->generate($url) !!}
                <p style="line-height: 1.6;">({{$pj->nama}})<br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}</p>
                @endif
            </div>
            <div class="col-12">
                <p style="font-weight: bold;">*Catatan :</p>
                <p style="font-weight: bold; font-style:italic; text-align: justify;">Bila terdapat hasil positif mohon untuk menghubungi layanan konsultasi terdekat untuk mendapatkan penatalasksanaan sesuai klinis. </p>
            </div>
        </div>
    </div>
</body>

</html>