@extends('layouts.ticket.ticketGenerico')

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

@section('documento','NOTA DE SALIDA') <!-- TITULO TICK -->
@section('infoDocumento') <!-- INFO EXTRA -->
    {{ $salida->tipoConcepto->Concepto }}
@endsection
@section('cupo', 'N° '.$salida->MovNumero) <!-- NUMERO TICK -->

@section('cuerpo')
    <div style="margin-bottom: 4px">
        <div>
            N° Movimiento:
            {{ $salida->MovNumero }}
        </div>
        <div>
            Fecha Movimiento:
            {{ $salida->fechaCreacion->format('d/m/Y h:i A')  }}
        </div>
        <div>
            Almacén Origen:
            {{ '(' . $salida->origen->codigoSISMED . ') ' . ucwords(mb_convert_case($salida->origen->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        </div>
        <div>
            Almacén Destino:
            {{ '(' . $salida->destino->codigoSISMED . ') ' . ucwords(mb_convert_case($salida->destino->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        </div>
        @if ($salida->paciente)
            <div>
                Paciente:
                {{ implode(' ', [$salida->paciente->NroHistoriaClinica, ucwords(mb_convert_case($salida->paciente->FullName, MB_CASE_LOWER, "UTF-8"))]) }}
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
                <th class="text-right border-bottom border-top" width="13%">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($salida->detalles as $detalle)
                <tr>
                    <td class="style-detalles text-left">{{ $detalle->bien->Nombre }}</td>
                    <td class="style-detalles align-top text-center">
                        {{ substr($detalle->bien->FormaFarmaceutica, 0, 3) }}
                    </td>
                    <td class="style-detalles align-top text-center">{{ $detalle->Cantidad }}</td>
                    <td class="style-detalles align-top text-center">{{ formatMoney($detalle->Precio) }}</td>
                    <td class="style-detalles  align-top text-right">{{ formatMoney($detalle->Total) }}</td>
                </tr>
            @endforeach
            <tr>
                <td class="style-detalles  align-top text-left border-top">
                    TOTAL:
                </td>
                <td colspan="4" class="style-detalles  align-top text-right border-top">
                    {{ formatMoney($salida->detalles->sum('Total')) }}
                </td>
            </tr>
        </tbody>
    </table>
@endsection

<!-- DATOS IMPRESION -->
@section('creadoPor','Creado Por: '.ucwords(mb_convert_case($salida->empleado->FullName,MB_CASE_LOWER, "UTF-8")))
@section('fechaCrea',$salida->fechaCreacion->format('d/m/Y h:i A'))
@section('impresoPor','Impreso Por: '.ucwords(mb_convert_case(getUserAuth()->ApellidosNombres ?? 'Desconocido',MB_CASE_LOWER, "UTF-8")))
@section('fechaImpreso',now()->format('d/m/Y h:i A'))
<!-- FIN IMPRESION -->
