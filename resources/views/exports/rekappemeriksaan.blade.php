<style>
    th {
        font-weight: bold;
    }
</style>
<table border="1">
    <thead>
        <tr>
            <th rowspan="3" valign="center" style="text-align: center;">NO</th>
            <th rowspan="3" style="width: 30px; text-align: center;" valign="center">JENIS PEMERIKSAAN</th>
            <th rowspan="3" style="width: 30px; text-align: center;" valign="center">PEMERIKSAAN</th>
            <th style="text-align: right; width:25px">TGL : </th>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">
                @if($i < 10) 0{{$i.'/'.$bulan.'/'.$tahun}} @else {{$i.'/'.$bulan.'/'.$tahun}} @endif </th>
                    @endfor
        </tr>
        <tr>
            <th style="text-align: right; width:25px">JML PEMERIKSAAN : </th>
            <?php $jumlah = 0; ?>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">
                @foreach($header as $head)
                <?php $tgl = explode('-', $head->tanggal) ?>
                @if($i < 10) @if('0'.$i==$tgl[2]) <?php $jumlah += $head->jumlah ?> @endif @else @if($i==$tgl[2]) <?php $jumlah += $head->jumlah ?> @endif @endif @endforeach @if($jumlah != 0) {{ $jumlah }} @else {{ '0' }}@endif <?php $jumlah = 0; ?> </th>
                    @endfor
        </tr>
        <tr>
            <th style="text-align: right; width:25px">TOTAL PEMERIKSAAN : </th>
            @for($i=1; $i<=31; $i++) <th style="width:15px; text-align:center">PEMERIKSAAN</th>
                @endfor
        </tr>
    </thead>
    <tbody>
        @foreach($side as $s)
        <tr>
            <td style="text-align: center;">{{$loop->iteration}}</td>
            <td>{{$s->jenis}}</td>
            <td>{{$s->layanan}}</td>
            <td>{{$s->jumlah}}</td>
            <?php 
                for ($i=1; $i <= 31; $i++) { 
                    $tot = 0;
                    for ($j=0; $j < sizeof($header) ; $j++) { 
                        $tgl = explode('-',$header[$j]->tanggal);
                        if ($s->layanan == $header[$j]->layanan && $tgl[2] == $i) {
                            $tot += $header[$j]->jumlah;
                        }
                    } ?>
                <td>{{$tot}}</td>
                    <?php
                    $tot = 0;
                }
            ?>
        </tr>
        @endforeach
    </tbody>
</table>