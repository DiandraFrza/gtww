<table>
    <thead>
        <tr></tr>
        <tr>
            <th rowspan="2"></th>
            <th rowspan="2" style="text-align: center; font-weight: bold;">No. Urut</th>
            <th rowspan="2" style="text-align: center; font-weight: bold;">No. Lab</th>
            <th rowspan="2" style="text-align: center; font-weight: bold;">Nama</th>
            <th rowspan="2" style="text-align: center; font-weight: bold;">Umur</th>
            <th rowspan="2" style="text-align: center; font-weight: bold;">JK</th>
            <?php
            $jmlanam = 0;
            foreach ($ma as $masteranam) {
                if ($masteranam->has_kesimpulan_saran == 1) {
                    $jmlanam = $jmlanam+1;
                }
            }
            ?>
            <th colspan="{{($jmlanam*2)+2}}" style="text-align: center; font-weight: bold;">Anamnesa</th>
            <?php
            $jmlfd = 0;
            foreach ($mf as $masterfd) {
                if ($masterfd->has_kesimpulan_saran == 1) {
                    $jmlfd = $jmlfd+1;
                }
            }
            ?>
            <th colspan="{{($jmlfd*2)+2}}" style="text-align: center; font-weight: bold;">Fisik Dokter</th>
            <?php
            $jmlhema = 0;
            foreach ($mhema as $masterh) {
                if ($masterh->has_kesimpulan_saran == 1) {
                    $jmlhema = $jmlhema+1;
                }
            }
            ?>
            <th colspan="{{($jmlhema*2)+2}}" style="text-align: center; font-weight: bold;">Hematologi</th>
            <?php
            $jmlk = 0;
            foreach ($mk as $masterk) {
                if ($masterk->has_kesimpulan_saran == 1) {
                    $jmlk = $jmlk+1;
                }
            }
            ?>
            <th colspan="{{($jmlk*2)+2}}" style="text-align: center; font-weight: bold;">Input Kimia</th>
            <?php
            $jmlu = 0;
            foreach ($mu as $masteru) {
                if ($masteru->has_kesimpulan_saran == 1) {
                    $jmlu = $jmlu+1;
                }
            }
            ?>
            <th colspan="{{($jmlu*2)+2}}" style="text-align: center; font-weight: bold;">Input Urine</th>
            <?php
            $jmlfa = 0;
            foreach ($mfa as $masterfa) {
                if ($masterfa->has_kesimpulan_saran == 1) {
                    $jmlfa = $jmlfa+1;
                }
            }
            ?>
            <th colspan="{{($jmlfa*2)+2}}" style="text-align: center; font-weight: bold;">Input Faeces</th>
            <?php
            $jmln = 0;
            foreach ($mn as $mastern) {
                if ($mastern->has_kesimpulan_saran == 1) {
                    $jmln = $jmln+1;
                }
            }
            ?>
            <th colspan="{{($jmln*2)+2}}" style="text-align: center; font-weight: bold;">Input Narkoba</th>
            <?php
            $jmle = 0;
            foreach ($me as $mastere) {
                if ($mastere->has_kesimpulan_saran == 1) {
                    $jmle = $jmle+1;
                }
            }
            ?>
            <th colspan="{{($jmle*2)+2}}" style="text-align: center; font-weight: bold;">Input EKG</th>
            <?php
            $jmlau = 0;
            foreach ($mau as $masterau) {
                if ($masterau->has_kesimpulan_saran == 1) {
                    $jmlau = $jmlau+1;
                }
            }
            ?>
            <th colspan="{{($jmlau*2)+2}}" style="text-align: center; font-weight: bold;">Input Audiometri</th>
            <?php
            $jmlr = 0;
            foreach ($mr as $masterro) {
                if ($masterro->has_kesimpulan_saran == 1) {
                    $jmlr = $jmlr+1;
                }
            }
            ?>
            <th colspan="{{($jmlr*2)+2}}" style="text-align: center; font-weight: bold;">Input Rontgen</th>
        </tr>
        <tr>
            @foreach ($ma as $masteranam)
                @if ($masteranam->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masteranam->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masteranam->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mf as $masterfd)
                @if ($masterfd->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterfd->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterfd->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mhema as $masterh)
                @if ($masterh->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterh->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterh->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mk as $masterk)
                @if ($masterk->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterk->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterk->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mu as $masteru)
                @if ($masteru->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masteru->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masteru->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mfa as $masterfa)
                @if ($masterfa->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterfa->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterfa->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mn as $mastern)
                @if ($mastern->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$mastern->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$mastern->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($me as $mastere)
                @if ($mastere->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$mastere->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$mastere->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mau as $masterau)
                @if ($masterau->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterau->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterau->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
            @foreach ($mr as $masterro)
                @if ($masterro->has_kesimpulan_saran == 1)
                    <th style="text-align: center; font-weight: bold;">Kesimpulan ({{$masterro->nama_hasil}})</th>
                    <th style="text-align: center; font-weight: bold;">Saran ({{$masterro->nama_hasil}})</th>
                @endif
            @endforeach
            <th style="text-align: center; font-weight: bold;">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold;">Saran</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pendaftaran as $p)
        <tr>
            <td></td>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->norm }}</td>
            <td>{{ $p->pasien }}</td>
            <td>{{ $p->usia }}</td>
            <td>{{ $p->jk }}</td>
            @foreach ($ma as $masteranam)
                @if ($masteranam->has_kesimpulan_saran == 1)
                    <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranAnamnesa != null)
                {{$p->kesimpulanSaranAnamnesa->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranAnamnesa != null)
                {{$p->kesimpulanSaranAnamnesa->saran}}
                @endif
            </td>
            @foreach ($mf as $masterfd)
                @if ($masterfd->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranFisikDokter != null)
                {{$p->kesimpulanSaranFisikDokter->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranFisikDokter != null)
                {{$p->kesimpulanSaranFisikDokter->saran}}
                @endif
            </td>
            @foreach ($mhema as $masterhema)
                @if ($masterhema->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranHematologi != null)
                {{$p->kesimpulanSaranHematologi->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranHematologi != null)
                {{$p->kesimpulanSaranHematologi->saran}}
                @endif
            </td>
            @foreach ($mk as $masterk)
                @if ($masterk->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranKimia != null)
                {{$p->kesimpulanSaranKimia->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranKimia != null)
                {{$p->kesimpulanSaranKimia->saran}}
                @endif
            </td>
            @foreach ($mu as $masteru)
                @if ($masteru->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranUrine != null)
                {{$p->kesimpulanSaranUrine->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranUrine != null)
                {{$p->kesimpulanSaranUrine->saran}}
                @endif
            </td>
            @foreach ($mfa as $masterfa)
                @if ($masterfa->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranFaeces != null)
                {{$p->kesimpulanSaranFaeces->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranFaeces != null)
                {{$p->kesimpulanSaranFaeces->saran}}
                @endif
            </td>
            @foreach ($mn as $mastern)
                @if ($mastern->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranNarkoba != null)
                {{$p->kesimpulanSaranNarkoba->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranNarkoba != null)
                {{$p->kesimpulanSaranNarkoba->saran}}
                @endif
            </td>
            @foreach ($me as $mastere)
                @if ($mastere->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranEkg != null)
                {{$p->kesimpulanSaranEkg->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranEkg != null)
                {{$p->kesimpulanSaranEkg->saran}}
                @endif
            </td>
            @foreach ($mau as $masterau)
                @if ($masterau->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>
                @if($p->kesimpulanSaranAudiometri != null)
                {{$p->kesimpulanSaranAudiometri->kesimpulan}}
                @endif
            </td>
            <td>
                @if($p->kesimpulanSaranAudiometri != null)
                {{$p->kesimpulanSaranAudiometri->saran}}
                @endif
            </td>
            @foreach ($mr as $masterro)
                @if ($masterro->has_kesimpulan_saran == 1)
                <?php
                    $kes = ''; $sar = '';
                    foreach ($kesimpulan as $kesim) {
                        if ($kesim->no_lab == $p->norm && $kesim->nama_hasil == $masteranam->nama_hasil) {
                            $kes = $kesim->kesimpulan;
                            $sar = $kesim->saran;
                            break;
                        }
                    }
                    ?>
                    <td>{{$kes}}</td>
                    <td>{{$sar}}</td>
                @endif
            @endforeach
            <td>@if($p->kesimpulanSaranRontgen != null)
                {{$p->kesimpulanSaranRontgen->kesimpulan}}
                @endif
            </td>
            <td>@if($p->kesimpulanSaranRontgen != null)
                {{$p->kesimpulanSaranRontgen->saran}}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>