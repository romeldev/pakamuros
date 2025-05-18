@extends('emergencia::layouts.simple-ticket')

@section('content')

<style>
    @page { margin: 20px; }
    body { margin: 10px; }

    body {
        font-size: 12px !important;
    }
</style>

@php

@endphp

@include('common::reports.interconsulta.header')

<table width="100%" border="0">
    <tr>
        <th colspan="2">SOLICITUD INSUMOS DE OBSTETRICIA</th>
    </tr>
    <tr>
        <td width="110px">Servicio:</td>
        <td>{{ $solicitudInsumo->Estancia->Servicio->Nombre }}</td>
    </tr>
    <tr>
        <td>Responsable:</td>
        <td>{{ $solicitudInsumo->Empleado->ApellidosNombres }}</td>
    </tr>
    <tr>
        <td>Fecha Hora:</td>
        <td>{{ $solicitudInsumo->Fecha->format('d/m/Y H:i A') }}</td>
    </tr>

    <tr>
        <td colspan="2">
            <table width="100%" border="0" class="table-bordered">
                <thead>
                    <tr>
                        <th width="50px">Codigo</th>
                        <th>Descripcion</th>
                        <th width="50px">Cantidad</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($solicitudInsumo->SolicitudInsumoDetalles as $detalle)
                        <tr>
                            <td>{{ $detalle->Producto->Codigo }}</td>
                            <td>{{ $detalle->Producto->Nombre }}</td>
                            <td align="right">{{ number_format($detalle->Cantidad, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </td>
    </tr>
</table>
@endsection


<style scoped>
    table.table-bordered {
        border-collapse: collapse;
    }
    
    table.table-bordered td{
        border-bottom: 1px solid black;
    }

    table.table-bordered th{
        border-bottom: 1px solid black;
    }

</style>