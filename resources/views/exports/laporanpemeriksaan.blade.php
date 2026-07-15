<style>
    th {
        font-weight: bold;
    }
</style>
<table>
    <thead>
        <tr>
            <th colspan="9" style="text-align: center; border:2px solid; font-weight: bold; font-size: 25px;">LAPORAN PEMERIKSAAN</th>
        </tr>
        <tr></tr>
        <tr>
            <th colspan="4"></th>
            <th style="text-align: right;">Tanggal Dari :</th>
            <th>{{date('d/m/Y', strtotime($from))}}</th>
            <th colspan="3"></th>
        </tr>
        <tr>
            <th colspan="4"></th>
            <th style="text-align: right;">Tanggal Sampai :</th>
            <th>{{date('d/m/Y', strtotime($to))}}</th>
            <th colspan="3"></th>
        </tr>
        <tr>
            <th colspan="4"></th>
            <th style="text-align: right;">Pengirim :</th>
            <th>
                <?php if ($pengirim != 'semua') {
                    echo $pengirim[0]->nama;
                } else {
                    echo $pengirim;
                } ?>
            </th>
            <th colspan="3"></th>
        </tr>
    </thead>
</table>
<table border="1">
    <thead>
        <tr>
            <th style="text-align: center;">No</th>
            <th style="text-align: center;">No. Lab</th>
            <th style="text-align: center;">Tanggal</th>
            <th style="text-align: center;">Nama Pasien</th>
            <th style="text-align: center;">Pengirim</th>
            <th style="text-align: center; width:20px">Jenis Pemeriksaan</th>
            <th style="text-align: center;">Pemeriksaan</th>
            <th style="text-align: center; width:20px">Cara Bayar</th>
            <th style="text-align: center; width:15px">Debt</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{$d->noreg}}</td>
            <td style="width: 20px; text-align:center">{{date('d/m/Y', strtotime($d->tanggal))}}</td>
            <td style="width: 30px; text-align:center">{{$d->pasien}}</td>
            <td style="width: 15px; text-align:center">{{$d->perujuk}}</td>
            <td style="width: 20px;"><?php if(sizeof($d->orderPemeriksaan) > 0 ){ echo $d->orderPemeriksaan[0]->jenis; }?></td>
            <td style="width: 30px;"><?php if(sizeof($d->orderPemeriksaan) > 0 ){ echo $d->orderPemeriksaan[0]->layanan; }?></td>
            <td style="width: 20px;"><?php if(sizeof($d->pembayaran) > 0 ) {echo $d->pembayaran[0]->jenis_bayar; } ?></td>
            <td style="width: 15px; text-align:right">&nbsp;<?php if(sizeof($d->pembayaran) > 0 ){ echo number_format($d->pembayaran[0]->nilai, 0, ',', '.');} ?></td>
        </tr>
        <?php $jenis = ''; ?>
        @if(sizeof($d->orderPemeriksaan) > 1)
        @for($i=1; $i < sizeof($d->orderPemeriksaan); $i++)
            <?php
            if ($jenis == $d->orderPemeriksaan[$i]->jenis) {
                $jenis = '';
            } else {
                $jenis = $d->orderPemeriksaan[$i]->jenis;
            }
            ?>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td>{{$jenis}}</td>
                <td style="width: 30px;">{{$d->orderPemeriksaan[$i]->layanan}}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <?php $jenis = $d->orderPemeriksaan[$i]->jenis ?>
            @endfor
            @endif
            @endforeach
            <?php $tot = 0 ?>
            @foreach($data as $d)
            @foreach($d->pembayaran as $b)
            <?php $tot += $b->nilai ?>
            @endforeach
            @endforeach
            <tr>
                <th colspan="8" style="text-align: right; font-weight: bold;">TOTAL</th>
                <td style="width: 15px; text-align:right">&nbsp;{{ number_format($tot, 0, ',', '.') }}</td>
            </tr>
    </tbody>
</table>