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
            <td width="150" rowspan="4">
            </td>
            <td rowspan="4">
                <img src="{{ public_path('img/hosp-svg.jpg') }}" alt="" style="width: 200px; height: 80px;">
            </td>
            <td colspan="2" width="350" class="pl-2 f-15">
                {{ $data['atencion']->servicio->Nombre }}
            </td>
            @php
                $image = DNS1D::getBarcodePNG($data['paciente']->NroDocumento, 'C128');
            @endphp
            <td rowspan="2">
                <img src={{ "data:image/png;base64," . $image }}
                    alt="barcode" width="100" height="40" style="vertical-align:bottom" />
            </td>
            <!--<td>
                </td>-->
        </tr>
        <tr>
            <td colspan="2" class="pl-2 f-14"><strong>{{ $data['paciente']->full_name }}</strong> </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">F. NAC:
                {{ \Carbon\Carbon::parse($data['paciente']->FechaNacimiento)->format('Y-m-d') }}
            </td>
            <td class="f-13">
                EDAD: {{ $data['paciente']->edad->Edad }} {{ $data['paciente']->edad->TipoEdad }}
            </td>
            <td class="f-14">
                HC. {{ $data['paciente']->NroHistoriaClinica }}
            </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">
                {{ needle($data['paciente']->TipoDocIdentidad)->Descripcion }}: {{ $data['paciente']->NroDocumento }}
            </td>
            <td class="f-13">
                F. / H. INGRESO: {{ \Carbon\Carbon::parse($data['atencion']->FechaIngreso)->format('Y-m-d') }}
                {{ $data['atencion']->HoraIngreso }}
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
