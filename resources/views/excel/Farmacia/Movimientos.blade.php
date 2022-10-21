<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Movimientos Farmacia</title>
</head>
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">N° Mov</th>
            <th style="font-weight: bold;">Fecha</th>
            <th style="font-weight: bold;">Concepto</th>
            <th style="font-weight: bold;">Tipo Mov</th>
            <th style="font-weight: bold;">Tipo Operación</th>
            <th style="font-weight: bold;">Origen</th>
            <th style="font-weight: bold;">Destino</th>
            <th style="font-weight: bold;">Prescriptor</th>
            <th style="font-weight: bold;">servicioIngreso</th>
            <th style="font-weight: bold;">Paciente</th>
            <th style="font-weight: bold;">N° Cuenta</th>
            <th style="font-weight: bold;">Item</th>
            <th style="font-weight: bold;">Codigo</th>
            <th style="font-weight: bold;">NombreProducto</th>
            <th style="font-weight: bold;">Cantidad</th>
            <th style="font-weight: bold;">Precio</th>
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            <tr>
                <td>{{ $record['movNumero'] }}</td>
                <td>{{ $record['fechaCreacion'] }}</td>
                <td>{{ $record['tipoConcepto'] }}</td>
                <td>{{ $record['tipoMov'] }}</td>
                <td>{{ $record['tipoOperacion'] }}</td>
                <td>{{ $record['origen'] }}</td>
                <td>{{ $record['destino'] }}</td>
                <td>{{ $record['prescriptor'] }}</td>
                <td>{{ $record['servicioIngreso'] }}</td>
                <td>{{ $record['pacienteName'] }}</td>
                <td>{{ $record['idAtencion'] }}</td>
                <td>{{ $record['item'] }}</td>
                <td>{{ $record['codigo'] }}</td>
                <td>{{ $record['insumoName'] }}</td>
                <td>{{ $record['cantidad'] }}</td>
                <td>{{ $record['precio'] }}</td>
                <td>{{ $record['total'] }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="14" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
