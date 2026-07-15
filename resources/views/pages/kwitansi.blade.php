<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi</title>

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
        <div class="col-lg-7" style="border:1px solid transparent; padding-top:3px">
            @if(isset($header))
            <h6>{{ $header->nama}}</h6>
            <h6>{{ $header->alamat}}</h6>
            <h6>Telp: {{$header->telp}}</h6>
            @endif
        </div>
        <div class="col-lg-5" style="border:1px solid transparent; display:flex; justify-content: flex-end;">
            <table>
                <thead>
                    <tr>
                        <th>No. Reg</th>
                        <th style="padding-left:5px; padding-right:5px;"> : </th>
                        <th>{{$d->noreg}}</th>
                    </tr>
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
            <h3>NOTA PEMBAYARAN</h3>
        </div>
        <div class="col-lg-7">
            <table>
                <thead>
                    <tr>
                        <th style="font-size: 11px;">Nama Pasien</th>
                        <th style="font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->pasien}} ({{$d->jk}})</th>
                    </tr>
                    <tr>
                        <th style="font-size: 11px;">Alamat</th>
                        <th style="font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->alamat}}</th>
                    </tr>
                    <tr>
                        <th style="font-size: 11px;">Pengirim</th>
                        <th style="font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->perujuk[0]->nama}}</th>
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
                    <tr>
                        <th style="font-size: 11px;">No. Telp</th>
                        <th style="padding-left:5px; padding-right:5px; font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">{{$d->telp}}</th>
                    </tr>
                    <tr>
                        <th style="font-size: 11px;">Jenis Bayar</th>
                        <th style="padding-left:5px; padding-right:5px; font-size: 11px;"> : </th>
                        <th style="font-size: 11px;">Tunai</th>
                    </tr>
                </thead>
            </table>
        </div>
        <div class="col-lg-12" style="padding-top: 20px;">
            <table class="table">
                <thead>
                    <tr>
                        <th style="text-align: center;" colspan="4">DAFTAR PEMERIKSAAN / TINDAKAN</th>
                    </tr>
                    <tr style="text-align: center;">
                        <th>No.</th>
                        <th colspan="2">Pemeriksaan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    @foreach($d->pemeriksaan as $p)
                    <tr>
                        <td style="text-align: center;">{{$no++}}</td>
                        <td colspan="2">{{$p->layanan}}</td>
                        <td style="text-align: right;">Rp. {{ number_format($p->sub, 0, ',','.')}}</td>
                    </tr>
                    @endforeach
                </tbody>
                <?php $bayar = 0; ?>
                @foreach($d->pembayaran as $b)
                <?php $bayar += $b->nilai ?>
                @endforeach
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right;">Jumlah Tagihan</td>
                        <td style="text-align: right;">Rp. {{number_format($d->total, 0, ',','.')}}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right;">Pembayaran</td>
                        <td style="text-align: right;">Rp. {{number_format($bayar, 0, ',','.')}}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align: right;">Kurang Bayar</td>
                        <td style="text-align: right;">Rp. {{number_format($d->total-$bayar, 0, ',','.')}}</td>
                    </tr>
                    <tr>
                        <td colspan="4" style="text-align: center; background-color: #DEDEDE;">{{$d->status}}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <div class="col-lg-7">
            <p>Terima Kasih Telah Mempercayakan</br>Layanan Pemeriksaan Kepada Kami</p>
            <p style="font-weight: bold;">HARAP SIMPAN BUKTI PEMBAYARAN</p>
        </div>
        <div class="col-lg-5">
            <p style="text-transform: capitalize;">@if(isset($header)){{ $header->kota }}@endif, <span id="tgl"></span></p>
            <div style="border: 1px solid; margin-top: 50px;"></div>
        </div>
    </div>
    @endforeach
</body>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        var tgl = '{{ $data[0]->tanggal }}';
        var tgl_splt = tgl.split('-');
        console.log(tgl_splt);
        $('#tgl').html(tgl_splt[2] + ' ' + convertBulan(tgl_splt[1]) + ' ' + tgl_splt[0]);
        window.print();
    });

    function convertBulan(param) {
        switch (param) {
            case '01':
                return 'Januari';
                break;
            case '02':
                return 'Februari';
                break;
            case '03':
                return 'Maret';
                break;
            case '04':
                return 'April';
                break;
            case '05':
                return 'Mei';
                break;
            case '06':
                return 'Juni';
                break;
            case '07':
                return 'Juli';
                break;
            case '08':
                return 'Agustus';
                break;
            case '09':
                return 'September';
                break;
            case '10':
                return 'Oktober';
                break;
            case '11':
                return 'November';
                break;
            case '12':
                return 'Desember';
                break;
            default:
                return 'Bulan tidak valid';
                break;
        }
    }
</script>

</html>