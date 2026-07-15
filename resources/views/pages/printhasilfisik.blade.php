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
        @foreach($data as $pasien)
        <div class="col-lg-6">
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
                    <td>{{$pasien->jk}}</td>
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
                    <td>{{$pasien->noreg}}</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px;">
                    <td>Tanggal MCU</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{date('d-M-Y', strtotime($pasien->tanggal))}}</td>
                </tr>
                <tr style="font-weight: bold; line-height:18px">
                    <td>Perusahaan</td>
                    <td class="pe-2 ps-2"> : </td>
                    <td>{{$pasien->perujuk[0]->nama}}</td>
                </tr>
            </table>
        </div>
        @endforeach
        <div class="col-lg-12 mt-3">
            {{-- <h6 style="font-style: italic; text-decoration:underline; text-align:right">PJ Laboratorium : </h6> --}}
            <table class="table">
                <thead>
                    <tr>
                        <th colspan="3" style="text-align: center; border:1px solid">PEMERIKSAAN FISIK</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($grup as $g)
                    <tr style="line-height:15px">
                        <td colspan="3" style="font-weight: bold;">
                            {{$g['grup_hasil']}}
                        </td>
                    </tr>
                    @foreach($hasil as $h)
                    @if($g['grup_hasil'] == $h->grup_hasil)
                    <tr style="line-height:15px">
                        <td style="width: 35%;">
                            &emsp;&emsp;{{$h->nama_hasil}}
                        </td>
                        <td style="width: 65%;">
                            {{$h->nilai_hasil}}
                        </td>
                    </tr>
                    @endif
                    @endforeach
                    <tr style="line-height:15px">
                        <td colspan="3" style="font-weight: bold;">
                            &nbsp
                        </td>
                    </tr>
                    {{-- <?php $k = ''; ?>
                    @if(sizeof($keterangan) > 0)
                    @for($i=0; $i < sizeof($keterangan); $i++) 
                        @if($g['grup_hasil'] == $keterangan[$i]['nama_grup'])
                            <?php $k = $keterangan[$i]['keterangan']; ?>
                        @endif
                    @endfor
                    @endif
                    @if($k == '')
                    <tr style="line-height:15px">
                        <td colspan="3" style="font-weight: bold;">
                            &nbsp
                        </td>
                    </tr>
                    @else
                    <tr style="line-height:15px">
                        <td colspan="3" style="font-weight: bold;">
                            Keterangan : {{$k}}
                        </td>
                    </tr>
                    <tr style="line-height:15px">
                        <td colspan="3" style="font-weight: bold;">
                            &nbsp
                        </td>
                    </tr>
                    @endif --}}
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="col-lg-8"></div>
        <div class="col-lg-4" style="text-align: right">
            <span style="text-transform: capitalize">{{ $perusahaan ? $perusahaan->kota.', '.date('d/m/Y', strtotime($data[0]->tanggal)) : "" }}</span>
            <img src="{{ asset('ttd_dokter/'.($dokter ? $dokter->ttd : '')) }}" alt="" style="width: 3cm; height: 3cm;"><br>
            <span style="text-decoration: underline; font-weight: bold;">{{ $dokter ? $dokter->nama_dokter : '' }}</span><br>
            Dokter Pemeriksaan Fisik
        </div>
    </div>
</body>

</html>