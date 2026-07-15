<table>
    <thead>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <th></th>
            <th style="text-align: center; font-weight: bold; width:12px;">NO. URUT</th>
            <th style="width: 15px; font-weight: bold; text-align: center;">NOMOR LAB</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">NAMA</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">BAGIAN</th>
            <th style="width: 35px; font-weight: bold; text-align: center;">PERUSAHAAN</th>
            <th style="text-align: center; font-weight: bold;">PAKET</th>
            <th style="text-align: center; font-weight: bold;">UMUR</th>
            <th style="text-align: center; font-weight: bold;">JK</th>
            <th style="text-align: center; font-weight: bold; width:12px;">KEHADIRAN</th>
            <th style="text-align: center; font-weight: bold;">FOTO</th>
        </tr>
    </thead>
    <tbody>
        @foreach($pendaftaran as $daftar)
        <tr>
            <td></td>
            <td style="text-align: center;">{{$loop->iteration}}</td>
            <td style="text-align: center;">{{$daftar->norm}}</td>
            <td>{{$daftar->pasien}}</td>
            <td>{{$daftar->bagian}}</td>
            <td>{{$daftar->mcu}}</td>
            <td style="text-align: center;">{{$daftar->paket}}</td>
            <td style="text-align: center;">{{$daftar->usia}}</td>
            <td style="text-align: center;">{{$daftar->jk}}</td>
            <td style="text-align: center;">{{ date('d/m/Y', strtotime($daftar->tanggal))}}</td>
            <td style="text-align: center;">{{$daftar->foto}}</td>
        </tr>
        @endforeach
    </tbody>
</table>