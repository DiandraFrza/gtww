<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Lab</title>
    <style>
        body {
            -webkit-print-color-adjust: exact;
        }
    </style>
</head>

<body onload="window.print()">
    <div style="display: flex; align-items: center; flex-direction: column;">
        <div style="border:1px solid; width:250px; padding:10px">
            <div style="line-height: 1.6; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">
                <span style="font-weight: bold;">
                    {{$data->noreg}}
                </span>
                <br>
                <span style="text-transform: uppercase;">{{$data->norm}} - {{$data->pasien}}</span>
                <br>
                <table>
                    <tr>
                        <td>Usia</td>
                        <td> : </td>
                        <td>{{$data->usia}} Tahun</td>
                    </tr>
                    <tr>
                        <td>JK</td>
                        <td> : </td>
                        <td>@if($data->jk == "L") {{'Laki-Laki'}} @else {{ 'Perempuan' }} @endif</td>
                    </tr>
                    <tr>
                        <td>Pengirim</td>
                        <td> : </td>
                        <td>{{$data->perujuk[0]->nama}}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</body>

</html>