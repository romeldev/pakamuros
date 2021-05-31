<html>

<body>
<header>
    <table width="100%">
        <tr>
            <td class="title text-center">
                <strong>RECETA MÉDICA</strong>
            </td>
        </tr>
    </table>
</header>

<table width="100%">
    <tr>
        <td width="50%" class="text-left font-size-11">
            Fecha / Hora de
            atención: {{ date('d-m-Y', strtotime($cabecera->FechaAtencion)) }} {{ date('h:i A', strtotime($cabecera->HoraAtencion)) }}
        </td>
        <td width="50%" class="text-right font-size-11">
            F. Vigencia: {{ date('d-m-Y', strtotime($cabecera->fechaVigencia)) }}
        </td>
    </tr>

    <tr>
        <td class="font-size-11">
            Paciente: {{ $cabecera->ApellidoPaterno }} {{ $cabecera->ApellidoMaterno }} {{ $cabecera->PrimerNombre }}
            (HC: {{ $cabecera->NroHistoriaClinica }})
        </td>

        <td class="text-right font-size-11">
            Edad: {{ $atencion->Edad }} {{ $atencion->TipoEdad }}
        </td>
    </tr>

    <tr>
        <td class="font-size-11">
            Tipo Financiamiento: {{ $cabecera->descripcion }}
        </td>

        <td class="text-right font-size-11">
            N° Cuenta: <strong>{{ $cabecera->idCuentaAtencion }}</strong>
        </td>
    </tr>

    <tr>
        <td class="border-box font-size-11">
            @if($seguro)
                {{ $seguro->cDisa }} {{ $seguro->cFormato }} {{ $seguro->cNumero }}
            @endif
        </td>

        <td class="border-box font-size-11">
            ESPECIALIDAD: {{ $cabecera->NombreEspecialidad }}
        </td>
    </tr>

    <tr>
        <td class="border-box font-size-11">
            SERVICIO: {{ $cabecera->TipoServicio }}
        </td>

        <td class="border-box font-size-11">
            CONSULTORIO: {{ $cabecera->Servicio }}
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
        <th width="80%" class="font-size-10 text-left border-bottom">MEDICAMENTO O INSUMO - CONCENTRACIÓN - FORM. FARM</th>
        <th width="20%" class="font-size-10 text-right border-bottom">CANT</th>
    </tr>
    </thead>
    <tbody>
    @foreach($detalles as $detalle)
        <tr>
            <td class="font-size-10">{{ $detalle->Codigo }} {{ $detalle->Nombre }}</td>
            <td class="text-right font-size-10">{{ $detalle->CantidadPedida }}</td>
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
