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
                    <td>{{ $atencion['IdCuentaAtencion'] }}</td>
                    <td>{{ $atencion['NroHistoriaClinica'] }}</td>
                    <td>{{ $atencion['NroDocumento'] }}</td>
                    <td>{{ $atencion['ApellidoPaterno'] }}</td>
                    <td>{{ $atencion['ApellidoMaterno'] }}</td>
                    <td>{{ $atencion['PrimerNombre'] }}</td>
                    <td>{{ $atencion['Sexo'] }}</td>
                    <td>{{ $atencion['Edad'] }}</td>
                    <td>{{ $atencion['EdadCodigo'] }}</td>
                    <td>{{ $atencion['Departamento'] }}</td>
                    <td>{{ $atencion['Provincia'] }}</td>
                    <td>{{ $atencion['Distrito'] }}</td>
                    <td>{{ $atencion['CentroPoblado'] }}</td>
                    <td>{{ $atencion['FuenteFinanciamiento'] }}</td>
                    <td>{{ Carbon::parse($atencion['FechaIngreso'])->format('d-m-Y') }}</td>
                    <td>{{ Carbon::parse($atencion['HoraIngreso'])->format('H:i:s') }}</td>
                    <td>{{ $atencion['FechaEgreso'] ? Carbon::parse($atencion['FechaEgreso'])->format('d-m-Y') : '' }}</td>
                    <td>{{ $atencion['FechaEgreso'] ? Carbon::parse($atencion['HoraEgreso'])->format('H:i:s') : '' }}</td>
                    <td>{{ $atencion['CondicionAlta'] }}</td>
                    <td>{{ $atencion['ServicioIngreso'] }}</td>
                    <td>{{ $atencion['FechaEgreso'] ? $atencion['ServicioEgreso'] : '' }}</td>
                    <td>{{ $atencion['TipoAlta'] }}</td>
                    <td>{{ $atencion['UsuarioApellidoPaterno'] }} {{ $atencion['UsuarioApellidoMaterno'] }} {{ $atencion['UsuarioNombres'] }}</td>
                    <td>{{ Carbon::parse($atencion['FechaCreacion'])->format('d-m-Y H:i:s') }}</td>
                    <td>{{ $atencion['Gavedad'] }}</td>
                    <td>{{ $atencion['Presion'] }}</td>
                    <td>{{ $atencion['Temperatura'] }}</td>
                    <td>{{ $atencion['Saturacion'] }}</td>
                    <td>{{ $atencion['FrecuenciaRespiratoria'] }}</td>
                    <td>{{ $atencion['FrecuenciaCardiaca'] }}</td>

                    <!-- DX INGRESO -->
                    @foreach (range(1,8) as $index)
                        <td>    
                           {{ $atencion['DX_INGRESO_'.$index]}}
                        </td>
                    @endforeach
                    @foreach (range(1,8) as $index)
                        <td>    
                            {{ $atencion['DX_EGRESO_'.$index]}}
                        </td>
                    @endforeach

                    @foreach (range(1,8) as $index)

                        <td> 
                            {{$atencion['EST_SERVICIO_'.$index]}}
                        </td>
                        <td>
                            {{$atencion['EST_FECHA_ING_'.$index] ? Carbon::parse($atencion['EST_FECHA_ING_'.$index])->format('d-m-Y H:i:s') : ''}}
                        </td>
                        <td>
                            {{$atencion['EST_FECHA_EGR_'.$index] ? Carbon::parse($atencion['EST_FECHA_EGR_'.$index])->format('d-m-Y H:i:s') : ''}}
                        </td>
                        <td>
                            {{$atencion['EST_MEDICO_DERIVA_'.$index] }}
                        </td>
                        <td>
                            {{$atencion['EST_MEDICO_RECIBE_'.$index] }}
                        </td>
                    @endforeach

                    @foreach (range(1,8) as $index)
                        <td>
                            {{$atencion['DX_'.$index] }}
                        </td>
                    @endforeach
                    

                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>