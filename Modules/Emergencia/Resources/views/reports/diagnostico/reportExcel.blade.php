<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$tipoServicio == 'H' ? 'HOSPITALIZACIÓN' : 'EMERGENCIA'}} {{ $filtro == 'I' ? 'INGRESOS' : 'EGRESOS'}}</title>
</head>
<body>

    @php
    use Carbon\Carbon;
    @endphp
    <table width="100%">
        <thead>
            <tr>
                <th colspan="32" align="center"><strong>{{$tipoServicio == 'H' ? 'HOSPITALIZACIÓN' : 'EMERGENCIA'}} {{ $filtro == 'I' ? 'INGRESOS' : 'EGRESOS'}}  [ DESDE :{{$fechaInicio}} HASTA : {{$fechaFin}} ]</strong></th>
            </tr>
            <tr>
               <th colspan="31"></th>
               <th colspan="8" rowspan="2">DX Ingresos</th>
               <th colspan="8" rowspan="2">DX Egresos</th> 
               <th colspan="40">Transferencias</th> 
               <th colspan="8" rowspan="2">Diagnósticos Transferencias</th>
            </tr>
            <tr>
                <th colspan="31"></th>
                @foreach (range(1,8) as $item)
                    <th colspan="5"><strong>T. 0{{$item}}</strong></th>
                @endforeach
            </tr>
            <tr>
                <th><strong>#</strong></th>
                <th><strong>Nro Cuenta</strong></th>
                <th><strong>Nro Archivo</strong></th>
                <th><strong>Nro Historia</strong></th>
                <th><strong>Apellido Paterno</strong></th>
                <th><strong>Apellido Materno</strong></th>
                <th><strong>Primer Nombre</strong></th>
                <th><strong>Sexo</strong></th>
                <th><strong>Edad Aten.</strong></th>
                <th><strong>TipoEdad</strong></th>
                <th><strong>Departamento</strong></th>
                <th><strong>Provincia</strong></th>
                <th><strong>Distrito</strong></th>
                <th><strong>Centro Poblado</strong></th>
                <th><strong>Fuente Financiamiento</strong></th>
                <th><strong>Fecha Ingreso</strong></th>
                <th><strong>Hora Ingreso</strong></th>
                <th><strong>Fecha Egreso</strong></th>
                <th><strong>Hora Egreso</strong></th>
                <th><strong>Condición de Alta</strong></th>
                <th><strong>Servicio Ingreso</strong></th>
                <th><strong>Servicio Egreso</strong></th>
                <th><strong>Tipo Alta</strong></th>
                <th><strong>Correlativo Fua</strong></th>
                <th><strong>Ubicación Historia</strong></th>
                <th><strong>Empleado Movimiento Historia</strong></th>
                <th><strong>Usuario Digitación</strong></th>
                <th><strong>Fecha Digitación</strong></th>
                <th><strong>Gravedad</strong></th>
                <th><strong>Presión</strong></th>
                <th><strong>Temperatura</strong></th>
                <th><strong>Saturación</strong></th>
                <th><strong>Frec. Respitatoria</strong></th>
                <th><strong>Frec. Cardiaca</strong></th>
                <!-- DX INGRESOS -->
                @foreach (range(1,8) as $item)
                <th><strong>DX 0{{$item}}</strong></th>
                @endforeach
                <!-- DX EGRESOS -->
                @foreach (range(1,8) as $item)
                    <th><strong>DX 0{{$item}}</strong></th>
                @endforeach
                 <!-- TRANSFERENCIAS -->
                @foreach (range(1,8) as $item)
                    <th><strong>Servicio</strong></th>
                    <th><strong>F. Ingreso</strong></th>
                    <th><strong>F. Egreso</strong></th>
                    <th><strong>Medico Deriva</strong></th>
                    <th><strong>Medico Recibe</strong></th>
                    
                @endforeach
                <!-- TRANSFERENCIAS DX -->
                @foreach (range(1,8) as $item)
                    <th><strong>DX 0{{$item}}</strong></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($atenciones as $key => $atencion)

                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $atencion->IdCuentaAtencion }}</td>
                    <td>{{ $atencion->paciente->NroHistoriaClinica }}</td>
                    <td>{{ $atencion->paciente->NroDocumento }}</td>
                    <td>{{ $atencion->paciente->ApellidoPaterno }}</td>
                    <td>{{ $atencion->paciente->ApellidoMaterno }}</td>
                    <td>{{ $atencion->paciente->PrimerNombre }}</td>
                    <td>{{ $atencion->paciente->sexo->Descripcion }}</td>
                    <td>{{ $atencion->Edad }}</td>
                    <td>{{ $atencion->tipoEdad->Codigo }}</td>
                    <td>{{ $atencion->paciente->distritoDomicilio->provincia->departamento->Nombre }}</td>
                    <td>{{ $atencion->paciente->distritoDomicilio->provincia->Nombre }}</td>
                    <td>{{ $atencion->paciente->distritoDomicilio->Nombre }}</td>
                    <td>{{ $atencion->paciente->centroPobladoProcedencia->Nombre }}</td>
                    <td>{{ $atencion->fuenteFinanciamiento->Descripcion }}</td>
                    <td>{{ Carbon::parse($atencion->FechaIngreso)->format('d-m-Y') }}</td>
                    <td>{{ Carbon::parse($atencion->HoraIngreso)->format('H:i:s') }}</td>
                    <td>{{ $atencion->FechaEgreso ? Carbon::parse($atencion->FechaEgreso)->format('d-m-Y') : '' }}</td>
                    <td>{{ $atencion->FechaEgreso ? Carbon::parse($atencion->HoraEgreso)->format('H:i:s') : '' }}</td>
                    <td>{{ $atencion->condicionAlta->Descripcion }}</td>
                    <td>{{ $atencion->servicioIngreso->Nombre }}</td>
                    <td>{{ $atencion->FechaEgreso ? $atencion->servicioEgreso->Nombre : '' }}</td>
                    <td>{{ $atencion->tipoAlta->Descripcion }}</td>
                    <td>{{ $atencion->fua ? $atencion->fua->Lote.'-'.$atencion->fua->Correlativo : '' }}</td>
                    <td>{{ $atencion->paciente->ultimoMovimiento->Destino->Nombre ?? '' }}</td>
                    <td>{{ $atencion->paciente->ultimoMovimiento->empleadoArchivo->ApellidosNombres ?? '' }}</td>
                    <td>{{ $atencion->cuenta->usuarioCrea->ApellidoPaterno }} {{ $atencion->cuenta->usuarioCrea->ApellidoMaterno }} {{ $atencion->cuenta->usuarioCrea->Nombres }}</td>
                    <td>{{ Carbon::parse($atencion->cuenta->FechaCreacion)->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $atencion->gravedad->Descripcion }}</td>
                    @if ($tipoServicio == 'H')
                        <td>{{ $atencion->atencionCe->TriajePresion }}</td>
                        <td>{{ $atencion->atencionCe->TriajeTemperatura }}</td>
                        <td>{{ $atencion->atencionCe->TriajeSaturacion }}</td>
                        <td>{{ $atencion->atencionCe->TriajeFrecRespiratoria }}</td>
                        <td>{{ $atencion->atencionCe->TriajeFrecCardiaca }}</td>
                    @else
                        @if ($filtro == 'I')
                            <td>{{ $atencion->triajeIngreso->signosVitales->Presion }}</td>
                            <td>{{ $atencion->triajeIngreso->signosVitales->Temp }}</td>
                            <td>{{ $atencion->triajeIngreso->signosVitales->Sato2 }}</td>
                            <td>{{ $atencion->triajeIngreso->signosVitales->Fr }}</td>
                            <td>{{ $atencion->triajeIngreso->signosVitales->Fc }}</td>
                        @else
                            <td>{{ $atencion->ultimosSignosVitalesEnf->Presion }}</td>
                            <td>{{ $atencion->ultimosSignosVitalesEnf->Temp }}</td>
                            <td>{{ $atencion->ultimosSignosVitalesEnf->Sato2 }}</td>
                            <td>{{ $atencion->ultimosSignosVitalesEnf->Fr }}</td>
                            <td>{{ $atencion->ultimosSignosVitalesEnf->Fc }}</td> 
                        @endif
                        
                    @endif

                    <!-- DX INGRESO -->
                    @foreach (range(0,7) as $index)
                        <td>    
                            @if ( isset($atencion->atencionDiagnosticosIngreso[$index]))
                                {{$atencion->atencionDiagnosticosIngreso[$index]->diagnostico->CodigoCIE10}}
                            @endif 
                        </td>
                    @endforeach
                    <!-- DX EGRESO -->
                    @foreach (range(0,7) as $index)
                        <td>    
                            @if ( isset($atencion->atencionDiagnosticosEgreso[$index]))
                                {{$atencion->atencionDiagnosticosEgreso[$index]->diagnostico->CodigoCIE10}}
                            @endif 
                        </td>
                    @endforeach
                    <!-- TRANSFERENCIA -->
                    @foreach (range(0,7) as $index)
                        <td>    
                            @if ( isset($atencion->estancias[$index]))
                                {{$atencion->estancias[$index]->servicio->Nombre}}
                            @endif 
                        </td>
                        <td>
                            @if ( isset($atencion->estancias[$index]))
                                {{ $atencion->estancias[$index]->FechaHoraOcupacion ? Carbon::parse($atencion->estancias[$index]->FechaHoraOcupacion)->format('d-m-Y H:i:s') : '' }}
                            @endif 
                        </td>
                        <td>
                            @if ( isset($atencion->estancias[$index]))
                                {{ $atencion->estancias[$index]->FechaHoraDesocupacion ? Carbon::parse($atencion->estancias[$index]->FechaHoraDesocupacion)->format('d-m-Y H:i:s') : '' }}
                            @endif 
                        </td>
                        <td>
                            @if ( isset($atencion->estancias[$index]))
                                @php
                                    $medicoDeriva = $atencion->estancias[$index]->medicoEnvia->empleado
                                @endphp
                                {{$medicoDeriva->ApellidoPaterno. ' '.$medicoDeriva->ApellidoMaterno.' '.$medicoDeriva->Nombres}}
                            @endif 
                        </td>
                        <td>
                            @if ( isset($atencion->estancias[$index]))
                                @php
                                    $medicoRecibe = $atencion->estancias[$index]->medicoRecibe->empleado
                                @endphp
                                {{$medicoRecibe->ApellidoPaterno. ' '.$medicoRecibe->ApellidoMaterno.' '.$medicoRecibe->Nombres}}
                            @endif 
                        </td>
                    @endforeach
                    <!-- DX TRANSFERENCIA -->
                    @foreach (range(0,7) as $index)
                        <td>    
                            @if (isset($atencion->estancias[$index]))
                                {{$atencion->estancias[$index]->diagnostico->CodigoCIE10}}
                            @endif  
                        </td>
                    @endforeach

                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>