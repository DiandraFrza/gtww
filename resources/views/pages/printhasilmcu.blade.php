<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil MCU</title>
    <link href="{{ asset('app-assets/css/bootstrap.css') }}" rel="stylesheet" crossorigin="anonymous">
    <style>
        .pagebreak {
            page-break-before: always;
            padding-top: 0px;
        }

        * {
            font-family: 'Segoe UI', 'sans-serif';
        }

        .row:after {
            content: "";
            display: table;
            clear: both;
        }

        @page {
            size: A4;
            margin-top: 230px;
            margin-bottom: 50px;
        }

        header {
            position: fixed;
            top: -250px;
            height: 100px;
            left: 27px;
	        width:100%;
            color: #111;
            line-height: 25px;
        }

        footer {
            position: fixed;
            bottom: -45px;
            height: 50px; width:100%;
            color: #111;
            text-align: center;
            line-height: 25px;
        }
        
    </style>
</head>

<body style="padding-left: 20px; padding-right: 20px; background-color: #fff; color:#111;">
    <footer>
        <div class="row" style="width:100%; margin-left: 0;">
            <table style="border-collapse: collapse; font-size:13px; margin-left:auto; margin-right:auto;">
                <tr>
                    <td style="border-right: 2px solid; padding-right:10px; vertical-align:middle;">
                        <span style="font-style:italic;">Printed by : </span>
                        @if(isset($printed_by)) {{$printed_by->nama}} @endif
                    </td>
                    <td style="border-right: 2px solid; padding-left: 10px; padding-right:10px; vertical-align:middle;">
                        <span style="font-style:italic;">Validation by : </span>
                        @if(isset($validation)) {{$validation->nama}} @endif
                    </td>
                    <td style="padding-left: 10px; vertical-align:middle;">
                        <span style="font-style:italic;">QC by : </span>
                        @if(isset($qc)) {{$qc->nama}} @endif
                    </td>
                </tr>
            </table>
        </div>
    </footer>
    <div>
        <div style="padding-left: 250px; padding-top: 10px;">
            <p style="font-size:22px;font-weight: bold; display:flex; align-items: center;">
                @if($pendaftaran->foto == null || $pendaftaran->foto == '')
                <img src="{{asset('images/null_user.png')}}" alt="" style="width: 20%; position:absolute; left:110px; top:10px;">
                @else
                <img src="{{asset('fotopasien/'.$pendaftaran->foto)}}" alt="" style="width: 20%; position:absolute; left:110px; top:10px;">
                @endif
            <div>
                <span style="font-size: 22px; font-weight:bold;">GENERAL REPORTS</span><br><br>
                <span style="font-size: 18px; font-weight:bold;">{{$pendaftaran->pasien}}</span><span><br>{{$pendaftaran->norm.' | '.$pendaftaran->perusahaan}}<br><br>Paket pemeriksaan : {{$pendaftaran->paket}}</span>
            </div>
            </p>
        </div>
    </div>
    <div style="padding-top: 130px; padding-left: 100px;">
        <table style="font-family: 'Segoe UI', 'sans-serif'; font-size: 14px;">
            <tr style="line-height: 40px;">
                <td>Nama Lengkap</td>
                <td style="padding: 0px 20px 0px 20px;"> : </td>
                <td>{{$pendaftaran->pasien}}</td>
            </tr>
            <tr style="line-height: 40px;">
                <td>Perusahaan</td>
                <td style="padding: 0px 20px 0px 20px;"> : </td>
                <td>{{$pendaftaran->perusahaan}}</td>
            </tr>
            <tr style="line-height: 40px;">
                <td>Usia</td>
                <td style="padding: 0px 20px 0px 20px;"> : </td>
                <td>@if($pendaftaran->usia!=''){{$pendaftaran->usia.' Tahun'}}@endif | {{ date('d/m/Y', strtotime($pendaftaran->tanggal_lahir)) }}</td>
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
        <p style="position:absolute; bottom:50px; width:450px; border: 2px solid; padding-left:20px; height:200px; margin-left:100px; margin-right:50px; margin-top:50px;">Notes : </p>
    </div>
    <div class="pagebreak"></div>
    <header>
        <div class="row" style="margin-top: 70px;">
            <div style="width: 50%; float:left;">
                <table>
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>Nama</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->pasien}}</td>
                    </tr>
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>Usia</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->usia}} Tahun</td>
                    </tr>
                    <tr style="line-height: 25px; font-size:14px;">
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
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>Jabatan / Bagian</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->bagian}}</td>
                    </tr>
                </table>
            </div>
            <div style="width: 50%; float:right;">
                <table>
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>No. Lab</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->norm}}</td>
                    </tr>
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>Tanggal MCU</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{ date('d-m-Y', strtotime($pendaftaran->tanggal))}}</td>
                    </tr>
                    <tr style="line-height: 25px; font-size:14px;">
                        <td>Perusahaan</td>
                        <td style="padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>{{$pendaftaran->perusahaan}}</td>
                    </tr>
                </table>
            </div>
            <?php
            $anamnesa = [];
            $pemeriksaan_fisik = [];
            foreach ($data_pemeriksaan as $dp) {
                if (strpos(strtolower($dp->layanan), 'anamnesa') !== false) {
                    $anamnesa = $dp;
                }
                if (strpos(strtolower($dp->layanan), 'pemeriksaan fisik') !== false) {
                    $pemeriksaan_fisik = $dp;
                }
            }
            ?>
        </div>
    </header>
    <main>
        <div class="row">
            <div style="width:100%;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">I. Anamnesa</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse: collapse; font-size: 14px;">
                    <tr style="line-height: 25px;">
                        <td>Keluhan Sekarang</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if(isset($anamnesa->hpfisik))
                            <?php
                            foreach ($anamnesa->hpfisik as $hp_fisik) {
                                if (strpos(strtolower($hp_fisik->nama_hasil), 'keluhan sekarang') !== false) {
                                    echo $hp_fisik->nilai_hasil;
                                }
                            }
                            ?>
                            @endif
                        </td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td>Riwayat Penyakit</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>Terlampir</td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td>Kebiasaan</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"></td>
                        <td></td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td style="padding-left:15px;">Minum Alkohol</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if(isset($anamnesa->hpfisik))
                            <?php
                            foreach ($anamnesa->hpfisik as $hp_fisik) {
                                if (strpos(strtolower($hp_fisik->nama_hasil), 'konsumsi akohol') !== false) {
                                    echo $hp_fisik->nilai_hasil;
                                }
                            }
                            ?>
                            @endif
                        </td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td style="padding-left:15px;">Merokok</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if(isset($anamnesa->hpfisik))
                            <?php
                            foreach ($anamnesa->hpfisik as $hp_fisik) {
                                if (strtolower($hp_fisik->nama_hasil) == 'merokok') {
                                    echo $hp_fisik->nilai_hasil;
                                }
                            }
                            ?>
                            @endif
                        </td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td style="padding-left:15px;">Olahraga</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if(isset($anamnesa->hpfisik))
                            <?php
                            foreach ($anamnesa->hpfisik as $hp_fisik) {
                                if (strtolower($hp_fisik->nama_hasil) == 'olahraga') {
                                    echo $hp_fisik->nilai_hasil;
                                }
                            }
                            ?>
                            @endif
                        </td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td style="padding-left:15px;">Konsumsi Obat</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @if(isset($anamnesa->hpfisik))
                            <?php
                            foreach ($anamnesa->hpfisik as $hp_fisik) {
                                if (strpos(strtolower($hp_fisik->nama_hasil), 'konsumsi obat') !== false) {
                                    echo $hp_fisik->nilai_hasil;
                                }
                            }
                            ?>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="row">
            <div style="width:100%; padding-top:20px;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">II. Pemeriksaan Fisik</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                @if(isset($pemeriksaan_fisik->hpfisik))
                <table style="border-collapse: collapse; font-size: 14px;">
                    @foreach ($pemeriksaan_fisik->hpfisik as $pfh)
                    @if($pfh->has_kesimpulan_saran == 1)
                    <tr style="line-height: 25px;">
                        <td>{{$pfh->nama_hasil}}</td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @foreach($ks_hasil as $ksh)
                            @if($ksh->nama_hasil == $pfh->nama_hasil)
                            {{$ksh->kesimpulan}}
                            @endif
                            @endforeach
                        </td>
                    </tr>
                    <tr style="line-height: 25px;">
                        <td></td>
                        <td style="text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                        <td>
                            @foreach($ks_hasil as $ksh)
                            @if($ksh->nama_hasil == $pfh->nama_hasil)
                            {{$ksh->saran}}
                            @endif
                            @endforeach
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </table>
                @endif
            </div>
        </div>
        <div class="pagebreak"></div>
        <?php
        $laboratorium = [];
        $radiologi = [];
        $elektromedis = [];
        $ekg = [];
        foreach ($data_pemeriksaan as $dp) {
            if (strpos(strtolower($dp->layanan), 'anamnesa') === false && strpos(strtolower($dp->layanan), 'pemeriksaan fisik') === false) {
                if (strtolower($dp->jenis) == 'laboratorium') {
                    array_push($laboratorium, $dp);
                } else if (strtolower($dp->jenis) == 'radiologi') {
                    array_push($radiologi, $dp);
                } else if (strtolower($dp->jenis) == 'elektromedis') {
                    if (strpos(strtolower($dp->layanan), 'ekg') === false) {
                        array_push($elektromedis, $dp);
                    } else {
                        array_push($ekg, $dp);
                    }
                }
            }
        }
        ?>
        <div class="row">
            <div style="width:100%; padding-top:20px;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">III. Laboratorium</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse:collapse; font-size:14px;">
                    <?php
                    foreach ($laboratorium as $lab) {
                    ?>
                        <tr style="line-height: 25px;">
                            <td style="vertical-align: top;">{{$lab->layanan}}</td>
                            <td style="vertical-align:top; text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                            <td>
                                <?php
                                foreach ($kesimpulan_saran as $ks) {
                                    if ($ks->jenis_layanan == $lab->layanan) {
                                        echo $ks->kesimpulan . '<br>' . $ks->saran;
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <div class="pagebreak"></div>
        <div class="row">
            <div style="width:100%; padding-top:20px;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">IV. Rontgen</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse:collapse; font-size:14px;">
                    <?php
                    foreach ($radiologi as $rad) {
                    ?>
                        <tr style="line-height: 25px;">
                            <td style="vertical-align: top;">{{$rad->layanan}}</td>
                            <td style="vertical-align:top; text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                            <td>
                                <?php
                                foreach ($kesimpulan_saran as $ks) {
                                    if ($ks->jenis_layanan == $rad->layanan) {
                                        echo $ks->kesimpulan . '<br>' . $ks->saran;
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <div class="row">
            <div style="width:100%; padding-top:20px;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">V. Cardio Vascular</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse:collapse; font-size:14px;">
                    <?php
                    foreach ($ekg as $ekage) {
                    ?>
                        <tr style="line-height: 25px;">
                            <td style="vertical-align: top;">{{$ekage->layanan}}</td>
                            <td style="vertical-align:top; text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                            <td>
                                <?php
                                foreach ($kesimpulan_saran as $ks) {
                                    if ($ks->jenis_layanan == $ekage->layanan) {
                                        echo $ks->kesimpulan . '<br>' . $ks->saran;
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <div class="row">
            <div style="width:100%; padding-top:20px;">
                <p style="text-align: left; padding-left:15px; border:1px solid; font-size: 14px;">VI. Elektromedis</p>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse:collapse; font-size:14px;">
                    <?php
                    foreach ($elektromedis as $ele) {
                    ?>
                        <tr style="line-height: 25px;">
                            <td style="vertical-align: top;">{{$ele->layanan}}</td>
                            <td style="vertical-align:top; text-align: center; padding-left: 10px; padding-right: 10px;"> : </td>
                            <td>
                                <?php
                                foreach ($kesimpulan_saran as $ks) {
                                    if ($ks->jenis_layanan == $ele->layanan) {
                                        echo $ks->kesimpulan . '<br>' . $ks->saran;
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </table>
            </div>
        </div>
        <div class="row">
            <div style="width:100%;">
                <table style="border-collapse:collapse; font-size:14px; width:100%; margin-top:25px;">
                    <thead>
                        <tr>
                            <th colspan="2" style="font-size:14px; font-style: italic; border:1px solid; text-align: center; padding:5px;">KESIMPULAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="font-size:14px; border:1px solid; text-align: center; padding:5px;">FITNESS STATUS</td>
                            <td style="font-size:14px; border:1px solid; text-align: center; padding:5px;">DESKRIPSI</td>
                        </tr>
                        <tr>
                            <td style="font-size:14px; border:1px solid; text-align: center; padding:5px;">
                                {{$pendaftaran->kesimpulan_fitnes}}
                            </td>
                            <td style="font-size:14px; border:1px solid; text-align: center; padding:5px;">
                                {{$pendaftaran->saran_fitnes}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <div style="width:60%; float:left; padding-top:30px;">
                <p>&nbsp;</p>
            </div>
            <div style="width:40%; float:right; text-align: right; padding-top:30px;">
                <p>{{$mcu->kota}}, {{ date('d/m/Y') }}</p>
                @if(isset($ttd_pj))
                <img src="{{ URL::asset('ttd_dokter/'.$ttd_pj->ttd) }}" style="width: 150px; height:150px;">
                <p style="font-weight: bold; font-size: 14px; border-bottom:2px solid;">{{$ttd_pj->nama_dokter}}</p>
                <p style="margin-top: -18px; font-size: 14px;">Dokter Penanggung Jawab MCU.</p>
                @endif
            </div>
        </div>
        <div class="pagebreak"></div>
        <?php
        $penyakit_keluarga = [];
        $keluhan_sekarang = [];
        $penyakit_dahulu = [];
        $riwayat_kebiasaan = [];
        if (isset($anamnesa)) {
            if (isset($anamnesa->hpfisik)) {
                foreach ($anamnesa->hpfisik as $anam) {
                    if (strpos(strtolower($anam->nama_grup), 'riwayat penyakit') !== false && strpos(strtolower($anam->nama_grup), 'riwayat penyakit dahulu') === false) {
                        array_push($penyakit_keluarga, $anam);
                    } else if (strpos(strtolower($anam->nama_grup), 'keluhan sekarang') !== false) {
                        array_push($keluhan_sekarang, $anam);
                    } else if (strpos(strtolower($anam->nama_grup), 'penyakit dahulu') !== false) {
                        array_push($penyakit_dahulu, $anam);
                    } else if (strpos(strtolower($anam->nama_grup), 'riwayat kebiasaan') !== false) {
                        array_push($riwayat_kebiasaan, $anam);
                    }
                }
            }
        }
        ?>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">ANAMNESA</p>
            <p style="font-weight:bold; font-size: 14px; margin-top:-10px;">I. Riwayat Penyakit Keluarga</p>
            <div style="width: 100%; float:left;">
                <table style="font-size:14px; margin-top:-10px;">
                    <?php
                    foreach ($penyakit_keluarga as $pk) {
                    ?>
                        <tr style="line-height:25px">
                            <td style="padding: 3px 0px 3px 0px; width:18%;">{{$pk->nama_hasil}}</td>
                            <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                            <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                                {{$pk->nilai_hasil}}
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <p style="font-weight:bold; font-size: 14px; margin-top:-15px;">II. Riwayat Penyakit Dahulu</p>
            <div style="width: 50%; float:left;">
                <table style="font-size:14px; margin-top:-10px;">
                    <?php
                    for ($i = 0; $i < sizeof($penyakit_dahulu) / 2; $i++) {
                    ?>
                        <tr style="line-height:25px">
                            <td style="padding: 3px 0px 3px 0px; width:18%;">{{$penyakit_dahulu[$i]->nama_hasil}}</td>
                            <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                            <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                                {{$penyakit_dahulu[$i]->nilai_hasil}}
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <div style="width: 50%; float:left;">
                <table style="font-size:14px; margin-top:-10px;">
                    <?php
                    for ($i = sizeof($penyakit_dahulu) / 2; $i < sizeof($penyakit_dahulu); $i++) {
                    ?>
                        <tr style="line-height:25px">
                            <td style="padding: 3px 0px 3px 0px; width:18%;">{{$penyakit_dahulu[$i]->nama_hasil}}</td>
                            <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                            <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                                {{$penyakit_dahulu[$i]->nilai_hasil}}
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <p style="font-weight:bold; font-size: 14px; margin-top:-15px;">III. Keluhan Sekarang</p>
            <div style="width: 100%; float:left;">
                <table style="font-size:14px; margin-top:-10px;">
                    <?php
                    foreach ($keluhan_sekarang as $ks) {
                    ?>
                        <tr style="line-height:25px">
                            <td style="padding: 3px 0px 3px 0px; width:18%;">{{$ks->nama_hasil}}</td>
                            <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                            <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                                {{$ks->nilai_hasil}}
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
            <p style="font-weight:bold; font-size: 14px; margin-top:-15px;">IV. Riwayat Kebiasaan</p>
            <div style="width: 100%; float:left;">
                <table style="font-size:14px; margin-top:-10px;">
                    <?php
                    foreach ($riwayat_kebiasaan as $rk) {
                    ?>
                        <tr style="line-height:25px">
                            <td style="padding: 3px 0px 3px 0px; width:18%;">{{$rk->nama_hasil}}</td>
                            <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                            <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                                {{$rk->nilai_hasil}}
                            </td>
                        </tr>
                    <?php } ?>
                </table>
            </div>
        </div>
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">PEMERIKSAAN FISIK</p>
            <table style="font-size:14px; margin-top:-10px;">
                <tr style="line-height:25px">
                    <td>Tanda Vital / Umum</td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; width:18%; padding-left: 15px;">Tinggi Berat Badan</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        $bmi = '';
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                            foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                                if (strpos(strtolower($pf->nama_hasil), 'tinggi badan') !== false) {
                                    $bmi .= $pf->nilai_hasil . ' cm/';
                                } else if (strpos(strtolower($pf->nama_hasil), 'berat badan') !== false) {
                                    $bmi .= $pf->nilai_hasil . ' kg';
                                } else if (strpos(strtolower($pf->nama_hasil), 'bmi') !== false) {
                                    $bmi .= ' (BMI:' . $pf->nilai_hasil . ')';
                                }
                            }
                        }
                            echo $bmi;
                        
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; font-weight:bold; width:18%; text-align:right">Kesimpulan BMI</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'kesimpulan bmi') !== false) {
                                echo $pf->nilai_hasil;
                            }
                        }
                    }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; width:18%; padding-left: 15px;">Tekanan Darah, Denyut</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        $tdd = '';
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'tensimeter') !== false) {
                                $tdd .= $pf->nilai_hasil . ' mm/Hg | ';
                            } else if (strpos(strtolower($pf->nama_hasil), 'denyut nadi') !== false) {
                                $tdd .= $pf->nilai_hasil . ' x/menit';
                            }
                        }
                    }
                        echo $tdd;
                        
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; width:18%; padding-left: 15px;">Suhu</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'suhu') !== false) {
                                echo  $pf->nilai_hasil . ' °C';
                            }
                        }
                    }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; font-weight:bold; width:18%; text-align:right">Kesimpulan Tanda Vital</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'kesimpulan tanda vital') !== false) {
                                echo $pf->nilai_hasil;
                            }
                        }
                    }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td>Mata</td>
                </tr>
                <?php
                $mata = [];
                $organ_tubuh = [];
                if (isset($pemeriksaan_fisik->hpfisik)) {
                foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                    if (strpos(strtolower($pf->nama_grup), 'mata') !== false) {
                        array_push($mata, $pf);
                    } else if (strpos(strtolower($pf->nama_grup), 'organ tubuh') !== false) {
                        array_push($organ_tubuh, $pf);
                    }
                }
            }
                ?>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; width:18%; padding-left: 15px;">Buta Warna</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        foreach ($mata as $mat) {
                            if (strpos(strtolower($mat->nama_hasil), 'buta warna') !== false) {
                                echo $mat->nilai_hasil;
                            }
                        }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; width:18%; padding-left: 15px;">Visus Mata</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        $visus = '';
                        foreach ($mata as $mat) {
                            if (strpos(strtolower($mat->nama_hasil), 'visus od') !== false) {
                                $visus .= $mat->nilai_hasil . ' | ';
                            } else if (strpos(strtolower($mat->nama_hasil), 'visus os') !== false) {
                                $visus .= $mat->nilai_hasil;
                            }
                        }
                        echo $visus;
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; font-weight:bold; width:18%; text-align:right">Kesimpulan Buta Warna</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'kesimpulan buta warna') !== false) {
                                echo $pf->nilai_hasil;
                            }
                        }
                    }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td style="padding: 3px 0px 3px 0px; font-weight:bold; width:18%; text-align:right">Kesimpulan Visus Mata</td>
                    <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                        <?php
                        if (isset($pemeriksaan_fisik->hpfisik)) {
                        foreach ($pemeriksaan_fisik->hpfisik as $pf) {
                            if (strpos(strtolower($pf->nama_hasil), 'kesimpulan visus mata') !== false) {
                                echo $pf->nilai_hasil;
                            }
                        }
                    }
                        ?>
                    </td>
                </tr>
                <tr style="line-height:25px">
                    <td>Organ Tubuh</td>
                </tr>
                <?php
                foreach ($organ_tubuh as $ot) {
                ?>
                    <tr style="line-height:25px">
                        <td style="<?php if (strpos(strtolower($ot->nama_hasil), 'tungkai') !== false || strpos(strtolower($ot->nama_hasil), 'reflek') !== false || strpos(strtolower($ot->nama_hasil), 'lumbosakral') !== false) {
                                        echo 'padding-left:30px;';
                                    } else {
                                        echo 'padding-left:15px;';
                                    } ?>width:18%;">{{$ot->nama_hasil}}</td>
                        <td style="padding: 3px 20px 3px 20px; width:2%;"> : </td>
                        <td style="padding: 3px 0px 3px 0px; text-align: left; width: 80%;">
                            {{$ot->nilai_hasil}}
                        </td>
                    </tr>
                <?php } ?>
            </table>
            <div style="width:60%; float:left">
                <p>&nbsp;</p>
            </div>
            <div style="width:40%; float:right; text-align:right;">
                <p>{{$mcu->kota}}, {{ date('d/m/Y') }}</p>
                @if(isset($ttd_fisik))
                <img src="{{ URL::asset('ttd_dokter/'.$ttd_fisik->ttd) }}" style="width: 150px; height:150px;">
                <p style="font-weight: bold; font-size: 14px; border-bottom:2px solid;">{{$ttd_fisik->nama_dokter}}</p>
                <p style="margin-top: -18px; font-size: 14px;">Dokter Pemeriksa.</p>
                @endif
            </div>
        </div>
        <?php
        $hematologi = [];
        $fungsi_hati = [];
        $urin = [];
        $faeces = [];
        $other = [];
        // dd($laboratorium);
        foreach ($laboratorium as $spread_lab) {
            if (strpos(strtolower($spread_lab->layanan), 'darah lengkap') !== false) {
                array_push($hematologi, $spread_lab);
            } else if (strpos(strtolower($spread_lab->layanan), 'fungsi hati') !== false || strpos(strtolower($spread_lab->layanan), 'fungsi ginjal') !== false || strpos(strtolower($spread_lab->layanan), 'glukosa puasa') !== false || strpos(strtolower($spread_lab->layanan), 'hbs ag') !== false || strpos(strtolower($spread_lab->layanan), 'lemak lengkap') !== false) {
                array_push($fungsi_hati, $spread_lab);
            } else if (strpos(strtolower($spread_lab->layanan), 'urin lengkap') !== false) {
                array_push($urin, $spread_lab);
            } else if (strpos(strtolower($spread_lab->layanan), 'faeces lengkap') !== false) {
                array_push($faeces, $spread_lab);
            } else {
                array_push($other, $spread_lab);
            }
        }
        ?>
        <div class="pagebreak"></div>
        @if(sizeof($hematologi) > 0)
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            @if (isset($pj_lab))
            <p style="text-align: right; font-style:italic; text-decoration:underline; font-size:14px;">PJ Laboratorium : {{$pj_lab->nama}}</p>
            @endif
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">LABORATORIUM</p>
            <table style="margin-bottom:30px; font-size:14px;">
                <tr style="line-height:25px">
                    <th>PEMERIKSAAN</th>
                    <th style="text-align:center">HASIL</th>
                    <th style="text-align:center">NILAI RUJUKAN</th>
                </tr>
                @php $grup = ''; @endphp
                @foreach($hematologi[0]->hplab as $hp_lab)
                @if($grup != $hp_lab->nama_grup)
                @php $grup = $hp_lab->nama_grup; @endphp
                <tr style="line-height:25px">
                    <th colspan="3" style="padding: 3px 0px 3px 0px; font-size: 14px;">{{$hp_lab->nama_grup}}</th>
                </tr>
                @endif
                <tr style="line-height:25px">
                    <td style="<?php if (strpos(strtolower($hp_lab->nama_hasil), 'eosinofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'basofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'neutrofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'limfosit') !== false || strpos(strtolower($hp_lab->nama_hasil), 'monosit') !== false) {
                                    echo 'padding-left:30px;';
                                } else {
                                    echo 'padding-left:15px;';
                                } ?> width:18%;">{{$hp_lab->nama_hasil}}</td>
                    <td style="padding: 3px 20px 3px 20px; width:5%; text-align:center;">
                        {{$hp_lab->nilai_hasil}}
                        <?php
                        if ($hp_lab->nilai_hasil != '') {
                            if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "L") {
                                if ($hp_lab->nilai_hasil < $hp_lab->lmin || $hp_lab->nilai_hasil > $hp_lab->lmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "P") {
                                if ($hp_lab->nilai_hasil < $hp_lab->pmin || $hp_lab->nilai_hasil > $hp_lab->pmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Kurang Dari") {
                                if ($hp_lab->nilai_hasil > $hp_lab->kd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Lebih Dari") {
                                if ($hp_lab->nilai_hasil < $hp_lab->ld) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Sama Dengan") {
                                if ($hp_lab->nilai_hasil != $hp_lab->sd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Diantara") {
                                if ($hp_lab->nilai_hasil > $hp_lab->max || $hp_lab->nilai_hasil < $hp_lab->min) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Reaktif Non Reaktif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->rnr) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Positif Negatif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->np) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Normal") {
                                if ($hp_lab->nilai_hasil > $hp_lab->normal) {
                                    echo "*";
                                }
                            }
                        } else {
                            echo '*';
                        }
                        ?>
                    </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 77%; text-align:center;">
                        {{$hp_lab->nilai_rujukan}}
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
        @if(sizeof($fungsi_hati) > 0)
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            @if (isset($pj_lab))
            <p style="text-align: right; font-style:italic; text-decoration:underline; font-size:14px;">PJ Laboratorium : {{$pj_lab->nama}}</p>
            @endif
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">LABORATORIUM</p>
            <table style="margin-bottom:30px; font-size:14px;">
                <tr style="line-height:25px">
                    <th>PEMERIKSAAN</th>
                    <th style="text-align:center">HASIL</th>
                    <th style="text-align:center">NILAI RUJUKAN</th>
                </tr>
                @for ($i = 0; $i < sizeof($fungsi_hati); $i++) @php $grup='' ; @endphp @foreach($fungsi_hati[$i]->hplab as $hp_lab)
                    @if($grup != $hp_lab->nama_grup)
                    @php $grup = $hp_lab->nama_grup; @endphp
                    <tr style="line-height:25px">
                        <th colspan="3" style="padding: 3px 0px 3px 0px; font-size: 14px;">{{$hp_lab->nama_grup}}</th>
                    </tr>
                    @endif
                    <tr style="line-height:25px">
                        <td style="<?php if (strpos(strtolower($hp_lab->nama_hasil), 'eosinofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'basofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'neutrofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'limfosit') !== false || strpos(strtolower($hp_lab->nama_hasil), 'monosit') !== false) {
                                        echo 'padding-left:30px;';
                                    } else {
                                        echo 'padding-left:15px;';
                                    } ?> width:18%;">{{$hp_lab->nama_hasil}}</td>
                        <td style="padding: 3px 20px 3px 20px; width:5%; text-align:center;">
                            {{$hp_lab->nilai_hasil}}
                            <?php
                            if ($hp_lab->nilai_hasil != '') {
                                if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "L") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->lmin || $hp_lab->nilai_hasil > $hp_lab->lmax) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "P") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->pmin || $hp_lab->nilai_hasil > $hp_lab->pmax) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Kurang Dari") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->kd) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Lebih Dari") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->ld) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Sama Dengan") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->sd) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Diantara") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->max || $hp_lab->nilai_hasil < $hp_lab->min) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Reaktif Non Reaktif") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->rnr) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Positif Negatif") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->np) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Normal") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->normal) {
                                        echo "*";
                                    }
                                }
                            } else {
                                echo '*';
                            }
                            ?>
                        </td>
                        <td style="padding: 3px 0px 3px 0px; text-align: left; width: 77%; text-align:center;">
                            {{$hp_lab->nilai_rujukan}}
                        </td>
                    </tr>
                    @endforeach
                    @endfor
            </table>
        </div>
        @endif
        @if(sizeof($urin) > 0)
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            @if (isset($pj_lab))
            <p style="text-align: right; font-style:italic; text-decoration:underline; font-size:14px;">PJ Laboratorium : {{$pj_lab->nama}}</p>
            @endif
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">LABORATORIUM</p>
            <table style="margin-bottom:30px; font-size:14px;">
                <tr style="line-height:25px">
                    <th>PEMERIKSAAN</th>
                    <th style="text-align:center">HASIL</th>
                    <th style="text-align:center">NILAI RUJUKAN</th>
                </tr>
                @php $grup = ''; @endphp
                @foreach($urin[0]->hplab as $hp_lab)
                @if($grup != $hp_lab->nama_grup)
                @php $grup = $hp_lab->nama_grup; @endphp
                <tr style="line-height:25px">
                    <th colspan="3" style="padding: 3px 0px 3px 0px; font-size: 14px;">{{$hp_lab->nama_grup}}</th>
                </tr>
                @endif
                <tr style="line-height:25px">
                    <td style="<?php if (strpos(strtolower($hp_lab->nama_hasil), 'eosinofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'basofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'neutrofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'limfosit') !== false || strpos(strtolower($hp_lab->nama_hasil), 'monosit') !== false) {
                                    echo 'padding-left:30px;';
                                } else {
                                    echo 'padding-left:15px;';
                                } ?> width:18%;">{{$hp_lab->nama_hasil}}</td>
                    <td style="padding: 3px 20px 3px 20px; width:5%; text-align:center;">
                        {{$hp_lab->nilai_hasil}}
                        <?php
                        if ($hp_lab->nilai_hasil != '') {
                            if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "L") {
                                if ($hp_lab->nilai_hasil < $hp_lab->lmin || $hp_lab->nilai_hasil > $hp_lab->lmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "P") {
                                if ($hp_lab->nilai_hasil < $hp_lab->pmin || $hp_lab->nilai_hasil > $hp_lab->pmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Kurang Dari") {
                                if ($hp_lab->nilai_hasil > $hp_lab->kd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Lebih Dari") {
                                if ($hp_lab->nilai_hasil < $hp_lab->ld) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Sama Dengan") {
                                if ($hp_lab->nilai_hasil != $hp_lab->sd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Diantara") {
                                if ($hp_lab->nilai_hasil > $hp_lab->max || $hp_lab->nilai_hasil < $hp_lab->min) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Reaktif Non Reaktif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->rnr) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Positif Negatif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->np) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Normal") {
                                if ($hp_lab->nilai_hasil > $hp_lab->normal) {
                                    echo "*";
                                }
                            }
                        } else {
                            echo '*';
                        }
                        ?>
                    </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 77%; text-align:center;">
                        {{$hp_lab->nilai_rujukan}}
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
        @if(sizeof($faeces) > 0)
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            @if (isset($pj_lab))
            <p style="text-align: right; font-style:italic; text-decoration:underline; font-size:14px;">PJ Laboratorium : {{$pj_lab->nama}}</p>
            @endif
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">LABORATORIUM</p>
            <table style="margin-bottom:30px; font-size:14px;">
                <tr style="line-height:25px">
                    <th>PEMERIKSAAN</th>
                    <th style="text-align:center">HASIL</th>
                    <th style="text-align:center">NILAI RUJUKAN</th>
                </tr>
                @php $grup = ''; @endphp
                @foreach($faeces[0]->hplab as $hp_lab)
                @if($grup != $hp_lab->nama_grup)
                @php $grup = $hp_lab->nama_grup; @endphp
                <tr style="line-height:25px">
                    <th colspan="3" style="padding: 3px 0px 3px 0px; font-size: 14px;">{{$hp_lab->nama_grup}}</th>
                </tr>
                @endif
                <tr style="line-height:25px">
                    <td style="<?php if (strpos(strtolower($hp_lab->nama_hasil), 'eosinofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'basofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'neutrofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'limfosit') !== false || strpos(strtolower($hp_lab->nama_hasil), 'monosit') !== false) {
                                    echo 'padding-left:30px;';
                                } else {
                                    echo 'padding-left:15px;';
                                } ?> width:18%;">{{$hp_lab->nama_hasil}}</td>
                    <td style="padding: 3px 20px 3px 20px; width:5%; text-align:center;">
                        {{$hp_lab->nilai_hasil}}
                        <?php
                        if ($hp_lab->nilai_hasil != '') {
                            if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "L") {
                                if ($hp_lab->nilai_hasil < $hp_lab->lmin || $hp_lab->nilai_hasil > $hp_lab->lmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "P") {
                                if ($hp_lab->nilai_hasil < $hp_lab->pmin || $hp_lab->nilai_hasil > $hp_lab->pmax) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Kurang Dari") {
                                if ($hp_lab->nilai_hasil > $hp_lab->kd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Lebih Dari") {
                                if ($hp_lab->nilai_hasil < $hp_lab->ld) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Sama Dengan") {
                                if ($hp_lab->nilai_hasil != $hp_lab->sd) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Diantara") {
                                if ($hp_lab->nilai_hasil > $hp_lab->max || $hp_lab->nilai_hasil < $hp_lab->min) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Reaktif Non Reaktif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->rnr) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Positif Negatif") {
                                if ($hp_lab->nilai_hasil != $hp_lab->np) {
                                    echo "*";
                                }
                            } else if ($hp_lab->jenis == "Normal") {
                                if ($hp_lab->nilai_hasil > $hp_lab->normal) {
                                    echo "*";
                                }
                            }
                        } else {
                            echo '*';
                        }
                        ?>
                    </td>
                    <td style="padding: 3px 0px 3px 0px; text-align: left; width: 77%; text-align:center;">
                        {{$hp_lab->nilai_rujukan}}
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
        @endif
        @if(sizeof($other) > 0)
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            @if (isset($pj_lab))
            <p style="text-align: right; font-style:italic; text-decoration:underline; font-size:14px;">PJ Laboratorium : {{$pj_lab->nama}}</p>
            @endif
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">LABORATORIUM</p>
            <table style="margin-bottom:30px; font-size:14px; width:100%;">
                <tr style="line-height:25px">
                    <th style="width:33%; ">PEMERIKSAAN</th>
                    <th style="width:33%; text-align:center">HASIL</th>
                    <th style="width:33%; text-align:center">NILAI RUJUKAN</th>
                </tr>
                @for ($i = 0; $i < sizeof($other); $i++) @php $grup='' ; @endphp @foreach($other[$i]->hplab as $hp_lab)
                    @if($grup != $hp_lab->nama_grup)
                    @php $grup = $hp_lab->nama_grup; @endphp
                    <tr style="line-height:25px">
                        <th colspan="3" style="padding: 3px 0px 3px 0px; font-size: 14px;">{{$hp_lab->nama_grup}}</th>
                    </tr>
                    @endif
                    <tr style="line-height:25px">
                        <td style="<?php if (strpos(strtolower($hp_lab->nama_hasil), 'eosinofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'basofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'neutrofil') !== false || strpos(strtolower($hp_lab->nama_hasil), 'limfosit') !== false || strpos(strtolower($hp_lab->nama_hasil), 'monosit') !== false) {
                                        echo 'padding-left:30px;';
                                    } else {
                                        echo 'padding-left:15px;';
                                    } ?> width:18%;">{{$hp_lab->nama_hasil}}</td>
                        <td style="padding: 3px 20px 3px 20px; width:5%; text-align:center;">
                            {{$hp_lab->nilai_hasil}}
                            <?php
                            if ($hp_lab->nilai_hasil != '') {
                                if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "L") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->lmin || $hp_lab->nilai_hasil > $hp_lab->lmax) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Laki Perempuan" && $pendaftaran->jk == "P") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->pmin || $hp_lab->nilai_hasil > $hp_lab->pmax) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Kurang Dari") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->kd) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Lebih Dari") {
                                    if ($hp_lab->nilai_hasil < $hp_lab->ld) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Sama Dengan") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->sd) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Diantara") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->max || $hp_lab->nilai_hasil < $hp_lab->min) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Reaktif Non Reaktif") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->rnr) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Positif Negatif") {
                                    if ($hp_lab->nilai_hasil != $hp_lab->np) {
                                        echo "*";
                                    }
                                } else if ($hp_lab->jenis == "Normal") {
                                    if ($hp_lab->nilai_hasil > $hp_lab->normal) {
                                        echo "*";
                                    }
                                }
                            } else {
                                echo '*';
                            }
                            ?>
                        </td>
                        <td style="padding: 3px 0px 3px 0px; text-align: left; width: 77%; text-align:center;">
                            {{$hp_lab->nilai_rujukan}}
                        </td>
                    </tr>
                    @endforeach
                    @endfor
            </table>
        </div>
        @endif
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">RONTGEN THORAX</p>
            <table style="font-size:14px; width:100%;">
                @foreach ($data_pemeriksaan as $dp)
                @if($dp->jenis == 'Radiologi')
                @foreach($dp->hpradio as $result)
                <tr style="line-height:25px">
                    <td style="vertical-align:top; width: 30%; text-align:right">{{$result->nama_hasil}}</td>
                    <td style="vertical-align:top; width:5%; text-align: center;"> : </td>
                    <td style="vertical-align:top; width:65%;">
                        {{$result->nilai_hasil}}
                    </td>
                </tr>
                @endforeach
                @endif
                @endforeach
            </table>
            <div style="width:60%; float:left">
                <p>&nbsp;</p>
            </div>
            <div style="width:40%; float:right; text-align:right;">
                <p>{{$mcu->kota}}, {{ date('d/m/Y') }}</p>
                @if(isset($ttd_radio))
                <img src="{{ URL::asset('ttd_dokter/'.$ttd_radio->ttd) }}" style="width: 150px; height:150px;">
                <p style="font-weight: bold; font-size: 14px; border-bottom:2px solid;">{{$ttd_radio->nama_dokter}}</p>
                <p style="margin-top: -18px; font-size: 14px;">Dokter Spesialis Radiologi.</p>
                @endif
            </div>
        </div>
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">EKG</p>
            <table style="font-size:14px; width:100%;">
                @foreach ($data_pemeriksaan as $dp)
                @if(strpos(strtolower($dp->layanan),'ekg') !== false)
                @foreach($dp->hpelektro as $result)
                <tr style="line-height:25px">
                    <td style="width: 30%; text-align:right">{{$result->nama_hasil}}</td>
                    <td style="width:5%; text-align: center;"> : </td>
                    <td style="width:65%;">
                        {{$result->nilai_hasil}}
                    </td>
                </tr>
                @endforeach
                @endif
                @endforeach
            </table>
            <div style="width:60%; float:left">
                <p>&nbsp;</p>
            </div>
            <div style="width:40%; float:right; text-align:right;">
                <p>{{$mcu->kota}}, {{ date('d/m/Y') }}</p>
                @if(isset($ttd_ekg))
                <img src="{{ URL::asset('ttd_dokter/'.$ttd_ekg->ttd) }}" style="width: 150px; height:150px;">
                <p style="font-weight: bold; font-size: 14px; border-bottom:2px solid;">{{$ttd_ekg->nama_dokter}}</p>
                <p style="margin-top: -18px; font-size: 14px;">Dokter Spesialis Jantung.</p>
                @endif
            </div>
        </div>
        <?php
        $audiometri = [];
        foreach ($data_pemeriksaan as $dp) {
            if (strpos(strtolower($dp->layanan), 'audiogram') !== false) {
                $audiometri = $dp;
            }
        }
        ?>
        <?php
        $ac_kanan = [];
        $ac_kiri = [];
        $bc_kanan = [];
        $bc_kiri = [];
        $audiom = [];
        if ($audiometri != null) {
            foreach ($audiometri->hpelektro as $audio) {
                if (strpos(strtolower($audio->nama_hasil), 'ac kanan') !== false) {
                    array_push($ac_kanan, $audio);
                } else if (strpos(strtolower($audio->nama_hasil), 'bc kanan') !== false) {
                    array_push($bc_kanan, $audio);
                } else if (strpos(strtolower($audio->nama_hasil), 'ac kiri') !== false) {
                    array_push($ac_kiri, $audio);
                } else if (strpos(strtolower($audio->nama_hasil), 'bc kiri') !== false) {
                    array_push($bc_kiri, $audio);
                } else {
                    array_push($audiom, $audio);
                }
            }
        }
        ?>
        @if(sizeof($audiometri) != 0)
        <div class="pagebreak"></div>
        <div class="content_row" style="margin-top:20px; padding-bottom:25px;">
            <p style="text-align: center; border:1px solid; font-weight: bold; font-size: 16px;">AUDIOMETRI</p>
            <table style="font-size:14px; width:100%;">
                <thead>
                    <tr>
                        <th style="border:1px solid; text-align:center">Hertz</th>
                        <th style="border:1px solid; text-align:center">250</th>
                        <th style="border:1px solid; text-align:center">500</th>
                        <th style="border:1px solid; text-align:center">1000</th>
                        <th style="border:1px solid; text-align:center">2000</th>
                        <th style="border:1px solid; text-align:center">4000</th>
                        <th style="border:1px solid; text-align:center">6000</th>
                        <th style="border:1px solid; text-align:center">8000</th>
                        <th style="border:1px solid; text-align:center">Average (Desibel)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="border:1px solid; padding-left:10px;">AC Kanan</td>
                        @foreach ($ac_kanan as $ack)
                        <td style="text-align: center; border:1px solid;">{{$ack->nilai_hasil}}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td style="border:1px solid; padding-left:10px;">BC Kanan</td>
                        @foreach ($bc_kanan as $bck)
                        <td style="text-align: center; border:1px solid;">{{$bck->nilai_hasil}}</td>
                        @endforeach
                        <td style="text-align: center; border:1px solid;"> - </td>
                    </tr>
                    <tr>
                        <td style="border:1px solid; padding-left:10px;">AC Kiri</td>
                        @foreach ($ac_kiri as $acki)
                        <td style="text-align: center; border:1px solid;">{{$acki->nilai_hasil}}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td style="border:1px solid; padding-left:10px;">BC Kiri</td>
                        @foreach ($bc_kiri as $bcki)
                        <td style="text-align: center; border:1px solid;">{{$bcki->nilai_hasil}}</td>
                        @endforeach
                        <td style="text-align: center; border:1px solid;"> - </td>
                    </tr>
                </tbody>
            </table>
            <table style="font-size:14px; width:100%; margin-top:20px;">
                @foreach($audiom as $result)
                <tr style="line-height:40px">
                    <td style="width: 30%; text-align:right">{{$result->nama_hasil}}</td>
                    <td style="width:5%; text-align: center;"> : </td>
                    <td style="width:65%;">
                        {{$result->nilai_hasil}}
                    </td>
                </tr>
                @endforeach
            </table>
            <div style="width:60%; float:left">
                <p>&nbsp;</p>
            </div>
            <div style="width:40%; float:right; text-align:right;">
                <p>{{$mcu->kota}}, {{ date('d/m/Y') }}</p>
                @if(isset($ttd_audiometri))
                <img src="{{ URL::asset('ttd_dokter/'.$ttd_audiometri->ttd) }}" style="width: 150px; height:150px;">
                <p style="font-weight: bold; font-size: 14px; border-bottom:2px solid;">{{$ttd_audiometri->nama_dokter}}</p>
                <p style="margin-top: -18px; font-size: 14px;">Dokter Spesialis THT.</p>
                @endif
            </div>
        </div>
        @endif
    </main>
</body>

</html>
