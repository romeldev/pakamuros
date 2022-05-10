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
        <body>
            <tr>
                <td width="170" rowspan="4">
                </td>
                <td rowspan="4">
                    <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 200px; height: 80px;">
                </td>
                <td colspan="2">
                    {{ $data['atencion']->tipoServicio->Descripcion }}
                </td>
                <td rowspan="2">
                    <img src={{ "data:image/png;base64,'" . DNS1D::getBarcodePNG($data['paciente']->NroDocumento, 'C128', 3, 33, [1, 1, 1]) . "'" }}
                        alt="barcode" width="150" height="40" style="vertical-align:bottom" />
                </td>
                <!--<td>
                    {!! DNS1D::getBarcodeHTML('4445645656', 'PHARMA2T') !!}
                </td>-->
            </tr>
            <tr>
                <td  colspan="2"><strong>{{ $data['paciente']->full_name }}</strong> </td>
            </tr>
            <tr>
                <td>F. NAC: {{ \Carbon\Carbon::parse($data['paciente']->FechaNacimiento)->format('Y-m-d') }}
                </td>
                <td>
                    EDAD: {{$data['paciente']->edad->Edad}} {{$data['paciente']->edad->TipoEdad}}
                </td>
                <td>
                    HC. {{$data['paciente']->NroHistoriaClinica}}
                </td>
            </tr>
            <tr>
                <td>
                    {{needle($data['paciente']->TipoDocIdentidad)->Descripcion}}: {{$data['paciente']->NroDocumento}}
                </td>
            </tr>
        </body>
    </table>
</body>

</html>
