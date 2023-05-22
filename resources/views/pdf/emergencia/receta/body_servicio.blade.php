<html>

<body>
<header>
    <table width="100%">
        <tr>
            <td class="title text-center">
                <strong>ORDEN MÉDICA</strong>
            </td>
        </tr>
    </table>
</header>

<table width="100%">
    <tr>
        <td width="75%" class="text-left font-size-11">
            Servicio: {{ strtoupper($cabecera->PuntoCarga) }}
        </td>
        <td width="25%" class="text-right font-size-11">
            N° Ord. Med: {{ $cabecera->idReceta }}
        </td>
    </tr>

    <tr>
        <td class="font-size-11">
            Fecha / Hora de
            atención: {{ date('d-m-Y', strtotime($cabecera->FechaAtencion)) }} {{ date('h:i A', strtotime($cabecera->HoraAtencion)) }}
        </td>

        <td class="text-right font-size-11">
            N° Cuenta: {{ $cabecera->idCuentaAtencion }}
        </td>
    </tr>

    <tr>
        <td class="font-size-11">
            Consultorio: {{ $cabecera->Servicio }}
        </td>

        <td class="text-right font-size-11">
            Edad: {{ $atencion->Edad }} {{ $atencion->TipoEdad }}
        </td>

    </tr>

    <tr>
        <td colspan="2" class="font-size-11">
            Prof. Salud: {{ $cabecera->NombreMedico }}
        </td>
    </tr>

    <tr>
        <td colspan="2" class="font-size-11">
            Paciente: {{ $cabecera->ApellidoPaterno }} {{ $cabecera->ApellidoMaterno }} {{ $cabecera->PrimerNombre }}
            (HC: {{ $cabecera->NroHistoriaClinica }})
        </td>
    </tr>
    <tr>
        <td colspan="2" class="font-size-11">
            Diagnósticos: {{ explode("¨", $atencion->CitaDiagMed)[0] ?? '-' }}
        </td>
    </tr>
</table>

{{-- DIAGNOSTICOS --}}
<table width="100%" class="mt-1">
    <thead>
    <tr>
        <th width="20%" class="font-size-10 text-left border-bottom">TIPO</th>
        <th width="20%" class="font-size-10 text-left border-bottom">CIE 10</th>
        <th width="20%" class="font-size-10 text-left border-bottom">DESCRIPCIÓN</th>
    </tr>
    </thead>
    <tbody>
    @foreach($diagnosticos as $diagnostico)
        <tr>
            <td class="text-left font-size-10">{{ $diagnostico->Tipo }}</td>
            <td class="text-left font-size-10">{{ $diagnostico->codigoCIE10 }}</td>
            <td class="text-left font-size-10">{{ $diagnostico->descripcion }}</td>
        </tr>
    @endforeach

    <tr>
        <td class="text-left border-bottom"></td>
        <td class="text-left border-bottom"></td>
        <td class="text-left border-bottom"></td>
    </tr>
    </tbody>
</table>

{{-- DETALLE --}}

<table width="100%" class="mt-1">
    <thead>
    <tr>
        <th width="80%" class="text-left border-bottom">CONCEPTO</th>
        <th width="20%" class="text-right border-bottom">CANT</th>
    </tr>
    </thead>
    <tbody>
    @foreach($detalles as $detalle)
        <tr>
            <td class="font-size-11">{{ $detalle->nombre }}</td>
            <td class="text-right font-size-11">{{ $detalle->CantidadPedida }}</td>
        </tr>
    @endforeach

    <tr>
        <td class="text-left border-bottom"></td>
        <td class="text-right border-bottom"></td>
    </tr>

    </tbody>
</table>

</body>

</html>
