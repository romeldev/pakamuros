<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        {{ $informe->solicitudes->solicitudAnato->Descripcion }}
    </title>

    {{-- importar hce.css --}}
    {{-- {{ !! cssInLine('css/oficio.css') !! }} --}}
    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
    <style>
        .text-success {
            color: green;
        }
        .text-danger {
            color: red;
        }
    </style>
</head>
<body>
    @php
        use Carbon\Carbon;
        $titulo = $informe->solicitudes->solicitudAnato->Descripcion;
        $tipoSoli = $informe->solicitudes->IdTipoSolicitud;
        $paciente = $informe->solicitudes->atencionAnato->paciente;
        $fechaNacimiento =  $paciente->FechaNacimiento;
        $codSeguro = $informe->solicitudes->atencionAnato->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $informe->solicitudes->atencionAnato->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $paciente->nombre_completo;
        $filiacion = $informe->solicitudes->atencionAnato->DatosAdicionales->SisFiliacion;
        
        $fecha = $informe->FechaRecepcion;
        $fechaFormateada = (new DateTime($fecha))->format('d-m-Y H:i');

        $fechaInf= $informe->updated_at;
        $fechaFormateadaInf = (new DateTime($fechaInf))->format('d-m-Y H:i');

        $usuarioSolicitante = $informe->solicitudes->usuario->ApellidosNombres;
        $usuarioInforme = $informe->usuarioFin->ApellidosNombres;
        $serv = $informe->solicitudes->atencionAnato->IdTipoServicio;
        $consultorio = $informe->solicitudes->atencionAnato->IdServicioIngreso;
        $datosAdicionales = $informe->solicitudes->atencionAnato->datosAdicionales;
        $estabOrigen = null;

        if ($datosAdicionales->IdEstablecimientoOrigen) {
            $estabOrigen = $datosAdicionales->establecimientoOrigen->CodigoNombre;
        } elseif ($datosAdicionales->IdEstablecimientoNoMinsaOrigen) {
            $estabOrigen = $datosAdicionales->establecimientoNoMinsaOrigen->CodigoNombre;
        }
        
        if ($serv != 1) {
            $servActual = $informe->solicitudes->atencionAnato->estanciaActual->servicio->Nombre;
        } else {
            $servActual = $informe->solicitudes->atencionAnato->ServicioIngreso->Nombre;
        }

        $edad = Carbon::parse($fechaNacimiento)->age; // Calcular la edad

        $edadAnios = $fechaNacimiento->diffInYears($fecha);
        $edadMeses = $fechaNacimiento->diffInMonths($fecha) % 12; // Meses restantes después de los años
        $edadDias = $fechaNacimiento->diffInDays($fecha->copy()->subMonths($fechaNacimiento->diffInMonths($fecha))); // Días restantes después de los meses

        // Construir la salida según la edad
        if ($edadAnios > 0) {
            $edadTexto = "{$edadAnios} años";
            if ($edadMeses > 0) {
                $edadTexto .= " y {$edadMeses} meses";
            }
        } elseif ($edadMeses > 0) {
            $edadTexto = "{$edadMeses} meses";
            if ($edadDias > 0) {
                $edadTexto .= " y {$edadDias} días";
            }
        } else {
            $edadTexto = "{$edadDias} días";
        }

    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>
            @if ($tipoSoli == 3 || $tipoSoli == 4 || $tipoSoli == 5)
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
            <td colspan="1" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>EDAD:</b>&nbsp;{{ $edadTexto }}</td>
            <td colspan="1" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>SEXO:</b>&nbsp;{{ $paciente->sexo->Descripcion }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° H. CLÍNICA:</b>&nbsp;{{ $paciente->NumeroHistoria }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>{{ strtoupper($tipoSeguro) }}:</b>&nbsp;{{ $codSeguro ?: 'S/N' }}</td>
        </tr>
        @if ($consultorio != 324)
            <tr>
                <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>P. DE LA SALUD SOLICITANTE:</b>&nbsp;{{ $usuarioSolicitante }}
                </td>
                <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>FECHA DE RECEPCIÓN:</b>&nbsp;{{ $fechaFormateada }}
                </td>
            </tr>
            <tr>
                <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>P. DE LA SALUD EMITE INFORME:</b>&nbsp;{{ $usuarioInforme }}
                </td>
                <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>PROCEDENCIA:</b>&nbsp;{{ $servActual }}
                </td>
            </tr>
            @else
            <tr>
                <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>MÉDICO EMITE INFORME:</b>&nbsp;{{ $usuarioInforme }}
                </td>
                <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>FECHA DE RECEPCIÓN:</b>&nbsp;{{ $fechaFormateada }}
                </td>
            </tr>
            <tr>
                <td colspan="6" style="vertical-align: middle; border: 1px solid black;">
                    &nbsp;<b>PROCEDENCIA:</b>&nbsp;{{ $estabOrigen }}
                </td>
            </tr>
        @endif
    </table>
    <br>
    <table style="margin-bottom: 0px; border: 1px solid black; border-collapse: collapse; background-color: #d3b4fc;" width="100%">
        <tr>
            <td width="80%" style="text-align: center; vertical-align: middle; border: 1px solid black;" height="35px">
                <h2>{{$titulo}}
                    @if($informe->solicitudes->Correlativo != null) [{{ $informe->solicitudes->Correlativo }}]
                    @endif
                </h2>
            </td>
            <td width="20%" style="text-align: center; vertical-align: middle; border: 1px solid black;">Fecha Informe: <br>
                <span style="font-size: 14px;"><b>{{$fechaFormateadaInf}}</b></span>
            </td>
        </tr>
    </table>

    <br><br>
    @if ($tipoSoli != 3)
        <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
            {{-- VARIABLES --}}
            @if ($informe->informeMicro && $informe->informeMicro->diagnosticosInf->count() > 0)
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
                @foreach ($informe->informeMicro->diagnosticosInf as $diagnostico)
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
            <tr>
                <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="30px">
                    &nbsp;<b>DESCRIPCIÓN MICROSCÓPICA:</b>
                </td>
            </tr>
            <tr>
                <td colspan="3" style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;{!! $formattedMicro !!}
                </td>
            </tr>
                <tr>
                    <td colspan="3" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="30px">
                        &nbsp;<b>DESCRIPCIÓN MACROSCÓPICA:</b>
                    </td>
                </tr>
                <tr>
                    <td colspan="3" style="vertical-align: middle; border: 1px solid black;" height="40px">
                        &nbsp;{!! $formattedMacro !!}
                    </td>
                </tr>
        </table>
    @else
        <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
            {{-- VARIABLES --}}
            <tr>
                <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;" height="40px">
                    <b><h3>REPORTE CITOLÓGICO</h3></b>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f0f0f0" height="30px">
                    &nbsp;<b>MÉTODO DE LA EVALUACIÓN:</b>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;{{ $informe->informeCervico->evaluacion->Descripcion }}
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f0f0f0" height="30px">
                    &nbsp;<b>ORIGEN DE LA MUESTRA:</b>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;{{ $informe->informeCervico->origenMuestra->Descripcion }}
                </td>
            </tr>

            <tr>
                <td width="50%" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f0f0f0" height="30px">
                    &nbsp;<b>CALIDAD DE LA MUESTRA</b>
                </td>
                <td style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f0f0f0" height="30px">
                    &nbsp;<b>
                        @if($informe->informeCervico->CalidadMuestra == 1)
                            COMPONENTE ENDOCERVICAL 
                        @else
                            MOTIVO
                        @endif</b>
                </td>
            </tr>
            <tr>
                <td style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;{{ $informe->informeCervico->CalidadMuestra == 1 ? 'Satisfactoria' : 'Insatisfactoria' }}
                </td>
                <td style="vertical-align: middle; border: 1px solid black;" height="40px">
                    &nbsp;@if($informe->informeCervico->CalidadMuestra == 1)
                        {{ $informe->informeCervico->ComponenteEndo == 1 ? 'Presente' : 'Ausente' }}
                    @else
                        {{ $informe->informeCervico->MotivoSatis}}
                    @endif
                </td>
            </tr>
            @if($informe->informeCervico->CalidadMuestra == 1)
                <tr>
                    <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8" height="30px">
                        &nbsp;<b>INTERPRETACIÓN:</b>
                    </td>
                </tr>
                @if ($informe->informeCervico->Negativo == 1)
                <tr>
                    <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #ffffff" height="30px">
                        &nbsp;<b>NEGATIVO PARA LESIÓN INTRAEPITELEAL O MALIGNIDAD:
                            <span style="font-size: 16px;" class="{{ $informe->informeCervico->Negativo == 1 ? 'text-success' : 'text-danger' }}">
                                {{ $informe->informeCervico->Negativo == 1 ? '[✔]' : '[✖]' }}
                            </span>
                        </b>
                    </td>
                </tr>
                @else
                <tr>
                    <td colspan="2" style="vertical-align: middle; border: 1px solid black;" height="40px">
                        &nbsp;{{ $informe->informeCervico->anormalidad->Descripcion }}
                    </td>
                </tr>
                @endif
                
                @if ($informe->informeCervico && 
                    ($informe->informeCervico->detalleOrganismos->count() > 0 || 
                    $informe->informeCervico->detallesCambiosCel->count() > 0))
                    
                    {{-- Verificar si hay datos en ambas columnas --}}
                    @php
                        $showBothColumns = (
                            $informe->informeCervico->detalleOrganismos->count() > 0 && 
                            $informe->informeCervico->detallesCambiosCel->count() > 0
                        );
                    @endphp

                    {{-- Cabecera de la tabla --}}
                    <tr>
                        @if ($showBothColumns)
                            {{-- Caso 1: Ambos tienen datos --}}
                            <th height="30px" style="width: 50%; text-align: center; border: 1px solid black; background-color: #f0f0f0;">ORGANISMOS</th>
                            <th height="30px" style="width: 50%; text-align: center; border: 1px solid black; background-color: #f0f0f0;">CAMBIOS CELULARES</th>
                        @else
                            {{-- Caso 2 o 3: Solo una columna --}}
                            <th colspan="2" height="30px" style="width: 100%; text-align: center; border: 1px solid black; background-color: #f0f0f0;">
                                @if ($informe->informeCervico->detalleOrganismos->count() > 0)
                                    ORGANISMOS
                                @else
                                    CAMBIOS CELULARES REACTIVOS ASOCIADOS CON:
                                @endif
                            </th>
                        @endif
                    </tr>

                    {{-- Filas de datos --}}
                    @php
                        $maxRows = max(
                            $informe->informeCervico->detalleOrganismos->count(),
                            $informe->informeCervico->detallesCambiosCel->count()
                        );
                    @endphp

                    @for ($i = 0; $i < $maxRows; $i++)
                        <tr>
                            @if ($showBothColumns)
                                {{-- Caso 1: Ambos tienen datos --}}
                                <td height="20px" style="width: 50%; vertical-align: middle; text-align: left; border: 1px solid black;">
                                    {{ $informe->informeCervico->detalleOrganismos[$i]->organismos->Descripcion ?? '' }}
                                </td>
                                <td height="20px" style="width: 50%; vertical-align: middle; text-align: left; border: 1px solid black;">
                                    {{ $informe->informeCervico->detallesCambiosCel[$i]->cambiosCelulares->Descripcion ?? '' }}
                                </td>
                            @else
                                {{-- Caso 2 o 3: Solo una columna --}}
                                <td height="20px" colspan="2" style="vertical-align: middle; width: 100%; text-align: left; border: 1px solid black;">
                                    @if ($informe->informeCervico->detalleOrganismos->count() > 0)
                                        {{ $informe->informeCervico->detalleOrganismos[$i]->organismos->Descripcion ?? '' }}
                                    @else
                                        {{ $informe->informeCervico->detallesCambiosCel[$i]->cambiosCelulares->Descripcion ?? '' }}
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endfor
                @endif
                @if ($informe->informeCervico->OtrosHallazgos != null)
                    <tr>
                        <td colspan="2" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #f0f0f0" height="30px">
                            &nbsp;<b>OTROS HALLAZGOS:</b>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2" style="vertical-align: middle; border: 1px solid black;" height="40px">
                            &nbsp;{{ $informe->informeCervico->OtrosHallazgos }}
                        </td>
                    </tr>
                @endif
                
            @endif
        </table>
    @endif
    <br><br> 
    {{-- <table width="40%" style="border: 1px solid black; border-collapse: collapse; margin-left: 250px; margin-top: 10px;" >
        <tr>
            <td style="text-align: center; vertical-align: bottom; border: 1px solid black;" height="180px">FIRMA Y SELLO DEl ASISTENTE RESPONSABLE</td>
        </tr>
    </table> --}}
</body>
</html>
