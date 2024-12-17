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
                <th colspan="32" align="center"><strong>INGRESO EMERGENCIA  [ DESDE :{{$FechaInicio}} HASTA : {{$FechaFin}} ]</strong></th>
            </tr>

            <tr>
                <th><strong>#</strong></th>
                <th><strong>Id Ingreso</strong></th>
                <th><strong>Id Triaje</strong></th>
                <th><strong>Fecha</strong></th>
                <th><strong>Cuenta</strong></th>
                <th><strong>Nro Documento</strong></th>
                <th><strong>Paciente</strong></th>
                <th><strong>Presión Aterial</strong></th>
                <th><strong>Motivo Consulta</strong></th>
                <th><strong>Diagnosticos</strong></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Ingresos as $key => $Ingreso)

                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $Ingreso->IdIngreso }}</td>
                    <td>{{ $Ingreso->triaje->IdTriaje }}</td>
                    <td>{{ $Ingreso->Fecha }}</td>
                    <td>{{ $Ingreso->triaje->IdAtencion }}</td>
                    <td>{{ $Ingreso->NroDocumento }}</td>
                    <td>{{ $Ingreso->ApellidoPaterno }} {{ $Ingreso->ApellidoMaterno }} {{ $Ingreso->Nombres }}</td>
                    <td>{{ $Ingreso->signosVitales->Presion }}</td>
                    <td>{{ $Ingreso->triaje->MotivoConsulta }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>