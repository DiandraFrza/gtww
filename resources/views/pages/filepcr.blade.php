<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Laboratorium</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <style>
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

        body {
            -webkit-print-color-adjust: exact;
        }
    </style>
</head>

<body>
    <div class="row" style="margin-left: 0;">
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
            <p>Nomor : {{$data[0]->noreg}}/SKP-SWB/@if(isset($kota)){{ $kota->kode_cabang }}@endif/{{$bulan}}/{{ date('Y', strtotime($data[0]->tanggal))}}</p>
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
                    <td style="border:none">NIK</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">{{$pasien->norm}}</td>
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
                Telah dilakukan Pemeriksaan {{$data[0]->pcr[0]->hplab[0]->nama_hasil}} dengan hasil :
            </p>
            <h3 style="text-align: center;">{{$data[0]->pcr[0]->hplab[0]->nilai_hasil}}</h3>
            <p style="text-align: justify;">
                Demikian Surat Keterangan Pemeriksaan ini dibuat dengan sebenarnya, serta dipergunakan
                sebagaimana mestinya.
            </p>
        </div>
        <div class="row" style="margin-left: 0; width:100%">
            <div class="col-6" style="width: 50%; float:left;">
            </div>
            <div class="col-6" style="width:50%; float:left">
                <p style="text-align: left; ">
                    Dikeluarkan di @if(isset($kota)){{ $kota->kota }}@endif,<br>Pada {{date('d M Y',strtotime($data[0]->tanggal))}}<br>
                    <!-- Pemeriksa<br><br><br><br><br>
                {{$data[0]->perujuk[0]->nama}} -->
                </p>
            </div>
        </div>
        <div class="row" style="width: 100%; margin-left: 0; padding-top: 50px;">
            <div class="col-6" style="padding-left:0;padding-top:100px;text-align: center; width:50%; float:left">
            </div>
            <div class="col-6" style="padding-left:0;padding-top:100px;text-align: center; width:50%; float:left">
                <p style="margin-bottom: 50px;">Dokter Penanggung Jawab</p>
                <img src="data:image/png;base64, {!! $qrcodettd !!}">
                <p><span style="text-decoration: underline;">({{$pj->nama}})</span><br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}</p>
            </div>
        </div>
    </div>
    <div class="pagebreak"></div>
    <div class="row" style="margin-left: 0;">
        <div class="col-12">
            <h5 style="text-decoration: underline; text-align: center; font-weight: bold;">LAPORAN HASIL PENGUJIAN</h5>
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
                    <td>{{$pasien->jk}}</td>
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
            <table class="table table-bordered" style="border:1px solid; width:100%">
                <thead>
                    <tr id="headwarna" style="text-align: center;">
                        <th>Nama Lengkap</th>
                        <th>Kode Pemeriksaan</th>
                        <th>Hasil</th>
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
        </div>
        <div class="row">
            <div class="col-12" style="padding-top: 20px;">
                <p>Metode : {{$data[0]->pcr[0]->hplab[0]->metode}}</p>
                <p>Interpretasi Hasil : </p>
                <ul>
                    <li>Jika Positif &nbsp;&nbsp;: Material Genetik SARS COV-2 terdeteksi dalam specimen.</li>
                    <li>Jika Negatif : Material Genetik SARS COV-2 tidak terdeteksi dalam specimen.</li>
                </ul>
            </div>
            <div class="col-lg-4" style="width: 50%; float:left; padding-top:140px; height:170px;">
                <div style="width: 250px; text-align: center;">
                    <p>{{$pasien->pasien}}</p>
                    <img src="data:image/png;base64, {!! $qrcode !!}">
                </div>
            </div>
            <div class="col-lg-8" style="width: 50%; float:left; text-align:center; padding-right:20px; ">
                <p style="margin-bottom:50px; text-align:left">
                    dikeluarkan di :<br>
                    @if(isset($kota)){{ $kota->kota }}@endif, {{date('d M Y',strtotime($data[0]->tanggal))}}</p>
                <img src="data:image/png;base64, {!! $qrcodettd !!}">
                <p style="line-height: 1.3;">({{$pj->nama}})<br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}</p>
            </div>
            <div class="col-lg-12" style="width: 100%; margin-top:320px; text-align:left">
                <p style="font-weight: bold;">*Catatan :</p>
                <p style="font-weight: bold; font-style:italic; text-align: justify;">Bila terdapat hasil positif mohon untuk menghubungi layanan konsultasi terdekat untuk mendapatkan penatalasksanaan sesuai klinis. </p>
            </div>
        </div>
    </div>
</body>

</html>