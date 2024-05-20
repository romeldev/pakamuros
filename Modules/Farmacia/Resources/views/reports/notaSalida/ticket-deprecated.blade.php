<!DOCTYPE html>
<html>

<body>
    @include('pdf.common.header_ticket')
    <table width="100%">
        <tr>
            <td class="text-center">
                <strong class="font-size-15">NOTA DE SALIDA<br>
                    {{ $salida->tipoConcepto->Concepto }} <br>
                    N° {{ $salida->MovNumero }}
                </strong> <br>
            </td>
        </tr>
    </table>
    <hr class="line" style="margin: 4px">
    <div class="font-size-9" style="margin-bottom: 2px">
        <span>N° Movimiento:</span>
        {{ $salida->MovNumero }}
        <br>
        <span>Fecha Movimiento:</span>
        {{ $salida->fechaCreacion->format('d/m/Y h:i A')  }}
        <br>
        <span>Almacén Origen:</span>
        {{ '(' . $salida->origen->codigoSISMED . ') ' . ucwords(mb_convert_case($salida->origen->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        <br>
        <span>Almacén Destino:</span>
        {{ '(' . $salida->destino->codigoSISMED . ') ' . ucwords(mb_convert_case($salida->destino->descripcion, MB_CASE_LOWER, "UTF-8")) }}
        <br>
        @if ($salida->paciente)
            <span>Paciente:</span>
            {{ implode(' ', [$salida->paciente->NroHistoriaClinica, ucwords(mb_convert_case($salida->paciente->FullName, MB_CASE_LOWER, "UTF-8"))]) }}
            <br>
        @endif

    </div>
    <table width="100%" style="page-break-inside: avoid!important;" class="no-collapse">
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
    <br>
    <div class="font-size-9">Creado Por:
        {{ ucwords(mb_convert_case($salida->empleado->FullName, MB_CASE_LOWER, "UTF-8")) }}
    </div>
    <div class="font-size-9" style="margin-left: 54px">{{ $salida->fechaCreacion->format('d/m/Y h:i A') }}</div>
    <div class="font-size-9">
        Impreso Por:
        {{ ucwords(mb_convert_case(getUserAuth()->ApellidosNombres ?? '', MB_CASE_LOWER, "UTF-8")) }}

    </div>
    <div class="font-size-9" style="margin-left: 54px">{{ now()->format('d/m/Y h:i A') }}</div>
</body>
<style>
    .style-detalles {
        font-size: 9px;
    }

    span {
        font-size: 10px;
    }

    .font-size-9 {
        font-size: 9px;
    }

    th {
        font-size: 8px;
    }
</style>

</html>
