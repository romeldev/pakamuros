<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Produccion diaria de examenes</title>
</head>
<link href="{{ mix('css/style_pdf_print.css')  }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">Examen</th>
            <th style="font-weight: bold;">N° Ingresados</th>
            <th style="font-weight: bold;">N° Procesados</th>
            <th style="font-weight: bold;">N° Completados</th>
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($records as $record)
            <tr>
                <td>{{$record->Descripcion}}</td>
                <td>{{$record->Ingresado}}</td>
                <td>{{$record->Procesando}}</td>
                <td>{{$record->Completado}}</td>
                <td>{{$record->Completado + $record->Procesando + $record->Ingresado}}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="4" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR: {{Auth::user()->Nombres }} {{Auth::user()->ApellidoPaterno }} {{Auth::user()->ApellidoMaterno}} - {{\Carbon\Carbon::now()->format('Y-m-d H:i')}}</th>
        </tr>
    </tbody>
</table>
