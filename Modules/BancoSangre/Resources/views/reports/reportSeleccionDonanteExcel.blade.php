<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SELECCION DONANTE</title>
</head>
<body>

    @php
    use Carbon\Carbon;
    //dd($Solicitudes)
    @endphp
    <table width="100%">
        <thead>
            <tr>
                <th colspan="12" align="center"><strong>SELECCIÓN DONANTE [ DESDE :{{ Carbon::parse($FechaInicio)->format('d/m/Y')}} HASTA : {{ Carbon::parse($FechaFin)->format('d/m/Y')}} ]</strong></th>
            </tr>

            <tr>
                <th><strong>#</strong></th>
                <th><strong>Fecha Hora Solicitud</strong></th>
                <th><strong>Código Postulante</strong></th>
                <th><strong>Código Donante</strong></th>
                <th><strong>N° Documento</strong></th>
                <th><strong>Postulante</strong></th>
                <th><strong>Edad Años</strong></th>
                <th><strong>Tipo Donante</strong></th>
                <th><strong>Diferido</strong></th>
                <th><strong>Exámen Físico</strong></th>
                <th><strong>Precalificación</strong></th>
                <th><strong>Historia Clínica Paciente</strong></th>

            </tr>
        </thead>
        <tbody>
            @foreach ($Solicitudes as $key => $Solicitud)

                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $Solicitud->fechaSolicitud ? Carbon::parse($Solicitud->fechaSolicitud)->format('d/m/Y') : '' }} {{ $Solicitud->horaSolicitud ? Carbon::parse($Solicitud->horaSolicitud)->format('H:i:s') : '' }}</td>
                    <td>{{ $Solicitud->codigoPostulante }}</td>
                    <td>{{ $Solicitud->codigoDonante }}</td>
                    <td>{{ $Solicitud->postulante->NroDocumento }}</td>
                    <td>{{ $Solicitud->postulante->FullName }}</td>
                    <td>{{ $Solicitud->edad_postulante_anos }}</td>
                    <td>{{ $Solicitud->tipodonante->nombre }}</td>
                    <td>{{ $Solicitud->diferido ? $Solicitud->motivo_diferido : '' }}</td>
                    <td>{{ $Solicitud->estadoExamenFisico->nombre }}</td>
                    <td>{{ $Solicitud->preCalificacion->nombre }}</td>
                    <td>{{ $Solicitud->paciente->NroDocumento ?? '' }}</td>
                </tr>

            @endforeach
        </tbody>
    </table>
</body>
</html>