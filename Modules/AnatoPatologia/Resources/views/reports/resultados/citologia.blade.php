<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        @if ($informe->solicitudes->IdTipoSolicitud==1)
            Biopsias y Piezas Quirúrgicas
        @endif
        @if ($informe->solicitudes->IdTipoSolicitud==2)
            Estudio Transoperatorio
        @endif
        @if ($informe->solicitudes->IdTipoSolicitud==4)
            Citología Especial
        @endif
        @if ($informe->solicitudes->IdTipoSolicitud==5)
            Citología Especial - BAAF
        @endif
        @if ($informe->solicitudes->IdTipoSolicitud==6)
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
        $tipoSoli = $informe->solicitudes->IdTipoSolicitud;
        $paciente = $informe->solicitudes->atencionAnato->paciente;
        $codSeguro = $informe->solicitudes->atencionAnato->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $informe->solicitudes->atencionAnato->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $informe->solicitudes->atencionAnato->DatosAdicionales->SisFiliacion;
        $fecha = $informe->FechaRecepcion;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y H:i');
        $fechaInf= $informe->updated_at;
        $fechaFormateadaInf = (new DateTime($fechaInf))->format('d-m-Y H:i');

        $usuarioSolicitante = $informe->solicitudes->usuario->ApellidosNombres;
        $usuarioInforme = $informe->usuario->ApellidosNombres;
        $serv = $informe->solicitudes->atencionAnato->IdTipoServicio;
        
        if ($serv != 1) {
            $servActual = $informe->solicitudes->atencionAnato->estanciaActual->servicio->Nombre;
        } else {
            $servActual = $informe->solicitudes->atencionAnato->ServicioIngreso->Nombre;
        }

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>
            @if ($tipoSoli == 4 || $tipoSoli == 5)
                INFORME DE CITOPATOLOGÍA
            @else
                INFORME DE PATOLOGÍA QUIRÚRGICA
            @endif
        </h1> <br>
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
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>MÉDICO SOLICITANTE:</b>&nbsp;{{ $usuarioSolicitante }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>FECHA DE RECEPCIÓN:</b>&nbsp;{{ $fechaFormateada }}
            </td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>EMITE INFORME:</b>&nbsp;{{ $usuarioInforme }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>PROCEDENCIA:</b>&nbsp;{{ $servActual }}
            </td>
        </tr>
    </table>
    <br>
    <table style="margin-bottom: 0px; border: 1px solid black; border-collapse: collapse; background-color: #d3b4fc;" width="100%">
        <tr>
            <td width="80%" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                <h2>{{$informe->solicitudes->solicitudAnato->Descripcion}}</h2>
            </td>
            <td width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha Informe: <br>
                <span style="font-size: 14px;"><b>{{$fechaFormateadaInf}}</b></span>
            </td>
        </tr>
    </table>

    <br><br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        {{-- VARIABLES --}}
        @if ($informe->detalleCitologiaInf && $informe->detalleCitologiaInf->diagnosticosInf->count() > 0)
            <tr>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #d8d8d8;" height="25px">
                    CIE 10
                </th>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #d8d8d8;" height="25px">
                    Diagnóstico
                </th>
                <th style="text-align: center; vertical-align: middle; border: 1px solid black; padding: 5px; background-color: #d8d8d8;" height="25px">
                    Tipo
                </th>
            </tr>
            @foreach ($informe->detalleCitologiaInf->diagnosticosInf as $diagnostico)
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
    </table> <br><br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        @if ($tipoSoli != 6)
        <tr>
            <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="30px">
                &nbsp;<b>DESCRIPCIÓN MICROSCÓPICA:</b>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="vertical-align: middle; border: 1px solid black;" height="40px">
                &nbsp;{{ $informe->detalleCitologiaInf->DescripcionMicro }}
            </td>
        </tr>
            <tr>
                <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="30px">
                    &nbsp;<b>DESCRIPCIÓN MACROSCÓPICA:</b>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;{{ $informe->detalleCitologiaInf->DescripcionMacro }}
                </td>
            </tr>
        @endif
    </table>
    <br><br>
    <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DE LA ENFERMERA RESPONSABLE</td>
        </tr>
    </table>
</body>
</html>
