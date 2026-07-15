<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Kontrol</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/paper-css/0.3.0/paper.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

    <style>
        @page {
            size: A5;
        }

        @media print {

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
                width: 91.66666666666666%;
            }

            .col-lg-10 {
                width: 83.33333333333334%;
            }

            .col-lg-9 {
                width: 75%;
            }

            .col-lg-8 {
                width: 66.66666666666666%;
            }

            .col-lg-7 {
                width: 58.333333333333336%;
            }

            .col-lg-6 {
                width: 50%;
            }

            .col-lg-5 {
                width: 41.66666666666667%;
            }

            .col-lg-4 {
                width: 33.33333333333333%;
            }

            .col-lg-3 {
                width: 25%;
            }

            .col-lg-2 {
                width: 16.666666666666664%;
            }

            .col-lg-1 {
                width: 8.333333333333332%;
            }
        }

        * {
            font-size: 13px;
        }
    </style>
</head>

<body>
    @foreach($data as $d)
    <div class="row" style="margin-left: 0; width:100%;">
        <div class="col-lg-7" style="border:1px solid transparent; padding-top:5px;">
            @if(isset($master))
            <h6>{{$master->nama}}</h6>
            <h6>{{$master->alamat}}</h6>
            <h6>{{ 'Telp : '.$master->telp }}</h6>
            @endif
        </div>
        <div class="col-lg-5" style="border:1px solid transparent; display:flex; justify-content: flex-end;">
            <table>
                <thead>
                    <tr>
                        <th>No. Lab</th>
                        <th style="padding-left:5px; padding-right:5px;"> : </th>
                        <th>{{$d->norm}}</th>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <th style="padding-left:5px; padding-right:5px;"> : </th>
                        <th>{{ date('d-m-Y', strtotime($d->tanggal))}}</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="col-lg-12" style="text-align: center; padding-top:20px; padding-bottom:20px;">
            <h3>CHECKLIST PEMERIKSAAN / KARTU KONTROL</h3>
        </div>
        <div class="col-lg-7">
            <table>
                <thead>
                    <tr>
                        <th style="font-size: 11px;">Nama Pasien</th>
                        <th style="font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->pasien}} ({{$d->jk}})</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="col-lg-5" style="border:1px solid transparent; display:flex; justify-content: flex-end;">
            <table>
                <thead>
                    <tr>
                        <th style="font-size: 11px;">Usia</th>
                        <th style="padding-left:5px; padding-right:5px; font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->usia}} Tahun</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="col-lg-12" style="padding-top: 20px;">
            <table class="table">
                <thead>
                    <tr style="text-align: center;">
                        <th>No.</th>
                        <th>Jenis Pemeriksaan</th>
                        <th>Petugas (TTD)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td>DARAH</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">2</td>
                        <td>URINE</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">3</td>
                        <td>RONTGENT</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">4</td>
                        <td>EKG</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">5</td>
                        <td>SCREENING COV-19</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">6</td>
                        <td>LAIN-LAIN</td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
                <thead>
                    <tr style="text-align: center;">
                        <th>No</th>
                        <th>PEMERIKSAAN GLUKOSA</th>
                        <th>JAM</th>
                        <th>PETUGAS (TTD)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">1</td>
                        <td>GLUKOSA PUASA</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td style="text-align: center;">2</td>
                        <td>GLUKOSA 2 JAM PP</td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-lg-12">
            <p>Setelah pengambilan sempel glukosa puasa, pasien diharuskan makan dengan porsi</br>seperti biasa. Puasa 2 Jam terhitung setelah selesai makan</p>
        </div>
        <div class="col-lg-8">
            <p>Selama puasa TIDAK DIPERKENANKAN : <br>- Melakukan aktifitas fisik berlebihan</br>- Minum dan makan, kecuali air putih</br>- Merokok</p>
        </div>
        <div class="col-lg-4">
            <div style="border: 1px solid; height:120px;">
                <div style="border: 1px solid; text-align: center;">
                    <p>VERIFIKATOR</p>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        window.print();
    });
</script>

</html>