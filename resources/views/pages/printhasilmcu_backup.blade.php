<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil MCU</title>
    <link href="{{ asset('app-assets/css/bootstrap.css') }}" rel="stylesheet" crossorigin="anonymous">
    <style>
        @media print {
            .pagebreak {
                page-break-before: always;
                padding-top: 20px;
            }

            footer {
                position: fixed;
                bottom: 50px;
                margin-left: 100px;
                margin-right: 100px;
                font-style: italic;
            }

            header {
                position: fixed;
                top: 50px;
                margin-bottom: 300px;
            }

            .content_row {
                width: 950px;
                margin-left: 100px;
                margin-right: 100px;
            }

            .content_row:after {
                content: "";
                display: table;
                clear: both;
            }

            /* page-break-after works, as well */
        }

        @page {
            size: auto;
            margin: 0mm;
        }

        * {
            font-family: 'Segoe UI', 'sans-serif';
        }
    </style>
</head>

<body onload="window.print()" style="padding-left: 20px; padding-right: 20px;">
    <section class="page_content">
        <div style="position: relative; top:300px; display:'flex'; flex-direction:'row'; left:250px;font-family: 'Segoe UI', sans-serif;">
            <div>
                <h2 style="font-size:35px;font-weight: bold; display:flex; align-items: center;">
                    <div>
                        GENERAL REPORTS<br><br>
                        <span style="font-size: 25px;">{{$pendaftaran->pasien}}<br>{{$pendaftaran->norm.' | '.$pendaftaran->perujuk}}</span>
                    </div>
                    @if($pendaftaran->foto == null || $pendaftaran->foto == '')
                    <img src="{{asset('images/null_user.png')}}" alt="" style="width: 20%; position:absolute; right:400px;">
                    @else
                    <img src="{{asset('fotopasien/'.$pendaftaran->foto)}}" alt="" style="width: 10%; margin-left:10px">
                    @endif
                </h2>
            </div>
        </div>
        <div style="position:relative; bottom:-600px; left:100px;">
            <table style="font-family: 'Segoe UI', 'sans-serif'; font-size: 25px;">
                <tr style="line-height: 40px;">
                    <td>Nama Lengkap</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 40px;">
                    <td>Perusahaan</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
                <tr style="line-height: 40px;">
                    <td>Usia</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>@if($pendaftaran->usia!=''){{$pendaftaran->usia.' Tahun'}}@endif</td>
                </tr>
                <tr style="line-height: 40px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
                <tr style="line-height: 40px;">
                    <td>No. Lab</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 40px;">
                    <td>Tgl MCU</td>
                    <td style="padding: 0px 20px 0px 20px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
            </table>
        </div>
        <div>
            <p style="position:absolute; bottom:100px; width:950px; border: 2px solid; padding-left:20px; height:300px; margin-left:100px; margin-right:100px;">Notes : </p>
        </div>
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top: 70px;">
            <div style="width: 50%; float:left;">
                <table>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Nama</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->pasien}}</td>
                    </tr>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Usia</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->usia}} Tahun</td>
                    </tr>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Jenis Kelamin</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if($pendaftaran->jk == 'L')
                            {{'Laki-Laki'}}
                            @elseif($pendaftaran->jk == 'P')
                            {{'Perempuan'}}
                            @endif
                        </td>
                    </tr>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Jabatan / Bagian</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->bagian}}</td>
                    </tr>
                </table>
            </div>
            <div style="width: 50%; float:left;">
                <table>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>No. Lab</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->norm}}</td>
                    </tr>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Tanggal MCU</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                    </tr>
                    <tr style="line-height: 35px; font-size:20px;">
                        <td>Perusahaan</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->perujuk}}</td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="content_row" style="margin-top: 20px;">
            <p style="border: 2px solid; padding:10px 20px 10px 20px; font-weight: bolder;">I. Anamnesa</p>
            <table style="margin-left: 35px;">
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Keluhan Sekarang</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($keterangan as $ket)
                        @if(stripos($ket->nama_grup, 'keluhan sekarang') !== false)
                        {{$ket->keterangan}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Riwayat Penyakit</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($keterangan as $ket)
                        @if(stripos($ket->nama_grup, 'riwayat penyakit') !== false)
                        {{$ket->keterangan}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td colspan="3">Kebiasaan</td>
                </tr>
            </table>
            <table style="margin-left: 45px;">
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Minum Alkohol</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($anamnesa as $anam)
                        @if(stripos($anam->nama_hasil, 'konsumsi akohol') !== false)
                        {{$anam->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Merokok</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($anamnesa as $anam)
                        @if($anam->nama_hasil == 'Merokok')
                        @if($anam->nilai_hasil == 'Ya')
                        @foreach($anamnesa as $ana)
                        @if($ana->nama_hasil == 'Merokok Sejak')
                        {{$anam->nilai_hasil.', '.$ana->nilai_hasil}}
                        @endif
                        @endforeach
                        @else
                        {{$anam->nilai_hasil}}
                        @endif
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Olah Raga</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($anamnesa as $anam)
                        @if($anam->nama_hasil == 'Olahraga')
                        @if($anam->nilai_hasil == 'Ya')
                        @foreach($anamnesa as $ana)
                        @if($ana->nama_hasil == 'Jenis Olahraga')
                        {{$anam->nilai_hasil.', '.$ana->nilai_hasil}}
                        @endif
                        @endforeach
                        @else
                        {{$anam->nilai_hasil}}
                        @endif
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Konsumsi Obat</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($anamnesa as $anam)
                        @if(stripos($anam->nama_hasil, 'konsumsi obat') !== false)
                        {{$anam->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
            </table>
        </div>
        <div class="content_row">
            <p style="border: 2px solid; margin-top:20px; padding:10px 20px 10px 20px; font-weight: bolder;">II. Pemeriksaan Fisik</p>
            <table style="margin-left: 45px;">
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Body Mass Index</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'kesimpulan bmi') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'saran berdasarkan bmi') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Tanda Vital</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'kesimpulan ttv') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'saran berdasarkan ttv') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Visus Mata</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'kesimpulan visus') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'saran visus') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Buta Warna</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if($fis->nama_hasil == 'Buta Warna')
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if($fis->nama_hasil == 'Saran Buta Warna')
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;">Pemeriksaan Organ</td>
                    <td style="padding: 3px 20px 3px 20px;"> : </td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'kesimpulan pemeriksaan organ') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
                <tr style="line-height:50px">
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;"></td>
                    <td style="padding: 3px 0px 3px 0px;">
                        @foreach($fisik as $fis)
                        @if(stripos($fis->nama_hasil, 'saran berdasarkan pemeriksaan organ') !== false)
                        {{$fis->nilai_hasil}}
                        @endif
                        @endforeach
                    </td>
                </tr>
            </table>
        </div>
    </section>
    <footer>
        Printed by : Dea Cita R. | Validation by : Sofia Nilawati Sandira | QC by : Dinda S.
    </footer>

    <!-- <header style="width: 950px;">
            <div style="width: 50%; float:left">
                <table>
                    <tr>
                        <td>Nama</td>
                        <td> : </td>
                        <td>{{$pendaftaran->pasien}}</td>
                    </tr>
                </table>
            </div>
            <div style="width: 50%; float:left">
                <table>
                    <tr>
                        <td>No. Lab</td>
                        <td> : </td>
                        <td>{{$pendaftaran->norm}}</td>
                    </tr>
                </table>
            </div>
        </header> -->
    <div class="pagebreak"></div>
    <div class="content_row" style="margin-top: 70px;">
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Nama</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Usia</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->usia}} Tahun</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jenis Kelamin</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>
                        @if($pendaftaran->jk == 'L')
                        {{'Laki-Laki'}}
                        @elseif($pendaftaran->jk == 'P')
                        {{'Perempuan'}}
                        @endif
                    </td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
            </table>
        </div>
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>No. Lab</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Tanggal MCU</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Perusahaan</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="content_row">
        <p style="border: 2px solid;margin-top:20px; padding:10px 20px 10px 20px; font-weight: bolder;">III. Laboratorium</p>
        <table style="margin-left: 45px;">
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Hematologi</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'hematologi')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'hematologi')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <!-- <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Fungsi Hati</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'kimia')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'kimia')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Fungsi Ginjal</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'kimia')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'kimia')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Glukosa Darah</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Lemak Darah</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr> -->
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;">Urine</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'urine')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height:50px;">
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'urine')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
    </div>
    <div class="content_row">
        <table style="width: 100%; margin-top:20px; border-collapse:collapse">
            <thead>
                <tr style="text-align: center;border: 1px solid black;">
                    <th colspan="2" style="border: 1px solid black; padding:10px;">KESIMPULAN</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border: 1px solid black;">
                    <td style="width:30%; text-align:center;border: 1px solid black; padding:10px;">FITNESS STATUS</td>
                    <td style="text-align: center;border: 1px solid black; padding:10px;">DESKRIPSI</td>
                </tr>
                <tr style="border: 1px solid black;">
                    <td style="text-align: center;border: 1px solid black; padding:10px;">FIT WITH NOTE</td>
                    <td style="border: 1px solid black; padding:10px;"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <!-- <div class="pagebreak">
        <p style="border: 2px solid; padding:10px 20px 10px 20px; font-weight: bolder;">IV. Rontgen</p>
        <table style="padding-left: 45px;">
            <tr>
                <td style="padding: 3px 0px 3px 0px;">Thorax</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'rontgen')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'rontgen')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
        <p style="border: 2px solid; margin-top:20px;padding:10px 20px 10px 20px; font-weight: bolder;">V. Cardio Vascular</p>
        <table style="padding-left: 45px;">
            <tr>
                <td style="padding: 3px 0px 3px 0px;">EKG</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->kesimpulan == '')
                    {{ '-' }}
                    @else
                    {{ $ks->kesimpulan }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;"></td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($kesimpulansaran as $ks)
                    @if($ks->jenis_layanan == 'ekg')
                    @if($ks->saran == '')
                    {{ '-' }}
                    @else
                    {{ $ks->saran }}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
        <div style="border: 1px solid; width: 100%; margin-top:20px"></div> -->
    <!-- </div> -->
    <div class="pagebreak"></div>
    <div class="content_row" style="margin-top: 70px;">
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Nama</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Usia</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->usia}} Tahun</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jenis Kelamin</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>
                        @if($pendaftaran->jk == 'L')
                        {{'Laki-Laki'}}
                        @elseif($pendaftaran->jk == 'P')
                        {{'Perempuan'}}
                        @endif
                    </td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
            </table>
        </div>
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>No. Lab</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Tanggal MCU</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Perusahaan</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="content_row" style="margin-top: 10px;">
        <p style="border: 2px solid; text-align: center;padding: 15px 0px 15px 0px; font-weight: bolder;">ANAMNESA</p>
        <p style="padding-left: 20px; font-weight: bold;">I. Riwayat Penyakit Keluarga</p>
        <table style="margin-left: 25px;">
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;"> - </td>
                <td style="padding: 3px 0px 3px 0px;">Bapak</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    <?php
                    foreach ($anamnesa as $anam) {
                        if (stripos($anam->nama_hasil, 'riwayat penyakit bapak') !== false) {
                            echo $anam->nilai_hasil;
                            break;
                        }
                    }
                    ?>
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;"> - </td>
                <td style="padding: 3px 0px 3px 0px;">Ibu</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    <?php
                    foreach ($anamnesa as $anam) {
                        if (stripos($anam->nama_hasil, 'riwayat penyakit ibu') !== false) {
                            echo $anam->nilai_hasil;
                            break;
                        }
                    }
                    ?>
                </td>
            </tr>
        </table>
        <p style="padding-left: 20px; margin-top:20px; font-weight: bold;">II. Riwayat Penyakit Dahulu</p>
        <?php
        $countrpd = 0;
        $rpd = [];
        foreach ($anamnesa as $anam) {
            if (stripos($anam->grup_hasil, 'riwayat penyakit dahulu') !== false) {
                array_push($rpd, $anam);
                $countrpd++;
            }
        }
        ?>
        <div class="row">
            <div class="col-6">
                <table style="margin-left: 25px;">
                    @for($i=0; $i < sizeof($rpd)/2; $i++) <tr style="line-height: 40px;">
                        <td style="padding: 3px 0px 3px 0px;">{{$rpd[$i]->nama_hasil}}</td>
                        <td style="padding: 3px 20px 3px 20px;"> : </td>
                        <td style="padding: 3px 0px 3px 0px;">{{$rpd[$i]->nilai_hasil}}</td>
                        </tr>
                        <?php $countrpd++; ?>
                        @endfor
                </table>
            </div>
            <div class="col-6">
                <table>
                    @for($i=sizeof($rpd)/2; $i < sizeof($rpd); $i++) <tr style="line-height: 40px;">
                        <td style="padding: 3px 0px 3px 0px;">{{$rpd[$i]->nama_hasil}}</td>
                        <td style="padding: 3px 20px 3px 20px;"> : </td>
                        <td style="padding: 3px 0px 3px 0px;">{{$rpd[$i]->nilai_hasil}}</td>
                        </tr>
                        <?php $countrpd++; ?>
                        @endfor
                </table>
            </div>
        </div>
        <p style="padding-left: 20px; margin-top:20px; font-weight: bold;">III. Keluhan Sekarang</p>
        <table style="margin-left: 25px;">
            <tr style="line-height: 40px;">
                <td>Keluhan saat ini</td>
                <td style="padding: 0px 20px 0px 20px;"> : </td>
                <td>
                    <?php
                    foreach ($anamnesa as $anam) {
                        if (stripos($anam->grup_hasil, 'keluhan sekarang') !== false) {
                            echo $anam->nilai_hasil;
                            break;
                        }
                    }
                    ?>
                </td>
            </tr>
        </table>
        <p style="padding-left: 20px; margin-top:20px; font-weight: bold;">IV. Riwayat Kebiasaan</p>
        <table style="margin-left: 25px;">
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">-</td>
                <td style="padding: 3px 0px 3px 0px;">Minum Alkohol</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($anamnesa as $anam)
                    @if(stripos($anam->nama_hasil, 'konsumsi akohol') !== false)
                    {{$anam->nilai_hasil}}
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">-</td>
                <td style="padding: 3px 0px 3px 0px;">Merokok</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($anamnesa as $anam)
                    @if($anam->nama_hasil == 'Merokok')
                    @if($anam->nilai_hasil == 'Ya')
                    @foreach($anamnesa as $ana)
                    @if($ana->nama_hasil == 'Merokok Sejak')
                    {{$anam->nilai_hasil.', '.$ana->nilai_hasil}}
                    @endif
                    @endforeach
                    @else
                    {{$anam->nilai_hasil}}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">-</td>
                <td style="padding: 3px 0px 3px 0px;">Olah Raga</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($anamnesa as $anam)
                    @if($anam->nama_hasil == 'Olahraga')
                    @if($anam->nilai_hasil == 'Ya')
                    @foreach($anamnesa as $ana)
                    @if($ana->nama_hasil == 'Jenis Olahraga')
                    {{$anam->nilai_hasil.', '.$ana->nilai_hasil}}
                    @endif
                    @endforeach
                    @else
                    {{$anam->nilai_hasil}}
                    @endif
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">-</td>
                <td style="padding: 3px 0px 3px 0px;">Konsumsi Obat</td>
                <td style="padding: 3px 20px 3px 20px;"> : </td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($anamnesa as $anam)
                    @if(stripos($anam->nama_hasil, 'konsumsi obat') !== false)
                    {{$anam->nilai_hasil}}
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
    </div>
    <div class="pagebreak"></div>
    <div class="content_row" style="margin-top: 70px;">
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Nama</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Usia</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->usia}} Tahun</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jenis Kelamin</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>
                        @if($pendaftaran->jk == 'L')
                        {{'Laki-Laki'}}
                        @elseif($pendaftaran->jk == 'P')
                        {{'Perempuan'}}
                        @endif
                    </td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
            </table>
        </div>
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>No. Lab</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Tanggal MCU</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Perusahaan</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="content_row" style="margin-top:10px">
        <p style="border: 2px solid; text-align: center;padding: 15px 0px 15px 0px; font-weight: bolder;">PEMERIKSAAN FISIK</p>
        <p>Tanda Vital / Umum</p>
        <table style="margin-left: 45px;">
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">Tinggi Berat Badan</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Tinggi Badan')
                    {{$fis->nilai_hasil}}
                    @endif
                    @if($fis->nama_hasil == 'Berat Badan')
                    {{' / '.$fis->nilai_hasil}}
                    @endif
                    @if($fis->nama_hasil == 'BMI (Adult Asians)')
                    {{'(BMI: '.$fis->nilai_hasil.')'}}
                    @break
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan BMI</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Kesimpulan BMI')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">Tekanan Darah, Denyut</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Tensimeter')
                    {{ $fis->nilai_hasil }}
                    @endif
                    @if($fis->nama_hasil == 'Denyut Nadi')
                    {{ ' | '.$fis->nilai_hasil }}
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">Suhu</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Suhu ')
                    {{ $fis->nilai_hasil }}
                    @break
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan Tanda Vital</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Kesimpulan TTV')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
        <p>Mata</p>
        <table style="margin-left: 45px;">
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">Buta Warna</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Fisik Mata')
                    {{ $fis->nilai_hasil }}
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">Visus Mata</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Visus OD')
                    {{ $fis->nilai_hasil }}
                    @endif
                    @if($fis->nama_hasil == 'Visus OS')
                    {{ ' | '.$fis->nilai_hasil }}
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan Buta Warna</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Buta Warna')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan Tanda Vital</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Kesimpulan TTV')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
        </table>
        <p>Organ Tubuh</p>
        @php $count = 1; $jmlorgan = 0; @endphp
        @foreach($fisik as $fis)
        @if($fis->grup_hasil == '7. Organ Tubuh')
        @php $jmlorgan++ @endphp
        @endif
        @endforeach
        <table style="margin-left: 45px;">
            @foreach($fisik as $fis)
            @if($count == 16)
            @break
            @endif
            @if($fis->grup_hasil == '7. Organ Tubuh')
            @if($fis->nama_hasil != 'Kesimpulan pemeriksaan organ' || $fis->nama_hasil != 'saran berdasarkan pemeriksaan organ')
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">{{$fis->nama_hasil}}</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    {{$fis->nilai_hasil}}
                </td>
            </tr>
            @php $count++; @endphp
            @else
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan Organ Tubuh</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Kesimpulan pemeriksaan organ')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
            @endif
            @endif
            @endforeach
        </table>
    </div>
    @if($jmlorgan > 15 )
    <div class="pagebreak"></div>
    <div class="content_row" style="margin-top: 70px;">
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Nama</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Usia</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->usia}} Tahun</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jenis Kelamin</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>
                        @if($pendaftaran->jk == 'L')
                        {{'Laki-Laki'}}
                        @elseif($pendaftaran->jk == 'P')
                        {{'Perempuan'}}
                        @endif
                    </td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
            </table>
        </div>
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>No. Lab</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Tanggal MCU</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Perusahaan</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="content_row" style="margin-top: 10px;">
        @php $count = 0; @endphp
        <table style="margin-left: 45px;">
            @foreach($fisik as $fis)
            @if($fis->grup_hasil == '7. Organ Tubuh')
            @if($fis->nama_hasil != 'Kesimpulan pemeriksaan organ' && $fis->nama_hasil != 'saran berdasarkan pemeriksaan organ')
            @if($count > 15)
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px;">{{$fis->nama_hasil}}</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    {{$fis->nilai_hasil}}
                </td>
            </tr>
            @endif
            @php $count++; @endphp
            @else
            @if($count > 15)
            @if($fis->nama_hasil == 'Kesimpulan pemeriksaan organ')
            <tr style="line-height: 40px;">
                <td style="padding: 3px 0px 3px 0px; text-align: right; font-weight: bold;">Kesimpulan Organ Tubuh</td>
                <td style="padding: 3px 20px 3px 20px;">:</td>
                <td style="padding: 3px 0px 3px 0px;">
                    @foreach($fisik as $fis)
                    @if($fis->nama_hasil == 'Kesimpulan pemeriksaan organ')
                    {{$fis->nilai_hasil}}
                    @break;
                    @endif
                    @endforeach
                </td>
            </tr>
            @endif
            @endif
            @endif
            @endif
            @endforeach
        </table>
    </div>
    @endif
    @foreach($grup as $g)
    <div class="pagebreak"></div>
    <div class="content_row" style="margin-top: 70px;">
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Nama</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->pasien}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Usia</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->usia}} Tahun</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jenis Kelamin</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>
                        @if($pendaftaran->jk == 'L')
                        {{'Laki-Laki'}}
                        @elseif($pendaftaran->jk == 'P')
                        {{'Perempuan'}}
                        @endif
                    </td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Jabatan / Bagian</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->bagian}}</td>
                </tr>
            </table>
        </div>
        <div style="width: 50%; float:left;">
            <table>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>No. Lab</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->norm}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Tanggal MCU</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                </tr>
                <tr style="line-height: 35px; font-size:20px;">
                    <td>Perusahaan</td>
                    <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                    <td>{{$pendaftaran->perujuk}}</td>
                </tr>
            </table>
        </div>
    </div>
    <div class="content_row" style="margin-top:30px">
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
                            } else if ($h->jenis == "Positif Negatif") {
                                if ($h->nilai_hasil != $h->np) {
                                    echo "*";
                                }
                            } else if ($h->jenis == "Normal") {
                                if ($h->nilai_hasil > $h->normal) {
                                    echo "*";
                                }
                            }
                        } else {
                            echo '*';
                        }
                        ?>
                    </td>
                    <td style="text-align: center; width:40%">{{$h->nilai_rujukan}}</td>
                </tr>
                @endif
                @endif
                @endforeach
                <?php $k = ''; ?>
                @if(sizeof($keterangan) > 0)
                @for($i=0; $i < sizeof($keterangan); $i++) @if($g->grup_hasil == $keterangan[$i]['nama_grup'])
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
                    @endif
            </tbody>
        </table>
    </div>
    @endforeach
</body>

</html>