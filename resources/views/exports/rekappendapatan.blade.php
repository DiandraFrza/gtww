<style>
    th {
        font-weight: bold;
    }
</style>
<table border="1">
    <thead>
        <tr>
            <th rowspan="4" valign="center" style="text-align: center;">NO</th>
            <th rowspan="4" style="width: 30px; text-align: center;" valign="center">PENGIRIM</th>
            <th style="text-align: right; width:25px">TGL : </th>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">
                @if($i < 10) 0{{$i.'/'.$bulan.'/'.$tahun}} @else {{$i.'/'.$bulan.'/'.$tahun}} @endif </th>
                    @endfor
        </tr>
        <tr>
            <th style="text-align: right; width:25px">JML PENDAPATAN : </th>
            <?php $pendapatan = 0; ?>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">
                @foreach($header as $head)
                <?php $tgl = explode('-', $head->tanggal) ?>
                @if($i < 10) @if('0'.$i==$tgl[2]) <?php $pendapatan += $head->total ?> @endif @else @if($i==$tgl[2]) <?php $pendapatan += $head->total ?> @endif @endif @endforeach @if($pendapatan != 0) {{'Rp. '.number_format($pendapatan,0,',','.')}} @else {{ 'Rp. -' }}@endif <?php $pendapatan = 0; ?> </th>
                    @endfor
        </tr>
        <tr>
            <th style="text-align: right; width:25px">JML PASIEN : </th>
            <?php $pas = 0; ?>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">
                @foreach($pasien as $head)
                <?php $tgl = explode('-', $head->tanggal) ?>
                @if($i < 10) @if('0'.$i==$tgl[2]) <?php $pas += $head->totalpasien ?> @endif @else @if($i==$tgl[2]) <?php $pas += $head->totalpasien ?> @endif @endif @endforeach {{$pas}} <?php $pas = 0; ?> </th>
                    @endfor
        </tr>
        <tr>
            <th style="text-align: right; width:25px">TOTAL PENDAPATAN : </th>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">PENDAPATAN</th>
                @endfor
        </tr>
    </thead>
    <tbody>
        @foreach($side as $s)
        <tr>
            <td style="text-align: center;">{{$loop->iteration}}</td>
            <td>{{$s->perujuk[0]->nama}}</td>
            <td>Rp. {{number_format($s->total,0,',','.')}}</td>
            <?php 
                for ($i=1; $i <= 31; $i++) { 
                    $tot = 0;
                    for ($j=0; $j < sizeof($header) ; $j++) { 
                        $tgl = explode('-',$header[$j]->tanggal);
                        if ($s->id_perujuk == $header[$j]->id_perujuk && $tgl[2] == $i) {
                            $tot += $header[$j]->total;
                        }
                    } ?>
                <td>Rp. @if($tot != 0){{ number_format($tot,0,',','.')}}@else{{ '-' }}@endif</td>
                    <?php
                    $tot = 0;
                }
            ?>
        </tr>
        @endforeach
    </tbody>
</table>