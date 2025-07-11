<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>
        REPORTE {{ $atencion->ServicioIngreso->Nombre }}
    </title>

    {{-- <link rel="stylesheet" href="{{ asset('css/oficio.css') }}"> --}}
    {!! cssInLine('css/oficio.css') !!}
</head>
<body>
    @php
        use Carbon\Carbon;
        $citaMotivo = $atencion->atencionCe->CitaMotivoJson;
        $datosAdicionales = $atencion->DatosAdicionales;
        $codSeguro = $atencion->DatosAdicionales->SisFiliacion->CodigoAsegurado;
        $tipoSeguro = $atencion->fuenteFinanciamiento->Descripcion;
        $nombreCompleto = $atencion->paciente->nombre_completo;
        $fecha = $atencion->paciente->FechaNacimiento;
        $fechaNac= (new DateTime($fecha))->format('d/m/Y');
    @endphp

    {{-- TITULO --}}
    <div class="text-center">
        <h1>INFORME {{ $atencion->ServicioIngreso->Nombre }}</h1>
    </div>

    {{-- <br> --}}
    {{-- DATOS DEL PACIENTE --}}
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="8" height="30px" style="vertical-align: middle; text-align: center; border: 1px solid black; background-color: #d8d8d8;"><strong>DATOS DEL PACIENTE</strong></td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>NOMBRE:</b>&nbsp;{{ $nombreCompleto }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>{{ strtoupper($atencion->paciente->docIdentidad->Descripcion) }}:</b>&nbsp;{{ $atencion->paciente->NroDocumento }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>SEXO:</b>&nbsp;{{ $atencion->paciente->sexo->Descripcion }}</td>
        </tr>
        <tr>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>EDAD:</b>&nbsp;{{ $atencion->paciente->EdadText }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° ARCHIVO:</b>&nbsp;{{ $atencion->paciente->NroHistoriaClinica }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>{{ strtoupper($tipoSeguro) }}:</b>&nbsp;{{ $codSeguro ?: 'S/N' }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>F. NAC:</b>&nbsp;{{ $fechaNac }}</td>
        </tr>
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>DIRECCIÓN:</b>&nbsp;{{ $atencion->paciente->DireccionDomicilio }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>TELÉFONO:</b>&nbsp;{{ $atencion->paciente->Telefono }}</td>

        </tr>
        <tr>
            <td colspan="8" height="30px" style="vertical-align: middle; text-align: center; border: 1px solid black; background-color: #d8d8d8;"><strong>DATOS DE LA ATENCIÓN</strong></td>
        </tr>
        <tr>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° CUENTA:</b>&nbsp;{{ $atencion->IdCuenta }}</td>
            <td colspan="4" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>CONSULTORIO:</b>&nbsp;{{ $atencion->ServicioIngreso->Nombre }}</td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>FECHA Y HORA:</b>&nbsp;{{ $atencion->FechaHoraIngreso2 ?? '' }}</td>
        </tr>
        @if ($atencion->Origen->Codigo==='R')
        <tr>
            <td colspan="6" height="20px" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>ESTABLECIMIENTO DE REFERENCIA:</b>&nbsp;{{ $datosAdicionales->EstablecimientoOrigen->Nombre }} </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">&nbsp;<b>N° DE REFERENCIA:</b>&nbsp;{{ $datosAdicionales->NroReferenciaOrigen }}</td>
        </tr>
        @endif
    </table>
    <!-- Añade esta sección -->
    <br> <br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <!-- Cabecera -->
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>MOTIVO</strong>
            </td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $atencion->topicoMotivo->Motivo ?? $citaMotivo->MotivoConsulta }}
                </div>
            </td>
        </tr>
        <!-- Gestante -->
        @if ($atencion->paciente->IdTipoSexo == 2)
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>CONDICIÓN MATERNA [{{ strtoupper($atencion->condicionMaterna->Descripcion) }}]</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    FECHA PROBABLE DE PARTO: {{ $atencion->FechaProbableParto ? $atencion->FechaProbableParto->format('d-m-Y') : '' }}
                </div>
            </td>
            {{-- <td colspan="1" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    Altura Uterina: {{ $atencion->AlturaUterina }}
                </div>
            </td> --}}
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    EDAD GESTACIONAL: {{ $atencion->EdadGestacionalSemanas ?? 0 }} SEMANAS, {{  
                                         $atencion->EdadGestacionalDias ?? 0 }} DIAS
                </div>
            </td>
        </tr>
        @endif
        <!-- Diagnsoticos -->
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>DIAGNÓSTICOS</strong>
            </td>
        </tr>
        @foreach ($atencion->AtencionDiagnosticos as $item)
        <tr>
            <td colspan="1" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $item->Diagnostico->Codigo }}
                </div>
            </td>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $item->Diagnostico->Descripcion }}
                </div>
            </td>
            <td colspan="1" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $item->SubClasificacionDx->Descripcion }}
                </div>
            </td>
        </tr>
        @endforeach
        <!-- PROCEDIMIENTOS OPERATIVOS -->
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>PROCEDIMIENTOS OPERATIVOS</strong>
            </td>
        </tr>
        @foreach ($atencion->Procedimientos as $procedimiento)
        <tr>
            <td colspan="1" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $procedimiento->Producto->Codigo }}
                </div>
            </td>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $procedimiento->Producto->Nombre }} ({{ $procedimiento->diagnostico->CodigoCIE10 }})
                </div>
            </td>
            <td colspan="1" height="20px" style="text-align: center; vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $procedimiento->CantidadEjecutada }} de {{ $procedimiento->CantidadSolicitada }}
                </div>
            </td>
        </tr>
        @endforeach 
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>CONDICIÓN / EVOLUCIÓN</strong>
            </td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $atencion->condicionAlta->Descripcion }}
                </div>
            </td>
        </tr>
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>PRÓXIMA CITA</strong>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="50%" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>DESTINO:</b>&nbsp;{{ $atencion->DestinoAtencion->Descripcion }}
            </td>
            <td colspan="2" height="20px" style="vertical-align: middle; border: 1px solid black;">
                    @if ($atencion->DestinoAtencion->Codigo === 'C')
                        &nbsp;<b>Contrareferencia al establecimiento:</b>
                        &nbsp;{{ $datosAdicionales->EstablecimientoDestino->Nombre }}
                        @if ($datosAdicionales->NroReferenciaDestino)
                            &nbsp;<b>N° de contrareferencia: </b>
                            &nbsp;{{ $datosAdicionales->NroReferenciaDestino }}
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'R')
                        &nbsp;<b>Referencia al establecimiento: </b>
                        &nbsp;{{ $datosAdicionales->EstablecimientoDestino->Nombre }}
                        @if ($datosAdicionales->NroReferenciaDestino)
                            &nbsp;<b>N° de referencia: </b>
                            &nbsp;<span>{{ $datosAdicionales->NroReferenciaDestino }}
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'I')
                        @if ($datosAdicionales->ProximaCita)
                            &nbsp;<b>FECHA PRÓXIMA CITA:</b>
                            &nbsp;{{ $datosAdicionales->ProximaCita->format('d/m/Y') }}
                        @endif
                    @endif
                    @if ($atencion->DestinoAtencion->Codigo === 'H')
                        <strong>Servicio de hospitalización: </strong>
                    @endif
            </td>
        </tr>
        <tr>
            <td colspan="4" height="25px" style="text-align: center; vertical-align: middle; border: 1px solid black; background-color: #d8d8d8;">
                <strong>OBSERVACIONES</strong> 
            </td>
        </tr>
        <tr>
            <td colspan="4" height="50px" style="text-align: left; vertical-align: middle; border: 1px solid black;">
                <div style="margin-left: 4px;">
                    {{ $atencion->AtencionCe->CitaObservaciones }}
                </div>
            </td>
        </tr>
    </table>
    
    <br><br><br>
    <table style="border: 1px solid black; border-collapse: collapse;" width="100%">
        <tr>
            <td colspan="6" height="30px" style="vertical-align: middle; text-align: center; border: 1px solid black; background-color: #d8d8d8;"><strong>RESPONSABLE DE LA ATENCIÓN</strong></td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>NOMBRE:</b>&nbsp;{{ $atencion->MedicoIngreso->Empleado->ApellidosNombres }}
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                &nbsp;<b>{{ strtoupper($atencion->MedicoIngreso->Empleado->TipoDocumento->Descripcion) }}:</b>
                &nbsp;{{ $atencion->MedicoIngreso->Empleado->NroDocumento }}
            </td>
        </tr>
        <tr>
            <td colspan="4" height="20px" style="vertical-align: middle; border: 1px solid black;">
                @if ($atencion->MedicoEgreso->Empleado && $atencion->MedicoEgreso->Empleado->tipoEmpleado)
                    &nbsp;<b>ESPECIALIDAD:</b>
                    &nbsp;{{  strtoupper($atencion->MedicoEgreso->Empleado->tipoEmpleado->Descripcion ?? null)}}
                @endif
            </td>
            <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                @if ($atencion->MedicoIngreso->Colegiatura)
                    &nbsp;<b>COLEGIATURA:</b>&nbsp;{{ $atencion->MedicoIngreso->Colegiatura }}
                @endif
            </td>
            {{-- <td colspan="2" style="vertical-align: middle; border: 1px solid black;">
                @if ($atencion->MedicoIngreso->rne)
                    &nbsp;<b>RNE:</b>&nbsp;{{ $atencion->MedicoIngreso->rne }}
                @endif
            </td> --}}
        </tr>
    </table>
</body>
</html>
