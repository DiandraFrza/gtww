<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Lab</title>
    <link href="{{ asset('css/bootstrap5.css') }}" rel="stylesheet" crossorigin="anonymous">
    <style>
        body {
            -webkit-print-color-adjust: exact;
        }

        @media print {
            @page {
                size: 4cm 3cm;
                size: landscape;
            }
        }
        *{
            font-size: 7px;
        }
    </style>
</head>

<body onload="window.print()">
    <div style="display: flex; align-items: center; flex-direction: column;">
        <div style="border:1px solid; height:30mm; width:40mm; padding:10px">
            <div style="text-align: center;">
                <svg style="width: 100%;" id="barcode"></svg>
            </div>
            <div style="line-height: 1.6; font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif">
                <span style="font-weight: bold;">
                    {{$data->noreg}}
                </span>
                <br>
                <span style="text-transform: uppercase;">{{$data->norm}} - {{$data->pasien}}</span>
                <br>
                {{$data->usia}} / {{$data->jk}} ({{$data->perujuk[0]->nama}})
            </div>
        </div>
    </div>
</body>
<script src="{{ asset('js/jsBarcode.js') }}"></script>
<script>
    JsBarcode("#barcode", '{{$data->noreg}}', {
        format: "code128",
        width:1,
        height: 40,
        displayValue: false
    });
</script>

</html>