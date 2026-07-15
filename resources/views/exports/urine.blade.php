<table>
    <thead>
        <tr></tr>
        <tr>
            <th></th>
            <th style="width:10px;text-align: center; font-weight: bold;">No. Urut</th>
            <th style="width: 15px; font-weight: bold; text-align: center;">No. Lab</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">Nama</th>
            <th style="width: 10px; font-weight: bold; text-align: center;">Umur</th>
            <th style="width: 10px; font-weight: bold; text-align: center;">JK</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">KET</th>
            @foreach($master as $ma)
            <th style="text-align: center; font-weight:bold; background-color: yellow;">{{$ma->nama_hasil}}</th>
            @endforeach
            <th style="text-align: center; font-weight: bold; background-color: red; color:white">Kesimpulan</th>
            <th style="text-align: center; font-weight: bold; background-color: red; color:white">Saran</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        @foreach($pendaftaran as $p)
        <tr>
            <td></td>
            <td style="text-align: center;">{{$no++}}</td>
            <td style="text-align: center;">{{$p->norm}}</td>
            <td>{{$p->pasien}}</td>
            <td>{{$p->umur}}</td>
            <td>{{$p->jk}}</td>
            <td style="text-align: center;"></td>
            @foreach($p->hasillab as $pe)
            @if($pe->layanan == 'Urin Lengkap')
            @foreach($pe->hasilUrine as $h)
            <td>{{$h->nilai_hasil}}</td>
            @endforeach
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
        </tr>
        @endforeach
    </tbody>
</table>