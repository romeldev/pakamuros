<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>INGRESOS EMERGENCIA</title>
</head>
<body>

    @php
    use Carbon\Carbon;
    @endphp
    <table width="100%">
        <thead>
            <tr>
                <th colspan="12" align="center"><strong>INGRESO EMERGENCIA  [ DESDE :{{$FechaInicio}} HASTA : {{$FechaFin}} ]</strong></th>
            </tr>

            <tr>
                <th><strong>#</strong></th>
                <th><strong>N° Cuenta</strong></th>
                <th><strong>Fecha</strong></th>
                <th><strong>Paciente</strong></th>
                <th><strong>N° Historia Clinica</strong></th>
                <th><strong>Tipo Atención</strong></th>
                <th><strong>Servicio</strong></th>
                <th><strong>Servicio Atención</strong></th>
                <th><strong>Presión Aterial</strong></th>
                <th><strong>Motivo Consulta</strong></th>
                <!-- DX -->
                @foreach (range(1,8) as $item)
                <th><strong>DX 0{{$item}}</strong></th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($Ingresos as $key => $Ingreso)

                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $Ingreso->triaje->atencion->IdCuentaAtencion }}</td>
                    <td>{{ optional($Ingreso->signosVitales->FechaCreacion)->format('d/m/Y H:m') }}</td>
                    <td>{{ $Ingreso->ApellidoPaterno }} {{ $Ingreso->ApellidoMaterno }} {{ $Ingreso->Nombres }}</td>
                    <td>{{ $Ingreso->NroDocumento }}</td>
                    <td>{{ $Ingreso->triaje->TipoAtencionText }}</td>
                    <td>{{ $Ingreso->servicioTriaje->Nombre }}</td>
                    <td>{{ $Ingreso->triaje->servicio->Nombre }}</td>
                    <td>{{ $Ingreso->signosVitales->Presion }}</td>
                    <td>{{ $Ingreso->triaje->MotivoConsulta }}</td>
                    <!-- DX -->
                    @foreach (range(0,8) as $index)
                    @php
                        $dx = $Ingreso->triaje->triajeDiagnosticos;

                    @endphp
                        <td>    
                            @if ( isset($dx[$index]))
                                {{$dx[$index]->diagnostico->CodigoCIE10}}: {{$dx[$index]->diagnostico->Descripcion}}
                            @endif 
                        </td>
                    @endforeach
                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>