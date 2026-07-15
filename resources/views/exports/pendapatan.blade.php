<table border="1">
    <thead>
        <tr>
            <th colspan="4" rowspan="3" style="text-align: center;" valign="center">LAPORAN PENDAPATAN HARIAN</th>
            <th></th>
            <th></th>
            <th></th>
            <th style="text-align: right;">TANGGAL : </th>
            <th style="width: 25px;">{{$from}}</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th style="text-align: right;">JAM : </th>
            <th style="width: 25px;">{{$jfrom}} - {{$jto}}</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th></th>
            <th style="text-align: right;">PETUGAS : </th>
            <th style="width: 25px;">{{$petugas }}</th>
        </tr>
        <tr>
            <th style="text-align: center;">NO</th>
            <th style="width: 30px; text-align: center;">NO LAB</th>
            <th style="width: 50px; text-align: center;">NAMA PASIEN</th>
            <th style="width: 10px; text-align: center;">NAMA PENGIRIM</th>
            <th>TAGIHAN</th>
            <th>DISKON</th>
            <th>TOTAL</th>
            <th style="text-align: center;">CARA BAYAR</th>
            <th style="width: 25px; text-align: center;">DEBT</th>
        </tr>
    </thead>
    <tbody>
        <?php $bil = 1;
        $totalsub = 0;
        $totaldiskon = 0;
        $total = 0;
        $debt = 0;
        $disc = 0;
        ?>
        @foreach($pendapatan as $p)
        <tr>
            <td style="text-align: center;">{{ $bil++ }}</td>
            <td style="text-align: center;">{{ $p->norm }}</td>
            <td style="text-align: center;">{{$p->pasien }}</td>
            <td style="text-align: center;">{{$p->perujuk }}</td>
            <td style="text-align: center;">Rp. {{ number_format($p->subtotal, 0, ',', '.') }}</td>
            <td style="text-align: center;">Rp. {{ number_format($p->diskon, 0, ',', '.') }}</td>
            <td style="text-align: center;">Rp. {{ number_format($p->total, 0, ',', '.') }}</td>
            <td style="text-align: center;">{{$p->jenis_bayar }}</td>
            @if($p->bayar != '')
            <td style="text-align: center;">Rp. {{ number_format($p->bayar, 0, ',', '.') }}</td>
            @else
            <td style="text-align: center;">Rp. 0</td>
            @endif
        </tr>
        <?php
        if ($p->bayar != '') {
            $debt += $p->bayar;
        }
        $totalsub += $p->subtotal;
        $total += $p->total;
        $totaldiskon += $p->diskon;
        if ($p->diskon != 0 && $p->diskon != '') {
            $disc++;
        }
        ?>
        @endforeach
        <tr>
            <td colspan="4" style="text-align: right;">Total : </td>
            <td style="text-align: center;">Rp. {{ number_format($totalsub, 0, ',', '.') }}</td>
            <td style="text-align: center;">Rp. {{ number_format($totaldiskon, 0, ',', '.') }}</td>
            <td style="text-align: center;">Rp. {{ number_format($total, 0, ',', '.') }}</td>
            <td></td>
            <td style="text-align: center;">Rp. {{ number_format($debt, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>
<table>
    <thead>
        <tr>
            <th colspan="6"></th>
            <th style="text-align: center;">Cara Bayar</th>
            <th style="text-align: center;">Qty</th>
            <th style="text-align: center;">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php $tot = 0; ?>
        @foreach($jenis as $j)
        <tr>
            <td colspan="6"></td>
            <th style="text-align: center;">{{$j->jenis}}</th>
            <th style="text-align: center;">{{$j->jumlah}}</th>
            <th style="text-align: center;">Rp. {{ number_format($j->total, 0, ',', '.') }}</th>
        </tr>
        <?php $tot += $j->total ?>
        @endforeach
        <tr>
            <td colspan="6"></td>
            <td colspan="2" style="text-align: right;">Total : </td>
            <td style="text-align: center;">Rp. {{ number_format($tot, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td colspan="6"></td>
            <td style="text-align: right;">Diskon</td>
            <td style="text-align: center;">{{$disc}}</td>
            <td style="text-align: center;">Rp. {{ number_format($totaldiskon, 0, ',', '.')}}</td>
        </tr>
    </tbody>
</table>