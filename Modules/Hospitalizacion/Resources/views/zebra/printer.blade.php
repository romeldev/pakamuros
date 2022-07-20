<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>ticket</title>
    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/style_pdf_print.css') }}">

</head>

<body>
    <table>
        <tr>
            <td width="20" rowspan="4">
            </td>
            <td rowspan="4">
                <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 200px; height: 80px;">
            </td>
            <td colspan="2" class="pl-2 f-15">
                {{ strtoupper($data['servicio']) }}
            </td>
            <td rowspan="2" colspan="2">
                <img src={{ 'data:image/png;base64,' . DNS1D::getBarcodePNG($data['nroDoc'], 'C128') }} alt="barcode"
                    width="100" height="40" style="vertical-align:bottom" />
            </td>
            @if ($data['is_estancia'])
                <td rowspan="4">
                    <div style="position:absolute; bottom: 0; rotate: -90; text-align: center; width: 25mm; right: 350px;">
                        <p>
                            {{$data['estancia_text']}}</p>
                    </div>
                </td>
            @endif
        </tr>
        <tr>
            <td colspan="2" class="pl-2 f-14"><strong>{{ $data['paciente_text'] }}</strong> </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">F. NAC:
                {{ $data['fechaNacimiento'] }}
            </td>
            <td class="f-13">
                EDAD: {{ $data['edad_text'] }}
            </td>
            <td class="f-14" colspan="2">
                HC. {{ $data['hc'] }}
            </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">
                {{ $data['doc_text'] }}
            </td>
            <td class="f-13" colspan="3">
                F. / H. INGRESO: {{ $data['fechaHoraIngreso'] }}
            </td>
        </tr>
    </table>
</body>

</html>
<style>
    .f-13 {
        font-size: 14px;
    }

    .f-14 {
        font-size: 14px;
    }

    .f-15 {
        font-size: 14px;
    }
</style>
