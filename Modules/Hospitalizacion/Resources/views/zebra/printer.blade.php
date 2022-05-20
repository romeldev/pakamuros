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
            <td colspan="2"  class="pl-2 f-15">
                {{ strtoupper($data['atencion']->servicio->Nombre) }}
            </td>
            <td rowspan="2" colspan="2">
                @php
                    $doc = strlen($data['paciente']->NroDocumento) > 0 ? $data['paciente']->NroDocumento : '666';
                @endphp
                <img src={{ "data:image/png;base64," . DNS1D::getBarcodePNG($doc, 'C128') }}
                    alt="barcode" width="100" height="40" style="vertical-align:bottom" />
            </td>
        </tr>
        <tr>
            <td colspan="2" class="pl-2 f-14"><strong>{{ $data['paciente']->full_name }}</strong> </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">F. NAC:
                {{ \Carbon\Carbon::parse($data['paciente']->FechaNacimiento)->format('d/m/Y') }}
            </td>
            <td class="f-13">
                EDAD: {{ $data['paciente']->edad->Edad }} {{ $data['paciente']->edad->TipoEdad }}
            </td>
            <td class="f-14" colspan="2">
                HC. {{ $data['paciente']->NroHistoriaClinica }}
            </td>
        </tr>
        <tr>
            <td class="pl-2 f-13">
                {{ needle($data['paciente']->TipoDocIdentidad)->Descripcion }}: {{ $data['paciente']->NroDocumento }}
            </td>
            <td class="f-13" colspan="3">
                F. / H. INGRESO: {{ \Carbon\Carbon::parse($data['atencion']->FechaIngreso)->format('d/m/Y') }}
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
