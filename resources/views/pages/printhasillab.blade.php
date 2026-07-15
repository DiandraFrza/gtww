<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pemeriksaan Laboratorium</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        @media print {
            @page {
                margin-top: 30px;
                margin-bottom: 30px;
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
        <!-- @if(Session::has('perusahaan'))
        <div class="col-lg-12" style="display: flex; justify-content:flex-end">
            <img src="{{ asset('logo/'.Session::get('perusahaan')->logo) }}" alt="" style="width: 100px;">
        </div>
        @endif -->
        <h6 style="font-style: italic; text-decoration:underline; text-align:right">PJ Laboratorium : {{ $dokter_pj ? $dokter_pj->nama : '' }}</h6>
        @foreach($data as $pasien)
        <div class="col-lg-8">
            <table>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Nama</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->pasien}}</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Usia</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->usia}} Tahun</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Jenis Kelamin</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>@if($pasien->jk == 'P'){{ 'Perempuan' }}@elseif($pasien->jk == 'L'){{ 'Laki-Laki' }}@endif</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Alamat</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->alamat}}</td>
                </tr>
            </table>
        </div>
        <div class="col-lg-4" style="display: flex; justify-content:flex-end">
            <table>
                <tr style="font-weight: bold; line-height:18px">
                    <td>No. Lab</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->noreg}}</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Tanggal</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{date('d-M-Y', strtotime($pasien->tanggal))}}</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Pengirim</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{ $pasien->perujuk[0]->nama }}</td>
                </tr>
            </table>
        </div>
        @endforeach
        <div class="col-lg-12 mt-3">
            <table class="table">
                <thead>
                    <tr style="text-align: center;">
                        <th colspan="3" style="border:1px solid;">LABORATORIUM</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="font-weight: bold;">
                        <td style="width: 30%;">PEMERIKSAAN</td>
                        <td style="text-align: center; width:30%">HASIL</td>
                        <td style="text-align: center; width:40%">NILAI RUJUKAN</td>
                    </tr>
                    @foreach($grup as $g)
                    <tr style="line-height: 15px;">
                        <td colspan="3" style="font-weight: bold;">
                            {{$g->grup_hasil}}
                        </td>
                    </tr>
                    @foreach($hasil as $h)
                    @if($g->grup_hasil == $h->grup_hasil)
                    @if($h->nilai_hasil != '')
                    <tr style="line-height: 15px;">
                        <td style="width: 30%;">&emsp;&emsp;{{$h->nama_hasil}}</td>
                        <td style="text-align: center; width:30%">
                            {{str_replace(".",",",$h->nilai_hasil)}}
                            <?php
                            if ($h->nilai_hasil != '') {
                                if ($h->jenis == "Laki Perempuan" && $data[0]->jk == "L") {
                                    if ($h->nilai_hasil < $h->lmin || $h->nilai_hasil > $h->lmax) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Laki Perempuan" && $data[0]->jk == "P") {
                                    if ($h->nilai_hasil < $h->pmin || $h->nilai_hasil > $h->pmax) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Kurang Dari") {
                                    if ($h->nilai_hasil > $h->kd) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Lebih Dari") {
                                    if ($h->nilai_hasil < $h->ld) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Sama Dengan") {
                                    if ($h->nilai_hasil != $h->sd) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Diantara") {
                                    if ($h->nilai_hasil > $h->max || $h->nilai_hasil < $h->min) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Reaktif Non Reaktif") {
                                    if ($h->nilai_hasil != $h->rnr) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Negatif Positif") {
                                    if ($h->nilai_hasil != $h->np) {
                                        echo "*";
                                    }
                                } else if ($h->jenis == "Normal") {
                                    if ($h->nilai_hasil > $h->normal) {
                                        echo "*";
                                    }
                                }
                            }else{
                                echo '*';
                            }
                            ?>
                        </td>
                        <td style="text-align: center; width:40%">{{$h->nilai_rujukan}}</td>
                    </tr>
                    @endif
                    @endif
                    @endforeach
                    {{-- <?php $k = ''; ?>
                    @if(sizeof($keterangan) > 0)
                    @for($i=0; $i < sizeof($keterangan); $i++) 
                        @if($g->grup_hasil == $keterangan[$i]['nama_grup'])
                            <?php $k = $keterangan[$i]['keterangan']; ?>
                        @endif
                    @endfor
                    @endif
                    @if($k == '')
                    <tr style="line-height: 15px;">
                        <td colspan="3" style="font-weight: bold;">
                            &nbsp
                        </td>
                    </tr>
                    @else
                    <tr style="line-height: 15px;">
                        <td colspan="3" style="font-weight: bold;">
                            Keterangan : {{$k}}
                        </td>
                    </tr>
                    <tr>
                        <td colspan="3" style="font-weight: bold;">
                            &nbsp
                        </td>
                    </tr>
                    @endif --}}
                    @endforeach
                </tbody>
            </table>
        </div>
        {{-- <div class="col-lg-8"></div>
        <div class="col-lg-4" style="text-align: right">
            <span style="text-transform: capitalize">{{ $perusahaan ? $perusahaan->kota.', '.date('d/m/Y', strtotime($data[0]->tanggal)) : "" }}</span>
            <img src="{{ asset('ttd_dokter/'.($dokter ? $dokter->ttd : '')) }}" alt="" style="width: 3cm; height: 3cm;"><br>
            <span style="text-decoration: underline; font-weight: bold;">{{ $dokter ? $dokter->nama_dokter : '' }}</span><br>
            Dokter Spesialis Lab
        </div> --}}
    </div>
</body>

</html>