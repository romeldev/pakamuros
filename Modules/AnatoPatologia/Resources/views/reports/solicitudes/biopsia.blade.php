<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @if ($solicitude->IdTipoSolicitud==1)
            Biopsias y Piezas Quirúrgicas
        @endif
        @if ($solicitude->IdTipoSolicitud==2)
            Estudio Transoperatorio
        @endif
        @if ($solicitude->IdTipoSolicitud==6)
            Revisión de Láminas
        @endif
    </title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    <link rel="stylesheet" href="{{ asset('css/oficio.css') }}">
    {{-- {!! cssInLine('css/oficio.css') !!} --}}
</head>
<body>
    @php
        use Carbon\Carbon;

        $paciente = $solicitude->atencionAnato->paciente;
        $codSeguro = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $solicitude->atencionAnato->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $solicitude->atencionAnato->DatosAdicionales->SisFiliacion;
        $fecha = $solicitude->FechaRegistro;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');
        $usuario = $solicitude->usuario->ApellidosNombres;
        $profesion = $solicitude->usuario->tipoEmpleado->Descripcion;
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>SOLICITUD DE EXAMEN ANATOPATOLÓGICO</h1>
    </div>

    {{-- <br> --}}
    {{-- DATOS DEL PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>APELLIDOS Y NOMBRES:</b>&nbsp;{{ $nombreCompleto }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>{{ strtoupper($paciente->docIdentidad->Descripcion) }}:</b>&nbsp;{{ $paciente->NroDocumento }}
            </td>
        </tr>
        <tr>
            <td colspan="1" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>EDAD:</b>&nbsp;{{ $paciente->EdadText }}</td>
            <td colspan="1" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>SEXO:</b>&nbsp;{{ $paciente->sexo->Descripcion }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° HISTORIA CLÍNICA:</b>&nbsp;{{ $paciente->NumeroHistoria }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>{{ strtoupper($tipoSeguro) }}:</b>&nbsp;{{ $codSeguro ?: 'S/N' }}</td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>DOMICILIO:</b>&nbsp;{{ $paciente->DireccionDomicilio }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>TELÉFONO:</b>&nbsp;{{ $paciente->Telefono }}</td>
        </tr>
    </table>
    <br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td width="80%" colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d3b4fc;" height="35px">
                <h2>{{$solicitude->solicitudAnato->Descripcion}}</h2>
            </td>
            <td width="20%" colspan="1" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d3b4fc;">Fecha: <br>
                <span style="font-size: 14px;"><b>{{$fechaFormateada}}</b></span>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>DIAGNÓSTICOS MÉDICOS - CLÍNICOS</h4></b>
            </td>
        </tr>

        @if ($solicitude->detallesBiospia && $solicitude->detallesBiospia->diagnosticos->count() > 0)
            <tr>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                    CIE 10
                </th>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                    Diagnóstico
                </th>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #f0f0f0;" height="25px">
                    Tipo
                </th>
            </tr>
            @foreach ($solicitude->detallesBiospia->diagnosticos as $diagnostico)
                <tr>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                        {{ $diagnostico->Codigo }}
                    </td>
                    <td style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                        {{ $diagnostico->Descripcion }}
                    </td>
                    <td style="text-align: center; vertical-align: middle; border: 1px solid black; padding-left: 5px" height="20px">
                        {{ $diagnostico->Tipo }}
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="3" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="35px">
                    No hay exámenes registrados.
                </td>
            </tr>
        @endif
        <tr><td style="border-left: 1px solid white; border-right: 1px solid white;"><br></td></tr>
        {{-- VARIABLES --}}
        <tr>
            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>MOTIVO DE {{$solicitude->solicitudAnato->Descripcion}}</h4></b>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                {{ $solicitude->detallesBiospia->MotivoEstudio }}
            </td>
        </tr>
        {{-- VARIABLES --}}
        <tr>
            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>DATOS CLÍNICOS, ENDOSCÓPICOS Y/O IMAGENOLÓGICOS DE IMPORTANCIA</h4></b>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                {{ $solicitude->detallesBiospia->DatosClinicos }}
            </td>
        </tr>
        {{-- VARIABLES --}}
        <tr>
            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>DATOS DE MUESTRA</h4></b>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="vertical-align: middle; border: 1px solid black; padding-left: 5px" height="50px">
                {{ $solicitude->detallesBiospia->DatosMuestra }}
            </td>
        </tr>
    </table>
    <br><br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        {{-- VARIABLES --}}
        <tr>
            <td style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="35px">
                <b><h4>PERSONAL RESPONSABLE DE OBTENCIÓN DE MUESTRAS</h4></b>
            </td>
        </tr>
        <tr>
            <td height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>APELLIDOS Y NOMBRES:</b>&nbsp;{{ $usuario }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                &nbsp;<b>PROFESIÓN/CARGO:</b>&nbsp;{{ $profesion }}
            </td>
        </tr>
        <tr>
            <td style="vertical-align: middle; border: 1px solid black;" height="20px">
                &nbsp;<b>FECHA DE OBTENCIÓN DE MUESTRA:</b>&nbsp;{{ $fecha }}
            </td>
        </tr>
    </table>
    <br><br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
