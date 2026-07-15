<table style="white-space:nowrap; width:100%; table-layout: auto;">
    <thead>
        <tr></tr>
        <tr>
            <th></th>
            <th style="text-align: center; font-weight: bold;">No. Urut</th>
            <th style="width: 15px; font-weight: bold; text-align: center;">No. Lab</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">Nama</th>
            <th style="width: 10px; font-weight: bold; text-align: center;">Umur</th>
            <th style="width: 10px; font-weight: bold; text-align: center;">JK</th>
            <th style="text-align: center; font-weight: bold;">Paket</th>
            @foreach($masteranamnesa as $ma)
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
            <td style="text-align: center;">{{$p->paket}}</td>
            @foreach($p->pemeriksaanfisik as $pe)
            @if($pe->layanan == 'ANAMNESA')
            @foreach($pe->hasilAnamnesa as $h)
            <td>{{$h->nilai_hasil}}</td>
            @endforeach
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
        </tr>
        @endforeach
    </tbody>
</table>