<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Movimientos HC</title>
</head>
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Id</th>
            <th style="font-weight: bold;">Paciente</th>
            <th style="font-weight: bold;">HC</th>
            <th style="font-weight: bold;">Fecha Mov.</th>
            <th style="font-weight: bold;">Origen</th>
            <th style="font-weight: bold;">Destino</th>
            <th style="font-weight: bold;">Motivo</th>
            <th style="font-weight: bold;">Archivador</th>
            <th style="font-weight: bold;">Fecha Sol.</th>
            <th style="font-weight: bold;">Devuelto</th>
            <th style="font-weight: bold;">Horas Fuera</th>
            <th style="font-weight: bold;">Observacion</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            <tr>
                <td>{{ $record['id'] }}</td>
                <td>{{ $record['paciente'] }}</td>
                <td>{{ $record['nroHC'] }}</td>
                <td>{{ $record['fechaMovimiento'] }}</td>
                <td>{{ $record['origen'] }}</td>
                <td>{{ $record['destino'] }}</td>
                <td>{{ $record['motivo'] }}</td>
                <td>{{ $record['empleadoArchivo'] }}</td>
                <td>{{ $record['fechaSolicitud'] }}</td>
                <td>{{ $record['devuelto'] }}</td>
                <td>{{ $record['tiempoFuera'] }}</td>
                <td>{{ $record['observacion'] }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="8" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
