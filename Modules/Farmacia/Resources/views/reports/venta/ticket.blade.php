@extends('layouts.ticket.ticketGenerico')
@php

@endphp
@section('documento',$tipoComprobante->Descripcion)
@section('infoDocumento')
@endsection
@section('cupo', $venta->movimiento->DocumentoNumero)

@section('cuerpo')
    <div class="cuerpo" style="margin-bottom: 2px">
        <div>
            Fecha Movimiento:
            {{ $venta->movimiento->fechaCreacion->format('d/m/Y h:i A')  }}
        </div>
        <div>
            Almacén Origen:
            {{ '(' . $venta->movimiento->origen->codigoSISMED . ') ' . ucwords(mb_convert_case($venta->movimiento->origen->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        </div>
        @if ($venta->idPreVenta > 0)
            <div>
                Preventa:
                {{ $venta->idPreVenta }}
            </div>
        @endif
        @if ($venta->paciente)
            <div>
                Paciente:
                {{ implode(' ', [$venta->paciente->NroHistoriaClinica, ucwords(mb_convert_case($venta->paciente->FullName, MB_CASE_LOWER, "UTF-8"))]) }}
            </div>
        @endif
        @if ($venta->diagnostico)
            <div>
                Diagnóstico:
                {{ implode(' ', ['(' . $venta->diagnostico->CodigoCIE10 . ')', $venta->diagnostico->Descripcion]) }}
            </div>
        @endif
        <div>
            N° Movimiento:
            {{ $venta->movNumero }}
        </div>
        @if ($venta->atencion)
        <div>
            N° Cuenta:
            {{ $venta->atencion->IdCuentaAtencion . ' - ' . $venta->atencion->InfoText }}
        </div>
        @endif

    </div>
    <table width="100%" class="no-collapse">
        <thead>
            <tr>
                <th class="text-left border-bottom border-top">PRODUCTO</th>
                <th class="text-center border-bottom border-top" width="10%">UM</th>
                <th class="text-center border-bottom border-top" width="13%">CANT</th>
                <th class="text-center border-bottom border-top" width="13%">P.UNIT</th>
                <th class="text-right border-bottom border-top" width="14%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($venta->detalles as $detalle)
                <tr>
                    <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                    <td class="style-detalles align-top text-center">
                        {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                    </td>
                    <td class="style-detalles align-top text-center">{{ $detalle->cantidad }}</td>
                    <td class="style-detalles align-top text-center">{{ formatMoney($detalle->precio) }}</td>
                    <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->total) }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="style-detalles  align-top text-left border-top">
                    TOTAL:
                </td>
                <td colspan="4" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($venta->detalles->sum('total')) }}
                </td>
            </tr>
        </tbody>
    </table>
@endsection
<!-- DATOS IMPRESION -->
@section('creadoPor','Creado Por: '.ucwords(mb_convert_case($venta->movimiento->empleado->FullName,MB_CASE_LOWER, "UTF-8")))
@section('fechaCrea',$venta->movimiento->fechaCreacion->format('d/m/Y h:i A'))
@section('impresoPor','Impreso Por: '.ucwords(mb_convert_case(getUserAuth()->ApellidosNombres ?? 'Desconocido',MB_CASE_LOWER, "UTF-8")))
@section('fechaImpreso',now()->format('d/m/Y h:i A'))
@section('css')
<style>
   .style-detalles {
        font-size: 13px;
    }
    th {
        font-size: 11px;
    }
</style>
@endsection


</html>
