<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type"
        content="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>KARDEX</title>
</head>
<link href="{{ mix('css/style_pdf_print.css') }}" rel="stylesheet">
<table>
    <thead>
        <tr>
            <th style="font-weight: bold;">N° Mov</th>
            <th style="font-weight: bold;">Tipo Mov</th>
            <th style="font-weight: bold;">Fecha</th>
            <th style="font-weight: bold;">Concepto</th>
            <th style="font-weight: bold;">Tipo Operación</th>
            <th style="font-weight: bold;">Origen</th>
            <th style="font-weight: bold;">Destino</th>
            <th style="font-weight: bold;">Prescriptor</th>
            <th style="font-weight: bold;">servicioIngreso</th>
            {{-- <th style="font-weight: bold;">Paciente</th> --}}
            <th style="font-weight: bold;">N° Cuenta</th>
            <th style="font-weight: bold;">Item</th>
            <th style="font-weight: bold;">Codigo</th>
            <th style="font-weight: bold;">Producto</th>
            <th style="font-weight: bold;">Cantidad</th>
            <th style="font-weight: bold;">Precio</th>
            <th style="font-weight: bold;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($resources['records'] as $record)
            <tr>
                <td>{{ $record['MovNumero'] }}</td>
                <td>{{ $record['MovTipo'] }}</td>
                <td>{{ $record['FechaCreacion'] }}</td>
                <td>{{ $record['TipoConcepto'] }}</td>
                <td>{{ $record['TipoOperacion'] }}</td>
                <td>{{ $record['Origen'] }}</td>
                <td>{{ $record['Destino'] }}</td>
                <td>{{ $record['Prescriptor'] }}</td>
                <td>{{ $record['ServicioIngreso'] }}</td>
                {{-- <td>{{ $record['pacienteName'] }}</td> --}}
                <td>{{ $record['IdCuentaAtencion'] }}</td>
                <td>{{ $record['Item'] }}</td>
                <td>{{ $record['Codigo'] }}</td>
                <td>{{ $record['Insumo'] }}</td>
                <td>{{ $record['Cantidad'] }}</td>
                <td>{{ $record['Precio'] }}</td>
                <td>{{ $record['Total'] }}</td>
            </tr>
        @endforeach
        <tr>
            <th colspan="13" style="font-weight: bold;text-align: center;">REPORTE GENERADO POR:
                {{ Auth::user()->FullName }} - {{ \Carbon\Carbon::now()->format('Y-m-d H:i') }}</th>
        </tr>
    </tbody>
</table>
