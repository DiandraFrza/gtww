<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Laboratorium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        @page {
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .pagebreak {
            clear: both;
            page-break-after: always;
        }

        thead {
            display: table-row-group;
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
            <p>Nomor : {{ $data[0]->noreg }}/SKP-ATG/@if(isset($kota)){{ $kota->kode_cabang }}@endif/{{$bulan}}/{{date('Y', strtotime($data[0]->tanggal))}}</p>
        </div>
        <div class="konten" style="padding-top: 50px;">
            <p>Yang bertanda tangan dibawah ini, kami pemeriksa menerangkan bahwa :</p>
            @foreach($data as $pasien)
            <table class="table">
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
                <!-- <tr>
                    <td style="border:none">Instansi</td>
                    <td style="border:none"> : </td>
                    <td style="border:none"></td>
                </tr> -->
                <tr>
                    <td style="border:none">Alamat</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">{{$pasien->alamat}}</td>
                </tr>
            </table>
            @endforeach
            <p style="text-align: justify;">
                Menerangkan bahwa telah dilakukan oemeriksaan dengan sampling nasofaring SWAB menggunakan
                metode Antigen Immunochromatographic Assay, dengan hasil :
            </p>
            <p style="font-weight: bold; font-size: 25px; text-align: center;">{{$data[0]->antigen[0]->hplab[0]->nilai_hasil}}</p>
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
            <div class="col-12" style="width:100%; border:1px solid; display: flex; justify-content: center;">
                <p style="font-weight: bold; text-decoration: underline; text-align: center;">MENGETAHUI</p>
            </div>
            <div class="col-6" style="padding-left:0;padding-top:100px;text-align: center; width:50%; float:left">
                <p>{{$pasien->pasien}}</p>
                <img src="data:image/png;base64, {!! $qrcode !!}">
            </div>
            <div class="col-6" style="padding-left:0;padding-top:100px;text-align: center; width:50%; float:left">
                <p>Dokter Penanggung Jawab</p>
                <img src="data:image/png;base64, {!! $qrcodettd !!}">
                <p><span style="text-decoration: underline;">({{$pj->nama}})</span><br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}</p>
            </div>
        </div>
    </div>
    <div class="pagebreak"></div>
    <div class="row" style="margin-left: 0;">
        @foreach($data as $pasien)
        <div class="col-12">
            <h6 style="text-align: right;">Penanggung Jawab : {{$pasien->perujuk[0]->nama}}</h6>
        </div>
        <div class="col-6" style="width: 50%; float:left;">
            <table>
                <tr style="font-weight: normal;">
                    <td>Tanggal</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{date('d M Y', strtotime($pasien->tanggal))}}</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Nama</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->pasien}}</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Perujuk</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->perujuk[0]->nama}}</td>
                </tr>

            </table>
        </div>
        <div class="col-6" style="display: flex; justify-content:flex-end;width: 50%; float:left;">
            <table>
                <tr style="font-weight: normal;">
                    <td>Umur</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->usia}} Tahun</td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Instansi</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td></td>
                </tr>
                <tr style="font-weight: normal;">
                    <td>Alamat</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td style="font-size: 15px;">{{$pasien->alamat}}</td>
                </tr>

            </table>
        </div>
        @endforeach
        <div class="col-12" style="margin-top: 100px;">
            <table class="table">
                <thead>
                    <tr style="text-align: center; border-top:1px solid">
                        <th>PEMERIKSAAN</th>
                        <th>HASIL</th>
                        <th>NILAI RUJUKAN</th>
                        <th>RESULT</th>
                        <th>INTERNATIONAL SYSTEM REFERENCE RANGE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $grupname = '';
                    $hasil = ''; ?>
                    @foreach($data as $d)
                    @foreach($d->antigen as $h)
                    @foreach($h->hplab as $result)
                    @if($loop->iteration == 1)
                    <tr>
                        <td colspan="5" style="border:none">
                            {{$result->grup_hasil}}
                        </td>
                    </tr>
                    @endif
                    <?php if ($result->nilai_hasil != null || $result->nilai_hasil != '') { ?>
                        <tr>
                            <td style="border:none">{{$result->nama_hasil}}</td>
                            <td style="text-align: center; border:none; 
                                <?php
                                if (strpos($result->nilai_hasil, 'Positif') !== false) {
                                    echo 'font-weight: bold';
                                }
                                ?>">
                                {{$result->nilai_hasil}}
                            </td>
                            <td style="text-align: center; border:none">{{ $result->nilai_rujukan}}</td>
                            <td style="text-align: center; border:none; 
                                <?php
                                if (strpos($result->nilai_hasil, 'Positif') !== false) {
                                    echo 'font-weight: bold';
                                }
                                ?>">
                                @if(strpos($result->nilai_hasil, 'Positif') !== false)
                                {{'Positive (+)'}}
                                @elseif(strpos($result->nilai_hasil, 'Negatif') !== false)
                                {{'Negative'}}
                                @endif
                            </td>
                            <td style="text-align: center; border:none">
                                @if(strpos($result->nilai_rujukan, 'Positif') !== false)
                                {{'Positive (+)'}}
                                @elseif(strpos($result->nilai_rujukan, 'Negatif') !== false)
                                {{'Negative'}}
                                @endif
                            </td>
                        </tr>
                    <?php } ?>
                    <!-- @if($loop->iteration == sizeof($h->hplab))
                    <tr>
                        <td colspan="5">Keterangan : {{$h->keterangan}}</td>
                    </tr>
                    @endif -->
                    <?php $grupname = $result->grup_hasil;
                    $hasil = $result->nilai_hasil; ?>
                    @endforeach
                    @endforeach
                    @endforeach
                </tbody>
            </table>
            <table class="table mt-2">
                @if(strpos($hasil, 'Negatif') !== false)
                <tr>
                    <td style="font-weight: bold; border:none">Kesan</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">
                        Hasil tersebut diatas hanya menggambarkan kondisi saat pengambilan specimen.
                        Bila timbul gejala klinis atau kontak dengan pasien terinfeksi setelah
                        pemeriksaan silahkan hubungi Dokter atau Fasilitas Kesehatan terdekat.
                        Pemeriksaan ulang dapat dilakukan berdasarkan rekomendasi dokter.
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold; border:none">Saran</td>
                    <td style="border:none"> : </td>
                    <td style="border:none"> - </td>
                </tr>
                @elseif(strpos($hasil, 'Positif') !== false)
                <tr>
                    <td style="font-weight: bold; border:none">Kesan</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">
                        Pemeriksaan menggunakan metode immunokromatografi mohon dilanjutkan
                        dengan pemeriksaan metode PCR untuk konfirmasi.
                    </td>
                </tr>
                <tr>
                    <td style="font-weight: bold; border:none">Saran</td>
                    <td style="border:none"> : </td>
                    <td style="border:none">
                        Bila Tanpa Gejala (OTG) dan Orang Dalam Pemantauan (ODP) maka lakukan
                        karantina sendiri dengan menerapkan PHBS (Prilaku hidup bersih dan sehat),
                        dan physical distancing.<br><br>
                        Bila PDP, maka sesuai dengan gejala yang dijumpai :<br>
                        - Gejala ringan, lakukan isolasi diri di rumah.<br>
                        - Gejala sedang, lakukan isolasi di rumah sakit rujukan untuk dilanjutkan dengan
                        pemeriksaan konfirmasi menggunakan metode PCR.
                    </td>
                </tr>
                @endif
            </table>
            <div class="col-12" style="padding-top: 150px; float:left;">
                <p style="text-align: right;">
                @if(isset($kota)){{ $kota->kota }}@endif, {{date('d M Y',strtotime($data[0]->tanggal))}}<br>
                    Pemeriksa</p>
                    <img src="data:image/png;base64, {!! $qrcodettd !!}" style="position: relative; float:right">
                <p style="text-align: right; padding-top:130px">
                    <span style="text-decoration: underline;">({{$pj->nama}})</span><br>{{$pj->jabatan}}<br>SIP {{$pj->sip}}
                </p>
            </div>
        </div>
    </div>
</body>

</html>